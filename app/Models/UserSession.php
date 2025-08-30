<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'ip_address',
        'user_agent',
        'device_type',
        'browser',
        'platform',
        'last_activity',
        'is_current'
    ];

    protected $casts = [
        'last_activity' => 'datetime',
        'is_current' => 'boolean'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('last_activity', '>=', now()->subMinutes(30));
    }

    public function scopeInactive($query)
    {
        return $query->where('last_activity', '<', now()->subMinutes(30));
    }

    public function scopeCurrent($query)
    {
        return $query->where('is_current', true);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForSession($query, string $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    public static function trackSession(
        int $userId,
        string $sessionId,
        string $ipAddress,
        string $userAgent
    ): self {
        $deviceInfo = self::parseUserAgent($userAgent);
        
        return self::updateOrCreate(
            [
                'user_id' => $userId,
                'session_id' => $sessionId
            ],
            [
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'device_type' => $deviceInfo['device_type'],
                'browser' => $deviceInfo['browser'],
                'platform' => $deviceInfo['platform'],
                'last_activity' => now(),
                'is_current' => true
            ]
        );
    }

    public static function endSession(string $sessionId): void
    {
        self::where('session_id', $sessionId)->delete();
    }

    public static function endAllUserSessions(int $userId, ?string $exceptSessionId = null): void
    {
        $query = self::where('user_id', $userId);
        
        if ($exceptSessionId) {
            $query->where('session_id', '!=', $exceptSessionId);
        }
        
        $query->delete();
    }

    public static function updateActivity(string $sessionId): void
    {
        self::where('session_id', $sessionId)
            ->update(['last_activity' => now()]);
    }

    public static function setCurrentSession(int $userId, string $sessionId): void
    {
        self::where('user_id', $userId)->update(['is_current' => false]);
        self::where('session_id', $sessionId)->update(['is_current' => true]);
    }

    public static function cleanupInactiveSessions(): int
    {
        return self::where('last_activity', '<', now()->subDays(30))->delete();
    }

    private static function parseUserAgent(string $userAgent): array
    {
        $deviceType = 'Desktop';
        $browser = 'Unknown';
        $platform = 'Unknown';

        if (preg_match('/Mobile|Android|iPhone|iPad|Windows Phone/', $userAgent)) {
            $deviceType = 'Mobile';
        } elseif (preg_match('/Tablet|iPad/', $userAgent)) {
            $deviceType = 'Tablet';
        }

        if (preg_match('/Chrome\/([0-9.]+)/', $userAgent, $matches)) {
            $browser = 'Chrome ' . $matches[1];
        } elseif (preg_match('/Firefox\/([0-9.]+)/', $userAgent, $matches)) {
            $browser = 'Firefox ' . $matches[1];
        } elseif (preg_match('/Safari\/([0-9.]+)/', $userAgent, $matches)) {
            if (!preg_match('/Chrome/', $userAgent)) {
                $browser = 'Safari ' . $matches[1];
            }
        } elseif (preg_match('/Edge\/([0-9.]+)/', $userAgent, $matches)) {
            $browser = 'Edge ' . $matches[1];
        }

        if (preg_match('/Windows NT ([0-9.]+)/', $userAgent, $matches)) {
            $platform = 'Windows ' . $matches[1];
        } elseif (preg_match('/Mac OS X ([0-9_.]+)/', $userAgent, $matches)) {
            $platform = 'macOS ' . str_replace('_', '.', $matches[1]);
        } elseif (preg_match('/Linux/', $userAgent)) {
            $platform = 'Linux';
        } elseif (preg_match('/Android ([0-9.]+)/', $userAgent, $matches)) {
            $platform = 'Android ' . $matches[1];
        } elseif (preg_match('/iPhone OS ([0-9_]+)/', $userAgent, $matches)) {
            $platform = 'iOS ' . str_replace('_', '.', $matches[1]);
        }

        return [
            'device_type' => $deviceType,
            'browser' => $browser,
            'platform' => $platform
        ];
    }

    public function isActive(): bool
    {
        return $this->last_activity->diffInMinutes(now()) <= 30;
    }

    public function getStatusAttribute(): string
    {
        return $this->isActive() ? 'Active' : 'Inactive';
    }

    public function getStatusClassAttribute(): string
    {
        return $this->isActive() ? 'text-green-600' : 'text-gray-600';
    }

    public function getLastActivityHumanAttribute(): string
    {
        return $this->last_activity->diffForHumans();
    }

    public function getDeviceInfoAttribute(): string
    {
        $parts = [];
        
        if ($this->device_type) {
            $parts[] = $this->device_type;
        }
        
        if ($this->browser) {
            $parts[] = $this->browser;
        }
        
        if ($this->platform) {
            $parts[] = $this->platform;
        }
        
        return implode(' • ', $parts);
    }
}