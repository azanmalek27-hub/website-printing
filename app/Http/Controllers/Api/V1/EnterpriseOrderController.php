<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\EnterpriseOrderService;
use App\Services\EnterprisePricingService;
use App\Http\Requests\CreateOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Requests\PriceCalculationRequest;
use App\Http\Resources\OrderResource;
use App\Http\Resources\PricingResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Enterprise Order API Controller
 * RESTful API for advanced order management with enterprise features
 */
class EnterpriseOrderController extends Controller
{
    public function __construct(
        private EnterpriseOrderService $orderService,
        private EnterprisePricingService $pricingService
    ) {
        $this->middleware('auth:api');
        $this->middleware('throttle:60,1')->only(['store', 'calculatePrice']);
        $this->middleware('throttle:30,1')->only(['bulkUpdate', 'analytics']);
    }

    /**
     * Get paginated orders with advanced filtering
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        // Build query with permissions
        $query = Order::query();
        
        // Apply user-based filtering
        if (!$user->hasRole(['admin', 'super-admin'])) {
            $query->where('user_id', $user->id);
        }
        
        // Apply filters
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', fn($q) => $q->where('name', 'LIKE', "%{$search}%"))
                  ->orWhereHas('user', fn($q) => $q->where('email', 'LIKE', "%{$search}%"));
            });
        }
        
        if ($request->has('tier')) {
            $query->whereHas('user', fn($q) => $q->where('tier', $request->tier));
        }
        
        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSorts = ['created_at', 'order_number', 'status', 'total', 'due_date'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }
        
        // Load relationships for efficiency
        $query->with([
            'user:id,name,email,tier',
            'orderItems.product:id,name,type',
            'serviceLevel:id,name,production_hours',
            'artworks:id,order_id,status,file_path',
        ]);
        
        $orders = $query->paginate($request->get('per_page', 15));
        
        return response()->json([
            'success' => true,
            'data' => OrderResource::collection($orders),
            'meta' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
                'filters_applied' => $request->except(['page', 'per_page']),
            ],
        ]);
    }

    /**
     * Get single order with detailed information
     */
    public function show(Order $order): JsonResponse
    {
        $user = Auth::user();
        
        // Check permissions
        if (!$user->hasRole(['admin', 'super-admin']) && $order->user_id !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        // Load comprehensive relationships
        $order->load([
            'user:id,name,email,phone,tier',
            'orderItems.product:id,name,type,image',
            'orderItems.machine:id,name,type',
            'orderItems.material:id,name,type,color',
            'orderItems.finishingOptions:id,name,description',
            'serviceLevel:id,name,description,production_hours',
            'artworks:id,file_path,file_name,status,uploaded_at',
            'invoice:id,invoice_number,status,due_date,total',
        ]);
        
        return response()->json([
            'success' => true,
            'data' => new OrderResource($order),
        ]);
    }

    /**
     * Create new order with enterprise validation
     */
    public function store(CreateOrderRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            // Create order using enterprise service
            $order = $this->orderService->createOrder($request->validated(), $user);
            
            Log::info('Order created successfully', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'user_id' => $user->id,
                'total' => $order->total,
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => new OrderResource($order->load([
                    'orderItems.product',
                    'user:id,name,email,tier'
                ])),
            ], 201);
            
        } catch (\Exception $e) {
            Log::error('Order creation failed', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
                'request_data' => $request->validated(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create order: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Update order status with workflow validation
     */
    public function updateStatus(Order $order, UpdateOrderStatusRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            // Check permissions for status updates
            if (!$this->canUpdateOrderStatus($user, $order, $request->status)) {
                return response()->json(['error' => 'Unauthorized status update'], 403);
            }
            
            $this->orderService->updateOrderStatus(
                $order,
                $request->status,
                $user,
                $request->only(['notes', 'reason', 'estimated_completion_at'])
            );
            
            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully',
                'data' => new OrderResource($order->fresh()),
            ]);
            
        } catch (\Exception $e) {
            Log::error('Order status update failed', [
                'order_id' => $order->id,
                'new_status' => $request->status,
                'error' => $e->getMessage(),
                'user_id' => $user->id,
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order status: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Calculate comprehensive pricing
     */
    public function calculatePrice(PriceCalculationRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $params = array_merge($request->validated(), [
                'user_tier' => $user->tier,
                'is_first_order' => $user->orders()->count() === 0,
            ]);
            
            // Get enterprise pricing
            $pricing = $this->pricingService->calculateEnterprisePrice($params);
            
            // Get bulk pricing tiers for comparison
            $bulkTiers = $this->pricingService->getBulkPricingTiers($params);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'pricing' => new PricingResource($pricing),
                    'bulk_tiers' => $bulkTiers,
                    'user_tier' => $user->tier,
                    'next_tier_benefit' => $pricing['savings_summary']['next_tier_benefit'] ?? null,
                ],
            ]);
            
        } catch (\Exception $e) {
            Log::error('Price calculation failed', [
                'error' => $e->getMessage(),
                'request_data' => $request->validated(),
                'user_id' => Auth::id(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to calculate price: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get dynamic pricing with market adjustments
     */
    public function getDynamicPricing(PriceCalculationRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $params = array_merge($request->validated(), [
                'user_tier' => $user->tier,
                'is_first_order' => $user->orders()->count() === 0,
            ]);
            
            $dynamicPricing = $this->pricingService->calculateDynamicPrice($params);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'dynamic_pricing' => $dynamicPricing,
                    'market_conditions' => [
                        'demand_level' => $this->getMarketDemandLevel(),
                        'capacity_status' => $this->getCapacityStatus(),
                        'updated_at' => now()->toISOString(),
                    ],
                ],
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get dynamic pricing: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Bulk update multiple orders
     */
    public function bulkUpdate(Request $request): JsonResponse
    {
        $request->validate([
            'order_ids' => 'required|array|min:1|max:50',
            'order_ids.*' => 'exists:orders,id',
            'action' => 'required|in:update_status,cancel,export',
            'status' => 'required_if:action,update_status|string',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $user = Auth::user();
        
        if (!$user->hasRole(['admin', 'super-admin'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        try {
            $orders = Order::whereIn('id', $request->order_ids)->get();
            $results = ['success' => 0, 'failed' => 0, 'errors' => []];
            
            foreach ($orders as $order) {
                try {
                    switch ($request->action) {
                        case 'update_status':
                            $this->orderService->updateOrderStatus(
                                $order,
                                $request->status,
                                $user,
                                ['notes' => $request->notes]
                            );
                            break;
                            
                        case 'cancel':
                            $this->orderService->updateOrderStatus(
                                $order,
                                'cancelled',
                                $user,
                                ['notes' => $request->notes]
                            );
                            break;
                    }
                    
                    $results['success']++;
                } catch (\Exception $e) {
                    $results['failed']++;
                    $results['errors'][] = [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'error' => $e->getMessage(),
                    ];
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => "Bulk operation completed: {$results['success']} succeeded, {$results['failed']} failed",
                'results' => $results,
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Bulk operation failed: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get comprehensive order analytics
     */
    public function analytics(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user->hasRole(['admin', 'super-admin', 'accountant'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $filters = $request->only(['date_from', 'date_to', 'status', 'user_tier']);
        
        $cacheKey = 'order_analytics_' . md5(serialize($filters) . $user->id);
        
        $analytics = Cache::remember($cacheKey, 1800, function () use ($filters) {
            return $this->orderService->getOrderAnalytics($filters);
        });
        
        // Add real-time metrics
        $analytics['real_time'] = [
            'orders_today' => Order::whereDate('created_at', today())->count(),
            'revenue_today' => Order::whereDate('created_at', today())->sum('total'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'in_production' => Order::where('status', 'production')->count(),
            'ready_for_collection' => Order::where('status', 'ready')->count(),
        ];
        
        return response()->json([
            'success' => true,
            'data' => $analytics,
            'generated_at' => now()->toISOString(),
        ]);
    }

    /**
     * Export orders to various formats
     */
    public function export(Request $request): JsonResponse
    {
        $request->validate([
            'format' => 'required|in:csv,excel,pdf',
            'filters' => 'array',
            'columns' => 'array',
        ]);
        
        $user = Auth::user();
        
        if (!$user->hasRole(['admin', 'super-admin', 'accountant'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        try {
            // This would integrate with a proper export service
            $exportService = app(\App\Services\DataExportService::class);
            $exportId = $exportService->generateOrderExport($request->all(), $user);
            
            return response()->json([
                'success' => true,
                'message' => 'Export initiated successfully',
                'export_id' => $exportId,
                'download_url' => route('api.v1.exports.download', $exportId),
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Export failed: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Check if user can update order status
     */
    private function canUpdateOrderStatus($user, Order $order, string $newStatus): bool
    {
        // Super admin can update any status
        if ($user->hasRole('super-admin')) {
            return true;
        }
        
        // Admin can update most statuses
        if ($user->hasRole('admin')) {
            return !in_array($newStatus, ['collected', 'delivered']); // These might need special handling
        }
        
        // Staff can update production-related statuses
        if ($user->hasRole('staff')) {
            $allowedStatuses = ['artwork_reviewing', 'artwork_approved', 'artwork_rejected', 'production', 'ready'];
            return in_array($newStatus, $allowedStatuses);
        }
        
        // Customers can only cancel their own orders
        if ($order->user_id === $user->id) {
            return $newStatus === 'cancelled' && $order->canBeCancelled();
        }
        
        return false;
    }

    /**
     * Get current market demand level
     */
    private function getMarketDemandLevel(): string
    {
        $recentOrders = Order::where('created_at', '>=', now()->subHours(24))->count();
        $averageOrders = Order::where('created_at', '>=', now()->subDays(30))->count() / 30;
        
        if ($averageOrders == 0) return 'normal';
        
        $ratio = $recentOrders / $averageOrders;
        
        return match (true) {
            $ratio > 1.5 => 'high',
            $ratio < 0.5 => 'low',
            default => 'normal',
        };
    }

    /**
     * Get overall capacity status
     */
    private function getCapacityStatus(): string
    {
        $activeOrders = Order::whereIn('status', ['production', 'artwork_approved'])->count();
        $totalCapacity = 100; // This would come from machine capacity calculation
        
        $utilizationPercent = ($activeOrders / $totalCapacity) * 100;
        
        return match (true) {
            $utilizationPercent > 90 => 'high_utilization',
            $utilizationPercent < 30 => 'low_utilization',
            default => 'normal_utilization',
        };
    }
}