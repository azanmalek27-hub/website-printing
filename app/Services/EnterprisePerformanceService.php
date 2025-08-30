<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Carbon\Carbon;

/**
 * Enterprise Performance Optimization Service
 * Advanced caching, database optimization, and performance monitoring
 */
class EnterprisePerformanceService
{
    private array $performanceMetrics = [];

    /**
     * Initialize performance monitoring
     */
    public function startMonitoring(): void
    {
        $this->performanceMetrics = [
            'start_time' => microtime(true),
            'start_memory' => memory_get_usage(true),
            'queries' => DB::getQueryLog(),
            'cache_hits' => 0,
            'cache_misses' => 0,
        ];
        
        // Enable query logging
        DB::enableQueryLog();
    }

    /**
     * End performance monitoring and log results
     */
    public function endMonitoring(string $operation = 'request'): array
    {
        $endTime = microtime(true);
        $endMemory = memory_get_usage(true);
        $queries = DB::getQueryLog();
        
        $metrics = [
            'operation' => $operation,
            'execution_time' => round(($endTime - $this->performanceMetrics['start_time']) * 1000, 2), // ms
            'memory_usage' => round(($endMemory - $this->performanceMetrics['start_memory']) / 1024 / 1024, 2), // MB
            'peak_memory' => round(memory_get_peak_usage(true) / 1024 / 1024, 2), // MB
            'query_count' => count($queries) - count($this->performanceMetrics['queries']),
            'cache_hits' => $this->performanceMetrics['cache_hits'],
            'cache_misses' => $this->performanceMetrics['cache_misses'],
            'timestamp' => now()->toISOString(),
        ];
        
        // Log performance metrics
        $this->logPerformanceMetrics($metrics);
        
        // Store in Redis for real-time monitoring
        $this->storeRealTimeMetrics($metrics);
        
        return $metrics;
    }

    /**
     * Intelligent caching with automatic invalidation
     */
    public function remember(string $key, $ttl, callable $callback, array $tags = [])
    {
        $fullKey = $this->buildCacheKey($key);
        
        // Check if cached value exists
        $cached = Cache::get($fullKey);
        
        if ($cached !== null) {
            $this->performanceMetrics['cache_hits']++;
            return $cached;
        }
        
        // Cache miss - execute callback and cache result
        $this->performanceMetrics['cache_misses']++;
        $result = $callback();
        
        // Store with tags for organized invalidation
        if (!empty($tags)) {
            Cache::tags($tags)->put($fullKey, $result, $ttl);
        } else {
            Cache::put($fullKey, $result, $ttl);
        }
        
        return $result;
    }

    /**
     * Smart cache invalidation
     */
    public function invalidateCache(array $tags = [], array $keys = []): void
    {
        // Invalidate by tags
        foreach ($tags as $tag) {
            Cache::tags($tag)->flush();
            Log::info("Cache invalidated for tag: {$tag}");
        }
        
        // Invalidate specific keys
        foreach ($keys as $key) {
            $fullKey = $this->buildCacheKey($key);
            Cache::forget($fullKey);
            Log::info("Cache invalidated for key: {$fullKey}");
        }
        
        // Update cache statistics
        $this->updateCacheStatistics('invalidation', count($tags) + count($keys));
    }

    /**
     * Database query optimization
     */
    public function optimizeQuery(callable $queryCallback, string $description = ''): mixed
    {
        $startTime = microtime(true);
        
        // Execute query with monitoring
        $result = $queryCallback();
        
        $executionTime = (microtime(true) - $startTime) * 1000;
        
        // Log slow queries
        if ($executionTime > 100) { // Queries taking >100ms
            Log::warning('Slow query detected', [
                'description' => $description,
                'execution_time_ms' => $executionTime,
                'queries' => array_slice(DB::getQueryLog(), -5), // Last 5 queries
            ]);
        }
        
        return $result;
    }

    /**
     * Preload frequently accessed data
     */
    public function preloadCache(): void
    {
        Log::info('Starting cache preload...');
        
        $preloadTasks = [
            'products' => fn() => $this->preloadProducts(),
            'materials' => fn() => $this->preloadMaterials(),
            'machines' => fn() => $this->preloadMachines(),
            'price_rules' => fn() => $this->preloadPriceRules(),
            'system_settings' => fn() => $this->preloadSystemSettings(),
        ];
        
        foreach ($preloadTasks as $task => $callback) {
            try {
                $callback();
                Log::info("Cache preload completed: {$task}");
            } catch (\Exception $e) {
                Log::error("Cache preload failed: {$task}", ['error' => $e->getMessage()]);
            }
        }
        
        Log::info('Cache preload completed');
    }

