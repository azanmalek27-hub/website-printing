<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Material;
use App\Models\Machine;
use App\Models\PriceRule;
use App\Models\User;
use Illuminate\Support\Collection;

class PriceCalculatorService
{
    public function calculatePrice(array $config): array
    {
        $product = Product::findOrFail($config['product_id']);
        $material = Material::findOrFail($config['material_id']);
        $machine = Machine::findOrFail($config['machine_id']);
        
        // Base calculations
        $dimensions = $this->processDimensions($config);
        $basePrice = $this->getBasePrice($product, $material, $machine);
        $subtotal = $basePrice * $dimensions['area_sqft'];
        
        // Apply quantity multipliers
        $subtotal *= $config['quantity'] ?? 1;
        
        // Apply service level pricing
        if (isset($config['service_level_id'])) {
            $subtotal = $this->applyServiceLevel($subtotal, $config['service_level_id']);
        }
        
        // Apply finishing options
        if (isset($config['finishing_options'])) {
            $subtotal = $this->applyFinishing($subtotal, $config['finishing_options'], $dimensions['area_sqft']);
        }
        
        // Apply discounts and price rules
        $discounts = $this->applyPriceRules($subtotal, $config);
        $finalPrice = $subtotal - $discounts['total'];
        
        // SST calculation (6% for Malaysia)
        $sstAmount = $finalPrice * 0.06;
        $grandTotal = $finalPrice + $sstAmount;
        
        return [
            'dimensions' => $dimensions,
            'base_price_per_sqft' => $basePrice,
            'subtotal' => round($subtotal, 2),
            'discounts' => $discounts,
            'final_price' => round($finalPrice, 2),
            'sst_amount' => round($sstAmount, 2),
            'grand_total' => round($grandTotal, 2),
            'breakdown' => $this->generateBreakdown($config, $basePrice, $dimensions),
            'currency' => 'MYR',
            'formatted_total' => 'RM ' . number_format($grandTotal, 2)
        ];
    }

    private function processDimensions(array $config): array
    {
        $width = $config['width'];
        $height = $config['height'];
        $unit = $config['unit'] ?? 'ft';
        
        // Convert to feet if needed
        if ($unit === 'cm') {
            $width = $width / 30.48; // cm to feet
            $height = $height / 30.48;
        } elseif ($unit === 'inches') {
            $width = $width / 12; // inches to feet  
            $height = $height / 12;
        }
        
        $area_sqft = $width * $height;
        
        return [
            'width_ft' => round($width, 2),
            'height_ft' => round($height, 2),
            'area_sqft' => round($area_sqft, 2),
            'original_unit' => $config['unit'] ?? 'ft',
            'original_width' => $config['width'],
            'original_height' => $config['height']
        ];
    }

    private function getBasePrice(Product $product, Material $material, Machine $machine): float
    {
        // Check for specific combination price override
        $specificPrice = $product->getSpecificPrice($machine->id, $material->id);
        if ($specificPrice) {
            return $specificPrice * $material->price_multiplier;
        }
        
        // Default to product base price with material multiplier
        return $product->base_price_per_sqft * $material->price_multiplier;
    }

    private function applyServiceLevel(float $subtotal, int $serviceLevelId): float
    {
        $serviceLevel = \App\Models\ServiceLevel::find($serviceLevelId);
        if (!$serviceLevel) {
            return $subtotal;
        }
        
        return $subtotal * $serviceLevel->price_multiplier;
    }

    private function applyFinishing(float $subtotal, array $finishingOptions, float $areaSqft): float
    {
        foreach ($finishingOptions as $optionId) {
            $finishing = \App\Models\FinishingOption::find($optionId);
            if ($finishing && $finishing->active) {
                if ($finishing->price_type === 'per_sqft') {
                    $subtotal += $finishing->price * $areaSqft;
                } else {
                    $subtotal += $finishing->price;
                }
            }
        }
        
        return $subtotal;
    }

