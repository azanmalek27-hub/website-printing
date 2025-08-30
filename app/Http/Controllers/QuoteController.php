<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class QuoteController extends Controller
{
    /**
     * Calculate banner printing quote with authoritative server-side calculations
     */
    public function banner(Request $request): JsonResponse
    {
        $startTime = microtime(true);
        
        try {
            // Validate input data
            $validated = $request->validate([
                'material' => 'required|string|in:standard_vinyl,premium_vinyl,mesh_material',
                'machine' => 'required|string|in:eco-solvent_printer,uv_printer',
                'delivery' => 'required|string|in:standard,next-day,same-day',
                'sqft' => 'required|numeric|min:0.1|max:10000',
                'quantity' => 'required|integer|min:1|max:10000',
                'width' => 'nullable|numeric|min:0.1',
                'height' => 'nullable|numeric|min:0.1',
                'unit' => 'nullable|string|in:ft,m,cm,mm,in'
            ]);
            
            // Material pricing (per sqft in RM)
            $materialRates = [
                'standard_vinyl' => 8.00,
                'premium_vinyl' => 12.00,
                'mesh_material' => 15.00,
            ];
            
            // Machine additional costs (per sqft in RM)
            $machineCosts = [
                'eco-solvent_printer' => 0.00,
                'uv_printer' => 2.00,
            ];
            
            // Delivery markups (percentage)
            $deliveryMarkups = [
                'standard' => 0.00,    // 0%
                'next-day' => 0.30,    // 30%
                'same-day' => 0.50,    // 50%
            ];
            
            // Material names for display
            $materialNames = [
                'standard_vinyl' => 'Standard Vinyl',
                'premium_vinyl' => 'Premium Vinyl', 
                'mesh_material' => 'Mesh Material',
            ];
            
            // Machine names for display
            $machineNames = [
                'eco-solvent_printer' => 'Eco-Solvent Printer',
                'uv_printer' => 'UV Printer',
            ];
            
            // Delivery names for display
            $deliveryNames = [
                'standard' => 'Standard (3 Working Days)',
                'next-day' => 'Next Working Day (+30%)',
                'same-day' => 'Same Day (+50%)',
            ];
            
            // Get rates from configuration
            $materialRate = $materialRates[$validated['material']];
            $machineAdditionalCost = $machineCosts[$validated['machine']];
            $deliveryMarkup = $deliveryMarkups[$validated['delivery']];
            $sqft = $validated['sqft'];
            $quantity = $validated['quantity'];
            
            // Calculate base cost per unit: (material + machine cost) × sqft
            $baseCostPerUnit = ($materialRate + $machineAdditionalCost) * $sqft;
            
            // Calculate subtotal: base cost × quantity
            $subtotal = $baseCostPerUnit * $quantity;
            
            // Apply bulk discounts
            $discount = 0;
            if ($quantity >= 50) {
                $discount = 0.15; // 15% discount
            } elseif ($quantity >= 25) {
                $discount = 0.10; // 10% discount
            } elseif ($quantity >= 10) {
                $discount = 0.05; // 5% discount
            }
            
            $discountedSubtotal = $subtotal * (1 - $discount);
            
            // Calculate SST (10%)
            $sstRate = 0.10;
            $sstAmount = $discountedSubtotal * $sstRate;
            
            // Calculate total with SST
            $totalWithSST = $discountedSubtotal + $sstAmount;
            
            // Apply delivery markup
            $finalTotal = $totalWithSST * (1 + $deliveryMarkup);
            
            // Calculate processing time
            $processingTime = (microtime(true) - $startTime) * 1000; // Convert to milliseconds
            
            // Size calculation for display
            $sizeDisplay = null;
            if ($sqft > 0) {
                $widthFt = sqrt($sqft * 1.5);
                $heightFt = sqrt($sqft / 1.5);
                $sizeDisplay = number_format($widthFt, 1) . '×' . number_format($heightFt, 1) . ' ft';
            }
            
            return response()->json([
                'success' => true,
                'data' => [
                    'material' => [
                        'value' => $validated['material'],
                        'name' => $materialNames[$validated['material']],
                        'rate_per_sqft' => $materialRate,
                    ],
                    'machine' => [
                        'value' => $validated['machine'],
                        'name' => $machineNames[$validated['machine']],
                        'additional_cost_per_sqft' => $machineAdditionalCost,
                    ],
                    'delivery' => [
                        'value' => $validated['delivery'],
                        'name' => $deliveryNames[$validated['delivery']],
                        'markup_percentage' => $deliveryMarkup * 100,
                    ],
                    'dimensions' => [
                        'sqft' => $sqft,
                        'size_display' => $sizeDisplay,
                        'quantity' => $quantity,
                    ],
                    'pricing' => [
                        'base_cost_per_unit' => round($baseCostPerUnit, 2),
                        'subtotal_before_discount' => round($subtotal, 2),
                        'bulk_discount_percentage' => $discount * 100,
                        'subtotal_after_discount' => round($discountedSubtotal, 2),
                        'sst_rate' => $sstRate * 100,
                        'sst_amount' => round($sstAmount, 2),
                        'total_with_sst' => round($totalWithSST, 2),
                        'delivery_markup_applied' => round($totalWithSST * $deliveryMarkup, 2),
                        'final_total' => round($finalTotal, 2),
                    ],
                    'breakdown' => [
                        'material_rate' => $materialRate,
                        'machine_cost' => $machineAdditionalCost,
                        'sqft' => $sqft,
                        'quantity' => $quantity,
                        'subtotal' => round($discountedSubtotal, 2),
                        'sst' => round($sstAmount, 2),
                        'total' => round($finalTotal, 2),
                    ]
                ],
                'meta' => [
                    'processing_time_ms' => round($processingTime, 2),
                    'calculation_timestamp' => now()->toISOString(),
                    'currency' => 'MYR',
                    'version' => '1.0',
                ]
            ]);
            
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input data',
                'errors' => $e->errors(),
            ], 422);
            
        } catch (\Exception $e) {
            \Log::error('Quote calculation failed', [
                'error' => $e->getMessage(),
                'input' => $request->all(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Quote calculation failed. Please try again.',
                'error_code' => 'QUOTE_CALCULATION_ERROR',
            ], 500);
        }
    }

    /**
     * Calculate inkjet subcategory printing quote (generic method for all subcategories)
     */
    public function inkjetSubcategory(Request $request, string $subcategory): JsonResponse
    {
        // For now, all inkjet subcategories use the same calculation logic as banner
        // In the future, this can be extended to have subcategory-specific calculations
        return $this->banner($request);
    }
}