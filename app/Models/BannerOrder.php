<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BannerOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_slug',
        'material_id',
        'technology_id',
        'width_value',
        'width_unit',
        'height_value',
        'height_unit',
        'sqft_cached',
        'quantity',
        'pricing_breakdown',
        'subtotal',
        'sst',
        'total',
        'delivery_tier_id',
        'additional_request',
        'artwork_id',
        'tc_agreed_at',
        'status'
    ];

    protected $casts = [
        'width_value' => 'decimal:3',
        'height_value' => 'decimal:3',
        'sqft_cached' => 'decimal:3',
        'quantity' => 'integer',
        'pricing_breakdown' => 'array',
        'subtotal' => 'decimal:2',
        'sst' => 'decimal:2',
        'total' => 'decimal:2',
        'tc_agreed_at' => 'datetime'
    ];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function printingTechnology()
    {
        return $this->belongsTo(PrintingTechnology::class, 'technology_id');
    }

    public function deliveryTier()
    {
        return $this->belongsTo(DeliveryTier::class);
    }

    public function artwork()
    {
        return $this->belongsTo(Artwork::class);
    }

    public function finishings()
    {
        return $this->belongsToMany(Finishing::class, 'banner_order_finishings')
                    ->withPivot('qty', 'price_each', 'total')
                    ->withTimestamps();
    }

    public function getDimensionsAttribute()
    {
        return "{$this->width_value} x {$this->height_value} {$this->width_unit}";
    }
}
