<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PageStatus;
use Illuminate\Http\Request;

class ProductPageController extends Controller
{
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('products.' . $slug, compact('product'));
    }

    public function showInkjetSubcategory(Request $request)
    {
        $subcategory = basename($request->path());
        $currentUrl = $request->getPathInfo(); // e.g., /products/inkjet-printing/sticker
        
        // Check page status first
        $pageStatus = PageStatus::where('page_url', $currentUrl)
                               ->where('is_managed', true)
                               ->first();
        
        if ($pageStatus && $pageStatus->status !== 'active') {
            // Redirect to DynamicPageController for proper status handling
            return app('App\Http\Controllers\DynamicPageController')->show($request, trim($currentUrl, '/'));
        }
        
        $subcategoryData = [
            'bunting' => [
                'title' => 'Bunting',
                'description' => 'High-quality bunting printing for events, celebrations, and decorations.',
                'features' => ['Weather resistant', 'Vibrant colors', 'Custom sizes available']
            ],
            'banner' => [
                'title' => 'Banner',
                'description' => 'Professional banner printing for advertising, events, and promotions.',
                'features' => ['Durable materials', 'High resolution printing', 'Indoor/outdoor options']
            ],
            'backdrop' => [
                'title' => 'Backdrop',
                'description' => 'Custom backdrop printing for photography, events, and displays.',
                'features' => ['Studio quality', 'Seamless finish', 'Various sizes']
            ],
            'billboard' => [
                'title' => 'Billboard',
                'description' => 'Large format billboard printing for outdoor advertising campaigns.',
                'features' => ['Weather resistant', 'High visibility', 'Professional installation']
            ],
            'zigzag-banner' => [
                'title' => 'Zigzag Banner',
                'description' => 'Eye-catching zigzag banner printing for maximum visual impact.',
                'features' => ['Unique design', 'Lightweight', 'Easy installation']
            ],
            'poster' => [
                'title' => 'Poster',
                'description' => 'High-quality poster printing for advertising, events, and displays.',
                'features' => ['Sharp details', 'Various paper options', 'Custom sizes']
            ],
            'sticker' => [
                'title' => 'Sticker',
                'description' => 'Custom sticker printing for branding, labeling, and decoration.',
                'features' => ['Waterproof options', 'Various shapes', 'Strong adhesive']
            ],
            'signboard-printing-material' => [
                'title' => 'Signboard Printing Material',
                'description' => 'Professional signboard materials for business and commercial use.',
                'features' => ['Durable substrates', 'UV resistant', 'Professional finish']
            ],
            'lightbox-printing-material' => [
                'title' => 'Lightbox Printing Material',
                'description' => 'Specialized printing materials for illuminated displays and lightboxes.',
                'features' => ['Light diffusion', 'High opacity', 'Even illumination']
            ],
            'fabric' => [
                'title' => 'Fabric',
                'description' => 'Premium fabric printing for textiles, banners, and displays.',
                'features' => ['Soft texture', 'Vibrant colors', 'Washable options']
            ]
        ];

        $data = $subcategoryData[$subcategory] ?? [
            'title' => ucfirst(str_replace('-', ' ', $subcategory)),
            'description' => 'Professional inkjet printing service.',
            'features' => ['High quality', 'Fast delivery', 'Competitive pricing']
        ];

        return view('products.inkjet-subcategory', compact('data', 'subcategory'));
    }
}
