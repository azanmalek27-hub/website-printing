<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Order;
use App\Services\InvoicePdfService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function __construct(
        private InvoicePdfService $pdfService,
        private NotificationService $notificationService
    ) {}

    public function index(Request $request)
    {
        $query = Invoice::with(['user', 'order']);

        // Admin can see all invoices, users only their own
        if (!Auth::user()->hasRole(['admin', 'super-admin'])) {
            $query->where('user_id', Auth::id());
        }

        // Filters
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('user_id') && $request->user_id !== '') {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('date_from') && $request->date_from !== '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to !== '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate(20);

        // Statistics
        $stats = [
            'total' => Invoice::count(),
            'draft' => Invoice::draft()->count(),
            'sent' => Invoice::sent()->count(),
            'paid' => Invoice::paid()->count(),
            'overdue' => Invoice::overdue()->count(),
            'total_amount' => Invoice::sum('total'),
            'paid_amount' => Invoice::paid()->sum('total'),
            'outstanding' => Invoice::whereIn('status', ['sent', 'overdue'])->sum('total')
        ];

        return view('invoices.index', compact('invoices', 'stats'));
    }

    public function show(Invoice $invoice)
    {
        // Check authorization
        if (!Auth::user()->hasRole(['admin', 'super-admin']) && $invoice->user_id !== Auth::id()) {
            abort(403);
        }

        $invoice->load(['user', 'order', 'items.orderItem.product', 'payments']);

        return view('invoices.show', compact('invoice'));
    }

    public function create()
    {
        if (!Auth::user()->hasRole(['admin', 'super-admin'])) {
            abort(403);
        }

        $orders = Order::with('user')
                      ->whereDoesntHave('invoices')
                      ->orderBy('created_at', 'desc')
                      ->get();

        return view('invoices.create', compact('orders'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasRole(['admin', 'super-admin'])) {
            abort(403);
        }

        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'tax_rate' => 'numeric|min:0|max:100',
            'discount_amount' => 'numeric|min:0',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
            'terms_conditions' => 'nullable|string'
        ]);

        $order = Order::findOrFail($request->order_id);

        // Check if invoice already exists for this order
        if ($order->invoices()->exists()) {
            return back()->withErrors(['order_id' => 'Invoice already exists for this order.']);
        }

        DB::beginTransaction();
        try {
            $invoice = Invoice::createFromOrder($order);
            
            // Update with custom values
            $invoice->update([
                'tax_rate' => $request->tax_rate ?? 6,
                'discount_amount' => $request->discount_amount ?? 0,
                'due_date' => $request->due_date,
                'notes' => $request->notes,
                'terms_conditions' => $request->terms_conditions ?? Invoice::getDefaultTermsConditions()
            ]);

            $invoice->calculateTotals();

            // Generate PDF
            $this->pdfService->generatePdf($invoice);

            // Send notification
            $this->notificationService->sendNotification(
                $invoice->user,
                'Invoice Generated',
                "Invoice #{$invoice->invoice_number} has been generated for your order #{$order->order_number}.",
                'info',
                'payment',
                $invoice->id,
                Invoice::class
            );

            DB::commit();

            return redirect()->route('invoices.show', $invoice)
                           ->with('success', 'Invoice created successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to create invoice: ' . $e->getMessage()]);
        }
    }

    public function edit(Invoice $invoice)
    {
        if (!Auth::user()->hasRole(['admin', 'super-admin'])) {
            abort(403);
        }

        if (!$invoice->isDraft()) {
            return back()->withErrors(['error' => 'Only draft invoices can be edited.']);
        }

        $invoice->load(['items']);

        return view('invoices.edit', compact('invoice'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        if (!Auth::user()->hasRole(['admin', 'super-admin'])) {
            abort(403);
        }

        if (!$invoice->isDraft()) {
            return back()->withErrors(['error' => 'Only draft invoices can be edited.']);
        }

        $request->validate([
            'tax_rate' => 'numeric|min:0|max:100',
            'discount_amount' => 'numeric|min:0',
            'due_date' => 'required|date',
            'notes' => 'nullable|string',
            'terms_conditions' => 'nullable|string'
        ]);

        $invoice->update($request->only([
            'tax_rate', 'discount_amount', 'due_date', 
            'notes', 'terms_conditions'
        ]));

        $invoice->calculateTotals();

        // Regenerate PDF
        $this->pdfService->generatePdf($invoice);

        return redirect()->route('invoices.show', $invoice)
                       ->with('success', 'Invoice updated successfully.');
    }

    public function send(Invoice $invoice)
    {
        if (!Auth::user()->hasRole(['admin', 'super-admin'])) {
            abort(403);
        }

        if (!$invoice->isDraft()) {
            return back()->withErrors(['error' => 'Only draft invoices can be sent.']);
        }

        $invoice->markAsSent();

        // Generate PDF if not exists
        if (!$invoice->pdf_path) {
            $this->pdfService->generatePdf($invoice);
        }

        // Send notification
        $this->notificationService->sendNotification(
            $invoice->user,
            'Invoice Sent',
            "Invoice #{$invoice->invoice_number} has been sent to you. Please review and make payment by {$invoice->due_date->format('M d, Y')}.",
            'info',
            'payment',
            $invoice->id,
            Invoice::class,
            true
        );

        return back()->with('success', 'Invoice sent successfully.');
    }

    public function markPaid(Request $request, Invoice $invoice)
    {
        if (!Auth::user()->hasRole(['admin', 'super-admin'])) {
            abort(403);
        }

        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|string',
            'reference' => 'nullable|string',
            'notes' => 'nullable|string',
            'paid_at' => 'nullable|date'
        ]);

        if ($request->amount > $invoice->remaining_amount) {
            return back()->withErrors(['amount' => 'Payment amount cannot exceed remaining balance.']);
        }

        DB::beginTransaction();
        try {
            // Create payment record
            InvoicePayment::create([
                'invoice_id' => $invoice->id,
                'amount' => $request->amount,
                'method' => $request->method,
                'reference' => $request->reference,
                'notes' => $request->notes,
                'paid_at' => $request->paid_at ?? now()
            ]);

            // Send notification
            $this->notificationService->sendNotification(
                $invoice->user,
                'Payment Received',
                "Payment of {$request->amount} for invoice #{$invoice->invoice_number} has been received.",
                'success',
                'payment',
                $invoice->id,
                Invoice::class
            );

            DB::commit();

            return back()->with('success', 'Payment recorded successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to record payment: ' . $e->getMessage()]);
        }
    }

    public function cancel(Invoice $invoice)
    {
        if (!Auth::user()->hasRole(['admin', 'super-admin'])) {
            abort(403);
        }

        if ($invoice->isPaid()) {
            return back()->withErrors(['error' => 'Paid invoices cannot be cancelled.']);
        }

        $invoice->cancel();

        // Send notification
        $this->notificationService->sendNotification(
            $invoice->user,
            'Invoice Cancelled',
            "Invoice #{$invoice->invoice_number} has been cancelled.",
            'warning',
            'payment',
            $invoice->id,
            Invoice::class
        );

        return back()->with('success', 'Invoice cancelled successfully.');
    }

    public function download(Invoice $invoice)
    {
        // Check authorization
        if (!Auth::user()->hasRole(['admin', 'super-admin']) && $invoice->user_id !== Auth::id()) {
            abort(403);
        }

        return $this->pdfService->downloadInvoice($invoice);
    }

    public function preview(Invoice $invoice)
    {
        // Check authorization
        if (!Auth::user()->hasRole(['admin', 'super-admin']) && $invoice->user_id !== Auth::id()) {
            abort(403);
        }

        $invoice->load(['user', 'order', 'items.orderItem.product', 'payments']);
        
        $html = $this->pdfService->generateHtml($invoice);
        
        return response($html)->header('Content-Type', 'text/html');
    }

    public function bulkAction(Request $request)
    {
        if (!Auth::user()->hasRole(['admin', 'super-admin'])) {
            abort(403);
        }

        $request->validate([
            'action' => 'required|in:send,mark_overdue,cancel',
            'invoice_ids' => 'required|array',
            'invoice_ids.*' => 'integer|exists:invoices,id'
        ]);

        $invoices = Invoice::whereIn('id', $request->invoice_ids)->get();
        $count = 0;

        foreach ($invoices as $invoice) {
            switch ($request->action) {
                case 'send':
                    if ($invoice->isDraft()) {
                        $invoice->markAsSent();
                        $count++;
                    }
                    break;
                case 'mark_overdue':
                    if ($invoice->isSent()) {
                        $invoice->markAsOverdue();
                        $count++;
                    }
                    break;
                case 'cancel':
                    if (!$invoice->isPaid()) {
                        $invoice->cancel();
                        $count++;
                    }
                    break;
            }
        }

        $actionNames = [
            'send' => 'sent',
            'mark_overdue' => 'marked as overdue',
            'cancel' => 'cancelled'
        ];

        return back()->with('success', "{$count} invoices {$actionNames[$request->action]}.");
    }

    public function checkOverdue()
    {
        if (!Auth::user()->hasRole(['admin', 'super-admin'])) {
            abort(403);
        }

        $count = Invoice::checkOverdueInvoices();

        return response()->json([
            'success' => true,
            'message' => "{$count} invoices marked as overdue",
            'count' => $count
        ]);
    }
}