<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ServiceLevel extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'code',
        'description',
        'surcharge_percent',
        'lead_time_days',
        'active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'surcharge_percent' => 'decimal:2',
            'active' => 'boolean',
            'lead_time_days' => 'integer',
        ];
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'surcharge_percent', 'lead_time_days', 'active'])
            ->logOnlyDirty();
    }

    // Relationships
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeOrderBySort($query)
    {
        return $query->orderBy('sort_order');
    }

    // Accessors
    public function getSurchargeDisplayAttribute(): string
    {
        if ($this->surcharge_percent > 0) {
            return '+' . number_format($this->surcharge_percent, 1) . '%';
        } elseif ($this->surcharge_percent < 0) {
            return number_format($this->surcharge_percent, 1) . '%';
        }
        return 'Standard';
    }

    public function getLeadTimeDisplayAttribute(): string
    {
        if ($this->lead_time_days === 0) {
            return 'Same Day';
        } elseif ($this->lead_time_days === 1) {
            return '1 Day';
        } else {
            return $this->lead_time_days . ' Days';
        }
    }

    // Helper methods
    public function calculateMultiplier(): float
    {
        return 1 + ($this->surcharge_percent / 100);
    }

    public function calculateDueDate(\DateTime $startDate = null): \DateTime
    {
        $startDate = $startDate ?? new \DateTime();
        
        // Add lead time days (excluding weekends for business days calculation)
        $dueDate = clone $startDate;
        $daysAdded = 0;
        
        while ($daysAdded < $this->lead_time_days) {
            $dueDate->add(new \DateInterval('P1D'));
            
            // Skip weekends for business days
            if ($dueDate->format('N') < 6) { // Monday = 1, Sunday = 7
                $daysAdded++;
            }
        }
        
        return $dueDate;
    }

    public function isRush(): bool
    {
        return $this->lead_time_days <= 1;
    }

    public function isDiscount(): bool
    {
        return $this->surcharge_percent < 0;
    }
}