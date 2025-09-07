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
        
        /* Enterprise Theme */
        .hero-gradient {
            background: linear-gradient(135deg, #1e293b 0%, #334155 25%, #475569 50%, #64748b 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero-gradient::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%239C92AC' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
        }
        
        /* Card System */
        .enterprise-card {
            @apply bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300;
            background: rgba(255, 255, 255, 0.98);
        }
        
        .option-card {
            @apply border-2 border-gray-200 rounded-xl p-6 cursor-pointer transition-all duration-300 relative overflow-hidden bg-white hover:border-blue-300 hover:shadow-md;
        }
        
        .option-card.selected {
            @apply border-blue-500 shadow-lg bg-blue-50;
        }
        
        .option-card.selected::after {
            content: '✓';
            @apply absolute top-3 right-3 w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm font-bold;
        }
        
        /* Progress Steps */
        .step-indicator {
            @apply w-12 h-12 rounded-full border-2 flex items-center justify-center font-bold transition-all duration-300;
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
        
        /* Floating Quote */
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
        
        .floating-quote-toggle {
            @apply absolute left-0 top-1/2 -translate-y-1/2 -translate-x-full bg-blue-600 text-white p-3 rounded-l-lg shadow-lg cursor-pointer hover:bg-blue-700 transition-colors;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .floating-quote {
                @apply w-72 right-2;
            }
        }
        
        /* Utilities */
        .loading-spinner {
            border: 3px solid #e5e7eb;
            border-top: 3px solid #3b82f6;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .enhanced-input {
            @apply w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200;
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

        <!-- Configuration Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            
            <!-- Left Column: Configuration -->
            <div class="xl:col-span-2 space-y-8">
                
                <!-- 1. Material Selection -->
                <div class="enterprise-card p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-layer-group text-white"></i>
                        </div>
                        Premium Materials
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($materials as $material)
                        <div class="option-card" 
                             :class="{ 'selected': selectedMaterialId == {{ $material->id }} }"
                             @click="selectMaterial({{ $material->id }})">
                            <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $material->name }}</h3>
                            <p class="text-sm text-gray-600 mb-4">Professional Grade Material</p>
                            
                            @if($material->gsm)
                            <div class="flex items-center mb-2">
                                <i class="fas fa-weight text-blue-500 text-xs mr-2"></i>
                                <span class="text-sm text-gray-700">{{ $material->gsm }} GSM</span>
                            </div>
                            @endif
                            
                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <span class="text-blue-600 font-bold">{{ $material->price_multiplier }}x</span>
                                @if($material->is_premium)
                                <span class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-white text-xs px-2 py-1 rounded-full font-medium">Premium</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- 2. Technology Selection -->
                <div class="enterprise-card p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-print text-white"></i>
                        </div>
                        Printing Technology
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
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

                <!-- 3. Dimensions -->
                <div class="enterprise-card p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-ruler-combined text-white"></i>
                        </div>
                        Dimensions
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Width</label>
                            <input x-model="widthValue" @input="debouncedCalculatePricing()" 
                                   type="number" step="0.1" min="0.1" max="200"
                                   class="enhanced-input" placeholder="Enter width">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Height</label>
                            <input x-model="heightValue" @input="debouncedCalculatePricing()"
                                   type="number" step="0.1" min="0.1" max="200"
                                   class="enhanced-input" placeholder="Enter height">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Unit</label>
                            <select x-model="unit" @change="calculatePricing()" class="enhanced-input">
                                <option value="ft">Feet (ft)</option>
                                <option value="in">Inches (in)</option>
                                <option value="cm">Centimeters (cm)</option>
                                <option value="mm">Millimeters (mm)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                            <input x-model="quantity" @input="debouncedCalculatePricing()"
                                   type="number" min="1" max="1000"
                                   class="enhanced-input" placeholder="1">
                        </div>
                    </div>
                    
                    <!-- Area Display -->
                    <div class="mt-6 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg p-4 text-white text-center" x-show="pricing">
                        <div class="text-sm opacity-75 mb-1">TOTAL AREA</div>
                        <div class="text-2xl font-bold">
                            <span x-text="pricing ? pricing.sqft.toFixed(2) : '0.00'">0.00</span> sq ft
                        </div>
                    </div>
                </div>

                <!-- 4. Additional Options -->
                <div class="enterprise-card p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-tools text-white"></i>
                        </div>
                        Additional Options
                    </h2>
                    
                    <!-- Finishing Options -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-900 mb-4">Finishing Options</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($finishings as $finishing)
                            <label class="option-card cursor-pointer">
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
                        </div>
                    </div>
                    
                    <!-- Delivery Options -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-900 mb-4">Delivery Timeline</h3>
                        <div class="space-y-3">
                            @foreach($deliveryTiers as $tier)
                            <label class="flex items-center justify-between p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-300 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 transition-all">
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
                    
                    <!-- Artwork Upload -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-900 mb-4">Upload Artwork</h3>
                        <div @click="$refs.artworkInput.click()" 
                             @dragover.prevent @drop.prevent="handleDrop($event)"
                             class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-400 transition-colors cursor-pointer">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                            <h4 class="text-lg font-semibold text-gray-700 mb-2">Drop your artwork here</h4>
                            <p class="text-gray-500 mb-4">or click to browse files</p>
                            <input x-ref="artworkInput" @change="handleFileSelect($event)" type="file" 
                                   multiple accept=".ai,.psd,.pdf,.jpg,.jpeg,.png,.eps,.svg" class="hidden">
                            <p class="text-xs text-gray-500">Supports: PNG, JPG, PDF, AI, PSD (max 200MB)</p>
                        </div>
                        
                        <!-- Uploaded Files -->
                        <div x-show="artwork" class="mt-4 bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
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
                    
                    <!-- Additional Request -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-900 mb-4">Additional Request</h3>
                        <textarea x-model="additionalRequest"
                                  class="enhanced-input resize-none"
                                  rows="3"
                                  maxlength="500"
                                  placeholder="Any special requirements or instructions..."></textarea>
                        <div class="text-right text-sm text-gray-500 mt-1">
                            <span x-text="additionalRequest.length">0</span>/500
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

            <!-- Right Column: Quote Panel (Desktop) -->
            <div class="xl:col-span-1">
                <div class="enterprise-card p-6 sticky top-24">
                    <div class="text-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-calculator text-white text-lg"></i>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">Smart Quote</h2>
                        <p class="text-gray-600 text-sm">Real-time pricing</p>
                    </div>

                    <!-- Loading State -->
                    <div x-show="pricingCalculating" class="text-center py-8">
                        <div class="loading-spinner mx-auto mb-4"></div>
                        <p class="text-gray-500">Calculating pricing...</p>
                    </div>

                    <!-- Pricing Display -->
                    <div x-show="!pricingCalculating && pricing">
                        <!-- Total Price -->
                        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg p-6 text-white text-center mb-6">
                            <div class="text-sm opacity-75 mb-1">TOTAL PRICE</div>
                            <div class="text-3xl font-bold mb-1">
                                RM <span x-text="(pricing.grand_total || 0).toFixed(2)">0.00</span>
                            </div>
                            <div class="text-sm opacity-75">
                                <span x-text="pricing.quantity || 0">0</span> pieces • <span x-text="pricing ? pricing.sqft.toFixed(1) : '0.0'">0.0</span> sqft
                            </div>
                        </div>

                        <!-- Price Breakdown -->
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Base Material</span>
                                <span class="font-medium" x-text="'RM ' + (pricing.base_material || 0).toFixed(2)">RM 0.00</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Technology</span>
                                <span class="font-medium" x-text="'RM ' + ((pricing.after_technology - pricing.base_material) || 0).toFixed(2)">RM 0.00</span>
                            </div>
                            <div class="flex justify-between" x-show="pricing.finishings && pricing.finishings.length > 0">
                                <span class="text-gray-600">Finishings</span>
                                <span class="font-medium" x-text="'RM ' + (pricing.finishings?.reduce((sum, f) => sum + f.cost, 0) || 0).toFixed(2)">RM 0.00</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Delivery</span>
                                <span class="font-medium" x-text="'RM ' + ((pricing.delivery ? pricing.delivery.cost_added : 0) || 0).toFixed(2)">RM 0.00</span>
                            </div>
                            <div class="border-t pt-3">
                                <div class="flex justify-between">
                                    <span class="font-semibold text-gray-900">Subtotal</span>
                                    <span class="font-semibold" x-text="'RM ' + (pricing.subtotal || 0).toFixed(2)">RM 0.00</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">SST (6%)</span>
                                    <span x-text="'RM ' + (pricing.sst_amount || 0).toFixed(2)">RM 0.00</span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="space-y-3">
                            <button @click="generateQuote()" 
                                    :disabled="!canProceed()"
                                    class="w-full bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 disabled:from-gray-400 disabled:to-gray-500 text-white py-3 px-4 rounded-lg font-semibold transition-all">
                                <i class="fas fa-file-pdf mr-2"></i>
                                Generate PDF Quote
                            </button>
                            
                            <button @click="addToCart()" 
                                    :disabled="!canProceed() || !tcAgreed"
                                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 disabled:from-gray-400 disabled:to-gray-500 text-white py-3 px-4 rounded-lg font-semibold transition-all">
                                <i class="fas fa-shopping-cart mr-2"></i>
                                Add to Cart
                            </button>
                        </div>
                        
                        <!-- Status Message -->
                        <div x-show="!tcAgreed" class="mt-4 bg-amber-50 border border-amber-200 rounded-lg p-3">
                            <div class="flex items-center text-amber-800 text-xs">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Please agree to Terms & Conditions
                            </div>
                        </div>
                    </div>
                    
                    <!-- Empty State -->
                    <div x-show="!pricingCalculating && !pricing" class="text-center py-8">
                        <i class="fas fa-calculator text-gray-400 text-3xl mb-4"></i>
                        <p class="text-gray-500">Configure your banner to see live pricing</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Floating Quote (Mobile) -->
        <div x-data="{ quoteExpanded: false, quoteVisible: false }" class="floating-quote xl:hidden" 
             :class="{ 'active': quoteVisible && quoteExpanded, 'collapsed': quoteVisible && !quoteExpanded }">
            
            <!-- Toggle Button -->
            <div class="floating-quote-toggle" @click="quoteVisible = true; quoteExpanded = !quoteExpanded">
                <div class="flex flex-col items-center">
                    <i class="fas fa-calculator text-lg mb-1"></i>
                    <span class="text-xs font-medium">Quote</span>
                </div>
            </div>
            
            <!-- Quote Content -->
            <div class="p-4" x-show="quoteVisible && quoteExpanded" x-transition.opacity>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-gray-900">Smart Quote</h3>
                    <button @click="quoteExpanded = false" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <!-- Mobile Quote Content -->
                <div x-show="pricing" class="space-y-4">
                    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg p-4 text-center">
                        <div class="text-sm opacity-75 mb-1">TOTAL</div>
                        <div class="text-xl font-bold">
                            RM <span x-text="(pricing.grand_total || 0).toFixed(2)">0.00</span>
                        </div>
                    </div>
                    
                    <button @click="generateQuote()" :disabled="!canProceed()" 
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 px-4 rounded-lg font-medium">
                        <i class="fas fa-file-pdf mr-2"></i>PDF Quote
                    </button>
                    
                    <button @click="addToCart()" :disabled="!canProceed() || !tcAgreed" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg font-medium">
                        <i class="fas fa-shopping-cart mr-2"></i>Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Collapsed State -->
            <div x-show="quoteVisible && !quoteExpanded" class="p-3 bg-blue-600 text-white rounded-r-lg">
                <div class="text-center">
                    <div class="font-bold" x-show="pricing">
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
                
                // Computed
                pricing: null,
                pricingCalculating: false,
                debounceTimer: null,

                init() {
                    // Set defaults
                    @if($materials->count() > 0)
                    this.selectedMaterialId = {{ $materials->first()->id }};
                    @endif
                    
                    @if($technologies->count() > 0)
                    this.selectedTechnologyId = {{ $technologies->first()->id }};
                    @endif
                    
                    @if($deliveryTiers->count() > 0)
                    this.selectedDeliveryTierId = {{ $deliveryTiers->first()->id }};
                    @endif

                    this.loadState();
                },

                selectMaterial(id) {
                    this.selectedMaterialId = id;
                    this.calculatePricing();
                    this.saveState();
                    this.showFloatingQuote();
                },

                selectTechnology(id) {
                    this.selectedTechnologyId = id;
                    this.calculatePricing();
                    this.saveState();
                },

                debouncedCalculatePricing() {
                    clearTimeout(this.debounceTimer);
                    this.debounceTimer = setTimeout(() => {
                        this.calculatePricing();
                    }, 250);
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

                handleFileSelect(event) {
                    const files = event.target.files;
                    if (files.length > 0) {
                        this.uploadArtwork(event);
                    }
                },

                handleDrop(event) {
                    const files = event.dataTransfer.files;
                    if (files.length > 0) {
                        const fakeEvent = { target: { files: files } };
                        this.uploadArtwork(fakeEvent);
                    }
                },

                async uploadArtwork(event) {
                    const file = event.target.files[0];
                    if (!file) return;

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
                },

                removeArtwork() {
                    this.artwork = null;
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
                    setTimeout(() => {
                        const floatingQuote = document.querySelector('[x-data*="quoteExpanded"]');
                        if (floatingQuote && floatingQuote.__x) {
                            floatingQuote.__x.$data.quoteVisible = true;
                        }
                    }, 500);
                }
            }
        }
    </script>
</body>
</html>