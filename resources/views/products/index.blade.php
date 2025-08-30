<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Products - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        .premium-gradient { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 25%, #e94560 75%, #ff6b6b 100%); }
        .card-hover { 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
            border: 1px solid rgba(0,0,0,0.05);
        }
        .card-hover:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 25px 50px rgba(233, 69, 96, 0.15); 
            border-color: rgba(233, 69, 96, 0.2);
        }
        .premium-card {
            background: linear-gradient(145deg, #ffffff, #f8fafc);
        }
        .text-gradient {
            background: linear-gradient(135deg, #e94560, #ff6b6b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .pricing-highlight {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        .btn-primary {
            background: linear-gradient(135deg, #e94560, #ff6b6b);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(233, 69, 96, 0.3);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="flex items-center space-x-3">
                        <i class="fas fa-print text-2xl text-purple-600"></i>
                        <span class="text-xl font-bold text-gray-900">PrintBanner</span>
                    </a>
                </div>
                
                <div class="flex items-center space-x-6">
                    <a href="/products" class="text-purple-600 hover:text-purple-700 font-medium">
                        <i class="fas fa-shopping-bag mr-2"></i>Products
                    </a>
                    @auth
                        <a href="{{ route('dashboard.index') }}" class="text-gray-600 hover:text-gray-700">
                            <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-700">Login</a>
                        <a href="{{ route('register') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">Get Started</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">
                Premium <span class="text-gradient">Print Solutions</span>
            </h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Professional-grade printing services with lightning-fast delivery and unmatched quality
            </p>
            <div class="flex justify-center items-center mt-6 space-x-6">
                <div class="flex items-center text-green-600">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span class="font-medium">Same Day Available</span>
                </div>
                <div class="flex items-center text-blue-600">
                    <i class="fas fa-shield-alt mr-2"></i>
                    <span class="font-medium">Quality Guaranteed</span>
                </div>
                <div class="flex items-center text-purple-600">
                    <i class="fas fa-star mr-2"></i>
                    <span class="font-medium">Premium Materials</span>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                    <select class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-purple-500 focus:border-purple-500">
                        <option>All Categories</option>
                        <option>Banners</option>
                        <option>Posters</option>
                        <option>Stickers</option>
                        <option>Vehicle Wraps</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Material</label>
                    <select class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-purple-500 focus:border-purple-500">
                        <option>All Materials</option>
                        <option>Vinyl</option>
                        <option>PVC</option>
                        <option>Canvas</option>
                        <option>Fabric</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Size Range</label>
                    <select class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-purple-500 focus:border-purple-500">
                        <option>All Sizes</option>
                        <option>Small (up to 1m)</option>
                        <option>Medium (1-3m)</option>
                        <option>Large (3m+)</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($products as $product)
            <div class="premium-card rounded-2xl overflow-hidden card-hover relative">
                <!-- Premium Badge -->
                @if($product->active)
                <div class="absolute top-4 left-4 z-10">
                    <span class="bg-gradient-to-r from-green-500 to-emerald-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg">
                        <i class="fas fa-check mr-1"></i>AVAILABLE
                    </span>
                </div>
                @endif
                
                <!-- Product Image -->
                <div class="h-56 bg-gradient-to-br from-red-100 via-pink-100 to-purple-100 flex items-center justify-center relative overflow-hidden">
                    @if($product->image)
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="text-center">
                            <i class="fas fa-print text-6xl text-gray-400 mb-2"></i>
                            <div class="text-sm font-medium text-gray-500">{{ ucfirst($product->type) }}</div>
                        </div>
                    @endif
                    <!-- Hover overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
                
                <!-- Product Info -->
                <div class="p-6">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="text-xl font-bold text-gray-900 flex-1">{{ $product->name }}</h3>
                        <div class="text-right ml-2">
                            <div class="text-xs text-gray-500">From</div>
                            <div class="text-lg font-black text-gradient">RM{{ number_format($product->base_price_per_sqft, 2) }}</div>
                            <div class="text-xs text-gray-500">per sqft</div>
                        </div>
                    </div>
                    
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2 leading-relaxed">{{ $product->description ?: 'Professional ' . $product->type . ' printing with premium materials and fast delivery.' }}</p>
                    
                    <!-- Features -->
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                            {{ ucfirst($product->type) }}
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                            <i class="fas fa-shipping-fast mr-1"></i>Fast Print
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                            <i class="fas fa-award mr-1"></i>Premium
                        </span>
                    </div>
                    
                    <!-- Quick Specs -->
                    <div class="bg-gray-50 rounded-xl p-4 mb-4">
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="flex items-center">
                                <i class="fas fa-ruler text-gray-400 mr-2"></i>
                                <span class="text-gray-600">Custom Sizes</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-palette text-gray-400 mr-2"></i>
                                <span class="text-gray-600">Full Color</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-clock text-gray-400 mr-2"></i>
                                <span class="text-gray-600">24-48hr</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-shield-check text-gray-400 mr-2"></i>
                                <span class="text-gray-600">Guaranteed</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="space-y-3">
                        <a href="{{ route('products.show', $product) }}" class="block w-full btn-primary text-white text-center py-3 px-6 rounded-xl font-bold text-sm">
                            <i class="fas fa-calculator mr-2"></i>GET INSTANT QUOTE
                        </a>
                        <button onclick="showProductDetails('{{ $product->id }}')" class="w-full border-2 border-gray-200 hover:border-red-300 hover:bg-red-50 text-gray-700 hover:text-red-600 text-center py-2 px-4 rounded-xl font-medium text-sm transition-all">
                            <i class="fas fa-info-circle mr-2"></i>View Details
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <i class="fas fa-shopping-bag text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No products found</h3>
                <p class="text-gray-600">Try adjusting your filters or check back later.</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
        <div class="mt-8 flex justify-center">
            {{ $products->links() }}
        </div>
        @endif
    </div>

    <!-- Popular Materials Section -->
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Popular Materials</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Choose from our premium selection of materials for your printing needs</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center p-6 border border-gray-200 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-layer-group text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Vinyl</h3>
                    <p class="text-sm text-gray-600">Durable outdoor material, 3-5 years lifespan</p>
                </div>
                
                <div class="text-center p-6 border border-gray-200 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-alt text-2xl text-green-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">PVC</h3>
                    <p class="text-sm text-gray-600">Rigid board for professional signage</p>
                </div>
                
                <div class="text-center p-6 border border-gray-200 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-paint-brush text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Canvas</h3>
                    <p class="text-sm text-gray-600">Premium material for art and displays</p>
                </div>
                
                <div class="text-center p-6 border border-gray-200 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="bg-orange-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-wind text-2xl text-orange-600"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Mesh</h3>
                    <p class="text-sm text-gray-600">Perforated vinyl for windy conditions</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 py-16">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-white mb-4">Need Custom Solutions?</h2>
            <p class="text-xl text-purple-100 mb-8">Our experts are ready to help you with custom printing projects and bulk orders</p>
            <div class="space-y-4 sm:space-y-0 sm:space-x-4 sm:flex sm:justify-center">
                <a href="#" class="inline-flex items-center px-6 py-3 border-2 border-white text-white hover:bg-white hover:text-purple-600 rounded-lg transition-colors">
                    <i class="fas fa-phone mr-2"></i>Call Us: +60 12-345-6789
                </a>
                <a href="#" class="inline-flex items-center px-6 py-3 bg-white text-purple-600 hover:bg-gray-100 rounded-lg transition-colors">
                    <i class="fab fa-whatsapp mr-2"></i>WhatsApp Quote
                </a>
            </div>
        </div>
    </div>
</body>
</html>