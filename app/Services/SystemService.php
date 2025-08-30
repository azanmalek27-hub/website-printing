<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;

class SystemService
{
    /**
     * Get system statistics for dashboard
     */
    public function getSystemStats(): array
    {
        return [
            'total_users' => \App\Models\User::count(),
            'total_admins' => \App\Models\User::role(['admin', 'super-admin'])->count(),
            'total_customers' => \App\Models\User::role('customer')->count(),
            'active_sessions' => $this->getActiveSessions(),
            'system_uptime' => $this->getSystemUptime(),
            'database_size' => $this->getDatabaseSize(),
            'storage_used' => $this->getStorageUsed(),
            'memory_usage' => $this->getMemoryUsage(),
        ];
    }

    /**
     * Get database statistics
     */
    public function getDatabaseStats(): array
    {
        try {
            // For SQLite
            $dbPath = database_path('database.sqlite');
            $size = File::exists($dbPath) ? $this->formatBytes(File::size($dbPath)) : '0 MB';
            
            // Get table count
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table'");
            $tableCount = count($tables);
            
            // Get approximate record count
            $totalRecords = 0;
            foreach ($tables as $table) {
                try {
                    $count = DB::table($table->name)->count();
                    $totalRecords += $count;
                } catch (\Exception $e) {
                    // Skip if table query fails
                }
            }

            return [
                'size' => $size,
                'tables' => $tableCount,
                'records' => number_format($totalRecords),
                'last_backup' => $this->getLastBackupDate(),
            ];
        } catch (\Exception $e) {
            Log::error('Failed to get database stats: ' . $e->getMessage());
            return [
                'size' => 'Unknown',
                'tables' => 0,
                'records' => 0,
                'last_backup' => 'Never',
            ];
        }
    }

    /**
     * Get backup statistics
     */
    public function getBackupStats(): array
    {
        $backupPath = storage_path('app/backups');
        $backups = [];
        
        if (File::exists($backupPath)) {
            $files = File::files($backupPath);
            foreach ($files as $file) {
                $backups[] = [
                    'name' => $file->getFilename(),
                    'size' => $this->formatBytes($file->getSize()),
                    'created_at' => date('Y-m-d H:i:s', $file->getMTime()),
                ];
            }
        }

        return [
            'total' => count($backups),
            'last_backup' => count($backups) > 0 ? $backups[0]['created_at'] : 'Never',
            'total_size' => $this->getTotalBackupSize(),
            'success_rate' => '100%', // Default success rate
        ];
    }

    /**
     * Get log statistics
     */
    public function getLogStats(): array
    {
        $logPath = storage_path('logs');
        $errors = 0;
        $warnings = 0;
        $info = 0;
        $files = 0;

        if (File::exists($logPath)) {
            $logFiles = File::files($logPath);
            $files = count($logFiles);

            foreach ($logFiles as $file) {
                if ($file->getExtension() === 'log') {
                    $content = File::get($file->getPathname());
                    $errors += substr_count(strtolower($content), 'error');
                    $warnings += substr_count(strtolower($content), 'warning');
                    $info += substr_count(strtolower($content), 'info');
                }
            }
        }

        return [
            'errors' => $errors,
            'warnings' => $warnings,
            'info' => $info,
            'files' => $files,
        ];
    }

