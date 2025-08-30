<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'order_id',
        'user_id',
        'status',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'discount_amount',
        'total',
        'due_date',
        'sent_at',
        'paid_at',
        'pdf_path',
        'notes',
        'terms_conditions'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'due_date' => 'date',
        'sent_at' => 'datetime',
        'paid_at' => 'datetime'
    ];

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(InvoicePayment::class);
    }

    // Accessors
    public function getFormattedSubtotalAttribute(): string
    {
        return 'RM ' . number_format($this->subtotal, 2);
    }

    public function getFormattedTaxAmountAttribute(): string
    {
        return 'RM ' . number_format($this->tax_amount, 2);
    }

    public function getFormattedDiscountAmountAttribute(): string
    {
        return 'RM ' . number_format($this->discount_amount, 2);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'RM ' . number_format($this->total, 2);
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'draft' => 'gray',
            'sent' => 'blue',
            'paid' => 'green',
            'overdue' => 'red',
            'cancelled' => 'red',
            default => 'gray'
        };
    }

    public function getStatusNameAttribute(): string
    {
        return match($this->status) {
            'draft' => 'Draft',
            'sent' => 'Sent',
            'paid' => 'Paid',
            'overdue' => 'Overdue',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status)
        };
    }

    public function getDaysOverdueAttribute(): int
    {
        if ($this->status !== 'overdue') {
            return 0;
        }

        return now()->diffInDays($this->due_date, false);
    }

    public function getPaidAmountAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, $this->total - $this->paid_amount);
    }

    public function getFormattedRemainingAmountAttribute(): string
    {
        return 'RM ' . number_format($this->remaining_amount, 2);
    }

    // Status checks
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isSent(): bool
    {
        return $this->status === 'sent';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isOverdue(): bool
    {
        return $this->status === 'overdue';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isPartiallyPaid(): bool
    {
        return $this->paid_amount > 0 && $this->paid_amount < $this->total;
    }

    public function isFullyPaid(): bool
    {
        return $this->paid_amount >= $this->total;
    }

    // Actions
    public function markAsSent(): void
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now()
        ]);
    }

    public function markAsPaid(): void
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => now()
        ]);
    }

    public function markAsOverdue(): void
    {
        $this->update(['status' => 'overdue']);
    }

    public function cancel(): void
    {
        $this->update(['status' => 'cancelled']);
    }

    public function calculateTotals(): void
    {
        $subtotal = $this->items()->sum('total');
        $taxAmount = $subtotal * ($this->tax_rate / 100);
        $total = $subtotal + $taxAmount - $this->discount_amount;

        $this->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total' => max(0, $total)
        ]);
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeDueToday($query)
    {
        return $query->where('due_date', now()->toDateString());
    }

    public function scopeOverdueCheck($query)
    {
        return $query->where('due_date', '<', now()->toDateString())
                     ->whereIn('status', ['sent']);
    }

    // Static methods
    public static function generateInvoiceNumber(): string
    {
        $year = now()->year;
        $month = now()->format('m');
        
        $lastInvoice = self::whereYear('created_at', $year)
                          ->whereMonth('created_at', $month)
                          ->orderBy('id', 'desc')
                          ->first();

        $nextNumber = $lastInvoice ? 
            (int) substr($lastInvoice->invoice_number, -4) + 1 : 
            1;

        return sprintf('INV-%s%s-%04d', $year, $month, $nextNumber);
    }

    public static function createFromOrder(Order $order): self
    {
        $invoice = self::create([
            'invoice_number' => self::generateInvoiceNumber(),
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'status' => 'draft',
            'subtotal' => 0,
            'tax_rate' => 6, // Default SST rate in Malaysia
            'tax_amount' => 0,
            'discount_amount' => 0,
            'total' => 0,
            'due_date' => now()->addDays(30), // 30 days payment term
            'terms_conditions' => self::getDefaultTermsConditions()
        ]);

        // Create invoice items from order items
        foreach ($order->orderItems as $orderItem) {
            $invoice->items()->create([
                'order_item_id' => $orderItem->id,
                'description' => $orderItem->product->name . ' - ' . $orderItem->dimensions,
                'quantity' => $orderItem->quantity,
                'unit_price' => $orderItem->unit_price,
                'total' => $orderItem->line_total
            ]);
        }

        $invoice->calculateTotals();

        return $invoice;
    }

    public static function getDefaultTermsConditions(): string
    {
        return "Terms & Conditions:\n\n" .
               "1. Payment is due within 30 days from invoice date.\n" .
               "2. Late payment charges may apply for overdue invoices.\n" .
               "3. All artwork files must be approved before production begins.\n" .
               "4. Color variations may occur due to printing processes.\n" .
               "5. Customer is responsible for checking final proofs before approval.\n" .
               "6. PrintBanner reserves the right to hold delivery until full payment is received.\n" .
               "7. Returns are only accepted for defective products within 7 days.\n\n" .
               "Thank you for choosing PrintBanner for your printing needs!";
    }

    public static function checkOverdueInvoices(): int
    {
        $overdueCount = 0;
        $overdueInvoices = self::overdueCheck()->get();

        foreach ($overdueInvoices as $invoice) {
            $invoice->markAsOverdue();
            $overdueCount++;
        }

        return $overdueCount;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            if (!$invoice->invoice_number) {
                $invoice->invoice_number = self::generateInvoiceNumber();
            }
        });
    }
}
