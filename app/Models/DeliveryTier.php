<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class DeliveryTier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'lead_time_hours',
        'pricing_type',
        'price_multiplier',
        'flat_fee',
        'description',
        'icon',
        'active'
    ];

    protected $casts = [
        'lead_time_hours' => 'integer',
        'price_multiplier' => 'decimal:2',
        'flat_fee' => 'decimal:2',
        'active' => 'boolean'
    ];

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function bannerOrders()
    {
        return $this->hasMany(BannerOrder::class, 'delivery_tier_id');
    }

    public function calculateDeliveryCost($subtotal)
    {
        return match($this->pricing_type) {
            'multiplier' => $subtotal * $this->price_multiplier - $subtotal,
            'flat_fee' => $this->flat_fee,
            default => 0
        };
    }

    public function getEstimatedDeliveryAttribute()
    {
        return Carbon::now()->addHours($this->lead_time_hours);
    }
}
