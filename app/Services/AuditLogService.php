<?php

namespace App\Services;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class AuditLogService
{
    const ACTION_CREATED = 'created';
    const ACTION_UPDATED = 'updated';
    const ACTION_DELETED = 'deleted';
    const ACTION_VIEWED = 'viewed';
    const ACTION_LOGIN = 'login';
    const ACTION_LOGOUT = 'logout';
    const ACTION_FAILED_LOGIN = 'failed_login';
    const ACTION_PASSWORD_CHANGED = 'password_changed';
    const ACTION_ROLE_CHANGED = 'role_changed';
    const ACTION_PERMISSIONS_CHANGED = 'permissions_changed';
    const ACTION_EXPORT_DATA = 'export_data';
    const ACTION_IMPORT_DATA = 'import_data';
    const ACTION_SETTINGS_CHANGED = 'settings_changed';
    const ACTION_FILE_UPLOADED = 'file_uploaded';
    const ACTION_FILE_DOWNLOADED = 'file_downloaded';
    const ACTION_EMAIL_SENT = 'email_sent';
    const ACTION_SECURITY_EVENT = 'security_event';

    public function log(
        string $action,
        ?Model $auditable = null,
        ?User $user = null,
        array $oldValues = [],
        array $newValues = [],
        array $metadata = [],
        string $ipAddress = null,
        string $userAgent = null
    ): AuditLog {
        $user = $user ?? Auth::user();
        $request = request();
        
        return AuditLog::create([
            'user_id' => $user?->id,
            'subject_type' => $auditable ? get_class($auditable) : null,
            'subject_id' => $auditable?->id,
            'action' => $action,
            'original_values' => !empty($oldValues) ? json_encode($oldValues) : null,
            'changes' => !empty($newValues) ? json_encode($newValues) : null,
            'context' => !empty($metadata) ? json_encode($metadata) : null,
            'ip_address' => $ipAddress ?? $request?->ip(),
            'user_agent' => $userAgent ?? $request?->header('User-Agent'),
            'session_id' => session()->getId(),
            'created_at' => now(),
        ]);
    }

    public function logModelEvent(Model $model, string $action, array $oldValues = [], array $newValues = []): AuditLog
    {
        return $this->log(
            action: $action,
            auditable: $model,
            oldValues: $oldValues,
            newValues: $newValues,
            metadata: [
                'model_class' => get_class($model),
                'model_key' => $model->getKey(),
            ]
        );
    }

    public function logUserAction(string $action, ?User $targetUser = null, array $metadata = []): AuditLog
    {
        $metadata['target_user_id'] = $targetUser?->id;
        $metadata['target_user_email'] = $targetUser?->email;

        return $this->log(
            action: $action,
            auditable: $targetUser,
            metadata: $metadata
        );
    }

    public function logLogin(User $user, bool $successful = true, string $reason = ''): AuditLog
    {
        return $this->log(
            action: $successful ? self::ACTION_LOGIN : self::ACTION_FAILED_LOGIN,
            user: $user,
            metadata: [
                'successful' => $successful,
                'reason' => $reason,
                'timestamp' => now()->toISOString(),
            ]
        );
    }

    public function logLogout(User $user): AuditLog
    {
        return $this->log(
            action: self::ACTION_LOGOUT,
            user: $user,
            metadata: [
                'session_duration' => $this->calculateSessionDuration($user),
            ]
        );
    }

    public function logDataExport(string $exportType, array $filters, string $format, int $recordCount): AuditLog
    {
        return $this->log(
            action: self::ACTION_EXPORT_DATA,
            metadata: [
                'export_type' => $exportType,
                'format' => $format,
                'filters' => $filters,
                'record_count' => $recordCount,
                'timestamp' => now()->toISOString(),
            ]
        );
    }

    public function logFileOperation(string $operation, string $filename, string $path = null, int $fileSize = null): AuditLog
    {
        return $this->log(
            action: $operation,
            metadata: [
                'filename' => $filename,
                'file_path' => $path,
                'file_size' => $fileSize,
                'operation' => $operation,
            ]
        );
    }

    public function logEmailSent(string $emailType, array $recipients, string $subject = null): AuditLog
    {
        return $this->log(
            action: self::ACTION_EMAIL_SENT,
            metadata: [
                'email_type' => $emailType,
                'recipient_count' => count($recipients),
                'recipients' => array_slice($recipients, 0, 10), // Limit to first 10 for storage
                'subject' => $subject,
            ]
        );
    }

    public function logSecurityEvent(string $eventType, string $severity, array $eventData = []): AuditLog
    {
        return $this->log(
            action: self::ACTION_SECURITY_EVENT,
            metadata: [
                'event_type' => $eventType,
                'severity' => $severity,
                'event_data' => $eventData,
                'timestamp' => now()->toISOString(),
            ]
        );
    }

