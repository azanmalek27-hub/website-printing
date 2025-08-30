<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ServiceLevel;
use App\Models\OrderItem;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private PricingService $pricingService;

    public function __construct(PricingService $pricingService)
    {
        $this->middleware('auth');
        $this->pricingService = $pricingService;
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'width' => 'required|numeric|min:1',
            'height' => 'required|numeric|min:1',
            'unit' => 'required|in:mm,cm,inch,ft,m',
            'quantity' => 'required|integer|min:1|max:1000',
            'material' => 'required|string',
            'service_level_id' => 'required|exists:service_levels,id',
            'lamination' => 'boolean',
            'rush_service' => 'boolean',
            'artwork_file' => 'nullable|file|mimes:pdf,jpg,png,ai,eps|max:20480', // 20MB max
            'notes' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        
        try {
            $product = Product::findOrFail($request->product_id);
            $serviceLevel = ServiceLevel::findOrFail($request->service_level_id);
            
            // Calculate pricing
            $pricing = $this->pricingService->calculatePrice($product, $request->all(), auth()->user());
            
            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'service_level_id' => $request->service_level_id,
                'status' => 'pending',
                'subtotal' => $pricing['pricing']['subtotal'],
                'tax' => $pricing['pricing']['tax_amount'],
                'total' => $pricing['pricing']['final_total'],
                'notes' => $request->notes,
            ]);

            // Create order item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'unit_price' => $pricing['pricing']['material_cost'] / $request->quantity,
                'width' => $request->width,
                'height' => $request->height,
                'unit' => $request->unit,
                'material' => $request->material,
                'lamination' => $request->boolean('lamination'),
                'rush_service' => $request->boolean('rush_service'),
                'specifications' => json_encode([
                    'dimensions' => $pricing['dimensions'],
                    'options' => $pricing['options'],
                ])
            ]);

            // Handle artwork file upload
            if ($request->hasFile('artwork_file')) {
                $artworkPath = $request->file('artwork_file')->store('artwork', 'public');
                
                // Create artwork file record
                auth()->user()->artworkFiles()->create([
                    'filename' => $request->file('artwork_file')->getClientOriginalName(),
                    'file_path' => $artworkPath,
                    'file_size' => $request->file('artwork_file')->getSize(),
                    'mime_type' => $request->file('artwork_file')->getMimeType(),
                    'status' => 'pending',
                    'order_id' => $order->id,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully!',
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'redirect_url' => route('dashboard.orders')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create order: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        
        $order->load(['orderItems.product', 'serviceLevel', 'artworkFiles']);
        
        return view('orders.show', compact('order'));
    }

    public function index()
    {
        $orders = auth()->user()->orders()
            ->with(['orderItems.product', 'serviceLevel'])
            ->latest()
            ->paginate(10);
            
        return view('orders.index', compact('orders'));
    }
}
