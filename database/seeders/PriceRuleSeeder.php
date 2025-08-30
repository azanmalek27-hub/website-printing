<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PriceRule;

class PriceRuleSeeder extends Seeder
{
    public function run(): void
    {
        $priceRules = [
            // Seasonal promotions
            [
                'name' => 'New Year Promotion',
                'code' => 'NEWYEAR2024',
                'rule_type' => 'seasonal',
                'config' => json_encode([
                    'description' => 'New Year special discount',
                    'applicable_products' => ['banner', 'poster']
                ]),
                'discount_percent' => 15.00,
                'discount_amount' => null,
                'minimum_amount' => 50.00,
                'usage_limit' => null,
                'valid_from' => '2024-12-01 00:00:00',
                'valid_until' => '2024-01-31 23:59:59',
                'active' => true
            ],
            [
                'name' => 'Ramadan Special',
                'code' => 'RAMADAN2024',
                'rule_type' => 'seasonal',
                'config' => json_encode([
                    'description' => 'Ramadan month special pricing',
                    'applicable_products' => ['banner', 'bunting', 'backdrop']
                ]),
                'discount_percent' => 10.00,
                'discount_amount' => null,
                'minimum_amount' => 30.00,
                'usage_limit' => null,
                'valid_from' => '2024-03-01 00:00:00',
                'valid_until' => '2024-04-30 23:59:59',
                'active' => true
            ],

            // Bulk order discounts
            [
                'name' => 'Bulk Order - 10+ items',
                'code' => 'BULK10',
                'rule_type' => 'bulk',
                'config' => json_encode([
                    'min_quantity' => 10,
                    'max_quantity' => 49,
                    'description' => 'Discount for orders of 10-49 items'
                ]),
                'discount_percent' => 5.00,
                'discount_amount' => null,
                'minimum_amount' => 100.00,
                'usage_limit' => null,
                'valid_from' => null,
                'valid_until' => null,
                'active' => true
            ],
            [
                'name' => 'Bulk Order - 50+ items',
                'code' => 'BULK50',
                'rule_type' => 'bulk',
                'config' => json_encode([
                    'min_quantity' => 50,
                    'max_quantity' => 99,
                    'description' => 'Discount for orders of 50-99 items'
                ]),
                'discount_percent' => 10.00,
                'discount_amount' => null,
                'minimum_amount' => 500.00,
                'usage_limit' => null,
                'valid_from' => null,
                'valid_until' => null,
                'active' => true
            ],
            [
                'name' => 'Bulk Order - 100+ items',
                'code' => 'BULK100',
                'rule_type' => 'bulk',
                'config' => json_encode([
                    'min_quantity' => 100,
                    'description' => 'Discount for orders of 100+ items'
                ]),
                'discount_percent' => 15.00,
                'discount_amount' => null,
                'minimum_amount' => 1000.00,
                'usage_limit' => null,
                'valid_from' => null,
                'valid_until' => null,
                'active' => true
            ],

            // Product-specific promotions
            [
                'name' => 'Banner Special',
                'code' => 'BANNER_SPECIAL',
                'rule_type' => 'product_specific',
                'config' => json_encode([
                    'product_ids' => [1], // Banner product ID
                    'description' => 'Special pricing for banners'
                ]),
                'discount_percent' => 8.00,
                'discount_amount' => null,
                'minimum_amount' => 25.00,
                'usage_limit' => null,
                'valid_from' => now()->subDays(30),
                'valid_until' => now()->addDays(30),
                'active' => true
            ],

            // Coupon codes
            [
                'name' => 'First Time Customer',
                'code' => 'WELCOME20',
                'rule_type' => 'coupon',
                'config' => json_encode([
                    'description' => 'Welcome discount for first-time customers',
                    'first_order_only' => true
                ]),
                'discount_percent' => 20.00,
                'discount_amount' => null,
                'minimum_amount' => 50.00,
                'usage_limit' => 1000,
                'usage_count' => 0,
                'valid_from' => now()->subDays(7),
                'valid_until' => now()->addMonths(6),
                'active' => true
            ],
            [
                'name' => 'Student Discount',
                'code' => 'STUDENT15',
                'rule_type' => 'coupon',
                'config' => json_encode([
                    'description' => 'Special discount for students',
                    'requires_verification' => true
                ]),
                'discount_percent' => 15.00,
                'discount_amount' => null,
                'minimum_amount' => 20.00,
                'usage_limit' => null,
                'valid_from' => null,
                'valid_until' => null,
                'active' => true
            ],

            // Fixed amount discounts
            [
                'name' => 'RM10 Off Large Orders',
                'code' => 'SAVE10',
                'rule_type' => 'coupon',
                'config' => json_encode([
                    'description' => 'RM10 off orders above RM200'
                ]),
                'discount_percent' => null,
                'discount_amount' => 10.00,
                'minimum_amount' => 200.00,
                'usage_limit' => 500,
                'usage_count' => 0,
                'valid_from' => now(),
                'valid_until' => now()->addMonths(3),
                'active' => true
            ]
        ];

        foreach ($priceRules as $rule) {
            PriceRule::create($rule);
        }
    }
}