<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DeliveryTierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tiers = [
            [
                'name' => 'Standard Delivery',
                'lead_time_hours' => 72,
                'pricing_type' => 'multiplier',
                'price_multiplier' => 1.00,
                'flat_fee' => null,
                'description' => '3 working days standard delivery',
                'icon' => 'fas fa-truck',
                'active' => true,
            ],
            [
                'name' => 'Next Day Delivery',
                'lead_time_hours' => 24,
                'pricing_type' => 'multiplier',
                'price_multiplier' => 1.10,
                'flat_fee' => null,
                'description' => 'Next business day delivery',
                'icon' => 'fas fa-shipping-fast',
                'active' => true,
            ],
            [
                'name' => 'Same Day Rush',
                'lead_time_hours' => 6,
                'pricing_type' => 'multiplier',
                'price_multiplier' => 1.25,
                'flat_fee' => null,
                'description' => 'Same day rush delivery (order before 12pm)',
                'icon' => 'fas fa-rocket',
                'active' => true,
            ],
        ];

        foreach ($tiers as $tier) {
            \App\Models\DeliveryTier::firstOrCreate(
                ['name' => $tier['name']],
                $tier
            );
        }
    }
}
