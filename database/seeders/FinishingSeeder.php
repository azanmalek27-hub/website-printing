<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FinishingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $finishings = [
            [
                'name' => 'Eyelet',
                'pricing_type' => 'perimeter_per_ft',
                'price' => 0.50,
                'notes' => 'Metal eyelets around the perimeter for easy hanging',
                'description' => 'Durable metal eyelets placed around the banner perimeter',
                'icon' => 'fas fa-circle',
                'active' => true,
            ],
            [
                'name' => 'Hemming',
                'pricing_type' => 'perimeter_per_ft',
                'price' => 0.80,
                'notes' => 'Reinforced edges with folded hem for extra durability',
                'description' => 'Clean hemmed edges for professional appearance and durability',
                'icon' => 'fas fa-cut',
                'active' => true,
            ],
            [
                'name' => 'Rope Edge',
                'pricing_type' => 'flat',
                'price' => 3.00,
                'notes' => 'Rope sewn into the hem for additional reinforcement',
                'description' => 'Heavy-duty rope reinforcement for high-wind areas',
                'icon' => 'fas fa-link',
                'active' => true,
            ],
            [
                'name' => 'Pole Pocket',
                'pricing_type' => 'flat',
                'price' => 5.00,
                'notes' => 'Pocket sewn on top and/or bottom for pole insertion',
                'description' => 'Convenient pole pocket for banner display systems',
                'icon' => 'fas fa-grip-lines',
                'active' => true,
            ],
            [
                'name' => 'Lamination',
                'pricing_type' => 'per_sqft',
                'price' => 0.25,
                'notes' => 'Protective lamination for extended outdoor use',
                'description' => 'UV-resistant lamination for maximum durability',
                'icon' => 'fas fa-shield-alt',
                'active' => true,
            ],
        ];

        foreach ($finishings as $finishing) {
            \App\Models\Finishing::firstOrCreate(
                ['name' => $finishing['name']],
                $finishing
            );
        }
    }
}
