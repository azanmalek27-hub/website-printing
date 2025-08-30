<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Printing Terms & Conditions - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <a href="/" class="text-2xl font-bold text-gray-900">
                            <i class="fas fa-print text-blue-600 mr-2"></i>
                            PrintBanner
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-lg shadow-sm p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Printing Terms & Conditions</h1>
            
            <div class="prose prose-lg max-w-none">
                <h2 class="text-xl font-semibold mb-4">1. Order Acceptance</h2>
                <p class="mb-6">All orders are subject to acceptance by PrintBanner. We reserve the right to refuse any order at our discretion.</p>

                <h2 class="text-xl font-semibold mb-4">2. Artwork Requirements</h2>
                <p class="mb-4">Customer is responsible for providing print-ready artwork in the specified formats:</p>
                <ul class="list-disc pl-6 mb-6">
                    <li>High resolution files (minimum 300 DPI for print)</li>
                    <li>Accepted formats: PNG, JPG, PDF, AI, PSD</li>
                    <li>Proper color profiles (CMYK preferred for print)</li>
                    <li>Text must be outlined or fonts included</li>
                </ul>

                <h2 class="text-xl font-semibold mb-4">3. Proofing and Approval</h2>
                <p class="mb-6">Digital proofs will be provided for customer approval. Customer is responsible for reviewing and approving all aspects of the proof including but not limited to spelling, layout, and color representation.</p>

                <h2 class="text-xl font-semibold mb-4">4. Color Accuracy</h2>
                <p class="mb-6">While we strive for color accuracy, printed colors may vary slightly from what is displayed on screen due to differences in monitors and printing processes. We recommend requesting a color proof for critical color matching.</p>

                <h2 class="text-xl font-semibold mb-4">5. Delivery Times</h2>
                <p class="mb-4">Delivery times are estimates and begin from the time of:</p>
                <ul class="list-disc pl-6 mb-6">
                    <li>Order confirmation</li>
                    <li>Receipt of print-ready artwork</li>
                    <li>Approval of proof (if applicable)</li>
                    <li>Receipt of full payment</li>
                </ul>

                <h2 class="text-xl font-semibold mb-4">6. Payment Terms</h2>
                <p class="mb-6">Payment is required before production begins unless other arrangements have been made. We accept cash, bank transfer, and major credit cards.</p>

                <h2 class="text-xl font-semibold mb-4">7. Quality Standards</h2>
                <p class="mb-6">We maintain high quality standards. However, minor variations in color, cutting, and finishing are normal in the printing industry and do not constitute grounds for rejection.</p>

                <h2 class="text-xl font-semibold mb-4">8. Liability</h2>
                <p class="mb-6">Our liability for any defective products is limited to reprinting or refunding the cost of the defective items. We are not responsible for consequential damages or losses.</p>

                <h2 class="text-xl font-semibold mb-4">9. Copyright and Intellectual Property</h2>
                <p class="mb-6">Customer warrants that they own all rights to the submitted artwork and content, or have proper authorization for its use. PrintBanner is not responsible for copyright infringement issues.</p>

                <h2 class="text-xl font-semibold mb-4">10. Cancellation Policy</h2>
                <p class="mb-6">Orders may be cancelled before production begins. Once production has started, cancellation may result in charges for work completed and materials used.</p>

                <div class="border-t border-gray-200 pt-6 mt-8">
                    <p class="text-sm text-gray-600">
                        Last updated: {{ date('F j, Y') }}<br>
                        For questions about these terms, please contact us at info@printbanner.com
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>