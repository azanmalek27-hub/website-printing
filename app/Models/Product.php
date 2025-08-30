<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'description', 
        'type',
        'base_price_per_sqft',
        'image',
        'specifications',
        'artwork_guidelines',
        'active',
        'sort_order',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'features',
        'applications',
        'pricing_tiers',
        'additional_content',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'base_price_per_sqft' => 'decimal:2',
            'active' => 'boolean',
            'is_active' => 'boolean',
            'specifications' => 'json',
            'features' => 'json',
            'applications' => 'json',
            'pricing_tiers' => 'json',
        ];
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'type', 'base_price_per_sqft', 'active'])
            ->logOnlyDirty();
    }

    // Relationships
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function machines()
    {
        return $this->belongsToMany(Machine::class, 'product_machine_material')
            ->withPivot('material_id', 'override_price_per_sqft', 'active')
            ->wherePivot('active', true);
    }

    public function materials()
    {
        return $this->belongsToMany(Material::class, 'product_machine_material')
            ->withPivot('machine_id', 'override_price_per_sqft', 'active')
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

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeOrderBySort($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // Route key name for URLs
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Accessors
    public function getTypeNameAttribute(): string
    {
        return match($this->type) {
            'banner' => 'Banner',
            'bunting' => 'Bunting',
            'poster' => 'Poster',
            'sticker' => 'Sticker',
            'backdrop' => 'Backdrop',
            default => ucfirst($this->type)
        };
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'RM ' . number_format($this->base_price_per_sqft, 2);
    }

    // Helper methods
    public function getCompatibleMachines(): \Illuminate\Database\Eloquent\Collection
    {
        return Machine::whereHas('productMachineMaterials', function($query) {
            $query->where('product_id', $this->id)
                  ->where('active', true);
        })->active()->orderBySort()->get();
    }

    public function getCompatibleMaterials(int $machineId = null): \Illuminate\Database\Eloquent\Collection
    {
        $query = Material::whereHas('productMachineMaterials', function($query) use ($machineId) {
            $query->where('product_id', $this->id)
                  ->where('active', true);
            
            if ($machineId) {
                $query->where('machine_id', $machineId);
            }
        });

        return $query->active()->orderBySort()->get();
    }

    public function getSpecificPrice(int $machineId, int $materialId): ?float
    {
        $pmm = ProductMachineMaterial::where('product_id', $this->id)
            ->where('machine_id', $machineId)
            ->where('material_id', $materialId)
            ->where('active', true)
            ->first();

        return $pmm?->override_price_per_sqft ?? $this->base_price_per_sqft;
    }
}