<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Machine;

class MachineSeeder extends Seeder
{
    public function run(): void
    {
        $machines = [
            [
                'name' => 'Solvent 720 DPI',
                'code' => 'SOL720',
                'dpi' => 720,
                'description' => 'Standard solvent printer for outdoor applications',
                'price_multiplier' => 1.00,
                'active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Solvent 1200 DPI',
                'code' => 'SOL1200',
                'dpi' => 1200,
                'description' => 'High resolution solvent printer for premium outdoor prints',
                'price_multiplier' => 1.15,
                'active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'UV 1200 DPI',
                'code' => 'UV1200',
                'dpi' => 1200,
                'description' => 'UV printer for vibrant colors and durability',
                'price_multiplier' => 1.30,
                'active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'Latex 1200 DPI',
                'code' => 'LAT1200',
                'dpi' => 1200,
                'description' => 'Eco-friendly latex printer for indoor and outdoor use',
                'price_multiplier' => 1.20,
                'active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'Dye Sublimation',
                'code' => 'DYESUB',
                'dpi' => 1440,
                'description' => 'For fabric and textile printing',
                'price_multiplier' => 1.40,
                'active' => true,
                'sort_order' => 5
            ]
        ];

        foreach ($machines as $machine) {
            Machine::create($machine);
        }
    }
}