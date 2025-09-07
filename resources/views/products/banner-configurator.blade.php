<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Professional Banner Configurator - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <style>
        * { 
            font-family: 'Inter', sans-serif; 
            box-sizing: border-box;
        }
        
        /* Premium Enterprise Theme */
        :root {
            --primary-50: #eff6ff;
            --primary-100: #dbeafe;
            --primary-500: #3b82f6;
            --primary-600: #2563eb;
            --primary-700: #1d4ed8;
            --primary-900: #1e3a8a;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
        }

        body {
            background: linear-gradient(135deg, var(--gray-50) 0%, #ffffff 100%);
            min-height: 100vh;
        }
        
        /* Ultra Premium Hero */
        .hero-gradient {
            background: linear-gradient(135deg, 
                var(--gray-900) 0%, 
                var(--gray-800) 25%, 
                var(--primary-900) 50%, 
                var(--primary-800) 75%, 
                var(--primary-700) 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero-gradient::before {
            content: '';
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(circle at 25% 25%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(147, 51, 234, 0.1) 0%, transparent 50%),
                url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.02'%3E%3Cpath d='M50 50c13.807 0 25-11.193 25-25S63.807 0 50 0 25 11.193 25 25s11.193 25 25 25zm0 25c13.807 0 25-11.193 25-25S63.807 50 50 50 25 61.193 25 75s11.193 25 25 25z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
        }
        
        .hero-gradient::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(59, 130, 246, 0.1) 50%, transparent 70%);
            animation: shimmer 8s ease-in-out infinite;
        }
        
        @keyframes shimmer {
            0%, 100% { opacity: 0; }
            50% { opacity: 1; }
        }
        
        /* Compact Enterprise Cards */
        .enterprise-card {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid var(--gray-200);
            border-radius: 16px;
            box-shadow: 
                0 1px 3px 0 rgba(0, 0, 0, 0.1),
                0 1px 2px 0 rgba(0, 0, 0, 0.06),
                0 0 0 1px rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        /* Collapsible Section */
        .collapsible-section {
            transition: all 0.3s ease;
        }
        
        .section-header {
            cursor: pointer;
            user-select: none;
        }
        
        .section-header:hover {
            background: rgba(59, 130, 246, 0.05);
        }
        
        .collapse-icon {
            transition: transform 0.3s ease;
        }
        
        .collapsed .collapse-icon {
            transform: rotate(-90deg);
        }
        
        /* Compact spacing */
        .space-y-4 > * + * {
            margin-top: 1rem;
        }
        
        /* Sticky positioning optimization */
        .sticky {
            position: -webkit-sticky;
            position: sticky;
        }
        
        .enterprise-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.5), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .enterprise-card:hover {
            transform: translateY(-2px);
            box-shadow: 
                0 20px 25px -5px rgba(0, 0, 0, 0.1),
                0 10px 10px -5px rgba(0, 0, 0, 0.04),
                0 0 0 1px rgba(59, 130, 246, 0.1);
        }
        
        .enterprise-card:hover::before {
            opacity: 1;
        }
        
        /* Premium Option Cards */
        .option-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            border: 2px solid var(--gray-200);
            border-radius: 16px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            transform: perspective(1000px) rotateX(0deg);
        }
        
        .option-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.1), transparent);
            transition: left 0.5s ease;
        }
        
        .option-card:hover {
            transform: perspective(1000px) rotateX(5deg) translateY(-4px);
            border-color: var(--primary-300);
            box-shadow: 
                0 25px 50px -12px rgba(59, 130, 246, 0.25),
                0 0 0 1px rgba(59, 130, 246, 0.05);
        }
        
        .option-card:hover::before {
            left: 100%;
        }
        
        .option-card.selected {
            background: linear-gradient(145deg, #eff6ff 0%, #dbeafe 100%);
            border-color: var(--primary-500);
            box-shadow: 
                0 25px 50px -12px rgba(59, 130, 246, 0.25),
                0 0 0 1px var(--primary-500),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            transform: perspective(1000px) rotateX(5deg) translateY(-2px);
        }
        
        .option-card.selected::after {
            content: '✓';
            position: absolute;
            top: 16px;
            right: 16px;
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--primary-500) 0%, var(--primary-600) 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 
                0 4px 14px 0 rgba(59, 130, 246, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            animation: checkmark-appear 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        
        @keyframes checkmark-appear {
            0% {
                transform: scale(0) rotate(180deg);
                opacity: 0;
            }
            100% {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
        }
        
        /* Premium Progress Steps */
        .step-indicator {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            border: 3px solid var(--gray-300);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            background: #ffffff;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            padding: 3px;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: subtract;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .step-indicator.active {
            background: linear-gradient(135deg, var(--primary-500) 0%, var(--primary-600) 100%);
            border-color: var(--primary-500);
            color: white;
            transform: scale(1.1);
            box-shadow: 
                0 8px 25px -5px rgba(59, 130, 246, 0.5),
                0 0 0 4px rgba(59, 130, 246, 0.1);
        }
        
        .step-indicator.completed {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-color: #10b981;
            color: white;
            transform: scale(1.05);
            box-shadow: 0 8px 25px -5px rgba(16, 185, 129, 0.4);
        }
        
        .step-indicator.completed::after {
            content: '✓';
            font-size: 20px;
            font-weight: 900;
        }
        
        .step-indicator.inactive {
            background: var(--gray-100);
            border-color: var(--gray-300);
            color: var(--gray-500);
        }
        
        .step-indicator.inactive:hover {
            transform: scale(1.02);
            border-color: var(--gray-400);
        }
        
        /* Premium Floating Quote */
        .floating-quote {
            @apply fixed top-20 right-6 w-96 transition-all duration-500 ease-out;
            transform: translateX(100%);
            max-height: calc(100vh - 120px);
            overflow-y: auto;
            z-index: 99999;
            background: linear-gradient(145deg, rgba(255,255,255,0.95) 0%, rgba(248,250,252,0.98) 100%);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 24px;
            box-shadow: 
                0 32px 64px -12px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.05),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }
        
        .floating-quote.active {
            transform: translateX(0) scale(1);
            animation: slideInScale 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        .floating-quote.collapsed {
            transform: translateX(calc(100% - 72px)) scale(0.95);
            box-shadow: 0 16px 32px -8px rgba(0, 0, 0, 0.12);
        }
        
        @keyframes slideInScale {
            0% {
                transform: translateX(100%) scale(0.9);
                opacity: 0;
            }
            100% {
                transform: translateX(0) scale(1);
                opacity: 1;
            }
        }
        
        .floating-quote-toggle {
            @apply absolute left-0 top-1/2 -translate-y-1/2 cursor-pointer transition-all duration-400;
            transform: translateX(-100%) translateY(-50%);
            z-index: 100000;
            background: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 100%);
            border-radius: 16px 0 0 16px;
            padding: 16px 12px;
            box-shadow: 
                -8px 0 24px -4px rgba(59, 130, 246, 0.3),
                0 0 0 1px rgba(255, 255, 255, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            color: white;
            min-height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .floating-quote-toggle:hover {
            transform: translateX(-100%) translateY(-50%) scale(1.05);
            background: linear-gradient(135deg, #2563EB 0%, #1E40AF 100%);
            box-shadow: 
                -12px 0 32px -4px rgba(59, 130, 246, 0.4),
                0 0 0 1px rgba(255, 255, 255, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.25);
        }
        
        .floating-quote-toggle:active {
            transform: translateX(-100%) translateY(-50%) scale(0.98);
        }
        
        @keyframes pulse {
            0%, 100% { 
                transform: translateX(-100%) translateY(-50%) scale(1); 
                box-shadow: -8px 0 24px -4px rgba(59, 130, 246, 0.3);
            }
            50% { 
                transform: translateX(-100%) translateY(-50%) scale(1.08); 
                box-shadow: -12px 0 32px -4px rgba(59, 130, 246, 0.5);
            }
        }
        
        /* Premium Quote Card */
        .premium-quote-card {
            background: linear-gradient(145deg, rgba(255,255,255,0.95) 0%, rgba(248,250,252,0.98) 100%);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 24px;
            position: relative;
            overflow: hidden;
        }
        
        .premium-quote-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
            z-index: 1;
        }
        
        .premium-quote-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(0,0,0,0.1), transparent);
            z-index: 1;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .floating-quote {
                @apply w-80 right-3;
            }
        }
        
        @media (max-width: 640px) {
            .floating-quote {
                @apply w-76 right-2;
            }
        }
        
        /* Force smart quote above all elements */
        .floating-quote,
        .premium-quote-card {
            position: fixed !important;
            z-index: 99999 !important;
        }
        
        .floating-quote-toggle {
            z-index: 100000 !important;
            position: absolute !important;
        }
        
        /* Ensure no other elements interfere */
        .floating-quote * {
            position: relative;
            z-index: auto;
        }
        
        /* Prevent any backdrop elements from covering smart quote */
        body *:not(.floating-quote):not(.floating-quote *):not(.premium-quote-card):not(.premium-quote-card *) {
            z-index: auto !important;
        }
        
        /* Smart Quote Container - Highest Priority */
        .smart-quote-container {
            position: fixed !important;
            z-index: 999999 !important;
            pointer-events: auto !important;
        }
        
        /* Override any competing z-index values */
        .container,
        .main-content,
        .banner-configurator,
        .enterprise-card {
            z-index: auto !important;
            position: relative !important;
        }
        
        /* Ensure proper stacking context */
        html, body {
            position: relative;
            z-index: auto;
        }
        
        /* Premium Form Elements */
        .enhanced-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid var(--gray-200);
            border-radius: 16px;
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            font-size: 16px;
            font-weight: 500;
            color: var(--gray-800);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        
        .enhanced-input:focus {
            outline: none;
            border-color: var(--primary-500);
            background: #ffffff;
            box-shadow: 
                0 0 0 4px rgba(59, 130, 246, 0.1),
                0 8px 25px -5px rgba(59, 130, 246, 0.15);
            transform: translateY(-1px);
        }
        
        .enhanced-input::placeholder {
            color: var(--gray-400);
            font-weight: 400;
        }
        
        /* Premium Loading Spinner */
        .loading-spinner {
            width: 24px;
            height: 24px;
            border: 3px solid var(--gray-200);
            border-top: 3px solid var(--primary-500);
            border-radius: 50%;
            animation: premium-spin 1s cubic-bezier(0.68, -0.55, 0.265, 1.55) infinite;
        }
        
        @keyframes premium-spin {
            0% { 
                transform: rotate(0deg) scale(1);
                border-top-color: var(--primary-500);
            }
            50% { 
                transform: rotate(180deg) scale(1.1);
                border-top-color: var(--primary-600);
            }
            100% { 
                transform: rotate(360deg) scale(1);
                border-top-color: var(--primary-500);
            }
        }
        
        /* Premium Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-600) 0%, var(--primary-700) 100%);
            border: none;
            border-radius: 16px;
            padding: 16px 32px;
            font-weight: 600;
            font-size: 16px;
            color: white;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 
                0 20px 25px -5px rgba(59, 130, 246, 0.4),
                0 10px 10px -5px rgba(59, 130, 246, 0.1);
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        .btn-primary:active {
            transform: translateY(0px);
        }
        
        /* Micro Interactions */
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .slide-up {
            animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-8">
                    <a href="/" class="flex items-center space-x-3 text-2xl font-bold text-gray-900 hover:text-blue-600 transition-colors">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center">
                            <i class="fas fa-print text-white text-lg"></i>
                        </div>
                        <span>PrintBanner Pro</span>
                    </a>
                    <div class="hidden md:flex md:space-x-8">
                        <a href="/" class="text-gray-600 hover:text-blue-600 px-3 py-2 text-sm font-medium transition-colors">Home</a>
                        <a href="/products" class="text-blue-600 font-semibold px-3 py-2 text-sm">Products</a>
                        <a href="/contact" class="text-gray-600 hover:text-blue-600 px-3 py-2 text-sm font-medium transition-colors">Contact</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="hidden md:inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 hover:text-blue-600 transition-colors">
                        <i class="fas fa-phone mr-2"></i>
                        Support
                    </button>
                    <button class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                        <i class="fas fa-user mr-2"></i>
                        Account
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Enterprise Hero Section -->
    <div class="hero-gradient py-20">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="inline-flex items-center px-6 py-3 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-medium mb-8 border border-white/20">
                    <i class="fas fa-star mr-2 text-yellow-300"></i>
                    Enterprise-Grade Banner Solutions
                </div>
                
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
                    Professional Banner
                    <span class="bg-gradient-to-r from-yellow-300 to-orange-400 bg-clip-text text-transparent">
                        Configurator
                    </span>
                </h1>
                
                <p class="text-xl md:text-2xl text-gray-200 mb-8 max-w-3xl mx-auto leading-relaxed">
                    Design your custom banners with real-time pricing, instant quotes, and enterprise-grade quality.
                </p>
                
                <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-8">
                    <div class="flex items-center text-white">
                        <i class="fas fa-check-circle text-green-400 mr-2"></i>
                        <span class="text-sm">Real-time Pricing</span>
                    </div>
                    <div class="flex items-center text-white">
                        <i class="fas fa-check-circle text-green-400 mr-2"></i>
                        <span class="text-sm">Instant PDF Quotes</span>
                    </div>
                    <div class="flex items-center text-white">
                        <i class="fas fa-check-circle text-green-400 mr-2"></i>
                        <span class="text-sm">Premium Materials</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Configurator -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" x-data="bannerConfigurator()">
        
        <!-- Progress Indicator -->
        <div class="mb-16">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Configure Your Banner</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Follow our step-by-step process to create your perfect banner</p>
            </div>
            
            <div class="flex items-center justify-center space-x-8 max-w-4xl mx-auto">
                <!-- Step 1: Material -->
                <div class="flex flex-col items-center">
                    <div class="step-indicator" :class="selectedMaterialId ? 'completed' : 'active'">
                        <span>1</span>
                    </div>
                    <div class="text-center mt-3">
                        <div class="font-semibold text-gray-900">Material</div>
                        <div class="text-sm text-gray-500">Choose substrate</div>
                    </div>
                </div>
                
                <div class="flex-1 h-px bg-gray-300"></div>
                
                <!-- Step 2: Technology -->
                <div class="flex flex-col items-center">
                    <div class="step-indicator" :class="selectedTechnologyId ? 'completed' : (selectedMaterialId ? 'active' : 'inactive')">
                        <span>2</span>
                    </div>
                    <div class="text-center mt-3">
                        <div class="font-semibold text-gray-900">Technology</div>
                        <div class="text-sm text-gray-500">Printing method</div>
                    </div>
                </div>
                
                <div class="flex-1 h-px bg-gray-300"></div>
                
                <!-- Step 3: Dimensions -->
                <div class="flex flex-col items-center">
                    <div class="step-indicator" :class="(widthValue && heightValue) ? 'completed' : (selectedTechnologyId ? 'active' : 'inactive')">
                        <span>3</span>
                    </div>
                    <div class="text-center mt-3">
                        <div class="font-semibold text-gray-900">Size</div>
                        <div class="text-sm text-gray-500">Dimensions</div>
                    </div>
                </div>
                
                <div class="flex-1 h-px bg-gray-300"></div>
                
                <!-- Step 4: Complete -->
                <div class="flex flex-col items-center">
                    <div class="step-indicator" :class="pricing ? 'completed' : ((widthValue && heightValue) ? 'active' : 'inactive')">
                        <span>4</span>
                    </div>
                    <div class="text-center mt-3">
                        <div class="font-semibold text-gray-900">Quote</div>
                        <div class="text-sm text-gray-500">Get pricing</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Configuration Content (Full Width) -->
        <div class="max-w-4xl mx-auto space-y-4 fade-in" x-data="{
                materialOpen: true,
                technologyOpen: false, 
                dimensionsOpen: true,
                deliveryOpen: false,
                uploadOpen: false,
                finishingOpen: false,
                additionalOpen: false
            }">
                
                <!-- 1. Material Selection -->
                <div class="enterprise-card p-6">
                    <div class="section-header flex items-center justify-between mb-4" @click="materialOpen = !materialOpen" :class="{'collapsed': !materialOpen}">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-layer-group text-white text-sm"></i>
                            </div>
                            Premium Materials
                        </h2>
                        <i class="fas fa-chevron-down text-gray-400 collapse-icon"></i>
                    </div>
                    
                    <div class="collapsible-section" x-show="materialOpen" x-transition>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @if($materials && $materials->count() > 0)
                            @foreach($materials as $material)
                            <div class="option-card cursor-pointer" 
                                 :class="{ 'selected': selectedMaterialId == {{ $material->id }} }"
                                 @click="selectMaterial({{ $material->id }})">
                                <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $material->name ?? 'Material Name' }}</h3>
                                <p class="text-sm text-gray-600 mb-4">Professional Grade Material</p>
                                
                                @if($material->gsm)
                                <div class="flex items-center mb-2">
                                    <i class="fas fa-weight text-blue-500 text-xs mr-2"></i>
                                    <span class="text-sm text-gray-700">{{ $material->gsm }} GSM</span>
                                </div>
                                @endif
                                
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <span class="text-blue-600 font-bold">{{ $material->price_multiplier ?? '1.0' }}x</span>
                                    @if($material->is_premium)
                                    <span class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-white text-xs px-2 py-1 rounded-full font-medium">Premium</span>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        @else
                            <!-- Fallback Demo Materials -->
                            <div class="option-card cursor-pointer" 
                                 :class="{ 'selected': selectedMaterialId == 1 }"
                                 @click="selectMaterial(1)">
                                <h3 class="font-bold text-lg text-gray-900 mb-2">PVC Banner</h3>
                                <p class="text-sm text-gray-600 mb-4">Professional Grade Material</p>
                                
                                <div class="flex items-center mb-2">
                                    <i class="fas fa-weight text-blue-500 text-xs mr-2"></i>
                                    <span class="text-sm text-gray-700">440 GSM</span>
                                </div>
                                
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <span class="text-blue-600 font-bold">1.0x</span>
                                </div>
                            </div>
                            
                            <div class="option-card cursor-pointer" 
                                 :class="{ 'selected': selectedMaterialId == 2 }"
                                 @click="selectMaterial(2)">
                                <h3 class="font-bold text-lg text-gray-900 mb-2">Vinyl Flex</h3>
                                <p class="text-sm text-gray-600 mb-4">Professional Grade Material</p>
                                
                                <div class="flex items-center mb-2">
                                    <i class="fas fa-weight text-blue-500 text-xs mr-2"></i>
                                    <span class="text-sm text-gray-700">510 GSM</span>
                                </div>
                                
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <span class="text-blue-600 font-bold">1.2x</span>
                                </div>
                            </div>
                            
                            <div class="option-card cursor-pointer" 
                                 :class="{ 'selected': selectedMaterialId == 3 }"
                                 @click="selectMaterial(3)">
                                <h3 class="font-bold text-lg text-gray-900 mb-2">Mesh Banner</h3>
                                <p class="text-sm text-gray-600 mb-4">Professional Grade Material</p>
                                
                                <div class="flex items-center mb-2">
                                    <i class="fas fa-weight text-blue-500 text-xs mr-2"></i>
                                    <span class="text-sm text-gray-700">380 GSM</span>
                                </div>
                                
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <span class="text-blue-600 font-bold">1.3x</span>
                                    <span class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-white text-xs px-2 py-1 rounded-full font-medium">Premium</span>
                                </div>
                            </div>
                        @endif
                        </div>
                    </div>
                </div>

                <!-- 2. Technology Selection -->
                <div class="enterprise-card p-6">
                    <div class="section-header flex items-center justify-between mb-4" @click="technologyOpen = !technologyOpen" :class="{'collapsed': !technologyOpen}">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-print text-white text-sm"></i>
                            </div>
                            Printing Technology
                        </h2>
                        <i class="fas fa-chevron-down text-gray-400 collapse-icon"></i>
                    </div>
                    
                    <div class="collapsible-section" x-show="technologyOpen" x-transition>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($technologies as $tech)
                        <div class="option-card text-center" 
                             :class="{ 'selected': selectedTechnologyId == {{ $tech->id }} }"
                             @click="selectTechnology({{ $tech->id }})">
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-100 to-purple-200 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-print text-purple-600 text-xl"></i>
                            </div>
                            <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $tech->name }}</h3>
                            
                            <div class="space-y-2 mb-4">
                                <div class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-700 text-xs font-medium rounded-full">
                                    <i class="fas fa-eye mr-1"></i>
                                    {{ $tech->dpi_range }} DPI
                                </div>
                                @if($tech->is_weatherproof)
                                <div class="inline-flex items-center px-3 py-1 bg-green-50 text-green-700 text-xs font-medium rounded-full">
                                    <i class="fas fa-shield-alt mr-1"></i>
                                    Weatherproof
                                </div>
                                @endif
                            </div>
                            
                            <div class="text-center">
                                <span class="font-bold text-purple-600">{{ $tech->price_multiplier }}x</span>
                            </div>
                        </div>
                        @endforeach
                        </div>
                    </div>
                </div>

                <!-- 3. Dimensions -->
                <div class="enterprise-card p-6">
                    <div class="section-header flex items-center justify-between mb-4" @click="dimensionsOpen = !dimensionsOpen" :class="{'collapsed': !dimensionsOpen}">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-ruler-combined text-white text-sm"></i>
                            </div>
                            Dimensions & Size Converter
                        </h2>
                        <i class="fas fa-chevron-down text-gray-400 collapse-icon"></i>
                    </div>
                    
                    <div class="collapsible-section" x-show="dimensionsOpen" x-transition>
                        <!-- Size Converter Box (Top) -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-2xl p-4 mb-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-blue-900 flex items-center">
                                <i class="fas fa-calculator mr-2 text-blue-600"></i>
                                Size Converter
                            </h3>
                            <div class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full font-medium">
                                Input Your Size
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-blue-800 mb-2">Width</label>
                                <input x-model="widthValue" @input="debouncedCalculatePricing(); updateConvertedSize()" 
                                       type="number" step="0.1" min="0.1" max="200"
                                       class="enhanced-input border-blue-300 focus:border-blue-500" placeholder="Enter width">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-blue-800 mb-2">Height</label>
                                <input x-model="heightValue" @input="debouncedCalculatePricing(); updateConvertedSize()"
                                       type="number" step="0.1" min="0.1" max="200"
                                       class="enhanced-input border-blue-300 focus:border-blue-500" placeholder="Enter height">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-blue-800 mb-2">Unit</label>
                                <select x-model="unit" @change="calculatePricing(); updateConvertedSize()" 
                                        class="enhanced-input border-blue-300 focus:border-blue-500">
                                    <option value="ft">Feet (ft)</option>
                                    <option value="in">Inches (in)</option>
                                    <option value="cm">Centimeters (cm)</option>
                                    <option value="mm">Millimeters (mm)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <label class="block text-sm font-medium text-blue-800 mb-2">Quantity</label>
                                <input x-model="quantity" @input="debouncedCalculatePricing()"
                                       type="number" min="1" max="1000"
                                       class="enhanced-input border-blue-300 focus:border-blue-500" placeholder="1">
                            </div>
                            <div class="flex items-end">
                                <div class="bg-blue-600 text-white rounded-xl p-4 w-full text-center" x-show="pricing">
                                    <div class="text-xs opacity-75 mb-1">TOTAL AREA</div>
                                    <div class="text-lg font-bold">
                                        <span x-text="pricing ? pricing.sqft.toFixed(2) : '0.00'">0.00</span> sq ft
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Auto Convert Display Box (Bottom) -->
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 border-2 border-green-200 rounded-2xl p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-green-900 flex items-center">
                                <i class="fas fa-sync-alt mr-2 text-green-600"></i>
                                Auto Convert to Inches
                            </h3>
                            <div class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full font-medium">
                                Live Convert
                            </div>
                        </div>
                        
                        <!-- Empty State -->
                        <div x-show="!widthValue || !heightValue" class="text-center py-8">
                            <div class="w-16 h-16 bg-gradient-to-br from-green-100 to-green-200 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-ruler text-green-400 text-2xl"></i>
                            </div>
                            <p class="text-green-600 font-medium">Enter dimensions above to see conversion</p>
                            <p class="text-green-500 text-sm mt-1">Auto-convert to inches will appear here</p>
                        </div>
                        
                        <!-- Converted Results -->
                        <div x-show="widthValue && heightValue" class="space-y-4 fade-in">
                            <div class="grid grid-cols-2 gap-6">
                                <div class="bg-white border-2 border-green-200 rounded-xl p-4 text-center">
                                    <div class="text-sm text-green-600 mb-1">Width in Inches</div>
                                    <div class="text-2xl font-bold text-green-800" x-text="convertedWidth">0.00</div>
                                    <div class="text-xs text-green-500 mt-1">inches</div>
                                </div>
                                <div class="bg-white border-2 border-green-200 rounded-xl p-4 text-center">
                                    <div class="text-sm text-green-600 mb-1">Height in Inches</div>
                                    <div class="text-2xl font-bold text-green-800" x-text="convertedHeight">0.00</div>
                                    <div class="text-xs text-green-500 mt-1">inches</div>
                                </div>
                            </div>
                            
                            <!-- Summary Display -->
                            <div class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-xl p-4 text-white text-center">
                                <div class="text-sm opacity-75 mb-1">CONVERTED SIZE</div>
                                <div class="text-xl font-bold">
                                    <span x-text="convertedWidth">0.00</span>" × <span x-text="convertedHeight">0.00</span>" inches
                                </div>
                                <div class="text-xs opacity-75 mt-1">
                                    Original: <span x-text="widthValue || '0'">0</span><span x-text="unit">ft</span> × <span x-text="heightValue || '0'">0</span><span x-text="unit">ft</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>

                <!-- 4. Delivery Timeline -->
                <div class="enterprise-card p-6">
                    <div class="section-header flex items-center justify-between mb-4" @click="deliveryOpen = !deliveryOpen" :class="{'collapsed': !deliveryOpen}">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-br from-orange-500 to-red-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-clock text-white text-sm"></i>
                            </div>
                            Delivery Timeline
                        </h2>
                        <i class="fas fa-chevron-down text-gray-400 collapse-icon"></i>
                    </div>
                    
                    <div class="collapsible-section" x-show="deliveryOpen" x-transition>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($deliveryTiers as $tier)
                        <label class="option-card cursor-pointer" 
                               :class="{ 'selected': selectedDeliveryTierId == {{ $tier->id }} }"
                               @click="selectDeliveryTier({{ $tier->id }})">
                            <input type="radio" 
                                   name="delivery_tier" 
                                   :value="{{ $tier->id }}" 
                                   x-model="selectedDeliveryTierId"
                                   @change="calculatePricing()" 
                                   class="sr-only">
                            <div class="flex flex-col items-center text-center p-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-600 rounded-full flex items-center justify-center mb-3">
                                    <i class="fas fa-clock text-white text-lg"></i>
                                </div>
                                <h4 class="font-semibold text-gray-900 mb-1">{{ $tier->name }}</h4>
                                <p class="text-sm text-gray-600 mb-2">{{ $tier->lead_time_hours }} hours</p>
                                <div class="mt-auto">
                                    @if($tier->price_multiplier > 1)
                                    <span class="inline-block px-3 py-1 bg-orange-100 text-orange-800 text-xs font-medium rounded-full">
                                        +{{ number_format(($tier->price_multiplier - 1) * 100) }}%
                                    </span>
                                    @else
                                    <span class="inline-block px-3 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                        Standard
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </label>
                        @endforeach
                        </div>
                    </div>
                </div>

                <!-- 5. Upload Artwork -->
                <div class="enterprise-card p-6">
                    <div class="section-header flex items-center justify-between mb-4" @click="uploadOpen = !uploadOpen" :class="{'collapsed': !uploadOpen}">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-cloud-upload-alt text-white text-sm"></i>
                            </div>
                            Upload Artwork
                        </h2>
                        <i class="fas fa-chevron-down text-gray-400 collapse-icon"></i>
                    </div>
                    
                    <div class="collapsible-section" x-show="uploadOpen" x-transition>
                        <!-- Upload Dropzone -->
                    <div id="banner-upload-dropzone" x-show="!artwork"
                         class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors cursor-pointer">
                        
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-cloud-upload-alt text-white text-lg"></i>
                        </div>
                        
                        <div id="banner-upload-text">
                            <h4 class="text-base font-semibold text-gray-700 mb-2">Drop your artwork here</h4>
                            <p class="text-gray-500 mb-3 text-sm">or click to browse files</p>
                            <p class="text-xs text-gray-500 mb-1">Supports: PNG, JPG, PDF, AI, PSD, EPS, SVG</p>
                            <p class="text-xs text-gray-400">Maximum file size: 200MB</p>
                        </div>
                    </div>

                    <!-- Hidden File Input -->
                    <input type="file" 
                           id="banner-file-input" 
                           accept=".ai,.psd,.pdf,.jpg,.jpeg,.png,.eps,.svg"
                           class="hidden">
                    
                    <!-- Uploaded Files -->
                    <div x-show="artwork" class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-lg p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-file text-white text-lg"></i>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900" x-text="artwork?.original_name">File name</div>
                                    <div class="text-sm text-gray-600" x-text="artwork?.size_mb + ' MB'">File size</div>
                                </div>
                            </div>
                            <button @click="removeArtwork()" 
                                    :disabled="deletingArtwork"
                                    class="text-red-600 hover:text-red-700 p-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors" 
                                    title="Remove artwork">
                                <i x-show="!deletingArtwork" class="fas fa-trash text-lg"></i>
                                <div x-show="deletingArtwork" class="w-5 h-5 border-2 border-red-600 border-t-transparent rounded-full animate-spin"></div>
                            </button>
                        </div>
                        <div class="mt-4 pt-4 border-t border-green-200 text-center">
                            <button onclick="document.getElementById('banner-file-input').click()" 
                                    class="inline-flex items-center px-4 py-2 bg-purple-100 hover:bg-purple-200 text-purple-700 text-sm font-medium rounded-lg transition-colors">
                                <i class="fas fa-upload mr-2"></i>Upload Different File
                            </button>
                        </div>
                    </div>
                    </div>
                </div>

                <!-- 6. Additional Request -->
                <div class="enterprise-card p-6">
                    <div class="section-header flex items-center justify-between mb-4" @click="additionalOpen = !additionalOpen" :class="{'collapsed': !additionalOpen}">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-br from-teal-500 to-cyan-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-comment-dots text-white text-sm"></i>
                            </div>
                            Additional Request
                        </h2>
                        <i class="fas fa-chevron-down text-gray-400 collapse-icon"></i>
                    </div>
                    
                    <div class="collapsible-section" x-show="additionalOpen" x-transition>
                        <div class="relative">                        
                        <textarea x-model="additionalRequest"
                                  @input="console.log('Additional request input:', $event.target.value)"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all duration-200 resize-none"
                                  rows="4"
                                  maxlength="500"
                                  placeholder="Any special requirements or instructions for your banner..."></textarea>
                        <div class="flex justify-between items-center mt-3 text-sm text-gray-500">
                            <span class="text-xs bg-gray-100 px-2 py-1 rounded">Optional - Leave blank if not needed</span>
                            <span class="font-medium">
                                <span x-text="additionalRequest ? additionalRequest.length : 0">0</span>/500
                            </span>
                        </div>
                    </div>
                    </div>
                </div>

                <!-- 7. Additional Options -->
                <div class="enterprise-card p-6">
                    <div class="section-header flex items-center justify-between mb-4" @click="finishingOpen = !finishingOpen" :class="{'collapsed': !finishingOpen}">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-tools text-white text-sm"></i>
                            </div>
                            Finishing Options
                        </h2>
                        <i class="fas fa-chevron-down text-gray-400 collapse-icon"></i>
                    </div>
                    
                    <div class="collapsible-section" x-show="finishingOpen" x-transition>
                        <!-- Finishing Options -->
                        <div class="mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @if($finishings && $finishings->count() > 0)
                                @foreach($finishings as $finishing)
                                <label class="option-card cursor-pointer" 
                                       :class="{ 'selected': selectedFinishingIds.includes({{ $finishing->id }}) }">
                                    <input type="checkbox" 
                                           :value="{{ $finishing->id }}" 
                                           x-model="selectedFinishingIds"
                                           @change="calculatePricing()"
                                           class="sr-only">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-medium text-gray-900">{{ $finishing->name }}</h4>
                                            <p class="text-sm text-gray-600">{{ str_replace('_', ' ', $finishing->price_type) }}</p>
                                        </div>
                                        <span class="font-bold text-amber-600">
                                            @if($finishing->price_type === 'flat')
                                                RM {{ number_format($finishing->price_value, 2) }}
                                            @else
                                                RM {{ number_format($finishing->price_value, 2) }}/{{ $finishing->price_type === 'per_sqft' ? 'sqft' : 'ft' }}
                                            @endif
                                        </span>
                                    </div>
                                </label>
                                @endforeach
                            @else
                                <!-- Fallback Demo Finishings -->
                                <label class="option-card cursor-pointer" 
                                       :class="{ 'selected': selectedFinishingIds.includes(1) }">
                                    <input type="checkbox" 
                                           value="1" 
                                           x-model="selectedFinishingIds"
                                           @change="calculatePricing()"
                                           class="sr-only">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-medium text-gray-900">Eyelets/Grommets</h4>
                                            <p class="text-sm text-gray-600">per linear ft</p>
                                        </div>
                                        <span class="font-bold text-amber-600">RM 2.50/ft</span>
                                    </div>
                                </label>

                                <label class="option-card cursor-pointer" 
                                       :class="{ 'selected': selectedFinishingIds.includes(2) }">
                                    <input type="checkbox" 
                                           value="2" 
                                           x-model="selectedFinishingIds"
                                           @change="calculatePricing()"
                                           class="sr-only">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-medium text-gray-900">Hemming</h4>
                                            <p class="text-sm text-gray-600">per linear ft</p>
                                        </div>
                                        <span class="font-bold text-amber-600">RM 1.50/ft</span>
                                    </div>
                                </label>

                                <label class="option-card cursor-pointer" 
                                       :class="{ 'selected': selectedFinishingIds.includes(3) }">
                                    <input type="checkbox" 
                                           value="3" 
                                           x-model="selectedFinishingIds"
                                           @change="calculatePricing()"
                                           class="sr-only">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-medium text-gray-900">Wind Slits</h4>
                                            <p class="text-sm text-gray-600">flat rate</p>
                                        </div>
                                        <span class="font-bold text-amber-600">RM 15.00</span>
                                    </div>
                                </label>

                                <label class="option-card cursor-pointer" 
                                       :class="{ 'selected': selectedFinishingIds.includes(4) }">
                                    <input type="checkbox" 
                                           value="4" 
                                           x-model="selectedFinishingIds"
                                           @change="calculatePricing()"
                                           class="sr-only">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-medium text-gray-900">Reinforced Edges</h4>
                                            <p class="text-sm text-gray-600">per linear ft</p>
                                        </div>
                                        <span class="font-bold text-amber-600">RM 3.00/ft</span>
                                    </div>
                                </label>
                            @endif
                        </div>
                        </div>
                    </div>
                    
                    <!-- Terms & Conditions -->
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <label class="flex items-start space-x-3 cursor-pointer">
                            <input type="checkbox" 
                                   x-model="tcAgreed"
                                   class="mt-1 w-5 h-5 text-blue-600 border-gray-300 rounded">
                            <div>
                                <div class="text-sm font-medium text-gray-700">
                                    I agree to the <a href="/terms/printing" target="_blank" class="text-blue-600 hover:underline">terms and conditions</a>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">
                                    Read our comprehensive terms for professional printing services
                                </p>
                            </div>
                        </label>
                    </div>
                    </div>
                </div>
        </div>

        <!-- Premium Floating Smart Quote (Desktop) -->
        <div class="smart-quote-container fixed top-20 right-6 w-96 hidden lg:block slide-up">
            <div class="premium-quote-card p-8 max-h-[calc(100vh-8rem)] overflow-y-auto">
                <div class="text-center mb-8">
                    <div class="relative">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 via-purple-600 to-blue-700 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent"></div>
                            <i class="fas fa-calculator text-white text-xl relative z-10"></i>
                            <div class="absolute -top-1 -right-1 w-6 h-6 bg-emerald-400 rounded-full flex items-center justify-center">
                                <i class="fas fa-sparkles text-white text-xs"></i>
                            </div>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold bg-gradient-to-r from-gray-900 via-blue-900 to-purple-900 bg-clip-text text-transparent mb-2">Smart Quote</h3>
                    <p class="text-sm text-gray-600 font-medium">Enterprise Pricing Engine</p>
                    <div class="w-12 h-0.5 bg-gradient-to-r from-blue-500 to-purple-600 mx-auto mt-3 rounded-full"></div>
                </div>
                
                <!-- Loading State -->
                <div x-show="pricingCalculating" class="text-center py-8">
                    <div class="loading-spinner mx-auto mb-4"></div>
                    <p class="text-gray-500 text-sm">Calculating pricing...</p>
                </div>
                
                <!-- Error State -->
                <div x-show="!pricingCalculating && !pricing" class="text-center py-8">
                    <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                    </div>
                    <p class="text-gray-500 text-sm mb-3">Please select options to calculate pricing</p>
                    <button @click="calculatePricing()" class="text-blue-600 text-sm hover:underline">
                        <i class="fas fa-refresh mr-1"></i>Recalculate
                    </button>
                </div>
                
                <!-- Quote Content -->
                <div x-show="!pricingCalculating && pricing" class="space-y-4">
                    
                    <!-- Premium Specifications -->
                    <div class="bg-gradient-to-br from-slate-50/80 via-blue-50/40 to-indigo-50/60 rounded-2xl p-6 space-y-4 border border-slate-200/50 backdrop-blur-sm relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-blue-400/10 to-purple-400/10 rounded-full -translate-y-12 translate-x-12"></div>
                        <div class="flex items-center justify-between mb-4 relative z-10">
                            <h4 class="text-base font-bold text-gray-800 flex items-center">
                                <i class="fas fa-cog text-blue-600 mr-2"></i>
                                Configuration
                            </h4>
                            <div class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">
                                LIVE
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 relative z-10">
                            <!-- Material -->
                            <div class="bg-white/60 backdrop-blur-sm rounded-xl p-3 border border-white/40">
                                <div class="text-xs font-medium text-gray-500 mb-1">MATERIAL</div>
                                <div class="font-bold text-gray-800 truncate" x-text="pricing?.material_name || 'Standard'">Standard</div>
                            </div>
                            
                            <!-- Dimensions -->
                            <div class="bg-white/60 backdrop-blur-sm rounded-xl p-3 border border-white/40">
                                <div class="text-xs font-medium text-gray-500 mb-1">SIZE</div>
                                <div class="font-bold text-gray-800" x-text="`${widthValue}×${heightValue} ${unit}`">3×2 ft</div>
                            </div>
                            
                            <!-- Area -->
                            <div class="bg-white/60 backdrop-blur-sm rounded-xl p-3 border border-white/40">
                                <div class="text-xs font-medium text-gray-500 mb-1">AREA</div>
                                <div class="font-bold text-gray-800" x-text="pricing ? pricing.sqft.toFixed(2) + ' sq ft' : '6.00 sq ft'">6.00 sq ft</div>
                            </div>
                            
                            <!-- Rate -->
                            <div class="bg-white/60 backdrop-blur-sm rounded-xl p-3 border border-white/40">
                                <div class="text-xs font-medium text-gray-500 mb-1">RATE</div>
                                <div class="font-bold text-emerald-600" x-text="'RM ' + (pricing?.material_rate_per_sqft || 0).toFixed(2) + '/sqft'">RM 0.00/sqft</div>
                            </div>
                        </div>
                        
                        <!-- Quantity - Full Width -->
                        <div x-show="quantity > 1" class="bg-white/60 backdrop-blur-sm rounded-xl p-3 border border-white/40 relative z-10">
                            <div class="flex justify-between items-center">
                                <div class="text-xs font-medium text-gray-500">QUANTITY</div>
                                <div class="font-bold text-gray-800" x-text="quantity + ' pieces'">1 pieces</div>
                            </div>
                        </div>
                        
                        <!-- Premium Finishings -->
                        <div x-show="pricing?.finishings && pricing.finishings.length > 0" class="mt-6 relative z-10">
                            <div class="flex items-center mb-3">
                                <i class="fas fa-magic text-purple-600 mr-2"></i>
                                <div class="text-sm font-bold text-gray-700">Premium Finishings</div>
                            </div>
                            <div class="space-y-2">
                                <template x-for="finishing in pricing?.finishings || []" x-key="finishing.id">
                                    <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-lg p-3 border border-amber-200/50">
                                        <div class="flex justify-between items-center">
                                            <div class="flex items-center">
                                                <div class="w-2 h-2 bg-amber-400 rounded-full mr-2"></div>
                                                <span class="text-sm font-medium text-gray-700" x-text="finishing.name">Finishing</span>
                                            </div>
                                            <span class="font-bold text-amber-600" x-text="'RM ' + finishing.cost.toFixed(2)">RM 0.00</span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Premium Price Breakdown -->
                    <div class="mt-6 bg-gradient-to-br from-white via-gray-50/50 to-slate-100/30 rounded-2xl p-6 border border-gray-200/60 backdrop-blur-sm relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 via-purple-500 to-emerald-500 rounded-t-2xl"></div>
                        
                        <div class="flex items-center justify-between mb-6">
                            <h4 class="text-lg font-bold text-gray-800 flex items-center">
                                <i class="fas fa-chart-line text-emerald-600 mr-2"></i>
                                Price Breakdown
                            </h4>
                            <div class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold">
                                REAL-TIME
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <!-- Base Cost -->
                            <div class="flex justify-between items-center py-2">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                                    <span class="text-gray-700 font-medium">Base Cost</span>
                                </div>
                                <span class="font-bold text-gray-900" x-text="'RM ' + (pricing?.base_material || 0).toFixed(2)">RM 0.00</span>
                            </div>
                            
                            <!-- Finishing Addition -->
                            <div class="flex justify-between items-center py-2" x-show="pricing?.finishings && pricing.finishings.length > 0">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-purple-500 rounded-full mr-3"></div>
                                    <span class="text-gray-700 font-medium">Premium Finishings</span>
                                </div>
                                <span class="font-bold text-purple-600" x-text="'RM ' + (pricing.finishings?.reduce((sum, f) => sum + f.cost, 0) || 0).toFixed(2)">RM 0.00</span>
                            </div>
                            
                            <div class="border-t border-gray-200 pt-3">
                                <div class="flex justify-between items-center py-2">
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 bg-gray-400 rounded-full mr-3"></div>
                                        <span class="text-gray-700 font-medium">Subtotal</span>
                                    </div>
                                    <span class="font-bold text-gray-900" x-text="'RM ' + (pricing?.subtotal || 0).toFixed(2)">RM 0.00</span>
                                </div>
                                
                                <div class="flex justify-between items-center py-2">
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 bg-amber-500 rounded-full mr-3"></div>
                                        <span class="text-gray-600 font-medium">SST (6%)</span>
                                    </div>
                                    <span class="font-medium text-amber-600" x-text="'RM ' + (pricing?.sst_amount || 0).toFixed(2)">RM 0.00</span>
                                </div>
                            </div>
                            
                            <!-- Premium Grand Total -->
                            <div class="bg-gradient-to-r from-emerald-500 to-green-600 rounded-xl p-4 mt-4">
                                <div class="flex justify-between items-center">
                                    <div class="text-white">
                                        <div class="text-sm font-medium opacity-90">TOTAL PRICE</div>
                                        <div class="text-xs opacity-75">All inclusive</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-2xl font-bold text-white" x-text="'RM ' + (pricing?.grand_total || 0).toFixed(2)">RM 0.00</div>
                                        <div class="text-xs text-emerald-100">Malaysian Ringgit</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Premium Action Buttons -->
                    <div class="mt-8 space-y-4">
                        <!-- PDF Quote Button -->
                        <button @click="generateQuote()" 
                                :disabled="!canProceed()"
                                class="group w-full bg-gradient-to-r from-blue-600 via-blue-700 to-purple-700 hover:from-blue-700 hover:via-purple-700 hover:to-purple-800 disabled:from-gray-400 disabled:to-gray-500 text-white py-4 px-6 rounded-2xl font-bold transition-all duration-500 hover:transform hover:-translate-y-1 hover:shadow-2xl disabled:hover:transform-none text-base relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="relative z-10 flex items-center justify-center">
                                <div class="w-5 h-5 mr-3 flex items-center justify-center bg-white/20 rounded-lg">
                                    <i class="fas fa-file-pdf text-sm"></i>
                                </div>
                                Generate Professional Quote
                                <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition-transform duration-300"></i>
                            </div>
                            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-400 to-orange-400 transform -translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                        </button>
                        
                        <!-- Add to Cart Button -->
                        <button @click="addToCart()" 
                                :disabled="!canProceed() || !tcAgreed"
                                class="group w-full bg-gradient-to-r from-emerald-600 via-green-600 to-teal-600 hover:from-emerald-700 hover:via-green-700 hover:to-teal-700 disabled:from-gray-400 disabled:to-gray-500 text-white py-4 px-6 rounded-2xl font-bold transition-all duration-500 hover:transform hover:-translate-y-1 hover:shadow-2xl disabled:hover:transform-none text-base relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="relative z-10 flex items-center justify-center">
                                <div class="w-5 h-5 mr-3 flex items-center justify-center bg-white/20 rounded-lg">
                                    <i class="fas fa-shopping-cart text-sm"></i>
                                </div>
                                Add to Cart
                                <div class="ml-3 px-2 py-1 bg-white/20 rounded-full text-xs font-bold">
                                    SECURE
                                </div>
                                <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition-transform duration-300"></i>
                            </div>
                            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-400 to-orange-400 transform -translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                        </button>
                        
                        <!-- Enterprise Trust Indicators -->
                        <div class="pt-4 border-t border-gray-200/50">
                            <div class="flex justify-center items-center space-x-6 text-xs text-gray-500">
                                <div class="flex items-center group hover:text-blue-600 transition-colors cursor-pointer">
                                    <div class="w-6 h-6 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center mr-2 group-hover:scale-110 transition-transform">
                                        <i class="fas fa-shield-alt text-white text-xs"></i>
                                    </div>
                                    <span class="font-medium">256-bit SSL</span>
                                </div>
                                <div class="flex items-center group hover:text-green-600 transition-colors cursor-pointer">
                                    <div class="w-6 h-6 bg-gradient-to-br from-green-400 to-green-600 rounded-lg flex items-center justify-center mr-2 group-hover:scale-110 transition-transform">
                                        <i class="fas fa-truck text-white text-xs"></i>
                                    </div>
                                    <span class="font-medium">Fast Delivery</span>
                                </div>
                                <div class="flex items-center group hover:text-purple-600 transition-colors cursor-pointer">
                                    <div class="w-6 h-6 bg-gradient-to-br from-purple-400 to-purple-600 rounded-lg flex items-center justify-center mr-2 group-hover:scale-110 transition-transform">
                                        <i class="fas fa-award text-white text-xs"></i>
                                    </div>
                                    <span class="font-medium">Premium Quality</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Premium Mobile Floating Quote -->
        <div x-data="{ quoteExpanded: false, quoteVisible: false }" class="floating-quote lg:hidden smart-quote-container" 
             :class="{ 'active': quoteVisible && quoteExpanded, 'collapsed': quoteVisible && !quoteExpanded }"
             x-init="quoteVisible = true">
            
            <!-- Premium Toggle Button -->
            <div class="floating-quote-toggle" @click="quoteExpanded = !quoteExpanded">
                <div class="flex flex-col items-center">
                    <div class="relative">
                        <i class="fas fa-calculator text-xl mb-1"></i>
                        <div class="absolute -top-1 -right-1 w-3 h-3 bg-emerald-400 rounded-full flex items-center justify-center">
                            <i class="fas fa-sparkles text-white text-xs"></i>
                        </div>
                    </div>
                    <span class="text-xs font-bold">QUOTE</span>
                    <div class="w-8 h-0.5 bg-white/50 rounded-full mt-1"></div>
                </div>
            </div>
            
            <!-- Quote Content -->
            <div class="p-4" x-show="quoteVisible && quoteExpanded" x-transition.opacity>
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mr-3">
                            <i class="fas fa-calculator text-white text-sm"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">Smart Quote</h3>
                            <p class="text-xs text-gray-500">Enterprise Pricing</p>
                        </div>
                    </div>
                    <button @click="quoteExpanded = false" class="w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-xl flex items-center justify-center text-gray-400 hover:text-gray-600 transition-all duration-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <!-- Mobile Quote Loading State -->
                <div x-show="pricingCalculating" class="text-center py-6">
                    <div class="loading-spinner mx-auto mb-3"></div>
                    <p class="text-gray-500 text-sm">Calculating...</p>
                </div>
                
                <!-- Mobile Quote Content dengan Enhanced Breakdown -->
                <div x-show="!pricingCalculating && pricing" class="space-y-5">
                    <!-- Premium Total Price Card -->
                    <div class="bg-gradient-to-br from-emerald-500 via-green-600 to-teal-600 text-white rounded-2xl p-5 text-center relative overflow-hidden shadow-2xl">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-white/10 rounded-full -translate-y-10 translate-x-10"></div>
                        <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/10 rounded-full translate-y-8 -translate-x-8"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-center mb-2">
                                <i class="fas fa-star text-yellow-300 mr-2"></i>
                                <div class="text-sm font-bold opacity-90">TOTAL PRICE</div>
                                <i class="fas fa-star text-yellow-300 ml-2"></i>
                            </div>
                            <div class="text-2xl font-black mb-1">
                                RM <span x-text="(pricing.grand_total || 0).toFixed(2)">0.00</span>
                            </div>
                            <div class="text-xs opacity-80 font-medium">
                                <span x-text="pricing.quantity || 0">0</span> pieces • <span x-text="pricing ? pricing.sqft.toFixed(1) : '0.0'">0.0</span> sqft
                            </div>
                            <div class="mt-2 px-3 py-1 bg-white/20 rounded-full text-xs font-bold inline-block">
                                ALL INCLUSIVE
                            </div>
                        </div>
                    </div>
                    
                    <!-- Premium Mobile Quick Breakdown -->
                    <div class="bg-white/80 backdrop-blur-sm rounded-xl p-4 space-y-3 border border-gray-200/50">
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                                <span class="text-gray-700 font-medium text-sm">Material</span>
                            </div>
                            <span class="font-bold text-gray-900 text-sm" x-text="'RM ' + (pricing?.base_material || 0).toFixed(2)">RM 0.00</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-gray-100" x-show="pricing?.after_technology && pricing?.base_material && (pricing.after_technology - pricing.base_material) > 0">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-purple-500 rounded-full mr-2"></div>
                                <span class="text-gray-700 font-medium text-sm">Technology</span>
                            </div>
                            <span class="font-bold text-purple-600 text-sm" x-text="'RM ' + ((pricing.after_technology - pricing.base_material) || 0).toFixed(2)">RM 0.00</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-gray-100" x-show="pricing?.finishings && pricing.finishings.length > 0">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-amber-500 rounded-full mr-2"></div>
                                <span class="text-gray-700 font-medium text-sm">Finishings</span>
                            </div>
                            <span class="font-bold text-amber-600 text-sm" x-text="'RM ' + (pricing.finishings?.reduce((sum, f) => sum + f.cost, 0) || 0).toFixed(2)">RM 0.00</span>
                        </div>
                        <div class="flex items-center justify-between py-2 bg-gradient-to-r from-gray-50 to-blue-50 rounded-lg px-3">
                            <div class="flex items-center">
                                <i class="fas fa-calculator text-emerald-600 mr-2"></i>
                                <span class="font-bold text-gray-900 text-sm">Total (incl. SST)</span>
                            </div>
                            <span class="font-black text-emerald-600 text-base" x-text="'RM ' + ((pricing?.subtotal || 0) + (pricing?.sst_amount || 0)).toFixed(2)">RM 0.00</span>
                        </div>
                    </div>
                    
                    <!-- Premium Mobile Action Buttons -->
                    <div class="space-y-3">
                        <button @click="generateQuote()" :disabled="!canProceed()" 
                                class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 disabled:from-gray-400 disabled:to-gray-500 text-white py-3 px-4 rounded-xl font-bold transition-all duration-300 hover:transform hover:scale-105 shadow-lg">
                            <div class="flex items-center justify-center">
                                <i class="fas fa-file-pdf mr-2"></i>
                                PDF Quote
                                <i class="fas fa-arrow-right ml-2 text-sm"></i>
                            </div>
                        </button>
                        
                        <button @click="addToCart()" :disabled="!canProceed() || !tcAgreed" 
                                class="w-full bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 disabled:from-gray-400 disabled:to-gray-500 text-white py-3 px-4 rounded-xl font-bold transition-all duration-300 hover:transform hover:scale-105 shadow-lg">
                            <div class="flex items-center justify-center">
                                <i class="fas fa-shopping-cart mr-2"></i>
                                Add to Cart
                                <div class="ml-2 px-2 py-1 bg-white/20 rounded-full text-xs">
                                    SECURE
                                </div>
                            </div>
                        </button>
                    </div>
                    
                    <!-- Premium Status Message -->
                    <div x-show="!tcAgreed" class="bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-xl p-3">
                        <div class="flex items-center text-amber-800 text-sm">
                            <div class="w-6 h-6 bg-amber-100 rounded-lg flex items-center justify-center mr-2">
                                <i class="fas fa-exclamation-triangle text-amber-600 text-xs"></i>
                            </div>
                            <div>
                                <div class="font-medium">Terms & Conditions</div>
                                <div class="text-xs opacity-75">Please agree to continue</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Premium Collapsed State -->
            <div x-show="quoteVisible && !quoteExpanded" class="p-4 bg-gradient-to-br from-blue-600 via-blue-700 to-purple-700 text-white rounded-r-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-16 h-16 bg-white/10 rounded-full -translate-y-8 translate-x-8"></div>
                <div class="text-center relative z-10">
                    <div class="font-bold text-lg" x-show="pricing">
                        RM <span x-text="(pricing.grand_total || 0).toFixed(0)">0</span>
                    </div>
                    <div class="text-xs opacity-75">Quote</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function bannerConfigurator() {
            return {
                // State
                selectedMaterialId: null,
                selectedTechnologyId: null,
                selectedDeliveryTierId: null,
                widthValue: '',
                heightValue: '',
                unit: 'ft',
                quantity: 1,
                selectedFinishingIds: [],
                additionalRequest: '',
                artwork: null,
                tcAgreed: false,
                deletingArtwork: false,
                
                // Converted size display
                convertedWidth: 0,
                convertedHeight: 0,
                
                // Computed
                pricing: null,
                pricingCalculating: false,
                debounceTimer: null,

                init() {
                    console.log('🚀 Initializing Banner Configurator...');
                    
                    // Set defaults
                    @if($materials && $materials->count() > 0)
                    this.selectedMaterialId = {{ $materials->first()->id }};
                    console.log('📦 Default material set:', this.selectedMaterialId);
                    @else
                    // Fallback to demo material ID
                    this.selectedMaterialId = 1;
                    console.log('📦 Fallback material set:', this.selectedMaterialId);
                    @endif
                    
                    @if($technologies->count() > 0)
                    this.selectedTechnologyId = {{ $technologies->first()->id }};
                    console.log('🖨️ Default technology set:', this.selectedTechnologyId);
                    @endif
                    
                    @if($deliveryTiers->count() > 0)
                    this.selectedDeliveryTierId = {{ $deliveryTiers->first()->id }};
                    console.log('🚚 Default delivery tier set:', this.selectedDeliveryTierId);
                    @endif

                    // Set some default dimensions for demo
                    this.widthValue = 3;
                    this.heightValue = 2;
                    this.unit = 'ft';
                    this.quantity = 1;

                    this.loadState();
                    
                    // Initialize banner upload functionality
                    this.$nextTick(() => {
                        this.initializeBannerUpload();
                        console.log('🔧 Alpine.js initialized');
                        
                        // Update initial conversion display
                        this.updateConvertedSize();
                        
                        // Auto-calculate pricing with defaults after a short delay
                        setTimeout(() => {
                            if (this.canCalculate()) {
                                console.log('🎯 Auto-calculating initial pricing...');
                                this.calculatePricing();
                                // Show smart quote after initial calculation
                                setTimeout(() => {
                                    this.showFloatingQuote();
                                }, 1000);
                            }
                        }, 500);
                    });
                },

                selectMaterial(id) {
                    console.log('🎨 Material selected:', id);
                    this.selectedMaterialId = id;
                    
                    // Visual feedback
                    console.log('✅ Material selection updated');
                    
                    // Trigger pricing calculation
                    this.calculatePricing();
                    this.saveState();
                    this.showFloatingQuote();
                    
                    // Add subtle animation to selected card
                    this.$nextTick(() => {
                        const selectedCard = document.querySelector(`[x-data] .option-card.selected`);
                        if (selectedCard) {
                            selectedCard.style.transform = 'scale(0.98)';
                            setTimeout(() => {
                                selectedCard.style.transform = '';
                            }, 150);
                        }
                    });
                },

                selectTechnology(id) {
                    this.selectedTechnologyId = id;
                    this.calculatePricing();
                    this.saveState();
                    this.showFloatingQuote();
                },

                selectDeliveryTier(id) {
                    this.selectedDeliveryTierId = id;
                    this.calculatePricing();
                    this.saveState();
                    this.showFloatingQuote();
                },

                debouncedCalculatePricing() {
                    clearTimeout(this.debounceTimer);
                    this.debounceTimer = setTimeout(() => {
                        this.calculatePricing();
                    }, 250);
                },

                async calculatePricing() {
                    if (!this.canCalculate()) {
                        console.log('❌ Cannot calculate - missing required fields:', {
                            material: this.selectedMaterialId,
                            technology: this.selectedTechnologyId, 
                            delivery: this.selectedDeliveryTierId,
                            width: this.widthValue,
                            height: this.heightValue
                        });
                        return;
                    }

                    console.log('🔄 Starting pricing calculation...', {
                        material_id: this.selectedMaterialId,
                        technology_id: this.selectedTechnologyId,
                        delivery_tier_id: this.selectedDeliveryTierId,
                        dimensions: `${this.widthValue}x${this.heightValue} ${this.unit}`,
                        quantity: this.quantity
                    });

                    this.pricingCalculating = true;
                    
                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]');
                        if (!csrfToken) {
                            throw new Error('CSRF token not found');
                        }

                        const response = await fetch('/api/banner/calculate-pricing', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken.content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                material_id: this.selectedMaterialId,
                                technology_id: this.selectedTechnologyId,
                                delivery_tier_id: this.selectedDeliveryTierId,
                                width_value: parseFloat(this.widthValue),
                                height_value: parseFloat(this.heightValue),
                                width_unit: this.unit,
                                quantity: parseInt(this.quantity),
                                finishing_ids: this.selectedFinishingIds
                            })
                        });

                        console.log('📡 API Response Status:', response.status);

                        if (!response.ok) {
                            if (response.status === 404) {
                                console.warn('⚠️ API endpoint not found, using fallback calculation');
                                this.calculateFallbackPricing();
                                return;
                            }
                            throw new Error(`HTTP ${response.status}: ${await response.text()}`);
                        }

                        const data = await response.json();
                        console.log('✅ API Response:', data);
                        
                        if (data.success) {
                            this.pricing = data.pricing;
                            console.log('💰 Pricing calculated successfully:', this.pricing);
                            this.showFloatingQuote();
                        } else {
                            console.warn('⚠️ API returned error, using fallback');
                            this.calculateFallbackPricing();
                        }
                    } catch (error) {
                        console.error('❌ Error calculating pricing:', error);
                        console.log('🔄 Falling back to client-side calculation');
                        this.calculateFallbackPricing();
                    }
                    
                    this.pricingCalculating = false;
                },

                // Fallback client-side pricing calculation
                calculateFallbackPricing() {
                    console.log('🔧 Using fallback pricing calculation');
                    
                    // Convert dimensions to sq ft
                    let widthFt = this.convertToFeet(parseFloat(this.widthValue), this.unit);
                    let heightFt = this.convertToFeet(parseFloat(this.heightValue), this.unit);
                    let sqft = widthFt * heightFt;
                    
                    // Base pricing (fallback rates)
                    let basePricePerSqft = 12.00; // RM 12 per sqft base rate
                    
                    // Material multipliers based on selection
                    let materialMultiplier = 1.0;
                    let materialName = 'Standard Material';
                    
                    switch(this.selectedMaterialId) {
                        case 1:
                            materialMultiplier = 1.0;
                            materialName = 'PVC Banner';
                            break;
                        case 2:
                            materialMultiplier = 1.2;
                            materialName = 'Vinyl Flex';
                            break;
                        case 3:
                            materialMultiplier = 1.3;
                            materialName = 'Mesh Banner';
                            break;
                        default:
                            materialMultiplier = 1.0;
                    }
                    
                    let technologyMultiplier = 1.0;
                    let deliveryMultiplier = 1.0;
                    
                    // Calculate finishings cost
                    let finishingCosts = [];
                    let totalFinishingCost = 0;
                    
                    console.log('🎨 Selected finishing IDs:', this.selectedFinishingIds);
                    
                    if (this.selectedFinishingIds && this.selectedFinishingIds.length > 0) {
                        this.selectedFinishingIds.forEach(finishingId => {
                            let finishing = this.getFinishingDetails(parseInt(finishingId), widthFt, heightFt, sqft);
                            if (finishing) {
                                finishingCosts.push(finishing);
                                totalFinishingCost += finishing.cost;
                                console.log('✅ Finishing calculated:', finishing.name, 'RM', finishing.cost.toFixed(2));
                            }
                        });
                        
                        console.log('💰 Total finishing cost: RM', totalFinishingCost.toFixed(2));
                    } else {
                        console.log('ℹ️ No finishings selected');
                    }
                    
                    // Calculate base cost
                    let baseCost = sqft * basePricePerSqft * materialMultiplier * technologyMultiplier;
                    let subtotal = (baseCost * parseInt(this.quantity)) + totalFinishingCost;
                    
                    // Add delivery cost
                    let deliveryCost = subtotal * (deliveryMultiplier - 1);
                    
                    // Calculate SST (6%)
                    let sstAmount = subtotal * 0.06;
                    let grandTotal = subtotal + sstAmount + deliveryCost;
                    
                    this.pricing = {
                        sqft: sqft,
                        quantity: parseInt(this.quantity),
                        base_material: baseCost,
                        after_technology: baseCost,
                        subtotal: subtotal,
                        sst_amount: sstAmount,
                        grand_total: grandTotal,
                        material_name: materialName,
                        technology_multiplier: technologyMultiplier,
                        material_rate_per_sqft: basePricePerSqft,
                        delivery: {
                            tier: 'Standard',
                            cost_added: deliveryCost
                        },
                        finishings: finishingCosts
                    };
                    
                    console.log('✅ Fallback pricing calculated:', this.pricing);
                    this.showFloatingQuote();
                },
                
                convertToFeet(value, unit) {
                    switch(unit) {
                        case 'mm': return value / 304.8;
                        case 'cm': return value / 30.48;
                        case 'in': return value / 12;
                        case 'ft': default: return value;
                    }
                },

                // Convert any unit to inches
                convertToInches(value, unit) {
                    switch(unit) {
                        case 'mm': return value / 25.4;
                        case 'cm': return value / 2.54;
                        case 'ft': return value * 12;
                        case 'in': default: return value;
                    }
                },

                // Update converted size display
                updateConvertedSize() {
                    if (this.widthValue && this.heightValue) {
                        this.convertedWidth = parseFloat(this.convertToInches(this.widthValue, this.unit)).toFixed(2);
                        this.convertedHeight = parseFloat(this.convertToInches(this.heightValue, this.unit)).toFixed(2);
                        
                        console.log('📏 Size converted:', {
                            original: `${this.widthValue}x${this.heightValue} ${this.unit}`,
                            inches: `${this.convertedWidth}x${this.convertedHeight} inches`
                        });
                    } else {
                        this.convertedWidth = 0;
                        this.convertedHeight = 0;
                    }
                },

                // Get finishing details with cost calculation
                getFinishingDetails(finishingId, widthFt, heightFt, sqft) {
                    // Demo finishing data
                    const finishingData = {
                        1: { name: 'Eyelets/Grommets', rate: 2.50, type: 'per_linear_ft' },
                        2: { name: 'Hemming', rate: 1.50, type: 'per_linear_ft' },
                        3: { name: 'Wind Slits', rate: 15.00, type: 'flat' },
                        4: { name: 'Reinforced Edges', rate: 3.00, type: 'per_linear_ft' }
                    };
                    
                    let finishing = finishingData[finishingId];
                    if (!finishing) return null;
                    
                    let cost = 0;
                    
                    switch(finishing.type) {
                        case 'flat':
                            cost = finishing.rate;
                            break;
                        case 'per_linear_ft':
                            // Calculate perimeter in ft: 2 * (width + height)
                            let perimeter = 2 * (widthFt + heightFt);
                            cost = perimeter * finishing.rate;
                            break;
                        case 'per_sqft':
                            cost = sqft * finishing.rate;
                            break;
                    }
                    
                    return {
                        id: finishingId,
                        name: finishing.name,
                        cost: cost,
                        rate: finishing.rate,
                        type: finishing.type
                    };
                },

                canCalculate() {
                    return this.selectedMaterialId && 
                           this.selectedTechnologyId && 
                           this.selectedDeliveryTierId &&
                           this.widthValue && 
                           this.heightValue && 
                           this.widthValue > 0 && 
                           this.heightValue > 0;
                },

                canProceed() {
                    return this.canCalculate() && this.pricing;
                },

                // Initialize banner upload functionality (based on working media upload)
                initializeBannerUpload() {
                    console.log('🎨 Initializing banner upload functionality...');
                    
                    const dropzone = document.getElementById('banner-upload-dropzone');
                    const fileInput = document.getElementById('banner-file-input');
                    const uploadText = document.getElementById('banner-upload-text');
                    
                    if (!dropzone || !fileInput) {
                        console.error('❌ Banner upload elements not found');
                        return;
                    }
                    
                    console.log('✅ Banner upload elements found');
                    
                    // File input change handler
                    fileInput.addEventListener('change', (e) => {
                        console.log('📋 File input changed, files:', e.target.files.length);
                        this.handleBannerFileSelect(e);
                    });
                    
                    // Dropzone click handler
                    dropzone.addEventListener('click', (e) => {
                        console.log('📁 Dropzone clicked - triggering file input');
                        e.preventDefault();
                        e.stopPropagation();
                        fileInput.click();
                    });
                    
                    // Drag and Drop functionality
                    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                        dropzone.addEventListener(eventName, (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                        }, false);
                    });
                    
                    // Highlight drop area when item is dragged over
                    ['dragenter', 'dragover'].forEach(eventName => {
                        dropzone.addEventListener(eventName, () => {
                            console.log('🔵 Drag enter/over');
                            dropzone.classList.add('border-blue-500', 'bg-blue-50');
                        }, false);
                    });
                    
                    ['dragleave', 'drop'].forEach(eventName => {
                        dropzone.addEventListener(eventName, () => {
                            console.log('🔵 Drag leave/drop');
                            dropzone.classList.remove('border-blue-500', 'bg-blue-50');
                        }, false);
                    });
                    
                    // Handle dropped files
                    dropzone.addEventListener('drop', (e) => {
                        console.log('📦 Files dropped');
                        const dt = e.dataTransfer;
                        const files = dt.files;
                        
                        if (files.length > 0) {
                            console.log('📂 Processing dropped files:', files.length);
                            // Simulate file input change
                            const fakeEvent = { target: { files: files } };
                            this.handleBannerFileSelect(fakeEvent);
                        }
                    }, false);
                    
                    console.log('✅ Banner upload initialization complete');
                },

                handleBannerFileSelect(event) {
                    const files = event.target.files;
                    console.log('📋 Banner file selected:', files.length);
                    
                    if (files.length === 0) {
                        return;
                    }
                    
                    if (files.length > 1) {
                        alert('Please select only one artwork file at a time.');
                        if (event.target.value !== undefined) {
                            event.target.value = ''; // Clear selection
                        }
                        return;
                    }
                    
                    const file = files[0];
                    console.log('📄 Processing selected file:', file.name, file.type, file.size);
                    
                    // Validate file type
                    const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'application/pdf', 'image/svg+xml'];
                    const allowedExtensions = ['.ai', '.psd', '.eps'];
                    const fileExtension = file.name.toLowerCase().substring(file.name.lastIndexOf('.'));
                    
                    if (!allowedTypes.includes(file.type) && !allowedExtensions.includes(fileExtension)) {
                        alert('File type not supported. Please use: PNG, JPG, PDF, AI, PSD, EPS, or SVG files.');
                        if (event.target.value !== undefined) {
                            event.target.value = ''; // Clear selection
                        }
                        return;
                    }
                    
                    // Validate file size (200MB max)
                    if (file.size > 200 * 1024 * 1024) {
                        alert('File size too large. Maximum size is 200MB.');
                        if (event.target.value !== undefined) {
                            event.target.value = ''; // Clear selection
                        }
                        return;
                    }
                    
                    console.log('✅ File validation passed, starting upload');
                    this.uploadBannerArtwork(file);
                },

                async uploadBannerArtwork(file) {
                    if (!file) return;

                    const uploadText = document.getElementById('banner-upload-text');
                    const fileInput = document.getElementById('banner-file-input');
                    
                    // Show loading state
                    if (uploadText) {
                        uploadText.innerHTML = '<div class="text-center py-4"><div class="loading-spinner mx-auto mb-4"></div><p class="text-gray-500">Uploading artwork...</p></div>';
                    }

                    const formData = new FormData();
                    formData.append('artwork', file);

                    try {
                        console.log('🎨 Starting banner artwork upload:', file.name);
                        
                        const response = await fetch('/api/banner/upload-artwork', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        console.log('📡 Upload response status:', response.status);

                        if (!response.ok) {
                            const errorText = await response.text();
                            console.error('❌ Upload error response:', errorText);
                            throw new Error(`HTTP ${response.status}: ${errorText}`);
                        }

                        const data = await response.json();
                        console.log('✅ Upload success:', data);
                        
                        if (data.success) {
                            this.artwork = data.artwork;
                            console.log('🎨 Artwork set in Alpine state:', this.artwork);
                        } else {
                            throw new Error(data.message || 'Upload failed');
                        }
                    } catch (error) {
                        console.error('❌ Error uploading artwork:', error);
                        alert('Error uploading artwork: ' + error.message);
                    } finally {
                        // Reset file input and upload text
                        if (fileInput) {
                            fileInput.value = '';
                        }
                        if (uploadText) {
                            uploadText.innerHTML = '<h4 class="text-lg font-semibold text-gray-700 mb-2">Drop your artwork here</h4><p class="text-gray-500 mb-4">or click to browse files</p><p class="text-xs text-gray-500">Supports: PNG, JPG, PDF, AI, PSD, EPS, SVG (max 200MB)</p>';
                        }
                    }
                },

                async removeArtwork() {
                    if (!this.artwork || !this.artwork.id) {
                        console.log('No artwork to remove');
                        this.artwork = null;
                        // Reset the file input
                        const fileInput = document.getElementById('banner-file-input');
                        if (fileInput) {
                            fileInput.value = '';
                        }
                        return;
                    }

                    // Show confirmation
                    if (!confirm('Are you sure you want to delete this artwork?')) {
                        return;
                    }

                    console.log('🗑️ Removing artwork:', this.artwork.id);
                    this.deletingArtwork = true;

                    try {
                        const response = await fetch(`/api/banner/artwork/${this.artwork.id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        });

                        console.log('📡 Delete response status:', response.status);

                        if (!response.ok) {
                            const errorText = await response.text();
                            console.error('❌ Delete error response:', errorText);
                            throw new Error(`HTTP ${response.status}: ${errorText}`);
                        }

                        const data = await response.json();
                        console.log('✅ Delete success:', data);

                        if (data.success) {
                            this.artwork = null;
                            
                            // Reset the file input to allow re-uploading
                            const fileInput = document.getElementById('banner-file-input');
                            if (fileInput) {
                                fileInput.value = '';
                                console.log('🔄 File input reset after delete');
                            }
                            
                            console.log('✅ Artwork removed successfully');
                        } else {
                            throw new Error(data.message || 'Failed to delete artwork');
                        }

                    } catch (error) {
                        console.error('❌ Error removing artwork:', error);
                        alert('Error deleting artwork: ' + error.message);
                    } finally {
                        this.deletingArtwork = false;
                    }
                },


                async generateQuote() {
                    if (!this.canProceed()) return;
                    
                    try {
                        const response = await fetch('/api/banner/generate-quote', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                material_id: this.selectedMaterialId,
                                technology_id: this.selectedTechnologyId,
                                delivery_tier_id: this.selectedDeliveryTierId,
                                width_value: parseFloat(this.widthValue),
                                height_value: parseFloat(this.heightValue),
                                width_unit: this.unit,
                                quantity: this.quantity,
                                finishing_ids: this.selectedFinishingIds,
                                additional_request: this.additionalRequest
                            })
                        });

                        const data = await response.json();
                        
                        if (data.success) {
                            window.open(data.quote_url, '_blank');
                        } else {
                            alert('Error generating quote: ' + data.message);
                        }
                    } catch (error) {
                        console.error('Error generating quote:', error);
                        alert('Error generating quote');
                    }
                },

                async addToCart() {
                    if (!this.canProceed() || !this.tcAgreed) return;

                    try {
                        const response = await fetch('/api/banner/add-to-cart', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                material_id: this.selectedMaterialId,
                                technology_id: this.selectedTechnologyId,
                                delivery_tier_id: this.selectedDeliveryTierId,
                                width_value: parseFloat(this.widthValue),
                                height_value: parseFloat(this.heightValue),
                                width_unit: this.unit,
                                quantity: this.quantity,
                                finishing_ids: this.selectedFinishingIds,
                                additional_request: this.additionalRequest,
                                artwork_id: this.artwork ? this.artwork.id : null,
                                tc_agreed: this.tcAgreed
                            })
                        });

                        const data = await response.json();
                        
                        if (data.success) {
                            alert('Order added to cart successfully!');
                        } else {
                            alert('Error adding to cart: ' + data.message);
                        }
                    } catch (error) {
                        console.error('Error adding to cart:', error);
                        alert('Error adding to cart');
                    }
                },

                saveState() {
                    const state = {
                        selectedMaterialId: this.selectedMaterialId,
                        selectedTechnologyId: this.selectedTechnologyId,
                        selectedDeliveryTierId: this.selectedDeliveryTierId,
                        widthValue: this.widthValue,
                        heightValue: this.heightValue,
                        unit: this.unit,
                        quantity: this.quantity,
                        selectedFinishingIds: this.selectedFinishingIds,
                        additionalRequest: this.additionalRequest
                    };
                    localStorage.setItem('bannerConfigurator', JSON.stringify(state));
                },

                loadState() {
                    const saved = localStorage.getItem('bannerConfigurator');
                    if (saved) {
                        const state = JSON.parse(saved);
                        Object.assign(this, state);
                        
                        this.$nextTick(() => {
                            this.calculatePricing();
                        });
                    }
                },

                showFloatingQuote() {
                    // Show desktop quote panel (already visible)
                    console.log('💰 Showing Smart Quote');
                    
                    // For mobile - show floating quote
                    setTimeout(() => {
                        const floatingQuote = document.querySelector('[x-data*="quoteExpanded"]');
                        if (floatingQuote && floatingQuote.__x) {
                            console.log('📱 Showing mobile floating quote');
                            floatingQuote.__x.$data.quoteVisible = true;
                            floatingQuote.__x.$data.quoteExpanded = false; // Start collapsed
                            
                            // Add visual feedback
                            const toggle = floatingQuote.querySelector('.floating-quote-toggle');
                            if (toggle) {
                                toggle.style.animation = 'pulse 0.5s ease-in-out';
                                setTimeout(() => {
                                    if (toggle.style) toggle.style.animation = '';
                                }, 500);
                            }
                        }
                    }, 300);
                },

                // Test additional request functionality
                testAdditionalRequest() {
                    console.log('🔧 Testing Additional Request:');
                    console.log('Current value:', this.additionalRequest);
                    console.log('Length:', this.additionalRequest.length);
                    
                    // Test setting value
                    this.additionalRequest = 'Test input from JavaScript';
                    console.log('After test set:', this.additionalRequest);
                }
            }
        }
    </script>
</body>
</html>