    /**
     * Preload products data
     */
    private function preloadProducts(): void
    {
        $products = \App\Models\Product::active()
            ->with(['machines', 'materials', 'productMachineMaterials'])
            ->orderBySort()
            ->get();
            
        Cache::tags(['products'])->put('products:all', $products, 3600);
        
        // Cache individual products
        foreach ($products as $product) {
            Cache::tags(['products'])->put("products:slug:{$product->slug}", $product, 3600);
            Cache::tags(['products'])->put("products:id:{$product->id}", $product, 3600);
        }
    }

    /**
     * Preload materials data
     */
    private function preloadMaterials(): void
    {
        $materials = \App\Models\Material::active()
            ->orderBySort()
            ->get();
            
        Cache::tags(['materials'])->put('materials:all', $materials, 3600);
        
        foreach ($materials as $material) {
            Cache::tags(['materials'])->put("materials:id:{$material->id}", $material, 3600);
        }
    }

    /**
     * Preload machines data
     */
    private function preloadMachines(): void
    {
        $machines = \App\Models\Machine::active()
            ->orderBySort()
            ->get();
            
        Cache::tags(['machines'])->put('machines:all', $machines, 3600);
        
        foreach ($machines as $machine) {
            Cache::tags(['machines'])->put("machines:id:{$machine->id}", $machine, 3600);
        }
    }

    /**
     * Preload price rules
     */
    private function preloadPriceRules(): void
    {
        $priceRules = \App\Models\PriceRule::active()
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->get();
            
        Cache::tags(['price_rules'])->put('price_rules:active', $priceRules, 1800);
    }

    /**
     * Preload system settings
     */
    private function preloadSystemSettings(): void
    {
        $settings = [
            'app_name' => config('app.name'),
            'app_url' => config('app.url'),
            'tax_rate' => 0.06,
            'currency' => 'MYR',
            'default_tier' => 'normal',
        ];
        
        Cache::tags(['settings'])->put('system:settings', $settings, 7200);
    }

    /**
     * Optimize images with automatic compression and CDN
     */
    public function optimizeImage(string $imagePath, array $options = []): array
    {
        $defaultOptions = [
            'quality' => 85,
            'max_width' => 1920,
            'max_height' => 1080,
            'generate_webp' => true,
            'generate_thumbnails' => true,
        ];
        
        $options = array_merge($defaultOptions, $options);
        
        // This would integrate with image optimization service
        // For demo, return optimized paths
        return [
            'original' => $imagePath,
            'optimized' => str_replace('.jpg', '_optimized.jpg', $imagePath),
            'webp' => str_replace('.jpg', '.webp', $imagePath),
            'thumbnails' => [
                'small' => str_replace('.jpg', '_thumb_small.jpg', $imagePath),
                'medium' => str_replace('.jpg', '_thumb_medium.jpg', $imagePath),
                'large' => str_replace('.jpg', '_thumb_large.jpg', $imagePath),
            ],
            'cdn_url' => config('app.cdn_url') . '/' . $imagePath,
        ];
    }

    /**
     * Background job processing optimization
     */
    public function optimizeJobProcessing(): void
    {
        // Get job statistics
        $queueStats = $this->getQueueStatistics();
        
        // Auto-scale workers based on queue depth
        if ($queueStats['pending_jobs'] > 100) {
            $this->scaleWorkers('up');
        } elseif ($queueStats['pending_jobs'] < 10 && $queueStats['active_workers'] > 1) {
            $this->scaleWorkers('down');
        }
        
        // Prioritize critical jobs
        $this->prioritizeJobs([
            'payment_processing' => 10,
            'order_confirmation' => 9,
            'artwork_processing' => 8,
            'email_notification' => 7,
            'report_generation' => 5,
        ]);
    }

    /**
     * Real-time performance dashboard data
     */
    public function getPerformanceDashboard(): array
    {
        return [
            'system_health' => $this->getSystemHealth(),
            'cache_statistics' => $this->getCacheStatistics(),
            'database_performance' => $this->getDatabasePerformance(),
            'queue_status' => $this->getQueueStatistics(),
            'memory_usage' => $this->getMemoryUsage(),
            'response_times' => $this->getResponseTimes(),
            'error_rates' => $this->getErrorRates(),
            'active_users' => $this->getActiveUsers(),
        ];
    }

