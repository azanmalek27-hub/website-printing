<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Guide - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>* { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <a href="/" class="flex items-center space-x-4 hover:opacity-80 transition-opacity">
                    <i class="fas fa-print text-2xl text-purple-600"></i>
                    <span class="text-2xl font-bold text-gray-900">PrintBanner</span>
                </a>
                <nav class="hidden md:flex space-x-8">
                    <a href="/" class="text-gray-600 hover:text-purple-600 transition-colors">Home</a>
                    <a href="/#services" class="text-gray-600 hover:text-purple-600 transition-colors">Products</a>
                    <a href="/#pricing" class="text-gray-600 hover:text-purple-600 transition-colors">Pricing</a>
                    <a href="/#about" class="text-gray-600 hover:text-purple-600 transition-colors">About</a>
                </nav>
                <div class="flex space-x-4">
                    <a href="/login" class="px-4 py-2 text-purple-600 border border-purple-600 rounded-lg hover:bg-purple-600 hover:text-white transition-all">Login</a>
                    <a href="/register" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-all">Get Started</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-purple-600 to-indigo-600 py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">User Guide</h1>
            <p class="text-xl text-purple-100 max-w-2xl mx-auto">
                Step-by-step guide to help you create amazing prints with ease. From choosing your product to receiving your order.
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Getting Started -->
            <div class="mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">Getting Started</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-white font-bold text-2xl">1</span>
                        </div>
                        <h3 class="text-xl font-bold mb-4 text-gray-900">Choose Your Product</h3>
                        <p class="text-gray-600">Browse our product categories and select the banner type, size, and material that best suits your needs.</p>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-teal-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-white font-bold text-2xl">2</span>
                        </div>
                        <h3 class="text-xl font-bold mb-4 text-gray-900">Upload Your Design</h3>
                        <p class="text-gray-600">Upload your artwork file or choose from our professional templates and customize them to your liking.</p>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-red-500 to-pink-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-white font-bold text-2xl">3</span>
                        </div>
                        <h3 class="text-xl font-bold mb-4 text-gray-900">Place Your Order</h3>
                        <p class="text-gray-600">Review your design, select delivery options, complete payment, and we'll handle the rest with fast delivery.</p>
                    </div>
                </div>
            </div>

            <!-- Detailed Guide -->
            <div class="space-y-16">
                
                <!-- File Requirements -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">File Requirements</h2>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-4">Accepted Formats</h3>
                                <ul class="space-y-3">
                                    <li class="flex items-center">
                                        <i class="fas fa-check text-green-500 mr-3"></i>
                                        <span>PDF (Recommended)</span>
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check text-green-500 mr-3"></i>
                                        <span>AI (Adobe Illustrator)</span>
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check text-green-500 mr-3"></i>
                                        <span>PSD (Adobe Photoshop)</span>
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check text-green-500 mr-3"></i>
                                        <span>JPG/PNG (High resolution)</span>
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-check text-green-500 mr-3"></i>
                                        <span>SVG (Vector format)</span>
                                    </li>
                                </ul>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-4">Quality Guidelines</h3>
                                <ul class="space-y-3">
                                    <li class="flex items-center">
                                        <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                                        <span>Minimum 300 DPI resolution</span>
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                                        <span>CMYK color mode preferred</span>
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                                        <span>Include 3mm bleed area</span>
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                                        <span>Maximum file size: 100MB</span>
                                    </li>
                                    <li class="flex items-center">
                                        <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                                        <span>Embed all fonts and images</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Size Guide -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">Size Guide</h2>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Product Type</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Common Sizes</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Custom Size</th>
                                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Recommended DPI</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">Banner</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">3x6ft, 4x8ft, 5x10ft</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">Available</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">150-300 DPI</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">Poster</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">A3, A2, A1, A0</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">Available</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">300 DPI</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">Sticker</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">A4, A3, Custom die-cut</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">Available</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">300-600 DPI</td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">Backdrop</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">8x8ft, 10x8ft, 10x10ft</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">Available</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">150 DPI</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Ordering Process -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">Ordering Process</h2>
                    <div class="space-y-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                        <span class="text-purple-600 font-bold text-sm">1</span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Product Selection</h3>
                                    <p class="text-gray-600">Choose your product type, material, and size from our extensive catalog.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                        <span class="text-purple-600 font-bold text-sm">2</span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Design Upload</h3>
                                    <p class="text-gray-600">Upload your artwork or select from our template library. Our system will automatically check your file quality.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                        <span class="text-purple-600 font-bold text-sm">3</span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Review & Approve</h3>
                                    <p class="text-gray-600">Review your order details, preview the final design, and approve the digital proof before printing.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                        <span class="text-purple-600 font-bold text-sm">4</span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Payment & Delivery</h3>
                                    <p class="text-gray-600">Complete your payment using our secure checkout and select your preferred delivery method.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment & Delivery -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">Payment & Delivery</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Payment Methods</h3>
                            <ul class="space-y-3">
                                <li class="flex items-center">
                                    <i class="fas fa-university text-blue-500 mr-3"></i>
                                    <span>FPX Online Banking</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-credit-card text-green-500 mr-3"></i>
                                    <span>Credit/Debit Cards</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-qrcode text-purple-500 mr-3"></i>
                                    <span>QR Pay (Touch 'n Go, GrabPay)</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-money-bill text-red-500 mr-3"></i>
                                    <span>Bank Transfer</span>
                                </li>
                            </ul>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Delivery Options</h3>
                            <ul class="space-y-3">
                                <li class="flex items-center">
                                    <i class="fas fa-store text-blue-500 mr-3"></i>
                                    <span>Self Collection (FREE)</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-shipping-fast text-green-500 mr-3"></i>
                                    <span>Same-day Delivery (KL/Selangor)</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-truck text-purple-500 mr-3"></i>
                                    <span>Nationwide Courier</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-clock text-red-500 mr-3"></i>
                                    <span>Express 24-48 hours</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

            <!-- CTA Section -->
            <div class="text-center mt-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Ready to Get Started?</h2>
                <p class="text-xl text-gray-600 mb-8">Browse our products and start creating your perfect banner today!</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/products" class="px-8 py-4 bg-purple-600 text-white rounded-xl font-bold text-lg hover:bg-purple-700 transition-all">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Browse Products
                    </a>
                    <a href="/templates" class="px-8 py-4 border-2 border-purple-600 text-purple-600 rounded-xl font-bold text-lg hover:bg-purple-600 hover:text-white transition-all">
                        <i class="fas fa-images mr-2"></i>
                        View Templates
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <a href="/" class="flex items-center space-x-3 mb-4 hover:opacity-80 transition-opacity">
                        <i class="fas fa-print text-2xl text-purple-400"></i>
                        <span class="text-xl font-bold">PrintBanner</span>
                    </a>
                    <p class="text-gray-400">Professional printing services for all your business needs.</p>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-400 hover:text-white transition-colors">Home</a></li>
                        <li><a href="/templates" class="text-gray-400 hover:text-white transition-colors">Templates</a></li>
                        <li><a href="/faq" class="text-gray-400 hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="/contact" class="text-gray-400 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Support</h3>
                    <ul class="space-y-2">
                        <li><a href="/user-guide" class="text-gray-400 hover:text-white transition-colors">User Guide</a></li>
                        <li><a href="/company-profile" class="text-gray-400 hover:text-white transition-colors">About Us</a></li>
                        <li><a href="/terms" class="text-gray-400 hover:text-white transition-colors">Terms of Service</a></li>
                        <li><a href="/privacy" class="text-gray-400 hover:text-white transition-colors">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Contact Info</h3>
                    <div class="space-y-2 text-gray-400">
                        <p><i class="fas fa-phone mr-2"></i>+60 3-1234 5678</p>
                        <p><i class="fas fa-envelope mr-2"></i>info@printbanner.my</p>
                        <p><i class="fas fa-map-marker-alt mr-2"></i>Puchong, Selangor</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} PrintBanner. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>