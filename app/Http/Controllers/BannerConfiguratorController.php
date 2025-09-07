<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Material;
use App\Models\PrintingTechnology;
use App\Models\Finishing;
use App\Models\DeliveryTier;
use App\Models\Artwork;
use App\Models\BannerOrder;
use App\Services\UnitConverter;
use App\Services\BannerPricingService;
use App\Services\QuotePdfService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class BannerConfiguratorController extends Controller
{
    public function __construct(
        private UnitConverter $unitConverter,
        private BannerPricingService $pricingService,
        private QuotePdfService $quotePdfService
    ) {}

    public function show()
    {
        $materials = Material::active()->orderBy('name')->get();
        $technologies = PrintingTechnology::active()->orderBy('name')->get();
        $finishings = Finishing::active()->orderBy('name')->get();
        $deliveryTiers = DeliveryTier::active()->orderBy('lead_time_hours', 'desc')->get();

        return view('products.banner-configurator', compact(
            'materials',
            'technologies', 
            'finishings',
            'deliveryTiers'
        ));
    }

    public function calculatePricing(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'material_id' => 'required|exists:materials,id',
            'technology_id' => 'required|exists:printing_technologies,id',
            'delivery_tier_id' => 'required|exists:delivery_tiers,id',
            'width_value' => 'required|numeric|min:0.1|max:200',
            'height_value' => 'required|numeric|min:0.1|max:200',
            'width_unit' => 'required|in:mm,cm,in,ft',
            'quantity' => 'required|integer|min:1',
            'finishing_ids' => 'array',
            'finishing_ids.*' => 'exists:finishings,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $config = [
                'material_id' => $request->material_id,
                'technology_id' => $request->technology_id,
                'delivery_tier_id' => $request->delivery_tier_id,
                'width_value' => $request->width_value,
                'height_value' => $request->height_value,
                'width_unit' => $request->width_unit,
                'quantity' => $request->quantity,
                'finishing_ids' => $request->finishing_ids ?? []
            ];

            $pricing = $this->pricingService->calculatePricing($config);

            return response()->json([
                'success' => true,
                'pricing' => $pricing
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error calculating pricing: ' . $e->getMessage()
            ], 500);
        }
    }

    public function convertUnits(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'value' => 'required|numeric|min:0',
            'from_unit' => 'required|in:mm,cm,in,ft',
            'to_unit' => 'required|in:mm,cm,in,ft'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $convertedValue = $this->unitConverter->convert(
                $request->value,
                $request->from_unit,
                $request->to_unit
            );

            return response()->json([
                'success' => true,
                'converted_value' => $convertedValue
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function uploadArtwork(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'artwork' => 'required|file|mimes:png,jpg,jpeg,pdf,ai,psd|max:204800' // 200MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('artwork');
            $originalName = $file->getClientOriginalName();
            $size = $file->getSize();
            $mimeType = $file->getMimeType();
            $checksum = md5_file($file->getRealPath());

            // Store file
            $path = $file->store('artworks', 'public');
            
            // Create thumbnail for images
            $thumbnailPath = null;
            if (in_array($mimeType, ['image/png', 'image/jpeg', 'image/jpg'])) {
                // Simple thumbnail creation (you might want to use Intervention Image)
                $thumbnailPath = str_replace('.', '_thumb.', $path);
            }

            // For banner configurator, we need to bypass the foreign key constraint
            // Let's directly insert without using the constrained field temporarily
            \DB::statement('PRAGMA foreign_keys=OFF');
            
            // Save artwork record (we'll use a temporary order_item_id of 0 for banner configurator uploads)
            $artwork = Artwork::create([
                'order_item_id' => 0, // Temporary - will be updated when order is created
                'original_name' => $originalName,
                'disk' => 'public',
                'path' => $path,
                'size_bytes' => $size,
                'mime_type' => $mimeType,
                'checksum' => $checksum,
                'version' => 1,
                'status' => 'ready'
            ]);
            
            \DB::statement('PRAGMA foreign_keys=ON');

            return response()->json([
                'success' => true,
                'artwork' => [
                    'id' => $artwork->id,
                    'original_name' => $artwork->original_name,
                    'size_mb' => $artwork->getSizeMb(),
                    'preview_url' => $thumbnailPath ? Storage::url($thumbnailPath) : null
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading artwork: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteArtwork($id)
    {
        try {
            $artwork = Artwork::find($id);
            
            if (!$artwork) {
                return response()->json([
                    'success' => false,
                    'message' => 'Artwork not found'
                ], 404);
            }

            // Delete the physical file
            if (Storage::disk($artwork->disk ?? 'public')->exists($artwork->path)) {
                Storage::disk($artwork->disk ?? 'public')->delete($artwork->path);
            }

            // Delete thumbnail if exists
            $thumbnailPath = str_replace('.', '_thumb.', $artwork->path);
            if (Storage::disk($artwork->disk ?? 'public')->exists($thumbnailPath)) {
                Storage::disk($artwork->disk ?? 'public')->delete($thumbnailPath);
            }

            // Delete the database record
            $artwork->delete();

            return response()->json([
                'success' => true,
                'message' => 'Artwork deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting artwork: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'material_id' => 'required|exists:materials,id',
            'technology_id' => 'required|exists:printing_technologies,id',
            'delivery_tier_id' => 'required|exists:delivery_tiers,id',
            'width_value' => 'required|numeric|min:0.1|max:200',
            'height_value' => 'required|numeric|min:0.1|max:200',
            'width_unit' => 'required|in:mm,cm,in,ft',
            'quantity' => 'required|integer|min:1',
            'finishing_ids' => 'array',
            'finishing_ids.*' => 'exists:finishings,id',
            'additional_request' => 'nullable|string|max:500',
            'artwork_id' => 'nullable|exists:artworks,id',
            'tc_agreed' => 'required|boolean|accepted'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $config = [
                'material_id' => $request->material_id,
                'technology_id' => $request->technology_id,
                'delivery_tier_id' => $request->delivery_tier_id,
                'width_value' => $request->width_value,
                'height_value' => $request->height_value,
                'width_unit' => $request->width_unit,
                'quantity' => $request->quantity,
                'finishing_ids' => $request->finishing_ids ?? []
            ];

            $pricing = $this->pricingService->calculatePricing($config);
            $sqft = $this->unitConverter->calculateSquareFeet(
                $request->width_value,
                $request->height_value, 
                $request->width_unit
            );

            // Create banner order
            $order = BannerOrder::create([
                'product_slug' => 'banner',
                'material_id' => $request->material_id,
                'technology_id' => $request->technology_id,
                'width_value' => $request->width_value,
                'width_unit' => $request->width_unit,
                'height_value' => $request->height_value,
                'height_unit' => $request->height_unit,
                'sqft_cached' => $sqft,
                'quantity' => $request->quantity,
                'pricing_breakdown' => $pricing,
                'subtotal' => $pricing['subtotal'],
                'sst' => $pricing['sst_amount'],
                'total' => $pricing['grand_total'],
                'delivery_tier_id' => $request->delivery_tier_id,
                'additional_request' => $request->additional_request,
                'artwork_id' => $request->artwork_id,
                'tc_agreed_at' => now(),
                'status' => 'pending'
            ]);

            // Attach finishings
            if (!empty($request->finishing_ids)) {
                foreach ($request->finishing_ids as $finishingId) {
                    $finishing = Finishing::find($finishingId);
                    $finishingCost = $finishing->calculateCost($sqft, $pricing['perimeter_ft']);
                    
                    $order->finishings()->attach($finishingId, [
                        'qty' => 1,
                        'price_each' => $finishingCost,
                        'total' => $finishingCost
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'message' => 'Order added to cart successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating order: ' . $e->getMessage()
            ], 500);
        }
    }

    public function generateQuote(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'material_id' => 'required|exists:materials,id',
            'technology_id' => 'required|exists:printing_technologies,id',
            'delivery_tier_id' => 'required|exists:delivery_tiers,id',
            'width_value' => 'required|numeric|min:0.1|max:200',
            'height_value' => 'required|numeric|min:0.1|max:200',
            'width_unit' => 'required|in:mm,cm,in,ft',
            'quantity' => 'required|integer|min:1',
            'finishing_ids' => 'array',
            'finishing_ids.*' => 'exists:finishings,id',
            'additional_request' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $config = [
                'material_id' => $request->material_id,
                'technology_id' => $request->technology_id,
                'delivery_tier_id' => $request->delivery_tier_id,
                'width_value' => $request->width_value,
                'height_value' => $request->height_value,
                'width_unit' => $request->width_unit,
                'quantity' => $request->quantity,
                'finishing_ids' => $request->finishing_ids ?? []
            ];

            $pricing = $this->pricingService->calculatePricing($config);
            
            // Get related models for quote details
            $material = Material::find($request->material_id);
            $technology = PrintingTechnology::find($request->technology_id);
            
            // Prepare quote data
            $quoteData = [
                'pricing' => $pricing,
                'width_value' => $request->width_value,
                'height_value' => $request->height_value,
                'width_unit' => $request->width_unit,
                'material_name' => $material->name,
                'technology_name' => $technology->name,
                'additional_request' => $request->additional_request,
                'quote_number' => 'Q' . time(),
                'qr_code' => $this->quotePdfService->generateQrCode('Quote #Q' . time())
            ];

            $quotePath = $this->quotePdfService->generateQuote($quoteData);

            return response()->json([
                'success' => true,
                'quote_url' => Storage::url($quotePath),
                'quote_path' => $quotePath
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating quote: ' . $e->getMessage()
            ], 500);
        }
    }
}
