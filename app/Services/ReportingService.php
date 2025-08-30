<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\AuditLog;
use App\Models\LoginAttempt;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class ReportingService
{
    public function getBusinessMetrics(Carbon $from = null, Carbon $to = null): array
    {
        $from = $from ?? Carbon::now()->startOfMonth();
        $to = $to ?? Carbon::now()->endOfMonth();

        return [
            'revenue' => $this->getRevenueMetrics($from, $to),
            'orders' => $this->getOrderMetrics($from, $to),
            'customers' => $this->getCustomerMetrics($from, $to),
            'products' => $this->getProductMetrics($from, $to),
        ];
    }

    public function getRevenueMetrics(Carbon $from, Carbon $to): array
    {
        $totalRevenue = Order::whereIn('status', ['completed', 'delivered'])
            ->whereBetween('created_at', [$from, $to])
            ->sum('total');

        $previousPeriod = $from->copy()->subDays($to->diffInDays($from));
        $previousRevenue = Order::whereIn('status', ['completed', 'delivered'])
            ->whereBetween('created_at', [$previousPeriod, $from])
            ->sum('total');

        $growth = $previousRevenue > 0 
            ? (($totalRevenue - $previousRevenue) / $previousRevenue) * 100 
            : 0;

        // Daily revenue breakdown
        $dailyRevenue = Order::whereIn('status', ['completed', 'delivered'])
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, SUM(total) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('revenue', 'date');

        // Average order value
        $avgOrderValue = Order::whereIn('status', ['completed', 'delivered'])
            ->whereBetween('created_at', [$from, $to])
            ->avg('total');

        return [
            'total_revenue' => $totalRevenue,
            'previous_period_revenue' => $previousRevenue,
            'growth_percentage' => round($growth, 2),
            'average_order_value' => round($avgOrderValue, 2),
            'daily_breakdown' => $dailyRevenue,
        ];
    }

    public function getOrderMetrics(Carbon $from, Carbon $to): array
    {
        $totalOrders = Order::whereBetween('created_at', [$from, $to])->count();
        $completedOrders = Order::where('status', 'completed')
            ->whereBetween('created_at', [$from, $to])
            ->count();

        // Orders by status
        $ordersByStatus = Order::whereBetween('created_at', [$from, $to])
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Orders by day
        $ordersByDay = Order::whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date');

        // Order completion rate
        $completionRate = $totalOrders > 0 ? ($completedOrders / $totalOrders) * 100 : 0;

        // Average processing time (SQLite compatible)
        $avgProcessingTime = Order::where('status', 'completed')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('AVG((julianday(updated_at) - julianday(created_at)) * 24) as avg_hours')
            ->value('avg_hours');

        return [
            'total_orders' => $totalOrders,
            'completed_orders' => $completedOrders,
            'completion_rate' => round($completionRate, 2),
            'average_processing_time_hours' => round($avgProcessingTime ?? 0, 2),
            'orders_by_status' => $ordersByStatus,
            'daily_orders' => $ordersByDay,
        ];
    }

    public function getCustomerMetrics(Carbon $from, Carbon $to): array
    {
        $totalCustomers = User::whereBetween('created_at', [$from, $to])->count();
        $activeCustomers = User::whereHas('orders', function($q) use ($from, $to) {
            $q->whereBetween('created_at', [$from, $to]);
        })->count();

        // Customer acquisition by day
        $customersByDay = User::whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date');

        // Customers by tier
        $customersByTier = User::selectRaw('tier, COUNT(*) as count')
            ->groupBy('tier')
            ->pluck('count', 'tier');

        // Customer retention rate (customers who made multiple orders)
        $repeatCustomers = User::whereHas('orders', function($q) use ($from, $to) {
            $q->whereBetween('created_at', [$from, $to]);
        }, '>', 1)->count();

        $retentionRate = $activeCustomers > 0 ? ($repeatCustomers / $activeCustomers) * 100 : 0;

        // Top customers by revenue
        $topCustomers = User::join('orders', 'users.id', '=', 'orders.user_id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$from, $to])
            ->selectRaw('users.id, users.name, users.email, SUM(orders.total) as total_spent, COUNT(orders.id) as order_count')
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderBy('total_spent', 'desc')
            ->limit(10)
            ->get();

        return [
            'total_new_customers' => $totalCustomers,
            'active_customers' => $activeCustomers,
            'repeat_customers' => $repeatCustomers,
            'retention_rate' => round($retentionRate, 2),
            'customers_by_day' => $customersByDay,
            'customers_by_tier' => $customersByTier,
            'top_customers' => $topCustomers,
        ];
    }

    public function getProductMetrics(Carbon $from, Carbon $to): array
    {
        // Most popular products
        $popularProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$from, $to])
            ->selectRaw('products.id, products.name, SUM(order_items.quantity) as total_quantity, COUNT(DISTINCT orders.id) as order_count')
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_quantity', 'desc')
            ->limit(10)
            ->get();

        // Revenue by product
        $productRevenue = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$from, $to])
            ->selectRaw('products.id, products.name, SUM(order_items.quantity * order_items.unit_price) as revenue')
            ->groupBy('products.id', 'products.name')
            ->orderBy('revenue', 'desc')
            ->limit(10)
            ->get();

        // Products by category
        $categoryStats = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$from, $to])
            ->selectRaw('products.category, SUM(order_items.quantity) as total_quantity, SUM(order_items.quantity * order_items.unit_price) as revenue')
            ->groupBy('products.category')
            ->get();

        return [
            'popular_products' => $popularProducts,
            'top_revenue_products' => $productRevenue,
            'category_statistics' => $categoryStats,
        ];
    }

    public function getSecurityMetrics(Carbon $from, Carbon $to): array
    {
        // Login attempts
        $totalAttempts = LoginAttempt::whereBetween('attempted_at', [$from, $to])->count();
        $successfulAttempts = LoginAttempt::where('successful', true)
            ->whereBetween('attempted_at', [$from, $to])
            ->count();
        $failedAttempts = $totalAttempts - $successfulAttempts;

        // Security events
        $securityEvents = AuditLog::where('action', 'security_event')
            ->whereBetween('created_at', [$from, $to])
            ->count();

        // Failed attempts by IP
        $topFailedIPs = LoginAttempt::where('successful', false)
            ->whereBetween('attempted_at', [$from, $to])
            ->selectRaw('ip_address, COUNT(*) as failed_count')
            ->groupBy('ip_address')
            ->orderBy('failed_count', 'desc')
            ->limit(10)
            ->get();

        // Daily security activity
        $dailyActivity = LoginAttempt::whereBetween('attempted_at', [$from, $to])
            ->selectRaw('DATE(attempted_at) as date, 
                        COUNT(*) as total_attempts,
                        SUM(CASE WHEN successful = 1 THEN 1 ELSE 0 END) as successful,
                        SUM(CASE WHEN successful = 0 THEN 1 ELSE 0 END) as failed')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'total_login_attempts' => $totalAttempts,
            'successful_logins' => $successfulAttempts,
            'failed_logins' => $failedAttempts,
            'success_rate' => $totalAttempts > 0 ? round(($successfulAttempts / $totalAttempts) * 100, 2) : 0,
            'security_events' => $securityEvents,
            'top_failed_ips' => $topFailedIPs,
            'daily_activity' => $dailyActivity,
        ];
    }

    public function getSystemMetrics(): array
    {
        return [
            'database' => [
                'total_users' => User::count(),
                'active_users' => User::where('active', true)->count(),
                'total_orders' => Order::count(),
                'total_products' => Product::count(),
                'audit_log_entries' => AuditLog::count(),
            ],
            'growth' => [
                'users_this_month' => User::whereMonth('created_at', Carbon::now()->month)->count(),
                'orders_this_month' => Order::whereMonth('created_at', Carbon::now()->month)->count(),
                'revenue_this_month' => Order::where('status', 'completed')
                    ->whereMonth('created_at', Carbon::now()->month)
                    ->sum('total'),
            ],
        ];
    }

    public function generateCustomReport(array $config): array
    {
        $from = Carbon::parse($config['date_from'] ?? Carbon::now()->startOfMonth());
        $to = Carbon::parse($config['date_to'] ?? Carbon::now()->endOfMonth());
        $metrics = $config['metrics'] ?? ['revenue', 'orders', 'customers'];
        
        $report = [
            'period' => [
                'from' => $from->format('Y-m-d'),
                'to' => $to->format('Y-m-d'),
                'days' => $to->diffInDays($from) + 1,
            ],
            'generated_at' => now()->toISOString(),
        ];

        foreach ($metrics as $metric) {
            $report[$metric] = match($metric) {
                'revenue' => $this->getRevenueMetrics($from, $to),
                'orders' => $this->getOrderMetrics($from, $to),
                'customers' => $this->getCustomerMetrics($from, $to),
                'products' => $this->getProductMetrics($from, $to),
                'security' => $this->getSecurityMetrics($from, $to),
                'system' => $this->getSystemMetrics(),
                default => null
            };
        }

        return array_filter($report);
    }

    public function getKPIs(Carbon $from = null, Carbon $to = null): array
    {
        $from = $from ?? Carbon::now()->startOfMonth();
        $to = $to ?? Carbon::now()->endOfMonth();

        $revenue = $this->getRevenueMetrics($from, $to);
        $orders = $this->getOrderMetrics($from, $to);
        $customers = $this->getCustomerMetrics($from, $to);

        return [
            'total_revenue' => [
                'value' => $revenue['total_revenue'],
                'growth' => $revenue['growth_percentage'],
                'format' => 'currency'
            ],
            'total_orders' => [
                'value' => $orders['total_orders'],
                'completion_rate' => $orders['completion_rate'],
                'format' => 'number'
            ],
            'new_customers' => [
                'value' => $customers['total_new_customers'],
                'retention_rate' => $customers['retention_rate'],
                'format' => 'number'
            ],
            'average_order_value' => [
                'value' => $revenue['average_order_value'],
                'format' => 'currency'
            ],
            'active_customers' => [
                'value' => $customers['active_customers'],
                'format' => 'number'
            ]
        ];
    }

    public function getChartData(string $type, Carbon $from, Carbon $to, string $interval = 'day'): array
    {
        $period = CarbonPeriod::create($from, '1 ' . $interval, $to);
        $data = [];

        foreach ($period as $date) {
            $dateFormat = match($interval) {
                'hour' => $date->format('Y-m-d H:00'),
                'day' => $date->format('Y-m-d'),
                'week' => $date->startOfWeek()->format('Y-m-d'),
                'month' => $date->format('Y-m'),
                default => $date->format('Y-m-d')
            };

            $data[$dateFormat] = match($type) {
                'revenue' => $this->getRevenueForPeriod($date, $interval),
                'orders' => $this->getOrdersForPeriod($date, $interval),
                'customers' => $this->getCustomersForPeriod($date, $interval),
                default => 0
            };
        }

        return $data;
    }

    private function getRevenueForPeriod(Carbon $date, string $interval): float
    {
        $start = match($interval) {
            'hour' => $date->copy()->startOfHour(),
            'day' => $date->copy()->startOfDay(),
            'week' => $date->copy()->startOfWeek(),
            'month' => $date->copy()->startOfMonth(),
            default => $date->copy()->startOfDay()
        };

        $end = match($interval) {
            'hour' => $date->copy()->endOfHour(),
            'day' => $date->copy()->endOfDay(),
            'week' => $date->copy()->endOfWeek(),
            'month' => $date->copy()->endOfMonth(),
            default => $date->copy()->endOfDay()
        };

        return Order::where('status', 'completed')
            ->whereBetween('created_at', [$start, $end])
            ->sum('total');
    }

    private function getOrdersForPeriod(Carbon $date, string $interval): int
    {
        $start = match($interval) {
            'hour' => $date->copy()->startOfHour(),
            'day' => $date->copy()->startOfDay(),
            'week' => $date->copy()->startOfWeek(),
            'month' => $date->copy()->startOfMonth(),
            default => $date->copy()->startOfDay()
        };

        $end = match($interval) {
            'hour' => $date->copy()->endOfHour(),
            'day' => $date->copy()->endOfDay(),
            'week' => $date->copy()->endOfWeek(),
            'month' => $date->copy()->endOfMonth(),
            default => $date->copy()->endOfDay()
        };

        return Order::whereBetween('created_at', [$start, $end])->count();
    }

    private function getCustomersForPeriod(Carbon $date, string $interval): int
    {
        $start = match($interval) {
            'hour' => $date->copy()->startOfHour(),
            'day' => $date->copy()->startOfDay(),
            'week' => $date->copy()->startOfWeek(),
            'month' => $date->copy()->startOfMonth(),
            default => $date->copy()->startOfDay()
        };

        $end = match($interval) {
            'hour' => $date->copy()->endOfHour(),
            'day' => $date->copy()->endOfDay(),
            'week' => $date->copy()->endOfWeek(),
            'month' => $date->copy()->endOfMonth(),
            default => $date->copy()->endOfDay()
        };

        return User::whereBetween('created_at', [$start, $end])->count();
    }
}