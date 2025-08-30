<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Banner Quote - {{ config('app.name') }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #3b82f6;
            margin-bottom: 5px;
        }
        .quote-title {
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
        }
        .details-grid {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .detail-row {
            display: table-row;
        }
        .detail-label {
            display: table-cell;
            width: 150px;
            font-weight: bold;
            padding: 5px 10px 5px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .detail-value {
            display: table-cell;
            padding: 5px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .pricing-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .pricing-table th,
        .pricing-table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        .pricing-table th {
            background-color: #f3f4f6;
            font-weight: bold;
        }
        .total-row {
            font-weight: bold;
            background-color: #eff6ff;
        }
        .grand-total {
            font-size: 16px;
            color: #3b82f6;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 10px;
            color: #6b7280;
        }
        .qr-code {
            float: right;
            margin-top: -100px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">{{ config('app.name') }}</div>
        <div>Professional Printing Services</div>
        <div class="quote-title">BANNER PRINTING QUOTE</div>
        <div>Quote #{{ $quote_number ?? 'Q' . time() }}</div>
        <div>{{ date('F j, Y g:i A') }}</div>
    </div>

    @if(isset($qr_code))
    <div class="qr-code">
        <img src="{{ $qr_code }}" alt="QR Code" width="80" height="80">
    </div>
    @endif

    <div class="details-grid">
        <div class="detail-row">
            <div class="detail-label">Product:</div>
            <div class="detail-value">Professional Banner</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Dimensions:</div>
            <div class="detail-value">{{ $width_value }} x {{ $height_value }} {{ $width_unit }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Area:</div>
            <div class="detail-value">{{ number_format($pricing['sqft'], 3) }} sqft</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Quantity:</div>
            <div class="detail-value">{{ $pricing['quantity'] }} pieces</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Material:</div>
            <div class="detail-value">{{ $material_name ?? 'Premium Material' }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Technology:</div>
            <div class="detail-value">{{ $technology_name ?? 'Professional Printing' }}</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Delivery:</div>
            <div class="detail-value">{{ $pricing['delivery']['tier'] ?? 'Standard' }}</div>
        </div>
        @if($pricing['delivery']['eta'] ?? false)
        <div class="detail-row">
            <div class="detail-label">Estimated Completion:</div>
            <div class="detail-value">{{ $pricing['delivery']['eta'] }}</div>
        </div>
        @endif
    </div>

    <table class="pricing-table">
        <thead>
            <tr>
                <th>Description</th>
                <th style="text-align: right; width: 100px;">Amount (RM)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Base Material Cost</td>
                <td style="text-align: right;">{{ number_format($pricing['base_material'], 2) }}</td>
            </tr>
            <tr>
                <td>Technology Premium ({{ $pricing['technology_multiplier'] }}x)</td>
                <td style="text-align: right;">{{ number_format($pricing['after_technology'] - $pricing['base_material'], 2) }}</td>
            </tr>
            @if(isset($pricing['finishings']) && count($pricing['finishings']) > 0)
                @foreach($pricing['finishings'] as $finishing)
                <tr>
                    <td>{{ $finishing['name'] }} ({{ $finishing['calc'] }})</td>
                    <td style="text-align: right;">{{ number_format($finishing['cost'], 2) }}</td>
                </tr>
                @endforeach
            @endif
            <tr>
                <td>Delivery ({{ $pricing['delivery']['tier'] }})</td>
                <td style="text-align: right;">{{ number_format($pricing['delivery']['cost_added'], 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>Subtotal</td>
                <td style="text-align: right;">{{ number_format($pricing['subtotal'], 2) }}</td>
            </tr>
            <tr>
                <td>SST ({{ number_format($pricing['sst_rate'] * 100, 0) }}%)</td>
                <td style="text-align: right;">{{ number_format($pricing['sst_amount'], 2) }}</td>
            </tr>
            <tr class="total-row grand-total">
                <td>GRAND TOTAL</td>
                <td style="text-align: right;">{{ number_format($pricing['grand_total'], 2) }}</td>
            </tr>
        </tbody>
    </table>

    @if(isset($additional_request) && $additional_request)
    <div style="margin-top: 30px;">
        <strong>Additional Requirements:</strong><br>
        <div style="background-color: #f9fafb; padding: 10px; margin-top: 5px; border-left: 3px solid #3b82f6;">
            {{ $additional_request }}
        </div>
    </div>
    @endif

    <div style="margin-top: 30px; padding: 15px; background-color: #fef3c7; border-left: 4px solid #f59e0b;">
        <strong>Important Notes:</strong>
        <ul style="margin: 10px 0; padding-left: 20px;">
            <li>This quote is valid for 30 days from the date of issue</li>
            <li>Final pricing may vary based on artwork complexity and specifications</li>
            <li>Production begins upon receipt of approved artwork and payment</li>
            <li>Delivery times are estimates and may vary during peak periods</li>
        </ul>
    </div>

    <div class="footer">
        <div style="text-align: center;">
            <strong>{{ config('app.name') }}</strong><br>
            Email: info@printbanner.com | Phone: +60 123-456-789<br>
            Professional Printing Services - Quality You Can Trust
        </div>
    </div>
</body>
</html>