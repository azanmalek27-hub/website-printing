<?php

namespace App\Services;

use App\Models\User;
use App\Models\Product;

class PricingService
{
    private const MEASUREMENTS = [
        'mm' => 1,
        'cm' => 10,
        'inch' => 25.4,
        'ft' => 304.8,
        'm' => 1000,
    ];

    public function convertToMm(float $value, string $unit): float
    {
        return $value * (self::MEASUREMENTS[$unit] ?? 1);
    }

    public function convertFromMm(float $value, string $unit): float
    {
        return $value / (self::MEASUREMENTS[$unit] ?? 1);
    }

    public function calculateArea(float $width, float $height, string $unit = 'mm'): float
    {
        $widthMm = $this->convertToMm($width, $unit);
        $heightMm = $this->convertToMm($height, $unit);
        
        return ($widthMm * $heightMm) / 1000000; // Convert to square meters
    }

    public function calculatePrice(Product $product, array $options, ?User $user = null): array
    {
        $width = $options['width'] ?? 0;
        $height = $options['height'] ?? 0;
        $unit = $options['unit'] ?? 'mm';
        $quantity = $options['quantity'] ?? 1;
        $material = $options['material'] ?? 'vinyl';
        $lamination = $options['lamination'] ?? false;
        
        // Calculate area in square meters
        $area = $this->calculateArea($width, $height, $unit);
        
        // Base price calculation
        $basePrice = $this->getBasePricePerSqm($product, $material);
        $materialPrice = $area * $basePrice;
        
        // Quantity discounts
        $quantityDiscount = $this->calculateQuantityDiscount($quantity);
        $materialPrice *= (1 - $quantityDiscount);
        
        // Lamination costs
        $laminationPrice = 0;
        if ($lamination) {
            $laminationPrice = $area * $this->getLaminationPricePerSqm($material);
        }
        
        // Setup/Design fee
        $setupFee = $this->getSetupFee($product);
        
        // Subtotal before user tier discount
        $subtotal = ($materialPrice + $laminationPrice + $setupFee) * $quantity;
        
        // User tier discount
        $tierDiscount = 0;
        $tierDiscountAmount = 0;
        if ($user) {
            $tierDiscount = $user->tier_discount_percent / 100;
            $tierDiscountAmount = $subtotal * $tierDiscount;
        }
        
        // Final calculations
        $total = $subtotal - $tierDiscountAmount;
        $tax = $total * 0.06; // 6% SST
        $finalTotal = $total + $tax;
        
        return [
            'dimensions' => [
                'width' => $width,
                'height' => $height,
                'unit' => $unit,
                'area_sqm' => round($area, 4),
                'area_display' => $this->formatAreaDisplay($area),
            ],
            'pricing' => [
                'base_price_per_sqm' => $basePrice,
                'material_cost' => round($materialPrice, 2),
                'lamination_cost' => round($laminationPrice, 2),
                'setup_fee' => $setupFee,
                'quantity' => $quantity,
                'quantity_discount_percent' => $quantityDiscount * 100,
                'subtotal' => round($subtotal, 2),
                'tier_discount_percent' => $tierDiscount * 100,
                'tier_discount_amount' => round($tierDiscountAmount, 2),
                'total_before_tax' => round($total, 2),
                'tax_amount' => round($tax, 2),
                'final_total' => round($finalTotal, 2),
            ],
            'options' => [
                'material' => $material,
                'lamination' => $lamination,
                'quantity' => $quantity,
            ]
        ];
    }

    private function getBasePricePerSqm(Product $product, string $material): float
    {
        $basePrices = [
            'vinyl' => 15.00,
            'pvc' => 25.00,
            'canvas' => 35.00,
            'fabric' => 45.00,
            'mesh' => 20.00,
            'tarpaulin' => 12.00,
            'photo_paper' => 50.00,
            'adhesive_vinyl' => 18.00,
        ];

        // Use base price from product or calculate from per sqft
        $basePrice = $product->base_price_per_sqft ?? 1.30;
        
        // Convert sqft to sqm (1 sqm = 10.764 sqft)
        $basePricePerSqm = $basePrice * 10.764;

        // Adjust base price based on product type
        $categoryMultiplier = match($product->type) {
            'banner' => 1.0,
            'poster' => 1.2,
            'sticker' => 1.5,
            'backdrop' => 0.8,
            'bunting' => 1.3,
            default => 1.0
        };

        return $basePricePerSqm * $categoryMultiplier;
    }

    private function getLaminationPricePerSqm(string $material): float
    {
        $laminationPrices = [
            'vinyl' => 8.00,
            'pvc' => 10.00,
            'canvas' => 12.00,
            'fabric' => 15.00,
            'mesh' => 6.00,
            'tarpaulin' => 5.00,
            'photo_paper' => 18.00,
            'adhesive_vinyl' => 10.00,
        ];

        return $laminationPrices[$material] ?? 8.00;
    }

