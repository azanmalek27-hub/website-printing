<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DataExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DataExportController extends Controller
{
    public function __construct(
        private DataExportService $exportService
    ) {
        $this->middleware(['auth', 'role:admin|super-admin']);
    }

    public function index()
    {
        $availableExports = $this->exportService->getAvailableExports();
        
        // Get recent export files
        $recentExports = collect(Storage::disk('local')->files('exports'))
            ->map(function ($file) {
                return [
                    'name' => basename($file),
                    'size' => Storage::disk('local')->size($file),
                    'created_at' => Carbon::createFromTimestamp(Storage::disk('local')->lastModified($file)),
                    'path' => $file
                ];
            })
            ->sortByDesc('created_at')
            ->take(10)
            ->values();

        return view('admin.exports.index', [
            'availableExports' => $availableExports,
            'recentExports' => $recentExports
        ]);
    }

    public function export(Request $request)
    {
        $request->validate([
            'export_type' => 'required|in:users,orders,products,security_logs,analytics',
            'format' => 'required|in:csv,json,xml',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'filters' => 'nullable|array'
        ]);

        try {
            $exportType = $request->export_type;
            $format = $request->format;
            $filters = $request->filters ?? [];

            // Add date filters if provided
            if ($request->date_from) {
                $filters['date_from'] = $request->date_from;
            }
            if ($request->date_to) {
                $filters['date_to'] = $request->date_to;
            }

            // Get data based on export type
            $data = match($exportType) {
                'users' => $this->exportService->exportUsers($filters),
                'orders' => $this->exportService->exportOrders($filters),
                'products' => $this->exportService->exportProducts($filters),
                'security_logs' => $this->exportService->exportSecurityLogs($filters),
                'analytics' => $this->exportService->exportAnalytics($filters),
                default => throw new \InvalidArgumentException('Invalid export type')
            };

            if (empty($data)) {
                return redirect()->back()->with('error', 'No data found for the specified criteria.');
            }

            // Generate filename
            $timestamp = now()->format('Y-m-d_H-i-s');
            $filename = "{$exportType}_export_{$timestamp}.{$format}";

            // Export data in requested format
            $filePath = match($format) {
                'csv' => $this->exportService->exportToCSV($data, $filename),
                'json' => $this->exportService->exportToJSON($data, $filename),
                'xml' => $this->exportService->exportToXML($data, $filename, $exportType),
                default => throw new \InvalidArgumentException('Invalid format')
            };

            // Log the export
            Log::info('Data export completed', [
                'user_id' => auth()->id(),
                'export_type' => $exportType,
                'format' => $format,
                'filename' => $filename,
                'record_count' => count($data)
            ]);

            return response()->download(storage_path('app/' . $filePath), $filename)
                ->deleteFileAfterSend(false);

        } catch (\Exception $e) {
            Log::error('Data export failed', [
                'user_id' => auth()->id(),
                'export_type' => $request->export_type,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    public function download(Request $request, string $filename)
    {
        $filePath = 'exports/' . $filename;
        
        if (!Storage::disk('local')->exists($filePath)) {
            abort(404, 'File not found');
        }

        $fullPath = storage_path('app/' . $filePath);
        
        return response()->download($fullPath, $filename);
    }

    public function delete(Request $request, string $filename)
    {
        $filePath = 'exports/' . $filename;
        
        if (!Storage::disk('local')->exists($filePath)) {
            return response()->json(['error' => 'File not found'], 404);
        }

        Storage::disk('local')->delete($filePath);
        
        Log::info('Export file deleted', [
            'user_id' => auth()->id(),
            'filename' => $filename
        ]);

        return response()->json(['message' => 'File deleted successfully']);
    }

    public function cleanup()
    {
        try {
            $deletedCount = $this->exportService->cleanupOldExports(7);
            
            Log::info('Export cleanup completed', [
                'user_id' => auth()->id(),
                'deleted_files' => $deletedCount
            ]);

            return redirect()->back()->with('success', "Cleaned up {$deletedCount} old export files.");

        } catch (\Exception $e) {
            Log::error('Export cleanup failed', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);

            return redirect()->back()->with('error', 'Cleanup failed: ' . $e->getMessage());
        }
    }

    public function schedule()
    {
        return view('admin.exports.schedule');
    }

    public function saveSchedule(Request $request)
    {
        $request->validate([
            'export_type' => 'required|in:users,orders,products,security_logs,analytics',
            'format' => 'required|in:csv,json,xml',
            'frequency' => 'required|in:daily,weekly,monthly',
            'email_recipients' => 'nullable|string',
            'enabled' => 'boolean'
        ]);

        // In a real implementation, you would save this to a scheduled_exports table
        // and use Laravel's task scheduler to execute them
        
        // For now, just return success
        return redirect()->route('admin.exports.index')
            ->with('success', 'Export schedule saved successfully.');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'export_type' => 'required|in:users,orders,products,security_logs,analytics',
            'filters' => 'nullable|array'
        ]);

        try {
            $exportType = $request->export_type;
            $filters = array_merge($request->filters ?? [], ['limit' => 10]);

            $data = match($exportType) {
                'users' => array_slice($this->exportService->exportUsers($filters), 0, 10),
                'orders' => array_slice($this->exportService->exportOrders($filters), 0, 10),
                'products' => array_slice($this->exportService->exportProducts($filters), 0, 10),
                'security_logs' => array_slice($this->exportService->exportSecurityLogs($filters), 0, 10),
                'analytics' => $this->exportService->exportAnalytics($filters),
                default => []
            };

            return response()->json([
                'data' => $data,
                'count' => count($data),
                'type' => $exportType
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function bulkExport(Request $request)
    {
        $request->validate([
            'export_types' => 'required|array',
            'export_types.*' => 'in:users,orders,products,security_logs,analytics',
            'format' => 'required|in:csv,json,xml',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        try {
            $timestamp = now()->format('Y-m-d_H-i-s');
            $zipFileName = "bulk_export_{$timestamp}.zip";
            $zipPath = storage_path('app/exports/' . $zipFileName);
            
            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE) !== TRUE) {
                throw new \Exception('Could not create ZIP file');
            }

            foreach ($request->export_types as $exportType) {
                $filters = [];
                if ($request->date_from) $filters['date_from'] = $request->date_from;
                if ($request->date_to) $filters['date_to'] = $request->date_to;

                $data = match($exportType) {
                    'users' => $this->exportService->exportUsers($filters),
                    'orders' => $this->exportService->exportOrders($filters),
                    'products' => $this->exportService->exportProducts($filters),
                    'security_logs' => $this->exportService->exportSecurityLogs($filters),
                    'analytics' => $this->exportService->exportAnalytics($filters),
                };

                if (!empty($data)) {
                    $filename = "{$exportType}_export_{$timestamp}.{$request->format}";
                    $filePath = match($request->format) {
                        'csv' => $this->exportService->exportToCSV($data, $filename),
                        'json' => $this->exportService->exportToJSON($data, $filename),
                        'xml' => $this->exportService->exportToXML($data, $filename, $exportType),
                    };
                    
                    $zip->addFile(storage_path('app/' . $filePath), $filename);
                }
            }

            $zip->close();

            return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            Log::error('Bulk export failed', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);

            return redirect()->back()->with('error', 'Bulk export failed: ' . $e->getMessage());
        }
    }
}