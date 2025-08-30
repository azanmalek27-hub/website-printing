<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductMachineMaterialSeeder extends Seeder
{
    public function run(): void
    {
        // Define compatible combinations of products, machines, and materials
        $combinations = [
            // Banner combinations
            ['product' => 'banner', 'machine' => 'SOL720', 'materials' => ['TARP280', 'TARP380', 'TARP440', 'VINYL220', 'MESH']],
            ['product' => 'banner', 'machine' => 'SOL1200', 'materials' => ['TARP280', 'TARP380', 'TARP440', 'VINYL220', 'MESH']],
            ['product' => 'banner', 'machine' => 'UV1200', 'materials' => ['TARP380', 'TARP440', 'VINYL220', 'CANVAS380']],
            ['product' => 'banner', 'machine' => 'LAT1200', 'materials' => ['TARP280', 'TARP380', 'FABRIC']],

            // Bunting combinations
            ['product' => 'bunting', 'machine' => 'DYESUB', 'materials' => ['FABRIC']],
            ['product' => 'bunting', 'machine' => 'UV1200', 'materials' => ['VINYL220']],

            // Poster combinations
            ['product' => 'poster', 'machine' => 'UV1200', 'materials' => ['PHOTO_MATTE', 'PHOTO_GLOSS', 'CANVAS380']],
            ['product' => 'poster', 'machine' => 'SOL1200', 'materials' => ['PHOTO_MATTE', 'PHOTO_GLOSS']],

            // Sticker combinations - would need special materials (not defined in this seeder)
            ['product' => 'sticker', 'machine' => 'UV1200', 'materials' => ['VINYL220']],

            // Backdrop combinations
            ['product' => 'backdrop', 'machine' => 'DYESUB', 'materials' => ['FABRIC']],
            ['product' => 'backdrop', 'machine' => 'LAT1200', 'materials' => ['FABRIC', 'CANVAS380']],
            ['product' => 'backdrop', 'machine' => 'UV1200', 'materials' => ['VINYL220', 'CANVAS380']],
        ];

        foreach ($combinations as $combo) {
            $productId = DB::table('products')->where('slug', $combo['product'])->value('id');
            $machineId = DB::table('machines')->where('code', $combo['machine'])->value('id');

            foreach ($combo['materials'] as $materialCode) {
                $materialId = DB::table('materials')->where('code', $materialCode)->value('id');

                if ($productId && $machineId && $materialId) {
                    DB::table('product_machine_material')->insert([
                        'product_id' => $productId,
                        'machine_id' => $machineId,
                        'material_id' => $materialId,
                        'override_price_per_sqft' => null, // Use default pricing
                        'active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // Add some special pricing overrides
        $specialPricing = [
            ['product' => 'banner', 'machine' => 'UV1200', 'material' => 'CANVAS380', 'price' => 2.50],
            ['product' => 'poster', 'machine' => 'UV1200', 'material' => 'PHOTO_GLOSS', 'price' => 3.20],
            ['product' => 'backdrop', 'machine' => 'DYESUB', 'material' => 'FABRIC', 'price' => 2.80],
        ];

        foreach ($specialPricing as $special) {
            $productId = DB::table('products')->where('slug', $special['product'])->value('id');
            $machineId = DB::table('machines')->where('code', $special['machine'])->value('id');
            $materialId = DB::table('materials')->where('code', $special['material'])->value('id');

            if ($productId && $machineId && $materialId) {
                DB::table('product_machine_material')
                    ->where('product_id', $productId)
                    ->where('machine_id', $machineId)
                    ->where('material_id', $materialId)
                    ->update(['override_price_per_sqft' => $special['price']]);
            }
        }
    }
}