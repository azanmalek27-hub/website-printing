<?php

use App\Models\Material;
use App\Models\PrintingTechnology;
use App\Models\Finishing;
use App\Models\DeliveryTier;
use App\Models\BannerOrder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create test data
    $this->material = Material::create([
        'name' => 'Premium Vinyl',
        'category' => 'vinyl',
        'price_multiplier' => 1.2,
        'is_active' => true
    ]);

    $this->technology = PrintingTechnology::create([
        'name' => 'Eco-Solvent',
        'dpi_range' => '720-1440',
        'price_multiplier' => 1.0,
        'is_weatherproof' => true,
        'is_active' => true
    ]);

    $this->finishing = Finishing::create([
        'name' => 'Eyelet Installation',
        'price_type' => 'perimeter_per_ft',
        'price_value' => 0.5,
        'is_active' => true
    ]);

    $this->deliveryTier = DeliveryTier::create([
        'name' => 'Standard',
        'lead_time_hours' => 72,
        'price_multiplier' => 1.0,
        'is_active' => true
    ]);
});

describe('Banner Configurator', function () {
    describe('Page Display', function () {
        it('displays banner configurator page', function () {
            $response = $this->get('/products/inkjet-printing/banner');
            
            $response->assertStatus(200);
            $response->assertViewIs('products.banner-configurator');
            $response->assertViewHas(['materials', 'technologies', 'finishings', 'deliveryTiers']);
        });

        it('loads all required data on page', function () {
            $response = $this->get('/products/inkjet-printing/banner');
            
            $response->assertSee('Premium Vinyl');
            $response->assertSee('Eco-Solvent');
            $response->assertSee('Eyelet Installation');
            $response->assertSee('Standard');
        });
    });

    describe('Price Calculation API', function () {
        it('calculates pricing correctly via API', function () {
            $data = [
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 3,
                'height_value' => 2,
                'width_unit' => 'ft',
                'quantity' => 1,
                'finishing_ids' => []
            ];

            $response = $this->postJson('/api/banner/calculate-pricing', $data);
            
            $response->assertStatus(200);
            $response->assertJson(['success' => true]);
            $response->assertJsonStructure([
                'success',
                'pricing' => [
                    'sqft',
                    'perimeter_ft',
                    'quantity',
                    'base_material',
                    'technology_multiplier',
                    'after_technology',
                    'finishings',
                    'delivery',
                    'subtotal',
                    'sst_rate',
                    'sst_amount',
                    'grand_total'
                ]
            ]);

            expect($response->json('pricing.sqft'))->toBe(6.0);
            expect($response->json('pricing.perimeter_ft'))->toBe(10.0);
        });

        it('validates required fields for pricing', function () {
            $response = $this->postJson('/api/banner/calculate-pricing', []);
            
            $response->assertStatus(422);
            $response->assertJsonValidationErrors([
                'material_id',
                'technology_id',
                'delivery_tier_id',
                'width_value',
                'height_value',
                'width_unit',
                'quantity'
            ]);
        });

        it('validates dimension constraints', function () {
            $data = [
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 0,
                'height_value' => 250,
                'width_unit' => 'ft',
                'quantity' => 0
            ];

            $response = $this->postJson('/api/banner/calculate-pricing', $data);
            
            $response->assertStatus(422);
            $response->assertJsonValidationErrors([
                'width_value', // min:0.1
                'height_value', // max:200
                'quantity' // min:1
            ]);
        });

        it('validates unit values', function () {
            $data = [
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 1,
                'height_value' => 1,
                'width_unit' => 'invalid',
                'quantity' => 1
            ];

            $response = $this->postJson('/api/banner/calculate-pricing', $data);
            
            $response->assertStatus(422);
            $response->assertJsonValidationErrors(['width_unit']);
        });

        it('calculates pricing with finishings', function () {
            $data = [
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 4,
                'height_value' => 2,
                'width_unit' => 'ft',
                'quantity' => 1,
                'finishing_ids' => [$this->finishing->id]
            ];

            $response = $this->postJson('/api/banner/calculate-pricing', $data);
            
            $response->assertStatus(200);
            $pricing = $response->json('pricing');
            
            expect($pricing['finishings'])->toHaveCount(1);
            expect($pricing['finishings'][0]['cost'])->toBe(6.0); // 12ft perimeter * 0.5
        });
    });

    describe('Unit Conversion API', function () {
        it('converts units correctly', function () {
            $data = [
                'value' => 12,
                'from_unit' => 'in',
                'to_unit' => 'ft'
            ];

            $response = $this->postJson('/api/banner/convert-units', $data);
            
            $response->assertStatus(200);
            $response->assertJson([
                'success' => true,
                'converted_value' => 1.0
            ]);
        });

        it('validates conversion parameters', function () {
            $response = $this->postJson('/api/banner/convert-units', []);
            
            $response->assertStatus(422);
            $response->assertJsonValidationErrors(['value', 'from_unit', 'to_unit']);
        });
    });

    describe('Artwork Upload', function () {
        it('uploads artwork successfully', function () {
            Storage::fake('public');
            
            $file = UploadedFile::fake()->image('banner-design.jpg', 1920, 1080);
            
            $response = $this->postJson('/api/banner/upload-artwork', [
                'artwork' => $file
            ]);
            
            $response->assertStatus(200);
            $response->assertJson(['success' => true]);
            $response->assertJsonStructure([
                'success',
                'artwork' => [
                    'id',
                    'original_name',
                    'size_mb',
                    'preview_url'
                ]
            ]);
            
            Storage::disk('public')->assertExists('artworks/' . $file->hashName());
        });

        it('validates file types', function () {
            Storage::fake('public');
            
            $file = UploadedFile::fake()->create('document.txt', 1024);
            
            $response = $this->postJson('/api/banner/upload-artwork', [
                'artwork' => $file
            ]);
            
            $response->assertStatus(422);
            $response->assertJsonValidationErrors(['artwork']);
        });

        it('validates file size limit', function () {
            Storage::fake('public');
            
            // Create a file larger than 200MB
            $file = UploadedFile::fake()->create('large-file.pdf', 250 * 1024); // 250MB
            
            $response = $this->postJson('/api/banner/upload-artwork', [
                'artwork' => $file
            ]);
            
            $response->assertStatus(422);
            $response->assertJsonValidationErrors(['artwork']);
        });
    });

    describe('Add to Cart', function () {
        it('creates banner order successfully', function () {
            $data = [
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 3,
                'height_value' => 2,
                'width_unit' => 'ft',
                'quantity' => 1,
                'finishing_ids' => [$this->finishing->id],
                'additional_request' => 'Please rush this order',
                'tc_agreed' => true
            ];

            $response = $this->postJson('/api/banner/add-to-cart', $data);
            
            $response->assertStatus(200);
            $response->assertJson([
                'success' => true,
                'message' => 'Order added to cart successfully!'
            ]);
            
            $this->assertDatabaseHas('banner_orders', [
                'product_slug' => 'banner',
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'width_value' => 3,
                'height_value' => 2,
                'quantity' => 1,
                'additional_request' => 'Please rush this order',
                'status' => 'pending'
            ]);
        });

        it('requires terms and conditions agreement', function () {
            $data = [
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 3,
                'height_value' => 2,
                'width_unit' => 'ft',
                'quantity' => 1,
                'tc_agreed' => false
            ];

            $response = $this->postJson('/api/banner/add-to-cart', $data);
            
            $response->assertStatus(422);
            $response->assertJsonValidationErrors(['tc_agreed']);
        });

        it('attaches finishings to order', function () {
            $data = [
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 4,
                'height_value' => 2,
                'width_unit' => 'ft',
                'quantity' => 1,
                'finishing_ids' => [$this->finishing->id],
                'tc_agreed' => true
            ];

            $response = $this->postJson('/api/banner/add-to-cart', $data);
            
            $response->assertStatus(200);
            
            $order = BannerOrder::latest()->first();
            expect($order->finishings)->toHaveCount(1);
            expect($order->finishings->first()->pivot->price_each)->toBe(6.0);
        });
    });

    describe('Quote Generation', function () {
        it('generates quote successfully', function () {
            Storage::fake('public');
            
            $data = [
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 3,
                'height_value' => 2,
                'width_unit' => 'ft',
                'quantity' => 1,
                'additional_request' => 'Custom requirements'
            ];

            $response = $this->postJson('/api/banner/generate-quote', $data);
            
            $response->assertStatus(200);
            $response->assertJson(['success' => true]);
            $response->assertJsonStructure([
                'success',
                'quote_url',
                'quote_path'
            ]);
            
            $quotePath = $response->json('quote_path');
            Storage::disk('public')->assertExists($quotePath);
        });

        it('validates quote generation parameters', function () {
            $response = $this->postJson('/api/banner/generate-quote', []);
            
            $response->assertStatus(422);
            $response->assertJsonValidationErrors([
                'material_id',
                'technology_id',
                'delivery_tier_id',
                'width_value',
                'height_value',
                'width_unit',
                'quantity'
            ]);
        });
    });

    describe('Delivery Timeline Updates', function () {
        it('updates pricing when delivery tier changes', function () {
            // Create rush delivery option
            $rushDelivery = DeliveryTier::create([
                'name' => 'Same Day Rush',
                'lead_time_hours' => 8,
                'price_multiplier' => 2.5,
                'is_active' => true
            ]);

            $standardData = [
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 2,
                'height_value' => 2,
                'width_unit' => 'ft',
                'quantity' => 1,
                'finishing_ids' => []
            ];

            $rushData = array_merge($standardData, [
                'delivery_tier_id' => $rushDelivery->id
            ]);

            $standardResponse = $this->postJson('/api/banner/calculate-pricing', $standardData);
            $rushResponse = $this->postJson('/api/banner/calculate-pricing', $rushData);
            
            $standardPricing = $standardResponse->json('pricing');
            $rushPricing = $rushResponse->json('pricing');

            expect($rushPricing['grand_total'])->toBeGreaterThan($standardPricing['grand_total']);
            expect($rushPricing['delivery']['tier'])->toBe('Same Day Rush');
            expect($rushPricing['delivery']['multiplier'])->toBe(2.5);
        });
    });

    describe('Error Handling', function () {
        it('handles invalid material ID gracefully', function () {
            $data = [
                'material_id' => 999,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 2,
                'height_value' => 2,
                'width_unit' => 'ft',
                'quantity' => 1
            ];

            $response = $this->postJson('/api/banner/calculate-pricing', $data);
            
            $response->assertStatus(500);
            $response->assertJson([
                'success' => false,
                'message' => expect()->stringContaining('Error calculating pricing')
            ]);
        });

        it('handles missing required models gracefully', function () {
            $this->material->delete();
            
            $data = [
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 2,
                'height_value' => 2,
                'width_unit' => 'ft',
                'quantity' => 1
            ];

            $response = $this->postJson('/api/banner/calculate-pricing', $data);
            
            $response->assertStatus(500);
        });
    });

    describe('Edge Cases', function () {
        it('handles minimum dimension values', function () {
            $data = [
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 0.1,
                'height_value' => 0.1,
                'width_unit' => 'ft',
                'quantity' => 1
            ];

            $response = $this->postJson('/api/banner/calculate-pricing', $data);
            
            $response->assertStatus(200);
            expect($response->json('pricing.sqft'))->toBeGreaterThan(0);
        });

        it('handles maximum dimension values', function () {
            $data = [
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 200,
                'height_value' => 200,
                'width_unit' => 'ft',
                'quantity' => 1
            ];

            $response = $this->postJson('/api/banner/calculate-pricing', $data);
            
            $response->assertStatus(200);
            expect($response->json('pricing.sqft'))->toBe(40000.0);
        });

        it('handles large quantities correctly', function () {
            $data = [
                'material_id' => $this->material->id,
                'technology_id' => $this->technology->id,
                'delivery_tier_id' => $this->deliveryTier->id,
                'width_value' => 2,
                'height_value' => 2,
                'width_unit' => 'ft',
                'quantity' => 100
            ];

            $response = $this->postJson('/api/banner/calculate-pricing', $data);
            
            $response->assertStatus(200);
            expect($response->json('pricing.quantity'))->toBe(100);
            expect($response->json('pricing.sqft'))->toBe(400.0); // 4 * 100
        });
    });
});