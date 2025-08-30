<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Models\CreditTransaction;
use Illuminate\Support\Facades\DB;

class CreditSystemService
{
    /**
     * Get user's current credit balance
     */
    public function getCreditBalance(int $userId): float
    {
        $user = User::find($userId);
        return (float) ($user->credit_balance ?? 0.00);
    }

    /**
     * Add credits to user account (Admin function)
     */
    public function addCredits(int $userId, float $amount, string $reason, int $addedBy): array
    {
        if ($amount <= 0) {
            return [
                'success' => false,
                'message' => 'Jumlah kredit mestilah lebih daripada 0.'
            ];
        }

        DB::beginTransaction();
        try {
            $user = User::findOrFail($userId);
            $oldBalance = $user->credit_balance ?? 0.00;
            $newBalance = $oldBalance + $amount;

            // Update user balance
            $user->update(['credit_balance' => $newBalance]);

            // Record transaction
            CreditTransaction::create([
                'user_id' => $userId,
                'type' => 'credit_added',
                'amount' => $amount,
                'balance_before' => $oldBalance,
                'balance_after' => $newBalance,
                'description' => $reason,
                'reference_type' => 'manual_addition',
                'reference_id' => null,
                'processed_by' => $addedBy,
                'processed_at' => now()
            ]);

            DB::commit();

            // Send notification
            $this->sendCreditNotification($user, $amount, 'added');

            return [
                'success' => true,
                'message' => "RM {$amount} kredit berjaya ditambah. Baki baharu: RM {$newBalance}",
                'new_balance' => $newBalance
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Add credits failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Gagal menambah kredit. Sila cuba lagi.'
            ];
        }
    }

    /**
     * Deduct credits from user account
     */
    public function deductCredits(int $userId, float $amount, string $reason, ?int $orderId = null): array
    {
        if ($amount <= 0) {
            return [
                'success' => false,
                'message' => 'Jumlah deduksi mestilah lebih daripada 0.'
            ];
        }

        DB::beginTransaction();
        try {
            $user = User::findOrFail($userId);
            $currentBalance = $user->credit_balance ?? 0.00;

            if ($currentBalance < $amount) {
                return [
                    'success' => false,
                    'message' => "Baki kredit tidak mencukupi. Baki semasa: RM {$currentBalance}"
                ];
            }

            $newBalance = $currentBalance - $amount;

            // Update user balance
            $user->update(['credit_balance' => $newBalance]);

            // Record transaction
            CreditTransaction::create([
                'user_id' => $userId,
                'type' => 'credit_used',
                'amount' => -$amount, // Negative for deduction
                'balance_before' => $currentBalance,
                'balance_after' => $newBalance,
                'description' => $reason,
                'reference_type' => $orderId ? 'order_payment' : 'manual_deduction',
                'reference_id' => $orderId,
                'processed_by' => auth()->id(),
                'processed_at' => now()
            ]);

            DB::commit();

            return [
                'success' => true,
                'message' => "RM {$amount} kredit berjaya digunakan. Baki baharu: RM {$newBalance}",
                'new_balance' => $newBalance
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Deduct credits failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Gagal menggunakan kredit. Sila cuba lagi.'
            ];
        }
    }

