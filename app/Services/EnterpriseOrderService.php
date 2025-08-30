<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\OrderItem;
use App\Services\CreditSystemService;
use App\Services\PricingService;
use App\Services\NotificationService;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Exception;

/**
 * Enterprise Order Management Service
 * Handles complex order workflows with enterprise features
 */
class EnterpriseOrderService
{
    public function __construct(
        private CreditSystemService $creditService,
        private PricingService $pricingService,
        private NotificationService $notificationService,
        private AuditLogService $auditService
    ) {}

    /**
     * Create enterprise-grade order with validation and audit trail
     */
    public function createOrder(array $orderData, User $user): Order
    {
        return DB::transaction(function () use ($orderData, $user) {
            // Validate user tier and credit limit
            $this->validateUserCapacity($user, $orderData['estimated_total'] ?? 0);
            
            // Create order with automatic numbering
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $this->generateEnterpriseOrderNumber(),
                'status' => 'draft',
                'customer_info' => $this->processCustomerInfo($orderData, $user),
                'service_level_id' => $orderData['service_level_id'] ?? null,
                'notes' => $orderData['notes'] ?? null,
                'subtotal' => 0,
                'tax' => 0,
                'total' => 0,
            ]);

            // Process order items with dynamic pricing
            foreach ($orderData['items'] as $itemData) {
                $this->addOrderItem($order, $itemData, $user);
            }

            // Calculate totals with tier discounts
            $this->calculateOrderTotals($order, $user);
            
            // Apply tier-based credit terms
            $this->applyCreditTerms($order, $user);
            
            // Log order creation
            $this->auditService->logOrderCreation($order, $user);
            
            // Send notifications
            $this->notificationService->sendOrderCreatedNotification($order);
            
            // Cache order for quick access
            $this->cacheOrderData($order);
            
            return $order->fresh();
        });
    }

    /**
     * Advanced order item creation with real-time pricing
     */
    private function addOrderItem(Order $order, array $itemData, User $user): OrderItem
    {
        $product = Product::findOrFail($itemData['product_id']);
        
        // Calculate dynamic pricing
        $pricing = $this->pricingService->calculateItemPrice([
            'product' => $product,
            'machine_id' => $itemData['machine_id'],
            'material_id' => $itemData['material_id'],
            'width' => $itemData['width'],
            'height' => $itemData['height'],
            'quantity' => $itemData['quantity'],
            'finishing_options' => $itemData['finishing_options'] ?? [],
            'user_tier' => $user->tier,
        ]);

        return OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'machine_id' => $itemData['machine_id'],
            'material_id' => $itemData['material_id'],
            'quantity' => $itemData['quantity'],
            'width' => $itemData['width'],
            'height' => $itemData['height'],
            'unit_price' => $pricing['unit_price'],
            'total_price' => $pricing['total_price'],
            'specifications' => $pricing['specifications'],
            'finishing_options' => $itemData['finishing_options'] ?? [],
            'artwork_requirements' => $this->generateArtworkRequirements($itemData),
        ]);
    }

    /**
     * Enterprise-grade order number generation
     */
    private function generateEnterpriseOrderNumber(): string
    {
        $prefix = config('app.order_prefix', 'PB');
        $year = date('Y');
        $month = date('m');
        
        // Get next sequence number for this month
        $lastOrder = Order::where('order_number', 'LIKE', "{$prefix}{$year}{$month}%")
            ->orderBy('order_number', 'desc')
            ->first();
        
        if ($lastOrder) {
            $lastSequence = (int) substr($lastOrder->order_number, -6);
            $newSequence = $lastSequence + 1;
        } else {
            $newSequence = 1;
        }
        
        return $prefix . $year . $month . str_pad($newSequence, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate order totals with enterprise tax handling
     */
    private function calculateOrderTotals(Order $order, User $user): void
    {
        $subtotal = $order->orderItems->sum('total_price');
        
        // Apply tier discount
        $discountPercent = $user->getTierDiscountPercentAttribute();
        $discountAmount = $subtotal * ($discountPercent / 100);
        $discountedSubtotal = $subtotal - $discountAmount;
        
        // Calculate tax (6% SST for Malaysia)
        $tax = $discountedSubtotal * 0.06;
        $total = $discountedSubtotal + $tax;
        
        $order->update([
            'subtotal' => $subtotal,
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'discounted_subtotal' => $discountedSubtotal,
            'tax' => $tax,
            'total' => $total,
        ]);
    }

    /**
     * Validate user ordering capacity
     */
    private function validateUserCapacity(User $user, float $estimatedTotal): void
    {
        // Check if user is active
        if (!$user->active) {
            throw new Exception('User account is not active');
        }
        
        // Check credit limit for business customers
        if ($user->tier === 'premium' && $estimatedTotal > $user->token_balance + 5000) {
            throw new Exception('Order exceeds available credit limit');
        }
        
        // Check daily order limit
        $dailyOrderTotal = Order::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->sum('total');
            
        $dailyLimit = match($user->tier) {
            'premium' => 50000,
            'gold' => 20000,
            'classic' => 10000,
            default => 5000
        };
        
        if ($dailyOrderTotal + $estimatedTotal > $dailyLimit) {
            throw new Exception('Daily order limit exceeded for your tier');
        }
    }

    /**
     * Apply credit terms based on user tier
     */
    private function applyCreditTerms(Order $order, User $user): void
    {
        $creditTerms = match($user->tier) {
            'premium' => ['days' => 30, 'limit' => 50000],
            'gold' => ['days' => 14, 'limit' => 20000], 
            'classic' => ['days' => 7, 'limit' => 10000],
            default => ['days' => 0, 'limit' => 0]
        };
        
        if ($creditTerms['limit'] > 0 && $order->total <= $creditTerms['limit']) {
            $order->update([
                'payment_terms' => $creditTerms['days'],
                'due_date' => now()->addDays($creditTerms['days']),
            ]);
        }
    }

    /**
     * Process customer information with validation
     */
    private function processCustomerInfo(array $orderData, User $user): array
    {
        return [
            'name' => $orderData['customer_name'] ?? $user->name,
            'email' => $orderData['customer_email'] ?? $user->email,
            'phone' => $orderData['customer_phone'] ?? $user->phone,
            'company' => $orderData['customer_company'] ?? null,
            'address' => $orderData['customer_address'] ?? null,
            'delivery_method' => $orderData['delivery_method'] ?? 'pickup',
            'delivery_address' => $orderData['delivery_address'] ?? null,
            'special_instructions' => $orderData['special_instructions'] ?? null,
        ];
    }

    /**
     * Generate artwork requirements based on product specifications
     */
    private function generateArtworkRequirements(array $itemData): array
    {
        $requirements = [
            'min_dpi' => 300,
            'color_mode' => 'CMYK',
            'bleed_mm' => 3,
            'accepted_formats' => ['PDF', 'AI', 'PSD', 'JPG', 'PNG'],
            'max_file_size_mb' => 100,
        ];

        // Add product-specific requirements
        if (isset($itemData['product_type'])) {
            $requirements = match($itemData['product_type']) {
                'banner' => array_merge($requirements, [
                    'min_dpi' => 150,
                    'recommended_dpi' => 200,
                    'outdoor_ink' => true,
                ]),
                'poster' => array_merge($requirements, [
                    'min_dpi' => 300,
                    'color_profile' => 'ISO Coated v2',
                ]),
                default => $requirements
            };
        }

        return $requirements;
    }

    /**
     * Cache order data for performance
     */
    private function cacheOrderData(Order $order): void
    {
        $cacheKey = "order:{$order->id}";
        $cacheData = [
            'order' => $order->toArray(),
            'items' => $order->orderItems->toArray(),
            'user' => $order->user->only(['id', 'name', 'email', 'tier']),
        ];
        
        Cache::put($cacheKey, $cacheData, 3600); // Cache for 1 hour
    }

    /**
     * Update order status with workflow validation
     */
    public function updateOrderStatus(Order $order, string $newStatus, User $updatedBy, array $metadata = []): bool
    {
        // Validate status transition
        if (!$this->isValidStatusTransition($order->status, $newStatus)) {
            throw new Exception("Invalid status transition from {$order->status} to {$newStatus}");
        }

        $oldStatus = $order->status;
        
        DB::transaction(function () use ($order, $newStatus, $updatedBy, $metadata, $oldStatus) {
            // Update order status
            $order->update([
                'status' => $newStatus,
                'status_updated_at' => now(),
                'status_updated_by' => $updatedBy->id,
            ]);

            // Log status change
            $this->auditService->logOrderStatusChange($order, $oldStatus, $newStatus, $updatedBy, $metadata);
            
            // Handle status-specific actions
            $this->handleStatusSpecificActions($order, $newStatus, $updatedBy);
            
            // Send notifications
            $this->notificationService->sendOrderStatusNotification($order, $oldStatus, $newStatus);
            
            // Update cache
            $this->cacheOrderData($order);
        });

        return true;
    }

    /**
     * Validate order status transitions
     */
    private function isValidStatusTransition(string $currentStatus, string $newStatus): bool
    {
        $allowedTransitions = [
            'draft' => ['pending', 'cancelled'],
            'pending' => ['confirmed', 'cancelled'],
            'confirmed' => ['artwork_uploaded', 'cancelled'],
            'artwork_uploaded' => ['artwork_reviewing', 'artwork_rejected'],
            'artwork_reviewing' => ['artwork_approved', 'artwork_rejected'],
            'artwork_rejected' => ['artwork_uploaded', 'cancelled'],
            'artwork_approved' => ['production'],
            'production' => ['ready', 'cancelled'],
            'ready' => ['collected', 'delivered'],
            'collected' => [], // Final state
            'delivered' => [], // Final state
            'cancelled' => [], // Final state
        ];

        return in_array($newStatus, $allowedTransitions[$currentStatus] ?? []);
    }

    /**
     * Handle actions specific to each status
     */
    private function handleStatusSpecificActions(Order $order, string $newStatus, User $updatedBy): void
    {
        match($newStatus) {
            'confirmed' => $this->handleOrderConfirmation($order, $updatedBy),
            'artwork_approved' => $this->handleArtworkApproval($order, $updatedBy),
            'production' => $this->handleProductionStart($order, $updatedBy),
            'ready' => $this->handleOrderReady($order, $updatedBy),
            'collected', 'delivered' => $this->handleOrderCompletion($order, $updatedBy),
            'cancelled' => $this->handleOrderCancellation($order, $updatedBy),
            default => null,
        };
    }

    /**
     * Handle order confirmation
     */
    private function handleOrderConfirmation(Order $order, User $updatedBy): void
    {
        $order->update(['confirmed_at' => now()]);
        
        // Reserve materials if needed
        // Generate production schedule
        // Send confirmation email
    }

    /**
     * Handle artwork approval
     */
    private function handleArtworkApproval(Order $order, User $updatedBy): void
    {
        // Generate production job ticket
        // Update material requirements
        // Schedule production
    }

    /**
     * Handle production start
     */
    private function handleProductionStart(Order $order, User $updatedBy): void
    {
        // Allocate machine resources
        // Deduct material inventory
        // Set estimated completion date
        
        $serviceLevel = $order->serviceLevel;
        if ($serviceLevel) {
            $estimatedCompletion = now()->addHours($serviceLevel->production_hours);
            $order->update(['estimated_completion_at' => $estimatedCompletion]);
        }
    }

    /**
     * Handle order ready for collection
     */
    private function handleOrderReady(Order $order, User $updatedBy): void
    {
        // Send ready notification
        // Generate collection QR code
        // Update inventory
    }

    /**
     * Handle order completion
     */
    private function handleOrderCompletion(Order $order, User $updatedBy): void
    {
        $timestamp = now();
        
        $order->update([
            $order->status === 'collected' ? 'collected_at' : 'delivered_at' => $timestamp,
            'completed_at' => $timestamp,
        ]);
        
        // Generate invoice if not exists
        if (!$order->invoice) {
            app(InvoicePdfService::class)->generateInvoice($order);
        }
        
        // Update customer tier points
        $this->updateCustomerTierPoints($order->user, $order->total);
    }

    /**
     * Handle order cancellation
     */
    private function handleOrderCancellation(Order $order, User $updatedBy): void
    {
        // Reverse material allocations
        // Process refunds if applicable
        // Update production schedule
    }

    /**
     * Update customer tier points
     */
    private function updateCustomerTierPoints(User $user, float $orderTotal): void
    {
        $points = floor($orderTotal / 10); // 1 point per RM10
        
        // This would integrate with a points system
        // For now, we'll just log it
        $this->auditService->logTierPointsEarned($user, $points, $orderTotal);
    }

    /**
     * Get order analytics
     */
    public function getOrderAnalytics(array $filters = []): array
    {
        $cacheKey = 'order_analytics_' . md5(serialize($filters));
        
        return Cache::remember($cacheKey, 1800, function () use ($filters) {
            $query = Order::query();
            
            // Apply filters
            if (isset($filters['date_from'])) {
                $query->whereDate('created_at', '>=', $filters['date_from']);
            }
            
            if (isset($filters['date_to'])) {
                $query->whereDate('created_at', '<=', $filters['date_to']);
            }
            
            if (isset($filters['status'])) {
                $query->where('status', $filters['status']);
            }
            
            if (isset($filters['user_tier'])) {
                $query->whereHas('user', fn($q) => $q->where('tier', $filters['user_tier']));
            }
            
            return [
                'total_orders' => $query->count(),
                'total_revenue' => $query->sum('total'),
                'average_order_value' => $query->avg('total'),
                'orders_by_status' => $query->groupBy('status')->selectRaw('status, count(*) as count')->get(),
                'revenue_by_tier' => $query->join('users', 'orders.user_id', '=', 'users.id')
                    ->groupBy('users.tier')
                    ->selectRaw('users.tier, sum(orders.total) as revenue')
                    ->get(),
            ];
        });
    }
}