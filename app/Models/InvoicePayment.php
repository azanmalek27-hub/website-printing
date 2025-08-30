<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoicePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'amount',
        'method',
        'reference',
        'notes',
        'paid_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime'
    ];

    // Relationships
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    // Accessors
    public function getFormattedAmountAttribute(): string
    {
        return 'RM ' . number_format($this->amount, 2);
    }

    public function getMethodNameAttribute(): string
    {
        return match($this->method) {
            'cash' => 'Cash',
            'bank_transfer' => 'Bank Transfer',
            'credit_card' => 'Credit Card',
            'debit_card' => 'Debit Card',
            'fpx' => 'FPX',
            'grab_pay' => 'GrabPay',
            'touch_n_go' => 'Touch \'n Go',
            'boost' => 'Boost',
            'cheque' => 'Cheque',
            default => ucwords(str_replace('_', ' ', $this->method))
        };
    }

    public function getMethodIconAttribute(): string
    {
        return match($this->method) {
            'cash' => 'fas fa-money-bill-wave',
            'bank_transfer' => 'fas fa-university',
            'credit_card' => 'fas fa-credit-card',
            'debit_card' => 'fas fa-credit-card',
            'fpx' => 'fas fa-mobile-alt',
            'grab_pay' => 'fas fa-mobile-alt',
            'touch_n_go' => 'fas fa-mobile-alt',
            'boost' => 'fas fa-mobile-alt',
            'cheque' => 'fas fa-file-invoice-dollar',
            default => 'fas fa-money-check-alt'
        };
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payment) {
            if (!$payment->paid_at) {
                $payment->paid_at = now();
            }
        });

        static::created(function ($payment) {
            // Check if invoice is fully paid
            $invoice = $payment->invoice;
            if ($invoice->isFullyPaid()) {
                $invoice->markAsPaid();
            }
        });
    }
}