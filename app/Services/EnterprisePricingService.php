<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Machine;
use App\Models\Material;
use App\Models\FinishingOption;
use App\Models\PriceRule;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

/**
 * Enterprise Pricing Service
 * Advanced pricing calculator with multi-tier, bulk discounts, and real-time adjustments
 */
class EnterprisePricingService extends PricingService
{
    /**
     * Calculate comprehensive pricing with all enterprise features
     */
    public function calculateEnterprisePrice(array $params): array
    {
        $cacheKey = 'pricing_' . md5(serialize($params));
        
        return Cache::remember($cacheKey, 300, function () use ($params) {
            // Base price calculation
            $basePrice = $this->calculateBasePrice($params);
            
            // Apply quantity discounts
            $quantityDiscount = $this->calculateQuantityDiscount($params['quantity'] ?? 1, $basePrice);
            
            // Apply tier discounts
            $tierDiscount = $this->calculateTierDiscount($params['user_tier'] ?? 'normal', $basePrice);
            
            // Apply seasonal/promotional discounts
            $promotionalDiscount = $this->calculatePromotionalDiscount($params);
            
            // Calculate finishing costs
            $finishingCost = $this->calculateFinishingCosts($params['finishing_options'] ?? []);
            
            // Calculate rush job surcharge
            $rushSurcharge = $this->calculateRushSurcharge($params);
            
            // Calculate material waste factor
            $wasteFactor = $this->calculateMaterialWaste($params);
            
            // Final price calculation
            $subtotal = $basePrice + $finishingCost + $rushSurcharge;
            $totalDiscount = $quantityDiscount + $tierDiscount + $promotionalDiscount;
            $finalPrice = ($subtotal - $totalDiscount) * $wasteFactor;
            
            return [
                'base_price' => $basePrice,
                'finishing_cost' => $finishingCost,
                'rush_surcharge' => $rushSurcharge,
                'subtotal' => $subtotal,
                'quantity_discount' => $quantityDiscount,
                'tier_discount' => $tierDiscount,
                'promotional_discount' => $promotionalDiscount,
                'total_discount' => $totalDiscount,
                'waste_factor' => $wasteFactor,
                'unit_price' => $finalPrice,
                'total_price' => $finalPrice * ($params['quantity'] ?? 1),
                'breakdown' => $this->generatePriceBreakdown($params, $finalPrice),
                'savings_summary' => $this->generateSavingsSummary($totalDiscount, $params['user_tier'] ?? 'normal'),
            ];
        });
    }

    /**
     * Calculate base price per square foot with machine and material factors
     */
    private function calculateBasePrice(array $params): float
    {
        $product = Product::find($params['product_id']);
        $machine = Machine::find($params['machine_id']);
        $material = Material::find($params['material_id']);
        
        if (!$product || !$machine || !$material) {
            throw new \Exception('Invalid product, machine, or material selection');
        }
        
        // Get specific price if exists
        $specificPrice = $product->getSpecificPrice($machine->id, $material->id);
        $basePrice = $specificPrice ?? $product->base_price_per_sqft;
        
        // Calculate area
        $width = $params['width'] / 1000; // Convert mm to meters
        $height = $params['height'] / 1000; // Convert mm to meters
        $area = $width * $height;
        $sqft = $area * 10.764; // Convert m² to sqft
        
        // Apply machine cost factor
        $machineFactor = $machine->cost_factor ?? 1.0;
        
        // Apply material cost factor
        $materialFactor = $material->cost_factor ?? 1.0;
        
        // Apply complexity factor based on size
        $complexityFactor = $this->calculateComplexityFactor($width, $height, $sqft);
        
        return $basePrice * $sqft * $machineFactor * $materialFactor * $complexityFactor;
    }

