<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'order_item_id',
        'description',
        'quantity',
        'unit_price',
        'total'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total' => 'decimal:2'
    ];

    // Relationships
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    // Accessors
    public function getFormattedUnitPriceAttribute(): string
    {
        return 'RM ' . number_format($this->unit_price, 2);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'RM ' . number_format($this->total, 2);
    }

    // Actions
    public function calculateTotal(): void
    {
        $total = $this->quantity * $this->unit_price;
        $this->update(['total' => $total]);
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($item) {
            if ($item->isDirty(['quantity', 'unit_price'])) {
                $item->total = $item->quantity * $item->unit_price;
            }
        });

        static::saved(function ($item) {
            // Recalculate invoice totals when item changes
            $item->invoice->calculateTotals();
        });

        static::deleted(function ($item) {
            // Recalculate invoice totals when item is deleted
            $item->invoice->calculateTotals();
        });
    }
}