    private function getSetupFee(Product $product): float
    {
        return match($product->type) {
            'banner' => 20.00,
            'poster' => 15.00,
            'sticker' => 10.00,
            'backdrop' => 50.00,
            'bunting' => 25.00,
            default => 20.00
        };
    }

    private function calculateQuantityDiscount(int $quantity): float
    {
        if ($quantity >= 100) return 0.15;
        if ($quantity >= 50) return 0.10;
        if ($quantity >= 20) return 0.05;
        if ($quantity >= 10) return 0.03;
        
        return 0;
    }

    private function formatAreaDisplay(float $areaSqm): string
    {
        if ($areaSqm < 1) {
            return round($areaSqm * 10000, 0) . ' cm²';
        }
        
        return round($areaSqm, 2) . ' m²';
    }

    public function getAvailableMaterials(): array
    {
        return [
            'vinyl' => [
                'name' => 'Vinyl',
                'description' => 'High quality vinyl for outdoor use',
                'durability' => '3-5 years',
                'best_for' => 'Outdoor banners, vehicle graphics'
            ],
            'pvc' => [
                'name' => 'PVC',
                'description' => 'Rigid PVC board for professional signage',
                'durability' => '5-7 years',
                'best_for' => 'Shop signs, exhibition displays'
            ],
            'canvas' => [
                'name' => 'Canvas',
                'description' => 'Premium canvas material',
                'durability' => '2-3 years',
                'best_for' => 'Art reproduction, indoor displays'
            ],
            'fabric' => [
                'name' => 'Fabric',
                'description' => 'Soft fabric for premium displays',
                'durability' => '1-2 years',
                'best_for' => 'Trade shows, backdrop displays'
            ],
            'mesh' => [
                'name' => 'Mesh Banner',
                'description' => 'Perforated vinyl for windy conditions',
                'durability' => '2-4 years',
                'best_for' => 'Outdoor banners in windy areas'
            ],
            'tarpaulin' => [
                'name' => 'Tarpaulin',
                'description' => 'Heavy duty waterproof material',
                'durability' => '3-5 years',
                'best_for' => 'Construction sites, temporary signage'
            ],
            'photo_paper' => [
                'name' => 'Photo Paper',
                'description' => 'High resolution photo quality printing',
                'durability' => '1-2 years indoor',
                'best_for' => 'High quality posters, photo reproduction'
            ],
            'adhesive_vinyl' => [
                'name' => 'Adhesive Vinyl',
                'description' => 'Self-adhesive vinyl for easy application',
                'durability' => '3-5 years',
                'best_for' => 'Window graphics, wall stickers'
            ]
        ];
    }

    public function getMachineCapabilities(): array
    {
        return [
            'latex_printer' => [
                'name' => 'HP Latex Printer',
                'max_width' => 1520, // mm
                'materials' => ['vinyl', 'canvas', 'fabric', 'photo_paper'],
                'resolution' => '1440x1440 DPI',
                'color_gamut' => 'Wide gamut colors'
            ],
            'eco_solvent' => [
                'name' => 'Eco-Solvent Printer',
                'max_width' => 1800, // mm
                'materials' => ['vinyl', 'mesh', 'tarpaulin', 'adhesive_vinyl'],
                'resolution' => '1440x720 DPI',
                'color_gamut' => 'Standard CMYK'
            ],
            'uv_printer' => [
                'name' => 'UV Flatbed Printer',
                'max_width' => 2500, // mm
                'max_height' => 1300, // mm
                'materials' => ['pvc', 'acrylic', 'metal', 'wood'],
                'resolution' => '1200x1200 DPI',
                'color_gamut' => 'Extended color gamut'
            ]
        ];
    }

    public function calculateEstimatedDelivery(Product $product, array $options): array
    {
        $quantity = $options['quantity'] ?? 1;
        $material = $options['material'] ?? 'vinyl';
        $lamination = $options['lamination'] ?? false;
        
        $baseDays = match($product->type) {
            'sticker' => 1,
            'poster' => 2,
            'banner' => 3,
            'backdrop' => 5,
            'bunting' => 2,
            default => 3
        };
        
        // Add time for high quantity
        if ($quantity > 50) $baseDays += 2;
        if ($quantity > 100) $baseDays += 3;
        
        // Add time for lamination
        if ($lamination) $baseDays += 1;
        
        // Add time for special materials
        if (in_array($material, ['canvas', 'fabric', 'photo_paper'])) {
            $baseDays += 1;
        }
        
        $estimatedDate = now()->addDays($baseDays);
        $rushDate = now()->addDays(max(1, $baseDays - 2));
        
        return [
            'standard_delivery' => [
                'days' => $baseDays,
                'date' => $estimatedDate->format('M j, Y'),
                'additional_cost' => 0
            ],
            'rush_delivery' => [
                'days' => max(1, $baseDays - 2),
                'date' => $rushDate->format('M j, Y'),
                'additional_cost' => $baseDays > 2 ? 50.00 : 0
            ]
        ];
    }
}