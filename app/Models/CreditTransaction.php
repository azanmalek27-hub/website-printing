<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreditTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'reason',
        'admin_id',
        'metadata'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the user that owns the credit transaction
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the order associated with this transaction (if any)
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the admin who performed this transaction (if any)
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Scope for credit additions
     */
    public function scopeCreditAdded($query)
    {
        return $query->where('type', 'credit_added');
    }

    /**
     * Scope for credit deductions
     */
    public function scopeCreditUsed($query)
    {
        return $query->where('type', 'credit_used');
    }

    /**
     * Scope for credit deductions
     */
    public function scopeCreditDeducted($query)
    {
        return $query->where('type', 'credit_deducted');
    }

    /**
     * Scope for recent transactions
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Scope for current month transactions
     */
    public function scopeCurrentMonth($query)
    {
        return $query->where('created_at', '>=', now()->startOfMonth());
    }

    /**
     * Get formatted amount with currency
     */
    public function getFormattedAmountAttribute(): string
    {
        return 'RM ' . number_format($this->amount, 2);
    }

    /**
     * Get transaction type in Bahasa Melayu
     */
    public function getTypeTextAttribute(): string
    {
        return match($this->type) {
            'credit_added' => 'Kredit Ditambah',
            'credit_used' => 'Kredit Digunakan', 
            'credit_deducted' => 'Kredit Ditolak',
            'credit_refunded' => 'Kredit Dipulangkan',
            default => ucfirst(str_replace('_', ' ', $this->type))
        };
    }

    /**
     * Get transaction icon class
     */
    public function getIconAttribute(): string
    {
        return match($this->type) {
            'credit_added' => 'fas fa-plus-circle text-green-500',
            'credit_used' => 'fas fa-shopping-cart text-blue-500',
            'credit_deducted' => 'fas fa-minus-circle text-red-500',
            'credit_refunded' => 'fas fa-undo text-orange-500',
            default => 'fas fa-circle text-gray-500'
        };
    }

    /**
     * Check if this is a credit addition
     */
    public function isCreditAdded(): bool
    {
        return $this->type === 'credit_added';
    }

    /**
     * Check if this is a credit deduction/usage
     */
    public function isCreditDeduction(): bool
    {
        return in_array($this->type, ['credit_used', 'credit_deducted']);
    }
}
