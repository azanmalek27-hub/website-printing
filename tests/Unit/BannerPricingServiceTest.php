<?php

use App\Services\BannerPricingService;
use App\Services\UnitConverter;
use App\Models\Material;
use App\Models\PrintingTechnology;
use App\Models\Finishing;
use App\Models\DeliveryTier;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->unitConverter = new UnitConverter();
    $this->pricingService = new BannerPricingService($this->unitConverter);
});

describe('BannerPricingService', function () {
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

    it('calculates base pricing correctly', function () {
        $config = [
            'material_id' => $this->material->id,
            'technology_id' => $this->technology->id,
            'delivery_tier_id' => $this->deliveryTier->id,
            'width_value' => 3,
            'height_value' => 2,
            'width_unit' => 'ft',
            'quantity' => 1,
            'finishing_ids' => []
        ];

        $pricing = $this->pricingService->calculatePricing($config);

        expect($pricing)->toHaveKeys([
            'sqft', 'perimeter_ft', 'quantity',
            'base_material', 'technology_multiplier', 'after_technology',
            'finishings', 'delivery', 'subtotal', 'sst_rate', 'sst_amount', 'grand_total'
        ]);

        expect($pricing['sqft'])->toBe(6.0);
        expect($pricing['perimeter_ft'])->toBe(10.0);
        expect($pricing['quantity'])->toBe(1);
        expect($pricing['technology_multiplier'])->toBe(1.0);
    });

    it('calculates material cost with multiplier correctly', function () {
        $config = [
            'material_id' => $this->material->id,
            'technology_id' => $this->technology->id,
            'delivery_tier_id' => $this->deliveryTier->id,
            'width_value' => 2,
            'height_value' => 2,
            'width_unit' => 'ft',
            'quantity' => 1,
            'finishing_ids' => []
        ];

        $pricing = $this->pricingService->calculatePricing($config);
        
        // 4 sqft * 2.50 base rate * 1.2 material multiplier = 12.00
        expect($pricing['base_material'])->toBe(12.0);
    });

    it('applies technology multiplier correctly', function () {
        // Create UV technology with higher multiplier
        $uvTech = PrintingTechnology::create([
            'name' => 'UV Printing',
            'dpi_range' => '1440-2880',
            'price_multiplier' => 1.15,
            'is_weatherproof' => true,
            'is_active' => true
        ]);

        $config = [
            'material_id' => $this->material->id,
            'technology_id' => $uvTech->id,
            'delivery_tier_id' => $this->deliveryTier->id,
            'width_value' => 2,
            'height_value' => 2,
            'width_unit' => 'ft',
            'quantity' => 1,
            'finishing_ids' => []
        ];

        $pricing = $this->pricingService->calculatePricing($config);
        
        // Base: 4 sqft * 2.50 * 1.2 = 12.00
        // After tech: 12.00 * 1.15 = 13.80
        expect($pricing['base_material'])->toBe(12.0);
        expect($pricing['technology_multiplier'])->toBe(1.15);
        expect($pricing['after_technology'])->toBe(13.8);
    });

    it('calculates finishing costs correctly for perimeter pricing', function () {
        $config = [
            'material_id' => $this->material->id,
            'technology_id' => $this->technology->id,
            'delivery_tier_id' => $this->deliveryTier->id,
            'width_value' => 3,
            'height_value' => 2,
            'width_unit' => 'ft',
            'quantity' => 1,
            'finishing_ids' => [$this->finishing->id]
        ];

        $pricing = $this->pricingService->calculatePricing($config);
        
        // Perimeter: (3+2)*2 = 10ft * 0.5 = 5.00
        expect($pricing['finishings'])->toHaveCount(1);
        expect($pricing['finishings'][0]['cost'])->toBe(5.0);
    });

    it('calculates finishing costs correctly for sqft pricing', function () {
        $sqftFinishing = Finishing::create([
            'name' => 'UV Coating',
            'price_type' => 'per_sqft',
            'price_value' => 2.0,
            'is_active' => true
        ]);

        $config = [
            'material_id' => $this->material->id,
            'technology_id' => $this->technology->id,
            'delivery_tier_id' => $this->deliveryTier->id,
            'width_value' => 3,
            'height_value' => 2,
            'width_unit' => 'ft',
            'quantity' => 1,
            'finishing_ids' => [$sqftFinishing->id]
        ];

        $pricing = $this->pricingService->calculatePricing($config);
        
        // 6 sqft * 2.0 = 12.00
        expect($pricing['finishings'][0]['cost'])->toBe(12.0);
    });

    it('calculates finishing costs correctly for flat pricing', function () {
        $flatFinishing = Finishing::create([
            'name' => 'Design Service',
            'price_type' => 'flat',
            'price_value' => 25.0,
            'is_active' => true
        ]);

        $config = [
            'material_id' => $this->material->id,
            'technology_id' => $this->technology->id,
            'delivery_tier_id' => $this->deliveryTier->id,
            'width_value' => 3,
            'height_value' => 2,
            'width_unit' => 'ft',
            'quantity' => 1,
            'finishing_ids' => [$flatFinishing->id]
        ];

        $pricing = $this->pricingService->calculatePricing($config);
        
        expect($pricing['finishings'][0]['cost'])->toBe(25.0);
    });

    it('applies delivery tier pricing correctly', function () {
        $rushDelivery = DeliveryTier::create([
            'name' => 'Same Day Rush',
            'lead_time_hours' => 8,
            'price_multiplier' => 2.5,
            'is_active' => true
        ]);

        $config = [
            'material_id' => $this->material->id,
            'technology_id' => $this->technology->id,
            'delivery_tier_id' => $rushDelivery->id,
            'width_value' => 2,
            'height_value' => 2,
            'width_unit' => 'ft',
            'quantity' => 1,
            'finishing_ids' => []
        ];

        $pricing = $this->pricingService->calculatePricing($config);
        
        expect($pricing['delivery']['tier'])->toBe('Same Day Rush');
        expect($pricing['delivery']['multiplier'])->toBe(2.5);
        expect($pricing['delivery']['cost_added'])->toBeGreaterThan(0);
    });

    it('calculates SST correctly', function () {
        $config = [
            'material_id' => $this->material->id,
            'technology_id' => $this->technology->id,
            'delivery_tier_id' => $this->deliveryTier->id,
            'width_value' => 2,
            'height_value' => 2,
            'width_unit' => 'ft',
            'quantity' => 1,
            'finishing_ids' => []
        ];

        $pricing = $this->pricingService->calculatePricing($config);
        
        expect($pricing['sst_rate'])->toBe(0.06);
        expect($pricing['sst_amount'])->toBe(round($pricing['subtotal'] * 0.06, 2));
        expect($pricing['grand_total'])->toBe(round($pricing['subtotal'] + $pricing['sst_amount'], 2));
    });

    it('handles multiple quantities correctly', function () {
        $config = [
            'material_id' => $this->material->id,
            'technology_id' => $this->technology->id,
            'delivery_tier_id' => $this->deliveryTier->id,
            'width_value' => 2,
            'height_value' => 2,
            'width_unit' => 'ft',
            'quantity' => 3,
            'finishing_ids' => []
        ];

        $pricing = $this->pricingService->calculatePricing($config);
        
        expect($pricing['quantity'])->toBe(3);
        expect($pricing['sqft'])->toBe(12.0); // 4 sqft * 3 quantity
    });

    it('handles multiple finishings correctly', function () {
        $sqftFinishing = Finishing::create([
            'name' => 'UV Coating',
            'price_type' => 'per_sqft',
            'price_value' => 1.5,
            'is_active' => true
        ]);

        $config = [
            'material_id' => $this->material->id,
            'technology_id' => $this->technology->id,
            'delivery_tier_id' => $this->deliveryTier->id,
            'width_value' => 2,
            'height_value' => 2,
            'width_unit' => 'ft',
            'quantity' => 1,
            'finishing_ids' => [$this->finishing->id, $sqftFinishing->id]
        ];

        $pricing = $this->pricingService->calculatePricing($config);
        
        expect($pricing['finishings'])->toHaveCount(2);
        
        // Eyelet: 8ft perimeter * 0.5 = 4.0
        expect($pricing['finishings'][0]['cost'])->toBe(4.0);
        
        // UV Coating: 4 sqft * 1.5 = 6.0
        expect($pricing['finishings'][1]['cost'])->toBe(6.0);
    });

    it('throws exception for invalid material', function () {
        $config = [
            'material_id' => 999,
            'technology_id' => $this->technology->id,
            'delivery_tier_id' => $this->deliveryTier->id,
            'width_value' => 2,
            'height_value' => 2,
            'width_unit' => 'ft',
            'quantity' => 1,
            'finishing_ids' => []
        ];

        expect(fn() => $this->pricingService->calculatePricing($config))
            ->toThrow(Exception::class);
    });

    it('throws exception for invalid technology', function () {
        $config = [
            'material_id' => $this->material->id,
            'technology_id' => 999,
            'delivery_tier_id' => $this->deliveryTier->id,
            'width_value' => 2,
            'height_value' => 2,
            'width_unit' => 'ft',
            'quantity' => 1,
            'finishing_ids' => []
        ];

        expect(fn() => $this->pricingService->calculatePricing($config))
            ->toThrow(Exception::class);
    });
});