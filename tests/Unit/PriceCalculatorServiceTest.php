<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\PriceCalculatorService;
use App\Models\Product;
use App\Models\Material;
use App\Models\Machine;
use App\Models\PriceRule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

class PriceCalculatorServiceTest extends TestCase
{
    use RefreshDatabase;

    private PriceCalculatorService $calculator;
    private Product $product;
    private Material $material;
    private Machine $machine;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new PriceCalculatorService();
        $this->setupTestData();
    }

    private function setupTestData(): void
    {
        // Create test product
        $this->product = Product::create([
            'slug' => 'banner-standard',
            'name' => 'Standard Banner',
            'description' => 'Test banner product',
            'type' => 'banner',
            'base_price_per_sqft' => 10.00,
            'active' => true,
            'sort_order' => 1
        ]);

        // Create test material
        $this->material = Material::create([
            'name' => 'Vinyl Standard',
            'code' => 'VNL001',
            'gsm' => 440,
            'price_multiplier' => 1.2,
            'active' => true,
            'sort_order' => 1
        ]);

        // Create test machine
        $this->machine = Machine::create([
            'name' => 'Large Format Printer',
            'code' => 'LFP001',
            'type' => 'digital',
            'max_width' => 1600,
            'specifications' => ['resolution' => '1440dpi'],
            'active' => true,
            'sort_order' => 1
        ]);

        // Create product-machine-material relationship
        \App\Models\ProductMachineMaterial::create([
            'product_id' => $this->product->id,
            'machine_id' => $this->machine->id,
            'material_id' => $this->material->id,
            'override_price_per_sqft' => null,
            'active' => true
        ]);
    }

    /** @test */
    public function it_calculates_basic_price_correctly(): void
    {
        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 1
        ];

        $result = $this->calculator->calculatePrice($config);

        // Base calculation: 5ft × 3ft × RM10 × 1.2 (material multiplier) = RM180
        $expectedSubtotal = 5 * 3 * 10 * 1.2; // 180
        $expectedSst = $expectedSubtotal * 0.06; // 10.8
        $expectedTotal = $expectedSubtotal + $expectedSst; // 190.8

        $this->assertEquals(180.00, $result['subtotal']);
        $this->assertEquals(180.00, $result['final_price']);
        $this->assertEquals(10.80, $result['sst_amount']);
        $this->assertEquals(190.80, $result['grand_total']);
        $this->assertEquals('RM 190.80', $result['formatted_total']);
    }

    /** @test */
    public function it_converts_centimeters_to_feet_correctly(): void
    {
        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 152.4, // 5 feet in cm
            'height' => 91.44, // 3 feet in cm
            'unit' => 'cm',
            'quantity' => 1
        ];

        $result = $this->calculator->calculatePrice($config);

        // Should be same as 5x3 ft calculation
        $this->assertEquals(180.00, $result['subtotal']);
        $this->assertEquals(5.0, $result['dimensions']['width_ft']);
        $this->assertEquals(3.0, $result['dimensions']['height_ft']);
        $this->assertEquals(15.0, $result['dimensions']['area_sqft']);
    }

    /** @test */
    public function it_converts_inches_to_feet_correctly(): void
    {
        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 60, // 5 feet in inches
            'height' => 36, // 3 feet in inches
            'unit' => 'inches',
            'quantity' => 1
        ];

        $result = $this->calculator->calculatePrice($config);

        $this->assertEquals(180.00, $result['subtotal']);
        $this->assertEquals(5.0, $result['dimensions']['width_ft']);
        $this->assertEquals(3.0, $result['dimensions']['height_ft']);
    }

    /** @test */
    public function it_applies_quantity_multiplier_correctly(): void
    {
        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 5
        ];

        $result = $this->calculator->calculatePrice($config);

        // Base RM180 × 5 quantity = RM900
        $this->assertEquals(900.00, $result['subtotal']);
        $this->assertEquals(900.00, $result['final_price']);
        $this->assertEquals(54.00, $result['sst_amount']); // 6% of 900
        $this->assertEquals(954.00, $result['grand_total']);
    }

    /** @test */
    public function it_applies_bulk_discount_rule_correctly(): void
    {
        // Create bulk discount rule
        PriceRule::create([
            'name' => 'Bulk Discount 10%',
            'code' => 'BULK10',
            'rule_type' => 'bulk',
            'config' => ['min_quantity' => 3],
            'discount_percent' => 10.0,
            'minimum_amount' => 0,
            'active' => true,
            'valid_from' => now()->subDay(),
            'valid_until' => now()->addMonth()
        ]);

        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 5
        ];

        $result = $this->calculator->calculatePrice($config);

        // Base RM900, discount RM90, final RM810
        $this->assertEquals(900.00, $result['subtotal']);
        $this->assertEquals(90.00, $result['discounts']['total']);
        $this->assertEquals(810.00, $result['final_price']);
        $this->assertCount(1, $result['discounts']['rules']);
        $this->assertEquals('Bulk Discount 10%', $result['discounts']['rules'][0]['name']);
    }

    /** @test */
    public function it_applies_tier_discount_for_authenticated_users(): void
    {
        // Create and authenticate a gold tier user
        $user = User::factory()->create(['customer_tier' => 'gold']);
        $this->actingAs($user);

        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 1
        ];

        $result = $this->calculator->calculatePrice($config);

        // Gold tier = 15% discount on RM180 = RM27
        $this->assertEquals(180.00, $result['subtotal']);
        $this->assertEquals(27.00, $result['discounts']['total']);
        $this->assertEquals(153.00, $result['final_price']);
        $this->assertStringContains('Gold Tier Discount', $result['discounts']['rules'][0]['name']);
    }

    /** @test */
    public function it_handles_service_level_pricing(): void
    {
        // Create service level
        $serviceLevel = \App\Models\ServiceLevel::create([
            'name' => 'Express',
            'description' => 'Next day delivery',
            'price_multiplier' => 1.5,
            'delivery_days' => 1,
            'active' => true,
            'sort_order' => 1
        ]);

        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 1,
            'service_level_id' => $serviceLevel->id
        ];

        $result = $this->calculator->calculatePrice($config);

        // Base RM180 × 1.5 express multiplier = RM270
        $this->assertEquals(270.00, $result['subtotal']);
        $this->assertEquals(270.00, $result['final_price']);
    }

    /** @test */
    public function it_handles_finishing_options(): void
    {
        // Create finishing options
        $finishing1 = \App\Models\FinishingOption::create([
            'name' => 'Lamination',
            'description' => 'Protective lamination',
            'price' => 2.0,
            'price_type' => 'per_sqft',
            'active' => true,
            'sort_order' => 1
        ]);

        $finishing2 = \App\Models\FinishingOption::create([
            'name' => 'Grommets',
            'description' => 'Metal grommets',
            'price' => 15.0,
            'price_type' => 'fixed',
            'active' => true,
            'sort_order' => 2
        ]);

        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 1,
            'finishing_options' => [$finishing1->id, $finishing2->id]
        ];

        $result = $this->calculator->calculatePrice($config);

        // Base RM180 + lamination (2×15sqft = 30) + grommets (15) = RM225
        $this->assertEquals(225.00, $result['subtotal']);
        $this->assertEquals(225.00, $result['final_price']);
    }

    /** @test */
    public function it_validates_configuration_correctly(): void
    {
        // Test missing product_id
        $config = ['width' => 5, 'height' => 3];
        $errors = $this->calculator->validateConfiguration($config);
        $this->assertContains('Invalid product selected.', $errors);

        // Test zero dimensions
        $config = [
            'product_id' => $this->product->id,
            'width' => 0,
            'height' => 3
        ];
        $errors = $this->calculator->validateConfiguration($config);
        $this->assertContains('Width must be greater than 0.', $errors);

        // Test excessive quantity
        $config = [
            'product_id' => $this->product->id,
            'width' => 5,
            'height' => 3,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'quantity' => 15000
        ];
        $errors = $this->calculator->validateConfiguration($config);
        $this->assertContains('Quantity must be between 1 and 10,000.', $errors);

        // Test valid configuration
        $config = [
            'product_id' => $this->product->id,
            'width' => 5,
            'height' => 3,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'quantity' => 1
        ];
        $errors = $this->calculator->validateConfiguration($config);
        $this->assertEmpty($errors);
    }

    /** @test */
    public function it_gets_compatible_options_correctly(): void
    {
        $options = $this->calculator->getCompatibleOptions($this->product->id);

        $this->assertArrayHasKey('machines', $options);
        $this->assertArrayHasKey('materials', $options);
        $this->assertArrayHasKey('service_levels', $options);
        $this->assertArrayHasKey('finishing_options', $options);

        $this->assertCount(1, $options['machines']);
        $this->assertEquals($this->machine->id, $options['machines'][0]->id);
    }

    /** @test */
    public function it_handles_override_pricing_correctly(): void
    {
        // Create override price for specific combination
        \App\Models\ProductMachineMaterial::where('product_id', $this->product->id)
            ->where('machine_id', $this->machine->id)
            ->where('material_id', $this->material->id)
            ->update(['override_price_per_sqft' => 15.00]);

        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 1
        ];

        $result = $this->calculator->calculatePrice($config);

        // Override RM15 × 1.2 material multiplier × 15 sqft = RM270
        $this->assertEquals(270.00, $result['subtotal']);
    }

    /** @test */
    public function it_handles_expired_price_rules(): void
    {
        // Create expired discount rule
        PriceRule::create([
            'name' => 'Expired Discount',
            'code' => 'EXPIRED',
            'rule_type' => 'seasonal',
            'discount_percent' => 20.0,
            'active' => true,
            'valid_from' => now()->subMonth(),
            'valid_until' => now()->subDay()
        ]);

        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 1
        ];

        $result = $this->calculator->calculatePrice($config);

        // Should not apply expired discount
        $this->assertEquals(0.00, $result['discounts']['total']);
        $this->assertEquals(180.00, $result['final_price']);
    }

    /** @test */
    public function it_handles_minimum_amount_price_rules(): void
    {
        // Create discount with minimum amount requirement
        PriceRule::create([
            'name' => 'Big Order Discount',
            'code' => 'BIGORDER',
            'rule_type' => 'seasonal',
            'discount_percent' => 15.0,
            'minimum_amount' => 500.00,
            'active' => true,
            'valid_from' => now()->subDay(),
            'valid_until' => now()->addMonth()
        ]);

        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 1
        ];

        $result = $this->calculator->calculatePrice($config);

        // RM180 is below RM500 minimum, so discount should not apply
        $this->assertEquals(0.00, $result['discounts']['total']);
        $this->assertEquals(180.00, $result['final_price']);
    }

    /** @test */
    public function it_calculates_complex_scenario_correctly(): void
    {
        // Create service level
        $serviceLevel = \App\Models\ServiceLevel::create([
            'name' => 'Express',
            'description' => 'Next day delivery',
            'price_multiplier' => 1.3,
            'delivery_days' => 1,
            'active' => true,
            'sort_order' => 1
        ]);

        // Create finishing option
        $finishing = \App\Models\FinishingOption::create([
            'name' => 'Lamination',
            'description' => 'Protective lamination',
            'price' => 1.5,
            'price_type' => 'per_sqft',
            'active' => true,
            'sort_order' => 1
        ]);

        // Create bulk discount
        PriceRule::create([
            'name' => 'Bulk Discount 8%',
            'code' => 'BULK8',
            'rule_type' => 'bulk',
            'config' => ['min_quantity' => 2],
            'discount_percent' => 8.0,
            'active' => true,
            'valid_from' => now()->subDay(),
            'valid_until' => now()->addMonth()
        ]);

        // Authenticate gold tier user
        $user = User::factory()->create(['customer_tier' => 'gold']);
        $this->actingAs($user);

        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 6.0,
            'height' => 4.0,
            'unit' => 'ft',
            'quantity' => 3,
            'service_level_id' => $serviceLevel->id,
            'finishing_options' => [$finishing->id]
        ];

        $result = $this->calculator->calculatePrice($config);

        // Complex calculation:
        // Base: 6×4×10×1.2 = 288
        // Service level: 288×1.3 = 374.4
        // Finishing: 1.5×24sqft = 36
        // Quantity: (374.4+36)×3 = 1231.2
        // Bulk discount: 1231.2×0.08 = 98.496
        // Gold tier discount: 1231.2×0.15 = 184.68
        // Total discounts: 283.176
        // Final: 1231.2 - 283.176 = 948.024
        // SST: 948.024×0.06 = 56.88144
        // Grand total: 948.024 + 56.88144 = 1004.91

        $this->assertEquals(1231.20, $result['subtotal']);
        $this->assertEquals(283.18, round($result['discounts']['total'], 2));
        $this->assertEquals(948.02, $result['final_price']);
        $this->assertEquals(1004.90, $result['grand_total']);
    }

    /** @test */
    public function it_generates_proper_breakdown(): void
    {
        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 2
        ];

        $result = $this->calculator->calculatePrice($config);

        $breakdown = $result['breakdown'];

        $this->assertEquals('Standard Banner', $breakdown['product_name']);
        $this->assertEquals('Vinyl Standard', $breakdown['material_name']);
        $this->assertEquals('Large Format Printer', $breakdown['machine_name']);
        $this->assertEquals('5 × 3 ft', $breakdown['dimensions_display']);
        $this->assertEquals('15 sq ft', $breakdown['area_display']);
        $this->assertEquals('RM 12.00 per sq ft', $breakdown['base_price_display']);
        $this->assertEquals(2, $breakdown['quantity']);
    }

    /** @test */
    public function it_uses_malaysian_ringgit_currency(): void
    {
        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 5.0,
            'height' => 3.0,
            'unit' => 'ft',
            'quantity' => 1
        ];

        $result = $this->calculator->calculatePrice($config);

        $this->assertEquals('MYR', $result['currency']);
        $this->assertStringStartsWith('RM', $result['formatted_total']);
    }

    /** @test */
    public function it_rounds_prices_correctly(): void
    {
        $config = [
            'product_id' => $this->product->id,
            'material_id' => $this->material->id,
            'machine_id' => $this->machine->id,
            'width' => 3.33,
            'height' => 2.77,
            'unit' => 'ft',
            'quantity' => 1
        ];

        $result = $this->calculator->calculatePrice($config);

        // All monetary values should be rounded to 2 decimal places
        $this->assertEquals(2, strlen(substr(strrchr($result['subtotal'], '.'), 1)));
        $this->assertEquals(2, strlen(substr(strrchr($result['final_price'], '.'), 1)));
        $this->assertEquals(2, strlen(substr(strrchr($result['sst_amount'], '.'), 1)));
        $this->assertEquals(2, strlen(substr(strrchr($result['grand_total'], '.'), 1)));
    }
}