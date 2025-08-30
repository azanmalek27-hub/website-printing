<?php

namespace App\Services;

use App\Models\Invoice;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

class InvoicePdfService
{
    public function generatePdf(Invoice $invoice): string
    {
        $invoice->load(['user', 'order', 'items.orderItem.product', 'payments']);
        
        $html = $this->generateHtml($invoice);
        $filename = "invoice_{$invoice->invoice_number}.html";
        $path = "invoices/{$filename}";
        
        // Store HTML version (since we can't use PDF library with PHP 8.2)
        Storage::disk('public')->put($path, $html);
        
        // Update invoice with file path
        $invoice->update(['pdf_path' => $path]);
        
        return $path;
    }

    public function generateHtml(Invoice $invoice): string
    {
        $companyDetails = $this->getCompanyDetails();
        
        $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice ' . $invoice->invoice_number . '</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background: white;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            background: white;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            border-bottom: 3px solid #8B5CF6;
            padding-bottom: 20px;
        }
        
        .company-info h1 {
            font-size: 28px;
            color: #8B5CF6;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .company-info p {
            margin-bottom: 5px;
            color: #666;
        }
        
        .invoice-details {
            text-align: right;
        }
        
        .invoice-details h2 {
            font-size: 24px;
            color: #374151;
            margin-bottom: 10px;
        }
        
