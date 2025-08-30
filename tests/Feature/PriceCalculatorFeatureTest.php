<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Material;
use App\Models\Machine;
use App\Models\PriceRule;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PriceCalculatorFeatureTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;
    private Material $material;
    private Machine $machine;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setupTestData();
    }

    private function setupTestData(): void
    {
        $this->product = Product::factory()->create([
            'name' => 'Test Banner',
            'type' => 'banner',
            'base_price_per_sqft' => 12.00,
            'active' => true
        ]);

        $this->material = Material::factory()->create([
            'name' => 'Vinyl Premium',
            'price_multiplier' => 1.25,
            'active' => true
        ]);

        $this->machine = Machine::factory()->create([
            'name' => 'Digital Printer',
            'active' => true
        ]);

        // Link product-machine-material
        \App\Models\ProductMachineMaterial::create([
            'product_id' => $this->product->id,
            'machine_id' => $this->machine->id,
            'material_id' => $this->material->id,
            'active' => true
        ]);
    }

    /** @test */
    public function api_calculator_returns_successful_price_calculation()
    {
        $response = $this->postJson('/api/calculator/calculate', [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 1
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'currency' => 'MYR',
                        'subtotal' => 225.00, // 5x3x12x1.25
                        'final_price' => 225.00,
                        'sst_amount' => 13.50, // 6% of 225
                        'grand_total' => 238.50
                    ]
                ]);
    }

    /** @test */
    public function api_calculator_validates_required_fields()
    {
        $response = $this->postJson('/api/calculator/calculate', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors([
                    'product_id', 'width', 'height', 'unit', 
                    'material_id', 'machine_id'
                ]);
    }

    /** @test */
    public function api_calculator_handles_unit_conversion_correctly()
    {
        // Test CM to feet conversion
        $response = $this->postJson('/api/calculator/calculate', [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 152.4, // 5 feet in cm
            'height' => 91.44, // 3 feet in cm
            'unit' => 'cm',
            'quantity' => 1
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'dimensions' => [
                            'width_ft' => 5.0,
                            'height_ft' => 3.0,
                            'area_sqft' => 15.0
                        ]
                    ]
                ]);
    }

    /** @test */
    public function api_calculator_applies_quantity_multiplier()
    {
        $response = $this->postJson('/api/calculator/calculate', [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 3
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'subtotal' => 675.00, // 225 x 3
                        'grand_total' => 715.50 // including SST
                    ]
                ]);
    }

    /** @test */
    public function api_calculator_applies_tier_discount_for_authenticated_users()
    {
        $user = User::factory()->create(['customer_tier' => 'gold']);
        
        $response = $this->actingAs($user)
                        ->postJson('/api/calculator/calculate', [
                            'product_id' => $this->product->id,
                            'material_id' => $this->material->id,
                            'machine_id' => $this->machine->id,
                            'width' => 5.0,
                            'height' => 3.0,
                            'unit' => 'ft',
                            'quantity' => 1
                        ]);

        $response->assertStatus(200)
                ->assertJsonPath('data.discounts.total', 33.75) // 15% gold tier discount
                ->assertJsonPath('data.final_price', 191.25);
    }

    /** @test */
    public function api_calculator_handles_price_rules()
    {
        // Create bulk discount rule
        PriceRule::create([
            'name' => 'Bulk 10%',
            'rule_type' => 'bulk',
            'config' => ['min_quantity' => 2],
            'discount_percent' => 10.0,
            'active' => true,
            'valid_from' => now()->subDay(),
            'valid_until' => now()->addMonth()
        ]);

        $response = $this->postJson('/api/calculator/calculate', [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 5
        ]);

        $response->assertStatus(200)
                ->assertJsonPath('data.subtotal', 1125.00) // 225 x 5
                ->assertJsonPath('data.discounts.total', 112.50); // 10% discount
    }

    /** @test */
    public function api_calculator_options_returns_compatible_materials()
    {
        $response = $this->getJson('/api/calculator/options?product_id=' . $this->product->id);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'materials' => [
                            [
                                'id' => $this->material->id,
                                'name' => $this->material->name
                            ]
                        ]
                    ]
                ]);
    }

    /** @test */
    public function api_calculator_converts_units_correctly()
    {
        $response = $this->postJson('/api/calculator/convert-units', [
            'width' => 60,
            'height' => 36,
            'from_unit' => 'inches',
            'to_unit' => 'ft'
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'width' => 5.0,
                        'height' => 3.0,
                        'area_sqft' => 15.0,
                        'unit' => 'ft'
                    ]
                ]);
    }

    /** @test */
    public function api_calculator_returns_preset_sizes()
    {
        $response = $this->getJson('/api/calculator/presets');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'banner' => [
                            '*' => ['name', 'width', 'height', 'unit']
                        ]
                    ]
                ]);
    }

    /** @test */
    public function calculator_component_loads_on_product_page()
    {
        $response = $this->get('/products/' . $this->product->slug);

        $response->assertStatus(200)
                ->assertSee('price-calculator')
                ->assertSee('Kalkulator Harga Printing');
    }

    /** @test */
    public function calculator_handles_service_level_pricing()
    {
        $serviceLevel = \App\Models\ServiceLevel::create([
            'name' => 'Express',
            'price_multiplier' => 1.5,
            'active' => true
        ]);

        $response = $this->postJson('/api/calculator/calculate', [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 1,
            'service_level_id' => $serviceLevel->id
        ]);

        $response->assertStatus(200)
                ->assertJsonPath('data.subtotal', 337.50); // 225 x 1.5
    }

    /** @test */
    public function calculator_applies_finishing_options()
    {
        $finishing = \App\Models\FinishingOption::create([
            'name' => 'Lamination',
            'price' => 2.0,
            'price_type' => 'per_sqft',
            'active' => true
        ]);

        $response = $this->postJson('/api/calculator/calculate', [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 1,
            'finishing_options' => [$finishing->id]
        ]);

        $response->assertStatus(200)
                ->assertJsonPath('data.subtotal', 255.00); // 225 + (2 x 15)
    }

    /** @test */
    public function calculator_validates_maximum_quantity()
    {
        $response = $this->postJson('/api/calculator/calculate', [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 15000 // Exceeds max limit
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['quantity']);
    }

    /** @test */
    public function calculator_handles_minimum_dimensions()
    {
        $response = $this->postJson('/api/calculator/calculate', [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 0,
            'height' => 0,
            'unit' => 'ft',
            'quantity' => 1
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['width', 'height']);
    }

    /** @test */
    public function calculator_returns_formatted_currency_strings()
    {
        $response = $this->postJson('/api/calculator/calculate', [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 1
        ]);

        $response->assertStatus(200)
                ->assertJsonPath('data.formatted_total', 'RM 238.50')
                ->assertJsonPath('data.currency', 'MYR');
    }

    /** @test */
    public function calculator_caches_responses_correctly()
    {
        $payload = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 1
        ];

        // First request
        $start1 = microtime(true);
        $response1 = $this->postJson('/api/calculator/calculate', $payload);
        $time1 = microtime(true) - $start1;

        // Second request (should be cached)
        $start2 = microtime(true);
        $response2 = $this->postJson('/api/calculator/calculate', $payload);
        $time2 = microtime(true) - $start2;

        $response1->assertStatus(200);
        $response2->assertStatus(200);
        
        // Cached request should be faster
        $this->assertLessThan($time1, $time2);
    }
}