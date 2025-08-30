<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'status',
        'subtotal',
        'tax',
        'total',
        'service_level_id',
        'notes',
        'customer_info',
        'confirmed_at',
        'collected_at',
        'paid_at',
        'due_date',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'customer_info' => 'array',
            'confirmed_at' => 'datetime',
            'collected_at' => 'datetime',
            'paid_at' => 'datetime',
            'due_date' => 'datetime',
        ];
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function serviceLevel()
    {
        return $this->belongsTo(ServiceLevel::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function artworks()
    {
        return $this->hasMany(Artwork::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['cancelled']);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->whereIn('status', ['delivered', 'collected']);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    // Accessors
    public function getStatusNameAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Draft',
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'artwork_uploaded' => 'Artwork Uploaded',
            'artwork_reviewing' => 'Artwork Under Review',
            'artwork_approved' => 'Artwork Approved',
            'production' => 'In Production',
            'ready' => 'Ready for Collection',
            'collected' => 'Collected',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft' => 'gray',
            'pending' => 'yellow',
            'confirmed' => 'blue',
            'artwork_uploaded' => 'indigo',
            'artwork_reviewing' => 'purple',
            'artwork_approved' => 'green',
            'production' => 'orange',
            'ready' => 'cyan',
            'collected' => 'green',
            'delivered' => 'green',
            'cancelled' => 'red',
            default => 'gray'
        };
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'RM ' . number_format($this->total, 2);
    }

    // Helper methods
    public function generateOrderNumber(): string
    {
        $prefix = 'PB' . date('Y');
        $lastOrder = self::where('order_number', 'LIKE', $prefix . '%')
            ->orderBy('order_number', 'desc')
            ->first();
        
        if ($lastOrder) {
            $lastNumber = (int) substr($lastOrder->order_number, -6);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . str_pad($newNumber, 6, '0', STR_PAD_LEFT);
    }

    public function calculateTotals()
    {
        $subtotal = $this->orderItems->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });
        
        $tax = $subtotal * 0.06; // 6% SST
        $total = $subtotal + $tax;
        
        $this->update([
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
        ]);
        
        return $this;
    }

    public function canBeCancelled(): bool
    {
        return !in_array($this->status, ['delivered', 'collected', 'cancelled']);
    }

    public function isCompleted(): bool
    {
        return in_array($this->status, ['delivered', 'collected']);
    }

    public function isPending(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = $order->generateOrderNumber();
            }
        });
    }
}