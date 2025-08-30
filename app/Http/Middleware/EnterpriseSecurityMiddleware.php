<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Services\SecurityService;
use App\Models\SecurityEvent;
use App\Models\IpAccessControl;

/**
 * Enterprise Security Middleware
 * Advanced security controls with threat detection and IP filtering
 */
class EnterpriseSecurityMiddleware
{
    public function __construct(
        private SecurityService $securityService
    ) {}

    public function handle(Request $request, Closure $next, ...$guards)
    {
        $clientIp = $this->getClientIp($request);
        $userAgent = $request->userAgent();
        $path = $request->path();
        
        // 1. Check IP Access Control
        if (!$this->checkIpAccess($clientIp, $request)) {
            $this->logSecurityEvent('ip_blocked', $clientIp, $request);
            return response()->json(['error' => 'Access denied'], 403);
        }
        
        // 2. Rate Limiting Check
        if (!$this->checkRateLimit($clientIp, $request)) {
            $this->logSecurityEvent('rate_limit_exceeded', $clientIp, $request);
            return response()->json(['error' => 'Rate limit exceeded'], 429);
        }
        
        // 3. Suspicious Activity Detection
        if ($this->detectSuspiciousActivity($clientIp, $userAgent, $request)) {
            $this->logSecurityEvent('suspicious_activity', $clientIp, $request);
            return response()->json(['error' => 'Request blocked by security policy'], 403);
        }
        
        // 4. Geographic Restrictions (for admin routes)
        if ($this->isAdminRoute($path) && !$this->checkGeographicAccess($clientIp)) {
            $this->logSecurityEvent('geographic_restriction', $clientIp, $request);
            return response()->json(['error' => 'Access denied from this location'], 403);
        }
        
        // 5. Time-based Access Control
        if (!$this->checkTimeBasedAccess($request)) {
            $this->logSecurityEvent('time_restriction', $clientIp, $request);
            return response()->json(['error' => 'Access denied outside business hours'], 403);
        }
        
        // 6. Request Signature Validation (for API routes)
        if ($this->isApiRoute($path) && !$this->validateRequestSignature($request)) {
            $this->logSecurityEvent('invalid_signature', $clientIp, $request);
            return response()->json(['error' => 'Invalid request signature'], 401);
        }
        
        $response = $next($request);
        
        // 7. Response Security Headers
        $this->addSecurityHeaders($response);
        
        // 8. Log successful access
        $this->logAccessEvent($clientIp, $request, $response);
        
        return $response;
    }

    /**
     * Get real client IP address
     */
    private function getClientIp(Request $request): string
    {
        $headers = [
            'HTTP_CF_CONNECTING_IP',     // CloudFlare
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        ];
        
        foreach ($headers as $header) {
            $ip = $request->server($header);
            if (!empty($ip) && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return $ip;
            }
        }
        
        return $request->ip();
    }

    /**
     * Check IP access control
     */
    private function checkIpAccess(string $ip, Request $request): bool
    {
        // Check if IP is in blacklist
        if ($this->isBlacklistedIp($ip)) {
            return false;
        }
        
        // Check whitelist for admin routes
        if ($this->isAdminRoute($request->path())) {
            return $this->isWhitelistedIp($ip);
        }
        
        // Check for blocked countries
        if (!$this->isAllowedCountry($ip)) {
            return false;
        }
        
        return true;
    }

    /**
     * Check if IP is blacklisted
     */
    private function isBlacklistedIp(string $ip): bool
    {
        return Cache::remember("blacklist:{$ip}", 3600, function () use ($ip) {
            return IpAccessControl::where('ip_address', $ip)
                ->where('type', 'blacklist')
                ->where('is_active', true)
                ->exists();
        });
    }

    /**
     * Check if IP is whitelisted for admin access
     */
    private function isWhitelistedIp(string $ip): bool
    {
        return Cache::remember("whitelist:{$ip}", 3600, function () use ($ip) {
            return IpAccessControl::where('ip_address', $ip)
                ->where('type', 'whitelist')
                ->where('is_active', true)
                ->exists();
        });
    }

    /**
     * Check rate limiting
     */
    private function checkRateLimit(string $ip, Request $request): bool
    {
        $key = "rate_limit:{$ip}:" . $this->getRateLimitKey($request);
        $maxRequests = $this->getRateLimitMax($request);
        $timeWindow = $this->getRateLimitWindow($request);
        
        $currentRequests = Cache::get($key, 0);
        
        if ($currentRequests >= $maxRequests) {
            return false;
        }
        
        Cache::put($key, $currentRequests + 1, $timeWindow);
        return true;
    }

