<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Material;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            [
                'name' => 'Tarpaulin 280gsm',
                'code' => 'TARP280',
                'gsm' => 280,
                'description' => 'Standard outdoor tarpaulin material',
                'price_multiplier' => 1.00,
                'active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Tarpaulin 380gsm',
                'code' => 'TARP380',
                'gsm' => 380,
                'description' => 'Medium weight tarpaulin for durability',
                'price_multiplier' => 1.10,
                'active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Tarpaulin 440gsm',
                'code' => 'TARP440', 
                'gsm' => 440,
                'description' => 'Heavy duty tarpaulin for long-term outdoor use',
                'price_multiplier' => 1.25,
                'active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'Vinyl 220gsm',
                'code' => 'VINYL220',
                'gsm' => 220,
                'description' => 'Standard vinyl material for indoor and short-term outdoor use',
                'price_multiplier' => 0.95,
                'active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'Mesh Banner',
                'code' => 'MESH',
                'gsm' => 280,
                'description' => 'Perforated mesh material for windy conditions',
                'price_multiplier' => 1.15,
                'active' => true,
                'sort_order' => 5
            ],
            [
                'name' => 'Canvas 380gsm',
                'code' => 'CANVAS380',
                'gsm' => 380,
                'description' => 'Premium canvas material for art reproductions',
                'price_multiplier' => 1.50,
                'active' => true,
                'sort_order' => 6
            ],
            [
                'name' => 'Fabric Polyester',
                'code' => 'FABRIC',
                'gsm' => 110,
                'description' => 'Lightweight fabric for indoor displays',
                'price_multiplier' => 1.30,
                'active' => true,
                'sort_order' => 7
            ],
            [
                'name' => 'Photopaper Matte',
                'code' => 'PHOTO_MATTE',
                'gsm' => 200,
                'description' => 'Matte finish photopaper for posters',
                'price_multiplier' => 1.60,
                'active' => true,
                'sort_order' => 8
            ],
            [
                'name' => 'Photopaper Gloss',
                'code' => 'PHOTO_GLOSS',
                'gsm' => 200,
                'description' => 'Gloss finish photopaper for vibrant posters',
                'price_multiplier' => 1.65,
                'active' => true,
                'sort_order' => 9
            ]
        ];

        foreach ($materials as $material) {
            Material::create($material);
        }
    }
}