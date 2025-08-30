<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Display System - {{ config('app.name') }}</title>
    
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
    <section class="bg-gradient-to-r from-red-600 to-pink-600 py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">Display System</h1>
                    <p class="text-xl text-red-100 mb-8">
                        Complete display solutions including roll-up banners, X-banners, exhibition stands, and portable display systems. Perfect for events, trade shows, and retail environments.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-full px-4 py-2 text-white">
                            <i class="fas fa-check mr-2"></i>Portable Systems
                        </div>
                        <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-full px-4 py-2 text-white">
                            <i class="fas fa-tools mr-2"></i>Easy Setup
                        </div>
                        <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-full px-4 py-2 text-white">
                            <i class="fas fa-medal mr-2"></i>Professional Grade
                        </div>
                    </div>
                </div>
                <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-2xl p-8 text-center">
                    <div class="w-32 h-32 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-desktop text-6xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Need Display System?</h3>
                    <p class="text-red-100 mb-6">Get quote for your display requirements</p>
                    <a href="#quote" class="inline-block px-8 py-4 bg-white text-red-600 rounded-xl font-bold hover:bg-gray-100 transition-all">
                        Get Quote Now
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Types Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Display System Types</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Professional display systems for various applications and environments
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="product-hover bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-scroll text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Roll-Up Banner</h3>
                    <p class="text-gray-600 mb-4">Retractable banner stands perfect for events and presentations. Easy setup and transport.</p>
                    <div class="text-sm text-gray-500">
                        <div>• 85cm x 200cm standard</div>
                        <div>• Aluminum base</div>
                        <div>• Carry case included</div>
                    </div>
                    <div class="mt-4 text-blue-600 font-semibold">From RM 280</div>
                </div>

                <div class="product-hover bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-times text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">X-Banner Stand</h3>
                    <p class="text-gray-600 mb-4">Lightweight and economical display solution. Quick setup for temporary displays.</p>
                    <div class="text-sm text-gray-500">
                        <div>• 60cm x 160cm standard</div>
                        <div>• Fiber reinforced plastic</div>
                        <div>• Ultra lightweight</div>
                    </div>
                    <div class="mt-4 text-green-600 font-semibold">From RM 120</div>
                </div>

                <div class="product-hover bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-layer-group text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Pop-Up Display</h3>
                    <p class="text-gray-600 mb-4">Large format curved or straight pop-up displays for trade shows and exhibitions.</p>
                    <div class="text-sm text-gray-500">
                        <div>• 3x3m to 6x3m sizes</div>
                        <div>• Magnetic connections</div>
                        <div>• Wheeled carry case</div>
                    </div>
                    <div class="mt-4 text-purple-600 font-semibold">From RM 1,200</div>
                </div>

                <div class="product-hover bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-flag text-red-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Feather Flag</h3>
                    <p class="text-gray-600 mb-4">Eye-catching outdoor flags with various base options. Perfect for outdoor events.</p>
                    <div class="text-sm text-gray-500">
                        <div>• 2.5m to 5m height</div>
                        <div>• Various base options</div>
                        <div>• Weather resistant</div>
                    </div>
                    <div class="mt-4 text-red-600 font-semibold">From RM 180</div>
                </div>

                <div class="product-hover bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-store text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">A-Frame Board</h3>
                    <p class="text-gray-600 mb-4">Double-sided pavement signs ideal for retail stores and restaurants. Weather resistant.</p>
                    <div class="text-sm text-gray-500">
                        <div>• A1 & A0 sizes available</div>
                        <div>• Double-sided display</div>
                        <div>• Wind resistant design</div>
                    </div>
                    <div class="mt-4 text-yellow-600 font-semibold">From RM 250</div>
                </div>

                <div class="product-hover bg-gray-50 rounded-xl p-8 text-center">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-cubes text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Modular Display</h3>
                    <p class="text-gray-600 mb-4">Customizable modular systems for large exhibitions and permanent installations.</p>
                    <div class="text-sm text-gray-500">
                        <div>• Customizable sizes</div>
                        <div>• Professional grade</div>
                        <div>• Reusable system</div>
                    </div>
                    <div class="mt-4 text-indigo-600 font-semibold">From RM 2,500</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Why Choose Our Display Systems?</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Professional quality hardware with premium printing for maximum impact
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl p-8 text-center product-hover">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-tools text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Easy Setup</h3>
                    <p class="text-gray-600">Tool-free assembly with clear instructions. Setup in minutes without technical expertise.</p>
                </div>

                <div class="bg-white rounded-xl p-8 text-center product-hover">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-suitcase text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Portable Design</h3>
                    <p class="text-gray-600">Lightweight and compact with carrying cases. Perfect for traveling and multiple events.</p>
                </div>

                <div class="bg-white rounded-xl p-8 text-center product-hover">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shield-alt text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Durable Construction</h3>
                    <p class="text-gray-600">High-quality aluminum and steel construction for long-lasting professional use.</p>
                </div>

                <div class="bg-white rounded-xl p-8 text-center product-hover">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-eye text-red-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">High Impact Graphics</h3>
                    <p class="text-gray-600">Premium printing with vibrant colors and sharp details for maximum visual impact.</p>
                </div>

                <div class="bg-white rounded-xl p-8 text-center product-hover">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-recycle text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Reusable Graphics</h3>
                    <p class="text-gray-600">Easy graphic changes for different events. Extend the life of your display investment.</p>
                </div>

                <div class="bg-white rounded-xl p-8 text-center product-hover">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-dollar-sign text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4 text-gray-900">Cost Effective</h3>
                    <p class="text-gray-600">Great value for professional displays. Long-term investment for multiple events.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Applications Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Perfect For</h2>
                <p class="text-xl text-gray-600">Display systems suitable for various events and environments</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-handshake text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 text-sm">Trade Shows</h3>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-calendar text-green-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 text-sm">Exhibitions</h3>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-store text-purple-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 text-sm">Retail Stores</h3>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-presentation-screen text-red-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 text-sm">Conferences</h3>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-graduation-cap text-yellow-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 text-sm">Schools</h3>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-building text-indigo-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 text-sm">Offices</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="quote" class="py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Display System Pricing</h2>
                <p class="text-xl text-gray-600">Complete packages including hardware and professional printing</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-scroll text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Roll-Up Banner</h3>
                        <div class="text-3xl font-bold text-blue-600 mb-2">RM 280</div>
                        <div class="text-gray-600 text-sm">Complete Package</div>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-sm">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Premium aluminum base</span>
                        </li>
                        <li class="flex items-center text-sm">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>High-quality printing</span>
                        </li>
                        <li class="flex items-center text-sm">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Carrying case included</span>
                        </li>
                        <li class="flex items-center text-sm">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>85cm x 200cm standard</span>
                        </li>
                    </ul>
                    <button class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-all">
                        Order Now
                    </button>
                </div>

                <div class="bg-white rounded-xl shadow-sm border-2 border-red-500 p-8 relative">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                        <span class="bg-red-500 text-white px-4 py-2 rounded-full text-sm font-bold">POPULAR</span>
                    </div>
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-layer-group text-red-600 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Pop-Up Display</h3>
                        <div class="text-3xl font-bold text-red-600 mb-2">RM 1,200</div>
                        <div class="text-gray-600 text-sm">3x3m Package</div>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-sm">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Curved or straight options</span>
                        </li>
                        <li class="flex items-center text-sm">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Magnetic connections</span>
                        </li>
                        <li class="flex items-center text-sm">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Wheeled carry case</span>
                        </li>
                        <li class="flex items-center text-sm">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Professional setup service</span>
                        </li>
                    </ul>
                    <button class="w-full px-6 py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition-all">
                        Order Now
                    </button>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-cubes text-purple-600 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Custom Display</h3>
                        <div class="text-3xl font-bold text-purple-600 mb-2">Custom</div>
                        <div class="text-gray-600 text-sm">Quote Based</div>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-sm">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Customized dimensions</span>
                        </li>
                        <li class="flex items-center text-sm">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Professional consultation</span>
                        </li>
                        <li class="flex items-center text-sm">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Design services included</span>
                        </li>
                        <li class="flex items-center text-sm">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Installation support</span>
                        </li>
                    </ul>
                    <button class="w-full px-6 py-3 bg-purple-600 text-white rounded-lg font-semibold hover:bg-purple-700 transition-all">
                        Get Quote
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-xl p-8 shadow-sm border border-gray-200">
                <h3 class="text-xl font-bold text-gray-900 mb-6 text-center">Request Display System Quote</h3>
                <form class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Display Type</label>
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                            <option>Roll-Up Banner</option>
                            <option>X-Banner Stand</option>
                            <option>Pop-Up Display</option>
                            <option>Feather Flag</option>
                            <option>A-Frame Board</option>
                            <option>Modular Display</option>
                            <option>Custom Solution</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                        <input type="number" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Event Date</label>
                        <input type="date" class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Usage Environment</label>
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                            <option>Indoor</option>
                            <option>Outdoor</option>
                            <option>Both Indoor/Outdoor</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Project Details</label>
                        <textarea rows="4" placeholder="Tell us about your event, display requirements, and any special needs..." class="w-full px-4 py-3 border border-gray-300 rounded-lg"></textarea>
                    </div>
                    <div class="md:col-span-2 text-center">
                        <button type="submit" class="px-8 py-4 bg-red-600 text-white rounded-xl font-bold hover:bg-red-700 transition-all">
                            <i class="fas fa-calculator mr-2"></i>Get Display Quote
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-red-600 to-pink-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Professional Display Solutions</h2>
            <p class="text-xl text-red-100 mb-8">
                Complete display systems with professional setup and support. Make your next event unforgettable!
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/contact" class="px-8 py-4 bg-white text-red-600 rounded-xl font-bold hover:bg-gray-100 transition-all">
                    <i class="fas fa-phone mr-2"></i>Contact Us
                </a>
                <a href="/templates" class="px-8 py-4 border-2 border-white text-white rounded-xl font-bold hover:bg-white hover:text-red-600 transition-all">
                    <i class="fas fa-images mr-2"></i>Design Templates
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
                    <p class="text-gray-400">Professional printing and display solutions for all your business needs.</p>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Products</h3>
                    <ul class="space-y-2">
                        <li><a href="/products/inkjet-printing" class="text-gray-400 hover:text-white transition-colors">Inkjet Printing</a></li>
                        <li><a href="/products/mounting" class="text-gray-400 hover:text-white transition-colors">Mounting</a></li>
                        <li><a href="/products/display-system" class="text-red-400">Display System</a></li>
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