    public function logSettingsChange(string $settingKey, $oldValue, $newValue, string $section = 'general'): AuditLog
    {
        return $this->log(
            action: self::ACTION_SETTINGS_CHANGED,
            oldValues: [$settingKey => $oldValue],
            newValues: [$settingKey => $newValue],
            metadata: [
                'setting_key' => $settingKey,
                'section' => $section,
            ]
        );
    }

    public function logRoleChange(User $targetUser, array $oldRoles, array $newRoles): AuditLog
    {
        return $this->log(
            action: self::ACTION_ROLE_CHANGED,
            auditable: $targetUser,
            oldValues: ['roles' => $oldRoles],
            newValues: ['roles' => $newRoles],
            metadata: [
                'target_user_id' => $targetUser->id,
                'target_user_email' => $targetUser->email,
            ]
        );
    }

    public function logPermissionChange(User $targetUser, array $oldPermissions, array $newPermissions): AuditLog
    {
        return $this->log(
            action: self::ACTION_PERMISSIONS_CHANGED,
            auditable: $targetUser,
            oldValues: ['permissions' => $oldPermissions],
            newValues: ['permissions' => $newPermissions],
            metadata: [
                'target_user_id' => $targetUser->id,
                'target_user_email' => $targetUser->email,
            ]
        );
    }

    public function getAuditTrail(Model $model, int $limit = 50): \Illuminate\Database\Eloquent\Collection
    {
        return AuditLog::where('auditable_type', get_class($model))
            ->where('auditable_id', $model->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getUserActivity(User $user, int $limit = 100): \Illuminate\Database\Eloquent\Collection
    {
        return AuditLog::where('user_id', $user->id)
            ->with(['auditable'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getSecurityEvents(int $limit = 100): \Illuminate\Database\Eloquent\Collection
    {
        return AuditLog::where('action', self::ACTION_SECURITY_EVENT)
            ->orWhere('action', self::ACTION_FAILED_LOGIN)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getSystemActivity(\DateTime $from = null, \DateTime $to = null, int $limit = 200): \Illuminate\Database\Eloquent\Collection
    {
        $query = AuditLog::query()->with('user');

        if ($from) {
            $query->where('created_at', '>=', $from);
        }

        if ($to) {
            $query->where('created_at', '<=', $to);
        }

        return $query->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getActivityStats(\DateTime $from = null, \DateTime $to = null): array
    {
        $query = AuditLog::query();

        if ($from) {
            $query->where('created_at', '>=', $from);
        }

        if ($to) {
            $query->where('created_at', '<=', $to);
        }

        $stats = $query->selectRaw('
            action,
            COUNT(*) as count,
            COUNT(DISTINCT user_id) as unique_users,
            DATE(created_at) as date
        ')
        ->groupBy('action', 'date')
        ->orderBy('date', 'desc')
        ->get()
        ->groupBy('action');

        return [
            'by_action' => $stats->map(function ($items, $action) {
                return [
                    'action' => $action,
                    'total_count' => $items->sum('count'),
                    'unique_users' => $items->max('unique_users'),
                    'daily_breakdown' => $items->pluck('count', 'date'),
                ];
            }),
            'summary' => [
                'total_events' => $query->count(),
                'unique_users' => $query->distinct('user_id')->count('user_id'),
                'date_range' => [
                    'from' => $from?->format('Y-m-d') ?? 'all time',
                    'to' => $to?->format('Y-m-d') ?? 'present',
                ],
            ],
        ];
    }

    public function cleanupOldLogs(int $daysToKeep = 90): int
    {
        $cutoffDate = now()->subDays($daysToKeep);
        
        return AuditLog::where('created_at', '<', $cutoffDate)->delete();
    }

    private function calculateSessionDuration(?User $user): ?int
    {
        if (!$user || !$user->last_login_at) {
            return null;
        }

        return now()->diffInMinutes($user->last_login_at);
    }

    public function shouldLogAction(string $action, Model $model = null): bool
    {
        // Define which actions should always be logged
        $alwaysLog = [
            self::ACTION_LOGIN,
            self::ACTION_FAILED_LOGIN,
            self::ACTION_LOGOUT,
            self::ACTION_PASSWORD_CHANGED,
            self::ACTION_ROLE_CHANGED,
            self::ACTION_PERMISSIONS_CHANGED,
            self::ACTION_SECURITY_EVENT,
            self::ACTION_EXPORT_DATA,
        ];

        if (in_array($action, $alwaysLog)) {
            return true;
        }

        // Define which models should be logged
        $loggedModels = [
            User::class,
            \App\Models\Order::class,
            \App\Models\Product::class,
            \App\Models\ArtworkFile::class,
        ];

        if ($model && in_array(get_class($model), $loggedModels)) {
            return true;
        }

        return false;
    }
}