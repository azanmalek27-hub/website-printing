<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {
        $this->middleware('auth');
    }

    /**
     * Show checkout page
     */
    public function show(Request $request)
    {
        $cartItems = session('cart', []);
        
        if (empty($cartItems)) {
            return redirect()->route('products.index')
                ->with('error', 'Troli anda kosong.');
        }

        $user = Auth::user();
        $total = collect($cartItems)->sum('total_price');
        $sst = $total * 0.06;
        $grandTotal = $total + $sst;

        // Get available FPX banks
        $fpxBanks = $this->getFpxBanks();

        return view('checkout.show', compact(
            'cartItems', 
            'user', 
            'total', 
            'sst', 
            'grandTotal', 
            'fpxBanks'
        ));
    }

    /**
     * Process checkout
     */
    public function process(Request $request)
    {
        $request->validate([
            'billing_name' => 'required|string|max:255',
            'billing_email' => 'required|email',
            'billing_phone' => 'required|string|max:20',
            'billing_address' => 'required|string',
            'payment_method' => 'required|in:fpx,card',
            'fpx_bank' => 'required_if:payment_method,fpx|string',
            'terms_accepted' => 'accepted'
        ], [
            'billing_name.required' => 'Nama pengebilan diperlukan.',
            'billing_email.required' => 'Email pengebilan diperlukan.',
            'billing_email.email' => 'Format email tidak sah.',
            'billing_phone.required' => 'Nombor telefon diperlukan.',
            'billing_address.required' => 'Alamat pengebilan diperlukan.',
            'payment_method.required' => 'Sila pilih kaedah pembayaran.',
            'fpx_bank.required_if' => 'Sila pilih bank untuk pembayaran FPX.',
            'terms_accepted.accepted' => 'Sila terima terma dan syarat.'
        ]);

        $cartItems = session('cart', []);
        if (empty($cartItems)) {
            return back()->with('error', 'Troli anda kosong.');
        }

        DB::beginTransaction();
        try {
            // Create order
            $order = $this->createOrder($request, $cartItems);
            
            // Clear cart
            session()->forget('cart');

            // Process payment based on method
            if ($request->payment_method === 'fpx') {
                $result = $this->paymentService->initiateFpxPayment($order, [
                    'bank_code' => $request->fpx_bank
                ]);

                if ($result['success']) {
                    DB::commit();
                    return redirect($result['payment_url']);
                } else {
                    DB::rollBack();
                    return back()->with('error', $result['message']);
                }
            }

            // For other payment methods (future implementation)
            DB::rollBack();
            return back()->with('error', 'Kaedah pembayaran tidak disokong.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout process failed: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'cart_items' => $cartItems
            ]);

            return back()->with('error', 'Ralat sistem. Sila cuba lagi.');
        }
    }

    /**
     * Payment success callback
     */
    public function success(Request $request)
    {
        $result = $this->paymentService->handleFpxCallback($request->all());

        if ($result['success']) {
            return view('checkout.success', [
                'message' => $result['message'],
                'order_id' => $result['order_id'],
                'invoice_url' => $result['invoice_url'] ?? null
            ]);
        } else {
            return view('checkout.failed', [
                'message' => $result['message'],
                'order_id' => $result['order_id'] ?? null
            ]);
        }
    }

    /**
     * Payment failed callback
     */
    public function failed(Request $request)
    {
        $result = $this->paymentService->handleFpxCallback($request->all());
        
        return view('checkout.failed', [
            'message' => $result['message'] ?? 'Pembayaran gagal.',
            'order_id' => $result['order_id'] ?? null
        ]);
    }

    /**
     * Payment webhook (for server-to-server notifications)
     */
    public function webhook(Request $request, string $gateway)
    {
        // Verify request origin and signature
        if (!$this->verifyWebhookSignature($request, $gateway)) {
            return response('Invalid signature', 401);
        }

        if ($gateway === 'fpx') {
            $result = $this->paymentService->handleFpxCallback($request->all());
            return response()->json($result);
        }

        return response('Gateway not supported', 400);
    }

    /**
     * Get order invoice PDF
     */
    public function invoice(Order $order)
    {
        // Verify ownership
        if ($order->user_id !== Auth::id() && !Auth::user()->hasRole(['admin', 'super-admin'])) {
            abort(403, 'Akses tidak dibenarkan.');
        }

        $invoice = $order->invoice;
        if (!$invoice) {
            abort(404, 'Invois tidak dijumpai.');
        }

        // Generate PDF (implement PDF generation service)
        return $this->generateInvoicePdf($invoice);
    }

    /**
     * Create order from cart items
     */
    private function createOrder(Request $request, array $cartItems): Order
    {
        $user = Auth::user();
        $subtotal = collect($cartItems)->sum('total_price');
        $sstAmount = $subtotal * 0.06;
        $grandTotal = $subtotal + $sstAmount;

        $order = Order::create([
            'order_number' => 'ORD' . date('Y') . str_pad(Order::count() + 1, 6, '0', STR_PAD_LEFT),
            'user_id' => $user->id,
            'status' => 'pending_payment',
            'subtotal' => $subtotal,
            'sst_amount' => $sstAmount,
            'grand_total' => $grandTotal,
            'currency' => 'MYR',
            'billing_name' => $request->billing_name,
            'billing_email' => $request->billing_email,
            'billing_phone' => $request->billing_phone,
            'billing_address' => $request->billing_address,
            'notes' => $request->notes
        ]);

        // Create order items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'material_id' => $item['material_id'],
                'machine_id' => $item['machine_id'],
                'width_ft' => $item['width_ft'],
                'height_ft' => $item['height_ft'],
                'area_sqft' => $item['area_sqft'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $item['total_price'],
                'specifications' => $item['specifications'] ?? [],
                'artwork_status' => 'pending'
            ]);
        }

        return $order;
    }

    /**
     * Get available FPX banks
     */
    private function getFpxBanks(): array
    {
        return [
            'TEST0021' => 'Maybank (Sandbox)',
            'TEST0022' => 'CIMB Bank (Sandbox)',
            'TEST0023' => 'Public Bank (Sandbox)',
            'TEST0024' => 'RHB Bank (Sandbox)',
            'TEST0025' => 'Hong Leong Bank (Sandbox)',
            'TEST0026' => 'AmBank (Sandbox)',
            'TEST0027' => 'Bank Islam (Sandbox)',
            'TEST0028' => 'Affin Bank (Sandbox)',
            'TEST0029' => 'Bank Muamalat (Sandbox)',
            'TEST0030' => 'Alliance Bank (Sandbox)'
        ];
    }

    /**
     * Verify webhook signature
     */
    private function verifyWebhookSignature(Request $request, string $gateway): bool
    {
        // Implement signature verification based on gateway
        if ($gateway === 'fpx') {
            return $this->paymentService->verifyFpxChecksum($request->all());
        }

        return false;
    }

    /**
     * Generate invoice PDF
     */
    private function generateInvoicePdf($invoice)
    {
        // Implement PDF generation
        // For now, return JSON data
        return response()->json([
            'invoice' => $invoice,
            'download_url' => route('orders.invoice.download', $invoice->order)
        ]);
    }
}