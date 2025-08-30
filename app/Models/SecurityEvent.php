<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecurityEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_type',
        'severity',
        'user_id',
        'ip_address',
        'user_agent',
        'event_data',
        'description',
        'resolved',
        'occurred_at'
    ];

    protected $casts = [
        'event_data' => 'array',
        'resolved' => 'boolean',
        'occurred_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('event_type', $type);
    }

    public function scopeBySeverity($query, string $severity)
    {
        return $query->where('severity', $severity);
    }

    public function scopeUnresolved($query)
    {
        return $query->where('resolved', false);
    }

    public function scopeResolved($query)
    {
        return $query->where('resolved', true);
    }

    public function scopeRecent($query, int $hours = 24)
    {
        return $query->where('occurred_at', '>=', now()->subHours($hours));
    }

    public function scopeCritical($query)
    {
        return $query->where('severity', 'critical');
    }

    public function scopeHigh($query)
    {
        return $query->where('severity', 'high');
    }

    public static function logEvent(
        string $eventType,
        string $description,
        string $severity = 'info',
        ?int $userId = null,
        ?string $ipAddress = null,
        ?string $userAgent = null,
        ?array $eventData = null
    ): self {
        return self::create([
            'event_type' => $eventType,
            'severity' => $severity,
            'user_id' => $userId,
            'ip_address' => $ipAddress ?? request()->ip(),
            'user_agent' => $userAgent ?? request()->userAgent(),
            'event_data' => $eventData,
            'description' => $description,
            'resolved' => false,
            'occurred_at' => now()
        ]);
    }

    public function markAsResolved(): void
    {
        $this->update(['resolved' => true]);
    }

    public function getEventTypeNameAttribute(): string
    {
        return match ($this->event_type) {
            'login_failure' => 'Login Failure',
            'suspicious_activity' => 'Suspicious Activity',
            'password_change' => 'Password Change',
            'account_locked' => 'Account Locked',
            'unauthorized_access' => 'Unauthorized Access',
            'brute_force_attempt' => 'Brute Force Attempt',
            'ip_blocked' => 'IP Blocked',
            'data_breach_attempt' => 'Data Breach Attempt',
            'privilege_escalation' => 'Privilege Escalation',
            'file_access_violation' => 'File Access Violation',
            default => ucwords(str_replace('_', ' ', $this->event_type))
        };
    }

    public function getSeverityNameAttribute(): string
    {
        return match ($this->severity) {
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
            'critical' => 'Critical',
            'info' => 'Info',
            default => $this->severity
        };
    }

    public function getSeverityClassAttribute(): string
    {
        return match ($this->severity) {
            'low' => 'text-blue-600 bg-blue-100',
            'medium' => 'text-yellow-600 bg-yellow-100',
            'high' => 'text-orange-600 bg-orange-100',
            'critical' => 'text-red-600 bg-red-100',
            'info' => 'text-gray-600 bg-gray-100',
            default => 'text-gray-600 bg-gray-100'
        };
    }

    public function getResolvedStatusAttribute(): string
    {
        return $this->resolved ? 'Resolved' : 'Unresolved';
    }

    public function getResolvedClassAttribute(): string
    {
        return $this->resolved ? 'text-green-600' : 'text-red-600';
    }
}