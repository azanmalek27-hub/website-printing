<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\SimpleOrderService;
use App\Services\CreditSystemService;
use App\Models\Product;
use App\Models\Order;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimpleOrderController extends Controller
{
    public function __construct(
        private SimpleOrderService $orderService,
        private CreditSystemService $creditService
    ) {
        $this->middleware('auth');
    }

    /**
     * Show product page with instant pricing
     */
    public function showProduct(Product $product)
    {
        $materials = Material::active()->orderBySort()->get();
        $fixedSizes = $this->getFixedSizes($product->type);
        $finishingOptions = $this->getFinishingOptions($product->type);
        $deliveryDates = $this->orderService->getAvailableDeliveryDates();
        
        return view('products.simple-order', compact(
            'product', 
            'materials', 
            'fixedSizes', 
            'finishingOptions',
            'deliveryDates'
        ));
    }

    /**
     * Create instant order (like syprinting.com.my)
     */
    public function createInstantOrder(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'width_ft' => 'required|numeric|min:0.1',
            'height_ft' => 'required|numeric|min:0.1', 
            'quantity' => 'required|integer|min:1|max:100',
            'material_id' => 'nullable|exists:materials,id',
            'finishing_options' => 'nullable|array',
            'delivery_method' => 'required|in:pickup,delivery',
            'delivery_date' => 'nullable|date|after:today',
            'urgent' => 'boolean',
            'custom_requirements' => 'nullable|string|max:500',
            'artwork_file' => 'nullable|file|max:102400', // 100MB max
            'notes' => 'nullable|string|max:1000'
        ], [
            'product_id.required' => 'Sila pilih produk.',
            'width_ft.required' => 'Sila masukkan lebar.',
            'height_ft.required' => 'Sila masukkan tinggi.',
            'quantity.required' => 'Sila masukkan kuantiti.',
            'delivery_method.required' => 'Sila pilih kaedah penghantaran.',
            'artwork_file.max' => 'Saiz fail artwork tidak boleh melebihi 100MB.'
        ]);

        // Create order
        $result = $this->orderService->createInstantOrder($request->all());

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        $order = $result['order'];

        // Handle artwork upload if provided
        if ($request->hasFile('artwork_file')) {
            $this->handleArtworkUpload($request, $result['order_item']);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Tempahan berjaya dibuat! Nombor tempahan: ' . $order->order_number);
    }

    /**
     * Show order details
     */
    public function showOrder(Order $order)
    {
        // Verify ownership
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Akses tidak dibenarkan.');
        }

        $creditBalance = $this->creditService->getCreditBalance(Auth::id());
        $canPayWithCredit = $order->status === 'pending_payment' && $creditBalance >= $order->grand_total;

        return view('orders.show-simple', compact('order', 'creditBalance', 'canPayWithCredit'));
    }

    /**
     * Pay order with credit balance
     */
    public function payWithCredit(Request $request, Order $order)
    {
        // Verify ownership
        if ($order->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses tidak dibenarkan.'
            ], 403);
        }

        $result = $this->creditService->payOrderWithCredits($order->id);

        return response()->json($result);
    }

    /**
     * Get instant price calculation
     */
    public function getInstantPrice(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'width_ft' => 'required|numeric|min:0.1',
            'height_ft' => 'required|numeric|min:0.1',
            'quantity' => 'required|integer|min:1',
            'material_id' => 'nullable|exists:materials,id',
            'finishing_options' => 'nullable|array',
            'urgent' => 'boolean'
        ]);

        $product = Product::findOrFail($request->product_id);
        
        // Use SimpleOrderService to calculate pricing
        $tempData = $request->all();
        $pricing = $this->calculateInstantPricing($product, $tempData);

        return response()->json([
            'success' => true,
            'pricing' => $pricing,
            'formatted' => [
                'unit_price' => 'RM ' . number_format($pricing['unit_price'], 2),
                'subtotal' => 'RM ' . number_format($pricing['subtotal'], 2),
                'sst_amount' => 'RM ' . number_format($pricing['sst_amount'], 2),
                'grand_total' => 'RM ' . number_format($pricing['grand_total'], 2)
            ]
        ]);
    }

    /**
     * Get my orders list
     */
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $creditBalance = $this->creditService->getCreditBalance(Auth::id());

        return view('orders.my-orders', compact('orders', 'creditBalance'));
    }

    /**
     * Cancel order
     */
    public function cancelOrder(Request $request, Order $order)
    {
        // Verify ownership
        if ($order->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses tidak dibenarkan.'
            ], 403);
        }

        // Check if cancellable
        if (!in_array($order->status, ['pending_artwork', 'pending_payment', 'artwork_review'])) {
            return response()->json([
                'success' => false,
                'message' => 'Tempahan ini tidak boleh dibatalkan pada status semasa.'
            ]);
        }

        $request->validate([
            'cancel_reason' => 'required|string|max:500'
        ], [
            'cancel_reason.required' => 'Sila nyatakan sebab pembatalan.'
        ]);

        $result = $this->orderService->updateOrderStatus(
            $order->id, 
            'cancelled', 
            $request->cancel_reason
        );

        return response()->json($result);
    }

    /**
     * Get fixed sizes for product type (like syprinting.com.my)
     */
    private function getFixedSizes(string $productType): array
    {
        return match($productType) {
            'bunting' => [
                ['name' => 'Small Bunting (1x2 ft)', 'width' => 1, 'height' => 2, 'price' => 15.00],
                ['name' => 'Medium Bunting (2x3 ft)', 'width' => 2, 'height' => 3, 'price' => 25.00],
                ['name' => 'Large Bunting (3x4 ft)', 'width' => 3, 'height' => 4, 'price' => 45.00],
                ['name' => 'Custom Size', 'width' => 0, 'height' => 0, 'price' => 0]
            ],
            'banner' => [
                ['name' => 'Standard Banner (3x3 ft)', 'width' => 3, 'height' => 3, 'price' => 50.00],
                ['name' => 'Large Banner (4x5 ft)', 'width' => 4, 'height' => 5, 'price' => 80.00],
                ['name' => 'Extra Large Banner (5x6 ft)', 'width' => 5, 'height' => 6, 'price' => 120.00],
                ['name' => 'Custom Size', 'width' => 0, 'height' => 0, 'price' => 0]
            ],
            'poster' => [
                ['name' => 'A4 Size (8.3x11.7 inches)', 'width' => 0.69, 'height' => 0.975, 'price' => 8.00],
                ['name' => 'A3 Size (11.7x16.5 inches)', 'width' => 0.975, 'height' => 1.375, 'price' => 12.00],
                ['name' => 'A2 Size (16.5x23.4 inches)', 'width' => 1.375, 'height' => 1.95, 'price' => 20.00],
                ['name' => 'Custom Size', 'width' => 0, 'height' => 0, 'price' => 0]
            ],
            default => [
                ['name' => 'Custom Size', 'width' => 0, 'height' => 0, 'price' => 0]
            ]
        };
    }

    /**
     * Get finishing options
     */
    private function getFinishingOptions(string $productType): array
    {
        return match($productType) {
            'bunting', 'banner' => [
                ['type' => 'eyelet', 'name' => 'Eyelet (per piece)', 'price' => 2.00],
                ['type' => 'hem', 'name' => 'Hemming (per meter)', 'price' => 3.00],
                ['type' => 'rope', 'name' => 'Rope Finishing', 'price' => 5.00]
            ],
            'poster' => [
                ['type' => 'lamination', 'name' => 'Lamination (Glossy)', 'price' => 5.00],
                ['type' => 'mounting', 'name' => 'Foam Board Mounting', 'price' => 8.00]
            ],
            'sticker' => [
                ['type' => 'die_cut', 'name' => 'Die Cut Shape', 'price' => 10.00],
                ['type' => 'kiss_cut', 'name' => 'Kiss Cut', 'price' => 5.00]
            ],
            default => []
        };
    }

    /**
     * Handle artwork upload
     */
    private function handleArtworkUpload(Request $request, $orderItem)
    {
        if (!$request->hasFile('artwork_file')) return;

        try {
            $file = $request->file('artwork_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('artwork/' . Auth::id(), $filename, 'private');

            \App\Models\ArtworkFile::create([
                'user_id' => Auth::id(),
                'order_item_id' => $orderItem->id,
                'original_filename' => $file->getClientOriginalName(),
                'stored_filename' => $filename,
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'status' => 'uploaded',
                'is_print_ready' => false
            ]);

            // Update order item status
            $orderItem->update(['artwork_status' => 'uploaded']);

        } catch (\Exception $e) {
            \Log::error('Artwork upload failed: ' . $e->getMessage());
        }
    }

    /**
     * Calculate instant pricing (temporary method)
     */
    private function calculateInstantPricing(Product $product, array $data): array
    {
        // This is a simplified version for instant calculation
        $basePrice = $this->getFixedPriceSimple($product->type, $data['width_ft'], $data['height_ft']);
        $materialMultiplier = 1.0;
        
        if (isset($data['material_id']) && $data['material_id']) {
            $material = Material::find($data['material_id']);
            $materialMultiplier = $material?->price_multiplier ?? 1.0;
        }

        $finishingCost = 0;
        if (!empty($data['finishing_options'])) {
            foreach ($data['finishing_options'] as $option) {
                if (is_array($option) && isset($option['price'])) {
                    $finishingCost += (float) $option['price'];
                }
            }
        }

        $urgentSurcharge = ($data['urgent'] ?? false) ? $basePrice * 0.3 : 0;
        
        $unitPrice = ($basePrice * $materialMultiplier) + $finishingCost + $urgentSurcharge;
        $subtotal = $unitPrice * $data['quantity'];
        $sstAmount = $subtotal * 0.06;
        $grandTotal = $subtotal + $sstAmount;

        return [
            'unit_price' => round($unitPrice, 2),
            'subtotal' => round($subtotal, 2),
            'sst_amount' => round($sstAmount, 2),
            'grand_total' => round($grandTotal, 2)
        ];
    }

    /**
     * Simple fixed price calculation
     */
    private function getFixedPriceSimple(string $productType, float $widthFt, float $heightFt): float
    {
        $area = $widthFt * $heightFt;
        
        return match($productType) {
            'bunting' => $area <= 2 ? 15.00 : ($area <= 6 ? 25.00 : ($area <= 12 ? 45.00 : 8.00 * $area)),
            'banner' => $area <= 10 ? 50.00 : ($area <= 20 ? 80.00 : ($area <= 30 ? 120.00 : 6.00 * $area)),
            'poster' => $area <= 1 ? 8.00 : ($area <= 2 ? 12.00 : ($area <= 4 ? 20.00 : 12.00 * $area)),
            'sticker' => $area <= 1 ? 20.00 : ($area <= 4 ? 35.00 : 15.00 * $area),
            'backdrop' => $area <= 50 ? 200.00 : ($area <= 80 ? 300.00 : 5.00 * $area),
            default => 10.00 * $area
        };
    }
}