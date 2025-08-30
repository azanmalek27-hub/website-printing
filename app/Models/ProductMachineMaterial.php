<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductMachineMaterial extends Model
{
    use HasFactory;

    protected $table = 'product_machine_material';

    protected $fillable = [
        'product_id',
        'machine_id',
        'material_id',
        'override_price_per_sqft',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'override_price_per_sqft' => 'decimal:2',
            'active' => 'boolean',
        ];
    }

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeForProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeForMachine($query, int $machineId)
    {
        return $query->where('machine_id', $machineId);
    }

    public function scopeForMaterial($query, int $materialId)
    {
        return $query->where('material_id', $materialId);
    }

    // Helper methods
    public function getEffectivePrice(): float
    {
        return $this->override_price_per_sqft ?? $this->product->base_price_per_sqft;
    }

    public function hasOverridePrice(): bool
    {
        return !is_null($this->override_price_per_sqft);
    }

    public function getCombinationName(): string
    {
        return "{$this->product->name} - {$this->machine->name} - {$this->material->name}";
    }
}