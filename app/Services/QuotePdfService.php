<?php

namespace App\Services;

use Illuminate\Support\Facades\View;

class QuotePdfService
{
    public function generateQuote(array $quoteData): string
    {
        // For now, we'll create a simple HTML-based quote
        // In production, you would use DOMPDF or similar
        
        $html = View::make('pdf.quote', $quoteData)->render();
        
        // Create quotes directory if it doesn't exist
        $quotesDir = storage_path('app/public/quotes');
        if (!file_exists($quotesDir)) {
            mkdir($quotesDir, 0755, true);
        }
        
        // Generate filename
        $filename = 'quote_' . time() . '_' . uniqid() . '.html';
        $filepath = $quotesDir . '/' . $filename;
        
        // Save the HTML file (in production, this would be a PDF)
        file_put_contents($filepath, $html);
        
        return 'quotes/' . $filename;
    }
    
    public function generateQrCode(string $text): string
    {
        // Simple QR code placeholder
        // In production, use a QR code library like endroid/qr-code
        return "https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=" . urlencode($text);
    }
}