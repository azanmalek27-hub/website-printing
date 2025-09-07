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
        
        /* Enterprise Hero Gradient */
        .hero-gradient {
            background: linear-gradient(135deg, #1e293b 0%, #334155 25%, #475569 50%, #64748b 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero-gradient::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%239C92AC' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
        }
        
        /* Modern Card System */
        .enterprise-card {
            @apply bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 backdrop-blur-sm;
            background: rgba(255, 255, 255, 0.98);
        }
        
        .enterprise-card:hover {
            transform: translateY(-1px);
            border-color: rgb(59 130 246 / 0.3);
        }
        
        /* Premium Option Cards */
        .option-card {
            @apply border-2 border-gray-100 rounded-xl p-5 cursor-pointer transition-all duration-300 relative overflow-hidden;
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
        }
        
        .option-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.1), transparent);
            transition: left 0.6s ease;
        }
        
        .option-card:hover::before {
            left: 100%;
        }
        
        .option-card:hover {
            @apply border-blue-200 shadow-md;
            transform: translateY(-2px);
        }
        
        .option-card.selected {
            @apply border-blue-400 shadow-lg;
            background: linear-gradient(145deg, #eff6ff 0%, #dbeafe 100%);
            border-width: 2px;
        }
        
        .option-card.selected::after {
            content: '✓';
            position: absolute;
            top: 12px;
            right: 12px;
            width: 24px;
            height: 24px;
            background: #3b82f6;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }
        
        /* Premium Badge */
        .premium-badge {
            background: linear-gradient(45deg, #fbbf24 0%, #f59e0b 100%);
            @apply text-white text-xs px-2 py-1 rounded-full font-medium shadow-sm;
        }
        
        /* Section Headers */
        .section-header {
            @apply relative;
        }
        
        .section-header::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6 0%, #1d4ed8 100%);
            border-radius: 2px;
        }
        
        /* Loading Spinner */
        .loading-spinner {
            border: 3px solid #e5e7eb;
            border-top: 3px solid #3b82f6;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }
        
        /* Enhanced Progress Steps */
        .step-indicator {
            @apply relative flex items-center justify-center w-10 h-10 rounded-full border-2 transition-all duration-300;
        }
        
        .step-indicator.active {
            @apply bg-blue-600 border-blue-600 text-white shadow-lg;
        }
        
        .step-indicator.completed {
            @apply bg-green-600 border-green-600 text-white;
        }
        
        .step-indicator.inactive {
            @apply bg-gray-100 border-gray-300 text-gray-500;
        }
        
        /* Floating Action Buttons */
        .floating-action {
            @apply fixed bottom-6 right-6 bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 z-50;
        }
        
        .floating-action:hover {
            transform: scale(1.05);
        }

        /* Floating Smart Quote */
        .floating-quote {
            @apply fixed top-20 right-4 w-80 bg-white shadow-2xl border border-gray-200 rounded-xl z-40 transition-all duration-300;
            transform: translateX(100%);
            max-height: calc(100vh - 100px);
            overflow-y: auto;
        }
        
        .floating-quote.active {
            transform: translateX(0);
        }
        
        .floating-quote.collapsed {
            transform: translateX(calc(100% - 60px));
        }

        /* Mobile Responsive */
        @media (max-width: 1024px) {
            .floating-quote {
                @apply w-72 top-16 right-2;
            }
        }
        
        @media (max-width: 768px) {
            .floating-quote {
                @apply w-64 right-1;
            }
            
            .floating-quote.collapsed {
                transform: translateX(calc(100% - 50px));
            }
        }
        
        .floating-quote-toggle {
            @apply absolute left-0 top-1/2 -translate-y-1/2 -translate-x-full bg-blue-600 text-white p-3 rounded-l-lg shadow-lg cursor-pointer hover:bg-blue-700 transition-colors;
        }

        /* Compact Quote Styles */
        .quote-compact {
            @apply text-xs;
        }
        
        .quote-compact .quote-row {
            @apply flex justify-between py-1 text-xs;
        }
        
        .quote-compact .quote-total {
            @apply text-lg font-bold text-blue-600 border-t pt-2 mt-2;
        }
        
        /* Input Enhancement */
        .enhanced-input {
            @apply w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200;
        }
        
        .enhanced-input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        /* Price Display */
        .price-display {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            @apply text-white rounded-xl p-6 shadow-lg;
        }
        
        .price-breakdown {
            @apply bg-white rounded-lg border border-gray-200 overflow-hidden;
        }
        
        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .option-card {
                @apply p-4;
            }
            
            .enterprise-card {
                @apply rounded-lg;
            }
        }
        
        /* Hero Pattern */
        .hero-pattern {
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(147, 51, 234, 0.1) 0%, transparent 50%);
        }
        
        /* Glassmorphism Effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes slideInUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .slide-in-up {
            animation: slideInUp 0.6s ease-out;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Enhanced Navigation -->
    <nav class="bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-8">
                    <div class="flex-shrink-0">
                        <a href="/" class="flex items-center space-x-3 text-2xl font-bold text-gray-900 hover:text-blue-600 transition-colors">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center">
                                <i class="fas fa-print text-white text-lg"></i>
                            </div>
                            <span>PrintBanner Pro</span>
                        </a>
                    </div>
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

    <!-- Modern Hero Section with Size Converter -->
    <div class="hero-gradient hero-pattern relative py-20 overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-900/20 via-purple-900/10 to-indigo-900/20"></div>
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.03"%3E%3Ccircle cx="30" cy="30" r="1.5"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Hero Content -->
            <div class="text-center mb-12 slide-in-up">
                <div class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-white/20 to-white/10 backdrop-blur-md rounded-full text-white text-sm font-medium mb-8 border border-white/20">
                    <i class="fas fa-magic mr-3 text-yellow-300"></i>
                    <span class="mr-2">Professional Banner Printing</span>
                    <span class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-bold">LIVE</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-black text-white mb-8 leading-tight">
                    <span class="block">Smart Banner</span>
                    <span class="bg-gradient-to-r from-yellow-300 via-orange-400 to-red-400 bg-clip-text text-transparent">
                        Configurator
                    </span>
                </h1>
                
                <p class="text-xl md:text-2xl text-gray-200 mb-10 max-w-4xl mx-auto leading-relaxed font-light">
                    Multi-step configuration • Live pricing • Size converter • Instant quotes
                    <br class="hidden md:block">
                    <span class="text-yellow-300 font-semibold">Professional quality trusted by 1000+ businesses</span>
                </p>
                
                <!-- Quick Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto mb-12">
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                        <div class="text-2xl font-bold text-yellow-300">100+</div>
                        <div class="text-sm text-gray-300">Material Options</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                        <div class="text-2xl font-bold text-green-300">Live</div>
                        <div class="text-sm text-gray-300">Price Updates</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                        <div class="text-2xl font-bold text-blue-300">24h</div>
                        <div class="text-sm text-gray-300">Fast Delivery</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                        <div class="text-2xl font-bold text-purple-300">PDF</div>
                        <div class="text-sm text-gray-300">Instant Quotes</div>
                    </div>
                </div>
            </div>
            
            <!-- Integrated Size Converter Tool -->
            <div class="max-w-2xl mx-auto">
                <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/20 p-8">
                    <div class="text-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-calculator text-white text-lg"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Smart Size Converter</h3>
                        <p class="text-gray-600">Convert any unit and get instant area calculations</p>
                    </div>
                    
                    <div class="grid grid-cols-5 gap-4 items-center mb-6" x-data="{ previewWidth: '', previewHeight: '', previewUnit: 'ft', previewArea: 0 }" x-init="
                        $watch('previewWidth', () => {
                            if(previewWidth && previewHeight) {
                                let w = parseFloat(previewWidth) || 0;
                                let h = parseFloat(previewHeight) || 0;
                                let multiplier = previewUnit === 'mm' ? 0.00107639 : previewUnit === 'cm' ? 0.0107639 : previewUnit === 'in' ? 0.0694444 : 1;
                                previewArea = (w * h * multiplier * multiplier);
                            }
                        });
                        $watch('previewHeight', () => {
                            if(previewWidth && previewHeight) {
                                let w = parseFloat(previewWidth) || 0;
                                let h = parseFloat(previewHeight) || 0;
                                let multiplier = previewUnit === 'mm' ? 0.00107639 : previewUnit === 'cm' ? 0.0107639 : previewUnit === 'in' ? 0.0694444 : 1;
                                previewArea = (w * h * multiplier * multiplier);
                            }
                        });
                        $watch('previewUnit', () => {
                            if(previewWidth && previewHeight) {
                                let w = parseFloat(previewWidth) || 0;
                                let h = parseFloat(previewHeight) || 0;
                                let multiplier = previewUnit === 'mm' ? 0.00107639 : previewUnit === 'cm' ? 0.0107639 : previewUnit === 'in' ? 0.0694444 : 1;
                                previewArea = (w * h * multiplier * multiplier);
                            }
                        });
                    ">
                        <!-- Width -->
                        <div class="col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Width</label>
                            <input x-model="previewWidth" type="number" step="0.1" min="0.1" placeholder="10.0"
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0 text-center font-bold transition-all">
                        </div>
                        
                        <!-- Multiply Symbol -->
                        <div class="col-span-1 text-center">
                            <div class="text-3xl font-bold text-gray-400 mt-8">×</div>
                        </div>
                        
                        <!-- Height -->
                        <div class="col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Height</label>
                            <input x-model="previewHeight" type="number" step="0.1" min="0.1" placeholder="6.0"
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0 text-center font-bold transition-all">
                        </div>
                    </div>
                    
                    <!-- Unit Selector -->
                    <div class="flex justify-center mb-6">
                        <select x-model="previewUnit" class="px-6 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0 font-semibold text-blue-700">
                            <option value="ft">Feet (ft)</option>
                            <option value="in">Inches (in)</option>
                            <option value="cm">Centimeters (cm)</option>
                            <option value="mm">Millimeters (mm)</option>
                        </select>
                    </div>
                    
                    <!-- Result Display -->
                    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl p-6 text-white text-center">
                        <div class="text-sm opacity-75 mb-2">TOTAL AREA</div>
                        <div class="text-3xl font-bold mb-2">
                            <span x-text="previewArea ? previewArea.toFixed(2) : '0.00'">0.00</span> sq ft
                        </div>
                        <div class="text-sm opacity-75" x-show="previewWidth && previewHeight">
                            <span x-text="previewWidth">0</span> × <span x-text="previewHeight">0</span> <span x-text="previewUnit">ft</span>
                        </div>
                    </div>
                    
                    <!-- CTA -->
                    <div class="text-center mt-6">
                        <button onclick="document.getElementById('configurator-start').scrollIntoView({behavior: 'smooth'})" 
                                class="bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white font-bold px-8 py-4 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                            <i class="fas fa-magic mr-2"></i>
                            Start Configuration
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Configuration Start Anchor -->
    <div id="configurator-start" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" x-data="bannerConfigurator()">
        
        <!-- Enhanced Progress Indicator with Multi-step Design -->
        <div class="mb-16">
            <div class="text-center mb-8">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Configure Your Perfect Banner</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Follow our step-by-step process to create and price your custom banner with professional accuracy</p>
            </div>
            
            <div class="max-w-5xl mx-auto">
                <div class="flex flex-col md:flex-row items-center justify-between relative">
                    <!-- Step 1: Material -->
                    <div class="flex flex-col items-center mb-8 md:mb-0 relative z-10">
                        <div class="step-indicator" :class="selectedMaterialId ? 'completed' : 'active'">
                            <i class="fas fa-layer-group text-lg"></i>
                        </div>
                        <div class="text-center mt-4">
                            <div class="font-bold text-gray-900">1. Material</div>
                            <div class="text-sm text-gray-500">Choose substrate</div>
                        </div>
                    </div>
                    
                    <!-- Connector Line -->
                    <div class="hidden md:block flex-1 h-px bg-gradient-to-r from-blue-200 to-purple-200 mx-4"></div>
                    
                    <!-- Step 2: Technology -->
                    <div class="flex flex-col items-center mb-8 md:mb-0 relative z-10">
                        <div class="step-indicator" :class="selectedTechnologyId ? 'completed' : (selectedMaterialId ? 'active' : 'inactive')">
                            <i class="fas fa-print text-lg"></i>
                        </div>
                        <div class="text-center mt-4">
                            <div class="font-bold text-gray-900">2. Technology</div>
                            <div class="text-sm text-gray-500">Printing method</div>
                        </div>
                    </div>
                    
                    <!-- Connector Line -->
                    <div class="hidden md:block flex-1 h-px bg-gradient-to-r from-purple-200 to-green-200 mx-4"></div>
                    
                    <!-- Step 3: Dimensions -->
                    <div class="flex flex-col items-center mb-8 md:mb-0 relative z-10">
                        <div class="step-indicator" :class="(widthValue && heightValue) ? 'completed' : (selectedTechnologyId ? 'active' : 'inactive')">
                            <i class="fas fa-ruler-combined text-lg"></i>
                        </div>
                        <div class="text-center mt-4">
                            <div class="font-bold text-gray-900">3. Size</div>
                            <div class="text-sm text-gray-500">Dimensions</div>
                        </div>
                    </div>
                    
                    <!-- Connector Line -->
                    <div class="hidden md:block flex-1 h-px bg-gradient-to-r from-green-200 to-amber-200 mx-4"></div>
                    
                    <!-- Step 4: Options -->
                    <div class="flex flex-col items-center mb-8 md:mb-0 relative z-10">
                        <div class="step-indicator" :class="quantity > 0 ? 'completed' : ((widthValue && heightValue) ? 'active' : 'inactive')">
                            <i class="fas fa-tools text-lg"></i>
                        </div>
                        <div class="text-center mt-4">
                            <div class="font-bold text-gray-900">4. Options</div>
                            <div class="text-sm text-gray-500">Qty & finish</div>
                        </div>
                    </div>
                    
                    <!-- Connector Line -->
                    <div class="hidden md:block flex-1 h-px bg-gradient-to-r from-amber-200 to-emerald-200 mx-4"></div>
                    
                    <!-- Step 5: Complete -->
                    <div class="flex flex-col items-center relative z-10">
                        <div class="step-indicator" :class="(pricing && tcAgreed) ? 'completed' : (pricing ? 'active' : 'inactive')">
                            <i class="fas fa-check text-lg"></i>
                        </div>
                        <div class="text-center mt-4">
                            <div class="font-bold text-gray-900">5. Quote</div>
                            <div class="text-sm text-gray-500">Get pricing</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Grid (Single Column for Better Mobile Experience) -->
        <div class="grid grid-cols-1 gap-8">
            
            <!-- Configuration Panel -->
            <div class="xl:col-span-2 space-y-8">
                
                <!-- 1. Enhanced Material Selection with Image Modals (Reference Style) -->
                <div class="enterprise-card p-8">
                    <div class="section-header mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-layer-group text-white text-lg"></i>
                            </div>
                            Premium Materials
                            <span class="ml-4 text-lg bg-gradient-to-r from-green-500 to-emerald-500 text-white px-3 py-1 rounded-full text-sm font-medium">{{ count($materials) }} Options</span>
                        </h2>
                        <p class="text-gray-600 mt-3 ml-16">Choose from our premium selection of professional-grade materials with detailed specifications</p>
                    </div>
                    
                    <!-- Material Grid with Enhanced Hover Effects -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($materials as $material)
                        <div class="relative group">
                            <!-- Main Card -->
                            <div class="option-card group-hover:shadow-xl transition-all duration-300" 
                                 :class="{ 'selected ring-2 ring-blue-500 ring-offset-2': selectedMaterialId == {{ $material->id }} }"
                                 @click="selectMaterial({{ $material->id }})">
                                
                                <!-- Material Preview Image Placeholder -->
                                <div class="w-full h-32 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg mb-4 flex items-center justify-center overflow-hidden relative">
                                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-purple-500/10"></div>
                                    <i class="fas fa-layer-group text-3xl text-gray-400 relative z-10"></i>
                                    
                                    <!-- Hover overlay -->
                                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <button class="text-white font-medium text-sm bg-white/20 backdrop-blur-sm px-4 py-2 rounded-lg">
                                            <i class="fas fa-search mr-2"></i>View Details
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Material Info -->
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex-1">
                                        <h3 class="font-bold text-lg text-gray-900 mb-1">{{ $material->name }}</h3>
                                        <p class="text-sm text-gray-600">Professional Grade Material</p>
                                    </div>
                                    @if($material->is_premium)
                                    <span class="premium-badge flex items-center">
                                        <i class="fas fa-crown mr-1 text-xs"></i>Premium
                                    </span>
                                    @endif
                                </div>
                                
                                <!-- Specifications -->
                                <div class="space-y-2 mb-4">
                                    @if($material->gsm)
                                    <div class="flex items-center">
                                        <i class="fas fa-weight text-blue-500 text-xs mr-2 w-4"></i>
                                        <span class="text-sm text-gray-700">{{ $material->gsm }} GSM</span>
                                    </div>
                                    @endif
                                    <div class="flex items-center">
                                        <i class="fas fa-shield-alt text-green-500 text-xs mr-2 w-4"></i>
                                        <span class="text-sm text-gray-700">Weather Resistant</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-paint-brush text-purple-500 text-xs mr-2 w-4"></i>
                                        <span class="text-sm text-gray-700">High Color Gamut</span>
                                    </div>
                                </div>
                                
                                <!-- Pricing & Action -->
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <div class="flex items-center">
                                        <i class="fas fa-tag text-blue-500 text-xs mr-2"></i>
                                        <span class="text-blue-600 font-bold text-lg">{{ $material->price_multiplier }}x</span>
                                        <span class="text-gray-500 text-sm ml-1">multiplier</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                                            <i class="fas fa-arrow-right text-blue-500"></i>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Selection Indicator -->
                                <div class="absolute top-3 right-3 w-6 h-6 rounded-full border-2 border-gray-300 bg-white flex items-center justify-center transition-all"
                                     :class="selectedMaterialId == {{ $material->id }} ? 'border-blue-500 bg-blue-500' : 'group-hover:border-blue-400'">
                                    <i class="fas fa-check text-white text-xs" x-show="selectedMaterialId == {{ $material->id }}"></i>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- 2. Enhanced Machine/Technology Selection (Reference Style) -->
                <div class="enterprise-card p-8">
                    <div class="section-header mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-print text-white text-lg"></i>
                            </div>
                            Printing Technology
                            <span class="ml-4 text-lg bg-gradient-to-r from-purple-500 to-indigo-500 text-white px-3 py-1 rounded-full text-sm font-medium">{{ count($technologies) }} Available</span>
                        </h2>
                        <p class="text-gray-600 mt-3 ml-16">Select the printing technology that best fits your project needs and quality requirements</p>
                    </div>
                    
                    <!-- Technology Grid with Machine-like Display -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($technologies as $tech)
                        <div class="relative group">
                            <div class="option-card group-hover:shadow-xl transition-all duration-300 text-center" 
                                 :class="{ 'selected ring-2 ring-purple-500 ring-offset-2': selectedTechnologyId == {{ $tech->id }} }"
                                 @click="selectTechnology({{ $tech->id }})">
                                
                                <!-- Machine Preview -->
                                <div class="relative mb-6">
                                    <div class="w-24 h-24 bg-gradient-to-br from-purple-100 via-purple-200 to-indigo-200 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:from-purple-200 group-hover:to-indigo-300 transition-all duration-300 shadow-lg">
                                        <i class="fas fa-print text-purple-600 text-2xl"></i>
                                        
                                        <!-- Active indicator -->
                                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white flex items-center justify-center">
                                            <div class="w-2 h-2 bg-white rounded-full"></div>
                                        </div>
                                    </div>
                                    
                                    <h3 class="font-bold text-xl text-gray-900 mb-2">{{ $tech->name }}</h3>
                                    <p class="text-sm text-gray-600">Professional Grade Technology</p>
                                </div>
                                
                                <!-- Technical Specifications -->
                                <div class="space-y-3 mb-6">
                                    <!-- DPI Badge -->
                                    <div class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-50 to-blue-100 text-blue-700 text-sm font-semibold rounded-full border border-blue-200">
                                        <i class="fas fa-eye mr-2"></i>
                                        {{ $tech->dpi_range }} DPI
                                    </div>
                                    
                                    <!-- Feature Badges -->
                                    <div class="flex flex-wrap justify-center gap-2">
                                        @if($tech->is_weatherproof)
                                        <div class="inline-flex items-center px-3 py-1 bg-green-50 text-green-700 text-xs font-medium rounded-full border border-green-200">
                                            <i class="fas fa-shield-alt mr-1"></i>
                                            Weatherproof
                                        </div>
                                        @endif
                                        
                                        <div class="inline-flex items-center px-3 py-1 bg-orange-50 text-orange-700 text-xs font-medium rounded-full border border-orange-200">
                                            <i class="fas fa-bolt mr-1"></i>
                                            Fast Print
                                        </div>
                                        
                                        <div class="inline-flex items-center px-3 py-1 bg-purple-50 text-purple-700 text-xs font-medium rounded-full border border-purple-200">
                                            <i class="fas fa-palette mr-1"></i>
                                            Full Color
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Pricing Section -->
                                <div class="pt-4 border-t border-gray-100">
                                    <div class="flex items-center justify-between">
                                        <div class="text-left">
                                            <div class="text-sm text-gray-500">Price Impact</div>
                                            <div class="font-bold text-purple-600 text-lg">{{ $tech->price_multiplier }}x</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm text-gray-500">Quality</div>
                                            <div class="flex items-center">
                                                @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= ($tech->price_multiplier * 2) ? 'text-yellow-400' : 'text-gray-300' }} text-xs"></i>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Selection Indicator -->
                                <div class="absolute top-3 right-3 w-6 h-6 rounded-full border-2 border-gray-300 bg-white flex items-center justify-center transition-all"
                                     :class="selectedTechnologyId == {{ $tech->id }} ? 'border-purple-500 bg-purple-500' : 'group-hover:border-purple-400'">
                                    <i class="fas fa-check text-white text-xs" x-show="selectedTechnologyId == {{ $tech->id }}"></i>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- 3. Enhanced Dimensions (from Billboard) -->
                <div class="enterprise-card p-8">
                    <div class="section-header mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-ruler-combined text-white text-lg"></i>
                            </div>
                            Precision Dimensions
                        </h2>
                        <p class="text-gray-600 mt-3 ml-16">Configure exact measurements with our smart converter</p>
                    </div>

                    <!-- Enhanced Dimension Input (from Billboard) -->
                    <div class="bg-gradient-to-br from-white via-blue-50/20 to-indigo-50/10 border border-blue-200/40 rounded-xl p-6 shadow-md hover:shadow-lg transition-all duration-300">
                        <!-- Header with Unit Selector -->
                        <div class="flex items-center justify-between mb-6">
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
                                <select x-model="unit" @change="calculatePricing()" class="bg-transparent border-0 text-sm font-semibold text-blue-700 focus:outline-none cursor-pointer">
                                    <option value="ft">Feet</option>
                                    <option value="in">Inch</option>
                                    <option value="cm">CM</option>
                                    <option value="mm">MM</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Enhanced Input Fields -->
                        <div class="grid grid-cols-5 gap-4 items-end mb-6">
                            <!-- Width Input -->
                            <div class="col-span-2">
                                <label class="block text-xs font-semibold text-gray-700 mb-2">Width</label>
                                <div class="relative">
                                    <input x-model="widthValue" @input="debouncedCalculatePricing()" type="number" step="0.1" min="0.1"
                                           class="enhanced-input text-center font-bold" placeholder="0.0">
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
                                <label class="block text-xs font-semibold text-gray-700 mb-2">Height</label>
                                <div class="relative">
                                    <input x-model="heightValue" @input="debouncedCalculatePricing()" type="number" step="0.1" min="0.1"
                                           class="enhanced-input text-center font-bold" placeholder="0.0">
                                    <div class="absolute inset-y-0 left-2.5 flex items-center pointer-events-none">
                                        <i class="fas fa-arrows-alt-v text-gray-400 text-xs"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Live Area Display -->
                        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg p-4 text-center text-white shadow-md">
                            <div class="text-xs font-medium opacity-90 mb-2">TOTAL PRINT AREA</div>
                            <div class="text-xl font-bold">
                                <span x-text="pricing ? pricing.sqft.toFixed(1) : '0.0'">0.0</span> sqft
                            </div>
                            <div class="text-xs opacity-75 mt-1" x-show="widthValue && heightValue">
                                <span x-text="widthValue">0</span> × <span x-text="heightValue">0</span> <span x-text="unit">ft</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Quantity (Enhanced) -->
                <div class="enterprise-card p-8">
                    <div class="section-header mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-green-600 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-calculator text-white text-lg"></i>
                            </div>
                            Quantity
                        </h2>
                        <p class="text-gray-600 mt-3 ml-16">How many pieces do you need?</p>
                    </div>

                    <div class="flex items-center space-x-6">
                        <button @click="quantity = Math.max(1, quantity - 1); calculatePricing()" 
                                class="w-12 h-12 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center justify-center transition-colors">
                            <i class="fas fa-minus text-gray-600"></i>
                        </button>
                        
                        <div class="flex-1">
                            <input x-model="quantity" @input="debouncedCalculatePricing()" type="number" min="1" max="1000"
                                   class="enhanced-input text-center text-2xl font-bold">
                            <div class="text-center text-sm text-gray-500 mt-2">pieces</div>
                        </div>
                        
                        <button @click="quantity = Math.min(1000, quantity + 1); calculatePricing()" 
                                class="w-12 h-12 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center justify-center transition-colors">
                            <i class="fas fa-plus text-gray-600"></i>
                        </button>
                    </div>
                </div>

                <!-- 5. Enhanced Finishings -->
                <div class="enterprise-card p-8">
                    <div class="section-header mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-tools text-white text-lg"></i>
                            </div>
                            Finishing Options
                        </h2>
                        <p class="text-gray-600 mt-3 ml-16">Optional professional finishing services</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($finishings as $finishing)
                        <label class="option-card group cursor-pointer">
                            <input type="checkbox" 
                                   :value="{{ $finishing->id }}" 
                                   x-model="selectedFinishingIds"
                                   @change="calculatePricing()"
                                   class="sr-only">
                            
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex-1">
                                    <h3 class="font-bold text-lg text-gray-900 mb-1">{{ $finishing->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $finishing->description ?? 'Professional finishing service' }}</p>
                                </div>
                                <div class="w-5 h-5 border-2 border-gray-300 rounded flex items-center justify-center group-has-[:checked]:border-blue-500 group-has-[:checked]:bg-blue-500 transition-colors">
                                    <i class="fas fa-check text-white text-xs opacity-0 group-has-[:checked]:opacity-100 transition-opacity"></i>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500 capitalize">{{ str_replace('_', ' ', $finishing->price_type) }}</div>
                                <div class="font-bold text-amber-600">
                                    @if($finishing->price_type === 'flat')
                                        RM {{ number_format($finishing->price_value, 2) }}
                                    @else
                                        RM {{ number_format($finishing->price_value, 2) }}/{{ $finishing->price_type === 'per_sqft' ? 'sqft' : 'ft' }}
                                    @endif
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- 6. Enhanced Delivery Timeline (from Billboard) -->
                <div class="enterprise-card p-8">
                    <div class="section-header mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-shipping-fast text-white text-lg"></i>
                            </div>
                            Delivery Timeline
                        </h2>
                        <p class="text-gray-600 mt-3 ml-16">Choose your preferred delivery speed</p>
                    </div>

                    <div class="space-y-4">
                        @foreach($deliveryTiers as $tier)
                        <label class="flex items-center justify-between p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-blue-300 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 transition-all">
                            <div class="flex items-center space-x-4">
                                <input type="radio" 
                                       name="delivery_tier" 
                                       :value="{{ $tier->id }}" 
                                       x-model="selectedDeliveryTierId"
                                       @change="calculatePricing()" 
                                       class="w-5 h-5 text-blue-600">
                                <div>
                                    <div class="font-semibold text-gray-900">{{ $tier->name }}</div>
                                    <div class="text-sm text-gray-600">{{ $tier->lead_time_hours }} hours</div>
                                </div>
                            </div>
                            <div class="text-right">
                                @if($tier->price_multiplier > 1)
                                <span class="font-bold text-blue-600">+{{ number_format(($tier->price_multiplier - 1) * 100) }}%</span>
                                @else
                                <span class="font-bold text-green-600">Standard</span>
                                @endif
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- 7. Enhanced Artwork Upload (from Billboard) -->
                <div class="enterprise-card p-8">
                    <div class="section-header mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-upload text-white text-lg"></i>
                            </div>
                            Upload Artwork
                        </h2>
                        <p class="text-gray-600 mt-3 ml-16">Design files required for professional printing</p>
                    </div>

                    <!-- Enhanced Upload Dropzone -->
                    <div @click="$refs.artworkInput.click()" 
                         @dragover.prevent @drop.prevent="handleDrop($event)"
                         class="border-2 border-dashed border-purple-200 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl p-8 text-center hover:border-purple-400 hover:from-purple-100 hover:to-indigo-100 transition-all duration-300 cursor-pointer group">
                        
                        <div class="flex items-center justify-center space-x-4">
                            <!-- Enhanced Icon -->
                            <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform flex-shrink-0">
                                <i class="fas fa-cloud-upload-alt text-2xl text-white"></i>
                            </div>
                            
                            <!-- Enhanced Content -->
                            <div class="text-left">
                                <h4 class="font-bold text-xl text-gray-900 mb-2">Drop files or click to browse</h4>
                                <div class="flex items-center space-x-2 text-sm text-gray-500 mb-3">
                                    <i class="fas fa-file-pdf text-red-500"></i>
                                    <i class="fas fa-file-image text-blue-500"></i>
                                    <i class="fas fa-file-alt text-green-500"></i>
                                    <span>PDF, AI, EPS, PSD, JPG, PNG</span>
                                    <span class="mx-1">•</span>
                                    <span>Max: 200MB</span>
                                </div>
                                <div class="text-sm text-purple-600 font-medium">
                                    <i class="fas fa-shield-alt mr-1"></i>
                                    High-resolution recommended (300 DPI+)
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden File Input -->
                    <input x-ref="artworkInput" @change="handleFileSelect($event)" type="file" 
                           multiple accept=".ai,.psd,.pdf,.jpg,.jpeg,.png,.eps,.svg" class="hidden">

                    <!-- Upload Progress -->
                    <div x-show="uploadProgress.uploading" class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-blue-900">Uploading artwork...</span>
                            <span x-text="uploadProgress.percentage + '%'" class="text-sm text-blue-600">0%</span>
                        </div>
                        <div class="w-full bg-blue-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" 
                                 :style="`width: ${uploadProgress.percentage}%`"></div>
                        </div>
                    </div>

                    <!-- Uploaded Files List -->
                    <div x-show="artwork" class="mt-6">
                        <div class="text-sm font-medium text-green-700 mb-3 flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            Ready for professional printing
                        </div>
                        <div x-show="artwork" class="flex items-center justify-between bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-file text-green-600"></i>
                                <div>
                                    <div class="font-medium" x-text="artwork?.original_name">File name</div>
                                    <div class="text-sm text-gray-600" x-text="artwork?.size_mb + ' MB'">File size</div>
                                </div>
                            </div>
                            <button @click="removeArtwork()" class="text-red-600 hover:text-red-700 p-2">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 8. Additional Request -->
                <div class="enterprise-card p-8">
                    <div class="section-header mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-comment-dots text-white text-lg"></i>
                            </div>
                            Additional Request
                        </h2>
                        <p class="text-gray-600 mt-3 ml-16">Any special requirements or instructions</p>
                    </div>

                    <div>
                        <textarea x-model="additionalRequest"
                                  class="enhanced-input resize-none"
                                  rows="4"
                                  maxlength="500"
                                  placeholder="Special printing requirements, custom finishing, delivery instructions..."></textarea>
                        <div class="flex justify-between items-center mt-2 text-sm text-gray-500">
                            <span>Optional but helpful for our production team</span>
                            <span><span x-text="additionalRequest.length">0</span>/500</span>
                        </div>
                    </div>
                </div>

                <!-- 9. Terms & Conditions -->
                <div class="enterprise-card p-8">
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-6">
                        <label class="flex items-start space-x-4 cursor-pointer">
                            <input type="checkbox" 
                                   x-model="tcAgreed"
                                   class="mt-1 w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                            <div class="flex-1">
                                <div class="text-sm text-gray-700 font-medium mb-1">
                                    I agree to the <a href="/terms/printing" target="_blank" class="text-blue-600 hover:underline font-semibold">terms and conditions</a>
                                </div>
                                <p class="text-xs text-gray-500">
                                    <a href="/terms/printing" target="_blank" class="hover:underline">Read our comprehensive terms for professional printing services</a>
                                </p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Smart Quote Panel will remain the same but enhanced -->
            <!-- The pricing panel we already created is good -->
                        <i class="fas fa-ruler-combined text-blue-600 mr-3"></i>
                        Precision Dimensions
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Width</label>
                                <input type="number" 
                                       x-model.debounce.250ms="widthValue" 
                                       @input="calculatePricing()"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Enter width"
                                       step="0.001"
                                       min="0.1"
                                       max="200">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Height</label>
                                <input type="number" 
                                       x-model.debounce.250ms="heightValue" 
                                       @input="calculatePricing()"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Enter height"
                                       step="0.001"
                                       min="0.1"
                                       max="200">
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Unit</label>
                                <select x-model="unit" 
                                        @change="calculatePricing()"
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="mm">Millimeters (mm)</option>
                                    <option value="cm">Centimeters (cm)</option>
                                    <option value="in">Inches (in)</option>
                                    <option value="ft">Feet (ft)</option>
                                </select>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="text-sm text-gray-600">
                                    <div>Area: <span class="font-medium" x-text="sqft.toFixed(3) + ' sqft'"></span></div>
                                    <div>Perimeter: <span class="font-medium" x-text="perimeter.toFixed(3) + ' ft'"></span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Quantity -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-2xl font-semibold mb-4 flex items-center">
                        <i class="fas fa-hashtag text-blue-600 mr-3"></i>
                        Quantity
                    </h2>
                    <div class="flex items-center space-x-4">
                        <button @click="quantity > 1 ? quantity-- : null; calculatePricing()" 
                                class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" 
                               x-model.number="quantity" 
                               @input="calculatePricing()"
                               class="w-24 text-center border border-gray-300 rounded-lg px-3 py-2"
                               min="1"
                               max="1000">
                        <button @click="quantity++; calculatePricing()" 
                                class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-plus"></i>
                        </button>
                        <span class="text-gray-600">pieces</span>
                    </div>
                </div>

                <!-- 5. Finishing Options -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-2xl font-semibold mb-4 flex items-center">
                        <i class="fas fa-magic text-blue-600 mr-3"></i>
                        Finishing Options
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($finishings as $finishing)
                        <label class="option-card cursor-pointer" 
                               :class="{ 'selected': selectedFinishingIds.includes({{ $finishing->id }}) }">
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       value="{{ $finishing->id }}"
                                       x-model="selectedFinishingIds"
                                       @change="calculatePricing()"
                                       class="mr-3 h-4 w-4 text-blue-600 border-gray-300 rounded">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <h3 class="font-semibold">{{ $finishing->name }}</h3>
                                        <span class="text-sm text-blue-600">RM{{ $finishing->price }}</span>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-1">{{ $finishing->pricing_type }}</p>
                                    @if($finishing->notes)
                                    <p class="text-xs text-gray-500 mt-1">{{ $finishing->notes }}</p>
                                    @endif
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- 6. Delivery Timeline -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-2xl font-semibold mb-4 flex items-center">
                        <i class="fas fa-shipping-fast text-blue-600 mr-3"></i>
                        Delivery Timeline
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($deliveryTiers as $tier)
                        <div class="option-card" 
                             :class="{ 'selected': selectedDeliveryTierId == {{ $tier->id }} }"
                             @click="selectDeliveryTier({{ $tier->id }})">
                            <div class="text-center">
                                <i class="{{ $tier->icon }} text-2xl text-blue-600 mb-2"></i>
                                <h3 class="font-semibold mb-1">{{ $tier->name }}</h3>
                                <div class="text-sm text-gray-600 mb-2">{{ $tier->description }}</div>
                                <div class="text-xs">
                                    @if($tier->pricing_type === 'multiplier')
                                        <span class="text-red-600">+{{ number_format(($tier->price_multiplier - 1) * 100, 0) }}%</span>
                                    @else
                                        <span class="text-red-600">+RM{{ $tier->flat_fee }}</span>
                                    @endif
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    ETA: <span x-text="getDeliveryETA({{ $tier->lead_time_hours }})"></span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- 7. Artwork Upload -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-2xl font-semibold mb-4 flex items-center">
                        <i class="fas fa-upload text-blue-600 mr-3"></i>
                        Upload Artwork
                    </h2>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-400 transition-colors"
                         x-on:drop.prevent="handleFileDrop($event)"
                         x-on:dragover.prevent
                         x-on:dragenter.prevent>
                        
                        <div x-show="!uploadProgress.uploading && !artwork">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Drop your artwork here</h3>
                            <p class="text-gray-500 mb-4">or click to browse files</p>
                            <input type="file" 
                                   @change="uploadArtwork($event)"
                                   accept=".png,.jpg,.jpeg,.pdf,.ai,.psd"
                                   class="hidden"
                                   x-ref="artworkInput">
                            <button @click="$refs.artworkInput.click()" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                                Browse Files
                            </button>
                            <p class="text-xs text-gray-500 mt-2">Supports: PNG, JPG, PDF, AI, PSD (max 200MB)</p>
                        </div>

                        <div x-show="uploadProgress.uploading" class="flex items-center justify-center">
                            <div class="loading-spinner mr-3"></div>
                            <span>Uploading...</span>
                        </div>

                        <div x-show="artwork && !uploadProgress.uploading" class="text-left">
                            <div class="flex items-center justify-between bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                    <div>
                                        <div class="font-semibold" x-text="artwork.original_name"></div>
                                        <div class="text-sm text-gray-600" x-text="artwork.size_mb + ' MB'"></div>
                                    </div>
                                </div>
                                <button @click="removeArtwork()" class="text-red-600 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 8. Additional Request -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-2xl font-semibold mb-4 flex items-center">
                        <i class="fas fa-comment-dots text-blue-600 mr-3"></i>
                        Additional Request
                    </h2>
                    <textarea x-model="additionalRequest"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              rows="4"
                              maxlength="500"
                              placeholder="Any special requirements or instructions..."></textarea>
                    <div class="text-right text-sm text-gray-500 mt-1">
                        <span x-text="additionalRequest.length"></span>/500 characters
                    </div>
                </div>

                <!-- 9. Terms & Conditions -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <label class="flex items-center">
                        <input type="checkbox" 
                               x-model="tcAgreed"
                               class="h-4 w-4 text-blue-600 border-gray-300 rounded mr-3">
                        <span class="text-sm text-gray-700">
                            I agree to the <a href="/terms/printing" target="_blank" class="text-blue-600 hover:underline">Terms & Conditions</a>
                        </span>
                    </label>
                </div>
            </div>

            <!-- Floating Smart Quote Panel -->
            <div class="xl:col-span-1">
                <div class="hidden xl:block">
                    <!-- Desktop: Traditional Sticky Panel -->
                    <div class="enterprise-card glass-effect p-8 sticky top-24 border-2 border-blue-100">
                    <!-- Header -->
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-calculator text-white text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Smart Quote</h2>
                        <p class="text-gray-600 text-sm mt-2">Real-time pricing calculation</p>
                    </div>

                    <!-- Loading State -->
                    <div x-show="pricingCalculating" class="text-center py-12">
                        <div class="loading-spinner mx-auto mb-4"></div>
                        <p class="text-gray-500 font-medium">Calculating pricing...</p>
                        <div class="mt-4 bg-blue-50 rounded-lg p-4">
                            <div class="flex items-center justify-center text-blue-600 text-sm">
                                <i class="fas fa-info-circle mr-2"></i>
                                Enterprise-grade calculations in progress
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Display -->
                    <div x-show="!pricingCalculating && pricing" class="space-y-6">
                        
                        <!-- Grand Total Display -->
                        <div class="price-display text-center mb-6">
                            <div class="text-white/80 text-sm font-medium mb-1">Total Price</div>
                            <div class="text-3xl font-bold text-white mb-2">
                                RM <span x-text="(pricing.grand_total || 0).toFixed(2)">0.00</span>
                            </div>
                            <div class="text-white/70 text-sm">
                                Including SST • <span x-text="pricing.quantity || 0">0</span> pieces
                            </div>
                        </div>

                        <!-- Quick Stats -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="bg-gray-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-blue-600" x-text="(pricing.sqft || 0).toFixed(1)">0</div>
                                <div class="text-sm text-gray-600">sq ft</div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-green-600">
                                    <span x-text="pricing.delivery && pricing.delivery.eta ? pricing.delivery.eta : '2-3 days'">2-3 days</span>
                                </div>
                                <div class="text-sm text-gray-600">delivery</div>
                            </div>
                        </div>

                        <!-- Detailed Breakdown -->
                        <div class="price-breakdown">
                            <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                                <h3 class="font-bold text-gray-900 flex items-center">
                                    <i class="fas fa-list mr-2 text-gray-500"></i>
                                    Price Breakdown
                                </h3>
                            </div>
                            
                            <div class="p-4 space-y-3">
                                <!-- Base Cost -->
                                <div class="flex justify-between items-center py-2">
                                    <div class="flex items-center">
                                        <i class="fas fa-layer-group text-blue-500 w-4 mr-3"></i>
                                        <span class="text-sm text-gray-700">Base Material</span>
                                    </div>
                                    <span class="font-semibold" x-text="'RM ' + (pricing.base_material || 0).toFixed(2)">RM 0.00</span>
                                </div>
                                
                                <!-- Technology -->
                                <div class="flex justify-between items-center py-2">
                                    <div class="flex items-center">
                                        <i class="fas fa-print text-purple-500 w-4 mr-3"></i>
                                        <span class="text-sm text-gray-700">Technology <span class="text-xs text-gray-500" x-text="'(' + (pricing.technology_multiplier || 1).toFixed(2) + 'x)'">(1.00x)</span></span>
                                    </div>
                                    <span class="font-semibold" x-text="'RM ' + ((pricing.after_technology - pricing.base_material) || 0).toFixed(2)">RM 0.00</span>
                                </div>

                                <!-- Finishings -->
                                <div x-show="pricing.finishings && pricing.finishings.length > 0">
                                    <template x-for="finishing in pricing.finishings">
                                        <div class="flex justify-between items-center py-2">
                                            <div class="flex items-center">
                                                <i class="fas fa-tools text-amber-500 w-4 mr-3"></i>
                                                <span class="text-sm text-gray-700" x-text="finishing.name">Finishing</span>
                                            </div>
                                            <span class="font-semibold" x-text="'RM ' + finishing.cost.toFixed(2)">RM 0.00</span>
                                        </div>
                                    </template>
                                </div>
                                
                                <!-- Delivery -->
                                <div class="flex justify-between items-center py-2">
                                    <div class="flex items-center">
                                        <i class="fas fa-shipping-fast text-green-500 w-4 mr-3"></i>
                                        <span class="text-sm text-gray-700">
                                            <span x-text="pricing.delivery ? pricing.delivery.tier : 'Standard'">Standard</span> Delivery
                                        </span>
                                    </div>
                                    <span class="font-semibold" x-text="'RM ' + ((pricing.delivery ? pricing.delivery.cost_added : 0) || 0).toFixed(2)">RM 0.00</span>
                                </div>
                                
                                <div class="border-t border-gray-200 pt-3 mt-3">
                                    <div class="flex justify-between items-center py-1">
                                        <span class="font-semibold text-gray-900">Subtotal</span>
                                        <span class="font-semibold" x-text="'RM ' + (pricing.subtotal || 0).toFixed(2)">RM 0.00</span>
                                    </div>
                                    <div class="flex justify-between items-center py-1">
                                        <span class="text-sm text-gray-600">SST (6%)</span>
                                        <span class="text-sm" x-text="'RM ' + (pricing.sst_amount || 0).toFixed(2)">RM 0.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>

                        <!-- Enterprise Action Buttons -->
                        <div class="space-y-4 pt-6 border-t border-gray-200">
                            <!-- Primary Actions -->
                            <div class="grid grid-cols-2 gap-3">
                                <button @click="generateQuote()" 
                                        :disabled="!canProceed()"
                                        class="bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 disabled:from-gray-400 disabled:to-gray-500 text-white py-3 px-4 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 disabled:transform-none disabled:shadow-none">
                                    <i class="fas fa-file-pdf mr-2"></i>
                                    Quote PDF
                                </button>
                                
                                <button @click="addToCart()" 
                                        :disabled="!canProceed() || !tcAgreed"
                                        class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 disabled:from-gray-400 disabled:to-gray-500 text-white py-3 px-4 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 disabled:transform-none disabled:shadow-none">
                                    <i class="fas fa-shopping-cart mr-2"></i>
                                    Add to Cart
                                </button>
                            </div>
                            
                            <!-- Secondary Actions -->
                            <div class="grid grid-cols-2 gap-3">
                                <button class="bg-white border-2 border-gray-200 hover:border-purple-300 text-gray-700 hover:text-purple-600 py-2 px-4 rounded-lg font-medium transition-all duration-300">
                                    <i class="fas fa-save mr-2"></i>
                                    Save Config
                                </button>
                                <button class="bg-white border-2 border-gray-200 hover:border-orange-300 text-gray-700 hover:text-orange-600 py-2 px-4 rounded-lg font-medium transition-all duration-300">
                                    <i class="fas fa-share mr-2"></i>
                                    Share
                                </button>
                            </div>
                            
                            <!-- Status Messages -->
                            <div x-show="!tcAgreed" class="bg-amber-50 border border-amber-200 rounded-lg p-3">
                                <div class="flex items-center text-amber-800 text-xs">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    Please agree to Terms & Conditions to proceed
                                </div>
                            </div>
                            
                            <!-- Trust Indicators -->
                            <div class="pt-4 border-t border-gray-100">
                                <div class="grid grid-cols-3 gap-2 text-center">
                                    <div class="text-xs text-gray-500">
                                        <i class="fas fa-shield-check text-green-500 block mb-1"></i>
                                        Secure
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        <i class="fas fa-certificate text-blue-500 block mb-1"></i>
                                        Certified
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        <i class="fas fa-award text-purple-500 block mb-1"></i>
                                        Premium
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Floating Smart Quote (All Screens) -->
        <div x-data="{ quoteExpanded: false, quoteVisible: false }" class="floating-quote" 
             :class="{ 'active': quoteVisible && quoteExpanded, 'collapsed': quoteVisible && !quoteExpanded }">
            
            <!-- Toggle Button -->
            <div class="floating-quote-toggle" @click="quoteVisible = true; quoteExpanded = !quoteExpanded">
                <div class="flex flex-col items-center">
                    <i class="fas fa-calculator text-lg mb-1"></i>
                    <span class="text-xs font-medium">Quote</span>
                </div>
            </div>
            
            <!-- Quote Panel -->
            <div class="p-6" x-show="quoteVisible && quoteExpanded" x-transition.opacity>
                <!-- Header -->
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calculator text-white text-sm"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">Smart Quote</h3>
                            <p class="text-xs text-gray-600">Live pricing</p>
                        </div>
                    </div>
                    <button @click="quoteExpanded = false" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <!-- Loading State -->
                <div x-show="pricingCalculating" class="text-center py-8">
                    <div class="loading-spinner mx-auto mb-2"></div>
                    <p class="text-gray-500 text-sm">Calculating...</p>
                </div>
                
                <!-- Pricing Display -->
                <div x-show="!pricingCalculating && pricing" class="quote-compact">
                    <!-- Grand Total -->
                    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg p-4 text-center mb-4">
                        <div class="text-xs opacity-75 mb-1">TOTAL PRICE</div>
                        <div class="text-xl font-bold">
                            RM <span x-text="(pricing.grand_total || 0).toFixed(2)">0.00</span>
                        </div>
                        <div class="text-xs opacity-75 mt-1">
                            <span x-text="pricing.quantity || 0">0</span> pieces • <span x-text="pricing ? pricing.sqft.toFixed(1) : '0.0'">0.0</span> sqft
                        </div>
                    </div>
                    
                    <!-- Quick Breakdown -->
                    <div class="space-y-2">
                        <div class="quote-row">
                            <span class="text-gray-600">Material</span>
                            <span class="font-medium" x-text="'RM ' + (pricing.base_material || 0).toFixed(2)">RM 0.00</span>
                        </div>
                        <div class="quote-row">
                            <span class="text-gray-600">Technology</span>
                            <span class="font-medium" x-text="'RM ' + ((pricing.after_technology - pricing.base_material) || 0).toFixed(2)">RM 0.00</span>
                        </div>
                        <div class="quote-row" x-show="pricing.finishings && pricing.finishings.length > 0">
                            <span class="text-gray-600">Finishings</span>
                            <span class="font-medium" x-text="'RM ' + (pricing.finishings?.reduce((sum, f) => sum + f.cost, 0) || 0).toFixed(2)">RM 0.00</span>
                        </div>
                        <div class="quote-row">
                            <span class="text-gray-600">Delivery</span>
                            <span class="font-medium" x-text="'RM ' + ((pricing.delivery ? pricing.delivery.cost_added : 0) || 0).toFixed(2)">RM 0.00</span>
                        </div>
                        <div class="quote-row border-t pt-2 mt-2">
                            <span class="font-medium text-gray-900">Subtotal</span>
                            <span class="font-medium" x-text="'RM ' + (pricing.subtotal || 0).toFixed(2)">RM 0.00</span>
                        </div>
                        <div class="quote-row">
                            <span class="text-gray-600 text-xs">SST (6%)</span>
                            <span class="text-xs" x-text="'RM ' + (pricing.sst_amount || 0).toFixed(2)">RM 0.00</span>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="mt-4 space-y-2">
                        <button @click="generateQuote()" 
                                :disabled="!canProceed()"
                                class="w-full bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 disabled:from-gray-400 disabled:to-gray-500 text-white py-2 px-4 rounded-lg font-medium text-sm transition-all">
                            <i class="fas fa-file-pdf mr-1"></i>
                            PDF Quote
                        </button>
                        
                        <button @click="addToCart()" 
                                :disabled="!canProceed() || !tcAgreed"
                                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 disabled:from-gray-400 disabled:to-gray-500 text-white py-2 px-4 rounded-lg font-medium text-sm transition-all">
                            <i class="fas fa-shopping-cart mr-1"></i>
                            Add to Cart
                        </button>
                    </div>
                    
                    <!-- Status -->
                    <div x-show="!tcAgreed" class="mt-3 p-2 bg-amber-50 border border-amber-200 rounded text-xs text-amber-800">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Please agree to T&C
                    </div>
                </div>
                
                <!-- Initialize Quote -->
                <div x-show="!pricingCalculating && !pricing" class="text-center py-6">
                    <i class="fas fa-calculator text-gray-400 text-2xl mb-2"></i>
                    <p class="text-gray-500 text-sm">Configure your banner to see live pricing</p>
                </div>
            </div>
            
            <!-- Collapsed State -->
            <div x-show="quoteVisible && !quoteExpanded" class="p-4 bg-blue-600 text-white rounded-r-xl">
                <div class="text-center">
                    <div class="text-lg font-bold" x-show="pricing">
                        RM <span x-text="(pricing.grand_total || 0).toFixed(0)">0</span>
                    </div>
                    <div class="text-xs opacity-75">Live Quote</div>
                </div>
            </div>
        </div>
        
        <!-- Enterprise Support Features -->
        <div class="mt-16 bg-gray-900 rounded-xl p-8 text-white">
            <div class="text-center mb-8">
                <h3 class="text-2xl font-bold mb-4">Enterprise Support & Guarantees</h3>
                <p class="text-gray-300 max-w-3xl mx-auto">Professional printing solutions backed by industry-leading warranties and 24/7 support.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-check text-white text-xl"></i>
                    </div>
                    <h4 class="font-bold mb-2">Quality Guarantee</h4>
                    <p class="text-gray-400 text-sm">100% satisfaction guaranteed or full refund. Premium materials with industry certifications.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-headset text-white text-xl"></i>
                    </div>
                    <h4 class="font-bold mb-2">24/7 Enterprise Support</h4>
                    <p class="text-gray-400 text-sm">Dedicated account managers and priority support for enterprise customers.</p>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shipping-fast text-white text-xl"></i>
                    </div>
                    <h4 class="font-bold mb-2">Express Delivery</h4>
                    <p class="text-gray-400 text-sm">Same-day and next-day delivery options available nationwide. Track orders in real-time.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Help Button -->
    <div class="floating-action" title="Need Help?">
        <i class="fas fa-headset"></i>
    </div>

    <!-- Floating Progress Indicator (Mobile) -->
    <div class="md:hidden fixed bottom-20 left-4 right-4 bg-white rounded-lg shadow-lg p-3 z-40" x-show="selectedMaterialId || selectedTechnologyId">
        <div class="flex items-center justify-between text-sm">
            <div class="flex items-center space-x-2">
                <div class="w-2 h-2 rounded-full" :class="selectedMaterialId ? 'bg-green-500' : 'bg-gray-300'"></div>
                <div class="w-2 h-2 rounded-full" :class="selectedTechnologyId ? 'bg-green-500' : 'bg-gray-300'"></div>
                <div class="w-2 h-2 rounded-full" :class="widthValue && heightValue ? 'bg-green-500' : 'bg-gray-300'"></div>
                <div class="w-2 h-2 rounded-full" :class="pricing ? 'bg-green-500' : 'bg-gray-300'"></div>
            </div>
            <div class="font-semibold text-blue-600" x-show="pricing">
                RM <span x-text="(pricing.grand_total || 0).toFixed(2)">0.00</span>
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
                
                // Computed
                pricing: null,
                pricingCalculating: false,
                sqft: 0,
                perimeter: 0,
                
                // Upload progress
                uploadProgress: {
                    uploading: false,
                    percentage: 0
                },
                
                // Debounce timer
                debounceTimer: null,

                init() {
                    // Set default selections if available
                    @if($materials->count() > 0)
                    this.selectedMaterialId = {{ $materials->first()->id }};
                    @endif
                    
                    @if($technologies->count() > 0)
                    this.selectedTechnologyId = {{ $technologies->first()->id }};
                    @endif
                    
                    @if($deliveryTiers->count() > 0)
                    this.selectedDeliveryTierId = {{ $deliveryTiers->first()->id }};
                    @endif

                    // Load saved state from localStorage
                    this.loadState();
                },

                selectMaterial(id) {
                    this.selectedMaterialId = id;
                    this.calculatePricing();
                    this.saveState();
                    // Auto-show floating quote on first interaction
                    this.showFloatingQuote();
                },

                selectTechnology(id) {
                    this.selectedTechnologyId = id;
                    this.calculatePricing();
                    this.saveState();
                },

                selectDeliveryTier(id) {
                    this.selectedDeliveryTierId = id;
                    this.calculatePricing();
                    this.saveState();
                },

                async calculatePricing() {
                    if (!this.canCalculate()) return;

                    this.pricingCalculating = true;
                    
                    try {
                        const response = await fetch('/api/banner/calculate-pricing', {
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
                                finishing_ids: this.selectedFinishingIds
                            })
                        });

                        const data = await response.json();
                        
                        if (data.success) {
                            this.pricing = data.pricing;
                            this.sqft = data.pricing.sqft || 0;
                            this.perimeter = data.pricing.perimeter_ft || 0;
                        }
                    } catch (error) {
                        console.error('Error calculating pricing:', error);
                    }
                    
                    this.pricingCalculating = false;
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

                getDeliveryETA(hours) {
                    const date = new Date();
                    date.setHours(date.getHours() + hours);
                    return date.toLocaleDateString('en-US', { 
                        month: 'short', 
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                },

                async uploadArtwork(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    this.uploadProgress.uploading = true;

                    const formData = new FormData();
                    formData.append('artwork', file);

                    try {
                        const response = await fetch('/api/banner/upload-artwork', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: formData
                        });

                        const data = await response.json();
                        
                        if (data.success) {
                            this.artwork = data.artwork;
                        } else {
                            alert('Error uploading artwork: ' + (data.message || 'Unknown error'));
                        }
                    } catch (error) {
                        console.error('Error uploading artwork:', error);
                        alert('Error uploading artwork');
                    }

                    this.uploadProgress.uploading = false;
                },

                handleFileDrop(event) {
                    const files = event.dataTransfer.files;
                    if (files.length > 0) {
                        this.uploadArtwork({ target: { files: files } });
                    }
                },

                removeArtwork() {
                    this.artwork = null;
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
                            // Optionally redirect or clear form
                        } else {
                            alert('Error adding to cart: ' + data.message);
                        }
                    } catch (error) {
                        console.error('Error adding to cart:', error);
                        alert('Error adding to cart');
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
                            // Open the quote in a new window
                            window.open(data.quote_url, '_blank');
                        } else {
                            alert('Error generating quote: ' + data.message);
                        }
                    } catch (error) {
                        console.error('Error generating quote:', error);
                        alert('Error generating quote');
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
                        
                        // Recalculate pricing after loading state
                        this.$nextTick(() => {
                            this.calculatePricing();
                        });
                    }
                },

                // Enhanced debounced calculation
                debouncedCalculatePricing() {
                    clearTimeout(this.debounceTimer);
                    this.debounceTimer = setTimeout(() => {
                        this.calculatePricing();
                    }, 250);
                },

                // Computed properties
                get dimensionsValid() {
                    return this.widthValue && this.heightValue && parseFloat(this.widthValue) > 0 && parseFloat(this.heightValue) > 0;
                },

                // File handling methods
                handleFileSelect(event) {
                    const files = event.target.files;
                    if (files.length > 0) {
                        this.uploadArtwork(event);
                    }
                },

                handleDrop(event) {
                    const files = event.dataTransfer.files;
                    if (files.length > 0) {
                        // Create a fake event object
                        const fakeEvent = { target: { files: files } };
                        this.uploadArtwork(fakeEvent);
                    }
                },

                // Floating quote methods
                showFloatingQuote() {
                    // Show floating quote after user starts configuring
                    setTimeout(() => {
                        const floatingQuote = document.querySelector('[x-data*="quoteExpanded"]');
                        if (floatingQuote && floatingQuote.__x) {
                            floatingQuote.__x.$data.quoteVisible = true;
                            // Auto-expand if user hasn't interacted with it
                            setTimeout(() => {
                                if (!floatingQuote.__x.$data.quoteExpanded) {
                                    floatingQuote.__x.$data.quoteExpanded = true;
                                }
                            }, 1000);
                        }
                    }, 500);
                }
            }
        }
    </script>
</body>
</html>