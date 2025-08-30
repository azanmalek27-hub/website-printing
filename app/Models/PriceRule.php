<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class PriceRule extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'code',
        'rule_type',
        'config',
        'discount_percent',
        'discount_amount',
        'minimum_amount',
        'usage_limit',
        'usage_count',
        'valid_from',
        'valid_until',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'config' => 'json',
            'discount_percent' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'minimum_amount' => 'decimal:2',
            'active' => 'boolean',
            'valid_from' => 'datetime',
            'valid_until' => 'datetime',
        ];
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'rule_type', 'discount_percent', 'discount_amount', 'active'])
            ->logOnlyDirty();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeValid($query, \DateTime $date = null)
    {
        $date = $date ?? now();
        
        return $query->where(function($q) use ($date) {
            $q->whereNull('valid_from')->orWhere('valid_from', '<=', $date);
        })->where(function($q) use ($date) {
            $q->whereNull('valid_until')->orWhere('valid_until', '>=', $date);
        });
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('rule_type', $type);
    }

    public function scopeAvailable($query)
    {
        return $query->where(function($q) {
            $q->whereNull('usage_limit')
              ->orWhereRaw('usage_count < usage_limit');
        });
    }

    // Accessors
    public function getDiscountDisplayAttribute(): string
    {
        if ($this->discount_percent) {
            return number_format($this->discount_percent, 1) . '% off';
        } elseif ($this->discount_amount) {
            return 'RM ' . number_format($this->discount_amount, 2) . ' off';
        }
        return 'No discount';
    }

    public function getRuleTypeDisplayAttribute(): string
    {
        return match($this->rule_type) {
            'seasonal' => 'Seasonal Promotion',
            'bulk' => 'Bulk Discount',
            'coupon' => 'Coupon Code',
            'tier' => 'Tier Discount',
            'product_specific' => 'Product Specific',
            default => ucfirst($this->rule_type)
        };
    }

    public function getStatusAttribute(): string
    {
        if (!$this->active) {
            return 'Inactive';
        }

        $now = now();
        
        if ($this->valid_from && $now->lt($this->valid_from)) {
            return 'Scheduled';
        }
        
        if ($this->valid_until && $now->gt($this->valid_until)) {
            return 'Expired';
        }

        if ($this->usage_limit && $this->usage_count >= $this->usage_limit) {
            return 'Limit Reached';
        }

        return 'Active';
    }

    // Helper methods
    public function isValid(\DateTime $date = null): bool
    {
        $date = $date ?? now();
        
        if (!$this->active) {
            return false;
        }

        if ($this->valid_from && $date < $this->valid_from) {
            return false;
        }

        if ($this->valid_until && $date > $this->valid_until) {
            return false;
        }

        if ($this->usage_limit && $this->usage_count >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    public function canApplyTo(float $amount, int $quantity = 1, int $productId = null): bool
    {
        if (!$this->isValid()) {
            return false;
        }

        if ($this->minimum_amount && $amount < $this->minimum_amount) {
            return false;
        }

        // Check rule-specific conditions
        switch ($this->rule_type) {
            case 'bulk':
                $minQty = $this->config['min_quantity'] ?? 1;
                return $quantity >= $minQty;

            case 'product_specific':
                $applicableProducts = $this->config['product_ids'] ?? [];
                return $productId && in_array($productId, $applicableProducts);

            case 'seasonal':
            case 'tier':
            case 'coupon':
                return true;

            default:
                return true;
        }
    }

    public function calculateDiscount(float $amount): float
    {
        if ($this->discount_percent) {
            return $amount * ($this->discount_percent / 100);
        } elseif ($this->discount_amount) {
            return min($this->discount_amount, $amount);
        }

        return 0.0;
    }

    public function incrementUsage(): void
    {
        $this->increment('usage_count');
    }

    public function getRemainingUsage(): ?int
    {
        if (!$this->usage_limit) {
            return null;
        }

        return max(0, $this->usage_limit - $this->usage_count);
    }
}