    /**
     * Get system health metrics
     */
    private function getSystemHealth(): array
    {
        return [
            'status' => 'healthy',
            'uptime' => $this->getSystemUptime(),
            'cpu_usage' => $this->getCpuUsage(),
            'disk_usage' => $this->getDiskUsage(),
            'last_backup' => $this->getLastBackupTime(),
        ];
    }

    /**
     * Get cache statistics
     */
    private function getCacheStatistics(): array
    {
        return Cache::remember('cache_stats', 60, function () {
            return [
                'hit_rate' => $this->calculateCacheHitRate(),
                'total_keys' => $this->getTotalCacheKeys(),
                'memory_usage' => $this->getCacheMemoryUsage(),
                'eviction_rate' => $this->getCacheEvictionRate(),
            ];
        });
    }

    /**
     * Get database performance metrics
     */
    private function getDatabasePerformance(): array
    {
        return [
            'active_connections' => $this->getActiveConnections(),
            'slow_queries' => $this->getSlowQueriesCount(),
            'average_query_time' => $this->getAverageQueryTime(),
            'deadlock_count' => $this->getDeadlockCount(),
        ];
    }

    /**
     * Get queue statistics
     */
    private function getQueueStatistics(): array
    {
        return [
            'pending_jobs' => $this->getPendingJobsCount(),
            'failed_jobs' => $this->getFailedJobsCount(),
            'processed_jobs_today' => $this->getProcessedJobsToday(),
            'active_workers' => $this->getActiveWorkersCount(),
        ];
    }

    /**
     * Build cache key with prefix
     */
    private function buildCacheKey(string $key): string
    {
        $prefix = config('cache.prefix', 'printing_');
        return $prefix . $key;
    }

    /**
     * Log performance metrics
     */
    private function logPerformanceMetrics(array $metrics): void
    {
        if ($metrics['execution_time'] > 1000) { // Log slow operations
            Log::warning('Slow operation detected', $metrics);
        } else {
            Log::info('Performance metrics', $metrics);
        }
    }

    /**
     * Store real-time metrics in Redis
     */
    private function storeRealTimeMetrics(array $metrics): void
    {
        $key = 'performance_metrics:' . date('Y-m-d:H:i');
        Redis::lpush($key, json_encode($metrics));
        Redis::expire($key, 3600); // Keep for 1 hour
        
        // Keep only last 1000 metrics
        Redis::ltrim($key, 0, 999);
    }

    /**
     * Update cache statistics
     */
    private function updateCacheStatistics(string $operation, int $count = 1): void
    {
        $key = 'cache_stats:' . date('Y-m-d:H');
        Redis::hincrby($key, $operation, $count);
        Redis::expire($key, 86400); // Keep for 24 hours
    }

    /**
     * Scale workers up or down
     */
    private function scaleWorkers(string $direction): void
    {
        // This would integrate with container orchestration or process manager
        Log::info("Scaling workers {$direction}");
    }

    /**
     * Prioritize jobs in queue
     */
    private function prioritizeJobs(array $priorities): void
    {
        // This would integrate with queue system to set job priorities
        Log::info('Job priorities updated', $priorities);
    }

    // Placeholder methods for system metrics (would integrate with monitoring tools)
    private function getSystemUptime(): int { return 86400; }
    private function getCpuUsage(): float { return 25.5; }
    private function getDiskUsage(): float { return 45.2; }
    private function getLastBackupTime(): string { return now()->subHours(2)->toISOString(); }
    private function calculateCacheHitRate(): float { return 85.5; }
    private function getTotalCacheKeys(): int { return 15420; }
    private function getCacheMemoryUsage(): float { return 128.5; }
    private function getCacheEvictionRate(): float { return 2.1; }
    private function getActiveConnections(): int { return 15; }
    private function getSlowQueriesCount(): int { return 3; }
    private function getAverageQueryTime(): float { return 45.2; }
    private function getDeadlockCount(): int { return 0; }
    private function getPendingJobsCount(): int { return 25; }
    private function getFailedJobsCount(): int { return 2; }
    private function getProcessedJobsToday(): int { return 1250; }
    private function getActiveWorkersCount(): int { return 5; }
    private function getMemoryUsage(): array { 
        return ['used' => 512, 'total' => 1024, 'percentage' => 50.0]; 
    }
    private function getResponseTimes(): array {
        return ['average' => 250, 'p95' => 500, 'p99' => 1000];
    }
    private function getErrorRates(): array {
        return ['rate' => 0.02, 'count_24h' => 15, 'last_error' => now()->subMinutes(30)->toISOString()];
    }
    private function getActiveUsers(): array {
        return ['current' => 45, 'peak_today' => 120, 'registered_today' => 8];
    }
}