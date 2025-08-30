<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Banner Printing System') }}</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        
        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <style>
            * { font-family: 'Inter', sans-serif; }
            .hero-gradient {
                background: linear-gradient(135deg, #1a1a2e 0%, #16213e 25%, #e94560 75%, #ff6b6b 100%);
            }
            .printing-gradient {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            }
            .glass {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }
            .hover-lift {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .hover-lift:hover {
                transform: translateY(-8px);
                box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            }
            .floating {
                animation: floating 4s ease-in-out infinite;
            }
            @keyframes floating {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                25% { transform: translateY(-10px) rotate(1deg); }
                75% { transform: translateY(-5px) rotate(-1deg); }
            }
            .glow-effect {
                box-shadow: 0 0 20px rgba(233, 69, 96, 0.3);
            }
            .premium-card {
                background: linear-gradient(145deg, #ffffff, #f8fafc);
                border: 1px solid rgba(0,0,0,0.05);
            }
            .text-gradient {
                background: linear-gradient(135deg, #e94560, #ff6b6b);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            .service-hover {
                transition: all 0.3s ease;
            }
            .service-hover:hover {
                transform: translateY(-5px) scale(1.02);
                box-shadow: 0 20px 40px rgba(233, 69, 96, 0.1);
            }
        </style>
    </head>
    <body class="antialiased">
        <!-- Header -->
        <header class="fixed top-0 w-full z-50 glass">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-6">
                    <a href="/" class="flex items-center space-x-4 hover:opacity-80 transition-opacity">
                        <i class="fas fa-print text-2xl text-white"></i>
                        <span class="text-2xl font-bold text-white">PrintBanner</span>
                    </a>
                    <nav class="hidden md:flex space-x-8">
                        <a href="#" class="text-white hover:text-gray-200 transition-colors font-medium">
                            <i class="fas fa-home mr-1"></i>Home
                        </a>
                        <a href="#services" class="text-white hover:text-gray-200 transition-colors font-medium">
                            <i class="fas fa-box mr-1"></i>Products
                        </a>
                        <a href="#pricing" class="text-white hover:text-gray-200 transition-colors font-medium">
                            <i class="fas fa-tags mr-1"></i>Pricing
                        </a>
                        <a href="#about" class="text-white hover:text-gray-200 transition-colors font-medium">
                            <i class="fas fa-info-circle mr-1"></i>About
                        </a>
                    </nav>
                    <div class="flex items-center space-x-4">
                        <!-- Mobile Menu Button -->
                        <button class="md:hidden text-white text-2xl" onclick="toggleMobileMenu()">
                            <i class="fas fa-bars"></i>
                        </button>
                        
                        <!-- Auth Buttons -->
                        <div class="flex space-x-4">
                            <a href="/login" class="px-4 py-2 text-white border border-white rounded-lg hover:bg-white hover:text-purple-600 transition-all">Login</a>
                            <a href="/register" class="px-4 py-2 bg-white text-purple-600 rounded-lg hover:bg-gray-100 transition-all font-medium">Get Started</a>
                        </div>
                    </div>
                </div>
                
                <!-- Mobile Navigation Menu -->
                <div id="mobileMenu" class="md:hidden hidden bg-black bg-opacity-90 backdrop-blur-sm">
                    <div class="px-4 py-6 space-y-4">
                        <a href="#" class="block text-white hover:text-gray-200 transition-colors font-medium py-2">
                            <i class="fas fa-home mr-2"></i>Home
                        </a>
                        <a href="#services" class="block text-white hover:text-gray-200 transition-colors font-medium py-2">
                            <i class="fas fa-box mr-2"></i>Products
                        </a>
                        <a href="#pricing" class="block text-white hover:text-gray-200 transition-colors font-medium py-2">
                            <i class="fas fa-tags mr-2"></i>Pricing
                        </a>
                        <a href="#about" class="block text-white hover:text-gray-200 transition-colors font-medium py-2">
                            <i class="fas fa-info-circle mr-2"></i>About
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="hero-gradient min-h-screen flex items-center relative overflow-hidden">
            <!-- Animated Background Elements -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-white opacity-10 rounded-full floating"></div>
                <div class="absolute top-40 -left-40 w-60 h-60 bg-white opacity-5 rounded-full floating" style="animation-delay: 1s;"></div>
                <div class="absolute bottom-40 right-1/4 w-40 h-40 bg-white opacity-10 rounded-full floating" style="animation-delay: 2s;"></div>
            </div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center">
                    <div class="mb-8">
                        <h1 class="text-5xl md:text-7xl font-black text-white mb-6 leading-tight">
                            Premium<br>
                            <span class="text-gradient">PrintBanner Studio</span>
                        </h1>
                        <p class="text-xl md:text-2xl text-white opacity-90 max-w-3xl mx-auto leading-relaxed">
                            Create stunning banners with our advanced online printing system. 
                            Fast, affordable, and professional quality guaranteed.
                        </p>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16">
                        <a href="/products" class="px-8 py-4 bg-gradient-to-r from-pink-500 to-red-500 text-white rounded-xl font-bold text-lg hover:from-pink-600 hover:to-red-600 hover-lift glow-effect inline-flex items-center justify-center">
                            <i class="fas fa-shopping-cart mr-2"></i>
                            Order Now
                        </a>
                        <a href="#services" class="px-8 py-4 border-2 border-white text-white rounded-xl font-semibold text-lg hover:bg-white hover:text-red-500 hover-lift inline-flex items-center justify-center">
                            <i class="fas fa-palette mr-2"></i>
                            Browse Products
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-4xl mx-auto">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-white mb-2">10K+</div>
                            <div class="text-white opacity-80">Happy Customers</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-white mb-2">50+</div>
                            <div class="text-white opacity-80">Material Options</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-white mb-2">24h</div>
                            <div class="text-white opacity-80">Fast Delivery</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-white mb-2">99%</div>
                            <div class="text-white opacity-80">Satisfaction Rate</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Products Section -->
        <section id="services" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Our Products</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Complete printing and display solutions for all your business needs
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <a href="/products/inkjet-printing" class="premium-card rounded-2xl p-8 service-hover block group">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mb-6">
                            <i class="fas fa-print text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-4 text-gray-900 group-hover:text-purple-600 transition-colors">Inkjet Printing</h3>
                        <p class="text-gray-600">High-quality large format inkjet printing for banners, posters, and signage</p>
                        <div class="mt-4 flex items-center">
                            <span class="text-blue-500 font-semibold">Learn More</span>
                            <i class="fas fa-arrow-right text-blue-500 ml-2 group-hover:translate-x-2 transition-transform"></i>
                        </div>
                    </a>
                    
                    <a href="/products/mounting" class="premium-card rounded-2xl p-8 service-hover block group">
                        <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-teal-600 rounded-xl flex items-center justify-center mb-6">
                            <i class="fas fa-layer-group text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-4 text-gray-900 group-hover:text-green-600 transition-colors">Mounting</h3>
                        <p class="text-gray-600">Professional mounting services on various materials including foam board and PVC</p>
                        <div class="mt-4 flex items-center">
                            <span class="text-green-500 font-semibold">Learn More</span>
                            <i class="fas fa-arrow-right text-green-500 ml-2 group-hover:translate-x-2 transition-transform"></i>
                        </div>
                    </a>
                    
                    <a href="/products/display-system" class="premium-card rounded-2xl p-8 service-hover block group">
                        <div class="w-16 h-16 bg-gradient-to-r from-red-500 to-pink-600 rounded-xl flex items-center justify-center mb-6">
                            <i class="fas fa-desktop text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-4 text-gray-900 group-hover:text-red-600 transition-colors">Display System</h3>
                        <p class="text-gray-600">Complete display solutions including roll-up banners, X-banners, and exhibition stands</p>
                        <div class="mt-4 flex items-center">
                            <span class="text-red-500 font-semibold">Learn More</span>
                            <i class="fas fa-arrow-right text-red-500 ml-2 group-hover:translate-x-2 transition-transform"></i>
                        </div>
                    </a>
                    
                    <a href="/products/acrylic-sheet" class="premium-card rounded-2xl p-8 service-hover block group">
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center mb-6">
                            <i class="fas fa-square text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-4 text-gray-900 group-hover:text-purple-600 transition-colors">Acrylic Sheet</h3>
                        <p class="text-gray-600">Premium acrylic sheets for signage, displays, and architectural applications</p>
                        <div class="mt-4 flex items-center">
                            <span class="text-purple-500 font-semibold">Learn More</span>
                            <i class="fas fa-arrow-right text-purple-500 ml-2 group-hover:translate-x-2 transition-transform"></i>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- Pricing Section -->
        <section id="pricing" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Transparent Pricing</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Professional quality printing at competitive prices with no hidden fees
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Basic Plan -->
                    <div class="premium-card rounded-2xl p-8 text-center service-hover">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-print text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 text-gray-900">Standard</h3>
                        <div class="text-4xl font-bold text-blue-600 mb-4">RM 8<span class="text-lg text-gray-500">/sqft</span></div>
                        <ul class="space-y-3 mb-8 text-left">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>High-quality vinyl material</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>300 DPI resolution</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>3-5 business days</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Free design consultation</span>
                            </li>
                        </ul>
                        <a href="/products" class="w-full inline-block px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-all">
                            Get Started
                        </a>
                    </div>

                    <!-- Premium Plan -->
                    <div class="premium-card rounded-2xl p-8 text-center service-hover border-2 border-purple-500 relative">
                        <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                            <span class="bg-purple-500 text-white px-4 py-2 rounded-full text-sm font-bold">MOST POPULAR</span>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-xl flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-crown text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 text-gray-900">Premium</h3>
                        <div class="text-4xl font-bold text-purple-600 mb-4">RM 12<span class="text-lg text-gray-500">/sqft</span></div>
                        <ul class="space-y-3 mb-8 text-left">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Premium eco-solvent material</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>1440 DPI ultra HD resolution</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>24-48 hours express</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Free professional design</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Free delivery (Klang Valley)</span>
                            </li>
                        </ul>
                        <a href="/products" class="w-full inline-block px-6 py-3 bg-purple-600 text-white rounded-lg font-semibold hover:bg-purple-700 transition-all">
                            Choose Premium
                        </a>
                    </div>

                    <!-- Enterprise Plan -->
                    <div class="premium-card rounded-2xl p-8 text-center service-hover">
                        <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-teal-600 rounded-xl flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-building text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 text-gray-900">Enterprise</h3>
                        <div class="text-4xl font-bold text-green-600 mb-4">Custom<span class="text-lg text-gray-500"> Quote</span></div>
                        <ul class="space-y-3 mb-8 text-left">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Premium materials & finishes</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Bulk order discounts</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Dedicated account manager</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Priority production queue</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Nationwide delivery</span>
                            </li>
                        </ul>
                        <a href="#contact" class="w-full inline-block px-6 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition-all">
                            Contact Sales
                        </a>
                    </div>
                </div>

                <div class="text-center mt-12">
                    <p class="text-gray-600 mb-4">Need a custom quote? We offer volume discounts for large orders.</p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="/user-guide" class="text-purple-600 hover:text-purple-800 font-medium">
                            <i class="fas fa-book mr-1"></i>User Guide
                        </a>
                        <span class="text-gray-300">|</span>
                        <a href="/templates" class="text-purple-600 hover:text-purple-800 font-medium">
                            <i class="fas fa-images mr-1"></i>Browse Templates
                        </a>
                        <span class="text-gray-300">|</span>
                        <a href="/faq" class="text-purple-600 hover:text-purple-800 font-medium">
                            <i class="fas fa-question-circle mr-1"></i>FAQ
                        </a>
                        <span class="text-gray-300">|</span>
                        <a href="/contact" class="text-purple-600 hover:text-purple-800 font-medium">
                            <i class="fas fa-envelope mr-1"></i>Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">About PrintBanner</h2>
                        <p class="text-xl text-gray-600 mb-6">
                            Malaysia's leading online printing platform with over 10 years of experience in professional banner and signage printing.
                        </p>
                        <p class="text-gray-600 mb-8">
                            We've served over 10,000 customers nationwide, from small businesses to large corporations, 
                            delivering exceptional quality at competitive prices with our state-of-the-art printing technology.
                        </p>
                        
                        <div class="flex flex-wrap gap-4 mb-8">
                            <a href="/company-profile" class="inline-flex items-center px-6 py-3 bg-purple-600 text-white rounded-lg font-semibold hover:bg-purple-700 transition-all">
                                <i class="fas fa-building mr-2"></i>
                                Company Profile
                            </a>
                            <a href="/contact" class="inline-flex items-center px-6 py-3 border-2 border-purple-600 text-purple-600 rounded-lg font-semibold hover:bg-purple-600 hover:text-white transition-all">
                                <i class="fas fa-envelope mr-2"></i>
                                Contact Us
                            </a>
                        </div>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-purple-600 mb-2">10+</div>
                                <div class="text-gray-600 text-sm">Years Experience</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-blue-600 mb-2">10K+</div>
                                <div class="text-gray-600 text-sm">Happy Customers</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-green-600 mb-2">50+</div>
                                <div class="text-gray-600 text-sm">Team Members</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-red-600 mb-2">24/7</div>
                                <div class="text-gray-600 text-sm">Support</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="premium-card rounded-2xl p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Why Choose Us?</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-4 mt-1">
                                    <i class="fas fa-medal text-purple-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-1">Premium Quality</h4>
                                    <p class="text-gray-600 text-sm">State-of-the-art printing technology with vibrant, long-lasting colors</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-4 mt-1">
                                    <i class="fas fa-shipping-fast text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-1">Fast Delivery</h4>
                                    <p class="text-gray-600 text-sm">Express 24-48 hour service available nationwide</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-4 mt-1">
                                    <i class="fas fa-dollar-sign text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-1">Competitive Pricing</h4>
                                    <p class="text-gray-600 text-sm">Best value for money with bulk order discounts</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-4 mt-1">
                                    <i class="fas fa-headset text-red-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-1">Expert Support</h4>
                                    <p class="text-gray-600 text-sm">Professional design consultation and customer service</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Admin/User Quick Access -->
        <section class="py-20 bg-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-4xl font-bold text-gray-900 mb-8">Access Your Account</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-gradient-to-br from-purple-600 to-blue-600 rounded-2xl p-8 text-white hover-lift">
                        <i class="fas fa-user-shield text-4xl mb-4"></i>
                        <h3 class="text-2xl font-semibold mb-4">Admin Panel</h3>
                        <p class="mb-6 opacity-90">Manage orders, customers, and system settings</p>
                        <a href="/admin/login" class="inline-block px-6 py-3 bg-white text-purple-600 rounded-lg font-semibold hover:bg-gray-100 transition-all">
                            Admin Login
                        </a>
                    </div>
                    
                    <div class="bg-gradient-to-br from-green-600 to-teal-600 rounded-2xl p-8 text-white hover-lift">
                        <i class="fas fa-user text-4xl mb-4"></i>
                        <h3 class="text-2xl font-semibold mb-4">Customer Portal</h3>
                        <p class="mb-6 opacity-90">Track orders, manage profile, and order history</p>
                        <a href="/login" class="inline-block px-6 py-3 bg-white text-green-600 rounded-lg font-semibold hover:bg-gray-100 transition-all">
                            Customer Login
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- System Status -->
        <section class="py-8 bg-gray-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="flex items-center space-x-4 mb-4 md:mb-0">
                        <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                        <span class="text-white">System Status: Online</span>
                    </div>
                    <div class="text-gray-400 text-sm">
                        Laravel {{ app()->version() }} • PHP {{ phpversion() }}
                    </div>
                </div>
            </div>
        </section>

        <!-- Scripts -->
        <script>
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                        // Close mobile menu if open
                        const mobileMenu = document.getElementById('mobileMenu');
                        if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                            mobileMenu.classList.add('hidden');
                        }
                    }
                });
            });

            // Toggle mobile menu
            function toggleMobileMenu() {
                const menu = document.getElementById('mobileMenu');
                menu.classList.toggle('hidden');
            }

            // Toggle FAQ items
            function toggleFAQ(id) {
                const content = document.getElementById(id);
                const icon = document.getElementById(id + '-icon');
                
                if (content.classList.contains('hidden')) {
                    content.classList.remove('hidden');
                    icon.style.transform = 'rotate(180deg)';
                } else {
                    content.classList.add('hidden');
                    icon.style.transform = 'rotate(0deg)';
                }
            }

            // Close mobile menu when clicking outside
            document.addEventListener('click', function(event) {
                const menu = document.getElementById('mobileMenu');
                const button = event.target.closest('button');
                
                if (!menu?.contains(event.target) && !button?.onclick?.toString().includes('toggleMobileMenu')) {
                    menu?.classList.add('hidden');
                }
            });

            // Add scroll effect to navigation bar
            window.addEventListener('scroll', function() {
                const header = document.querySelector('header');
                if (window.scrollY > 100) {
                    header.classList.add('bg-opacity-95');
                } else {
                    header.classList.remove('bg-opacity-95');
                }
            });
        </script>
    </body>
</html>