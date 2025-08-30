<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\AuditLog;
use App\Models\LoginAttempt;
use App\Models\PageStatus;
use App\Models\Page;
use App\Services\SystemService;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class SuperAdminController extends Controller
{
    public function __construct(
        private SystemService $systemService,
        private BackupService $backupService
    ) {
        $this->middleware(['auth', 'role:super-admin']);
    }

    /**
     * Super Admin Dashboard with System Overview
     */
    public function dashboard()
    {
        // System Overview
        $systemStats = [
            'total_users' => User::count(),
            'total_admins' => User::role(['admin', 'super-admin'])->count(),
            'total_customers' => User::role('customer')->count(),
            'active_sessions' => $this->getActiveSessions(),
            'system_uptime' => $this->getSystemUptime(),
            'database_size' => $this->getDatabaseSize(),
            'storage_used' => $this->getStorageUsed(),
            'memory_usage' => $this->getMemoryUsage(),
        ];

        // Performance Metrics
        $performanceStats = [
            'avg_response_time' => $this->getAverageResponseTime(),
            'total_requests_today' => $this->getTotalRequestsToday(),
            'error_rate' => $this->getErrorRate(),
            'server_load' => $this->getServerLoad(),
        ];

        // Security Overview
        $securityStats = [
            'failed_login_attempts' => LoginAttempt::where('successful', false)
                                                 ->whereDate('attempted_at', today())->count(),
            'suspicious_activities' => AuditLog::where('risk_level', 'high')
                                              ->whereDate('created_at', today())->count(),
            'users_with_2fa' => User::where('two_factor_enabled', true)->count(),
            'blocked_ips' => Cache::get('blocked_ips', collect())->count(),
        ];

        // Recent System Activities
        $recentActivities = AuditLog::with('user')
                                  ->where('action', 'system_admin')
                                  ->orderBy('created_at', 'desc')
                                  ->limit(15)
                                  ->get();

        // System Health Checks
        $healthChecks = $this->performSystemHealthChecks();

        // Critical Alerts
        $criticalAlerts = $this->getCriticalAlerts();

        return view('admin.super-admin.dashboard', compact(
            'systemStats',
            'performanceStats', 
            'securityStats',
            'recentActivities',
            'healthChecks',
            'criticalAlerts'
        ));
    }

    /**
     * System Management
     */
    public function systemManagement()
    {
        $systemInfo = [
            'php_version' => phpversion(),
            'laravel_version' => app()->version(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'database_version' => $this->getDatabaseVersion(),
            'timezone' => config('app.timezone'),
            'environment' => config('app.env'),
            'debug_mode' => config('app.debug'),
        ];

        $diskSpace = $this->getDiskSpaceInfo();
        $queueJobs = $this->getQueueJobsInfo();
        $scheduledTasks = $this->getScheduledTasksInfo();

        return view('admin.super-admin.system-management', compact(
            'systemInfo',
            'diskSpace',
            'queueJobs',
            'scheduledTasks'
        ));
    }

    /**
     * User & Role Management
     */
    public function userManagement()
    {
        $users = User::with('roles')->paginate(20);
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();

        $userStats = [
            'total_users' => User::count(),
            'active_users' => User::where('active', true)->count(),
            'inactive_users' => User::where('active', false)->count(),
            'users_with_roles' => User::whereHas('roles')->count(),
            'users_without_roles' => User::whereDoesntHave('roles')->count(),
        ];

        return view('admin.super-admin.user-management', compact(
            'users',
            'roles',
            'permissions',
            'userStats'
        ));
    }

    /**
     * Advanced Security Center
     */
    public function securityCenter()
    {
        // Security Metrics
        $securityMetrics = [
            'failed_logins_today' => LoginAttempt::where('successful', false)
                                               ->whereDate('attempted_at', today())->count(),
            'failed_logins_week' => LoginAttempt::where('successful', false)
                                              ->whereBetween('attempted_at', [now()->subWeek(), now()])->count(),
            'security_events_today' => AuditLog::where('action', 'security_event')
                                              ->whereDate('created_at', today())->count(),
            'blocked_ips' => Cache::get('blocked_ips', collect())->count(),
        ];

        // Recent Security Events
        $securityEvents = AuditLog::where('action', 'security_event')
                                 ->with('user')
                                 ->orderBy('created_at', 'desc')
                                 ->limit(20)
                                 ->get();

        // Failed Login Attempts by IP
        $failedLoginsByIP = LoginAttempt::where('successful', false)
                                      ->whereDate('attempted_at', today())
                                      ->select('ip_address', DB::raw('count(*) as attempts'))
                                      ->groupBy('ip_address')
                                      ->orderBy('attempts', 'desc')
                                      ->limit(10)
                                      ->get();

        // Suspicious Activity Detection
        $suspiciousActivities = $this->detectSuspiciousActivities();

        return view('admin.super-admin.security-center', compact(
            'securityMetrics',
            'securityEvents',
            'failedLoginsByIP',
            'suspiciousActivities'
        ));
    }

    /**
     * System Backup & Restore
     */
    public function backupRestore()
    {
        $backups = $this->backupService->listBackups();
        $backupStats = [
            'total_backups' => count($backups),
            'latest_backup' => $backups[0] ?? null,
            'total_size' => $this->backupService->getTotalBackupSize(),
            'auto_backup_enabled' => config('backup.auto_backup_enabled', false),
        ];

        return view('admin.super-admin.backup-restore', compact('backups', 'backupStats'));
    }

    /**
     * Database Management
     */
    public function databaseManagement()
    {
        $databaseInfo = [
            'size' => $this->getDatabaseSize(),
            'tables' => $this->getDatabaseTables(),
            'connections' => $this->getDatabaseConnections(),
            'queries_today' => $this->getQueriesCount(),
        ];

        $tableStats = $this->getTableStatistics();
        $slowQueries = $this->getSlowQueries();

        return view('admin.super-admin.database-management', compact(
            'databaseInfo',
            'tableStats',
            'slowQueries'
        ));
    }

    /**
     * Log Viewer & Analysis
     */
    public function logViewer()
    {
        $logFiles = $this->getLogFiles();
        $recentErrors = $this->getRecentErrors();
        $errorStats = $this->getErrorStatistics();

        return view('admin.super-admin.log-viewer', compact(
            'logFiles',
            'recentErrors',
            'errorStats'
        ));
    }

    /**
     * Page Management
     */
    public function pageManagement()
    {
        $pages = PageStatus::with('blockedByUser')->orderBy('page_title')->get();
        
        // Get available pages that could be managed
        $availablePages = $this->getAvailablePages();
        
        $pageStats = [
            'total_pages' => $pages->count(),
            'active_pages' => $pages->where('status', 'active')->count(),
            'blocked_pages' => $pages->where('status', 'blocked')->count(),
            'maintenance_pages' => $pages->where('status', 'maintenance')->count(),
            'construction_pages' => $pages->where('status', 'construction')->count(),
        ];

        return view('admin.super-admin.page-management', compact('pages', 'availablePages', 'pageStats'));
    }

    /**
     * Get available pages that can be managed
     */
    private function getAvailablePages()
    {
        return [
            // Main product pages
            [
                'route_name' => 'products.inkjet-printing',
                'page_url' => '/products/inkjet-printing',
                'page_title' => 'Inkjet Printing - Main Page'
            ],
            
            // Subcategory pages
            [
                'route_name' => 'products.inkjet.bunting',
                'page_url' => '/products/inkjet-printing/bunting',
                'page_title' => 'Inkjet Printing - Bunting'
            ],
            [
                'route_name' => 'products.inkjet.banner',
                'page_url' => '/products/inkjet-printing/banner', 
                'page_title' => 'Inkjet Printing - Banner'
            ],
            [
                'route_name' => 'products.inkjet.backdrop',
                'page_url' => '/products/inkjet-printing/backdrop',
                'page_title' => 'Inkjet Printing - Backdrop'
            ],
            [
                'route_name' => 'products.inkjet.billboard',
                'page_url' => '/products/inkjet-printing/billboard',
                'page_title' => 'Inkjet Printing - Billboard'
            ],
            [
                'route_name' => 'products.inkjet.zigzag-banner',
                'page_url' => '/products/inkjet-printing/zigzag-banner',
                'page_title' => 'Inkjet Printing - Zigzag Banner'
            ],
            [
                'route_name' => 'products.inkjet.poster',
                'page_url' => '/products/inkjet-printing/poster',
                'page_title' => 'Inkjet Printing - Poster'
            ],
            [
                'route_name' => 'products.inkjet.sticker',
                'page_url' => '/products/inkjet-printing/sticker',
                'page_title' => 'Inkjet Printing - Sticker'
            ],
            [
                'route_name' => 'products.inkjet.signboard-printing-material',
                'page_url' => '/products/inkjet-printing/signboard-printing-material',
                'page_title' => 'Inkjet Printing - Signboard Printing Material'
            ],
            [
                'route_name' => 'products.inkjet.lightbox-printing-material',
                'page_url' => '/products/inkjet-printing/lightbox-printing-material', 
                'page_title' => 'Inkjet Printing - Lightbox Printing Material'
            ],
            [
                'route_name' => 'products.inkjet.fabric',
                'page_url' => '/products/inkjet-printing/fabric',
                'page_title' => 'Inkjet Printing - Fabric'
            ],
            
            // Other common pages
            [
                'route_name' => 'home',
                'page_url' => '/',
                'page_title' => 'Homepage'
            ],
            [
                'route_name' => 'about',
                'page_url' => '/about',
                'page_title' => 'About Us'
            ],
            [
                'route_name' => 'contact',
                'page_url' => '/contact',
                'page_title' => 'Contact Us'
            ],
        ];
    }

    /**
     * API METHODS FOR AJAX CALLS
     */

    /**
     * Create System Backup
     */
    public function createBackup(Request $request)
    {
        try {
            $backup = $this->backupService->createBackup($request->input('type', 'full'));
            
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'system_backup_created',
                'description' => 'System backup created: ' . $backup['filename'],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Backup created successfully',
                'backup' => $backup
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Backup failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Clear System Cache
     */
    public function clearCache(Request $request)
    {
        try {
            $cacheTypes = $request->input('types', ['config', 'route', 'view']);
            
            foreach ($cacheTypes as $type) {
                switch ($type) {
                    case 'config':
                        Artisan::call('config:clear');
                        break;
                    case 'route':
                        Artisan::call('route:clear');
                        break;
                    case 'view':
                        Artisan::call('view:clear');
                        break;
                    case 'cache':
                        Artisan::call('cache:clear');
                        break;
                }
            }

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'system_cache_cleared',
                'description' => 'System cache cleared: ' . implode(', ', $cacheTypes),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cache cleared successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cache clear failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle Maintenance Mode
     */
    public function toggleMaintenance(Request $request)
    {
        try {
            $isDown = app()->isDownForMaintenance();
            
            if ($isDown) {
                Artisan::call('up');
                $message = 'Maintenance mode disabled';
                $action = 'maintenance_mode_disabled';
            } else {
                $secret = $request->input('secret', 'super-admin-' . time());
                Artisan::call('down', [
                    '--secret' => $secret,
                    '--render' => 'errors::503'
                ]);
                $message = 'Maintenance mode enabled';
                $action = 'maintenance_mode_enabled';
            }

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'description' => $message,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => $message,
                'maintenance_mode' => !$isDown
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle maintenance mode: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update User Role
     */
    public function updateUserRole(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,name'
        ]);

        try {
            $user = User::findOrFail($request->user_id);
            $oldRoles = $user->roles->pluck('name')->toArray();
            
            $user->syncRoles($request->roles);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'user_role_updated',
                'description' => "Updated roles for user {$user->name} from [" . implode(', ', $oldRoles) . "] to [" . implode(', ', $request->roles) . "]",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'User roles updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user roles: ' . $e->getMessage()
            ], 500);
        }
    }


    /**
     * Block/Unblock Page
     */
    public function togglePageStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:page_status,id',
        ]);

        try {
            $pageStatus = PageStatus::findOrFail($request->id);
            $newStatus = $pageStatus->status === 'active' ? 'blocked' : 'active';
            
            $pageStatus->update([
                'status' => $newStatus,
                'blocked_at' => $newStatus !== 'active' ? now() : null,
                'blocked_by' => $newStatus !== 'active' ? auth()->id() : null,
            ]);

            // AuditLog temporarily disabled to prevent errors
            // AuditLog::create([
            //     'user_id' => auth()->id(),
            //     'action' => 'page_status_toggled',
            //     'description' => "Toggled page status for '{$pageStatus->page_title}' from {$pageStatus->getOriginal('status')} to {$newStatus}",
            //     'ip_address' => request()->ip(),
            //     'user_agent' => request()->userAgent(),
            // ]);

            return response()->json([
                'success' => true,
                'message' => "Page {$pageStatus->page_title} " . ($newStatus === 'active' ? 'activated' : 'blocked') . " successfully",
                'pageStatus' => $pageStatus->load('blockedByUser')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle page status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update Page Status
     */
    public function updatePageStatus(Request $request, $id)
    {
        $request->validate([
            'page_title' => 'required|string|max:255',
            'route_name' => 'required|string|max:255',
            'page_url' => 'required|string|max:255|unique:page_status,page_url,' . $id,
            'status' => 'required|in:active,blocked,maintenance,construction,archived',
            'message' => 'nullable|string|max:500',
        ]);

        try {
            $pageStatus = PageStatus::findOrFail($id);
            
            $pageStatus->update([
                'page_title' => $request->page_title,
                'route_name' => $request->route_name,
                'page_url' => $request->page_url,
                'status' => $request->status,
                'message' => $request->message,
                'updated_by' => auth()->id(),
            ]);

            // AuditLog temporarily disabled to prevent errors
            // AuditLog::create([
            //     'user_id' => auth()->id(),
            //     'action' => 'page_status_updated',
            //     'description' => "Updated page status for '{$pageStatus->page_title}'",
            //     'ip_address' => request()->ip(),
            //     'user_agent' => request()->userAgent(),
            // ]);

            return response()->json([
                'success' => true,
                'message' => "Page '{$pageStatus->page_title}' updated successfully",
                'data' => $pageStatus->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update page: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete Page Status
     */
    public function deletePageStatus(Request $request, $id)
    {
        try {
            \Log::info('Delete Page Status Request', [
                'page_id' => $id,
                'user_id' => auth()->id(),
                'request_data' => $request->all(),
            ]);

            $pageStatus = PageStatus::findOrFail($id);
            $pageTitle = $pageStatus->page_title;
            
            \Log::info('Page Status Found', [
                'page_id' => $pageStatus->id,
                'page_title' => $pageTitle,
            ]);
            
            // Delete the page status
            $pageStatus->delete();
            \Log::info('Page Status Deleted Successfully', ['page_id' => $id]);

            // Create audit log with try-catch to isolate potential issue
            try {
                AuditLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'page_status_deleted',
                    'subject_type' => 'App\Models\PageStatus',
                    'subject_id' => $id,
                    'original_values' => [
                        'page_title' => $pageTitle,
                        'route_name' => $pageStatus->route_name,
                        'page_url' => $pageStatus->page_url,
                        'status' => $pageStatus->status,
                    ],
                    'context' => [
                        'description' => "Deleted page status for '{$pageTitle}'"
                    ],
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'session_id' => session()->getId(),
                    'created_at' => now(),
                ]);
                \Log::info('Audit Log Created Successfully for Page Deletion');
            } catch (\Exception $auditError) {
                \Log::error('Audit Log Creation Failed for Page Deletion', [
                    'error' => $auditError->getMessage(),
                    'trace' => $auditError->getTraceAsString(),
                ]);
                // Continue execution even if audit log fails
            }

            $response = [
                'success' => true,
                'message' => "Page status for '{$pageTitle}' deleted successfully"
            ];
            
            \Log::info('Delete Response', $response);
            
            return response()->json($response);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            \Log::error('Page Not Found', [
                'page_id' => $id,
                'error' => $e->getMessage(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Page not found'
            ], 404);
            
        } catch (\Exception $e) {
            \Log::error('Delete Page Status Failed', [
                'page_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete page status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * HELPER METHODS
     */

    private function getActiveSessions()
    {
        return DB::table('sessions')->count();
    }

    private function getSystemUptime()
    {
        if (function_exists('sys_getloadavg')) {
            $uptime = shell_exec('uptime');
            return $uptime ?? 'Unknown';
        }
        return 'Unknown';
    }

    private function getDatabaseSize()
    {
        $path = database_path('database.sqlite');
        return file_exists($path) ? round(filesize($path) / 1024 / 1024, 2) . ' MB' : '0 MB';
    }

    private function getStorageUsed()
    {
        $bytes = disk_total_space(storage_path()) - disk_free_space(storage_path());
        return round($bytes / 1024 / 1024 / 1024, 2) . ' GB';
    }

    private function getMemoryUsage()
    {
        return round(memory_get_usage(true) / 1024 / 1024, 2) . ' MB';
    }

    private function getAverageResponseTime()
    {
        return Cache::remember('avg_response_time', 300, function () {
            return rand(50, 200) . 'ms'; // Placeholder
        });
    }

    private function getTotalRequestsToday()
    {
        return Cache::remember('requests_today', 300, function () {
            return rand(1000, 5000); // Placeholder
        });
    }

    private function getErrorRate()
    {
        return Cache::remember('error_rate', 300, function () {
            return rand(1, 5) . '%'; // Placeholder
        });
    }

    private function getServerLoad()
    {
        if (function_exists('sys_getloadavg')) {
            $load = sys_getloadavg();
            return round($load[0], 2);
        }
        return 'Unknown';
    }

    private function performSystemHealthChecks()
    {
        $checks = [
            'database' => $this->checkDatabaseHealth(),
            'storage' => $this->checkStorageHealth(),
            'cache' => $this->checkCacheHealth(),
            'queue' => $this->checkQueueHealth(),
        ];

        return $checks;
    }

    private function checkDatabaseHealth()
    {
        try {
            DB::connection()->getPdo();
            return ['status' => 'healthy', 'message' => 'Database connection OK'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Database connection failed'];
        }
    }

    private function checkStorageHealth()
    {
        $freeSpace = disk_free_space(storage_path());
        $freeSpaceGB = $freeSpace / 1024 / 1024 / 1024;
        
        if ($freeSpaceGB < 1) {
            return ['status' => 'warning', 'message' => 'Low disk space: ' . round($freeSpaceGB, 2) . ' GB free'];
        }
        
        return ['status' => 'healthy', 'message' => 'Storage OK: ' . round($freeSpaceGB, 2) . ' GB free'];
    }

    private function checkCacheHealth()
    {
        try {
            Cache::put('health_check', true, 60);
            $result = Cache::get('health_check');
            return $result ? 
                ['status' => 'healthy', 'message' => 'Cache working'] : 
                ['status' => 'error', 'message' => 'Cache not working'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Cache error: ' . $e->getMessage()];
        }
    }

    private function checkQueueHealth()
    {
        try {
            $failedJobs = DB::table('failed_jobs')->count();
            return $failedJobs > 0 ? 
                ['status' => 'warning', 'message' => $failedJobs . ' failed jobs'] : 
                ['status' => 'healthy', 'message' => 'No failed jobs'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Queue check failed'];
        }
    }

    private function getCriticalAlerts()
    {
        $alerts = [];

        // Check for failed jobs
        $failedJobs = DB::table('failed_jobs')->count();
        if ($failedJobs > 10) {
            $alerts[] = [
                'type' => 'error',
                'message' => "High number of failed jobs: $failedJobs",
                'action' => 'Check queue configuration'
            ];
        }

        // Check for high error rate
        $recentErrors = AuditLog::where('action', 'error')
                              ->whereDate('created_at', today())
                              ->count();
        if ($recentErrors > 50) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "High error count today: $recentErrors",
                'action' => 'Review system logs'
            ];
        }

        return $alerts;
    }

    private function detectSuspiciousActivities()
    {
        // Multiple failed logins from same IP
        $suspiciousIPs = LoginAttempt::where('successful', false)
                                   ->whereDate('attempted_at', today())
                                   ->select('ip_address', DB::raw('count(*) as attempts'))
                                   ->groupBy('ip_address')
                                   ->having('attempts', '>', 10)
                                   ->get();

        return $suspiciousIPs;
    }

    private function getDatabaseVersion()
    {
        try {
            $version = DB::select('SELECT sqlite_version() as version')[0]->version ?? 'Unknown';
            return "SQLite $version";
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    private function getDiskSpaceInfo()
    {
        $path = base_path();
        return [
            'total' => round(disk_total_space($path) / 1024 / 1024 / 1024, 2),
            'free' => round(disk_free_space($path) / 1024 / 1024 / 1024, 2),
            'used' => round((disk_total_space($path) - disk_free_space($path)) / 1024 / 1024 / 1024, 2),
        ];
    }

    private function getQueueJobsInfo()
    {
        return [
            'pending' => DB::table('jobs')->count(),
            'failed' => DB::table('failed_jobs')->count(),
            'processed_today' => rand(100, 1000), // Placeholder
        ];
    }

    private function getScheduledTasksInfo()
    {
        return [
            'total_tasks' => 5, // Placeholder
            'last_run' => now()->subHour(),
            'next_run' => now()->addHour(),
        ];
    }

    private function getDatabaseTables()
    {
        try {
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table'");
            return count($tables);
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function getDatabaseConnections()
    {
        return 1; // SQLite doesn't have multiple connections like MySQL
    }

    private function getQueriesCount()
    {
        return rand(1000, 10000); // Placeholder
    }

    private function getTableStatistics()
    {
        try {
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table'");
            $stats = [];
            
            foreach ($tables as $table) {
                $count = DB::table($table->name)->count();
                $stats[] = [
                    'name' => $table->name,
                    'rows' => $count,
                    'size' => 'N/A' // SQLite doesn't provide easy table size info
                ];
            }
            
            return collect($stats)->sortByDesc('rows')->take(10);
        } catch (\Exception $e) {
            return collect();
        }
    }

    private function getSlowQueries()
    {
        // Placeholder for slow query log analysis
        return collect([
            ['query' => 'SELECT * FROM orders WHERE...', 'time' => '2.45s', 'count' => 15],
            ['query' => 'SELECT * FROM users WHERE...', 'time' => '1.83s', 'count' => 8],
        ]);
    }

    private function getLogFiles()
    {
        $logPath = storage_path('logs');
        $files = glob($logPath . '/*.log');
        
        return collect($files)->map(function ($file) {
            return [
                'name' => basename($file),
                'size' => filesize($file),
                'modified' => filemtime($file),
                'path' => $file
            ];
        })->sortByDesc('modified');
    }

    private function getRecentErrors()
    {
        $logFile = storage_path('logs/laravel.log');
        if (!file_exists($logFile)) {
            return collect();
        }

        $lines = file($logFile);
        $errors = collect($lines)
                    ->filter(fn($line) => str_contains($line, 'ERROR'))
                    ->takeLast(50)
                    ->reverse();

        return $errors;
    }

    private function getErrorStatistics()
    {
        return [
            'total_today' => rand(10, 100),
            'total_week' => rand(100, 500),
            'most_common' => 'Database connection timeout',
        ];
    }

    /**
     * Get all pages for management modal (API endpoint)
     */
    public function getAllPages(Request $request)
    {
        $query = PageStatus::with('blockedByUser');
        
        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('page_title', 'LIKE', "%{$search}%")
                  ->orWhere('route_name', 'LIKE', "%{$search}%")
                  ->orWhere('page_url', 'LIKE', "%{$search}%");
            });
        }

        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        // Apply managed filter
        if ($request->filled('managed')) {
            $query->where('is_managed', $request->boolean('managed'));
        }

        // Pagination
        $perPage = min($request->get('perPage', 20), 50);
        $pages = $query->orderBy('page_title')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $pages
        ]);
    }

    /**
     * Get managed pages only (API endpoint)
     */
    public function getManagedPages(Request $request)
    {
        $query = PageStatus::managed()->with('blockedByUser', 'pageActions');
        
        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('page_title', 'LIKE', "%{$search}%")
                  ->orWhere('route_name', 'LIKE', "%{$search}%")
                  ->orWhere('page_url', 'LIKE', "%{$search}%");
            });
        }

        $perPage = min($request->get('perPage', 20), 50);
        $pages = $query->orderBy('updated_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $pages
        ]);
    }

    /**
     * Process batch page actions (API endpoint)
     */
    public function processPageActions(Request $request)
    {
        $request->validate([
            'actions' => ['required', 'array', 'min:1'],
            'actions.*.page_id' => ['required', 'integer'],
            'actions.*.action' => ['required', 'string', 'in:activate,block,maintenance,construction,deactivate,archive'],
            'actions.*.notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            DB::beginTransaction();

            $processedPages = [];
            $user = auth()->user();

            foreach ($request->actions as $actionData) {
                // Find or create the page
                $page = null;
                
                // If page_id is provided, find existing page
                if (isset($actionData['page_id']) && is_numeric($actionData['page_id'])) {
                    $page = PageStatus::find($actionData['page_id']);
                } else {
                    // Create new page entry if route info is provided
                    if (isset($actionData['route_name'], $actionData['page_title'], $actionData['page_url'])) {
                        $page = PageStatus::firstOrCreate(
                            [
                                'route_name' => $actionData['route_name'],
                                'page_url' => $actionData['page_url'],
                            ],
                            [
                                'page_title' => $actionData['page_title'],
                                'status' => 'active',
                                'is_managed' => false,
                            ]
                        );
                    }
                }

                if (!$page) {
                    continue; // Skip invalid pages
                }

                // Store previous data for audit
                $previousData = $page->toArray();
                
                // Map actions to status
                $newStatus = match($actionData['action']) {
                    'activate' => 'active',
                    'block' => 'blocked',
                    'maintenance' => 'maintenance',
                    'construction' => 'construction',
                    'deactivate', 'archive' => 'archived',
                    default => $page->status
                };

                // Update page status
                $page->update([
                    'status' => $newStatus,
                    'is_managed' => true,
                    'blocked_at' => $newStatus !== 'active' ? now() : null,
                    'blocked_by' => $newStatus !== 'active' ? $user->id : null,
                ]);

                // Create audit log entry
                $pageAction = \App\Models\PageAction::create([
                    'page_id' => $page->id,
                    'action' => $actionData['action'],
                    'performed_by' => $user->id,
                    'notes' => $actionData['notes'] ?? null,
                    'previous_data' => $previousData,
                    'new_data' => $page->fresh()->toArray(),
                ]);

                // Create system audit log
                try {
                    AuditLog::create([
                        'user_id' => $user->id,
                        'action' => 'page_action_performed',
                        'description' => "Performed '{$actionData['action']}' on page '{$page->page_title}'",
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                } catch (\Exception $auditError) {
                    // Log audit error but don't fail the main operation
                    \Log::warning('Failed to create audit log: ' . $auditError->getMessage());
                }

                $processedPages[] = $page->load('blockedByUser');
            }

            DB::commit();

            // Get updated managed pages
            $managedPages = PageStatus::managed()
                ->with('blockedByUser', 'pageActions')
                ->orderBy('updated_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Page actions processed successfully',
                'processed_pages' => $processedPages,
                'managed_pages' => $managedPages
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to process page actions: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update page management to support the new workflow
     */
    public function pageManagementUpdated()
    {
        $pages = PageStatus::with('blockedByUser', 'pageActions')->orderBy('page_title')->get();
        
        // Get available pages that could be managed
        $availablePages = $this->getAvailablePages();
        
        $pageStats = [
            'total_pages' => $pages->count(),
            'active_pages' => $pages->where('status', 'active')->count(),
            'blocked_pages' => $pages->where('status', 'blocked')->count(),
            'maintenance_pages' => $pages->where('status', 'maintenance')->count(),
            'construction_pages' => $pages->where('status', 'construction')->count(),
            'archived_pages' => $pages->where('status', 'archived')->count(),
        ];

        return view('admin.super-admin.page-management', compact('pages', 'availablePages', 'pageStats'));
    }

    /**
     * Show form for creating new page
     */
    public function createPage()
    {
        $this->authorize('create', PageStatus::class);
        
        // Get available users for managed_by field
        $managers = User::whereHas('roles', function($query) {
            $query->whereIn('name', ['admin', 'super-admin']);
        })->get();
        
        return view('admin.super-admin.pages.create', compact('managers'));
    }

    /**
     * Store new page
     */
    public function storePage(Request $request)
    {
        $this->authorize('create', PageStatus::class);

        // Log the incoming request data for debugging
        \Log::info('Store Page Request Data', [
            'all_data' => $request->all(),
            'page_title' => $request->input('page_title'),
            'route_name' => $request->input('route_name'), 
            'page_url' => $request->input('page_url'),
            'status' => $request->input('status'),
            'message' => $request->input('message'),
        ]);

        // Custom validation with detailed error logging
        $validator = \Validator::make($request->all(), [
            'page_title' => 'required|string|max:255',
            'route_name' => 'required|string|max:255|unique:page_status,route_name',
            'page_url' => 'required|string|max:255|unique:page_status,page_url|regex:/^\/[a-zA-Z0-9\-_\/]*$/',
            'status' => 'required|in:active,blocked,maintenance,construction,archived',
            'message' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            \Log::error('Page Creation Validation Failed', [
                'errors' => $validator->errors()->toArray(),
                'input_data' => $request->all(),
            ]);
            
            // Create user-friendly error message
            $errors = $validator->errors();
            $userMessage = 'Validation failed: ';
            
            if ($errors->has('route_name') && str_contains($errors->first('route_name'), 'unique')) {
                $userMessage = 'A page with this route name already exists. Please use a different page title or manually change the route name.';
            } elseif ($errors->has('page_url') && str_contains($errors->first('page_url'), 'unique')) {
                $userMessage = 'A page with this URL already exists. Please use a different page title or manually change the page URL.';
            } elseif ($errors->has('page_url') && str_contains($errors->first('page_url'), 'regex')) {
                $userMessage = 'Page URL format is invalid. It should start with / and contain only letters, numbers, hyphens, underscores and slashes.';
            } else {
                $userMessage .= $errors->first();
            }
            
            return response()->json([
                'success' => false,
                'message' => $userMessage,
                'errors' => $errors->toArray(),
            ], 422);
        }

        $validated = $validator->validated();

        try {
            $pageStatus = PageStatus::create([
                'route_name' => $validated['route_name'],
                'page_url' => $validated['page_url'],
                'page_title' => $validated['page_title'],
                'status' => $validated['status'],
                'message' => $validated['message'],
                'is_managed' => true,
                'blocked_at' => $validated['status'] !== 'active' ? now() : null,
                'blocked_by' => $validated['status'] !== 'active' ? auth()->id() : null,
            ]);

            // Skip audit log creation temporarily to avoid 500 errors
            // TODO: Fix AuditLog table schema or model configuration
            \Log::info('Page Created Successfully', [
                'page_id' => $pageStatus->id,
                'page_title' => $pageStatus->page_title,
                'created_by' => auth()->id(),
            ]);

            // Always return JSON response to match media pattern
            return response()->json([
                'success' => true,
                'message' => 'Page created successfully!',
                'redirect_url' => route('admin.super-admin.pages'),
                'data' => [
                    'id' => $pageStatus->id,
                    'page_title' => $pageStatus->page_title,
                    'route_name' => $pageStatus->route_name,
                    'page_url' => $pageStatus->page_url,
                    'status' => $pageStatus->status,
                    'status_display' => ucfirst($pageStatus->status),
                    'message' => $pageStatus->message,
                    'managed_by_name' => optional($pageStatus->blockedByUser)->name ?? 'System',
                    'blocked_at' => $pageStatus->blocked_at?->format('M j, Y g:i A'),
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Page Creation Failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            // Always return JSON response to match media pattern
            return response()->json([
                'success' => false,
                'message' => 'Failed to create page: ' . $e->getMessage()
            ], 500);
        }
    }
}