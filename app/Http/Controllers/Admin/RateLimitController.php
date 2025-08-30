<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RateLimitService;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class RateLimitController extends Controller
{
    public function __construct(
        private RateLimitService $rateLimitService,
        private AuditLogService $auditService
    ) {
        $this->middleware(['auth', 'role:admin|super-admin']);
    }

    public function index()
    {
        $stats = $this->rateLimitService->getHourlyStats();
        $config = $this->rateLimitService->getRateLimitConfig();
        
        return view('admin.rate-limits.index', [
            'stats' => $stats,
            'config' => $config
        ]);
    }

    public function dashboard()
    {
        $stats = $this->rateLimitService->getHourlyStats();
        
        // Calculate summary stats
        $totalRequests = array_sum(array_column($stats, 'total_requests'));
        $blockedRequests = array_sum(array_column($stats, 'blocked_requests'));
        $blockRate = $totalRequests > 0 ? ($blockedRequests / $totalRequests) * 100 : 0;
        
        $summary = [
            'total_requests_24h' => $totalRequests,
            'blocked_requests_24h' => $blockedRequests,
            'block_rate_percentage' => round($blockRate, 2),
            'unique_ips_24h' => array_sum(array_column($stats, 'unique_ips')),
            'violations_24h' => array_sum(array_column($stats, 'violations'))
        ];

        return view('admin.rate-limits.dashboard', [
            'stats' => $stats,
            'summary' => $summary
        ]);
    }

    public function checkStatus(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string'
        ]);

        // Create a mock request to check status
        $mockRequest = Request::create('/', 'GET');
        $mockRequest->merge(['ip' => $request->identifier]);
        
        $status = $this->rateLimitService->getBulkStatus($mockRequest);
        
        return response()->json($status);
    }

    public function clearLimit(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'type' => 'nullable|string'
        ]);

        try {
            // Create a mock request
            $mockRequest = Request::create('/', 'GET');
            $mockRequest->merge(['ip' => $request->identifier]);
            
            $cleared = $this->rateLimitService->clearRateLimit($mockRequest, $request->type);
            
            if ($cleared) {
                // Log the action
                $this->auditService->log(
                    'rate_limit_cleared',
                    metadata: [
                        'identifier' => $request->identifier,
                        'type' => $request->type ?? 'all'
                    ]
                );

                return response()->json([
                    'success' => true,
                    'message' => 'Rate limit cleared successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to clear rate limit'
                ], 500);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error clearing rate limit: ' . $e->getMessage()
            ], 500);
        }
    }

    public function blacklistStatus(Request $request)
    {
        $request->validate([
            'ip' => 'required|ip'
        ]);

        $mockRequest = Request::create('/', 'GET');
        $mockRequest->merge(['ip' => $request->ip]);
        
        $isBlacklisted = $this->rateLimitService->isBlacklisted($mockRequest);
        
        return response()->json([
            'ip' => $request->ip,
            'is_blacklisted' => $isBlacklisted
        ]);
    }

    public function violators()
    {
        $violators = $this->rateLimitService->getTopViolators(20);
        
        return view('admin.rate-limits.violators', [
            'violators' => $violators
        ]);
    }

    public function testRateLimit(Request $request)
    {
        $request->validate([
            'type' => 'required|in:api,auth,upload,export,email',
            'count' => 'required|integer|min:1|max:100'
        ]);

        $results = [];
        $type = $request->type;
        
        // Simulate multiple requests
        for ($i = 1; $i <= $request->count; $i++) {
            $testRequest = Request::create('/test', 'POST');
            $testRequest->merge(['test_request' => true]);
            
            $rateLimit = match($type) {
                'api' => $this->rateLimitService->getApiRateLimit($testRequest),
                'auth' => $this->rateLimitService->getAuthRateLimit($testRequest),
                'upload' => $this->rateLimitService->getFileUploadRateLimit($testRequest),
                'export' => $this->rateLimitService->getExportRateLimit($testRequest),
                'email' => $this->rateLimitService->getEmailRateLimit($testRequest)
            };
            
            $results[] = [
                'request_number' => $i,
                'allowed' => $rateLimit['allowed'],
                'attempts_left' => $rateLimit['attempts_left'],
                'retry_after' => $rateLimit['retry_after']
            ];

            // Stop if we hit the limit
            if (!$rateLimit['allowed']) {
                break;
            }
        }

        // Log the test
        $this->auditService->log(
            'rate_limit_test',
            metadata: [
                'type' => $type,
                'test_count' => $request->count,
                'results_count' => count($results)
            ]
        );

        return response()->json([
            'type' => $type,
            'test_count' => $request->count,
            'results' => $results
        ]);
    }

    public function exportStats(Request $request)
    {
        $request->validate([
            'format' => 'required|in:json,csv',
            'hours' => 'nullable|integer|min:1|max:168' // Max 1 week
        ]);

        $hours = $request->hours ?? 24;
        $stats = $this->rateLimitService->getHourlyStats();
        
        // Take only the requested number of hours
        $stats = array_slice($stats, 0, $hours, true);

        if ($request->format === 'csv') {
            $csv = "Hour,Total Requests,Blocked Requests,Unique IPs,Violations,Block Rate\n";
            
            foreach ($stats as $hour => $data) {
                $blockRate = $data['total_requests'] > 0 
                    ? round(($data['blocked_requests'] / $data['total_requests']) * 100, 2)
                    : 0;
                    
                $csv .= sprintf(
                    "%s,%d,%d,%d,%d,%.2f%%\n",
                    $hour,
                    $data['total_requests'],
                    $data['blocked_requests'],
                    $data['unique_ips'],
                    $data['violations'],
                    $blockRate
                );
            }

            return response($csv)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="rate_limit_stats_' . now()->format('Y-m-d_H-i') . '.csv"');
        } else {
            return response()->json($stats)
                ->header('Content-Disposition', 'attachment; filename="rate_limit_stats_' . now()->format('Y-m-d_H-i') . '.json"');
        }
    }

    public function settings()
    {
        $config = $this->rateLimitService->getRateLimitConfig();
        
        return view('admin.rate-limits.settings', [
            'config' => $config
        ]);
    }

    public function updateSettings(Request $request)
    {
        // In a real implementation, you would validate and update rate limit settings
        // This would typically be stored in a database table or configuration file
        
        $request->validate([
            'settings' => 'required|array',
            'settings.*.limit' => 'required|integer|min:1',
            'settings.*.window' => 'required|integer|min:1'
        ]);

        // Log the settings change
        $this->auditService->logSettingsChange(
            'rate_limits',
            [], // old settings would be loaded from storage
            $request->settings,
            'rate_limiting'
        );

        return redirect()->back()->with('success', 'Rate limit settings updated successfully.');
    }
}