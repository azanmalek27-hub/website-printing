<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Material extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'code',
        'gsm',
        'description',
        'price_multiplier',
        'image',
        'active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_multiplier' => 'decimal:2',
            'active' => 'boolean',
            'gsm' => 'integer',
        ];
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'gsm', 'price_multiplier', 'active'])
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
            ->withPivot('machine_id', 'override_price_per_sqft', 'active')
            ->wherePivot('active', true);
    }

    public function machines()
    {
        return $this->belongsToMany(Machine::class, 'product_machine_material')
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
    public function getFormattedGsmAttribute(): string
    {
        return $this->gsm ? $this->gsm . 'gsm' : '';
    }

    public function getFullNameAttribute(): string
    {
        $name = $this->name;
        if ($this->gsm) {
            $name .= ' ' . $this->gsm . 'gsm';
        }
        return $name;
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
    public function isCompatibleWith(int $productId, int $machineId = null): bool
    {
        $query = $this->productMachineMaterials()
            ->where('product_id', $productId)
            ->where('active', true);

        if ($machineId) {
            $query->where('machine_id', $machineId);
        }

        return $query->exists();
    }

    public function getCompatibleMachines(int $productId): \Illuminate\Database\Eloquent\Collection
    {
        return Machine::whereHas('productMachineMaterials', function($query) use ($productId) {
            $query->where('product_id', $productId)
                  ->where('material_id', $this->id)
                  ->where('active', true);
        })->active()->orderBySort()->get();
    }
}