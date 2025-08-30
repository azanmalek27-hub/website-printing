<?php

namespace App\Services;

use App\Models\Material;
use App\Models\PrintingTechnology;
use App\Models\Finishing;
use App\Models\DeliveryTier;

class BannerPricingService
{
    public function __construct(
        private UnitConverter $unitConverter
    ) {}

    public function calculatePricing(array $config): array
    {
        $material = Material::find($config['material_id']);
        $technology = PrintingTechnology::find($config['technology_id']);
        $deliveryTier = DeliveryTier::find($config['delivery_tier_id']);
        
        if (!$material || !$technology || !$deliveryTier) {
            throw new \InvalidArgumentException('Invalid material, technology, or delivery tier');
        }

        // Calculate base dimensions
        $sqft = $this->unitConverter->calculateSquareFeet(
            $config['width_value'], 
            $config['height_value'], 
            $config['width_unit']
        );
        
        $perimeter = $this->unitConverter->calculatePerimeter(
            $config['width_value'], 
            $config['height_value'], 
            $config['width_unit']
        );

        // Base material cost - using price_multiplier from existing Material model
        $baseMaterialCost = $sqft * 2.50 * $material->price_multiplier; // Base price RM2.50/sqft
        
        // Technology multiplier
        $afterTechnology = $baseMaterialCost * $technology->price_multiplier;
        
        // Finishing costs
        $finishings = [];
        $finishingTotal = 0;
        
        if (!empty($config['finishing_ids'])) {
            foreach ($config['finishing_ids'] as $finishingId) {
                $finishing = Finishing::find($finishingId);
                if ($finishing) {
                    $cost = $finishing->calculateCost($sqft, $perimeter);
                    $finishings[] = [
                        'id' => $finishing->id,
                        'name' => $finishing->name,
                        'calc' => $this->getFinishingCalculationString($finishing, $sqft, $perimeter),
                        'cost' => round($cost, 2)
                    ];
                    $finishingTotal += $cost;
                }
            }
        }
        
        // Subtotal before quantity
        $subtotalBeforeQty = $afterTechnology + $finishingTotal;
        
        // Apply quantity
        $quantity = max(1, (int) ($config['quantity'] ?? 1));
        $subtotalAfterQty = $subtotalBeforeQty * $quantity;
        
        // Delivery cost
        $deliveryCost = $deliveryTier->calculateDeliveryCost($subtotalAfterQty);
        
        // Final subtotal
        $subtotal = $subtotalAfterQty + $deliveryCost;
        
        // SST (10%)
        $sstRate = 0.10;
        $sstAmount = $subtotal * $sstRate;
        
        // Grand total
        $grandTotal = $subtotal + $sstAmount;

        return [
            'sqft' => $sqft,
            'perimeter_ft' => $perimeter,
            'base_material' => round($baseMaterialCost, 2),
            'technology_multiplier' => $technology->price_multiplier,
            'after_technology' => round($afterTechnology, 2),
            'finishings' => $finishings,
            'finishing_total' => round($finishingTotal, 2),
            'delivery' => [
                'tier' => $deliveryTier->name,
                'type' => $deliveryTier->pricing_type,
                'value' => $deliveryTier->pricing_type === 'multiplier' 
                    ? $deliveryTier->price_multiplier 
                    : $deliveryTier->flat_fee,
                'cost_added' => round($deliveryCost, 2),
                'eta' => $deliveryTier->estimated_delivery->format('M j, Y g:i A')
            ],
            'quantity' => $quantity,
            'subtotal' => round($subtotal, 2),
            'discount' => 0,
            'sst_rate' => $sstRate,
            'sst_amount' => round($sstAmount, 2),
            'grand_total' => round($grandTotal, 2)
        ];
    }

    private function getFinishingCalculationString(Finishing $finishing, float $sqft, float $perimeter): string
    {
        return match($finishing->pricing_type) {
            'per_sqft' => "sqft * {$finishing->price}",
            'perimeter_per_ft' => "perimeter_ft * {$finishing->price}",
            'flat' => "flat rate",
            default => "unknown"
        };
    }

    public function validateConfiguration(array $config): array
    {
        $errors = [];

        // Validate required fields
        if (empty($config['material_id'])) {
            $errors[] = 'Material is required';
        }
        
        if (empty($config['technology_id'])) {
            $errors[] = 'Printing technology is required';
        }
        
        if (empty($config['delivery_tier_id'])) {
            $errors[] = 'Delivery tier is required';
        }

        // Validate dimensions
        if (empty($config['width_value']) || empty($config['height_value']) || empty($config['width_unit'])) {
            $errors[] = 'Dimensions are required';
        } else {
            $dimensionErrors = $this->unitConverter->validateDimensions(
                $config['width_value'],
                $config['height_value'],
                $config['width_unit']
            );
            $errors = array_merge($errors, $dimensionErrors);
        }

        // Validate quantity
        $quantity = (int) ($config['quantity'] ?? 1);
        if ($quantity < 1) {
            $errors[] = 'Quantity must be at least 1';
        }

        return $errors;
    }
}