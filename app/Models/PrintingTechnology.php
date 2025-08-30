<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PrintingTechnology extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'dpi_range',
        'weatherproof',
        'speed_factor',
        'price_multiplier',
        'description',
        'icon',
        'active'
    ];

    protected $casts = [
        'weatherproof' => 'boolean',
        'speed_factor' => 'decimal:2',
        'price_multiplier' => 'decimal:2',
        'active' => 'boolean'
    ];

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function bannerOrders()
    {
        return $this->hasMany(BannerOrder::class, 'technology_id');
    }
}