    private function applyPriceRules(float $subtotal, array $config): array
    {
        $user = auth()->user();
        $discounts = [
            'rules' => [],
            'total' => 0.0
        ];
        
        // Get applicable price rules
        $priceRules = PriceRule::active()
            ->valid()
            ->available()
            ->get();
        
        foreach ($priceRules as $rule) {
            if ($rule->canApplyTo($subtotal, $config['quantity'] ?? 1, $config['product_id'])) {
                $discount = $rule->calculateDiscount($subtotal);
                $discounts['rules'][] = [
                    'name' => $rule->name,
                    'type' => $rule->rule_type,
                    'amount' => $discount,
                    'formatted' => 'RM ' . number_format($discount, 2)
                ];
                $discounts['total'] += $discount;
            }
        }
        
        // Apply tier-based discounts if user is authenticated
        if ($user && $user->customer_tier) {
            $tierDiscount = $this->applyTierDiscount($subtotal, $user->customer_tier);
            if ($tierDiscount > 0) {
                $discounts['rules'][] = [
                    'name' => ucfirst($user->customer_tier) . ' Tier Discount',
                    'type' => 'tier',
                    'amount' => $tierDiscount,
                    'formatted' => 'RM ' . number_format($tierDiscount, 2)
                ];
                $discounts['total'] += $tierDiscount;
            }
        }
        
        return $discounts;
    }

    private function applyTierDiscount(float $subtotal, string $tier): float
    {
        $discountRates = [
            'bronze' => 0.05, // 5%
            'silver' => 0.10, // 10%
            'gold' => 0.15,   // 15%
            'platinum' => 0.20 // 20%
        ];
        
        $rate = $discountRates[$tier] ?? 0;
        return $subtotal * $rate;
    }

    private function generateBreakdown(array $config, float $basePrice, array $dimensions): array
    {
        return [
            'product_name' => Product::find($config['product_id'])?->name,
            'material_name' => Material::find($config['material_id'])?->name,
            'machine_name' => Machine::find($config['machine_id'])?->name,
            'dimensions_display' => "{$dimensions['original_width']} × {$dimensions['original_height']} {$dimensions['original_unit']}",
            'area_display' => "{$dimensions['area_sqft']} sq ft",
            'base_price_display' => 'RM ' . number_format($basePrice, 2) . ' per sq ft',
            'quantity' => $config['quantity'] ?? 1
        ];
    }

    public function getCompatibleOptions(int $productId, int $machineId = null, int $materialId = null): array
    {
        $product = Product::findOrFail($productId);
        
        return [
            'machines' => $product->getCompatibleMachines(),
            'materials' => $product->getCompatibleMaterials($machineId),
            'service_levels' => \App\Models\ServiceLevel::active()->orderBySort()->get(),
            'finishing_options' => \App\Models\FinishingOption::active()->orderBySort()->get()
        ];
    }

    public function validateConfiguration(array $config): array
    {
        $errors = [];
        
        if (!isset($config['product_id']) || !Product::find($config['product_id'])) {
            $errors[] = 'Invalid product selected.';
        }
        
        if (!isset($config['width']) || $config['width'] <= 0) {
            $errors[] = 'Width must be greater than 0.';
        }
        
        if (!isset($config['height']) || $config['height'] <= 0) {
            $errors[] = 'Height must be greater than 0.';
        }
        
        if (!isset($config['material_id']) || !Material::find($config['material_id'])) {
            $errors[] = 'Invalid material selected.';
        }
        
        if (!isset($config['machine_id']) || !Machine::find($config['machine_id'])) {
            $errors[] = 'Invalid machine selected.';
        }
        
        $quantity = $config['quantity'] ?? 1;
        if ($quantity <= 0 || $quantity > 10000) {
            $errors[] = 'Quantity must be between 1 and 10,000.';
        }
        
        return $errors;
    }
}