    /**
     * Calculate complexity factor based on print size and specifications
     */
    private function calculateComplexityFactor(float $width, float $height, float $sqft): float
    {
        $baseFactor = 1.0;
        
        // Large format surcharge (>10 sqft)
        if ($sqft > 10) {
            $baseFactor += 0.1;
        }
        
        // Extra large format surcharge (>50 sqft)
        if ($sqft > 50) {
            $baseFactor += 0.2;
        }
        
        // Unusual dimensions (very long or very tall)
        $ratio = max($width, $height) / min($width, $height);
        if ($ratio > 5) {
            $baseFactor += 0.15;
        }
        
        // Small format handling fee (< 1 sqft)
        if ($sqft < 1) {
            $baseFactor += 0.5;
        }
        
        return $baseFactor;
    }

    /**
     * Calculate quantity-based discounts
     */
    private function calculateQuantityDiscount(int $quantity, float $basePrice): float
    {
        $discountRules = [
            10 => 0.05,   // 5% for 10+
            25 => 0.10,   // 10% for 25+
            50 => 0.15,   // 15% for 50+
            100 => 0.20,  // 20% for 100+
            250 => 0.25,  // 25% for 250+
            500 => 0.30,  // 30% for 500+
        ];
        
        $discountPercent = 0;
        foreach ($discountRules as $minQty => $discount) {
            if ($quantity >= $minQty) {
                $discountPercent = $discount;
            }
        }
        
        return $basePrice * $discountPercent;
    }

    /**
     * Calculate tier-based discounts
     */
    private function calculateTierDiscount(string $tier, float $basePrice): float
    {
        $tierDiscounts = [
            'normal' => 0.00,
            'classic' => 0.05,
            'gold' => 0.10,
            'premium' => 0.15,
            'reseller' => 0.20,
            'wholesale' => 0.25,
        ];
        
        $discountPercent = $tierDiscounts[$tier] ?? 0;
        return $basePrice * $discountPercent;
    }

    /**
     * Calculate promotional discounts
     */
    private function calculatePromotionalDiscount(array $params): float
    {
        $now = Carbon::now();
        $discount = 0;
        
        // Check for active price rules
        $priceRules = PriceRule::active()
            ->where('start_date', '<=', $now)
            ->where('end_date', '>=', $now)
            ->get();
        
        foreach ($priceRules as $rule) {
            if ($this->doesRuleApply($rule, $params)) {
                $ruleDiscount = match($rule->discount_type) {
                    'percentage' => $params['base_price'] * ($rule->discount_value / 100),
                    'fixed' => $rule->discount_value,
                    default => 0
                };
                
                $discount += $ruleDiscount;
            }
        }
        
        // First-time customer discount
        if (isset($params['is_first_order']) && $params['is_first_order']) {
            $discount += $params['base_price'] * 0.1; // 10% first-time discount
        }
        
        return $discount;
    }

    /**
     * Check if a price rule applies to the current parameters
     */
    private function doesRuleApply(PriceRule $rule, array $params): bool
    {
        // Check product category
        if ($rule->product_category && isset($params['product'])) {
            $product = Product::find($params['product_id']);
            if ($product && $product->type !== $rule->product_category) {
                return false;
            }
        }
        
        // Check minimum quantity
        if ($rule->min_quantity && ($params['quantity'] ?? 1) < $rule->min_quantity) {
            return false;
        }
        
        // Check minimum amount
        if ($rule->min_amount && ($params['base_price'] ?? 0) < $rule->min_amount) {
            return false;
        }
        
        // Check user tier
        if ($rule->user_tier && ($params['user_tier'] ?? 'normal') !== $rule->user_tier) {
            return false;
        }
        
        return true;
    }

    /**
     * Calculate finishing option costs
     */
    private function calculateFinishingCosts(array $finishingOptions): float
    {
        $totalCost = 0;
        
        foreach ($finishingOptions as $optionId) {
            $option = FinishingOption::find($optionId);
            if ($option) {
                $totalCost += match($option->pricing_type) {
                    'per_unit' => $option->price,
                    'per_sqft' => $option->price * ($params['sqft'] ?? 1),
                    'percentage' => ($params['base_price'] ?? 0) * ($option->price / 100),
                    default => $option->price
                };
            }
        }
        
        return $totalCost;
    }