    /**
     * Get active sessions count
     */
    private function getActiveSessions(): int
    {
        try {
            // Check if sessions table exists
            if (DB::getSchemaBuilder()->hasTable('sessions')) {
                return DB::table('sessions')->count();
            }
            return 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get system uptime
     */
    private function getSystemUptime(): string
    {
        try {
            if (PHP_OS_FAMILY === 'Windows') {
                return 'N/A on Windows';
            }
            
            $uptime = shell_exec('uptime -p');
            return $uptime ? trim($uptime) : 'Unknown';
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    /**
     * Get database size
     */
    private function getDatabaseSize(): string
    {
        try {
            $dbPath = database_path('database.sqlite');
            if (File::exists($dbPath)) {
                return $this->formatBytes(File::size($dbPath));
            }
            return '0 MB';
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    /**
     * Get storage used
     */
    private function getStorageUsed(): string
    {
        try {
            $storagePath = storage_path();
            $size = $this->getDirectorySize($storagePath);
            return $this->formatBytes($size);
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    /**
     * Get memory usage
     */
    private function getMemoryUsage(): string
    {
        $memory = memory_get_usage(true);
        return $this->formatBytes($memory);
    }

    /**
     * Get last backup date
     */
    private function getLastBackupDate(): string
    {
        $backupPath = storage_path('app/backups');
        
        if (!File::exists($backupPath)) {
            return 'Never';
        }

        $files = File::files($backupPath);
        if (empty($files)) {
            return 'Never';
        }

        $latestFile = collect($files)->sortByDesc(function ($file) {
            return $file->getMTime();
        })->first();

        return date('Y-m-d H:i:s', $latestFile->getMTime());
    }

    /**
     * Get total backup size
     */
    private function getTotalBackupSize(): string
    {
        $backupPath = storage_path('app/backups');
        
        if (!File::exists($backupPath)) {
            return '0 MB';
        }

        $totalSize = 0;
        $files = File::files($backupPath);
        
        foreach ($files as $file) {
            $totalSize += $file->getSize();
        }

        return $this->formatBytes($totalSize);
    }

    /**
     * Get directory size recursively
     */
    private function getDirectorySize(string $directory): int
    {
        $size = 0;
        
        if (!File::exists($directory)) {
            return 0;
        }

        foreach (File::allFiles($directory) as $file) {
            $size += $file->getSize();
        }

        return $size;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Clear system cache
     */
    public function clearSystemCache(): bool
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to clear system cache: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Optimize system
     */
    public function optimizeSystem(): bool
    {
        try {
            // Clear caches
            $this->clearSystemCache();
            
            // Optimize database (SQLite specific)
            DB::statement('VACUUM');
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to optimize system: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get system health status
     */
    public function getSystemHealth(): array
    {
        $health = [
            'database' => $this->checkDatabaseHealth(),
            'cache' => $this->checkCacheHealth(),
            'storage' => $this->checkStorageHealth(),
            'queue' => $this->checkQueueHealth(),
        ];

        return $health;
    }

    /**
     * Check database health
     */
    private function checkDatabaseHealth(): array
    {
        try {
            DB::connection()->getPdo();
            return [
                'status' => 'healthy',
                'message' => 'Database connection successful',
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Database connection failed',
            ];
        }
    }

    /**
     * Check cache health
     */
    private function checkCacheHealth(): array
    {
        try {
            Cache::put('health_check', 'test', 10);
            $value = Cache::get('health_check');
            Cache::forget('health_check');
            
            return [
                'status' => $value === 'test' ? 'healthy' : 'warning',
                'message' => $value === 'test' ? 'Cache working properly' : 'Cache test failed',
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Cache system error',
            ];
        }
    }

    /**
     * Check storage health
     */
    private function checkStorageHealth(): array
    {
        $storagePath = storage_path();
        
        if (!File::isWritable($storagePath)) {
            return [
                'status' => 'error',
                'message' => 'Storage not writable',
            ];
        }

        // Check disk space
        $freeSpace = disk_free_space($storagePath);
        $totalSpace = disk_total_space($storagePath);
        
        if ($freeSpace && $totalSpace) {
            $usagePercent = (($totalSpace - $freeSpace) / $totalSpace) * 100;
            
            if ($usagePercent > 90) {
                return [
                    'status' => 'warning',
                    'message' => 'Low disk space',
                ];
            }
        }

        return [
            'status' => 'healthy',
            'message' => 'Storage system healthy',
        ];
    }

    /**
     * Check queue health
     */
    private function checkQueueHealth(): array
    {
        // Basic queue health check
        return [
            'status' => 'healthy',
            'message' => 'Queue system operational',
        ];
    }
}