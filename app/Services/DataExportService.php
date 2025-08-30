<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\AuditLog;
use App\Models\LoginAttempt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DataExportService
{
    public function exportUsers(array $filters = []): array
    {
        $query = User::query();

        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        if (isset($filters['tier'])) {
            $query->where('tier', $filters['tier']);
        }

        if (isset($filters['active'])) {
            $query->where('active', $filters['active']);
        }

        $users = $query->with(['roles'])->get();

        return $users->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'whatsapp_phone' => $user->whatsapp_phone,
                'tier' => $user->tier,
                'tier_name' => $user->tier_name,
                'token_balance' => $user->token_balance,
                'active' => $user->active ? 'Yes' : 'No',
                'roles' => $user->roles->pluck('name')->join(', '),
                'created_at' => $user->created_at->format('Y-m-d H:i:s'),
                'last_login_at' => $user->last_login_at?->format('Y-m-d H:i:s') ?? 'Never',
                'two_factor_enabled' => $user->two_factor_enabled ? 'Yes' : 'No',
                'email_verified' => $user->email_verified_at ? 'Yes' : 'No',
            ];
        })->toArray();
    }

    public function exportOrders(array $filters = []): array
    {
        $query = Order::query();

        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        $orders = $query->with(['user', 'items.product'])->get();

        return $orders->map(function ($order) {
            return [
                'order_number' => $order->order_number,
                'customer_name' => $order->user->name,
                'customer_email' => $order->user->email,
                'status' => ucfirst($order->status),
                'total_amount' => number_format($order->total_amount, 2),
                'items_count' => $order->items->count(),
                'products' => $order->items->map(function ($item) {
                    return $item->product->name . ' (Qty: ' . $item->quantity . ')';
                })->join('; '),
                'created_at' => $order->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $order->updated_at->format('Y-m-d H:i:s'),
                'delivery_date' => $order->delivery_date?->format('Y-m-d') ?? 'Not set',
                'notes' => $order->notes ?? '',
            ];
        })->toArray();
    }

    public function exportProducts(array $filters = []): array
    {
        $query = Product::query();

        if (isset($filters['active'])) {
            $query->where('is_active', $filters['active']);
        }

        if (isset($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        $products = $query->with(['machines', 'materials'])->get();

        return $products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'category' => $product->category,
                'description' => $product->description,
                'base_price' => number_format($product->base_price, 2),
                'unit' => $product->unit,
                'is_active' => $product->is_active ? 'Yes' : 'No',
                'machines' => $product->machines->pluck('name')->join(', '),
                'materials' => $product->materials->pluck('name')->join(', '),
                'created_at' => $product->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $product->updated_at->format('Y-m-d H:i:s'),
            ];
        })->toArray();
    }

    public function exportSecurityLogs(array $filters = []): array
    {
        $query = LoginAttempt::query();

        if (isset($filters['date_from'])) {
            $query->where('attempted_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('attempted_at', '<=', $filters['date_to']);
        }

        if (isset($filters['successful'])) {
            $query->where('successful', $filters['successful']);
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        $attempts = $query->orderBy('attempted_at', 'desc')->get();

        return $attempts->map(function ($attempt) {
            return [
                'id' => $attempt->id,
                'ip_address' => $attempt->ip_address,
                'email' => $attempt->email ?? 'Unknown',
                'type' => ucfirst(str_replace('_', ' ', $attempt->type)),
                'successful' => $attempt->successful ? 'Yes' : 'No',
                'failure_reason' => $attempt->failure_reason ?? '',
                'user_agent' => $attempt->user_agent ?? '',
                'attempted_at' => $attempt->attempted_at->format('Y-m-d H:i:s'),
            ];
        })->toArray();
    }

    public function exportToCSV(array $data, string $filename): string
    {
        if (empty($data)) {
            throw new \Exception('No data to export');
        }

        $csvContent = '';
        
        // Add headers
        $headers = array_keys($data[0]);
        $csvContent .= implode(',', array_map(function($header) {
            return '"' . str_replace('"', '""', $header) . '"';
        }, $headers)) . "\n";

        // Add data rows
        foreach ($data as $row) {
            $csvRow = array_map(function($value) {
                return '"' . str_replace('"', '""', $value ?? '') . '"';
            }, array_values($row));
            $csvContent .= implode(',', $csvRow) . "\n";
        }

        // Store file
        $filePath = 'exports/' . $filename;
        Storage::disk('local')->put($filePath, $csvContent);

        return $filePath;
    }

    public function exportToJSON(array $data, string $filename): string
    {
        $jsonContent = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
        $filePath = 'exports/' . $filename;
        Storage::disk('local')->put($filePath, $jsonContent);

        return $filePath;
    }

    public function exportToXML(array $data, string $filename, string $rootElement = 'data'): string
    {
        $xml = new \SimpleXMLElement('<' . $rootElement . '/>');
        
        foreach ($data as $index => $item) {
            $element = $xml->addChild('item');
            foreach ($item as $key => $value) {
                // Clean key name for XML compatibility
                $cleanKey = preg_replace('/[^a-zA-Z0-9_]/', '_', $key);
                $element->addChild($cleanKey, htmlspecialchars($value ?? ''));
            }
        }

        $xmlContent = $xml->asXML();
        
        $filePath = 'exports/' . $filename;
        Storage::disk('local')->put($filePath, $xmlContent);

        return $filePath;
    }

    public function exportAnalytics(array $filters = []): array
    {
        $dateFrom = $filters['date_from'] ?? Carbon::now()->subMonth();
        $dateTo = $filters['date_to'] ?? Carbon::now();

        return [
            'summary' => [
                'total_users' => User::count(),
                'active_users' => User::where('active', true)->count(),
                'total_orders' => Order::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
                'completed_orders' => Order::where('status', 'completed')
                    ->whereBetween('created_at', [$dateFrom, $dateTo])->count(),
                'total_revenue' => Order::where('status', 'completed')
                    ->whereBetween('created_at', [$dateFrom, $dateTo])
                    ->sum('total_amount'),
                'failed_logins' => LoginAttempt::where('successful', false)
                    ->whereBetween('attempted_at', [$dateFrom, $dateTo])->count(),
            ],
            'user_tiers' => User::select('tier', DB::raw('count(*) as count'))
                ->groupBy('tier')->get()->toArray(),
            'order_status_breakdown' => Order::select('status', DB::raw('count(*) as count'))
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->groupBy('status')->get()->toArray(),
            'monthly_orders' => Order::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('count(*) as count'),
                DB::raw('sum(total_amount) as revenue')
            )->whereBetween('created_at', [$dateFrom, $dateTo])
             ->groupBy('year', 'month')
             ->orderBy('year', 'desc')
             ->orderBy('month', 'desc')
             ->get()->toArray(),
        ];
    }

    public function getAvailableExports(): array
    {
        return [
            'users' => [
                'name' => 'Users Export',
                'description' => 'Export user data with filters',
                'filters' => ['date_from', 'date_to', 'tier', 'active']
            ],
            'orders' => [
                'name' => 'Orders Export',
                'description' => 'Export order data with customer info',
                'filters' => ['date_from', 'date_to', 'status', 'user_id']
            ],
            'products' => [
                'name' => 'Products Export',
                'description' => 'Export product catalog',
                'filters' => ['active', 'category']
            ],
            'security_logs' => [
                'name' => 'Security Logs Export',
                'description' => 'Export login attempts and security events',
                'filters' => ['date_from', 'date_to', 'successful', 'type']
            ],
            'analytics' => [
                'name' => 'Analytics Export',
                'description' => 'Export business analytics and reports',
                'filters' => ['date_from', 'date_to']
            ]
        ];
    }

    public function cleanupOldExports(int $days = 7): int
    {
        $files = Storage::disk('local')->files('exports');
        $deleted = 0;
        
        foreach ($files as $file) {
            $lastModified = Storage::disk('local')->lastModified($file);
            if ($lastModified < Carbon::now()->subDays($days)->timestamp) {
                Storage::disk('local')->delete($file);
                $deleted++;
            }
        }

        return $deleted;
    }
}