<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class FinishingOption extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'code',
        'description',
        'charge_type',
        'unit_price',
        'active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'active' => 'boolean',
        ];
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'charge_type', 'unit_price', 'active'])
            ->logOnlyDirty();
    }

    // Relationships
    public function orderItemFinishings()
    {
        return $this->hasMany(OrderItemFinishing::class);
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
    public function getChargeTypeDisplayAttribute(): string
    {
        return match($this->charge_type) {
            'perimeter' => 'Per Perimeter',
            'unit' => 'Per Unit',
            'flat' => 'Flat Rate',
            default => ucfirst($this->charge_type)
        };
    }

    public function getFormattedPriceAttribute(): string
    {
        $price = 'RM ' . number_format($this->unit_price, 2);
        
        return match($this->charge_type) {
            'perimeter' => $price . '/ft perimeter',
            'unit' => $price . '/unit',
            'flat' => $price . ' flat',
            default => $price
        };
    }

    // Helper methods
    public function calculatePrice(float $width, float $height, int $quantity = 1): float
    {
        switch ($this->charge_type) {
            case 'perimeter':
                $perimeter = 2 * ($width + $height) / 12; // Convert inches to feet
                return $perimeter * $this->unit_price * $quantity;
                
            case 'unit':
                return $this->unit_price * $quantity;
                
            case 'flat':
                return $this->unit_price;
                
            default:
                return 0.0;
        }
    }
}