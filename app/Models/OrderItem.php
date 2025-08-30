<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'machine_id',
        'material_id',
        'width_inch',
        'height_inch',
        'sqft',
        'quantity',
        'unit_price',
        'finishing_total',
        'line_total',
        'remarks',
        'artwork_status',
        'artwork_notes',
    ];

    protected function casts(): array
    {
        return [
            'sqft' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'finishing_total' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function machine()
    {
        return $this->belongsTo(Machine::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function artworkFiles()
    {
        return $this->hasMany(ArtworkFile::class);
    }

    // Accessors
    public function getFormattedLineTotalAttribute(): string
    {
        return 'RM ' . number_format($this->line_total, 2);
    }

    public function getFormattedUnitPriceAttribute(): string
    {
        return 'RM ' . number_format($this->unit_price, 2);
    }

    public function getDimensionsAttribute(): string
    {
        return $this->width_inch . '"×' . $this->height_inch . '"';
    }

    public function getArtworkStatusNameAttribute(): string
    {
        return match($this->artwork_status) {
            'pending' => 'Pending Upload',
            'uploaded' => 'Uploaded',
            'reviewing' => 'Under Review',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'revision_requested' => 'Revision Requested',
            default => ucfirst($this->artwork_status)
        };
    }

    public function getArtworkStatusColorAttribute(): string
    {
        return match($this->artwork_status) {
            'pending' => 'gray',
            'uploaded' => 'blue',
            'reviewing' => 'yellow',
            'approved' => 'green',
            'rejected' => 'red',
            'revision_requested' => 'orange',
            default => 'gray'
        };
    }

    // Helper methods
    public function calculateLineTotal()
    {
        $total = ($this->quantity * $this->unit_price * $this->sqft) + $this->finishing_total;
        
        $this->update(['line_total' => $total]);
        
        return $this;
    }

    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($orderItem) {
            if ($orderItem->isDirty(['quantity', 'unit_price', 'sqft', 'finishing_total'])) {
                $orderItem->line_total = ($orderItem->quantity * $orderItem->unit_price * $orderItem->sqft) + $orderItem->finishing_total;
            }
        });
    }
}