    /**
     * Calculate rush job surcharge
     */
    private function calculateRushSurcharge(array $params): float
    {
        if (!isset($params['service_level_id'])) {
            return 0;
        }
        
        $serviceLevel = \App\Models\ServiceLevel::find($params['service_level_id']);
        if (!$serviceLevel || !$serviceLevel->is_rush) {
            return 0;
        }
        
        $basePrice = $params['base_price'] ?? 0;
        return $basePrice * ($serviceLevel->surcharge_percent / 100);
    }

    /**
     * Calculate material waste factor
     */
    private function calculateMaterialWaste(array $params): float
    {
        $baseFactor = 1.0;
        
        // Add waste factor for material type
        if (isset($params['material_id'])) {
            $material = Material::find($params['material_id']);
            if ($material) {
                $baseFactor += $material->waste_factor ?? 0.05; // Default 5% waste
            }
        }
        
        // Add waste factor for small quantities (setup waste)
        $quantity = $params['quantity'] ?? 1;
        if ($quantity < 5) {
            $baseFactor += 0.1; // 10% additional for small runs
        }
        
        return $baseFactor;
    }

    /**
     * Generate detailed price breakdown
     */
    private function generatePriceBreakdown(array $params, float $finalPrice): array
    {
        $width = $params['width'] / 1000;
        $height = $params['height'] / 1000;
        $area = $width * $height;
        
        return [
            'dimensions' => [
                'width_m' => $width,
                'height_m' => $height,
                'area_sqm' => $area,
                'area_sqft' => $area * 10.764,
            ],
            'materials' => [
                'material_name' => Material::find($params['material_id'])?->name ?? 'Unknown',
                'machine_name' => Machine::find($params['machine_id'])?->name ?? 'Unknown',
            ],
            'cost_factors' => [
                'base_price_per_sqft' => Product::find($params['product_id'])?->base_price_per_sqft ?? 0,
                'complexity_factor' => $this->calculateComplexityFactor($width, $height, $area * 10.764),
                'waste_factor' => $this->calculateMaterialWaste($params),
            ],
            'discounts_applied' => [
                'tier' => $params['user_tier'] ?? 'normal',
                'quantity' => $params['quantity'] ?? 1,
            ],
        ];
    }

    /**
     * Generate savings summary
     */
    private function generateSavingsSummary(float $totalDiscount, string $tier): array
    {
        return [
            'total_saved' => $totalDiscount,
            'percentage_saved' => $totalDiscount > 0 ? ($totalDiscount / ($totalDiscount + 100)) * 100 : 0,
            'tier_benefits' => match($tier) {
                'classic' => 'Classic member - 5% automatic discount',
                'gold' => 'Gold member - 10% automatic discount + priority support',
                'premium' => 'Premium member - 15% automatic discount + express service',
                'reseller' => 'Reseller - 20% discount + wholesale pricing',
                'wholesale' => 'Wholesale - 25% discount + extended credit terms',
                default => 'Become a member to unlock savings!'
            },
            'next_tier_benefit' => $this->getNextTierBenefit($tier),
        ];
    }

    /**
     * Get next tier benefit information
     */
    private function getNextTierBenefit(string $currentTier): ?array
    {
        return match($currentTier) {
            'normal' => [
                'tier' => 'classic',
                'requirement' => 'Spend RM5,000 to unlock Classic membership',
                'benefit' => '5% automatic discount on all orders',
            ],
            'classic' => [
                'tier' => 'gold', 
                'requirement' => 'Spend RM15,000 to unlock Gold membership',
                'benefit' => '10% discount + priority support',
            ],
            'gold' => [
                'tier' => 'premium',
                'requirement' => 'Spend RM50,000 to unlock Premium membership', 
                'benefit' => '15% discount + express service + account manager',
            ],
            default => null,
        };
    }

