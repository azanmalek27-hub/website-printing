<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'ip_address',
        'email',
        'user_agent',
        'type',
        'successful',
        'failure_reason',
        'attempted_at'
    ];

    protected $casts = [
        'successful' => 'boolean',
        'attempted_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    public function scopeSuccessful($query)
    {
        return $query->where('successful', true);
    }

    public function scopeFailed($query)
    {
        return $query->where('successful', false);
    }

    public function scopeForIp($query, string $ipAddress)
    {
        return $query->where('ip_address', $ipAddress);
    }

    public function scopeForEmail($query, string $email)
    {
        return $query->where('email', $email);
    }

    public function scopeRecent($query, int $minutes = 60)
    {
        return $query->where('attempted_at', '>=', now()->subMinutes($minutes));
    }

    public function scopeAdminLogin($query)
    {
        return $query->where('type', 'admin_login');
    }

    public function scopeUserLogin($query)
    {
        return $query->where('type', 'login');
    }

    public static function recordAttempt(
        string $ipAddress,
        ?string $email,
        string $userAgent,
        string $type,
        bool $successful,
        ?string $failureReason = null
    ): self {
        return self::create([
            'ip_address' => $ipAddress,
            'email' => $email,
            'user_agent' => $userAgent,
            'type' => $type,
            'successful' => $successful,
            'failure_reason' => $failureReason,
            'attempted_at' => now()
        ]);
    }

    public static function getFailedAttemptsForIp(string $ipAddress, int $minutes = 15): int
    {
        return self::forIp($ipAddress)
                   ->failed()
                   ->recent($minutes)
                   ->count();
    }

    public static function getFailedAttemptsForEmail(string $email, int $minutes = 15): int
    {
        return self::forEmail($email)
                   ->failed()
                   ->recent($minutes)
                   ->count();
    }

    public function getTypeNameAttribute(): string
    {
        return match ($this->type) {
            'login' => 'User Login',
            'admin_login' => 'Admin Login',
            default => $this->type
        };
    }

    public function getStatusTextAttribute(): string
    {
        return $this->successful ? 'Success' : 'Failed';
    }

    public function getStatusClassAttribute(): string
    {
        return $this->successful ? 'text-green-600' : 'text-red-600';
    }
}