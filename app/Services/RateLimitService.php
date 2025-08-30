<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RateLimitService
{
    private string $cachePrefix = 'rate_limit:';
    
    public function __construct()
    {
        // Use Redis for better performance if available, fallback to file cache
    }

    public function checkRateLimit(Request $request, string $key = null, int $maxAttempts = 60, int $decayMinutes = 1): array
    {
        $identifier = $this->generateIdentifier($request, $key);
        $cacheKey = $this->cachePrefix . $identifier;
        
        $attempts = Cache::get($cacheKey, 0);
        $resetTime = Cache::get($cacheKey . ':reset', Carbon::now()->addMinutes($decayMinutes)->timestamp);
        
        if ($attempts >= $maxAttempts) {
            $remainingTime = $resetTime - Carbon::now()->timestamp;
            
            return [
                'allowed' => false,
                'max_attempts' => $maxAttempts,
                'attempts_left' => 0,
                'retry_after' => max(0, $remainingTime),
                'reset_time' => $resetTime
            ];
        }

        // Increment attempts
        Cache::put($cacheKey, $attempts + 1, $decayMinutes * 60);
        
        if ($attempts === 0) {
            Cache::put($cacheKey . ':reset', Carbon::now()->addMinutes($decayMinutes)->timestamp, $decayMinutes * 60);
        }

        return [
            'allowed' => true,
            'max_attempts' => $maxAttempts,
            'attempts_left' => $maxAttempts - ($attempts + 1),
            'retry_after' => 0,
            'reset_time' => $resetTime
        ];
    }

    public function getApiRateLimit(Request $request): array
    {
        $user = Auth::user();
        
        // Different rate limits based on user tier
        if ($user && $user->hasRole('admin')) {
            return $this->checkRateLimit($request, 'api:admin:' . $user->id, 1000, 1);
        } elseif ($user && $user->tier === 'premium') {
            return $this->checkRateLimit($request, 'api:premium:' . $user->id, 500, 1);
        } elseif ($user && $user->tier === 'gold') {
            return $this->checkRateLimit($request, 'api:gold:' . $user->id, 300, 1);
        } elseif ($user && $user->tier === 'classic') {
            return $this->checkRateLimit($request, 'api:classic:' . $user->id, 200, 1);
        } elseif ($user) {
            return $this->checkRateLimit($request, 'api:user:' . $user->id, 100, 1);
        } else {
            // Anonymous users get very limited access
            return $this->checkRateLimit($request, 'api:anonymous', 20, 1);
        }
    }

    public function getAuthRateLimit(Request $request): array
    {
        // Stricter limits for authentication attempts
        return $this->checkRateLimit($request, 'auth', 5, 15); // 5 attempts per 15 minutes
    }

    public function getFileUploadRateLimit(Request $request): array
    {
        $user = Auth::user();
        
        if ($user && $user->hasRole('admin')) {
            return $this->checkRateLimit($request, 'upload:admin:' . $user->id, 100, 1);
        } elseif ($user && in_array($user->tier, ['premium', 'gold'])) {
            return $this->checkRateLimit($request, 'upload:premium:' . $user->id, 50, 1);
        } elseif ($user) {
            return $this->checkRateLimit($request, 'upload:user:' . $user->id, 20, 1);
        } else {
            return $this->checkRateLimit($request, 'upload:anonymous', 5, 60); // 5 uploads per hour for anonymous
        }
    }

    public function getExportRateLimit(Request $request): array
    {
        $user = Auth::user();
        
        if ($user && $user->hasRole('admin')) {
            return $this->checkRateLimit($request, 'export:admin:' . $user->id, 50, 60); // 50 per hour
        } elseif ($user) {
            return $this->checkRateLimit($request, 'export:user:' . $user->id, 10, 60); // 10 per hour
        } else {
            return $this->checkRateLimit($request, 'export:anonymous', 2, 60); // 2 per hour
        }
    }

    public function getEmailRateLimit(Request $request): array
    {
        $user = Auth::user();
        
        if ($user && $user->hasRole('admin')) {
            return $this->checkRateLimit($request, 'email:admin:' . $user->id, 1000, 60); // 1000 per hour
        } elseif ($user) {
            return $this->checkRateLimit($request, 'email:user:' . $user->id, 10, 60); // 10 per hour
        } else {
            return $this->checkRateLimit($request, 'email:anonymous', 1, 60); // 1 per hour
        }
    }

    public function recordViolation(Request $request, string $type = 'general'): void
    {
        $identifier = $this->generateIdentifier($request);
        $violationKey = $this->cachePrefix . 'violation:' . $type . ':' . $identifier;
        
        $violations = Cache::get($violationKey, 0);
        Cache::put($violationKey, $violations + 1, 24 * 60); // Store for 24 hours
        
        // If too many violations, add to temporary blacklist
        if ($violations >= 10) {
            $blacklistKey = $this->cachePrefix . 'blacklist:' . $identifier;
            Cache::put($blacklistKey, true, 60); // Blacklist for 1 hour
        }
    }

    public function isBlacklisted(Request $request): bool
    {
        $identifier = $this->generateIdentifier($request);
        $blacklistKey = $this->cachePrefix . 'blacklist:' . $identifier;
        
        return Cache::has($blacklistKey);
    }

    public function clearRateLimit(Request $request, string $key = null): bool
    {
        $identifier = $this->generateIdentifier($request, $key);
        $cacheKey = $this->cachePrefix . $identifier;
        
        Cache::forget($cacheKey);
        Cache::forget($cacheKey . ':reset');
        
        return true;
    }

    public function getRateLimitStatus(Request $request, string $key = null): array
    {
        $identifier = $this->generateIdentifier($request, $key);
        $cacheKey = $this->cachePrefix . $identifier;
        
        $attempts = Cache::get($cacheKey, 0);
        $resetTime = Cache::get($cacheKey . ':reset', null);
        
        return [
            'identifier' => $identifier,
            'current_attempts' => $attempts,
            'reset_time' => $resetTime,
            'is_blacklisted' => $this->isBlacklisted($request)
        ];
    }

    public function getBulkStatus(Request $request): array
    {
        $user = Auth::user();
        
        return [
            'api' => $this->getApiRateLimit($request),
            'auth' => $this->getAuthRateLimit($request),
            'upload' => $this->getFileUploadRateLimit($request),
            'export' => $this->getExportRateLimit($request),
            'email' => $this->getEmailRateLimit($request),
            'blacklisted' => $this->isBlacklisted($request),
            'user_tier' => $user?->tier ?? 'anonymous',
            'user_roles' => $user?->roles->pluck('name')->toArray() ?? []
        ];
    }

    public function getHourlyStats(): array
    {
        $stats = [];
        $hours = 24;
        
        for ($i = 0; $i < $hours; $i++) {
            $hour = Carbon::now()->subHours($i)->format('Y-m-d:H');
            $statsKey = $this->cachePrefix . 'stats:' . $hour;
            
            $hourStats = Cache::get($statsKey, [
                'total_requests' => 0,
                'blocked_requests' => 0,
                'unique_ips' => 0,
                'violations' => 0
            ]);
            
            $stats[$hour] = $hourStats;
        }
        
        return array_reverse($stats, true);
    }

    public function recordStats(Request $request, bool $blocked = false): void
    {
        $hour = Carbon::now()->format('Y-m-d:H');
        $statsKey = $this->cachePrefix . 'stats:' . $hour;
        $ipKey = $this->cachePrefix . 'ips:' . $hour;
        
        // Get current stats
        $stats = Cache::get($statsKey, [
            'total_requests' => 0,
            'blocked_requests' => 0,
            'unique_ips' => 0,
            'violations' => 0
        ]);
        
        // Update stats
        $stats['total_requests']++;
        if ($blocked) {
            $stats['blocked_requests']++;
        }
        
        // Track unique IPs for this hour
        $hourIps = Cache::get($ipKey, []);
        $ip = $request->ip();
        if (!in_array($ip, $hourIps)) {
            $hourIps[] = $ip;
            $stats['unique_ips'] = count($hourIps);
            Cache::put($ipKey, $hourIps, 61); // Store for just over an hour
        }
        
        Cache::put($statsKey, $stats, 61); // Store for just over an hour
    }

    public function getTopViolators(int $limit = 10): array
    {
        // This is a simplified implementation
        // In production, you'd want to use a more sophisticated approach
        // possibly with Redis sorted sets for better performance
        
        $violators = [];
        $pattern = $this->cachePrefix . 'violation:*';
        
        // This is a basic implementation - would need Redis SCAN in production
        return $violators;
    }

    private function generateIdentifier(Request $request, string $key = null): string
    {
        if ($key) {
            return $key;
        }
        
        $user = Auth::user();
        if ($user) {
            return 'user:' . $user->id;
        }
        
        // For anonymous users, use IP + User Agent hash for better uniqueness
        $fingerprint = $request->ip() . '|' . $request->header('User-Agent', 'unknown');
        return 'anon:' . hash('sha256', $fingerprint);
    }

    public function getRateLimitConfig(): array
    {
        return [
            'api' => [
                'admin' => ['limit' => 1000, 'window' => 1],
                'premium' => ['limit' => 500, 'window' => 1],
                'gold' => ['limit' => 300, 'window' => 1],
                'classic' => ['limit' => 200, 'window' => 1],
                'normal' => ['limit' => 100, 'window' => 1],
                'anonymous' => ['limit' => 20, 'window' => 1]
            ],
            'auth' => [
                'all' => ['limit' => 5, 'window' => 15]
            ],
            'upload' => [
                'admin' => ['limit' => 100, 'window' => 1],
                'premium' => ['limit' => 50, 'window' => 1],
                'gold' => ['limit' => 50, 'window' => 1],
                'normal' => ['limit' => 20, 'window' => 1],
                'anonymous' => ['limit' => 5, 'window' => 60]
            ],
            'export' => [
                'admin' => ['limit' => 50, 'window' => 60],
                'user' => ['limit' => 10, 'window' => 60],
                'anonymous' => ['limit' => 2, 'window' => 60]
            ],
            'email' => [
                'admin' => ['limit' => 1000, 'window' => 60],
                'user' => ['limit' => 10, 'window' => 60],
                'anonymous' => ['limit' => 1, 'window' => 60]
            ]
        ];
    }
}