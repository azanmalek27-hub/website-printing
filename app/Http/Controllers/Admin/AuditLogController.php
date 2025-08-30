<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AuditLogController extends Controller
{
    public function __construct(
        private AuditLogService $auditService
    ) {
        $this->middleware(['auth', 'role:admin|super-admin']);
    }

    public function index(Request $request)
    {
        $query = AuditLog::with(['user', 'auditable']);

        // Apply filters
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'like', '%' . $request->ip_address . '%');
        }

        if ($request->filled('auditable_type')) {
            $query->where('auditable_type', $request->auditable_type);
        }

        // Search in metadata
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('action', 'like', '%' . $search . '%')
                  ->orWhere('url', 'like', '%' . $search . '%')
                  ->orWhere('metadata', 'like', '%' . $search . '%')
                  ->orWhere('old_values', 'like', '%' . $search . '%')
                  ->orWhere('new_values', 'like', '%' . $search . '%');
            });
        }

        $logs = $query->orderBy('created_at', 'desc')
            ->paginate(50)
            ->appends($request->query());

        // Get filter options
        $users = User::select('id', 'name', 'email')->get();
        $actions = AuditLog::distinct('action')->pluck('action')->sort()->values();
        $auditableTypes = AuditLog::distinct('auditable_type')
            ->whereNotNull('auditable_type')
            ->pluck('auditable_type')
            ->map(function($type) {
                return [
                    'value' => $type,
                    'label' => class_basename($type)
                ];
            })->values();

        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'users' => $users,
            'actions' => $actions,
            'auditableTypes' => $auditableTypes,
            'filters' => $request->all()
        ]);
    }

    public function show(AuditLog $auditLog)
    {
        $auditLog->load(['user', 'auditable']);
        
        // Parse JSON fields
        $oldValues = $auditLog->old_values ? json_decode($auditLog->old_values, true) : null;
        $newValues = $auditLog->new_values ? json_decode($auditLog->new_values, true) : null;
        $metadata = $auditLog->metadata ? json_decode($auditLog->metadata, true) : null;

        return view('admin.audit-logs.show', [
            'log' => $auditLog,
            'oldValues' => $oldValues,
            'newValues' => $newValues,
            'metadata' => $metadata
        ]);
    }

    public function statistics(Request $request)
    {
        $dateFrom = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->subMonth();
        $dateTo = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now();

        $stats = $this->auditService->getActivityStats($dateFrom, $dateTo);

        // Get top users by activity
        $topUsers = AuditLog::whereBetween('created_at', [$dateFrom, $dateTo])
            ->with('user')
            ->selectRaw('user_id, COUNT(*) as activity_count')
            ->groupBy('user_id')
            ->orderBy('activity_count', 'desc')
            ->limit(10)
            ->get();

        return view('admin.audit-logs.statistics', [
            'stats' => $stats,
            'topUsers' => $topUsers,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo
        ]);
    }

    public function cleanup(Request $request)
    {
        $request->validate([
            'days' => 'required|integer|min:30|max:365'
        ]);

        try {
            $deletedCount = $this->auditService->cleanupOldLogs($request->days);

            // Log the cleanup action
            $this->auditService->log(
                AuditLogService::ACTION_SETTINGS_CHANGED,
                metadata: [
                    'action' => 'audit_log_cleanup',
                    'days_kept' => $request->days,
                    'deleted_count' => $deletedCount
                ]
            );

            return redirect()->back()->with('success', "Cleaned up {$deletedCount} old audit log entries.");

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Cleanup failed: ' . $e->getMessage());
        }
    }
}