    /**
     * Get rate limit key based on route type
     */
    private function getRateLimitKey(Request $request): string
    {
        $path = $request->path();
        
        if (str_starts_with($path, 'api/')) {
            return 'api';
        } elseif (str_starts_with($path, 'admin/')) {
            return 'admin';
        } else {
            return 'web';
        }
    }

    /**
     * Get maximum requests per time window
     */
    private function getRateLimitMax(Request $request): int
    {
        return match ($this->getRateLimitKey($request)) {
            'api' => 1000,    // 1000 API requests per hour
            'admin' => 500,   // 500 admin requests per hour
            'web' => 200,     // 200 web requests per hour
            default => 100,
        };
    }

    /**
     * Get rate limit time window in seconds
     */
    private function getRateLimitWindow(Request $request): int
    {
        return 3600; // 1 hour
    }

    /**
     * Detect suspicious activity patterns
     */
    private function detectSuspiciousActivity(string $ip, ?string $userAgent, Request $request): bool
    {
        // Check for suspicious user agents
        if ($this->isSuspiciousUserAgent($userAgent)) {
            return true;
        }
        
        // Check for SQL injection attempts
        if ($this->detectSqlInjection($request)) {
            return true;
        }
        
        // Check for XSS attempts
        if ($this->detectXssAttempt($request)) {
            return true;
        }
        
        // Check for rapid requests pattern
        if ($this->detectRapidRequests($ip)) {
            return true;
        }
        
        // Check for directory traversal attempts
        if ($this->detectDirectoryTraversal($request)) {
            return true;
        }
        
        return false;
    }

