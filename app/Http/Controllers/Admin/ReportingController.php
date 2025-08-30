<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportingService;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportingController extends Controller
{
    public function __construct(
        private ReportingService $reportingService,
        private AuditLogService $auditService
    ) {
        $this->middleware(['auth', 'role:admin|super-admin']);
    }

    public function dashboard(Request $request)
    {
        $from = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->startOfMonth();
        $to = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now();

        $metrics = $this->reportingService->getBusinessMetrics($from, $to);
        $kpis = $this->reportingService->getKPIs($from, $to);
        $securityMetrics = $this->reportingService->getSecurityMetrics($from, $to);
        $systemMetrics = $this->reportingService->getSystemMetrics();

        return view('admin.reports.dashboard', [
            'metrics' => $metrics,
            'kpis' => $kpis,
            'securityMetrics' => $securityMetrics,
            'systemMetrics' => $systemMetrics,
            'dateFrom' => $from,
            'dateTo' => $to
        ]);
    }

    public function revenue(Request $request)
    {
        $from = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->startOfMonth();
        $to = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now();
        $interval = $request->interval ?? 'day';

        $revenueMetrics = $this->reportingService->getRevenueMetrics($from, $to);
        $chartData = $this->reportingService->getChartData('revenue', $from, $to, $interval);

        return view('admin.reports.revenue', [
            'metrics' => $revenueMetrics,
            'chartData' => $chartData,
            'dateFrom' => $from,
            'dateTo' => $to,
            'interval' => $interval
        ]);
    }

    public function customers(Request $request)
    {
        $from = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->startOfMonth();
        $to = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now();

        $customerMetrics = $this->reportingService->getCustomerMetrics($from, $to);
        $chartData = $this->reportingService->getChartData('customers', $from, $to);

        return view('admin.reports.customers', [
            'metrics' => $customerMetrics,
            'chartData' => $chartData,
            'dateFrom' => $from,
            'dateTo' => $to
        ]);
    }

    public function orders(Request $request)
    {
        $from = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->startOfMonth();
        $to = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now();

        $orderMetrics = $this->reportingService->getOrderMetrics($from, $to);
        $chartData = $this->reportingService->getChartData('orders', $from, $to);

        return view('admin.reports.orders', [
            'metrics' => $orderMetrics,
            'chartData' => $chartData,
            'dateFrom' => $from,
            'dateTo' => $to
        ]);
    }

    public function products(Request $request)
    {
        $from = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->startOfMonth();
        $to = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now();

        $productMetrics = $this->reportingService->getProductMetrics($from, $to);

        return view('admin.reports.products', [
            'metrics' => $productMetrics,
            'dateFrom' => $from,
            'dateTo' => $to
        ]);
    }

    public function security(Request $request)
    {
        $from = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->startOfMonth();
        $to = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now();

        $securityMetrics = $this->reportingService->getSecurityMetrics($from, $to);

        return view('admin.reports.security', [
            'metrics' => $securityMetrics,
            'dateFrom' => $from,
            'dateTo' => $to
        ]);
    }

    public function custom(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'date_from' => 'required|date',
                'date_to' => 'required|date|after_or_equal:date_from',
                'metrics' => 'required|array',
                'metrics.*' => 'in:revenue,orders,customers,products,security,system',
                'format' => 'nullable|in:html,json,csv'
            ]);

            $config = [
                'date_from' => $request->date_from,
                'date_to' => $request->date_to,
                'metrics' => $request->metrics
            ];

            $report = $this->reportingService->generateCustomReport($config);

            // Log the custom report generation
            $this->auditService->log(
                'custom_report_generated',
                metadata: [
                    'config' => $config,
                    'report_size' => count($report)
                ]
            );

            if ($request->format === 'json') {
                return response()->json($report)
                    ->header('Content-Disposition', 'attachment; filename="custom_report_' . now()->format('Y-m-d_H-i') . '.json"');
            }

            if ($request->format === 'csv') {
                return $this->exportReportAsCSV($report);
            }

            return view('admin.reports.custom-result', [
                'report' => $report,
                'config' => $config
            ]);
        }

        return view('admin.reports.custom');
    }

    public function kpis(Request $request)
    {
        $from = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->startOfMonth();
        $to = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now();

        $kpis = $this->reportingService->getKPIs($from, $to);

        if ($request->expectsJson()) {
            return response()->json($kpis);
        }

        return view('admin.reports.kpis', [
            'kpis' => $kpis,
            'dateFrom' => $from,
            'dateTo' => $to
        ]);
    }

    public function chartData(Request $request)
    {
        $request->validate([
            'type' => 'required|in:revenue,orders,customers',
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
            'interval' => 'nullable|in:hour,day,week,month'
        ]);

        $from = Carbon::parse($request->date_from);
        $to = Carbon::parse($request->date_to);
        $interval = $request->interval ?? 'day';

        $data = $this->reportingService->getChartData($request->type, $from, $to, $interval);

        return response()->json([
            'type' => $request->type,
            'interval' => $interval,
            'period' => [
                'from' => $from->format('Y-m-d'),
                'to' => $to->format('Y-m-d')
            ],
            'data' => $data
        ]);
    }

    public function export(Request $request)
    {
        $request->validate([
            'type' => 'required|in:revenue,orders,customers,products,security,business',
            'format' => 'required|in:csv,json,pdf',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from'
        ]);

        $from = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->startOfMonth();
        $to = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now();

        $data = match($request->type) {
            'revenue' => $this->reportingService->getRevenueMetrics($from, $to),
            'orders' => $this->reportingService->getOrderMetrics($from, $to),
            'customers' => $this->reportingService->getCustomerMetrics($from, $to),
            'products' => $this->reportingService->getProductMetrics($from, $to),
            'security' => $this->reportingService->getSecurityMetrics($from, $to),
            'business' => $this->reportingService->getBusinessMetrics($from, $to),
        };

        $filename = "{$request->type}_report_" . now()->format('Y-m-d_H-i') . ".{$request->format}";

        // Log the export
        $this->auditService->logDataExport(
            'report_' . $request->type,
            ['date_from' => $from->format('Y-m-d'), 'date_to' => $to->format('Y-m-d')],
            $request->format,
            1
        );

        if ($request->format === 'json') {
            return response()->json($data)
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        }

        if ($request->format === 'csv') {
            return $this->exportAsCSV($data, $filename);
        }

        // For PDF, you would implement PDF generation here
        return response()->json(['error' => 'PDF export not yet implemented'], 501);
    }

    public function realTime(Request $request)
    {
        // Real-time dashboard data
        $realtimeData = [
            'current_online_users' => $this->getCurrentOnlineUsers(),
            'orders_today' => $this->getOrdersToday(),
            'revenue_today' => $this->getRevenueToday(),
            'recent_activities' => $this->getRecentActivities(),
            'system_status' => $this->getSystemStatus(),
            'timestamp' => now()->toISOString()
        ];

        return response()->json($realtimeData);
    }

    public function comparePerformance(Request $request)
    {
        $request->validate([
            'period1_from' => 'required|date',
            'period1_to' => 'required|date|after_or_equal:period1_from',
            'period2_from' => 'required|date',
            'period2_to' => 'required|date|after_or_equal:period2_from',
            'metrics' => 'nullable|array'
        ]);

        $period1 = [
            'from' => Carbon::parse($request->period1_from),
            'to' => Carbon::parse($request->period1_to)
        ];

        $period2 = [
            'from' => Carbon::parse($request->period2_from),
            'to' => Carbon::parse($request->period2_to)
        ];

        $metrics1 = $this->reportingService->getBusinessMetrics($period1['from'], $period1['to']);
        $metrics2 = $this->reportingService->getBusinessMetrics($period2['from'], $period2['to']);

        $comparison = $this->calculateComparison($metrics1, $metrics2);

        return view('admin.reports.comparison', [
            'period1' => $period1,
            'period2' => $period2,
            'metrics1' => $metrics1,
            'metrics2' => $metrics2,
            'comparison' => $comparison
        ]);
    }

    private function exportAsCSV(array $data, string $filename): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return response()->streamDownload(function() use ($data) {
            $handle = fopen('php://output', 'w');
            
            // Flatten the data for CSV export
            $flatData = $this->flattenArrayForCSV($data);
            
            if (!empty($flatData)) {
                // Write headers
                fputcsv($handle, array_keys($flatData[0]));
                
                // Write data
                foreach ($flatData as $row) {
                    fputcsv($handle, $row);
                }
            }
            
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function exportReportAsCSV(array $report): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $filename = 'custom_report_' . now()->format('Y-m-d_H-i') . '.csv';
        
        return response()->streamDownload(function() use ($report) {
            $handle = fopen('php://output', 'w');
            
            fputcsv($handle, ['Section', 'Metric', 'Value']);
            
            foreach ($report as $section => $data) {
                if (is_array($data)) {
                    foreach ($data as $key => $value) {
                        if (is_scalar($value)) {
                            fputcsv($handle, [$section, $key, $value]);
                        } elseif (is_array($value) && !empty($value)) {
                            fputcsv($handle, [$section, $key, json_encode($value)]);
                        }
                    }
                }
            }
            
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function flattenArrayForCSV(array $data, string $prefix = ''): array
    {
        $result = [];
        
        foreach ($data as $key => $value) {
            $newKey = $prefix ? $prefix . '.' . $key : $key;
            
            if (is_array($value)) {
                if ($this->isAssociativeArray($value)) {
                    $result = array_merge($result, $this->flattenArrayForCSV($value, $newKey));
                } else {
                    $result[$newKey] = json_encode($value);
                }
            } else {
                $result[$newKey] = $value;
            }
        }
        
        return [$result];
    }

    private function isAssociativeArray(array $array): bool
    {
        return array_keys($array) !== range(0, count($array) - 1);
    }

    private function getCurrentOnlineUsers(): int
    {
        // This would typically check active sessions or use Redis
        return rand(5, 25); // Mock data
    }

    private function getOrdersToday(): int
    {
        return \App\Models\Order::whereDate('created_at', today())->count();
    }

    private function getRevenueToday(): float
    {
        return \App\Models\Order::where('status', 'completed')
            ->whereDate('created_at', today())
            ->sum('total_amount');
    }

    private function getRecentActivities(): array
    {
        return \App\Models\AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function($log) {
                return [
                    'action' => $log->action,
                    'user' => $log->user?->name ?? 'System',
                    'time' => $log->created_at->diffForHumans()
                ];
            })
            ->toArray();
    }

    private function getSystemStatus(): array
    {
        return [
            'database' => 'online',
            'cache' => 'online',
            'email' => 'online',
            'storage' => 'online'
        ];
    }

    private function calculateComparison(array $metrics1, array $metrics2): array
    {
        $comparison = [];
        
        // Compare revenue
        if (isset($metrics1['revenue']['total_revenue']) && isset($metrics2['revenue']['total_revenue'])) {
            $revenue1 = $metrics1['revenue']['total_revenue'];
            $revenue2 = $metrics2['revenue']['total_revenue'];
            $comparison['revenue_change'] = $revenue2 > 0 ? (($revenue1 - $revenue2) / $revenue2) * 100 : 0;
        }

        // Compare orders
        if (isset($metrics1['orders']['total_orders']) && isset($metrics2['orders']['total_orders'])) {
            $orders1 = $metrics1['orders']['total_orders'];
            $orders2 = $metrics2['orders']['total_orders'];
            $comparison['orders_change'] = $orders2 > 0 ? (($orders1 - $orders2) / $orders2) * 100 : 0;
        }

        // Compare customers
        if (isset($metrics1['customers']['total_new_customers']) && isset($metrics2['customers']['total_new_customers'])) {
            $customers1 = $metrics1['customers']['total_new_customers'];
            $customers2 = $metrics2['customers']['total_new_customers'];
            $comparison['customers_change'] = $customers2 > 0 ? (($customers1 - $customers2) / $customers2) * 100 : 0;
        }

        return $comparison;
    }
}