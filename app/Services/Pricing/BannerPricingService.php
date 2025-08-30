<?php

namespace App\Services\Pricing;

use App\DTO\BannerConfigDTO;
use App\DTO\PricingResultDTO;
use App\Models\Product;
use App\Models\Machine;
use App\Models\Material;
use App\Models\FinishingOption;
use App\Models\ServiceLevel;
use App\Models\PriceRule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class BannerPricingService
{
    private const CACHE_TTL = 300; // 5 minutes
    private const DEFAULT_BASE_PRICE = 1.30;
    private const MIN_SQFT = 1.0;
    private const SST_RATE = 0.06; // 6%

    private const TIER_DISCOUNTS = [
        'normal' => 0.00,
        'classic' => 0.05,  // 5%
        'gold' => 0.10,     // 10%
        'premium' => 0.15,  // 15%
    ];

    public function calculatePrice(BannerConfigDTO $config): PricingResultDTO
    {
        $cacheKey = 'pricing_' . md5(serialize($config->toArray()));
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($config) {
            return $this->performCalculation($config);
        });
    }

    private function performCalculation(BannerConfigDTO $config): PricingResultDTO
    {
        $breakdown = [];

        // 1. Get base price per sqft
        $basePricePerSqft = $this->getBasePricePerSqft($config);
        $breakdown['base_price_per_sqft'] = $basePricePerSqft;

        // 2. Calculate sqft
        $sqft = $config->getSqft();
        $breakdown['sqft'] = $sqft;

        // 3. Apply machine & material multipliers
        $machineMultiplier = $this->getMachineMultiplier($config->machine_id);
        $materialMultiplier = $this->getMaterialMultiplier($config->material_id);
        
        $adjustedPricePerSqft = $basePricePerSqft * $machineMultiplier * $materialMultiplier;
        $breakdown['machine_multiplier'] = $machineMultiplier;
        $breakdown['material_multiplier'] = $materialMultiplier;
        $breakdown['adjusted_price_per_sqft'] = $adjustedPricePerSqft;

        // 4. Calculate base subtotal
        $baseSubtotal = $sqft * $adjustedPricePerSqft;
        $breakdown['base_subtotal'] = $baseSubtotal;

        // 5. Calculate finishing costs
        $finishingTotal = $this->calculateFinishingTotal($config);
        $breakdown['finishing_total'] = $finishingTotal;

        // 6. Calculate line subtotal
        $lineSubtotal = ($baseSubtotal + $finishingTotal) * $config->quantity;
        $breakdown['line_subtotal'] = $lineSubtotal;

        // 7. Apply tier discount
        $tierDiscountPercent = self::TIER_DISCOUNTS[$config->user_tier] ?? 0;
        $tierDiscountAmount = $lineSubtotal * $tierDiscountPercent;
        $afterTierDiscount = $lineSubtotal - $tierDiscountAmount;
        $breakdown['tier_discount_percent'] = $tierDiscountPercent;
        $breakdown['tier_discount_amount'] = $tierDiscountAmount;

        // 8. Apply service level surcharge
        $serviceMultiplier = $this->getServiceLevelMultiplier($config->service_level_id);
        $serviceSurchargeAmount = $afterTierDiscount * ($serviceMultiplier - 1);
        $afterServiceCharge = $afterTierDiscount * $serviceMultiplier;
        $breakdown['service_multiplier'] = $serviceMultiplier;
        $breakdown['service_surcharge_amount'] = $serviceSurchargeAmount;

        // 9. Apply additional price rules (coupons, bulk, seasonal)
        $afterPriceRules = $this->applyPriceRules($afterServiceCharge, $config);
        $breakdown['price_rules_adjustment'] = $afterServiceCharge - $afterPriceRules;

        // 10. Calculate tax
        $taxAmount = $afterPriceRules * self::SST_RATE;
        $breakdown['tax_rate'] = self::SST_RATE;
        $breakdown['tax_amount'] = $taxAmount;

        // 11. Final total
        $finalTotal = $afterPriceRules + $taxAmount;
        $breakdown['final_total'] = $finalTotal;

        return new PricingResultDTO(
            base_price_per_sqft: $adjustedPricePerSqft,
            sqft: $sqft,
            base_subtotal: $baseSubtotal,
            finishing_total: $finishingTotal,
            line_subtotal: $lineSubtotal,
            tier_discount_amount: $tierDiscountAmount,
            service_surcharge_amount: $serviceSurchargeAmount,
            tax_amount: $taxAmount,
            final_total: $finalTotal,
            quantity: $config->quantity,
            breakdown: $breakdown
        );
    }

    private function getBasePricePerSqft(BannerConfigDTO $config): float
    {
        // Check for product-machine-material specific pricing
        $override = DB::table('product_machine_material')
            ->where('product_id', $config->product_id)
            ->where('machine_id', $config->machine_id)
            ->where('material_id', $config->material_id)
            ->where('active', true)
            ->value('override_price_per_sqft');

        if ($override !== null) {
            return (float) $override;
        }

        // Fall back to product base price
        $productPrice = DB::table('products')
            ->where('id', $config->product_id)
            ->value('base_price_per_sqft');

        return $productPrice ? (float) $productPrice : self::DEFAULT_BASE_PRICE;
    }

    private function getMachineMultiplier(int $machineId): float
    {
        $multiplier = Cache::remember(
            "machine_multiplier_{$machineId}",
            self::CACHE_TTL,
            fn() => Machine::where('id', $machineId)->value('price_multiplier')
        );

        return $multiplier ? (float) $multiplier : 1.0;
    }

    private function getMaterialMultiplier(int $materialId): float
    {
        $multiplier = Cache::remember(
            "material_multiplier_{$materialId}",
            self::CACHE_TTL,
            fn() => Material::where('id', $materialId)->value('price_multiplier')
        );

        return $multiplier ? (float) $multiplier : 1.0;
    }

    private function calculateFinishingTotal(BannerConfigDTO $config): float
    {
        if (empty($config->finishing_options)) {
            return 0.0;
        }

        $total = 0.0;
        $finishingIds = array_column($config->finishing_options, 'finishing_option_id');
        
        $finishingOptions = FinishingOption::whereIn('id', $finishingIds)
            ->where('active', true)
            ->get()
            ->keyBy('id');

        foreach ($config->finishing_options as $finishing) {
            $option = $finishingOptions->get($finishing['finishing_option_id']);
            if (!$option) continue;

            $qty = $finishing['qty'] ?? 1;
            $unitPrice = $option->unit_price;

            switch ($option->charge_type) {
                case 'perimeter':
                    // Calculate perimeter in inches, then convert to appropriate unit
                    $perimeter = 2 * ($config->width_inch + $config->height_inch);
                    $total += ($perimeter / 12) * $unitPrice * $qty; // Convert to feet
                    break;
                    
                case 'unit':
                    $total += $unitPrice * $qty;
                    break;
                    
                case 'flat':
                    $total += $unitPrice;
                    break;
            }
        }

        return $total;
    }

    private function getServiceLevelMultiplier(int $serviceLevelId): float
    {
        $surchargePercent = Cache::remember(
            "service_level_surcharge_{$serviceLevelId}",
            self::CACHE_TTL,
            fn() => ServiceLevel::where('id', $serviceLevelId)->value('surcharge_percent')
        );

        return $surchargePercent ? (1 + (float)$surchargePercent / 100) : 1.0;
    }

    private function applyPriceRules(float $amount, BannerConfigDTO $config): float
    {
        $activeRules = PriceRule::where('active', true)
            ->where(function ($query) {
                $now = now();
                $query->whereNull('valid_from')
                    ->orWhere('valid_from', '<=', $now);
            })
            ->where(function ($query) {
                $now = now();
                $query->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', $now);
            })
            ->orderBy('rule_type')
            ->get();

        $finalAmount = $amount;

        foreach ($activeRules as $rule) {
            $discount = $this->calculateRuleDiscount($rule, $finalAmount, $config);
            $finalAmount = max(0, $finalAmount - $discount);
        }

        return $finalAmount;
    }

    private function calculateRuleDiscount(PriceRule $rule, float $amount, BannerConfigDTO $config): float
    {
        // Check minimum amount requirement
        if ($rule->minimum_amount && $amount < $rule->minimum_amount) {
            return 0;
        }

        // Check usage limit
        if ($rule->usage_limit && $rule->usage_count >= $rule->usage_limit) {
            return 0;
        }

        $discount = 0;

        switch ($rule->rule_type) {
            case 'seasonal':
                // Seasonal discounts apply automatically
                $discount = $rule->discount_percent 
                    ? $amount * ($rule->discount_percent / 100)
                    : $rule->discount_amount ?? 0;
                break;

            case 'bulk':
                // Apply bulk discount based on quantity
                $minQty = $rule->config['min_quantity'] ?? 1;
                if ($config->quantity >= $minQty) {
                    $discount = $rule->discount_percent 
                        ? $amount * ($rule->discount_percent / 100)
                        : $rule->discount_amount ?? 0;
                }
                break;

            case 'tier':
                // Tier-based discounts (already applied above)
                break;

            case 'product_specific':
                // Product-specific discounts
                $applicableProducts = $rule->config['product_ids'] ?? [];
                if (in_array($config->product_id, $applicableProducts)) {
                    $discount = $rule->discount_percent 
                        ? $amount * ($rule->discount_percent / 100)
                        : $rule->discount_amount ?? 0;
                }
                break;

            case 'coupon':
                // Coupon discounts need to be explicitly applied with code
                // This would be handled in a separate method when user enters coupon
                break;
        }

        return max(0, $discount);
    }

    public function validateConfiguration(BannerConfigDTO $config): array
    {
        $errors = [];

        // Validate dimensions
        if ($config->width_inch < 1 || $config->width_inch > 1000) {
            $errors[] = 'Width must be between 1 and 1000 inches';
        }

        if ($config->height_inch < 1 || $config->height_inch > 1000) {
            $errors[] = 'Height must be between 1 and 1000 inches';
        }

        if ($config->quantity < 1 || $config->quantity > 1000) {
            $errors[] = 'Quantity must be between 1 and 1000';
        }

        // Validate product exists and is active
        if (!Product::where('id', $config->product_id)->where('active', true)->exists()) {
            $errors[] = 'Invalid product selected';
        }

        // Validate machine exists and is active
        if (!Machine::where('id', $config->machine_id)->where('active', true)->exists()) {
            $errors[] = 'Invalid machine selected';
        }

        // Validate material exists and is active
        if (!Material::where('id', $config->material_id)->where('active', true)->exists()) {
            $errors[] = 'Invalid material selected';
        }

        // Validate service level exists and is active
        if (!ServiceLevel::where('id', $config->service_level_id)->where('active', true)->exists()) {
            $errors[] = 'Invalid service level selected';
        }

        // Validate finishing options
        if (!empty($config->finishing_options)) {
            $finishingIds = array_column($config->finishing_options, 'finishing_option_id');
            $validIds = FinishingOption::whereIn('id', $finishingIds)
                ->where('active', true)
                ->pluck('id')
                ->toArray();
            
            $invalidIds = array_diff($finishingIds, $validIds);
            if (!empty($invalidIds)) {
                $errors[] = 'Invalid finishing options selected: ' . implode(', ', $invalidIds);
            }
        }

        return $errors;
    }

    public function clearPricingCache(): void
    {
        Cache::tags(['pricing', 'machine', 'material', 'service_level'])->flush();
    }
}