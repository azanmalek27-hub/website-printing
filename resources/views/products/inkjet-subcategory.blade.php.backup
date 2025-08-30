<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $data['title'] }} - Inkjet Printing - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif']
                    }
                }
            },
            corePlugins: {
                preflight: false,
            }
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <style>
        * { 
            font-family: 'Inter', sans-serif; 
            box-sizing: border-box;
        }
        
        a {
            text-decoration: none;
        }
        
        .hover\:underline:hover {
            text-decoration: underline;
        }
        
        .enterprise-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid rgba(99, 102, 241, 0.1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .enterprise-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(99, 102, 241, 0.25), 0 0 0 1px rgba(99, 102, 241, 0.1);
        }
        
        .btn-primary-enterprise {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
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
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-primary-enterprise:hover::before {
            left: 100%;
        }
        
        .btn-primary-enterprise:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4);
        }
        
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
        
        .heading-enterprise {
            background: linear-gradient(135deg, #1e293b 0%, #475569 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
        }
        
        .feature-card {
            background: white;
            border: 2px solid rgba(99, 102, 241, 0.1);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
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
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-card:hover {
            border-color: #6366f1;
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.15);
        }
        
        .breadcrumb {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 12px 24px;
            border: 1px solid rgba(99, 102, 241, 0.1);
        }
        
        .product-hero-icon {
            font-size: 3rem;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Input styling */
        .input-enterprise {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            transition: all 0.3s ease;
            background: white;
        }
        
        .input-enterprise:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        /* Step card styling */
        .step-card {
            background: white;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .step-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        /* Material option styling */
        .material-option {
            background: #f9fafb;
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .material-option:hover {
            border-color: #6366f1;
            background: #f0f4ff;
        }
        
        .material-option input:checked + .flex-1 {
            color: #1f2937;
        }
        
        .material-option:has(input:checked) {
            border-color: #6366f1;
            background: #eff6ff;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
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

    <!-- Breadcrumb Navigation -->
    <div class="bg-gradient-to-br from-blue-50 to-purple-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="breadcrumb inline-flex items-center space-x-3 text-sm">
                <a href="/" class="text-blue-600 hover:text-blue-800 transition-colors">
                    <i class="fas fa-home"></i>
                    Home
                </a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <a href="/products/inkjet-printing" class="text-blue-600 hover:text-blue-800 transition-colors">
                    Inkjet Printing
                </a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <span class="text-gray-600 font-medium">{{ $data['title'] }}</span>
            </nav>
        </div>
    </div>

    <!-- Product Hero Section -->
    <section class="bg-gradient-to-br from-blue-50 to-purple-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-8">
                    <div class="inline-flex items-center space-x-2 bg-blue-100 px-4 py-2 rounded-full border border-blue-200">
                        <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>
                        <span class="text-blue-700 text-sm font-medium">Inkjet Printing</span>
                    </div>
                    
                    <div class="space-y-6">
                        <h1 class="text-5xl lg:text-6xl font-bold heading-enterprise leading-tight">
                            {{ $data['title'] }}
                        </h1>
                        <p class="text-xl text-gray-600 leading-relaxed">
                            {{ $data['description'] }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-4">
                        <a href="#order" class="px-8 py-4 btn-primary-enterprise rounded-xl font-semibold text-lg shadow-lg">
                            <i class="fas fa-shopping-cart mr-2"></i>
                            Order Now
                        </a>
                        <a href="#specifications" class="px-8 py-4 bg-white text-gray-700 rounded-xl font-semibold border-2 border-gray-200 hover:border-blue-300 transition-all duration-300">
                            <i class="fas fa-info-circle mr-2"></i>
                            Learn More
                        </a>
                    </div>
                </div>
                
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-purple-500 rounded-3xl blur-2xl opacity-20"></div>
                    <div class="relative bg-white rounded-3xl p-16 shadow-2xl text-center">
                        @php
                            $icons = [
                                'bunting' => 'fas fa-flag',
                                'banner' => 'fas fa-scroll',
                                'backdrop' => 'fas fa-image',
                                'billboard' => 'fas fa-rectangle-ad',
                                'zigzag-banner' => 'fas fa-wave-square',
                                'poster' => 'fas fa-file-image',
                                'sticker' => 'fas fa-sticky-note',
                                'signboard-printing-material' => 'fas fa-sign',
                                'lightbox-printing-material' => 'fas fa-lightbulb',
                                'fabric' => 'fas fa-tshirt'
                            ];
                            $icon = $icons[$subcategory] ?? 'fas fa-print';
                        @endphp
                        <i class="{{ $icon }} product-hero-icon"></i>
                        <h3 class="text-2xl font-bold text-gray-900 mt-6">Professional Quality</h3>
                        <p class="text-gray-600 mt-2">High-resolution inkjet printing technology</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Customization Sections -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <!-- Left Column - Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- Premium Banner Studio -->
                    <div id="customization-section" class="enterprise-card rounded-3xl p-8 shadow-2xl">
                        <div class="flex items-center space-x-4 mb-8">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-sliders-h text-white text-xl"></i>
                            </div>
                            <div>
                                <h2 id="customize-title" class="text-3xl font-bold heading-enterprise">Premium {{ $data['title'] }} Studio</h2>
                                <p class="text-gray-600">Professional-grade customization tools</p>
                            </div>
                        </div>
                    
                        <div class="space-y-6">
                            <!-- Step 1: Material Selection -->
                            <div class="step-card rounded-2xl p-6 relative overflow-hidden">
                                <div class="flex items-center space-x-3 mb-6">
                                    <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-layer-group text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900 text-lg">Premium Materials</h3>
                                        <p class="text-sm text-gray-600">Choose your perfect substrate</p>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <label for="material-standard-vinyl" class="material-option flex items-start p-5 rounded-2xl cursor-pointer group">
                                        <input type="radio" id="material-standard-vinyl" name="material" value="standard_vinyl" class="mt-2 mr-4 w-5 h-5 text-blue-600 border-2 border-gray-300 focus:ring-blue-500" checked data-rate-per-sqft="8" data-material-name="Standard Vinyl">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <div class="font-bold text-gray-900">Standard Vinyl</div>
                                                <div class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-medium">Recommended</div>
                                            </div>
                                            <div class="text-sm text-gray-600 mb-3">Weather resistant PVC material</div>
                                            <div class="flex items-center justify-between">
                                                <div class="text-lg font-bold text-blue-600">RM 8<span class="text-sm font-normal">/sqft</span></div>
                                                <div class="flex items-center space-x-1 text-xs text-gray-500">
                                                    <i class="fas fa-shield-alt"></i>
                                                    <span>Quality assured</span>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </label>
                                
                                    <label for="material-premium-vinyl" class="material-option flex items-start p-5 rounded-2xl cursor-pointer group">
                                        <input type="radio" id="material-premium-vinyl" name="material" value="premium_vinyl" class="mt-2 mr-4 w-5 h-5 text-blue-600 border-2 border-gray-300 focus:ring-blue-500" data-rate-per-sqft="12" data-material-name="Premium Vinyl">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <div class="font-bold text-gray-900">Premium Vinyl</div>
                                                <div class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full font-medium">Popular</div>
                                            </div>
                                            <div class="text-sm text-gray-600 mb-3">High-grade outdoor vinyl with superior durability</div>
                                            <div class="flex items-center justify-between">
                                                <div class="text-lg font-bold text-blue-600">RM 12<span class="text-sm font-normal">/sqft</span></div>
                                                <div class="flex items-center space-x-1 text-xs text-gray-500">
                                                    <i class="fas fa-shield-alt"></i>
                                                    <span>Quality assured</span>
                                                </div>
                                            </div>
                                                <div class="flex items-center space-x-1 text-xs text-gray-500">
                                                    <i class="fas fa-shield-alt"></i>
                                                    <span>Quality assured</span>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                
                                    <label for="material-mesh" class="material-option flex items-start p-5 rounded-2xl cursor-pointer group">
                                        <input type="radio" id="material-mesh" name="material" value="mesh_material" class="mt-2 mr-4 w-5 h-5 text-blue-600 border-2 border-gray-300 focus:ring-blue-500" data-rate-per-sqft="15" data-material-name="Mesh Material">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <div class="font-bold text-gray-900">Mesh Material</div>
                                                <div class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium">Premium</div>
                                            </div>
                                            <div class="text-sm text-gray-600 mb-3">Wind-resistant perforated material</div>
                                            <div class="flex items-center justify-between">
                                                <div class="text-lg font-bold text-blue-600">RM 15<span class="text-sm font-normal">/sqft</span></div>
                                                <div class="flex items-center space-x-1 text-xs text-gray-500">
                                                    <i class="fas fa-shield-alt"></i>
                                                    <span>Quality assured</span>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Step 2: Choose Machine -->
                            <div class="step-card rounded-2xl p-6 relative overflow-hidden">
                                <div class="flex items-center space-x-3 mb-6">
                                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-cyan-600 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-print text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900 text-lg">Printing Technology</h3>
                                        <p class="text-sm text-gray-600">Select your preferred printing method</p>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <label for="machine-eco-solvent" class="material-option flex items-start p-5 rounded-2xl cursor-pointer group">
                                        <input type="radio" id="machine-eco-solvent" name="machine" value="eco-solvent_printer" class="mt-2 mr-4 w-5 h-5 text-blue-600 border-2 border-gray-300 focus:ring-blue-500" checked data-multiplier="1" data-additional-cost="0" data-machine-name="Eco-Solvent Printer">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <div class="font-bold text-gray-900">Eco-Solvent Printer</div>
                                                <div class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">Included</div>
                                            </div>
                                            <div class="text-sm text-gray-600 mb-3">Outdoor durability with vibrant colors</div>
                                            <div class="flex items-center justify-between">
                                                <div class="text-lg font-bold text-green-600">
                                                    Standard<span class="text-sm font-normal"> included</span>
                                                </div>
                                                <div class="flex items-center space-x-1 text-xs text-gray-500">
                                                    <i class="fas fa-cog"></i>
                                                    <span>Professional</span>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                
                                    <label for="machine-uv" class="material-option flex items-start p-5 rounded-2xl cursor-pointer group">
                                        <input type="radio" id="machine-uv" name="machine" value="uv_printer" class="mt-2 mr-4 w-5 h-5 text-blue-600 border-2 border-gray-300 focus:ring-blue-500" data-multiplier="1" data-additional-cost="2" data-machine-name="UV Printer">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <div class="font-bold text-gray-900">UV Printer</div>
                                                <div class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium">Premium</div>
                                            </div>
                                            <div class="text-sm text-gray-600 mb-3">Premium quality with instant curing</div>
                                            <div class="flex items-center justify-between">
                                                <div class="text-lg font-bold text-blue-600">
                                                    +RM 2<span class="text-sm font-normal">/sqft</span>
                                                </div>
                                                <div class="flex items-center space-x-1 text-xs text-gray-500">
                                                    <i class="fas fa-cog"></i>
                                                    <span>Professional</span>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Step 3: Size Input -->
                            <div class="step-card rounded-2xl p-6 relative overflow-hidden">
                                <div class="flex items-center space-x-3 mb-6">
                                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-600 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-ruler-combined text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-900 text-lg">Precision Dimensions</h3>
                                        <p class="text-sm text-gray-600">Configure exact measurements</p>
                                    </div>
                                </div>
                                
                                <!-- Compact Enterprise Size Converter -->
                                <div class="space-y-6">
                                    
                                    <!-- Input Section: Streamlined Interface -->
                                    <div class="bg-gradient-to-br from-white via-blue-50/20 to-indigo-50/10 border border-blue-200/40 rounded-xl p-5 shadow-md hover:shadow-lg transition-all duration-300">
                                        <!-- Header -->
                                        <div class="flex items-center justify-between mb-5">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-8 h-8 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg flex items-center justify-center shadow-sm">
                                                    <i class="fas fa-ruler-combined text-white text-sm"></i>
                                                </div>
                                                <div>
                                                    <h4 class="text-base font-bold text-gray-900 leading-tight">Dimension Input</h4>
                                                    <p class="text-xs text-gray-600 mt-0.5">Enter your measurements</p>
                                                </div>
                                            </div>
                                            
                                            <!-- Unit Selector -->
                                            <div class="flex items-center space-x-2 bg-white/70 rounded-lg px-3 py-1.5 shadow-sm border border-gray-200/40">
                                                <span class="text-xs font-medium text-gray-700">Unit:</span>
                                                <select id="unit-selector" class="bg-transparent border-0 text-sm font-semibold text-blue-700 focus:outline-none cursor-pointer">
                                                    <option value="in" selected>Inch</option>
                                                    <option value="ft">Feet</option>
                                                    <option value="cm">CM</option>
                                                    <option value="m">Meter</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <!-- Input Fields -->
                                        <div class="grid grid-cols-5 gap-4 items-end">
                                            <!-- Width Input -->
                                            <div class="col-span-2">
                                                <label for="width-input" class="block text-xs font-semibold text-gray-700 mb-2">Width</label>
                                                <div class="relative">
                                                    <input type="number" id="width-input" step="0.1" min="0.1" value="" 
                                                           class="w-full px-3 py-2.5 bg-white/80 border border-gray-300 rounded-lg text-center font-bold text-gray-900 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-all duration-200" 
                                                           placeholder="0.0">
                                                    <div class="absolute inset-y-0 left-2.5 flex items-center pointer-events-none">
                                                        <i class="fas fa-arrows-alt-h text-gray-400 text-xs"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Multiplication Symbol -->
                                            <div class="col-span-1 flex items-center justify-center">
                                                <div class="w-8 h-8 bg-gradient-to-r from-purple-100 to-blue-100 rounded-full flex items-center justify-center shadow-sm">
                                                    <span class="text-lg font-bold text-gray-600">×</span>
                                                </div>
                                            </div>
                                            
                                            <!-- Height Input -->
                                            <div class="col-span-2">
                                                <label for="height-input" class="block text-xs font-semibold text-gray-700 mb-2">Height</label>
                                                <div class="relative">
                                                    <input type="number" id="height-input" step="0.1" min="0.1" value="" 
                                                           class="w-full px-3 py-2.5 bg-white/80 border border-gray-300 rounded-lg text-center font-bold text-gray-900 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-all duration-200" 
                                                           placeholder="0.0">
                                                    <div class="absolute inset-y-0 left-2.5 flex items-center pointer-events-none">
                                                        <i class="fas fa-arrows-alt-v text-gray-400 text-xs"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Output Section: Compact Conversion Results -->
                                    <div class="bg-gradient-to-br from-slate-50 via-gray-50 to-blue-50/20 border border-slate-200/50 rounded-xl p-5 shadow-md">
                                        <!-- Header -->
                                        <div class="flex items-center space-x-3 mb-5">
                                            <div class="w-8 h-8 bg-gradient-to-r from-emerald-600 to-green-600 rounded-lg flex items-center justify-center shadow-sm">
                                                <i class="fas fa-exchange-alt text-white text-sm"></i>
                                            </div>
                                            <div>
                                                <h4 class="text-base font-bold text-gray-900 leading-tight">Precision Conversion</h4>
                                                <p class="text-xs text-gray-600 mt-0.5">Standardized in inches</p>
                                            </div>
                                        </div>
                                        
                                        <!-- Results Display -->
                                        <div class="grid grid-cols-5 gap-4 items-center mb-5">
                                            <!-- Converted Width -->
                                            <div class="col-span-2">
                                                <div class="bg-white/80 border border-gray-200 rounded-lg p-3.5 text-center shadow-sm">
                                                    <div class="text-xs font-medium text-gray-500 mb-2">WIDTH (IN)</div>
                                                    <div class="text-lg font-mono font-bold text-gray-900" id="converted-width">-</div>
                                                </div>
                                            </div>
                                            
                                            <!-- Conversion Arrow -->
                                            <div class="col-span-1 flex items-center justify-center">
                                                <div class="w-8 h-8 bg-gradient-to-r from-green-100 to-emerald-100 rounded-full flex items-center justify-center shadow-sm">
                                                    <span class="text-lg font-bold text-gray-600">×</span>
                                                </div>
                                            </div>
                                            
                                            <!-- Converted Height -->
                                            <div class="col-span-2">
                                                <div class="bg-white/80 border border-gray-200 rounded-lg p-3.5 text-center shadow-sm">
                                                    <div class="text-xs font-medium text-gray-500 mb-2">HEIGHT (IN)</div>
                                                    <div class="text-lg font-mono font-bold text-gray-900" id="converted-height">-</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Area Display -->
                                        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg p-4 text-center text-white shadow-md">
                                            <div class="text-xs font-medium opacity-90 mb-2">TOTAL PRINT AREA</div>
                                            <div class="text-xl font-bold">
                                                <span id="sqft-display">-</span> sqft
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>

                            <!-- Step 4: Upload Artwork -->
                            <div class="step-card rounded-2xl p-6 relative overflow-hidden">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-upload text-white text-sm"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-900">4. Upload Artwork</h3>
                                            <p class="text-xs text-gray-500">Design files required for printing</p>
                                        </div>
                                    </div>
                                    <div class="artwork-requirement-indicator"></div>
                                </div>

                                <!-- Compact Upload Dropzone -->
                                <div id="artwork-dropzone" 
                                     class="border-2 border-dashed border-purple-200 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl p-6 text-center hover:border-purple-400 hover:from-purple-100 hover:to-indigo-100 transition-all duration-300 cursor-pointer group">
                                    
                                    <div class="flex items-center justify-center space-x-4">
                                        <!-- Compact Icon -->
                                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform flex-shrink-0">
                                            <i class="fas fa-cloud-upload-alt text-lg text-white"></i>
                                        </div>
                                        
                                        <!-- Compact Content -->
                                        <div id="artwork-upload-text" class="text-left">
                                            <h4 class="font-semibold text-gray-900 mb-1">Drop files or click to browse</h4>
                                            <div class="flex items-center space-x-1 text-xs text-gray-500 mb-2">
                                                <i class="fas fa-file-pdf text-red-500"></i>
                                                <i class="fas fa-file-image text-blue-500"></i>
                                                <i class="fas fa-file-alt text-green-500"></i>
                                                <span>PDF, AI, EPS, PSD, JPG, PNG</span>
                                                <span class="mx-1">•</span>
                                                <span>Max: 100MB</span>
                                            </div>
                                            <div class="text-xs text-purple-600 font-medium">
                                                <i class="fas fa-shield-alt mr-1"></i>
                                                High-resolution recommended
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hidden File Input -->
                                <input type="file" 
                                       id="artwork-file-input" 
                                       multiple 
                                       accept=".ai,.psd,.pdf,.jpg,.jpeg,.png,.eps,.svg"
                                       class="hidden">

                                <!-- Upload Progress -->
                                <div id="artwork-upload-progress" class="hidden mt-4">
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-sm font-medium text-blue-900">Uploading files...</span>
                                            <span id="upload-percentage" class="text-sm text-blue-600">0%</span>
                                        </div>
                                        <div class="w-full bg-blue-200 rounded-full h-2">
                                            <div id="upload-progress-bar" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Uploaded Files List - Compact -->
                                <div id="uploaded-files-list" class="hidden mt-3">
                                    <div class="text-sm font-medium text-green-700 mb-2 flex items-center">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        Ready for print
                                    </div>
                                    <div id="files-container" class="space-y-1"></div>
                                </div>

                            </div>

                            <!-- Step 5: Quantity -->
                            <div class="step-card border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-gradient-to-r from-emerald-500 to-green-600 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-calculator text-white text-xl"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-900">5. Quantity</h3>
                                            <p class="text-xs text-gray-500">How many {{ strtolower($data['title']) }}s do you need?</p>
                                        </div>
                                    </div>
                                    <div class="quantity-summary text-right">
                                        <div id="total-quantity" class="text-lg font-bold text-green-600">1</div>
                                        <div class="text-xs text-gray-500">{{ $data['title'] }}(s)</div>
                                    </div>
                                </div>

                                <!-- Enhanced Quantity Controls -->
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <label for="quantity-input" class="block text-sm font-medium text-gray-700 mb-2 text-center">Quantity</label>
                                    <div class="flex items-center justify-center space-x-1">
                                        <!-- Modern Quantity Control Container -->
                                        <div class="inline-flex items-center bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-300">
                                            <!-- Decrease Button -->
                                            <button type="button" 
                                                    id="quantity-decrease" 
                                                    aria-label="Decrease quantity"
                                                    class="flex items-center justify-center w-12 h-12 bg-red-50 hover:bg-red-100 text-red-500 hover:text-red-600 transition-colors duration-200 border-r border-gray-200">
                                                <i class="fas fa-minus text-sm"></i>
                                            </button>

                                            <!-- Quantity Input -->
                                            <div class="relative">
                                                <input type="number" 
                                                       id="quantity-input" 
                                                       min="1" 
                                                       max="1000" 
                                                       value="1" 
                                                       aria-label="Quantity input"
                                                       class="w-16 h-12 text-center text-xl font-bold bg-white border-0 focus:outline-none focus:bg-blue-50 transition-colors duration-200">
                                                <div class="absolute -bottom-7 left-1/2 transform -translate-x-1/2 text-xs text-gray-500 font-medium">
                                                    pcs
                                                </div>
                                            </div>

                                            <!-- Increase Button -->
                                            <button type="button" 
                                                    id="quantity-increase" 
                                                    aria-label="Increase quantity"
                                                    class="flex items-center justify-center w-12 h-12 bg-green-50 hover:bg-green-100 text-green-500 hover:text-green-600 transition-colors duration-200 border-l border-gray-200">
                                                <i class="fas fa-plus text-sm"></i>
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Step 5: Finishing Options -->
                            <div class="step-card border border-gray-200 rounded-lg p-4">
                                <h3 class="font-medium text-gray-900 mb-3">6. Finishing Options</h3>
                                
                                <!-- Browse Finishing Options - Enterprise Style -->
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-palette text-blue-600"></i>
                                            <span class="text-sm font-medium text-gray-700">Available Finishing Options</span>
                                        </div>
                                        <button type="button" onclick="openFinishingModal()" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded-md hover:bg-blue-100 hover:border-blue-300 transition-all duration-200">
                                            <i class="fas fa-grid-2 mr-1.5"></i>
                                            Browse Gallery
                                        </button>
                                    </div>
                                    
                                    <div class="bg-white border border-gray-200 rounded-lg p-3">
                                        <div class="flex items-center space-x-3">
                                            <div class="flex-shrink-0">
                                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-magic text-white text-sm"></i>
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm text-gray-900 font-medium">Professional Finishing</p>
                                                <p class="text-xs text-gray-500">Enhance your {{ strtolower($data['title']) }} with premium finishing options</p>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Step 6: Additional Requests -->
                            <div class="step-card border border-gray-200 rounded-lg p-4">
                                <label for="customer-remarks" class="block font-medium text-gray-900 mb-3">7. Additional Requests</label>
                                
                                <div class="relative">
                                    <textarea 
                                        id="customer-remarks"
                                        name="customer_remarks"
                                        rows="3"
                                        placeholder="Any special requirements or instructions..."
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none text-sm placeholder-gray-400"
                                        maxlength="300"
                                    ></textarea>
                                    <div class="absolute bottom-3 right-3 text-xs text-gray-400">
                                        <span id="char-count">0</span>/300
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right Column - Smart Quote -->
                <div class="lg:col-span-1">
                    <div class="enterprise-card rounded-3xl p-8 sticky top-8 shadow-2xl">
                        <div class="flex items-center space-x-3 mb-8">
                            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-calculator text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold heading-enterprise">Smart Quote</h3>
                                <p class="text-gray-600">Real-time pricing engine</p>
                            </div>
                        </div>
                        
                        <div class="space-y-3 mb-6" id="smart-quote-breakdown" data-current-sqft="6" data-current-material-rate="8" data-current-machine-cost="0" data-current-quantity="1">
                            <div class="flex justify-between text-sm">
                                <span>{{ $data['title'] }} (<span id="quote-size-display">3×2 ft</span>)</span>
                                <span><span id="quote-sqft-display">6</span> sqft</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span id="quote-material-name">Standard Vinyl</span>
                                <span id="quote-material-price">RM <span id="quote-material-rate">8</span>/sqft</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>Printing Technology</span>
                                <span id="quote-machine-price">+RM <span id="quote-machine-cost">0</span>/sqft</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>Quantity</span>
                                <span id="quote-quantity">1</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>Subtotal</span>
                                <span id="quote-subtotal">RM 48.00</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>SST (10%)</span>
                                <span id="quote-sst">RM 4.80</span>
                            </div>
                            <div class="flex justify-between text-sm transition-all duration-300 ease-in-out" id="quote-delivery-row">
                                <span id="quote-delivery-name">Delivery (Standard)</span>
                                <span id="quote-delivery-cost" class="font-medium">Free</span>
                            </div>
                            <div class="border-t pt-3">
                                <div class="flex justify-between font-semibold">
                                    <span>Total</span>
                                    <span id="quote-total" class="text-lg">RM 52.80</span>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">Including all costs</div>
                            </div>
                        </div>
                        
                        <!-- Delivery Options -->
                        <div class="mb-6">
                            <h4 class="font-medium text-gray-900 mb-3">Delivery Timeline</h4>
                            <div class="space-y-2">
                                <label for="delivery-standard" class="flex items-center justify-between p-2 border border-gray-200 rounded cursor-pointer hover:border-blue-500">
                                    <div class="flex items-center">
                                        <input type="radio" id="delivery-standard" name="delivery" value="standard" class="mr-2" checked data-delivery-markup="0" data-delivery-name="Standard (3 Working Days)">
                                        <span class="text-sm">3 Working Days</span>
                                    </div>
                                    <span class="text-sm font-medium">Standard</span>
                                </label>
                                <label for="delivery-next-day" class="flex items-center justify-between p-2 border border-gray-200 rounded cursor-pointer hover:border-blue-500">
                                    <div class="flex items-center">
                                        <input type="radio" id="delivery-next-day" name="delivery" value="next-day" class="mr-2" data-delivery-markup="0.3" data-delivery-name="Next Working Day (+30%)">
                                        <span class="text-sm">Next Working Day</span>
                                    </div>
                                    <span class="text-sm font-medium">+30%</span>
                                </label>
                                <label for="delivery-same-day" class="flex items-center justify-between p-2 border border-gray-200 rounded cursor-pointer hover:border-blue-500">
                                    <div class="flex items-center">
                                        <input type="radio" id="delivery-same-day" name="delivery" value="same-day" class="mr-2" data-delivery-markup="0.5" data-delivery-name="Same Day (+50%)">
                                        <span class="text-sm">Same Day</span>
                                    </div>
                                    <span class="text-sm font-medium">+50%</span>
                                </label>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="mt-6 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                            <div class="flex items-start space-x-3">
                                <input type="checkbox" id="terms-checkbox" name="accept_terms" class="mt-1 h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" required>
                                <div class="text-sm">
                                    <label for="terms-checkbox" class="text-gray-700 cursor-pointer">
                                        I agree to the <a href="/terms-conditions" target="_blank" class="text-blue-600 hover:underline">terms and conditions</a>
                                    </label>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <a href="/terms-conditions" target="_blank" class="hover:underline">Read the full terms and conditions here</a>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <button id="add-to-cart-btn" class="w-full btn-primary-enterprise py-4 px-6 rounded-2xl font-bold text-lg shadow-2xl transform hover:scale-105 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            <i class="fas fa-shopping-cart mr-2"></i>
                            Add to Professional Cart
                        </button>
                        
                        <div class="mt-4 text-center">
                            <button class="text-blue-600 text-sm hover:underline">
                                <i class="fas fa-calculator mr-1"></i>
                                Get Custom Quote
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section id="order" class="hero-enhanced py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-black/20 via-transparent to-black/10"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="space-y-8">
                <h2 class="text-5xl font-bold text-white mb-6">
                    Ready to Order Your {{ $data['title'] }}?
                </h2>
                <p class="text-xl text-white/90 mb-8 max-w-3xl mx-auto">
                    Get professional {{ strtolower($data['title']) }} printing with fast delivery and competitive pricing. 
                    Contact us today for a custom quote!
                </p>
                
                <div class="flex flex-wrap gap-6 justify-center">
                    <a href="/register" class="px-10 py-4 bg-white text-gray-900 rounded-xl font-bold text-lg shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
                        <i class="fas fa-rocket mr-2"></i>
                        Get Started Now
                    </a>
                    <a href="/contact" class="px-10 py-4 border-2 border-white text-white rounded-xl font-bold text-lg hover:bg-white hover:text-gray-900 transition-all duration-300">
                        <i class="fas fa-phone mr-2"></i>
                        Contact Us
                    </a>
                </div>
                
                <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                        <i class="fas fa-shipping-fast text-3xl text-white mb-4"></i>
                        <h3 class="text-xl font-bold text-white mb-2">Fast Delivery</h3>
                        <p class="text-white/80">Quick turnaround times</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                        <i class="fas fa-award text-3xl text-white mb-4"></i>
                        <h3 class="text-xl font-bold text-white mb-2">Premium Quality</h3>
                        <p class="text-white/80">Professional-grade materials</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                        <i class="fas fa-dollar-sign text-3xl text-white mb-4"></i>
                        <h3 class="text-xl font-bold text-white mb-2">Competitive Price</h3>
                        <p class="text-white/80">Best value for money</p>
                    </div>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Add scroll animation for cards
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            });

            document.querySelectorAll('.feature-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });

            // Character counter for additional requests textarea
            const textarea = document.getElementById('customer-remarks');
            const charCount = document.getElementById('char-count');
            
            if (textarea && charCount) {
                textarea.addEventListener('input', function() {
                    const currentLength = this.value.length;
                    charCount.textContent = currentLength;
                    
                    // Change color as approaching limit
                    if (currentLength > 250) {
                        charCount.style.color = '#ef4444'; // red
                    } else if (currentLength > 200) {
                        charCount.style.color = '#f59e0b'; // yellow
                    } else {
                        charCount.style.color = '#9ca3af'; // gray
                    }
                });
            }

            // Quantity Functionality
            initializeQuantityControls();

            // Size Converter Functionality
            initializeSizeConverter();

            // Material Options Functionality
            initializeMaterialOptions();

            // Machine Options Functionality
            initializeMachineOptions();

            // Delivery Options Functionality
            initializeDeliveryOptions();

            // Artwork Upload Functionality (Based on working media upload pattern)
            initializeArtworkUpload();

            // Initialize Smart Quote with default values
            setTimeout(() => {
                updateSmartQuote(1);
            }, 500);

            // Global debug function
            window.testMaterialPricing = function() {
                console.log('🔧 Testing material pricing...');
                const materialOptions = document.querySelectorAll('input[name="material"]');
                const machineOptions = document.querySelectorAll('input[name="machine"]');
                
                console.log('Found', materialOptions.length, 'material options:');
                materialOptions.forEach(opt => console.log('  -', opt.value, opt.checked ? '(selected)' : ''));
                
                console.log('Found', machineOptions.length, 'machine options:');
                machineOptions.forEach(opt => console.log('  -', opt.value, opt.checked ? '(selected)' : ''));
                
                console.log('Current material price:', getMaterialPrice(), '/sqft');
                console.log('Current machine price:', getMachinePrice(), '/sqft');
                
                updateSmartQuote(1);
            };

            function initializeSizeConverter() {
                console.log('📏 Initializing size converter...');

                const unitSelector = document.getElementById('unit-selector');
                const widthInput = document.getElementById('width-input');
                const heightInput = document.getElementById('height-input');
                const convertedWidth = document.getElementById('converted-width');
                const convertedHeight = document.getElementById('converted-height');
                const sqftDisplay = document.getElementById('sqft-display');

                // Conversion factors to inches
                const conversions = {
                    'in': 1,
                    'ft': 12,
                    'm': 39.3701,
                    'cm': 0.393701
                };

                // Unit display names
                const unitNames = {
                    'in': 'in',
                    'ft': 'ft', 
                    'm': 'm',
                    'cm': 'cm'
                };

                function updateDisplays() {
                    const selectedUnit = unitSelector.value;
                    const factor = conversions[selectedUnit];
                    
                    // Get input values
                    const inputWidth = parseFloat(widthInput.value) || 0;
                    const inputHeight = parseFloat(heightInput.value) || 0;
                    
                    // Convert to inches
                    const widthInInches = inputWidth * factor;
                    const heightInInches = inputHeight * factor;
                    
                    // Update kotak bawah (converted results in inches)
                    if (inputWidth > 0 && inputHeight > 0) {
                        convertedWidth.textContent = widthInInches.toFixed(1) + '"';
                        convertedHeight.textContent = heightInInches.toFixed(1) + '"';
                        
                        // Calculate and display square footage
                        const sqft = (widthInInches * heightInInches) / 144;
                        sqftDisplay.textContent = sqft.toFixed(1);
                        
                        // Update Smart Quote with new size
                        if (window.updateSmartQuoteWithSize) {
                            window.updateSmartQuoteWithSize(sqft);
                        }
                        
                        console.log('📐 Size converted:', inputWidth + 'x' + inputHeight, unitNames[selectedUnit], '→', widthInInches.toFixed(1) + 'x' + heightInInches.toFixed(1) + ' inches (' + sqft.toFixed(1) + ' sqft)');
                    } else {
                        // Reset kotak bawah jika tiada input
                        convertedWidth.textContent = '-';
                        convertedHeight.textContent = '-';
                        sqftDisplay.textContent = '-';
                    }
                }

                // Unit selector change
                if (unitSelector) {
                    unitSelector.addEventListener('change', function() {
                        updateDisplays();
                    });
                }

                // Width input change
                if (widthInput) {
                    widthInput.addEventListener('input', function() {
                        updateDisplays();
                    });
                }

                // Height input change
                if (heightInput) {
                    heightInput.addEventListener('input', function() {
                        updateDisplays();
                    });
                }

                // Initialize displays (kotak bawah kosong pada mula)
                updateDisplays();
                console.log('✅ Size converter initialized');
            }

            function initializeDeliveryOptions() {
                console.log('🚚 Initializing delivery options - ENHANCED VERSION...');
                
                const deliveryOptions = document.querySelectorAll('input[name="delivery"]');
                console.log('🚚 Found', deliveryOptions.length, 'delivery options');
                
                if (deliveryOptions.length === 0) {
                    console.error('❌ No delivery options found! Check if elements exist in DOM');
                    
                    // Debug DOM state
                    setTimeout(() => {
                        const laterCheck = document.querySelectorAll('input[name="delivery"]');
                        console.log('🚚 Delayed check found', laterCheck.length, 'delivery options');
                        if (laterCheck.length > 0) {
                            console.log('🚚 Re-initializing delivery options...');
                            initializeDeliveryOptions();
                        }
                    }, 1000);
                    return;
                }
                
                deliveryOptions.forEach((option, index) => {
                    const markup = option.getAttribute('data-delivery-markup');
                    const name = option.getAttribute('data-delivery-name');
                    console.log(`🚚 Option ${index + 1}: ${option.value} | Markup: ${markup} | Name: ${name} | Checked: ${option.checked}`);
                    
                    // Remove any existing event listeners to avoid duplicates
                    option.removeEventListener('change', handleDeliveryChange);
                    
                    // Add enhanced event listener
                    option.addEventListener('change', function() {
                        console.log('🔥 DELIVERY CHANGE EVENT FIRED for:', this.value);
                        console.log('🔥 Element data:', {
                            value: this.value,
                            markup: this.getAttribute('data-delivery-markup'),
                            name: this.getAttribute('data-delivery-name')
                        });
                        
                        // Call direct update function from test page
                        updateDeliveryDisplayDirect(this);
                    });
                    
                    // Also add click listener as backup
                    option.parentElement.addEventListener('click', function(e) {
                        if (e.target.type === 'radio' || e.target.tagName === 'INPUT') {
                            console.log('🖱️ Click backup triggered for:', option.value);
                            setTimeout(() => {
                                if (option.checked) {
                                    updateDeliveryDisplayDirect(option);
                                }
                            }, 50);
                        }
                    });
                });
                
                // Test initial delivery state
                const checkedDelivery = document.querySelector('input[name="delivery"]:checked');
                console.log('🎯 Initial checked delivery:', checkedDelivery?.value, 'Markup:', checkedDelivery?.getAttribute('data-delivery-markup'));
                
                // Initialize display with current selection
                if (checkedDelivery) {
                    console.log('🎯 Setting initial delivery display...');
                    setTimeout(() => {
                        updateDeliveryDisplayDirect(checkedDelivery);
                    }, 100);
                }
                
                console.log('✅ Delivery options initialized with', deliveryOptions.length, 'enhanced listeners and backup clicks');
            }

            function initializeMaterialOptions() {
                console.log('🏗️ Initializing material options...');
                
                const materialOptions = document.querySelectorAll('input[name="material"]');
                console.log('🏗️ Found', materialOptions.length, 'material options');
                
                materialOptions.forEach((option, index) => {
                    console.log('🏗️ Adding enhanced listener to material option', index, ':', option.value, 'Rate:', option.getAttribute('data-rate-per-sqft'));
                    option.addEventListener('change', function() {
                        handleMaterialChange(this);
                    });
                });
                
                console.log('✅ Material options initialized with', materialOptions.length, 'listeners');
            }

            function initializeMachineOptions() {
                console.log('🖨️ Initializing machine options...');
                
                const machineOptions = document.querySelectorAll('input[name="machine"]');
                console.log('🖨️ Found', machineOptions.length, 'machine options');
                
                machineOptions.forEach((option, index) => {
                    console.log('🖨️ Adding enhanced listener to machine option', index, ':', option.value, 'Cost:', option.getAttribute('data-additional-cost'));
                    option.addEventListener('change', function() {
                        handleMachineChange(this);
                    });
                });
                
                console.log('✅ Machine options initialized with', machineOptions.length, 'listeners');
            }

            function updateMaterialDisplay(materialValue) {
                const materialNameDisplay = document.getElementById('quote-material-name');
                const materialPriceDisplay = document.getElementById('quote-material-price');
                
                if (materialNameDisplay && materialPriceDisplay) {
                    let materialName = '';
                    let materialPrice = '';
                    
                    switch(materialValue) {
                        case 'standard_vinyl':
                            materialName = 'Standard Vinyl';
                            materialPrice = 'RM 8/sqft';
                            break;
                        case 'premium_vinyl':
                            materialName = 'Premium Vinyl';
                            materialPrice = 'RM 12/sqft';
                            break;
                        case 'mesh_material':
                            materialName = 'Mesh Material';
                            materialPrice = 'RM 15/sqft';
                            break;
                        default:
                            materialName = 'Standard Vinyl';
                            materialPrice = 'RM 8/sqft';
                    }
                    
                    materialNameDisplay.textContent = materialName;
                    materialPriceDisplay.textContent = materialPrice;
                }
            }

            function initializeQuantityControls() {
                console.log('🧮 Initializing quantity controls...');

                const quantityInput = document.getElementById('quantity-input');
                const decreaseBtn = document.getElementById('quantity-decrease');
                const increaseBtn = document.getElementById('quantity-increase');
                const totalQuantityDisplay = document.getElementById('total-quantity');

                let currentQuantity = 1;

                // Update quantity display
                function updateQuantityDisplay(quantity) {
                    currentQuantity = Math.max(1, Math.min(1000, quantity));
                    quantityInput.value = currentQuantity;
                    totalQuantityDisplay.textContent = currentQuantity;
                    
                    // Update button states
                    if (currentQuantity <= 1) {
                        decreaseBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        decreaseBtn.disabled = true;
                    } else {
                        decreaseBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                        decreaseBtn.disabled = false;
                    }

                    // Update Smart Quote section
                    updateSmartQuote(currentQuantity);

                    // Update bulk pricing highlights
                    updateBulkPricingDisplay(currentQuantity);
                    
                    console.log('📊 Quantity updated to:', currentQuantity);
                }

                // Decrease quantity
                if (decreaseBtn) {
                    decreaseBtn.addEventListener('click', function() {
                        updateQuantityDisplay(currentQuantity - 1);
                    });
                }

                // Increase quantity
                if (increaseBtn) {
                    increaseBtn.addEventListener('click', function() {
                        updateQuantityDisplay(currentQuantity + 1);
                    });
                }

                // Direct input change
                if (quantityInput) {
                    quantityInput.addEventListener('input', function() {
                        const value = parseInt(this.value) || 1;
                        updateQuantityDisplay(value);
                    });

                    quantityInput.addEventListener('blur', function() {
                        if (!this.value || parseInt(this.value) < 1) {
                            updateQuantityDisplay(1);
                        }
                    });
                }

                // Global function for quick quantity buttons
                window.setQuantity = function(quantity) {
                    updateQuantityDisplay(quantity);
                    
                    // Visual feedback for quick buttons
                    const quickBtns = document.querySelectorAll('.quantity-quick-btn');
                    quickBtns.forEach(btn => {
                        btn.classList.remove('bg-blue-100', 'border-blue-400', 'text-blue-700');
                        btn.classList.add('bg-white', 'border-gray-300');
                    });
                    
                    const clickedBtn = event.target;
                    clickedBtn.classList.remove('bg-white', 'border-gray-300');
                    clickedBtn.classList.add('bg-blue-100', 'border-blue-400', 'text-blue-700');
                    
                    // Reset button style after delay
                    setTimeout(() => {
                        clickedBtn.classList.remove('bg-blue-100', 'border-blue-400', 'text-blue-700');
                        clickedBtn.classList.add('bg-white', 'border-gray-300');
                    }, 2000);
                };

                // Data-driven Smart Quote with debounced updates - New Implementation
                let smartQuoteUpdateTimeout;
                
                function updateSmartQuote(quantity = null) {
                    const startTime = performance.now();
                    
                    // Clear any existing timeout for debouncing
                    if (smartQuoteUpdateTimeout) {
                        clearTimeout(smartQuoteUpdateTimeout);
                    }
                    
                    // Debounce updates by 150ms
                    smartQuoteUpdateTimeout = setTimeout(() => {
                        executeSmartQuoteUpdate(quantity, startTime);
                    }, 150);
                }
                
                function executeSmartQuoteUpdate(quantity, startTime) {
                    console.log('🔄 Smart Quote Update Started');
                    
                    try {
                        // Get current values from data attributes and DOM elements
                        const breakdown = document.getElementById('smart-quote-breakdown');
                        const currentQuantity = quantity || parseInt(document.getElementById('quantity-input')?.value || 1);
                        
                        // Get square footage from size converter or default
                        const sqftDisplay = document.getElementById('sqft-display');
                        let sqft = 6.0;
                        if (sqftDisplay && sqftDisplay.textContent !== '-') {
                            sqft = parseFloat(sqftDisplay.textContent) || 6.0;
                        }
                        
                        // Get data-driven values from selected options
                        const materialRate = getMaterialPriceFromData();
                        const machineAdditionalCost = getMachineCostFromData();
                        const materialName = getMaterialNameFromData();
                        const deliveryMarkup = getDeliveryMarkupFromData();
                        
                        // Calculate subtotal: (material + machine cost) × sqft × quantity
                        const subtotal = (materialRate + machineAdditionalCost) * sqft * currentQuantity;
                        
                        // Apply bulk discounts
                        let discount = 0;
                        if (currentQuantity >= 50) discount = 0.15;
                        else if (currentQuantity >= 25) discount = 0.10;
                        else if (currentQuantity >= 10) discount = 0.05;
                        
                        const discountedSubtotal = subtotal * (1 - discount);
                        
                        // Calculate SST (10%)
                        const sstAmount = discountedSubtotal * 0.10;
                        
                        // Calculate final total (subtotal + SST, delivery applied separately)
                        const totalWithSST = discountedSubtotal + sstAmount;
                        const finalTotal = totalWithSST * (1 + deliveryMarkup);
                        
                        // Update DOM elements with calculated values
                        updateSmartQuoteDOM({
                            sqft,
                            materialRate,
                            machineAdditionalCost,
                            materialName,
                            quantity: currentQuantity,
                            subtotal: discountedSubtotal,
                            sstAmount,
                            totalWithSST: finalTotal,
                            discount,
                            deliveryMarkup
                        });
                        
                        // Update data attributes for consistency
                        if (breakdown) {
                            breakdown.setAttribute('data-current-sqft', sqft.toString());
                            breakdown.setAttribute('data-current-material-rate', materialRate.toString());
                            breakdown.setAttribute('data-current-machine-cost', machineAdditionalCost.toString());
                            breakdown.setAttribute('data-current-quantity', currentQuantity.toString());
                        }
                        
                        const endTime = performance.now();
                        const updateTime = endTime - startTime;
                        
                        console.log(`✅ Smart Quote Updated in ${updateTime.toFixed(1)}ms: Qty=${currentQuantity}, Sqft=${sqft.toFixed(1)}, Material=RM${materialRate}/sqft, Machine=+RM${machineAdditionalCost}/sqft, Total=RM${finalTotal.toFixed(2)} (${discount > 0 ? `${(discount*100).toFixed(0)}% discount, ` : ''}Delivery: +${(deliveryMarkup*100).toFixed(0)}%)`);
                        
                    } catch (error) {
                        console.error('❌ Smart Quote Update Failed:', error);
                    }
                }
                
                function updateSmartQuoteDOM(values) {
                    console.log('📱 updateSmartQuoteDOM called with deliveryMarkup:', values.deliveryMarkup);
                    
                    // Calculate delivery cost breakdown
                    const subtotalWithSST = values.subtotal + values.sstAmount;
                    const deliveryCost = subtotalWithSST * values.deliveryMarkup;
                    
                    console.log('📊 Delivery calculations:', {
                        subtotalWithSST: subtotalWithSST.toFixed(2),
                        deliveryMarkup: values.deliveryMarkup,
                        deliveryCost: deliveryCost.toFixed(2),
                        finalTotal: values.totalWithSST.toFixed(2)
                    });
                    
                    // Update individual elements (excluding delivery - handled separately)
                    const elements = {
                        'quote-sqft-display': values.sqft.toFixed(1),
                        'quote-material-name': values.materialName,
                        'quote-material-rate': values.materialRate.toString(),
                        'quote-machine-cost': values.machineAdditionalCost.toString(),
                        'quote-quantity': values.quantity.toString(),
                        'quote-subtotal': `RM ${values.subtotal.toFixed(2)}`,
                        'quote-sst': `RM ${values.sstAmount.toFixed(2)}`,
                        'quote-total': `RM ${values.totalWithSST.toFixed(2)}`
                    };
                    
                    // Update delivery display with dynamic names and styling
                    const deliveryNameElement = document.getElementById('quote-delivery-name');
                    const deliveryCostElement = document.getElementById('quote-delivery-cost');
                    const deliveryRowElement = document.getElementById('quote-delivery-row');
                    
                    if (deliveryNameElement && deliveryCostElement) {
                        let deliveryDisplayName, deliveryDisplayCost, rowStyle = '';
                        
                        if (values.deliveryMarkup === 0) {
                            // Standard delivery
                            deliveryDisplayName = 'Delivery (Standard)';
                            deliveryDisplayCost = 'Free';
                            rowStyle = 'text-green-600'; // Green for free
                        } else if (values.deliveryMarkup === 0.3) {
                            // Next day delivery
                            deliveryDisplayName = 'Delivery (Next Day +30%)';
                            deliveryDisplayCost = `+RM ${deliveryCost.toFixed(2)}`;
                            rowStyle = 'text-orange-600'; // Orange for next day
                        } else if (values.deliveryMarkup === 0.5) {
                            // Same day delivery  
                            deliveryDisplayName = 'Delivery (Same Day +50%)';
                            deliveryDisplayCost = `+RM ${deliveryCost.toFixed(2)}`;
                            rowStyle = 'text-red-600'; // Red for same day (urgent)
                        } else {
                            // Custom markup
                            const percentage = (values.deliveryMarkup * 100).toFixed(0);
                            deliveryDisplayName = `Delivery (+${percentage}%)`;
                            deliveryDisplayCost = `+RM ${deliveryCost.toFixed(2)}`;
                            rowStyle = 'text-blue-600'; // Blue for custom
                        }
                        
                        // Smooth update with fade effect
                        if (deliveryRowElement) {
                            // Add fade-out effect
                            deliveryRowElement.style.opacity = '0.5';
                            deliveryRowElement.style.transform = 'scale(0.95)';
                            
                            setTimeout(() => {
                                // Update content
                                deliveryNameElement.textContent = deliveryDisplayName;
                                deliveryCostElement.textContent = deliveryDisplayCost;
                                
                                // Remove old color classes
                                deliveryRowElement.className = deliveryRowElement.className
                                    .replace(/text-(green|orange|red|blue|gray)-\d+/g, '')
                                    .trim();
                                // Add new color class
                                deliveryRowElement.classList.add(rowStyle);
                                
                                // Add fade-in effect
                                deliveryRowElement.style.opacity = '1';
                                deliveryRowElement.style.transform = 'scale(1)';
                                
                                // Add a subtle pulse effect for emphasis
                                deliveryRowElement.classList.add('animate-pulse');
                                setTimeout(() => {
                                    deliveryRowElement.classList.remove('animate-pulse');
                                }, 500);
                            }, 150);
                        } else {
                            // Fallback without animation
                            deliveryNameElement.textContent = deliveryDisplayName;
                            deliveryCostElement.textContent = deliveryDisplayCost;
                        }
                        
                        console.log('📝 Delivery display updated:', deliveryDisplayName, '→', deliveryDisplayCost);
                    } else {
                        console.warn('⚠️ Delivery display elements not found');
                    }
                    
                    Object.entries(elements).forEach(([id, value]) => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.textContent = value;
                        }
                    });
                    
                    // Update size display 
                    const sizeDisplay = document.getElementById('quote-size-display');
                    if (sizeDisplay && values.sqft > 0) {
                        const widthFt = Math.sqrt(values.sqft * 1.5).toFixed(1);
                        const heightFt = Math.sqrt(values.sqft / 1.5).toFixed(1);
                        sizeDisplay.textContent = `${widthFt}×${heightFt} ft`;
                    }
                    
                    // Apply visual feedback
                    const quoteTotal = document.getElementById('quote-total');
                    if (quoteTotal) {
                        if (values.discount > 0 || values.deliveryMarkup > 0) {
                            quoteTotal.classList.add('text-green-600', 'font-bold');
                            quoteTotal.classList.remove('text-lg');
                        } else {
                            quoteTotal.classList.remove('text-green-600', 'font-bold');
                            quoteTotal.classList.add('text-lg');
                        }
                    }
                }

                // Data-driven pricing functions - New Implementation
                function getMaterialPriceFromData() {
                    const selectedMaterial = document.querySelector('input[name="material"]:checked');
                    if (selectedMaterial && selectedMaterial.hasAttribute('data-rate-per-sqft')) {
                        return parseFloat(selectedMaterial.getAttribute('data-rate-per-sqft')) || 8;
                    }
                    return 8; // fallback to standard vinyl
                }
                
                function getMachineCostFromData() {
                    const selectedMachine = document.querySelector('input[name="machine"]:checked');
                    if (selectedMachine && selectedMachine.hasAttribute('data-additional-cost')) {
                        return parseFloat(selectedMachine.getAttribute('data-additional-cost')) || 0;
                    }
                    return 0; // fallback to eco-solvent (no additional cost)
                }
                
                function getMaterialNameFromData() {
                    const selectedMaterial = document.querySelector('input[name="material"]:checked');
                    if (selectedMaterial && selectedMaterial.hasAttribute('data-material-name')) {
                        return selectedMaterial.getAttribute('data-material-name');
                    }
                    return 'Standard Vinyl'; // fallback
                }
                
                function getDeliveryMarkupFromData() {
                    const selectedDelivery = document.querySelector('input[name="delivery"]:checked');
                    console.log('🔍 getDeliveryMarkupFromData - selectedDelivery:', selectedDelivery);
                    
                    if (selectedDelivery && selectedDelivery.hasAttribute('data-delivery-markup')) {
                        const markup = parseFloat(selectedDelivery.getAttribute('data-delivery-markup')) || 0;
                        console.log('📊 Delivery markup found:', markup, 'from value:', selectedDelivery.value);
                        return markup;
                    }
                    
                    console.log('⚠️ No delivery markup found, using fallback 0');
                    return 0; // fallback to standard delivery
                }
                
                // Legacy functions for backward compatibility (will be deprecated)
                function getMaterialPrice() {
                    console.warn('⚠️ getMaterialPrice() is deprecated, use getMaterialPriceFromData()');
                    return getMaterialPriceFromData();
                }
                
                function getMachinePrice() {
                    console.warn('⚠️ getMachinePrice() is deprecated, use getMachineCostFromData()');
                    return getMachineCostFromData();
                }
                
                function getDeliveryMarkup() {
                    console.warn('⚠️ getDeliveryMarkup() is deprecated, use getDeliveryMarkupFromData()');
                    return getDeliveryMarkupFromData();
                }

                // Global function to update Smart Quote with size changes
                window.updateSmartQuoteWithSize = function(sqft) {
                    const quoteSizeDisplay = document.getElementById('quote-size-display');
                    
                    if (quoteSizeDisplay) {
                        // Convert to feet for display (approximate)
                        const widthFt = Math.sqrt(sqft * 1.5).toFixed(1);
                        const heightFt = Math.sqrt(sqft / 1.5).toFixed(1);
                        quoteSizeDisplay.textContent = widthFt + '×' + heightFt + ' ft';
                    }
                    
                    // Trigger full quote update with current quantity
                    const currentQuantity = parseInt(document.getElementById('quantity-input')?.value || 1);
                    updateSmartQuote(currentQuantity);
                };
                
                // API validation function for authoritative calculations
                async function validateQuoteWithAPI(forceValidation = false) {
                    // Only validate on major changes or when forced
                    if (!forceValidation) return;
                    
                    try {
                        console.log('🔍 Validating quote with API...');
                        
                        // Gather current form data
                        const material = document.querySelector('input[name="material"]:checked')?.value;
                        const machine = document.querySelector('input[name="machine"]:checked')?.value;
                        const delivery = document.querySelector('input[name="delivery"]:checked')?.value;
                        const quantity = parseInt(document.getElementById('quantity-input')?.value || 1);
                        
                        // Get square footage
                        const sqftDisplay = document.getElementById('sqft-display');
                        const sqft = sqftDisplay && sqftDisplay.textContent !== '-' 
                            ? parseFloat(sqftDisplay.textContent) || 6.0 
                            : 6.0;
                        
                        if (!material || !machine || !delivery) {
                            console.warn('⚠️ Cannot validate quote: missing required selections');
                            return;
                        }
                        
                        const requestData = {
                            material,
                            machine,
                            delivery,
                            sqft,
                            quantity
                        };
                        
                        const response = await fetch('/api/quote/{{ $subcategory }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(requestData)
                        });
                        
                        if (!response.ok) {
                            throw new Error(`API Error: ${response.status} ${response.statusText}`);
                        }
                        
                        const result = await response.json();
                        
                        if (result.success && result.data) {
                            console.log(`✅ API Validation Complete in ${result.meta.processing_time_ms}ms`);
                            console.log('📊 Server calculation:', result.data.breakdown);
                            
                            // Optional: Compare with frontend calculation for debugging
                            const frontendTotal = parseFloat(document.getElementById('quote-total')?.textContent?.replace('RM ', '') || '0');
                            const serverTotal = result.data.breakdown.total;
                            const difference = Math.abs(frontendTotal - serverTotal);
                            
                            if (difference > 0.01) {
                                console.warn(`⚠️ Price difference detected: Frontend=RM${frontendTotal}, Server=RM${serverTotal}, Diff=RM${difference.toFixed(2)}`);
                            } else {
                                console.log('✅ Frontend and server calculations match');
                            }
                            
                            return result.data;
                        } else {
                            throw new Error(result.message || 'API validation failed');
                        }
                        
                    } catch (error) {
                        console.error('❌ API validation failed:', error.message);
                        // Continue with frontend calculations on API failure
                        return null;
                    }
                }
                
                // Enhanced material change handler with API validation
                function handleMaterialChange(element) {
                    console.log('🏗️ Material changed to:', element.value);
                    
                    // Update material display immediately
                    const materialName = element.getAttribute('data-material-name');
                    const materialRate = element.getAttribute('data-rate-per-sqft');
                    
                    updateMaterialDisplay(element.value);
                    
                    // Update Smart Quote with current quantity
                    const currentQuantity = parseInt(document.getElementById('quantity-input')?.value || 1);
                    updateSmartQuote(currentQuantity);
                    
                    // Validate with API after a delay
                    setTimeout(() => validateQuoteWithAPI(true), 300);
                }
                
                // Enhanced machine change handler with API validation  
                function handleMachineChange(element) {
                    console.log('🖨️ Machine changed to:', element.value);
                    
                    // Update Smart Quote with current quantity
                    const currentQuantity = parseInt(document.getElementById('quantity-input')?.value || 1);
                    updateSmartQuote(currentQuantity);
                    
                    // Validate with API after a delay
                    setTimeout(() => validateQuoteWithAPI(true), 300);
                }
                
                // Enhanced delivery change handler - WORKING VERSION from test page
                function handleDeliveryChange(element) {
                    const deliveryMarkup = parseFloat(element.getAttribute('data-delivery-markup')) || 0;
                    const deliveryName = element.getAttribute('data-delivery-name') || element.value;
                    
                    console.log('🚚 Delivery changed to:', element.value, 'Markup:', (deliveryMarkup * 100) + '%', 'Name:', deliveryName);
                    
                    // Use simple direct update approach that works
                    updateDeliveryDisplayDirect(element);
                    
                    // Also update full Smart Quote for consistency  
                    const currentQuantity = parseInt(document.getElementById('quantity-input')?.value || 1);
                    console.log('🚚 Updating Smart Quote with quantity:', currentQuantity, 'and delivery markup:', deliveryMarkup);
                    
                    updateSmartQuote(currentQuantity);
                    
                    // Validate with API after a delay
                    setTimeout(() => validateQuoteWithAPI(true), 300);
                }
                
                // COMPLETE Smart Quote update - Updates ALL elements when delivery changes
                function updateDeliveryDisplayDirect(selectedDelivery) {
                    console.log('🎯 updateDeliveryDisplayDirect called for:', selectedDelivery.value);
                    
                    // Get current values for calculation
                    const sqftDisplay = document.getElementById('sqft-display');
                    let sqft = 6.0;
                    if (sqftDisplay && sqftDisplay.textContent !== '-') {
                        sqft = parseFloat(sqftDisplay.textContent) || 6.0;
                    }
                    
                    const materialRate = getMaterialPriceFromData();
                    const machineAdditionalCost = getMachineCostFromData();
                    const materialName = getMaterialNameFromData();
                    const currentQuantity = parseInt(document.getElementById('quantity-input')?.value || 1);
                    const deliveryMarkup = parseFloat(selectedDelivery.getAttribute('data-delivery-markup')) || 0;
                    
                    console.log('📊 Current values:', {
                        sqft,
                        materialRate,
                        machineAdditionalCost, 
                        materialName,
                        currentQuantity,
                        deliveryMarkup
                    });
                    
                    // Calculate totals
                    const subtotal = (materialRate + machineAdditionalCost) * sqft * currentQuantity;
                    let discount = 0;
                    if (currentQuantity >= 50) discount = 0.15;
                    else if (currentQuantity >= 25) discount = 0.10;
                    else if (currentQuantity >= 10) discount = 0.05;
                    
                    const discountedSubtotal = subtotal * (1 - discount);
                    const sstAmount = discountedSubtotal * 0.10;
                    const subtotalWithSST = discountedSubtotal + sstAmount;
                    const deliveryCost = subtotalWithSST * deliveryMarkup;
                    const finalTotal = subtotalWithSST * (1 + deliveryMarkup);
                    
                    console.log('💰 Calculations:', {
                        subtotal: subtotal.toFixed(2),
                        discount: (discount * 100) + '%',
                        discountedSubtotal: discountedSubtotal.toFixed(2),
                        sstAmount: sstAmount.toFixed(2),
                        subtotalWithSST: subtotalWithSST.toFixed(2),
                        deliveryCost: deliveryCost.toFixed(2),
                        finalTotal: finalTotal.toFixed(2)
                    });
                    
                    // Get ALL Smart Quote elements for complete update
                    const elements = {
                        sqftDisplay: document.getElementById('quote-sqft-display'),
                        materialNameEl: document.getElementById('quote-material-name'),
                        materialRateEl: document.getElementById('quote-material-rate'),
                        machineRateEl: document.getElementById('quote-machine-cost'),
                        quantityEl: document.getElementById('quote-quantity'),
                        subtotalEl: document.getElementById('quote-subtotal'),
                        sstEl: document.getElementById('quote-sst'),
                        deliveryNameEl: document.getElementById('quote-delivery-name'),
                        deliveryCostEl: document.getElementById('quote-delivery-cost'),
                        deliveryRowEl: document.getElementById('quote-delivery-row'),
                        totalEl: document.getElementById('quote-total'),
                        sizeDisplayEl: document.getElementById('quote-size-display')
                    };
                    
                    // Check if all required elements exist
                    const missingElements = Object.entries(elements)
                        .filter(([key, element]) => !element)
                        .map(([key]) => key);
                    
                    if (missingElements.length > 0) {
                        console.error('❌ Missing elements:', missingElements);
                        return;
                    }
                    
                    // Determine delivery display values
                    let deliveryDisplayName, deliveryDisplayCost, rowStyle = '';
                    
                    if (deliveryMarkup === 0) {
                        deliveryDisplayName = 'Delivery (Standard)';
                        deliveryDisplayCost = 'Free';
                        rowStyle = 'text-green-600';
                    } else if (deliveryMarkup === 0.3) {
                        deliveryDisplayName = 'Delivery (Next Day +30%)';
                        deliveryDisplayCost = `+RM ${deliveryCost.toFixed(2)}`;
                        rowStyle = 'text-orange-600';
                    } else if (deliveryMarkup === 0.5) {
                        deliveryDisplayName = 'Delivery (Same Day +50%)';
                        deliveryDisplayCost = `+RM ${deliveryCost.toFixed(2)}`;
                        rowStyle = 'text-red-600';
                    } else {
                        const percentage = (deliveryMarkup * 100).toFixed(0);
                        deliveryDisplayName = `Delivery (+${percentage}%)`;
                        deliveryDisplayCost = `+RM ${deliveryCost.toFixed(2)}`;
                        rowStyle = 'text-blue-600';
                    }
                    
                    console.log('🎨 Updating ALL Smart Quote elements...');
                    
                    // Smooth animation on delivery row
                    elements.deliveryRowEl.style.opacity = '0.5';
                    elements.deliveryRowEl.style.transform = 'scale(0.95)';
                    
                    setTimeout(() => {
                        // UPDATE ALL SMART QUOTE ELEMENTS
                        elements.sqftDisplay.textContent = sqft.toFixed(1);
                        elements.materialNameEl.textContent = materialName;
                        elements.materialRateEl.textContent = materialRate.toString();
                        elements.machineRateEl.textContent = machineAdditionalCost.toString();
                        elements.quantityEl.textContent = currentQuantity.toString();
                        elements.subtotalEl.textContent = `RM ${discountedSubtotal.toFixed(2)}`;
                        elements.sstEl.textContent = `RM ${sstAmount.toFixed(2)}`;
                        
                        // Update delivery display
                        elements.deliveryNameEl.textContent = deliveryDisplayName;
                        elements.deliveryCostEl.textContent = deliveryDisplayCost;
                        
                        // Update total
                        elements.totalEl.textContent = `RM ${finalTotal.toFixed(2)}`;
                        
                        // Update size display
                        if (sqft > 0) {
                            const widthFt = Math.sqrt(sqft * 1.5).toFixed(1);
                            const heightFt = Math.sqrt(sqft / 1.5).toFixed(1);
                            elements.sizeDisplayEl.textContent = `${widthFt}×${heightFt} ft`;
                        }
                        
                        // Update delivery row styling
                        elements.deliveryRowEl.className = `flex justify-between text-sm transition-all duration-300 ease-in-out ${rowStyle}`;
                        
                        // Fade back in
                        elements.deliveryRowEl.style.opacity = '1';
                        elements.deliveryRowEl.style.transform = 'scale(1)';
                        
                        console.log('✅ ALL Smart Quote elements updated successfully');
                        console.log('📊 Final display:', {
                            delivery: deliveryDisplayName,
                            cost: deliveryDisplayCost,
                            total: `RM ${finalTotal.toFixed(2)}`
                        });
                    }, 150);
                }

                // Update bulk pricing display based on quantity
                function updateBulkPricingDisplay(quantity) {
                    const bulkInfo = document.querySelector('.mt-4.p-3.bg-blue-50');
                    if (!bulkInfo) return;

                    let discountText = '';
                    let discountClass = 'text-blue-700';

                    if (quantity >= 50) {
                        discountText = '🎉 15% bulk discount applied!';
                        discountClass = 'text-green-700 font-medium';
                    } else if (quantity >= 25) {
                        discountText = '🎉 10% bulk discount applied!';
                        discountClass = 'text-green-700 font-medium';
                    } else if (quantity >= 10) {
                        discountText = '🎉 5% bulk discount applied!';
                        discountClass = 'text-green-700 font-medium';
                    }

                    const discountDisplay = bulkInfo.querySelector('.discount-applied') || (() => {
                        const div = document.createElement('div');
                        div.className = 'discount-applied text-xs mt-1';
                        bulkInfo.querySelector('div:last-child').appendChild(div);
                        return div;
                    })();

                    discountDisplay.textContent = discountText;
                    discountDisplay.className = `discount-applied text-xs mt-1 ${discountClass}`;
                }

                // Initialize display
                updateQuantityDisplay(1);
                console.log('✅ Quantity controls initialized');
            }

            function initializeArtworkUpload() {
                console.log('🎨 Initializing artwork upload...');
                
                // Get elements
                const dropzone = document.getElementById('artwork-dropzone');
                const fileInput = document.getElementById('artwork-file-input');
                const uploadProgress = document.getElementById('artwork-upload-progress');
                const uploadedFilesList = document.getElementById('uploaded-files-list');
                const filesContainer = document.getElementById('files-container');
                const progressBar = document.getElementById('upload-progress-bar');
                const uploadPercentage = document.getElementById('upload-percentage');
                
                let selectedFiles = [];
                let uploadedFiles = [];

                // Dropzone click handler
                if (dropzone && fileInput) {
                    dropzone.addEventListener('click', function(e) {
                        console.log('🎨 Dropzone clicked - triggering file input');
                        e.preventDefault();
                        e.stopPropagation();
                        fileInput.click();
                    });
                }

                // File input change handler
                if (fileInput) {
                    fileInput.addEventListener('change', function(e) {
                        console.log('📋 Artwork files selected:', e.target.files.length);
                        selectedFiles = Array.from(e.target.files);
                        
                        if (selectedFiles.length > 0) {
                            uploadArtworkFiles(selectedFiles);
                        }
                    });
                }

                // Drag and Drop functionality
                if (dropzone) {
                    // Prevent default drag behaviors
                    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                        dropzone.addEventListener(eventName, preventDefaults, false);
                    });
                    
                    function preventDefaults(e) {
                        e.preventDefault();
                        e.stopPropagation();
                    }
                    
                    // Highlight drop area when item is dragged over
                    ['dragenter', 'dragover'].forEach(eventName => {
                        dropzone.addEventListener(eventName, function() {
                            console.log('🟣 Artwork drag enter/over');
                            dropzone.classList.add('border-purple-500', 'from-purple-100', 'to-indigo-100');
                        }, false);
                    });
                    
                    ['dragleave', 'drop'].forEach(eventName => {
                        dropzone.addEventListener(eventName, function() {
                            console.log('🟣 Artwork drag leave/drop');
                            dropzone.classList.remove('border-purple-500', 'from-purple-100', 'to-indigo-100');
                        }, false);
                    });
                    
                    // Handle dropped files
                    dropzone.addEventListener('drop', function(e) {
                        console.log('📦 Artwork files dropped');
                        const dt = e.dataTransfer;
                        const files = Array.from(dt.files);
                        
                        if (files.length > 0) {
                            console.log('📂 Processing dropped artwork files:', files.length);
                            uploadArtworkFiles(files);
                        }
                    }, false);
                }


                function uploadArtworkFiles(files) {
                    console.log('🚀 Starting artwork upload...', files.length, 'files');
                    
                    // Show progress
                    if (uploadProgress) {
                        uploadProgress.classList.remove('hidden');
                    }

                    // Prepare form data (same as media upload pattern)
                    const formData = new FormData();
                    files.forEach((file, index) => {
                        console.log(`📎 Adding artwork file ${index + 1}: ${file.name}`);
                        formData.append('files[]', file);
                    });
                    
                    // Add metadata for artwork context
                    formData.append('title', 'Artwork for ' + (document.title || 'Banner Printing'));
                    formData.append('alt_text', 'Customer artwork upload');
                    
                    // Use the same upload endpoint as media (working pattern)
                    const uploadUrl = '/admin/media/upload'; // Using the same working endpoint
                    
                    // Simulate progress for better UX
                    let progress = 0;
                    const progressInterval = setInterval(() => {
                        progress += Math.random() * 15;
                        if (progress > 90) progress = 90;
                        updateProgress(progress);
                    }, 200);

                    fetch(uploadUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(response => {
                        clearInterval(progressInterval);
                        updateProgress(100);
                        
                        console.log('📡 Artwork upload response status:', response.status);
                        
                        if (!response.ok) {
                            return response.text().then(text => {
                                console.error('❌ Artwork upload error response:', text);
                                throw new Error(`Upload failed: ${response.status} ${text}`);
                            });
                        }
                        return response.json();
                    })
                    .then(result => {
                        console.log('✅ Artwork upload success:', result);
                        
                        // Hide progress, show success
                        setTimeout(() => {
                            if (uploadProgress) uploadProgress.classList.add('hidden');
                            showUploadedFiles(files, result);
                        }, 500);
                    })
                    .catch(error => {
                        console.error('❌ Artwork upload error:', error);
                        clearInterval(progressInterval);
                        
                        if (uploadProgress) uploadProgress.classList.add('hidden');
                        
                        // Show user-friendly error
                        alert('Upload failed: ' + error.message + '\n\nPlease try again or contact support if the problem persists.');
                    });
                }

                function updateProgress(percent) {
                    if (progressBar) {
                        progressBar.style.width = percent + '%';
                    }
                    if (uploadPercentage) {
                        uploadPercentage.textContent = Math.round(percent) + '%';
                    }
                }

                function showUploadedFiles(files, result) {
                    if (!uploadedFilesList || !filesContainer) return;
                    
                    uploadedFiles = uploadedFiles.concat(files);
                    
                    // Clear and rebuild file list
                    filesContainer.innerHTML = '';
                    
                    uploadedFiles.forEach((file, index) => {
                        const fileDiv = document.createElement('div');
                        fileDiv.className = 'flex items-center justify-between px-3 py-2 bg-green-50 border border-green-200 rounded-lg text-sm';
                        fileDiv.innerHTML = `
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-file-image text-green-600 text-sm"></i>
                                <span class="font-medium text-green-900 truncate">${file.name}</span>
                                <span class="text-xs text-green-600">(${Math.round(file.size/1024)} KB)</span>
                            </div>
                            <button onclick="removeUploadedFile(${index})" class="text-red-500 hover:text-red-700 ml-2 flex-shrink-0">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        `;
                        filesContainer.appendChild(fileDiv);
                    });
                    
                    uploadedFilesList.classList.remove('hidden');
                    
                    // Update dropzone text for compact layout
                    const uploadTitle = dropzone.querySelector('#artwork-upload-text h4');
                    if (uploadTitle) {
                        uploadTitle.textContent = `${uploadedFiles.length} file(s) ready - Click to add more`;
                    }

                    // Update requirement status
                    updateArtworkRequirementStatus();
                }

                // Global function for removing files
                window.removeUploadedFile = function(index) {
                    uploadedFiles.splice(index, 1);
                    if (uploadedFiles.length === 0) {
                        uploadedFilesList.classList.add('hidden');
                        const uploadTitle = dropzone.querySelector('#artwork-upload-text h4');
                        if (uploadTitle) {
                            uploadTitle.textContent = 'Drop files or click to browse';
                        }
                    } else {
                        showUploadedFiles(uploadedFiles, null);
                    }
                    // Update requirement status
                    updateArtworkRequirementStatus();
                };

                // Add artwork validation for order submission
                window.validateArtworkUpload = function() {
                    if (uploadedFiles.length === 0) {
                        alert('⚠️ Artwork Required\n\nPlease upload your design files before proceeding with your order.');
                        // Scroll to artwork upload section
                        document.getElementById('artwork-dropzone').scrollIntoView({ 
                            behavior: 'smooth',
                            block: 'center'
                        });
                        return false;
                    }
                    return true;
                };

                // Show artwork requirement indicator
                function updateArtworkRequirementStatus() {
                    const indicator = document.querySelector('.artwork-requirement-indicator');
                    if (!indicator) return;

                    if (uploadedFiles.length > 0) {
                        indicator.innerHTML = `
                            <div class="flex items-center space-x-2 text-green-600">
                                <i class="fas fa-check-circle"></i>
                                <span class="text-sm font-medium">${uploadedFiles.length} artwork file(s) uploaded</span>
                            </div>
                        `;
                    } else {
                        indicator.innerHTML = `
                            <div class="flex items-center space-x-2 text-amber-600">
                                <i class="fas fa-exclamation-circle"></i>
                                <span class="text-sm font-medium">Artwork upload required</span>
                            </div>
                        `;
                    }
                }

                // Initialize artwork requirement status
                setTimeout(() => {
                    updateArtworkRequirementStatus();
                }, 100);
            }
        });
    </script>
</body>
</html>