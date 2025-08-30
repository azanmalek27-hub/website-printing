<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SimpleOrderService
{
    /**
     * Create instant order with fixed pricing (like syprinting.com.my)
     */
    public function createInstantOrder(array $orderData): array
    {
        DB::beginTransaction();
        try {
            $user = auth()->user();
            $product = Product::findOrFail($orderData['product_id']);
            
            // Calculate fixed price based on size selection
            $pricing = $this->calculateFixedPricing($product, $orderData);
            
            // Create order
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $user->id,
                'status' => 'pending_artwork', // Start with pending artwork
                'subtotal' => $pricing['subtotal'],
                'sst_amount' => $pricing['sst_amount'],
                'grand_total' => $pricing['grand_total'],
                'currency' => 'MYR',
                'billing_name' => $user->name,
                'billing_email' => $user->email,
                'billing_phone' => $user->phone ?? '',
                'billing_address' => $user->address ?? '',
                'notes' => $orderData['notes'] ?? '',
                'delivery_method' => $orderData['delivery_method'] ?? 'pickup',
                'delivery_date_requested' => $orderData['delivery_date'] ?? null
            ]);

            // Create order item
            $orderItem = OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'material_id' => $orderData['material_id'] ?? null,
                'machine_id' => $orderData['machine_id'] ?? null,
                'width_ft' => $orderData['width_ft'],
                'height_ft' => $orderData['height_ft'],
                'area_sqft' => $orderData['width_ft'] * $orderData['height_ft'],
                'quantity' => $orderData['quantity'],
                'unit_price' => $pricing['unit_price'],
                'total_price' => $pricing['item_total'],
                'specifications' => [
                    'size_name' => $orderData['size_name'] ?? '',
                    'material_name' => $orderData['material_name'] ?? '',
                    'finishing_options' => $orderData['finishing_options'] ?? [],
                    'urgent' => $orderData['urgent'] ?? false,
                    'custom_requirements' => $orderData['custom_requirements'] ?? ''
                ],
                'artwork_status' => 'pending'
            ]);

            DB::commit();

            return [
                'success' => true,
                'order' => $order,
                'order_item' => $orderItem,
                'message' => 'Tempahan berjaya dibuat. Sila muat naik artwork anda.'
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Order creation failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Gagal membuat tempahan. Sila cuba lagi.'
            ];
        }
    }

    /**
     * Calculate fixed pricing like syprinting.com.my
     */
    private function calculateFixedPricing(Product $product, array $data): array
    {
        $basePrice = $this->getFixedPrice($product->type, $data['width_ft'], $data['height_ft']);
        $materialMultiplier = $this->getMaterialMultiplier($data['material_id'] ?? null);
        $finishingCost = $this->calculateFinishingCost($data['finishing_options'] ?? []);
        $urgentSurcharge = ($data['urgent'] ?? false) ? $basePrice * 0.3 : 0; // 30% surcharge for urgent
        
        $unitPrice = ($basePrice * $materialMultiplier) + $finishingCost + $urgentSurcharge;
        $subtotal = $unitPrice * $data['quantity'];
        $sstAmount = $subtotal * 0.06; // 6% SST
        $grandTotal = $subtotal + $sstAmount;

        return [
            'unit_price' => round($unitPrice, 2),
            'item_total' => round($subtotal, 2),
            'subtotal' => round($subtotal, 2),
            'sst_amount' => round($sstAmount, 2),
            'grand_total' => round($grandTotal, 2)
        ];
    }

    /**
     * Get fixed pricing based on product type and size
     * Mimic syprinting.com.my fixed size pricing
     */
    private function getFixedPrice(string $productType, float $widthFt, float $heightFt): float
    {
        $area = $widthFt * $heightFt;
        
        return match($productType) {
            'bunting' => match(true) {
                $area <= 2 => 15.00,    // Small bunting
                $area <= 6 => 25.00,    // Medium bunting  
                $area <= 12 => 45.00,   // Large bunting
                default => 8.00 * $area // Custom size: RM8/sqft
            },
            'banner' => match(true) {
                $area <= 10 => 50.00,   // 3x3 banner
                $area <= 20 => 80.00,   // 4x5 banner
                $area <= 30 => 120.00,  // 5x6 banner
                default => 6.00 * $area // Custom size: RM6/sqft
            },
            'poster' => match(true) {
                $area <= 1 => 8.00,     // A4 size
                $area <= 2 => 12.00,    // A3 size
                $area <= 4 => 20.00,    // A2 size
                default => 12.00 * $area // Custom size: RM12/sqft
            },
            'sticker' => match(true) {
                $area <= 1 => 20.00,    // Small sticker
                $area <= 4 => 35.00,    // Medium sticker
                default => 15.00 * $area // Custom size: RM15/sqft
            },
            'backdrop' => match(true) {
                $area <= 50 => 200.00,  // Standard backdrop 8x6ft
                $area <= 80 => 300.00,  // Large backdrop 10x8ft
                default => 5.00 * $area // Custom size: RM5/sqft
            },
            default => 10.00 * $area // Default: RM10/sqft
        };
    }

    /**
     * Get material multiplier
     */
    private function getMaterialMultiplier(?int $materialId): float
    {
        if (!$materialId) return 1.0;
        
        $material = \App\Models\Material::find($materialId);
        return $material?->price_multiplier ?? 1.0;
    }

    /**
     * Calculate finishing costs
     */
    private function calculateFinishingCost(array $finishingOptions): float
    {
        $totalCost = 0;
        
        foreach ($finishingOptions as $option) {
            if (is_array($option) && isset($option['type'], $option['price'])) {
                $totalCost += (float) $option['price'];
            }
        }
        
        return $totalCost;
    }

    /**
     * Generate order number
     */
    private function generateOrderNumber(): string
    {
        $prefix = 'PB'; // PrintBanner
        $date = date('Ymd');
        $sequence = str_pad(Order::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        
        return $prefix . $date . $sequence;
    }

    /**
     * Update order status with reason
     */
    public function updateOrderStatus(int $orderId, string $status, string $reason = ''): array
    {
        try {
            $order = Order::findOrFail($orderId);
            
            $statusHistory = $order->status_history ?? [];
            $statusHistory[] = [
                'status' => $status,
                'reason' => $reason,
                'updated_by' => auth()->user()->name ?? 'System',
                'updated_at' => now()->toISOString()
            ];
            
            $order->update([
                'status' => $status,
                'status_history' => $statusHistory,
                'status_updated_at' => now()
            ]);

            // Send notification to customer
            $this->sendStatusUpdateNotification($order, $status, $reason);

            return [
                'success' => true,
                'message' => 'Status tempahan berjaya dikemas kini.'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Gagal mengemas kini status.'
            ];
        }
    }

    /**
     * Get available delivery dates (exclude weekends & public holidays)
     */
    public function getAvailableDeliveryDates(int $daysAhead = 14): array
    {
        $dates = [];
        $current = now()->addDay(); // Start from tomorrow
        
        for ($i = 0; $i < $daysAhead * 2; $i++) {
            // Skip weekends
            if ($current->isWeekend()) {
                $current->addDay();
                continue;
            }
            
            // Skip public holidays (basic Malaysian holidays)
            if ($this->isPublicHoliday($current)) {
                $current->addDay();
                continue;
            }
            
            $dates[] = [
                'date' => $current->format('Y-m-d'),
                'display' => $current->format('D, d M Y'),
                'is_urgent' => $current->diffInDays(now()) <= 1
            ];
            
            $current->addDay();
            
            if (count($dates) >= $daysAhead) break;
        }
        
        return $dates;
    }

    /**
     * Check if date is public holiday (simplified)
     */
    private function isPublicHoliday(\Carbon\Carbon $date): bool
    {
        $holidays = [
            '01-01', // New Year
            '02-01', // Federal Territory Day (example)
            '05-01', // Labour Day
            '08-31', // Merdeka Day
            '09-16', // Malaysia Day
            '12-25', // Christmas
        ];
        
        return in_array($date->format('m-d'), $holidays);
    }

    /**
     * Send status update notification
     */
    private function sendStatusUpdateNotification(Order $order, string $status, string $reason): void
    {
        $statusMessages = [
            'confirmed' => 'Tempahan anda telah disahkan dan sedang diproses.',
            'artwork_review' => 'Artwork anda sedang disemak oleh pasukan kami.',
            'artwork_approved' => 'Artwork anda telah diluluskan. Printing akan dimulakan.',
            'in_production' => 'Tempahan anda sedang dalam proses printing.',
            'quality_check' => 'Produk anda sedang melalui pemeriksaan kualiti.',
            'ready_pickup' => 'Tempahan anda sudah siap untuk diambil!',
            'completed' => 'Tempahan anda telah selesai. Terima kasih!',
            'cancelled' => 'Tempahan anda telah dibatalkan.' . ($reason ? " Sebab: {$reason}" : ''),
            'on_hold' => 'Tempahan anda ditangguhkan sementara.' . ($reason ? " Sebab: {$reason}" : '')
        ];

        $message = $statusMessages[$status] ?? "Status tempahan dikemas kini kepada: {$status}";
        
        // Create user notification
        \App\Models\UserNotification::create([
            'user_id' => $order->user_id,
            'type' => 'order_status_update',
            'title' => "Tempahan #{$order->order_number}",
            'message' => $message,
            'data' => [
                'order_id' => $order->id,
                'status' => $status,
                'reason' => $reason
            ]
        ]);

        // TODO: Send email/SMS notification
    }
}