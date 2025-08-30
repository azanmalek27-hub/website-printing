<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inkjet Printing - Banner - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Suppress Tailwind CDN warning in development
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif']
                    }
                }
            },
            // Suppress console warnings
            corePlugins: {
                preflight: false,
            }
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>
        * { 
            font-family: 'Inter', sans-serif; 
            box-sizing: border-box;
        }
        
        /* Clean link styling */
        a {
            text-decoration: none;
        }
        
        /* Allow specific underline effects where needed */
        .hover\:underline:hover {
            text-decoration: underline;
        }
        
        /* Product Type Selection Styling */
        .product-type-card {
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .product-type-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6, #06b6d4);
            transition: left 0.6s ease;
            z-index: 1;
        }
        
        .product-type-card:hover::before {
            left: 0;
        }
        
        .product-type-card.selected-product {
            border-color: #3b82f6 !important;
            box-shadow: 0 25px 50px -12px rgba(59, 130, 246, 0.25), 0 0 0 1px rgba(59, 130, 246, 0.2) !important;
            transform: translateY(-4px);
        }
        
        .product-type-card.selected-product::before {
            left: 0;
            background: linear-gradient(90deg, #3b82f6, #6366f1);
        }
        
        /* Product selection animation */
        @keyframes productSelect {
            0% { transform: scale(1) translateY(0); }
            50% { transform: scale(1.05) translateY(-8px); }
            100% { transform: scale(1.02) translateY(-4px); }
        }
        
        .product-type-card.selecting {
            animation: productSelect 0.5s ease-out;
        }
        
        /* Responsive grid for product types */
        @media (max-width: 640px) {
            .product-type-card {
                transform: none !important;
            }
            .product-type-card:hover {
                transform: translateY(-2px) !important;
            }
        }
        
        /* Enterprise Grade Animations */
        .enterprise-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid rgba(99, 102, 241, 0.1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .enterprise-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6, #06b6d4);
            transition: left 0.6s ease;
        }
        
        .enterprise-card:hover::before {
            left: 0;
        }
        
        .enterprise-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(99, 102, 241, 0.1);
            border-color: rgba(99, 102, 241, 0.3);
        }
        
        /* Premium Step Cards */
        .step-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 50%, #ffffff 100%);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        
        .step-card::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.02) 0%, rgba(139, 92, 246, 0.02) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 0.5rem;
            pointer-events: none;
        }
        
        .step-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: rgba(99, 102, 241, 0.2);
        }
        
        .step-card:hover::after {
            opacity: 1;
        }
        
        /* Premium Buttons */
        .btn-primary-enterprise {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #06b6d4 100%);
            background-size: 200% 200%;
            animation: gradientShift 6s ease infinite;
            border: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary-enterprise::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-primary-enterprise:hover::before {
            left: 100%;
        }
        
        .btn-primary-enterprise:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.4);
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        /* Premium Input Styling */
        .input-enterprise {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 8px;
            transition: all 0.3s ease;
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
        }
        
        .input-enterprise:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            background: #ffffff;
        }
        
        /* Material Selection Cards */
        .material-option {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 2px solid #e2e8f0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .material-option::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .material-option:hover {
            border-color: #6366f1;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.15);
        }
        
        .material-option:hover::before {
            transform: scaleX(1);
        }
        
        .material-option input[type="radio"]:checked + div {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.05) 0%, rgba(139, 92, 246, 0.05) 100%);
        }
        
        /* Hero Section Enhancement */
        .hero-enhanced {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%);
            background-size: 300% 300%;
            animation: heroGradient 8s ease infinite;
            position: relative;
            overflow: hidden;
        }
        
        .hero-enhanced::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23ffffff" fill-opacity="0.1"><circle cx="30" cy="30" r="1"/></g></svg>');
            opacity: 0.3;
        }
        
        @keyframes heroGradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        /* Enterprise Typography */
        .heading-enterprise {
            background: linear-gradient(135deg, #1e293b 0%, #475569 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
        }
        
        /* Loading States */
        .loading-shimmer {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }
        
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .enterprise-card {
                transform: none;
            }
            .enterprise-card:hover {
                transform: translateY(-4px) scale(1.01);
            }
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white/95 backdrop-blur-md shadow-xl border-b border-gray-200/50 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <a href="/" class="flex items-center space-x-4 hover:opacity-80 transition-all duration-300 group">
                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full blur opacity-20 group-hover:opacity-40 transition-opacity"></div>
                        <div class="relative bg-gradient-to-r from-blue-600 to-purple-600 text-white p-2 rounded-full">
                            <i class="fas fa-print text-xl"></i>
                        </div>
                    </div>
                    <span class="text-2xl font-bold heading-enterprise">PrintBanner</span>
                    <div class="hidden sm:flex items-center space-x-2 text-xs text-gray-500">
                        <div class="w-1 h-1 bg-green-500 rounded-full animate-pulse"></div>
                        <span>Enterprise Grade</span>
                    </div>
                </a>
                
                <nav class="hidden md:flex space-x-8">
                    <a href="/" class="text-gray-600 hover:text-blue-600 transition-all duration-300 font-medium relative group">
                        Home
                        <div class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-blue-600 to-purple-600 group-hover:w-full transition-all duration-300"></div>
                    </a>
                    <a href="/#services" class="text-blue-600 font-semibold">
                        Products
                    </a>
                    <a href="/#pricing" class="text-gray-600 hover:text-blue-600 transition-all duration-300 font-medium relative group">
                        Pricing
                        <div class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-blue-600 to-purple-600 group-hover:w-full transition-all duration-300"></div>
                    </a>
                    <a href="/#about" class="text-gray-600 hover:text-blue-600 transition-all duration-300 font-medium relative group">
                        About
                        <div class="absolute bottom-0 left-0 w-0 h-0.5 bg-gradient-to-r from-blue-600 to-purple-600 group-hover:w-full transition-all duration-300"></div>
                    </a>
                </nav>
                
                <div class="flex items-center space-x-4">
                    <a href="/login" class="px-6 py-2 text-blue-600 border-2 border-blue-600/20 rounded-xl hover:border-blue-600 hover:bg-blue-50 transition-all duration-300 font-medium">
                        Sign In
                    </a>
                    <a href="/register" class="px-6 py-2 btn-primary-enterprise rounded-xl font-medium shadow-lg">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-enhanced py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-black/10 via-transparent to-black/5"></div>
        
        <!-- Floating Elements -->
        <div class="absolute top-20 left-10 w-16 h-16 bg-white/10 rounded-full blur-xl animate-pulse"></div>
        <div class="absolute top-40 right-20 w-24 h-24 bg-white/5 rounded-full blur-2xl animate-bounce" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-32 left-32 w-8 h-8 bg-white/15 rounded-full blur-lg animate-pulse" style="animation-delay: 2s;"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-8">
                    <!-- Enterprise Badge -->
                    <div class="inline-flex items-center space-x-2 bg-white/15 backdrop-blur-sm px-4 py-2 rounded-full border border-white/20">
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                        <span class="text-white text-sm font-medium">Enterprise Grade Solution</span>
                        <i class="fas fa-award text-yellow-300"></i>
                    </div>
                    
                    <div>
                        <h1 class="text-5xl md:text-7xl font-black text-white mb-6 leading-tight">
                            Premium
                            <span class="bg-gradient-to-r from-yellow-300 via-orange-300 to-pink-300 bg-clip-text text-transparent">
                                Inkjet
                            </span>
                            <br>Printing
                        </h1>
                        <div class="w-24 h-1 bg-gradient-to-r from-yellow-300 to-pink-300 rounded-full mb-8"></div>
                    </div>
                    
                    <p class="text-xl text-white/90 mb-10 leading-relaxed">
                        Transform your vision into reality with our state-of-the-art large format inkjet printing solutions. 
                        Engineered for perfection, designed for professionals.
                    </p>
                    
                    <!-- Enhanced Features -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="group bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20 hover:bg-white/20 transition-all duration-300">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-green-400/20 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-check text-green-300"></i>
                                </div>
                                <div>
                                    <h4 class="text-white font-semibold">Ultra HD</h4>
                                    <p class="text-white/70 text-sm">4K Resolution</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="group bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20 hover:bg-white/20 transition-all duration-300">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-purple-400/20 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-palette text-purple-300"></i>
                                </div>
                                <div>
                                    <h4 class="text-white font-semibold">Rich Colors</h4>
                                    <p class="text-white/70 text-sm">Gamut Wide</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="group bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20 hover:bg-white/20 transition-all duration-300">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-400/20 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-bolt text-blue-300"></i>
                                </div>
                                <div>
                                    <h4 class="text-white font-semibold">Lightning</h4>
                                    <p class="text-white/70 text-sm">24hr Delivery</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Enterprise CTA Card -->
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-white/10 to-white/5 rounded-3xl blur-xl"></div>
                    <div class="relative enterprise-card rounded-3xl p-10 text-center border border-white/20 bg-white/10 backdrop-blur-md">
                        <!-- Premium Icon -->
                        <div class="relative mx-auto mb-8">
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-purple-400 rounded-full blur-2xl opacity-50 animate-pulse"></div>
                            <div class="relative w-32 h-32 bg-gradient-to-br from-white/20 to-white/5 rounded-full flex items-center justify-center mx-auto border border-white/30">
                                <div class="w-24 h-24 bg-gradient-to-br from-blue-400 via-purple-400 to-pink-400 rounded-full flex items-center justify-center">
                                    <i class="fas fa-print text-4xl text-white"></i>
                                </div>
                            </div>
                            <div class="absolute -top-2 -right-2 w-6 h-6 bg-green-400 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                        </div>
                        
                        <h3 class="text-3xl font-bold text-white mb-4">Ready to Print?</h3>
                        <p class="text-white/80 mb-8 text-lg">Get instant enterprise-grade quotes with AI-powered precision</p>
                        
                        <button onclick="scrollToCustomization()" class="w-full px-8 py-4 btn-primary-enterprise rounded-2xl font-bold text-lg shadow-2xl transform hover:scale-105 transition-all duration-300">
                            <i class="fas fa-rocket mr-2"></i>
                            Launch Quote Engine
                        </button>
                        
                        <div class="mt-6 flex items-center justify-center space-x-4 text-white/60 text-sm">
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-shield-alt"></i>
                                <span>Secure</span>
                            </div>
                            <div class="w-1 h-1 bg-white/40 rounded-full"></div>
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-clock"></i>
                                <span>Instant</span>
                            </div>
                            <div class="w-1 h-1 bg-white/40 rounded-full"></div>
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-award"></i>
                                <span>Premium</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="bg-gradient-to-b from-gray-50 to-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Enterprise Product Selection -->
            <div class="mb-12">
                <div class="text-center mb-12">
                    <h2 class="text-4xl md:text-5xl font-bold heading-enterprise mb-6">
                        Choose Your Perfect Product
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Select from our comprehensive range of premium printing solutions, each optimized for specific professional applications.
                    </p>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                    <!-- Bunting -->
                    <a href="{{ route('products.inkjet.bunting') }}" class="product-type-card enterprise-card rounded-3xl p-6 text-center cursor-pointer group hover:scale-105 transition-all duration-300 block" data-product="bunting">
                        <div class="relative mx-auto mb-4">
                            <div class="absolute inset-0 bg-gradient-to-r from-red-400 to-pink-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition-opacity"></div>
                            <div class="relative w-16 h-16 bg-gradient-to-br from-red-500 to-pink-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-flag text-2xl text-white"></i>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Bunting</h3>
                        <p class="text-sm text-gray-600 mb-3">Decorative flag displays</p>
                        <div class="text-xs text-purple-600 bg-purple-100 px-3 py-1 rounded-full font-medium">
                            Event Decoration
                        </div>
                    </a>
                    
                    <!-- Banner -->
                    <a href="{{ route('products.inkjet.banner') }}" class="product-type-card enterprise-card rounded-3xl p-6 text-center cursor-pointer group hover:scale-105 transition-all duration-300 block" data-product="banner">
                        <div class="relative mx-auto mb-4">
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-indigo-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition-opacity"></div>
                            <div class="relative w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-scroll text-2xl text-white"></i>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Banner</h3>
                        <p class="text-sm text-gray-600 mb-3">Large format displays</p>
                        <div class="text-xs text-blue-600 bg-blue-100 px-3 py-1 rounded-full font-medium">
                            Advertising
                        </div>
                    </a>
                    
                    <!-- Backdrop -->
                    <a href="{{ route('products.inkjet.backdrop') }}" class="product-type-card enterprise-card rounded-3xl p-6 text-center cursor-pointer group hover:scale-105 transition-all duration-300 block" data-product="backdrop">
                        <div class="relative mx-auto mb-4">
                            <div class="absolute inset-0 bg-gradient-to-r from-green-400 to-emerald-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition-opacity"></div>
                            <div class="relative w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-image text-2xl text-white"></i>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Backdrop</h3>
                        <p class="text-sm text-gray-600 mb-3">Event backgrounds</p>
                        <div class="text-xs text-green-600 bg-green-100 px-3 py-1 rounded-full font-medium">
                            Photography
                        </div>
                    </a>
                    
                    <!-- Billboard -->
                    <a href="{{ route('products.inkjet.billboard') }}" class="product-type-card enterprise-card rounded-3xl p-6 text-center cursor-pointer group hover:scale-105 transition-all duration-300 block" data-product="billboard">
                        <div class="relative mx-auto mb-4">
                            <div class="absolute inset-0 bg-gradient-to-r from-orange-400 to-red-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition-opacity"></div>
                            <div class="relative w-16 h-16 bg-gradient-to-br from-orange-500 to-red-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-rectangle-ad text-2xl text-white"></i>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Billboard</h3>
                        <p class="text-sm text-gray-600 mb-3">Outdoor advertising</p>
                        <div class="text-xs text-orange-600 bg-orange-100 px-3 py-1 rounded-full font-medium">
                            Large Scale
                        </div>
                    </a>
                    
                    <!-- Zigzag Banner -->
                    <a href="{{ route('products.inkjet.zigzag-banner') }}" class="product-type-card enterprise-card rounded-3xl p-6 text-center cursor-pointer group hover:scale-105 transition-all duration-300 block" data-product="zigzag">
                        <div class="relative mx-auto mb-4">
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-400 to-indigo-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition-opacity"></div>
                            <div class="relative w-16 h-16 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-wave-square text-2xl text-white"></i>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Zigzag Banner</h3>
                        <p class="text-sm text-gray-600 mb-3">Folded displays</p>
                        <div class="text-xs text-purple-600 bg-purple-100 px-3 py-1 rounded-full font-medium">
                            Portable
                        </div>
                    </a>
                    
                    <!-- Poster -->
                    <a href="{{ route('products.inkjet.poster') }}" class="product-type-card enterprise-card rounded-3xl p-6 text-center cursor-pointer group hover:scale-105 transition-all duration-300 block" data-product="poster">
                        <div class="relative mx-auto mb-4">
                            <div class="absolute inset-0 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition-opacity"></div>
                            <div class="relative w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-file-image text-2xl text-white"></i>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Poster</h3>
                        <p class="text-sm text-gray-600 mb-3">Indoor displays</p>
                        <div class="text-xs text-yellow-600 bg-yellow-100 px-3 py-1 rounded-full font-medium">
                            Promotional
                        </div>
                    </a>
                    
                    <!-- Sticker -->
                    <a href="{{ route('products.inkjet.sticker') }}" class="product-type-card enterprise-card rounded-3xl p-6 text-center cursor-pointer group hover:scale-105 transition-all duration-300 block" data-product="sticker">
                        <div class="relative mx-auto mb-4">
                            <div class="absolute inset-0 bg-gradient-to-r from-teal-400 to-cyan-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition-opacity"></div>
                            <div class="relative w-16 h-16 bg-gradient-to-br from-teal-500 to-cyan-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-sticky-note text-2xl text-white"></i>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Sticker</h3>
                        <p class="text-sm text-gray-600 mb-3">Adhesive labels</p>
                        <div class="text-xs text-teal-600 bg-teal-100 px-3 py-1 rounded-full font-medium">
                            Versatile
                        </div>
                    </a>
                    
                    <!-- Signboard -->
                    <a href="{{ route('products.inkjet.signboard-printing-material') }}" class="product-type-card enterprise-card rounded-3xl p-6 text-center cursor-pointer group hover:scale-105 transition-all duration-300 block" data-product="signboard">
                        <div class="relative mx-auto mb-4">
                            <div class="absolute inset-0 bg-gradient-to-r from-gray-400 to-slate-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition-opacity"></div>
                            <div class="relative w-16 h-16 bg-gradient-to-br from-gray-600 to-slate-800 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-sign text-2xl text-white"></i>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Signboard</h3>
                        <p class="text-sm text-gray-600 mb-3">Business signage</p>
                        <div class="text-xs text-gray-600 bg-gray-100 px-3 py-1 rounded-full font-medium">
                            Commercial
                        </div>
                    </a>
                    
                    <!-- Lightbox -->
                    <a href="{{ route('products.inkjet.lightbox-printing-material') }}" class="product-type-card enterprise-card rounded-3xl p-6 text-center cursor-pointer group hover:scale-105 transition-all duration-300 block" data-product="lightbox">
                        <div class="relative mx-auto mb-4">
                            <div class="absolute inset-0 bg-gradient-to-r from-amber-400 to-yellow-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition-opacity"></div>
                            <div class="relative w-16 h-16 bg-gradient-to-br from-amber-500 to-yellow-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-lightbulb text-2xl text-white"></i>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Lightbox</h3>
                        <p class="text-sm text-gray-600 mb-3">Illuminated signs</p>
                        <div class="text-xs text-amber-600 bg-amber-100 px-3 py-1 rounded-full font-medium">
                            Backlit
                        </div>
                    </a>
                    
                    <!-- Fabric -->
                    <a href="{{ route('products.inkjet.fabric') }}" class="product-type-card enterprise-card rounded-3xl p-6 text-center cursor-pointer group hover:scale-105 transition-all duration-300 block" data-product="fabric">
                        <div class="relative mx-auto mb-4">
                            <div class="absolute inset-0 bg-gradient-to-r from-pink-400 to-rose-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition-opacity"></div>
                            <div class="relative w-16 h-16 bg-gradient-to-br from-pink-500 to-rose-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-tshirt text-2xl text-white"></i>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-900 mb-2 text-lg">Fabric</h3>
                        <p class="text-sm text-gray-600 mb-3">Textile printing</p>
                        <div class="text-xs text-pink-600 bg-pink-100 px-3 py-1 rounded-full font-medium">
                            Soft Touch
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-2 rounded-lg">
                            <i class="fas fa-print text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold">PrintBanner</span>
                    </div>
                    <p class="text-gray-400">Professional printing services for all your business needs.</p>
                </div>
                
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold">Services</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="/products/inkjet-printing" class="hover:text-white transition-colors">Inkjet Printing</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Digital Printing</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Large Format</a></li>
                    </ul>
                </div>
                
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold">Support</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="/contact" class="hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Help Center</a></li>
                    </ul>
                </div>
                
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold">Contact Info</h3>
                    <div class="space-y-2 text-gray-400">
                        <p><i class="fas fa-phone mr-2"></i> +60 123-456-789</p>
                        <p><i class="fas fa-envelope mr-2"></i> info@printbanner.com</p>
                        <p><i class="fas fa-map-marker-alt mr-2"></i> Kuala Lumpur, Malaysia</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400">
                <p>&copy; 2024 PrintBanner. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
