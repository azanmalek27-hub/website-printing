<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentService
{
    private string $fpxMerchantId;
    private string $fpxSecretKey;
    private string $fpxEndpoint;
    private bool $sandboxMode;

    public function __construct()
    {
        $this->fpxMerchantId = config('payment.fpx.merchant_id', 'TEST_MERCHANT');
        $this->fpxSecretKey = config('payment.fpx.secret_key', 'TEST_SECRET_KEY');
        $this->fpxEndpoint = config('payment.fpx.endpoint', 'https://uat.fpx.com.my/fpxwebsvc');
        $this->sandboxMode = config('payment.fpx.sandbox', true);
    }

    /**
     * Initiate FPX payment
     */
    public function initiateFpxPayment(Order $order, array $paymentData = []): array
    {
        try {
            $paymentId = 'PAY' . time() . strtoupper(Str::random(8));
            
            // Create payment record
            $payment = Payment::create([
                'payment_id' => $paymentId,
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'gateway' => 'fpx',
                'amount' => $order->grand_total,
                'currency' => 'MYR',
                'status' => 'pending',
                'gateway_data' => [
                    'bank_code' => $paymentData['bank_code'] ?? '',
                    'payment_method' => 'fpx_online_banking'
                ],
                'expires_at' => now()->addMinutes(30)
            ]);

            // Prepare FPX request
            $fpxData = [
                'fpx_msgToken' => '01',
                'fpx_msgType' => 'AR',
                'fpx_txnCurrency' => 'MYR',
                'fpx_txnAmount' => number_format($order->grand_total, 2, '.', ''),
                'fpx_buyerEmail' => $order->user->email,
                'fpx_buyerName' => $order->user->name,
                'fpx_buyerBankId' => $paymentData['bank_code'] ?? 'TEST0021',
                'fpx_productDesc' => 'Printing Services - Order #' . $order->order_number,
                'fpx_sellerExId' => $this->fpxMerchantId,
                'fpx_sellerExOrderNo' => $payment->payment_id,
                'fpx_sellerTxnTime' => now()->format('YmdHis'),
                'fpx_version' => '6.0'
            ];

            // Generate checksum
            $fpxData['fpx_checkSum'] = $this->generateFpxChecksum($fpxData);

            // Construct payment URL
            $paymentUrl = $this->fpxEndpoint . '?' . http_build_query($fpxData);

            return [
                'success' => true,
                'payment_id' => $paymentId,
                'payment_url' => $paymentUrl,
                'expires_at' => $payment->expires_at
            ];

        } catch (\Exception $e) {
            \Log::error('FPX Payment initiation failed: ' . $e->getMessage(), [
                'order_id' => $order->id ?? 'unknown',
                'user_id' => $order->user_id ?? 'unknown',
                'exception' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'Gagal memulakan pembayaran. Sila cuba lagi.',
                'error_code' => 'PAYMENT_INIT_FAILED',
                'details' => $this->sandboxMode ? $e->getMessage() : null
            ];
        }
    }

    /**
     * Handle FPX callback
     */
    public function handleFpxCallback(array $callbackData): array
    {
        try {
            // Verify checksum
            if (!$this->verifyFpxChecksum($callbackData)) {
                \Log::error('FPX callback checksum verification failed', $callbackData);
                return ['success' => false, 'message' => 'Invalid callback signature'];
            }

            $paymentId = $callbackData['fpx_sellerExOrderNo'] ?? '';
            $payment = Payment::where('payment_id', $paymentId)->first();

            if (!$payment) {
                return ['success' => false, 'message' => 'Payment not found'];
            }

            $fpxStatus = $callbackData['fpx_debitAuthCode'] ?? '';
            $status = $this->mapFpxStatus($fpxStatus);
            
            // Update payment
            $payment->update([
                'status' => $status,
                'gateway_response' => $callbackData,
                'gateway_transaction_id' => $callbackData['fpx_fpxTxnId'] ?? '',
                'processed_at' => now()
            ]);

            if ($status === 'paid') {
                return $this->handleSuccessfulPayment($payment);
            } else {
                return $this->handleFailedPayment($payment, $callbackData);
            }

        } catch (\Exception $e) {
            \Log::error('FPX callback processing failed: ' . $e->getMessage(), $callbackData);
            return ['success' => false, 'message' => 'Callback processing failed'];
        }
    }

    /**
     * Handle successful payment
     */
    private function handleSuccessfulPayment(Payment $payment): array
    {
        $order = $payment->order;

        // Update order status
        $order->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => 'fpx'
        ]);

        // Generate invoice
        $this->generateInvoice($order, $payment);

        // Send confirmation email/SMS
        $this->sendPaymentConfirmation($order);

        return [
            'success' => true,
            'message' => 'Pembayaran berjaya. Tempahan anda akan diproses.',
            'order_id' => $order->id,
            'invoice_url' => route('orders.invoice', $order)
        ];
    }

    /**
     * Handle failed payment
     */
    private function handleFailedPayment(Payment $payment, array $callbackData): array
    {
        $order = $payment->order;
        $errorMsg = $this->getFpxErrorMessage($callbackData['fpx_debitAuthCode'] ?? '');

        return [
            'success' => false,
            'message' => $errorMsg,
            'order_id' => $order->id
        ];
    }

    /**
     * Generate invoice
     */
    private function generateInvoice(Order $order, Payment $payment): Invoice
    {
        $invoiceNumber = 'INV' . date('Y') . str_pad($order->id, 6, '0', STR_PAD_LEFT);

        return Invoice::create([
            'invoice_number' => $invoiceNumber,
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'payment_id' => $payment->id,
            'subtotal' => $order->subtotal,
            'tax_amount' => $order->sst_amount,
            'total_amount' => $order->grand_total,
            'currency' => 'MYR',
            'invoice_date' => now(),
            'due_date' => now(),
            'status' => 'paid',
            'invoice_data' => [
                'company' => [
                    'name' => 'PrintBanner Malaysia',
                    'address' => config('company.address'),
                    'phone' => config('company.phone'),
                    'email' => config('company.email'),
                    'registration_no' => config('company.registration_no'),
                    'gst_no' => config('company.gst_no')
                ],
                'customer' => [
                    'name' => $order->user->name,
                    'email' => $order->user->email,
                    'phone' => $order->billing_phone,
                    'address' => $order->billing_address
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
     * Generate FPX checksum
     */
    private function generateFpxChecksum(array $data): string
    {
        // Remove checksum if exists
        unset($data['fpx_checkSum']);
        
        // Sort by key
        ksort($data);
        
        // Create string for hashing
        $string = implode('|', array_values($data));
        $string .= '|' . $this->fpxSecretKey;
        
        return sha1($string);
    }

    /**
     * Verify FPX checksum
     */
    private function verifyFpxChecksum(array $data): bool
    {
        $providedChecksum = $data['fpx_checkSum'] ?? '';
        $calculatedChecksum = $this->generateFpxChecksum($data);
        
        return hash_equals($providedChecksum, $calculatedChecksum);
    }

    /**
     * Map FPX status to internal status
     */
    private function mapFpxStatus(string $fpxStatus): string
    {
        return match($fpxStatus) {
            '00' => 'paid',
            '09' => 'pending',
            default => 'failed'
        };
    }

    /**
     * Get FPX error message in Bahasa Melayu
     */
    private function getFpxErrorMessage(string $errorCode): string
    {
        return match($errorCode) {
            '01' => 'Pembayaran ditolak oleh bank. Sila cuba lagi atau gunakan bank lain.',
            '05' => 'Baki tidak mencukupi.',
            '12' => 'Transaksi tidak sah.',
            '13' => 'Jumlah tidak sah.',
            '30' => 'Ralat sistem bank. Sila cuba lagi.',
            '99' => 'Pembayaran dibatalkan oleh pengguna.',
            default => 'Pembayaran gagal. Sila cuba lagi atau hubungi sokongan.'
        };
    }

    /**
     * Send payment confirmation
     */
    private function sendPaymentConfirmation(Order $order): void
    {
        // Send email (implement as needed)
        // \Mail::to($order->user)->send(new PaymentConfirmationMail($order));
        
        // Send SMS (implement as needed)
        // SmsService::send($order->user->phone, "Pembayaran order #{$order->order_number} berjaya.");
    }

    /**
     * Check payment status
     */
    public function checkPaymentStatus(string $paymentId): array
    {
        $payment = Payment::where('payment_id', $paymentId)->first();
        
        if (!$payment) {
            return ['success' => false, 'message' => 'Payment not found'];
        }

        return [
            'success' => true,
            'status' => $payment->status,
            'amount' => $payment->amount,
            'currency' => $payment->currency,
            'processed_at' => $payment->processed_at
        ];
    }

    /**
     * Process refund
     */
    public function processRefund(Payment $payment, float $amount, string $reason = ''): array
    {
        try {
            // In real implementation, call FPX refund API
            // For now, just update status
            
            $payment->update([
                'refunded_amount' => $amount,
                'refund_reason' => $reason,
                'refunded_at' => now(),
                'status' => $amount >= $payment->amount ? 'refunded' : 'partially_refunded'
            ]);

            return [
                'success' => true,
                'message' => 'Refund processed successfully'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Refund processing failed: ' . $e->getMessage()
            ];
        }
    }
}