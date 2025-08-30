<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductPagesSeeder extends Seeder
{
    public function run(): void
    {
        // Add new columns to existing products table if they don't exist
        $columns = [
            'hero_title' => 'ALTER TABLE products ADD COLUMN hero_title TEXT',
            'hero_subtitle' => 'ALTER TABLE products ADD COLUMN hero_subtitle TEXT',
            'hero_image' => 'ALTER TABLE products ADD COLUMN hero_image VARCHAR(255)',
            'features' => 'ALTER TABLE products ADD COLUMN features TEXT',
            'applications' => 'ALTER TABLE products ADD COLUMN applications TEXT', 
            'pricing_tiers' => 'ALTER TABLE products ADD COLUMN pricing_tiers TEXT',
            'additional_content' => 'ALTER TABLE products ADD COLUMN additional_content TEXT',
            'is_active' => 'ALTER TABLE products ADD COLUMN is_active BOOLEAN DEFAULT 1',
        ];

        foreach ($columns as $columnName => $sql) {
            try {
                DB::statement($sql);
            } catch (\Exception $e) {
                // Column might already exist, continue
                echo "Column {$columnName} might already exist\n";
            }
        }

        // Insert or update product pages
        $products = [
            [
                'slug' => 'inkjet-printing',
                'name' => 'Inkjet Printing',
                'description' => 'High-quality digital inkjet printing services for banners, posters, and large format displays.',
                'hero_title' => 'Professional Inkjet Printing Services',
                'hero_subtitle' => 'High-resolution digital printing for banners, posters, and large format displays with vibrant colors and exceptional quality.',
                'features' => json_encode([
                    ['icon' => 'fas fa-paint-brush', 'title' => 'Vibrant Colors', 'description' => 'Professional-grade inks for brilliant, long-lasting colors'],
                    ['icon' => 'fas fa-expand-arrows-alt', 'title' => 'Large Format', 'description' => 'Print sizes up to 5 meters wide without compromising quality'],
                    ['icon' => 'fas fa-clock', 'title' => 'Fast Turnaround', 'description' => 'Same-day printing available for urgent projects'],
                    ['icon' => 'fas fa-shield-alt', 'title' => 'Weather Resistant', 'description' => 'UV-resistant inks perfect for both indoor and outdoor use']
                ]),
                'applications' => json_encode([
                    ['icon' => 'fas fa-store', 'title' => 'Retail Displays', 'description' => 'Eye-catching point-of-sale displays and promotional materials'],
                    ['icon' => 'fas fa-calendar-alt', 'title' => 'Event Signage', 'description' => 'Professional banners and backdrops for events and exhibitions'],
                    ['icon' => 'fas fa-building', 'title' => 'Business Advertising', 'description' => 'Large format outdoor advertising and building wraps'],
                    ['icon' => 'fas fa-home', 'title' => 'Interior Design', 'description' => 'Wall graphics, murals, and decorative printing'],
                    ['icon' => 'fas fa-graduation-cap', 'title' => 'Educational Materials', 'description' => 'Learning posters, classroom displays, and educational signage'],
                    ['icon' => 'fas fa-camera', 'title' => 'Photography Prints', 'description' => 'High-quality photo reproductions and art prints']
                ]),
                'pricing_tiers' => json_encode([
                    ['name' => 'Standard', 'price' => 'From RM8', 'features' => ['720 DPI resolution', 'Standard vinyl material', 'Indoor use recommended', 'Basic finishing options']],
                    ['name' => 'Premium', 'price' => 'From RM15', 'features' => ['1440 DPI resolution', 'Premium vinyl material', 'UV-resistant for outdoor use', 'Professional finishing', 'Lamination included']],
                    ['name' => 'Professional', 'price' => 'From RM25', 'features' => ['Ultra-high resolution', 'Specialty materials available', 'Full weather protection', 'Custom finishing options', 'Color matching service', 'Installation service available']]
                ]),
                'additional_content' => 'We offer comprehensive inkjet printing solutions with state-of-the-art equipment and premium materials.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'mounting',
                'name' => 'Mounting Services',
                'description' => 'Professional mounting and framing services for posters, photographs, and artworks.',
                'hero_title' => 'Professional Mounting & Display Solutions',
                'hero_subtitle' => 'Expert mounting and framing services to showcase your prints, artworks, and important documents with style and durability.',
                'features' => json_encode([
                    ['icon' => 'fas fa-layer-group', 'title' => 'Multiple Materials', 'description' => 'Foam core, acrylic, aluminum composite, and more mounting options'],
                    ['icon' => 'fas fa-cut', 'title' => 'Precision Cutting', 'description' => 'Computer-controlled cutting for perfect edges and clean finishes'],
                    ['icon' => 'fas fa-palette', 'title' => 'Custom Finishing', 'description' => 'Various edge treatments, lamination, and protective coatings'],
                    ['icon' => 'fas fa-tools', 'title' => 'Professional Installation', 'description' => 'Expert installation service for wall mounting and display setup']
                ]),
                'applications' => json_encode([
                    ['icon' => 'fas fa-image', 'title' => 'Photography Display', 'description' => 'Professional mounting for photo exhibitions and galleries'],
                    ['icon' => 'fas fa-briefcase', 'title' => 'Corporate Presentations', 'description' => 'Business displays, presentations, and meeting room materials'],
                    ['icon' => 'fas fa-store', 'title' => 'Retail Signage', 'description' => 'Point-of-sale displays, menu boards, and promotional materials'],
                    ['icon' => 'fas fa-home', 'title' => 'Home Decor', 'description' => 'Art prints, family photos, and decorative wall displays'],
                    ['icon' => 'fas fa-graduation-cap', 'title' => 'Educational Displays', 'description' => 'Classroom materials, information boards, and learning aids'],
                    ['icon' => 'fas fa-trophy', 'title' => 'Awards & Certificates', 'description' => 'Professional mounting for certificates, diplomas, and awards']
                ]),
                'pricing_tiers' => json_encode([
                    ['name' => 'Basic Mounting', 'price' => 'From RM12', 'features' => ['Foam core mounting', 'Standard sizes available', 'Basic edge trimming', 'Ready for framing']],
                    ['name' => 'Premium Mounting', 'price' => 'From RM25', 'features' => ['Choice of mounting materials', 'Custom sizes available', 'Professional edge finishing', 'Protective lamination', 'Hanging hardware included']],
                    ['name' => 'Deluxe Package', 'price' => 'From RM45', 'features' => ['Premium acrylic or aluminum', 'Custom shapes and cuts', 'Professional installation service', 'UV protection coating', 'Standoff hardware', 'Design consultation included']]
                ]),
                'additional_content' => 'Our mounting services combine traditional craftsmanship with modern technology for exceptional results.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'display-system',
                'name' => 'Display System',
                'description' => 'Portable and permanent display systems including banner stands, exhibition displays, and signage solutions.',
                'hero_title' => 'Complete Display System Solutions',
                'hero_subtitle' => 'Professional portable and permanent display systems for exhibitions, events, retail environments, and corporate presentations.',
                'features' => json_encode([
                    ['icon' => 'fas fa-magic', 'title' => 'Easy Setup', 'description' => 'Tool-free assembly with intuitive design for quick deployment'],
                    ['icon' => 'fas fa-suitcase', 'title' => 'Portable Design', 'description' => 'Lightweight and compact carrying cases for easy transport'],
                    ['icon' => 'fas fa-cogs', 'title' => 'Modular System', 'description' => 'Expandable and reconfigurable components for various layouts'],
                    ['icon' => 'fas fa-medal', 'title' => 'Premium Quality', 'description' => 'Durable materials and professional finish for long-lasting use']
                ]),
                'applications' => json_encode([
                    ['icon' => 'fas fa-handshake', 'title' => 'Trade Shows', 'description' => 'Professional exhibition stands and promotional displays'],
                    ['icon' => 'fas fa-store', 'title' => 'Retail Environments', 'description' => 'Point-of-purchase displays and product showcases'],
                    ['icon' => 'fas fa-calendar-alt', 'title' => 'Corporate Events', 'description' => 'Conference backdrops, presentation displays, and branding'],
                    ['icon' => 'fas fa-graduation-cap', 'title' => 'Educational Fairs', 'description' => 'Information displays and interactive presentation systems'],
                    ['icon' => 'fas fa-building', 'title' => 'Lobby Displays', 'description' => 'Reception area signage and information displays'],
                    ['icon' => 'fas fa-camera', 'title' => 'Photo Exhibitions', 'description' => 'Gallery-quality display systems for artwork and photography']
                ]),
                'pricing_tiers' => json_encode([
                    ['name' => 'Basic Banner Stand', 'price' => 'From RM180', 'features' => ['Roll-up banner stand', 'Standard 85cm x 200cm', 'Carrying case included', 'Basic graphic printing']],
                    ['name' => 'Premium Display', 'price' => 'From RM350', 'features' => ['Multiple size options', 'Adjustable height system', 'Premium carrying case', 'High-resolution graphics', 'Lighting options available']],
                    ['name' => 'Exhibition Package', 'price' => 'From RM800', 'features' => ['Complete modular system', 'Custom configurations', 'Professional installation', 'Multiple graphic panels', 'LED lighting included', 'Storage and transport cases']]
                ]),
                'additional_content' => 'Our display systems are designed for professionals who demand quality, reliability, and impressive visual impact.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'acrylic-sheet',
                'name' => 'Acrylic Sheet',
                'description' => 'High-quality acrylic sheets for signage, displays, and custom applications with crystal clear transparency.',
                'hero_title' => 'Premium Acrylic Sheet Solutions',
                'hero_subtitle' => 'High-quality acrylic sheets for professional signage, displays, and custom applications. Crystal clear transparency with exceptional durability and weather resistance.',
                'features' => json_encode([
                    ['icon' => 'fas fa-gem', 'title' => 'Crystal Clear', 'description' => 'Exceptional optical clarity with 92% light transmission for stunning visual impact'],
                    ['icon' => 'fas fa-shield-alt', 'title' => 'Weather Resistant', 'description' => 'UV-stable and weather-resistant for both indoor and outdoor applications'],
                    ['icon' => 'fas fa-cut', 'title' => 'Precision Cut', 'description' => 'Laser-cut precision with smooth edges and custom shapes available'],
                    ['icon' => 'fas fa-tools', 'title' => 'Easy to Work', 'description' => 'Easy to drill, cut, and fabricate for custom applications and installations']
                ]),
                'applications' => json_encode([
                    ['icon' => 'fas fa-store', 'title' => 'Retail Displays', 'description' => 'Point-of-sale displays, product showcases, and retail signage'],
                    ['icon' => 'fas fa-building', 'title' => 'Office Partitions', 'description' => 'Modern office dividers, privacy screens, and workspace solutions'],
                    ['icon' => 'fas fa-paint-brush', 'title' => 'Art & Design', 'description' => 'Picture frames, art displays, and creative design projects'],
                    ['icon' => 'fas fa-home', 'title' => 'Home Improvement', 'description' => 'Shower screens, cabinet doors, and decorative panels'],
                    ['icon' => 'fas fa-industry', 'title' => 'Industrial Use', 'description' => 'Machine guards, protective covers, and industrial applications'],
                    ['icon' => 'fas fa-sign', 'title' => 'Outdoor Signage', 'description' => 'Weather-resistant signs, menu boards, and directional displays']
                ]),
                'pricing_tiers' => json_encode([
                    ['name' => 'Basic Clear', 'price' => 'From RM15', 'features' => ['Standard clear acrylic', '1/8" to 1/2" thickness', 'Standard sizes only', 'Basic edge finishing']],
                    ['name' => 'Premium Cast', 'price' => 'From RM25', 'features' => ['Superior optical clarity', 'All thickness options', 'Custom sizes available', 'Polished edge finishing', 'UV protection included']],
                    ['name' => 'Custom Pro', 'price' => 'From RM35', 'features' => ['Colored & textured options', 'Any size, any thickness', 'Custom shapes & cuts', 'Premium edge work', 'Special treatments available']]
                ]),
                'additional_content' => 'Our acrylic sheets meet the highest quality standards and are perfect for both commercial and residential applications.',
                'is_active' => true,
                'sort_order' => 4,
            ]
        ];

        foreach ($products as $productData) {
            DB::table('products')->updateOrInsert(
                ['slug' => $productData['slug']],
                array_merge($productData, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        echo "Product pages seeded successfully!\n";
    }
}
