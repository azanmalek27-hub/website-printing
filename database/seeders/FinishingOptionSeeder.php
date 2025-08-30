<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FinishingOption;

class FinishingOptionSeeder extends Seeder
{
    public function run(): void
    {
        $finishingOptions = [
            [
                'name' => '4 Eyelets + String',
                'code' => 'EYELET_4_STRING',
                'description' => '4 metal eyelets with rope/string for hanging',
                'charge_type' => 'flat',
                'unit_price' => 2.00,
                'active' => true,
                'sort_order' => 1
            ],
            [
                'name' => '4 Eyelets Only',
                'code' => 'EYELET_4',
                'description' => '4 metal eyelets without string',
                'charge_type' => 'flat',
                'unit_price' => 1.50,
                'active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Extra Eyelets',
                'code' => 'EYELET_EXTRA',
                'description' => 'Additional eyelets beyond standard 4',
                'charge_type' => 'unit',
                'unit_price' => 0.20,
                'active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'Cut to Size Only',
                'code' => 'CUT_ONLY',
                'description' => 'Simple cutting to specified dimensions',
                'charge_type' => 'flat',
                'unit_price' => 0.00,
                'active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'Hemming',
                'code' => 'HEMMING',
                'description' => 'Folded and sewn edges for durability',
                'charge_type' => 'perimeter',
                'unit_price' => 0.15, // per foot of perimeter
                'active' => true,
                'sort_order' => 5
            ],
            [
                'name' => 'Pole Pockets',
                'code' => 'POLE_POCKET',
                'description' => 'Sewn pockets for pole mounting (top and bottom)',
                'charge_type' => 'unit',
                'unit_price' => 3.00, // per pocket
                'active' => true,
                'sort_order' => 6
            ],
            [
                'name' => 'Velcro Strips',
                'code' => 'VELCRO',
                'description' => 'Adhesive velcro strips for easy mounting',
                'charge_type' => 'unit',
                'unit_price' => 1.50, // per strip
                'active' => true,
                'sort_order' => 7
            ],
            [
                'name' => 'Lamination (Matte)',
                'code' => 'LAMINATE_MATTE',
                'description' => 'Matte protective lamination',
                'charge_type' => 'perimeter',
                'unit_price' => 0.50, // per sqft
                'active' => true,
                'sort_order' => 8
            ],
            [
                'name' => 'Lamination (Gloss)',
                'code' => 'LAMINATE_GLOSS',
                'description' => 'Gloss protective lamination',
                'charge_type' => 'perimeter',
                'unit_price' => 0.60, // per sqft
                'active' => true,
                'sort_order' => 9
            ],
            [
                'name' => 'Die Cut',
                'code' => 'DIE_CUT',
                'description' => 'Custom die cutting to shape',
                'charge_type' => 'flat',
                'unit_price' => 15.00, // setup fee + cutting
                'active' => true,
                'sort_order' => 10
            ]
        ];

        foreach ($finishingOptions as $option) {
            FinishingOption::create($option);
        }
    }
}