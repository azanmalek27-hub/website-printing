<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\PricingService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private PricingService $pricingService;

    public function __construct(PricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }

    public function index()
    {
        $products = Product::where('active', true)->paginate(12);
        
        return view('products.index', compact('products'));
    }

    public function show(Product $product)
    {
        $materials = $this->pricingService->getAvailableMaterials();
        $machines = $this->pricingService->getMachineCapabilities();
        
        return view('products.show', compact('product', 'materials', 'machines'));
    }

    public function calculatePrice(Request $request, Product $product)
    {
        $request->validate([
            'width' => 'required|numeric|min:1',
            'height' => 'required|numeric|min:1',
            'unit' => 'required|in:mm,cm,inch,ft,m',
            'quantity' => 'required|integer|min:1|max:1000',
            'material' => 'required|string',
            'lamination' => 'boolean',
        ]);

        $pricing = $this->pricingService->calculatePrice(
            $product, 
            $request->all(), 
            auth()->user()
        );

        $delivery = $this->pricingService->calculateEstimatedDelivery(
            $product, 
            $request->all()
        );

        return response()->json([
            'success' => true,
            'pricing' => $pricing,
            'delivery' => $delivery
        ]);
    }

    public function convertSize(Request $request)
    {
        $request->validate([
            'value' => 'required|numeric|min:0',
            'from_unit' => 'required|in:mm,cm,inch,ft,m',
            'to_unit' => 'required|in:mm,cm,inch,ft,m',
        ]);

        $valueMm = $this->pricingService->convertToMm($request->value, $request->from_unit);
        $converted = $this->pricingService->convertFromMm($valueMm, $request->to_unit);

        return response()->json([
            'success' => true,
            'converted_value' => round($converted, 4),
            'original_value' => $request->value,
            'from_unit' => $request->from_unit,
            'to_unit' => $request->to_unit
        ]);
    }
}