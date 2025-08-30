<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Machine extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'code',
        'dpi',
        'description',
        'price_multiplier',
        'active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_multiplier' => 'decimal:2',
            'active' => 'boolean',
            'dpi' => 'integer',
        ];
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'dpi', 'price_multiplier', 'active'])
            ->logOnlyDirty();
    }

    // Relationships
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_machine_material')
            ->withPivot('material_id', 'override_price_per_sqft', 'active')
            ->wherePivot('active', true);
    }

    public function materials()
    {
        return $this->belongsToMany(Material::class, 'product_machine_material')
            ->withPivot('product_id', 'override_price_per_sqft', 'active')
            ->wherePivot('active', true);
    }

    public function productMachineMaterials()
    {
        return $this->hasMany(ProductMachineMaterial::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeOrderBySort($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // Accessors
    public function getFormattedDpiAttribute(): string
    {
        return number_format($this->dpi) . ' DPI';
    }

    public function getMultiplierDisplayAttribute(): string
    {
        $percent = ($this->price_multiplier - 1) * 100;
        if ($percent > 0) {
            return '+' . number_format($percent, 1) . '%';
        } elseif ($percent < 0) {
            return number_format($percent, 1) . '%';
        }
        return 'Standard';
    }

    // Helper methods
    public function isCompatibleWith(int $productId, int $materialId = null): bool
    {
        $query = $this->productMachineMaterials()
            ->where('product_id', $productId)
            ->where('active', true);

        if ($materialId) {
            $query->where('material_id', $materialId);
        }

        return $query->exists();
    }

    public function getCompatibleMaterials(int $productId): \Illuminate\Database\Eloquent\Collection
    {
        return Material::whereHas('productMachineMaterials', function($query) use ($productId) {
            $query->where('product_id', $productId)
                  ->where('machine_id', $this->id)
                  ->where('active', true);
        })->active()->orderBySort()->get();
    }
}