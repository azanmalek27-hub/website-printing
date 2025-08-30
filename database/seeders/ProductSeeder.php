<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'slug' => 'outdoor-vinyl-banner',
                'name' => 'Outdoor Vinyl Banner',
                'description' => 'High-quality vinyl banner perfect for outdoor advertising. Weather-resistant and durable up to 5 years.',
                'type' => 'banner',
                'base_price_per_sqft' => 1.50,
                'specifications' => json_encode([
                    'materials' => ['vinyl', 'mesh', 'tarpaulin'],
                    'max_width' => '5000mm',
                    'resolution' => '720-1440 DPI',
                    'durability' => '3-5 years outdoor',
                    'features' => ['Waterproof', 'UV Resistant', 'Fade Resistant']
                ]),
                'artwork_guidelines' => 'Minimum 150 DPI resolution. CMYK color mode. Include 5mm bleed on all sides.',
                'active' => true,
                'sort_order' => 1
            ],
            [
                'slug' => 'premium-canvas-print', 
                'name' => 'Premium Canvas Print',
                'description' => 'Professional canvas printing for art reproduction and high-end displays. Museum quality materials.',
                'type' => 'poster',
                'base_price_per_sqft' => 3.50,
                'specifications' => json_encode([
                    'materials' => ['canvas', 'fabric'],
                    'max_width' => '1520mm',
                    'resolution' => '1440 DPI',
                    'durability' => '2-3 years indoor',
                    'features' => ['Art Quality', 'UV Resistant', 'Fade Resistant']
                ]),
                'artwork_guidelines' => 'High resolution 300 DPI minimum. RGB or CMYK accepted for art reproduction.',
                'active' => true,
                'sort_order' => 2
            ],
            [
                'slug' => 'pvc-signboard',
                'name' => 'PVC Signboard', 
                'description' => 'Rigid PVC board perfect for shop signs and professional displays. Available in various thicknesses.',
                'type' => 'banner',
                'base_price_per_sqft' => 2.50,
                'specifications' => json_encode([
                    'materials' => ['pvc', 'acrylic'],
                    'max_width' => '2500mm',
                    'thickness' => '3mm, 5mm, 10mm',
                    'durability' => '5-7 years outdoor',
                    'features' => ['Rigid', 'Waterproof', 'UV Resistant']
                ]),
                'artwork_guidelines' => 'Vector files preferred. 300 DPI for raster images. CMYK color mode.',
                'active' => true,
                'sort_order' => 3
            ],
            [
                'slug' => 'adhesive-vinyl-sticker',
                'name' => 'Adhesive Vinyl Sticker',
                'description' => 'Self-adhesive vinyl stickers perfect for windows, walls, and vehicle graphics.',
                'type' => 'sticker',
                'base_price_per_sqft' => 2.80,
                'specifications' => json_encode([
                    'materials' => ['adhesive_vinyl', 'clear_vinyl'],
                    'max_width' => '1520mm', 
                    'cut_options' => ['Contour Cut', 'Kiss Cut', 'Die Cut'],
                    'durability' => '3-5 years outdoor',
                    'features' => ['Removable', 'Permanent', 'Waterproof']
                ]),
                'artwork_guidelines' => 'Vector files required for cutting. Include cut lines on separate layer.',
                'active' => true,
                'sort_order' => 4
            ],
            [
                'slug' => 'photo-paper-poster',
                'name' => 'Photo Paper Poster',
                'description' => 'High-resolution photo paper printing for exceptional quality posters and photography.',
                'type' => 'poster',
                'base_price_per_sqft' => 4.00,
                'specifications' => json_encode([
                    'materials' => ['photo_paper', 'premium_paper'],
                    'max_width' => '1118mm',
                    'resolution' => '2880 DPI',
                    'finish' => ['Matte', 'Glossy', 'Pearl'],
                    'durability' => '1-2 years indoor only'
                ]),
                'artwork_guidelines' => 'High resolution 300-600 DPI. RGB or CMYK. Professional photo quality required.',
                'active' => true,
                'sort_order' => 5
            ],
            [
                'slug' => 'fabric-backdrop',
                'name' => 'Fabric Backdrop',
                'description' => 'Premium fabric banner for trade shows and indoor premium displays. Wrinkle-resistant.',
                'type' => 'backdrop',
                'base_price_per_sqft' => 3.20,
                'specifications' => json_encode([
                    'materials' => ['fabric', 'polyester'],
                    'max_width' => '3200mm',
                    'resolution' => '1440 DPI',
                    'features' => ['Wrinkle Resistant', 'Machine Washable', 'Fire Retardant'],
                    'mounting' => ['Grommets', 'Pole Pockets', 'Velcro']
                ]),
                'artwork_guidelines' => '150 DPI minimum at final size. Large format requires careful color management.',
                'active' => true,
                'sort_order' => 6
            ]
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}