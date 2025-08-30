<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mounting Services - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: 'Inter', sans-serif; }
        .product-hover {
            transition: all 0.3s ease;
        }
        .product-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
    </style>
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
                    <a href="/#services" class="text-purple-600 font-medium">Products</a>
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
    <section class="bg-gradient-to-r from-green-600 to-teal-600 py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">Mounting Services</h1>
                    <p class="text-xl text-green-100 mb-8">
                        Professional mounting services on various substrates including foam board, PVC, aluminum composite, and more. Perfect for displays, signage, and presentations.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-full px-4 py-2 text-white">
                            <i class="fas fa-check mr-2"></i>Precision Mounting
                        </div>
                        <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-full px-4 py-2 text-white">
                            <i class="fas fa-layer-group mr-2"></i>Various Materials
                        </div>
                        <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-full px-4 py-2 text-white">
                            <i class="fas fa-shield-alt mr-2"></i>Bubble Free
                        </div>
                    </div>
                </div>
                <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-2xl p-8 text-center">
                    <div class="w-32 h-32 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-layer-group text-6xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Need Mounting?</h3>
                    <p class="text-green-100 mb-6">Get instant quote for your mounting project</p>
                    <a href="#quote" class="inline-block px-8 py-4 bg-white text-green-600 rounded-xl font-bold hover:bg-gray-100 transition-all">
                        Get Quote Now
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Materials Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Mounting Materials Available</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    We offer mounting on various high-quality substrates to meet your specific requirements
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="product-hover bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-square text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Foam Board</h3>
                    <p class="text-gray-600 mb-4">Lightweight and cost-effective, perfect for indoor displays and presentations.</p>
                    <div class="text-sm text-gray-500">
                        <div>• 5mm thickness</div>
                        <div>• Smooth white surface</div>
                        <div>• Indoor use</div>
                    </div>
                </div>

                <div class="product-hover bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shield-alt text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">PVC Board</h3>
                    <p class="text-gray-600 mb-4">Durable and waterproof, ideal for outdoor signage and long-term displays.</p>
                    <div class="text-sm text-gray-500">
                        <div>• 3mm & 5mm options</div>
                        <div>• Weather resistant</div>
                        <div>• Indoor/Outdoor use</div>
                    </div>
                </div>

                <div class="product-hover bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-gem text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Aluminum Composite</h3>
                    <p class="text-gray-600 mb-4">Premium material for professional signage with excellent durability.</p>
                    <div class="text-sm text-gray-500">
                        <div>• 3mm thickness</div>
                        <div>• Fire resistant</div>
                        <div>• Professional grade</div>
                    </div>
                </div>

                <div class="product-hover bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-mountain text-red-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Corrugated Plastic</h3>
                    <p class="text-gray-600 mb-4">Lightweight yet strong, perfect for temporary outdoor signage.</p>
                    <div class="text-sm text-gray-500">
                        <div>• 4mm thickness</div>
                        <div>• Lightweight</div>
                        <div>• Cost effective</div>
                    </div>
                </div>

                <div class="product-hover bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-sticky-note text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Self-Adhesive Vinyl</h3>
                    <p class="text-gray-600 mb-4">Direct application to walls, windows, and smooth surfaces.</p>
                    <div class="text-sm text-gray-500">
                        <div>• Removable options</div>
                        <div>• Various finishes</div>
                        <div>• Easy application</div>
                    </div>
                </div>

                <div class="product-hover bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-cubes text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Acrylic Glass</h3>
                    <p class="text-gray-600 mb-4">Premium clear or frosted acrylic for high-end displays and signage.</p>
                    <div class="text-sm text-gray-500">
                        <div>• 3mm & 5mm options</div>
                        <div>• Crystal clear</div>
                        <div>• Premium finish</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Mounting Process</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Professional mounting process ensures bubble-free, perfectly aligned results every time
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-green-600 font-bold text-xl">1</span>
                    </div>
                    <h3 class="text-lg font-bold mb-4 text-gray-900">Material Preparation</h3>
                    <p class="text-gray-600">Clean and prepare the mounting substrate ensuring perfect surface conditions.</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-blue-600 font-bold text-xl">2</span>
                    </div>
                    <h3 class="text-lg font-bold mb-4 text-gray-900">Precision Alignment</h3>
                    <p class="text-gray-600">Carefully position your print with professional alignment tools for perfect placement.</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-purple-600 font-bold text-xl">3</span>
                    </div>
                    <h3 class="text-lg font-bold mb-4 text-gray-900">Bubble-Free Application</h3>
                    <p class="text-gray-600">Apply using professional techniques to eliminate air bubbles and wrinkles.</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-red-600 font-bold text-xl">4</span>
                    </div>
                    <h3 class="text-lg font-bold mb-4 text-gray-900">Quality Check</h3>
                    <p class="text-gray-600">Final inspection and trimming to ensure perfect finish and professional results.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Applications Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Popular Applications</h2>
                <p class="text-xl text-gray-600">Perfect mounting solutions for various display and signage needs</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-gray-50 rounded-xl p-8 text-center product-hover">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-store text-blue-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Retail Displays</h3>
                    <p class="text-gray-600 text-sm">Point-of-sale displays, promotional signs, and in-store marketing materials.</p>
                </div>

                <div class="bg-gray-50 rounded-xl p-8 text-center product-hover">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-presentation-screen text-green-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Presentations</h3>
                    <p class="text-gray-600 text-sm">Corporate presentations, trade show displays, and conference materials.</p>
                </div>

                <div class="bg-gray-50 rounded-xl p-8 text-center product-hover">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-image text-purple-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Art & Photography</h3>
                    <p class="text-gray-600 text-sm">Photo mounting, artwork displays, and gallery exhibitions.</p>
                </div>

                <div class="bg-gray-50 rounded-xl p-8 text-center product-hover">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-building text-red-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Office Signage</h3>
                    <p class="text-gray-600 text-sm">Directory signs, wayfinding, and corporate branding displays.</p>
                </div>

                <div class="bg-gray-50 rounded-xl p-8 text-center product-hover">
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-graduation-cap text-yellow-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Educational Displays</h3>
                    <p class="text-gray-600 text-sm">School posters, educational charts, and classroom displays.</p>
                </div>

                <div class="bg-gray-50 rounded-xl p-8 text-center product-hover">
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-calendar text-indigo-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Event Graphics</h3>
                    <p class="text-gray-600 text-sm">Exhibition stands, event backdrops, and temporary installations.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="quote" class="py-20 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Mounting Pricing</h2>
                <p class="text-xl text-gray-600">Competitive rates for professional mounting services</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <div class="text-center">
                    <div class="bg-blue-100 rounded-xl p-6">
                        <div class="text-2xl font-bold text-blue-600 mb-2">RM 15</div>
                        <div class="text-gray-600 text-sm">per sqft</div>
                        <div class="text-xs text-gray-500 mt-2">Foam Board</div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="bg-green-100 rounded-xl p-6">
                        <div class="text-2xl font-bold text-green-600 mb-2">RM 25</div>
                        <div class="text-gray-600 text-sm">per sqft</div>
                        <div class="text-xs text-gray-500 mt-2">PVC Board</div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="bg-purple-100 rounded-xl p-6">
                        <div class="text-2xl font-bold text-purple-600 mb-2">RM 45</div>
                        <div class="text-gray-600 text-sm">per sqft</div>
                        <div class="text-xs text-gray-500 mt-2">Aluminum Composite</div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="bg-red-100 rounded-xl p-6">
                        <div class="text-2xl font-bold text-red-600 mb-2">Custom</div>
                        <div class="text-gray-600 text-sm">Quote</div>
                        <div class="text-xs text-gray-500 mt-2">Special Materials</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-8 shadow-sm border border-gray-200">
                <h3 class="text-xl font-bold text-gray-900 mb-6 text-center">Request Mounting Quote</h3>
                <form class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Width (mm)</label>
                        <input type="number" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Height (mm)</label>
                        <input type="number" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                        <input type="number" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mounting Material</label>
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                            <option>Foam Board 5mm</option>
                            <option>PVC Board 3mm</option>
                            <option>PVC Board 5mm</option>
                            <option>Aluminum Composite 3mm</option>
                            <option>Corrugated Plastic 4mm</option>
                            <option>Acrylic Glass 3mm</option>
                            <option>Self-Adhesive Vinyl</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Special Requirements</label>
                        <textarea rows="4" placeholder="Special cutting, shapes, or finishing requirements..." class="w-full px-4 py-3 border border-gray-300 rounded-lg"></textarea>
                    </div>
                    <div class="md:col-span-2 text-center">
                        <button type="submit" class="px-8 py-4 bg-green-600 text-white rounded-xl font-bold hover:bg-green-700 transition-all">
                            <i class="fas fa-calculator mr-2"></i>Get Mounting Quote
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-green-600 to-teal-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Professional Mounting Services</h2>
            <p class="text-xl text-green-100 mb-8">
                Expert mounting with precision application and quality guarantee. Contact us for your project requirements!
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/contact" class="px-8 py-4 bg-white text-green-600 rounded-xl font-bold hover:bg-gray-100 transition-all">
                    <i class="fas fa-phone mr-2"></i>Contact Us
                </a>
                <a href="/products/inkjet-printing" class="px-8 py-4 border-2 border-white text-white rounded-xl font-bold hover:bg-white hover:text-green-600 transition-all">
                    <i class="fas fa-print mr-2"></i>Printing Services
                </a>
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
                    <p class="text-gray-400">Professional printing and mounting services for all your business needs.</p>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Products</h3>
                    <ul class="space-y-2">
                        <li><a href="/products/inkjet-printing" class="text-gray-400 hover:text-white transition-colors">Inkjet Printing</a></li>
                        <li><a href="/products/mounting" class="text-green-400">Mounting</a></li>
                        <li><a href="/products/display-system" class="text-gray-400 hover:text-white transition-colors">Display System</a></li>
                        <li><a href="/products/acrylic-sheet" class="text-gray-400 hover:text-white transition-colors">Acrylic Sheet</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Support</h3>
                    <ul class="space-y-2">
                        <li><a href="/user-guide" class="text-gray-400 hover:text-white transition-colors">User Guide</a></li>
                        <li><a href="/faq" class="text-gray-400 hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="/contact" class="text-gray-400 hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="/templates" class="text-gray-400 hover:text-white transition-colors">Templates</a></li>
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