    /**
     * Calculate dynamic pricing based on market conditions
     */
    public function calculateDynamicPrice(array $params): array
    {
        $basePrice = $this->calculateEnterprisePrice($params);
        
        // Apply dynamic adjustments
        $marketFactor = $this->getMarketFactor($params);
        $demandFactor = $this->getDemandFactor($params);
        $capacityFactor = $this->getCapacityFactor($params);
        
        $adjustedPrice = $basePrice['unit_price'] * $marketFactor * $demandFactor * $capacityFactor;
        
        return array_merge($basePrice, [
            'dynamic_adjustments' => [
                'market_factor' => $marketFactor,
                'demand_factor' => $demandFactor, 
                'capacity_factor' => $capacityFactor,
            ],
            'dynamic_price' => $adjustedPrice,
            'dynamic_total' => $adjustedPrice * ($params['quantity'] ?? 1),
            'price_change' => $adjustedPrice - $basePrice['unit_price'],
            'price_change_percent' => (($adjustedPrice - $basePrice['unit_price']) / $basePrice['unit_price']) * 100,
        ]);
    }

    /**
     * Get market factor based on material costs and external factors
     */
    private function getMarketFactor(array $params): float
    {
        // This would integrate with external APIs for material costs
        // For now, return base factor with small random variation
        return 1.0 + (rand(-2, 2) / 100); // ±2% variation
    }

    /**
     * Get demand factor based on current order volume
     */
    private function getDemandFactor(array $params): float
    {
        $cacheKey = 'demand_factor_' . date('Y-m-d-H');
        
        return Cache::remember($cacheKey, 3600, function () {
            // Calculate current demand based on recent orders
            $recentOrders = \App\Models\Order::where('created_at', '>=', now()->subHours(24))->count();
            $averageOrders = \App\Models\Order::where('created_at', '>=', now()->subDays(30))->count() / 30;
            
            if ($averageOrders == 0) return 1.0;
            
            $demandRatio = $recentOrders / $averageOrders;
            
            // Apply demand-based pricing
            if ($demandRatio > 1.5) {
                return 1.1; // 10% surcharge for high demand
            } elseif ($demandRatio < 0.5) {
                return 0.95; // 5% discount for low demand
            }
            
            return 1.0;
        });
    }

    /**
     * Get capacity factor based on machine availability
     */
    private function getCapacityFactor(array $params): float
    {
        if (!isset($params['machine_id'])) {
            return 1.0;
        }
        
        $machine = Machine::find($params['machine_id']);
        if (!$machine) {
            return 1.0;
        }
        
        // Calculate machine utilization
        $utilization = $machine->current_utilization ?? 0.7; // Default 70%
        
        if ($utilization > 0.9) {
            return 1.2; // 20% surcharge for high utilization
        } elseif ($utilization < 0.3) {
            return 0.9; // 10% discount for low utilization
        }
        
        return 1.0;
    }

    /**
     * Get bulk pricing tiers for display
     */
    public function getBulkPricingTiers(array $params): array
    {
        $tiers = [];
        $quantities = [1, 5, 10, 25, 50, 100, 250, 500, 1000];
        
        foreach ($quantities as $qty) {
            $priceParams = array_merge($params, ['quantity' => $qty]);
            $pricing = $this->calculateEnterprisePrice($priceParams);
            
            $tiers[] = [
                'quantity' => $qty,
                'unit_price' => $pricing['unit_price'],
                'total_price' => $pricing['total_price'],
                'savings_percent' => $qty > 1 ? (($pricing['total_discount'] / $pricing['subtotal']) * 100) : 0,
                'savings_amount' => $pricing['total_discount'],
            ];
        }
        
        return $tiers;
    }
}