        .invoice-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
        }
        
        .bill-to, .invoice-info {
            width: 48%;
        }
        
        .bill-to h3, .invoice-info h3 {
            font-size: 14px;
            color: #8B5CF6;
            margin-bottom: 10px;
            text-transform: uppercase;
            font-weight: 600;
        }
        
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .invoice-table th {
            background: #F3F4F6;
            color: #374151;
            font-weight: 600;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #E5E7EB;
        }
        
        .invoice-table td {
            padding: 12px;
            border-bottom: 1px solid #E5E7EB;
        }
        
        .invoice-table tbody tr:hover {
            background: #F9FAFB;
        }
        
        .text-right {
            text-align: right;
        }
        
        .totals-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 40px;
        }
        
        .totals-table {
            width: 300px;
        }
        
        .totals-table tr td {
            padding: 8px 12px;
            border: none;
        }
        
        .totals-table tr:last-child {
            border-top: 2px solid #8B5CF6;
        }
        
        .totals-table tr:last-child td {
            font-weight: 700;
            font-size: 16px;
            color: #8B5CF6;
        }
        
        .terms-section {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #E5E7EB;
        }
        
        .terms-section h3 {
            color: #374151;
            margin-bottom: 10px;
        }
        
        .terms-section p {
            font-size: 11px;
            line-height: 1.5;
            color: #666;
            white-space: pre-line;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-draft { background: #F3F4F6; color: #6B7280; }
        .status-sent { background: #DBEAFE; color: #1D4ED8; }
        .status-paid { background: #D1FAE5; color: #059669; }
        .status-overdue { background: #FEE2E2; color: #DC2626; }
        .status-cancelled { background: #FEE2E2; color: #DC2626; }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #E5E7EB;
            color: #9CA3AF;
            font-size: 11px;
        }
        
        @media print {
            body { print-color-adjust: exact; }
            .invoice-container { box-shadow: none; padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <div class="company-info">
                <h1>' . $companyDetails['name'] . '</h1>
                <p>' . $companyDetails['address'] . '</p>
                <p>' . $companyDetails['city'] . '</p>
                <p>Tel: ' . $companyDetails['phone'] . '</p>
                <p>Email: ' . $companyDetails['email'] . '</p>
            </div>
            <div class="invoice-details">
                <h2>INVOICE</h2>
                <p><strong>' . $invoice->invoice_number . '</strong></p>
                <p><span class="status-badge status-' . $invoice->status . '">' . strtoupper($invoice->status_name) . '</span></p>
            </div>
        </div>

        <!-- Invoice Meta -->
        <div class="invoice-meta">
            <div class="bill-to">
                <h3>Bill To:</h3>
                <p><strong>' . $invoice->user->name . '</strong></p>
                <p>' . ($invoice->user->email ?? '') . '</p>
                <p>' . ($invoice->user->phone ?? '') . '</p>
            </div>
            <div class="invoice-info">
                <h3>Invoice Details:</h3>
                <p><strong>Invoice Date:</strong> ' . $invoice->created_at->format('M d, Y') . '</p>
                <p><strong>Due Date:</strong> ' . $invoice->due_date->format('M d, Y') . '</p>
                <p><strong>Order Number:</strong> #' . $invoice->order->order_number . '</p>
                ' . ($invoice->sent_at ? '<p><strong>Sent Date:</strong> ' . $invoice->sent_at->format('M d, Y') . '</p>' : '') . '
                ' . ($invoice->paid_at ? '<p><strong>Paid Date:</strong> ' . $invoice->paid_at->format('M d, Y') . '</p>' : '') . '
            </div>
        </div>

        <!-- Items Table -->
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($invoice->items as $item) {
            $html .= '
                <tr>
                    <td>' . htmlspecialchars($item->description) . '</td>
                    <td class="text-right">' . $item->quantity . '</td>
                    <td class="text-right">' . $item->formatted_unit_price . '</td>
                    <td class="text-right">' . $item->formatted_total . '</td>
                </tr>';
        }

        $html .= '
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td>Subtotal:</td>
                    <td class="text-right">' . $invoice->formatted_subtotal . '</td>
                </tr>';

        if ($invoice->discount_amount > 0) {
            $html .= '
                <tr>
                    <td>Discount:</td>
                    <td class="text-right">-' . $invoice->formatted_discount_amount . '</td>
                </tr>';
        }

        if ($invoice->tax_rate > 0) {
            $html .= '
                <tr>
                    <td>SST (' . $invoice->tax_rate . '%):</td>
                    <td class="text-right">' . $invoice->formatted_tax_amount . '</td>
                </tr>';
        }

        $html .= '
                <tr>
                    <td><strong>Total:</strong></td>
                    <td class="text-right"><strong>' . $invoice->formatted_total . '</strong></td>
                </tr>
            </table>
        </div>';

        // Payment History
        if ($invoice->payments->isNotEmpty()) {
            $html .= '
        <div style="margin-bottom: 30px;">
            <h3 style="color: #374151; margin-bottom: 15px;">Payment History</h3>
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Reference</th>
                        <th class="text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>';

            foreach ($invoice->payments as $payment) {
                $html .= '
                    <tr>
                        <td>' . $payment->paid_at->format('M d, Y') . '</td>
                        <td>' . $payment->method_name . '</td>
                        <td>' . ($payment->reference ?? '-') . '</td>
                        <td class="text-right">' . $payment->formatted_amount . '</td>
                    </tr>';
            }

            $html .= '
                </tbody>
            </table>';

            if ($invoice->remaining_amount > 0) {
                $html .= '<p style="text-align: right; margin-top: 10px; font-weight: 600; color: #DC2626;">
                    Outstanding Balance: ' . $invoice->formatted_remaining_amount . '
                </p>';
            }

            $html .= '</div>';
        }

        // Notes and Terms
        if ($invoice->notes) {
            $html .= '
        <div style="margin-bottom: 20px;">
            <h3 style="color: #374151; margin-bottom: 10px;">Notes</h3>
            <p style="background: #F9FAFB; padding: 15px; border-radius: 8px; font-size: 11px;">' . 
            nl2br(htmlspecialchars($invoice->notes)) . '</p>
        </div>';
        }

        if ($invoice->terms_conditions) {
            $html .= '
        <div class="terms-section">
            <h3>Terms & Conditions</h3>
            <p>' . nl2br(htmlspecialchars($invoice->terms_conditions)) . '</p>
        </div>';
        }

        $html .= '
        <div class="footer">
            <p>Thank you for your business!</p>
            <p>This invoice was generated on ' . now()->format('M d, Y H:i') . '</p>
        </div>
    </div>
</body>
</html>';

        return $html;
    }

    private function getCompanyDetails(): array
    {
        return [
            'name' => 'PrintBanner Sdn Bhd',
            'address' => '123 Jalan Printing',
            'city' => 'Kuala Lumpur, Malaysia',
            'phone' => '+603-1234-5678',
            'email' => 'info@printbanner.com',
            'website' => 'www.printbanner.com',
            'registration' => '123456-A'
        ];
    }

    public function getInvoiceUrl(Invoice $invoice): string
    {
        if (!$invoice->pdf_path) {
            $this->generatePdf($invoice);
        }

        return Storage::url($invoice->pdf_path);
    }

    public function downloadInvoice(Invoice $invoice)
    {
        if (!$invoice->pdf_path) {
            $this->generatePdf($invoice);
        }

        return Storage::download($invoice->pdf_path, "invoice_{$invoice->invoice_number}.html");
    }
}