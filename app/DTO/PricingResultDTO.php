<?php

namespace App\DTO;

class PricingResultDTO
{
    public function __construct(
        public float $base_price_per_sqft,
        public float $sqft,
        public float $base_subtotal,
        public float $finishing_total,
        public float $line_subtotal,
        public float $tier_discount_amount,
        public float $service_surcharge_amount,
        public float $tax_amount,
        public float $final_total,
        public int $quantity,
        public array $breakdown = []
    ) {}

    public function toArray(): array
    {
        return [
            'base_price_per_sqft' => round($this->base_price_per_sqft, 2),
            'sqft' => round($this->sqft, 2),
            'base_subtotal' => round($this->base_subtotal, 2),
            'finishing_total' => round($this->finishing_total, 2),
            'line_subtotal' => round($this->line_subtotal, 2),
            'tier_discount_amount' => round($this->tier_discount_amount, 2),
            'service_surcharge_amount' => round($this->service_surcharge_amount, 2),
            'tax_amount' => round($this->tax_amount, 2),
            'final_total' => round($this->final_total, 2),
            'quantity' => $this->quantity,
            'breakdown' => $this->breakdown
        ];
    }

    public function getPricePerUnit(): float
    {
        return $this->quantity > 0 ? $this->final_total / $this->quantity : 0;
    }
}