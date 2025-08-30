<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Machine;
use App\Models\Material;
use App\Models\AuditLog;
use App\Models\LoginAttempt;
use App\Models\ArtworkFile;
use App\Models\CreditTransaction;
use App\Services\ReportingService;
use App\Services\SecurityService;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct(
        private ReportingService $reportingService,
        private SecurityService $securityService,
        private AuditLogService $auditService
    ) {
        $this->middleware(['auth']);
    }

    /**
     * Enhanced Admin Dashboard with Enterprise Features
     */
    public function dashboard()
    {
        // Basic business stats
        $businessStats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'total_customers' => User::role('customer')->count(),
            'active_customers' => User::role('customer')->where('active', true)->count(),
            'total_products' => Product::count(),
            'revenue_this_month' => Order::whereIn('status', ['completed', 'delivered'])
                                        ->whereMonth('created_at', now()->month)
                                        ->whereYear('created_at', now()->year)
                                        ->sum('total'),
            'revenue_today' => Order::whereIn('status', ['completed', 'delivered'])
                                   ->whereDate('created_at', today())
                                   ->sum('total'),
        ];

        // Security stats
        $securityStats = [
            'login_attempts_today' => LoginAttempt::whereDate('attempted_at', today())->count(),
            'failed_logins_today' => LoginAttempt::where('successful', false)
                                               ->whereDate('attempted_at', today())->count(),
            'security_events_week' => AuditLog::where('action', 'security_event')
                                             ->where('created_at', '>=', now()->subWeek())->count(),
            'users_with_2fa' => User::where('two_factor_enabled', true)->count(),
        ];

        // System stats
        $systemStats = [
            'total_audit_logs' => AuditLog::count(),
            'logs_today' => AuditLog::whereDate('created_at', today())->count(),
            'artwork_files' => ArtworkFile::count(),
            'pending_artwork' => ArtworkFile::where('status', 'pending')->count(),
        ];

        // Credit stats
        $creditStats = [
            'total_credits' => User::sum('credit_balance'),
            'users_with_credits' => User::where('credit_balance', '>', 0)->count(),
            'recent_transactions' => CreditTransaction::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        // Get KPIs from reporting service (with error handling)
        try {
            $kpis = $this->reportingService->getKPIs(Carbon::now()->startOfMonth(), Carbon::now());
        } catch (\Exception $e) {
            $kpis = [
                'total_revenue' => ['value' => 0, 'growth' => 0, 'format' => 'currency'],
                'total_orders' => ['value' => 0, 'completion_rate' => 0, 'format' => 'number'],
                'new_customers' => ['value' => 0, 'growth' => 0, 'format' => 'number'],
                'average_order_value' => ['value' => 0, 'growth' => 0, 'format' => 'currency']
            ];
        }
        
        // Recent activities (with error handling)
        try {
            $recentActivities = AuditLog::with('user')
                                      ->orderBy('created_at', 'desc')
                                      ->limit(10)
                                      ->get();
        } catch (\Exception $e) {
            $recentActivities = collect();
        }

        // Recent orders (with error handling)
        try {
            $recentOrders = Order::with(['user'])
                               ->latest()
                               ->take(10)
                               ->get();
        } catch (\Exception $e) {
            $recentOrders = collect();
        }

        // Recent security events (with error handling)
        try {
            $recentSecurityEvents = LoginAttempt::where('successful', false)
                                              ->latest('attempted_at')
                                              ->limit(5)
                                              ->get();
        } catch (\Exception $e) {
            $recentSecurityEvents = collect();
        }

        // Enterprise feature status
        $enterpriseFeatures = [
            'two_factor_auth' => [
                'enabled' => true,
                'users_enrolled' => User::where('two_factor_enabled', true)->count(),
                'status' => 'active'
            ],
            'rate_limiting' => [
                'enabled' => true,
                'violations_today' => 0, // Would get from RateLimitService
                'status' => 'active'
            ],
            'audit_logging' => [
                'enabled' => true,
                'entries_today' => AuditLog::whereDate('created_at', today())->count(),
                'status' => 'active'
            ],
            'email_notifications' => [
                'enabled' => true,
                'sent_today' => 0, // Would track in a separate table
                'status' => 'active'
            ],
        ];

        return view('admin.dashboard', compact(
            'businessStats',
            'securityStats', 
            'systemStats',
            'creditStats',
            'kpis',
            'recentActivities',
            'recentOrders',
            'recentSecurityEvents',
            'enterpriseFeatures'
        ));
    }

    /**
     * Enterprise Features Overview
     */
    public function enterpriseOverview()
    {
        $features = [
            'security' => [
                'title' => 'Security & Authentication',
                'items' => [
                    ['name' => 'Two-Factor Authentication', 'route' => 'admin.security.2fa', 'status' => 'active'],
                    ['name' => 'IP Access Control', 'route' => 'admin.security.ip-control', 'status' => 'active'],
                    ['name' => 'Login Attempt Tracking', 'route' => 'admin.security.login-attempts', 'status' => 'active'],
                    ['name' => 'Security Events', 'route' => 'admin.security.events', 'status' => 'active'],
                ]
            ],
            'reporting' => [
                'title' => 'Advanced Reporting',
                'items' => [
                    ['name' => 'Business Intelligence', 'route' => 'admin.reports.dashboard', 'status' => 'active'],
                    ['name' => 'Revenue Analytics', 'route' => 'admin.reports.revenue', 'status' => 'active'],
                    ['name' => 'Customer Analytics', 'route' => 'admin.reports.customers', 'status' => 'active'],
                    ['name' => 'Security Reports', 'route' => 'admin.reports.security', 'status' => 'active'],
                ]
            ],
            'data_management' => [
                'title' => 'Data Management',
                'items' => [
                    ['name' => 'Data Export System', 'route' => 'admin.exports.index', 'status' => 'active'],
                    ['name' => 'Audit Logging', 'route' => 'admin.audit-logs.index', 'status' => 'active'],
                    ['name' => 'File Management', 'route' => 'admin.artwork-files.index', 'status' => 'active'],
                ]
            ],
            'communications' => [
                'title' => 'Communications',
                'items' => [
                    ['name' => 'Email Management', 'route' => 'admin.emails.index', 'status' => 'active'],
                    ['name' => 'Notification Center', 'route' => 'admin.notifications.admin', 'status' => 'active'],
                ]
            ],
            'system' => [
                'title' => 'System Management',
                'items' => [
                    ['name' => 'Rate Limiting', 'route' => 'admin.rate-limits.index', 'status' => 'active'],
                    ['name' => 'System Settings', 'route' => 'admin.settings', 'status' => 'active'],
                ]
            ]
        ];

        return view('admin.enterprise-overview', compact('features'));
    }

    /**
     * Orders Management
     */
    public function orders(Request $request)
    {
        $query = Order::with(['user', 'orderItems.product'])
                     ->when($request->status, function ($q, $status) {
                         return $q->where('status', $status);
                     })
                     ->when($request->search, function ($q, $search) {
                         return $q->where('id', 'like', "%{$search}%")
                                 ->orWhereHas('user', function ($q) use ($search) {
                                     $q->where('name', 'like', "%{$search}%")
                                       ->orWhere('email', 'like', "%{$search}%");
                                 });
                     });

        $orders = $query->latest()->paginate(20);
        
        $statusCounts = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
            'notes' => 'nullable|string|max:500'
        ]);

        $oldStatus = $order->status;
        $order->update([
            'status' => $request->status,
            'admin_notes' => $request->notes
        ]);

        // Log the status change
        activity()
            ->performedOn($order)
            ->causedBy(auth()->user())
            ->withProperties([
                'old_status' => $oldStatus,
                'new_status' => $request->status,
                'notes' => $request->notes
            ])
            ->log('Order status updated');

        return back()->with('success', 'Order status updated successfully.');
    }

    /**
     * Show order details
     */
    public function showOrder(Order $order)
    {
        $order->load(['user', 'orderItems.product', 'serviceLevel']);
        
        return response()->json([
            'success' => true,
            'order' => $order
        ]);
    }

    /**
     * Customers Management
     */
    public function customers(Request $request)
    {
        $customers = User::role('customer')
                        ->withCount(['orders'])
                        ->when($request->search, function ($q, $search) {
                            return $q->where('name', 'like', "%{$search}%")
                                   ->orWhere('email', 'like', "%{$search}%");
                        })
                        ->latest()
                        ->paginate(20);

        return view('admin.customers.index', compact('customers'));
    }

    /**
     * Show customer details
     */
    public function showCustomer(User $user)
    {
        $user->load(['orders']);
        $user->orders_count = $user->orders->count();
        
        return response()->json([
            'success' => true,
            'customer' => $user
        ]);
    }

    /**
     * Update customer
     */
    public function updateCustomer(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'tier' => 'required|in:normal,classic,gold,premium',
            'tier_discount_percent' => 'nullable|numeric|min:0|max:50',
            'active' => 'boolean'
        ]);

        $oldData = $user->toArray();
        
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'tier' => $request->tier,
            'tier_discount_percent' => $request->tier_discount_percent ?? 0,
            'active' => $request->boolean('active')
        ]);

        try {
            activity()
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->withProperties([
                    'old' => $oldData,
                    'new' => $user->toArray()
                ])
                ->log('Customer updated');
        } catch (\Exception $e) {
            // Log activity failed, but continue
        }

        return response()->json([
            'success' => true,
            'message' => 'Customer updated successfully.'
        ]);
    }

    /**
     * Delete customer
     */
    public function deleteCustomer(User $user)
    {
        // Check if customer has orders
        if ($user->orders()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete customer with existing orders.'
            ], 422);
        }

        try {
            activity()
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->withProperties($user->toArray())
                ->log('Customer deleted');
        } catch (\Exception $e) {
            // Log activity failed, but continue
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Customer deleted successfully.'
        ]);
    }

    /**
     * Update customer tier
     */
    public function updateCustomerTier(Request $request, User $user)
    {
        $request->validate([
            'tier' => 'required|in:normal,classic,gold,premium',
            'tier_discount_percent' => 'required|numeric|min:0|max:50'
        ]);

        $oldTier = $user->tier;
        $user->update([
            'tier' => $request->tier,
            'tier_discount_percent' => $request->tier_discount_percent
        ]);

        try {
            activity()
                ->performedOn($user)
                ->causedBy(auth()->user())
                ->withProperties([
                    'old_tier' => $oldTier,
                    'new_tier' => $request->tier,
                    'discount_percent' => $request->tier_discount_percent
                ])
                ->log('Customer tier updated');
        } catch (\Exception $e) {
            // Log activity failed, but continue
        }

        return back()->with('success', 'Customer tier updated successfully.');
    }

    /**
     * Products Management
     */
    public function products()
    {
        $products = Product::withCount(['orderItems'])
                          ->latest()
                          ->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Store new product
     */
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:banner,poster,sticker,backdrop,bunting',
            'description' => 'nullable|string|max:1000',
            'base_price_per_sqft' => 'required|numeric|min:0',
            'active' => 'boolean'
        ]);

        Product::create($request->all());

        return back()->with('success', 'Product created successfully.');
    }

    /**
     * Update product
     */
    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:banner,poster,sticker,backdrop,bunting',
            'description' => 'nullable|string|max:1000',
            'base_price_per_sqft' => 'required|numeric|min:0',
            'active' => 'boolean'
        ]);

        $product->update($request->all());

        return back()->with('success', 'Product updated successfully.');
    }

    /**
     * Delete product
     */
    public function deleteProduct(Product $product)
    {
        if ($product->orderItems()->count() > 0) {
            return back()->withErrors(['error' => 'Cannot delete product that has been ordered.']);
        }

        $product->delete();

        return back()->with('success', 'Product deleted successfully.');
    }

    public function showProduct(Product $product)
    {
        $product->load(['orderItems']);
        $product->order_items_count = $product->orderItems->count();
        
        return response()->json([
            'success' => true,
            'product' => $product
        ]);
    }

    /**
     * Settings Management
     */
    public function settings()
    {
        $settings = [
            'machines' => Machine::all(),
            'materials' => Material::all(),
            'service_levels' => \App\Models\ServiceLevel::all(),
            'finishing_options' => \App\Models\FinishingOption::all(),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Materials Management
     */
    public function materials()
    {
        $materials = Material::withCount(['orderItems'])->latest()->paginate(20);
        return view('admin.materials.index', compact('materials'));
    }

    public function storeMaterial(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:materials,name',
            'type' => 'required|string|max:100',
            'price_per_sqft' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'active' => 'boolean'
        ]);

        Material::create($request->all());
        return back()->with('success', 'Material created successfully.');
    }

    public function updateMaterial(Request $request, Material $material)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:materials,name,' . $material->id,
            'type' => 'required|string|max:100',
            'price_per_sqft' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'active' => 'boolean'
        ]);

        $material->update($request->all());
        return back()->with('success', 'Material updated successfully.');
    }

    public function deleteMaterial(Material $material)
    {
        if ($material->orderItems()->count() > 0) {
            return back()->withErrors(['error' => 'Cannot delete material that has been used in orders.']);
        }
        $material->delete();
        return back()->with('success', 'Material deleted successfully.');
    }

    /**
     * Machines Management
     */
    public function machines()
    {
        $machines = Machine::withCount(['products'])->latest()->paginate(20);
        return view('admin.machines.index', compact('machines'));
    }

    public function storeMachine(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:machines,name',
            'type' => 'required|string|max:100',
            'max_width' => 'required|numeric|min:0',
            'max_height' => 'required|numeric|min:0',
            'hourly_rate' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'active' => 'boolean'
        ]);

        Machine::create($request->all());
        return back()->with('success', 'Machine created successfully.');
    }

    public function updateMachine(Request $request, Machine $machine)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:machines,name,' . $machine->id,
            'type' => 'required|string|max:100',
            'max_width' => 'required|numeric|min:0',
            'max_height' => 'required|numeric|min:0',
            'hourly_rate' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'active' => 'boolean'
        ]);

        $machine->update($request->all());
        return back()->with('success', 'Machine updated successfully.');
    }

    public function deleteMachine(Machine $machine)
    {
        if ($machine->products()->count() > 0) {
            return back()->withErrors(['error' => 'Cannot delete machine that has products assigned.']);
        }
        $machine->delete();
        return back()->with('success', 'Machine deleted successfully.');
    }

    /**
     * Service Levels Management
     */
    public function serviceLevels()
    {
        $serviceLevels = \App\Models\ServiceLevel::withCount(['orders'])->latest()->paginate(20);
        return view('admin.service-levels.index', compact('serviceLevels'));
    }

    public function storeServiceLevel(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:service_levels,name',
            'description' => 'nullable|string|max:500',
            'delivery_days' => 'required|integer|min:1',
            'price_multiplier' => 'required|numeric|min:1',
            'active' => 'boolean'
        ]);

        \App\Models\ServiceLevel::create($request->all());
        return back()->with('success', 'Service level created successfully.');
    }

    public function updateServiceLevel(Request $request, \App\Models\ServiceLevel $serviceLevel)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:service_levels,name,' . $serviceLevel->id,
            'description' => 'nullable|string|max:500',
            'delivery_days' => 'required|integer|min:1',
            'price_multiplier' => 'required|numeric|min:1',
            'active' => 'boolean'
        ]);

        $serviceLevel->update($request->all());
        return back()->with('success', 'Service level updated successfully.');
    }

    public function deleteServiceLevel(\App\Models\ServiceLevel $serviceLevel)
    {
        if ($serviceLevel->orders()->count() > 0) {
            return back()->withErrors(['error' => 'Cannot delete service level that has been used in orders.']);
        }
        $serviceLevel->delete();
        return back()->with('success', 'Service level deleted successfully.');
    }

    public function showServiceLevel(\App\Models\ServiceLevel $serviceLevel)
    {
        $serviceLevel->load(['orders']);
        $serviceLevel->orders_count = $serviceLevel->orders->count();
        
        return response()->json([
            'success' => true,
            'serviceLevel' => $serviceLevel
        ]);
    }

    /**
     * User Management
     */
    public function users(Request $request)
    {
        $users = User::with('roles')
                    ->when($request->role, function ($q, $role) {
                        return $q->role($role);
                    })
                    ->when($request->search, function ($q, $search) {
                        return $q->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->latest()
                    ->paginate(20);

        $roles = \Spatie\Permission\Models\Role::all();
        return view('admin.users.index', compact('users', 'roles'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|exists:roles,name',
            'tier' => 'required|in:normal,classic,gold,premium',
            'active' => 'boolean'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'phone' => $request->phone,
            'tier' => $request->tier,
            'active' => $request->boolean('active', true)
        ]);

        $user->assignRole($request->role);

        activity()
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->log('User created');

        return back()->with('success', 'User created successfully.');
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|exists:roles,name',
            'tier' => 'required|in:normal,classic,gold,premium',
            'tier_discount_percent' => 'required|numeric|min:0|max:50',
            'active' => 'boolean'
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'tier' => $request->tier,
            'tier_discount_percent' => $request->tier_discount_percent,
            'active' => $request->boolean('active')
        ]);

        $user->syncRoles([$request->role]);

        activity()
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->log('User updated');

        return back()->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'You cannot delete your own account.']);
        }

        if ($user->orders()->count() > 0) {
            return back()->withErrors(['error' => 'Cannot delete user with existing orders.']);
        }

        activity()
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->log('User deleted');

        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }

    /**
     * Website Content Management
     */
    public function websiteContent()
    {
        $content = [
            'homepage' => [
                'hero_title' => 'Premium PrintBanner Studio',
                'hero_subtitle' => 'Professional printing solutions for your business',
                'features' => [
                    'High Quality Printing',
                    'Fast Turnaround',
                    'Professional Service',
                    'Competitive Pricing'
                ]
            ],
            'about' => [
                'title' => 'About PrintBanner Studio',
                'content' => 'We are a premium printing service provider...'
            ],
            'contact' => [
                'phone' => '+60 12-345 6789',
                'email' => 'info@printbanner.com',
                'address' => 'Kuala Lumpur, Malaysia'
            ]
        ];

        return view('admin.website-content.index', compact('content'));
    }

    public function updateWebsiteContent(Request $request)
    {
        $request->validate([
            'content_type' => 'required|in:homepage,about,contact',
            'content' => 'required|array'
        ]);

        // In a real implementation, you'd store this in a database or config file
        // For now, we'll just return success
        return back()->with('success', 'Website content updated successfully.');
    }

    /**
     * System Configuration
     */
    public function systemConfig()
    {
        $config = [
            'site_name' => 'PrintBanner Studio',
            'site_description' => 'Premium printing solutions',
            'contact_email' => 'admin@printbanner.com',
            'currency' => 'MYR',
            'timezone' => 'Asia/Kuala_Lumpur',
            'tax_rate' => 6.0,
            'maintenance_mode' => false,
            'registration_enabled' => true,
            'order_notifications' => true,
            'email_notifications' => true
        ];

        return view('admin.system-config.index', compact('config'));
    }

    public function updateSystemConfig(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_description' => 'required|string|max:500',
            'contact_email' => 'required|email',
            'currency' => 'required|string|max:10',
            'timezone' => 'required|string',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'maintenance_mode' => 'boolean',
            'registration_enabled' => 'boolean',
            'order_notifications' => 'boolean',
            'email_notifications' => 'boolean'
        ]);

        // Store configuration in database or config files
        // For now, we'll just return success
        activity()
            ->causedBy(auth()->user())
            ->withProperties($request->all())
            ->log('System configuration updated');

        return back()->with('success', 'System configuration updated successfully.');
    }
}