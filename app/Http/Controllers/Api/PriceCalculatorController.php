<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PriceCalculatorService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PriceCalculatorController extends Controller
{
    public function __construct(
        private PriceCalculatorService $priceCalculator
    ) {}

    public function calculate(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'width' => 'required|numeric|min:0.1',
            'height' => 'required|numeric|min:0.1',
            'unit' => 'required|in:ft,cm,inches',
            'material_id' => 'required|integer|exists:materials,id',
            'machine_id' => 'required|integer|exists:machines,id',
            'quantity' => 'nullable|integer|min:1|max:10000',
            'service_level_id' => 'nullable|integer|exists:service_levels,id',
            'finishing_options' => 'nullable|array',
            'finishing_options.*' => 'integer|exists:finishing_options,id'
        ]);

        try {
            $config = $request->all();
            $config['quantity'] = $config['quantity'] ?? 1;

            // Validate configuration
            $validationErrors = $this->priceCalculator->validateConfiguration($config);
            if (!empty($validationErrors)) {
                return response()->json([
                    'success' => false,
                    'errors' => $validationErrors
                ], 422);
            }

            // Calculate price
            $result = $this->priceCalculator->calculatePrice($config);

            return response()->json([
                'success' => true,
                'data' => $result
            ]);

        } catch (\Exception $e) {
            \Log::error('Price calculation error: ' . $e->getMessage(), [
                'config' => $config ?? [],
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to calculate price. Please try again.',
                'error' => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function getOptions(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'machine_id' => 'nullable|integer|exists:machines,id',
            'material_id' => 'nullable|integer|exists:materials,id'
        ]);

        try {
            $options = $this->priceCalculator->getCompatibleOptions(
                $request->product_id,
                $request->machine_id,
                $request->material_id
            );

            return response()->json([
                'success' => true,
                'data' => $options
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to load options.',
                'error' => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function convertUnits(Request $request): JsonResponse
    {
        $request->validate([
            'width' => 'required|numeric|min:0',
            'height' => 'required|numeric|min:0',
            'from_unit' => 'required|in:ft,cm,inches',
            'to_unit' => 'required|in:ft,cm,inches'
        ]);

        $width = $request->width;
        $height = $request->height;
        $fromUnit = $request->from_unit;
        $toUnit = $request->to_unit;

        // Convert to feet first
        switch ($fromUnit) {
            case 'cm':
                $widthFt = $width / 30.48;
                $heightFt = $height / 30.48;
                break;
            case 'inches':
                $widthFt = $width / 12;
                $heightFt = $height / 12;
                break;
            default: // ft
                $widthFt = $width;
                $heightFt = $height;
                break;
        }

        // Convert from feet to target unit
        switch ($toUnit) {
            case 'cm':
                $convertedWidth = $widthFt * 30.48;
                $convertedHeight = $heightFt * 30.48;
                break;
            case 'inches':
                $convertedWidth = $widthFt * 12;
                $convertedHeight = $heightFt * 12;
                break;
            default: // ft
                $convertedWidth = $widthFt;
                $convertedHeight = $heightFt;
                break;
        }

        return response()->json([
            'success' => true,
            'data' => [
                'width' => round($convertedWidth, 2),
                'height' => round($convertedHeight, 2),
                'area_sqft' => round($widthFt * $heightFt, 2),
                'unit' => $toUnit
            ]
        ]);
    }

    public function presets(Request $request): JsonResponse
    {
        $presets = [
            'banner' => [
                ['name' => 'Standard Banner (5x3 ft)', 'width' => 5, 'height' => 3, 'unit' => 'ft'],
                ['name' => 'Large Banner (8x4 ft)', 'width' => 8, 'height' => 4, 'unit' => 'ft'],
                ['name' => 'Billboard Banner (12x6 ft)', 'width' => 12, 'height' => 6, 'unit' => 'ft'],
                ['name' => 'A3 Size (42x30 cm)', 'width' => 42, 'height' => 30, 'unit' => 'cm'],
                ['name' => 'A2 Size (59x42 cm)', 'width' => 59, 'height' => 42, 'unit' => 'cm'],
                ['name' => 'A1 Size (84x59 cm)', 'width' => 84, 'height' => 59, 'unit' => 'cm'],
                ['name' => 'A0 Size (118x84 cm)', 'width' => 118, 'height' => 84, 'unit' => 'cm']
            ],
            'bunting' => [
                ['name' => 'Standard Bunting (30x20 cm)', 'width' => 30, 'height' => 20, 'unit' => 'cm'],
                ['name' => 'Large Bunting (40x30 cm)', 'width' => 40, 'height' => 30, 'unit' => 'cm']
            ],
            'sticker' => [
                ['name' => 'Small Sticker (5x5 cm)', 'width' => 5, 'height' => 5, 'unit' => 'cm'],
                ['name' => 'Medium Sticker (10x10 cm)', 'width' => 10, 'height' => 10, 'unit' => 'cm'],
                ['name' => 'Large Sticker (15x15 cm)', 'width' => 15, 'height' => 15, 'unit' => 'cm']
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $presets
        ]);
    }
}