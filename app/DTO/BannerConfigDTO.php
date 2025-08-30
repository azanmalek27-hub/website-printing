<?php

namespace App\DTO;

class BannerConfigDTO
{
    public function __construct(
        public int $product_id,
        public int $machine_id,
        public int $material_id,
        public int $width_inch,
        public int $height_inch,
        public int $quantity,
        public array $finishing_options = [],
        public int $service_level_id = 1,
        public ?string $remarks = null,
        public ?string $user_tier = 'normal'
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            product_id: $data['product_id'],
            machine_id: $data['machine_id'], 
            material_id: $data['material_id'],
            width_inch: $data['width_inch'],
            height_inch: $data['height_inch'],
            quantity: $data['quantity'] ?? 1,
            finishing_options: $data['finishing_options'] ?? [],
            service_level_id: $data['service_level_id'] ?? 1,
            remarks: $data['remarks'] ?? null,
            user_tier: $data['user_tier'] ?? 'normal'
        );
    }

    public function getSqft(): float
    {
        $sqft = ($this->width_inch / 12) * ($this->height_inch / 12);
        return max(1.0, ceil($sqft * 100) / 100); // Min 1.0 sqft, rounded to 2 decimal places
    }

    public function toArray(): array
    {
        return [
            'product_id' => $this->product_id,
            'machine_id' => $this->machine_id,
            'material_id' => $this->material_id,
            'width_inch' => $this->width_inch,
            'height_inch' => $this->height_inch,
            'quantity' => $this->quantity,
            'finishing_options' => $this->finishing_options,
            'service_level_id' => $this->service_level_id,
            'remarks' => $this->remarks,
            'user_tier' => $this->user_tier,
            'sqft' => $this->getSqft(),
        ];
    }
}