    /**
     * Pay order using credits
     */
    public function payOrderWithCredits(int $orderId): array
    {
        DB::beginTransaction();
        try {
            $order = Order::findOrFail($orderId);
            
            if ($order->status !== 'pending_payment') {
                return [
                    'success' => false,
                    'message' => 'Tempahan ini tidak memerlukan pembayaran.'
                ];
            }

            $userId = $order->user_id;
            $amount = $order->grand_total;

            // Check credit balance
            $currentBalance = $this->getCreditBalance($userId);
            if ($currentBalance < $amount) {
                return [
                    'success' => false,
                    'message' => "Baki kredit tidak mencukupi. Diperlukan: RM {$amount}, Baki: RM {$currentBalance}"
                ];
            }

            // Deduct credits
            $deductResult = $this->deductCredits(
                $userId, 
                $amount, 
                "Pembayaran untuk tempahan #{$order->order_number}",
                $orderId
            );

            if (!$deductResult['success']) {
                DB::rollBack();
                return $deductResult;
            }

            // Update order status
            $order->update([
                'status' => 'paid',
                'payment_method' => 'credit_balance',
                'paid_at' => now()
            ]);

            // Generate invoice
            $this->generateInvoice($order);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Pembayaran berjaya menggunakan kredit. Tempahan akan diproses.',
                'order' => $order,
                'remaining_balance' => $deductResult['new_balance']
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Credit payment failed: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Pembayaran gagal. Sila cuba lagi.'
            ];
        }
    }

    /**
     * Get credit transaction history
     */
    public function getCreditHistory(int $userId, int $limit = 50): array
    {
        $transactions = CreditTransaction::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function($transaction) {
                return [
                    'id' => $transaction->id,
                    'type' => $transaction->type,
                    'amount' => $transaction->amount,
                    'balance_after' => $transaction->balance_after,
                    'description' => $transaction->description,
                    'date' => $transaction->created_at->format('d/m/Y H:i'),
                    'formatted_amount' => ($transaction->amount > 0 ? '+' : '') . 'RM ' . number_format(abs($transaction->amount), 2),
                    'type_display' => $this->getTypeDisplay($transaction->type),
                    'color_class' => $transaction->amount > 0 ? 'text-green-600' : 'text-red-600'
                ];
            });

        return $transactions->toArray();
    }

    /**
     * Get credit statistics for admin
     */
    public function getCreditStatistics(): array
    {
        $totalCredits = User::sum('credit_balance');
        $totalUsers = User::where('credit_balance', '>', 0)->count();
        $recentTransactions = CreditTransaction::where('created_at', '>=', now()->subDays(7))->count();
        
        $monthlyAdded = CreditTransaction::where('type', 'credit_added')
            ->where('created_at', '>=', now()->startOfMonth())
            ->sum('amount');
            
        $monthlyUsed = CreditTransaction::where('type', 'credit_used')
            ->where('created_at', '>=', now()->startOfMonth())
            ->sum('amount');

        return [
            'total_credits' => round($totalCredits, 2),
            'total_users_with_credits' => $totalUsers,
            'recent_transactions' => $recentTransactions,
            'monthly_added' => round($monthlyAdded, 2),
            'monthly_used' => round(abs($monthlyUsed), 2),
            'formatted' => [
                'total_credits' => 'RM ' . number_format($totalCredits, 2),
                'monthly_added' => 'RM ' . number_format($monthlyAdded, 2),
                'monthly_used' => 'RM ' . number_format(abs($monthlyUsed), 2)
            ]
        ];
    }

    /**
     * Generate invoice for paid order
     */
    private function generateInvoice(Order $order): void
    {
        $invoiceNumber = 'INV' . date('Y') . str_pad($order->id, 6, '0', STR_PAD_LEFT);

        \App\Models\Invoice::create([
            'invoice_number' => $invoiceNumber,
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'subtotal' => $order->subtotal,
            'tax_amount' => $order->sst_amount,
            'total_amount' => $order->grand_total,
            'currency' => 'MYR',
            'invoice_date' => now(),
            'due_date' => now(),
            'status' => 'paid',
            'payment_method' => 'credit_balance',
            'invoice_data' => [
                'company' => [
                    'name' => 'PrintBanner Malaysia',
                    'address' => config('company.address', ''),
                    'phone' => config('company.phone', ''),
                    'email' => config('company.email', '')
                ],
                'customer' => [
                    'name' => $order->user->name,
                    'email' => $order->user->email,
                    'phone' => $order->billing_phone
                ],
                'items' => $order->orderItems->map(function($item) {
                    return [
                        'description' => $item->product->name . ' - ' . $item->width_ft . 'x' . $item->height_ft . ' ft',
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'total' => $item->total_price
                    ];
                })->toArray()
            ]
        ]);
    }

    /**
     * Send credit notification to user
     */
    private function sendCreditNotification(User $user, float $amount, string $type): void
    {
        $title = $type === 'added' ? 'Kredit Ditambah' : 'Kredit Digunakan';
        $message = $type === 'added' 
            ? "RM {$amount} kredit telah ditambah ke akaun anda."
            : "RM {$amount} kredit telah digunakan.";

        \App\Models\UserNotification::create([
            'user_id' => $user->id,
            'type' => 'credit_' . $type,
            'title' => $title,
            'message' => $message . " Baki semasa: RM " . number_format($user->credit_balance, 2),
            'data' => [
                'amount' => $amount,
                'balance' => $user->credit_balance,
                'type' => $type
            ]
        ]);
    }

    /**
     * Get display name for transaction type
     */
    private function getTypeDisplay(string $type): string
    {
        return match($type) {
            'credit_added' => 'Kredit Ditambah',
            'credit_used' => 'Kredit Digunakan',
            'refund' => 'Refund',
            'bonus' => 'Bonus',
            'adjustment' => 'Pelarasan',
            default => ucfirst($type)
        };
    }
}