    /**
     * Check for suspicious user agents
     */
    private function isSuspiciousUserAgent(?string $userAgent): bool
    {
        if (empty($userAgent)) {
            return true; // No user agent is suspicious
        }
        
        $suspiciousPatterns = [
            'bot', 'crawler', 'spider', 'scraper', 'wget', 'curl',
            'python', 'java', 'go-http-client', 'okhttp',
            'sqlmap', 'nmap', 'nikto', 'w3af'
        ];
        
        $userAgentLower = strtolower($userAgent);
        
        foreach ($suspiciousPatterns as $pattern) {
            if (str_contains($userAgentLower, $pattern)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Detect SQL injection attempts
     */
    private function detectSqlInjection(Request $request): bool
    {
        $sqlPatterns = [
            '/union\s+select/i',
            '/select\s+.*\s+from/i',
            '/insert\s+into/i',
            '/update\s+.*\s+set/i',
            '/delete\s+from/i',
            '/drop\s+table/i',
            '/or\s+1\s*=\s*1/i',
            '/and\s+1\s*=\s*1/i',
            '/\'.*or.*\'/i',
            '/".*or.*"/i',
        ];
        
        $input = json_encode($request->all());
        
        foreach ($sqlPatterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Detect XSS attempts
     */
    private function detectXssAttempt(Request $request): bool
    {
        $xssPatterns = [
            '/<script[^>]*>.*?<\/script>/is',
            '/javascript:/i',
            '/vbscript:/i',
            '/onload\s*=/i',
            '/onclick\s*=/i',
            '/onerror\s*=/i',
            '/<iframe[^>]*>/i',
            '/<object[^>]*>/i',
            '/<embed[^>]*>/i',
        ];
        
        $input = json_encode($request->all());
        
        foreach ($xssPatterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Detect rapid requests pattern
     */
    private function detectRapidRequests(string $ip): bool
    {
        $key = "rapid_requests:{$ip}";
        $requests = Cache::get($key, []);
        $now = time();
        
        // Remove requests older than 60 seconds
        $requests = array_filter($requests, fn($timestamp) => $now - $timestamp < 60);
        
        // Add current request
        $requests[] = $now;
        
        // Cache for 60 seconds
        Cache::put($key, $requests, 60);
        
        // Check if more than 20 requests in last 60 seconds
        return count($requests) > 20;
    }

    /**
     * Detect directory traversal attempts
     */
    private function detectDirectoryTraversal(Request $request): bool
    {
        $traversalPatterns = [
            '/\.\.\//i',
            '/\.\.\\\/i',
            '/%2e%2e%2f/i',
            '/%2e%2e\\/i',
            '/\.\.%2f/i',
            '/\.\.%5c/i',
        ];
        
        $url = $request->getRequestUri();
        $input = json_encode($request->all());
        
        foreach ($traversalPatterns as $pattern) {
            if (preg_match($pattern, $url) || preg_match($pattern, $input)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Check geographic access restrictions
     */
    private function checkGeographicAccess(string $ip): bool
    {
        // For demo purposes, allow all IPs
        // In production, integrate with GeoIP service
        $allowedCountries = ['MY', 'SG', 'TH', 'ID', 'PH']; // ASEAN countries
        
        try {
            $country = $this->getCountryByIp($ip);
            return in_array($country, $allowedCountries);
        } catch (\Exception $e) {
            // If geolocation fails, allow access but log
            Log::warning('Geolocation check failed', ['ip' => $ip, 'error' => $e->getMessage()]);
            return true;
        }
    }

    /**
     * Get country code by IP address
     */
    private function getCountryByIp(string $ip): string
    {
        return Cache::remember("geoip:{$ip}", 86400, function () use ($ip) {
            // This would integrate with a GeoIP service like MaxMind
            // For demo, return Malaysia
            return 'MY';
        });
    }

    /**
     * Check if country is allowed
     */
    private function isAllowedCountry(string $ip): bool
    {
        $blockedCountries = ['CN', 'RU', 'KP']; // Example blocked countries
        
        try {
            $country = $this->getCountryByIp($ip);
            return !in_array($country, $blockedCountries);
        } catch (\Exception $e) {
            return true; // Allow if geolocation fails
        }
    }

    /**
     * Check time-based access control
     */
    private function checkTimeBasedAccess(Request $request): bool
    {
        // Admin routes restricted to business hours
        if ($this->isAdminRoute($request->path())) {
            $hour = (int) date('H');
            return $hour >= 8 && $hour <= 18; // 8 AM to 6 PM
        }
        
        return true; // Allow all other routes 24/7
    }

    /**
     * Validate API request signature
     */
    private function validateRequestSignature(Request $request): bool
    {
        $signature = $request->header('X-Signature');
        
        if (!$signature) {
            return true; // Skip validation if no signature provided
        }
        
        // Generate expected signature
        $payload = $request->getContent();
        $secret = config('app.api_secret');
        $expectedSignature = hash_hmac('sha256', $payload, $secret);
        
        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Check if route is admin route
     */
    private function isAdminRoute(string $path): bool
    {
        return str_starts_with($path, 'admin/') || 
               str_starts_with($path, 'api/admin/') ||
               str_starts_with($path, 'api/v1/admin/');
    }

    /**
     * Check if route is API route
     */
    private function isApiRoute(string $path): bool
    {
        return str_starts_with($path, 'api/');
    }

    /**
     * Add security headers to response
     */
    private function addSecurityHeaders($response): void
    {
        $securityHeaders = [
            'X-Frame-Options' => 'DENY',
            'X-Content-Type-Options' => 'nosniff',
            'X-XSS-Protection' => '1; mode=block',
            'Strict-Transport-Security' => 'max-age=31536000; includeSubDomains',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Content-Security-Policy' => "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.tailwindcss.com https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:; connect-src 'self'",
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=()',
        ];
        
        foreach ($securityHeaders as $header => $value) {
            $response->header($header, $value);
        }
    }

    /**
     * Log security events
     */
    private function logSecurityEvent(string $type, string $ip, Request $request): void
    {
        try {
            SecurityEvent::create([
                'type' => $type,
                'ip_address' => $ip,
                'user_agent' => $request->userAgent(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'payload' => json_encode($request->except(['password', 'password_confirmation'])),
                'severity' => $this->getEventSeverity($type),
                'created_at' => now(),
            ]);
            
            Log::warning("Security event: {$type}", [
                'ip' => $ip,
                'url' => $request->fullUrl(),
                'user_agent' => $request->userAgent(),
            ]);
            
            // Send alert for high severity events
            if ($this->getEventSeverity($type) === 'high') {
                $this->securityService->sendSecurityAlert($type, $ip, $request);
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to log security event', [
                'type' => $type,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Log successful access events
     */
    private function logAccessEvent(string $ip, Request $request, $response): void
    {
        // Only log admin and API access for audit trail
        if ($this->isAdminRoute($request->path()) || $this->isApiRoute($request->path())) {
            Log::info('Access granted', [
                'ip' => $ip,
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'status' => $response->getStatusCode(),
                'user_id' => auth()->id(),
            ]);
        }
    }

    /**
     * Get event severity level
     */
    private function getEventSeverity(string $type): string
    {
        return match ($type) {
            'ip_blocked', 'suspicious_activity', 'invalid_signature' => 'high',
            'rate_limit_exceeded', 'geographic_restriction' => 'medium',
            'time_restriction' => 'low',
            default => 'medium',
        };
    }
}