<?php

namespace App\Http\Middleware;

use App\Services\RateLimitService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class RateLimitMiddleware
{
    public function __construct(
        private RateLimitService $rateLimitService
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $type = 'api'): Response
    {
        // Temporary bypass for admin login during testing
        if ($request->is('admin/login') && $type === 'auth') {
            return $next($request);
        }
        
        // Check if IP is blacklisted
        if ($this->rateLimitService->isBlacklisted($request)) {
            return $this->rateLimitResponse('IP temporarily blacklisted due to violations', 429);
        }

        // Get rate limit based on type
        $rateLimit = match($type) {
            'api' => $this->rateLimitService->getApiRateLimit($request),
            'auth' => $this->rateLimitService->getAuthRateLimit($request),
            'upload' => $this->rateLimitService->getFileUploadRateLimit($request),
            'export' => $this->rateLimitService->getExportRateLimit($request),
            'email' => $this->rateLimitService->getEmailRateLimit($request),
            default => $this->rateLimitService->getApiRateLimit($request)
        };

        // Record stats
        $this->rateLimitService->recordStats($request, !$rateLimit['allowed']);

        if (!$rateLimit['allowed']) {
            // Record violation
            $this->rateLimitService->recordViolation($request, $type);
            
            return $this->rateLimitResponse(
                'Rate limit exceeded. Please try again in ' . $rateLimit['retry_after'] . ' seconds.',
                429,
                $rateLimit
            );
        }

        $response = $next($request);

        // Add rate limit headers
        if ($response instanceof Response) {
            $response->headers->set('X-RateLimit-Limit', $rateLimit['max_attempts']);
            $response->headers->set('X-RateLimit-Remaining', $rateLimit['attempts_left']);
            $response->headers->set('X-RateLimit-Reset', $rateLimit['reset_time']);
        }

        return $response;
    }

    private function rateLimitResponse(string $message, int $status, array $rateLimit = []): JsonResponse
    {
        $response = [
            'error' => $message,
            'status_code' => $status,
        ];

        if (!empty($rateLimit)) {
            $response['rate_limit'] = [
                'max_attempts' => $rateLimit['max_attempts'],
                'attempts_left' => $rateLimit['attempts_left'],
                'retry_after' => $rateLimit['retry_after'],
                'reset_time' => $rateLimit['reset_time']
            ];
        }

        $jsonResponse = response()->json($response, $status);
        
        if (!empty($rateLimit)) {
            $jsonResponse->headers->set('X-RateLimit-Limit', $rateLimit['max_attempts']);
            $jsonResponse->headers->set('X-RateLimit-Remaining', $rateLimit['attempts_left']);
            $jsonResponse->headers->set('X-RateLimit-Reset', $rateLimit['reset_time']);
            $jsonResponse->headers->set('Retry-After', $rateLimit['retry_after']);
        }

        return $jsonResponse;
    }
}
