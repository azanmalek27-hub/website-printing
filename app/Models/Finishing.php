<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Finishing extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'pricing_type',
        'price',
        'notes',
        'description',
        'icon',
        'active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'active' => 'boolean'
    ];

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function bannerOrders()
    {
        return $this->belongsToMany(BannerOrder::class, 'banner_order_finishings')
                    ->withPivot('qty', 'price_each', 'total')
                    ->withTimestamps();
    }

    public function calculateCost($sqft, $perimeter)
    {
        return match($this->pricing_type) {
            'per_sqft' => $this->price * $sqft,
            'perimeter_per_ft' => $this->price * $perimeter,
            'flat' => $this->price,
            default => 0
        };
    }
}
