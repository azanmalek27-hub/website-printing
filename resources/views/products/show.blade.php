<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product->name }} - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        .glass { backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.7); }
        .size-input { transition: all 0.3s ease; }
        .size-input:focus { transform: scale(1.02); }
        .price-card { animation: slideIn 0.5s ease-out; }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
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
                    <a href="/products" class="text-gray-600 hover:text-gray-700">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Products
                    </a>
                    @auth
                        <a href="{{ route('dashboard.index') }}" class="text-gray-600 hover:text-gray-700">
                            <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-700">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Product Info -->
            <div>
                <!-- Product Image -->
                <div class="bg-gradient-to-br from-purple-100 to-blue-100 rounded-lg h-96 flex items-center justify-center mb-6">
                    @if($product->image)
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-lg">
                    @else
                        <i class="fas fa-image text-8xl text-purple-300"></i>
                    @endif
                </div>

                <!-- Product Details -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                    <p class="text-gray-600 mb-6">{{ $product->description }}</p>

                    <!-- Features -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">Specifications</h3>
                            <ul class="space-y-1 text-sm text-gray-600">
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Category: {{ ucfirst($product->category) }}</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Max Width: {{ $product->max_width ?? 'Unlimited' }}</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Resolution: Up to 1440 DPI</li>
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Color: Full CMYK + Spot Colors</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">Features</h3>
                            <ul class="space-y-1 text-sm text-gray-600">
                                @if($product->waterproof)
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Waterproof</li>
                                @endif
                                @if($product->uv_resistant)
                                <li><i class="fas fa-check text-green-500 mr-2"></i>UV Resistant</li>
                                @endif
                                @if($product->fade_resistant)
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Fade Resistant</li>
                                @endif
                                @if($product->rush_available)
                                <li><i class="fas fa-check text-green-500 mr-2"></i>Rush Service Available</li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    <!-- Materials -->
                    <div class="border-t border-gray-200 pt-4">
                        <h3 class="font-semibold text-gray-900 mb-3">Available Materials</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                            @foreach($materials as $key => $material)
                            <div class="text-center p-3 border border-gray-200 rounded-lg hover:border-purple-500 transition-colors cursor-pointer material-option" data-material="{{ $key }}">
                                <div class="font-medium text-sm">{{ $material['name'] }}</div>
                                <div class="text-xs text-gray-500">{{ $material['durability'] }}</div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing Calculator -->
            <div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-calculator text-purple-600 mr-2"></i>Get Your Quote
                    </h2>

                    <form id="pricing-form" class="space-y-6">
                        @csrf
                        <!-- Size Calculator -->
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h3 class="font-semibold text-gray-900 mb-4">
                                <i class="fas fa-ruler-combined text-purple-600 mr-2"></i>Size Calculator
                            </h3>
                            
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Width</label>
                                    <input type="number" name="width" id="width" step="0.01" min="0.1" required 
                                           class="size-input w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Height</label>
                                    <input type="number" name="height" id="height" step="0.01" min="0.1" required 
                                           class="size-input w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                                <select name="unit" id="unit" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-purple-500 focus:border-purple-500">
                                    <option value="cm">Centimeters (cm)</option>
                                    <option value="mm">Millimeters (mm)</option>
                                    <option value="inch">Inches</option>
                                    <option value="ft">Feet</option>
                                    <option value="m">Meters</option>
                                </select>
                            </div>

                            <!-- Size Display -->
                            <div id="size-display" class="bg-white p-3 rounded border text-center text-sm text-gray-600">
                                <div id="area-display">Enter dimensions to see area</div>
                            </div>

                            <!-- Quick Size Presets -->
                            <div class="mt-3">
                                <label class="block text-xs text-gray-500 mb-2">Quick Presets (cm):</label>
                                <div class="flex flex-wrap gap-1">
                                    <button type="button" class="preset-btn px-2 py-1 text-xs border border-gray-300 rounded hover:border-purple-500" data-width="30" data-height="20">30x20</button>
                                    <button type="button" class="preset-btn px-2 py-1 text-xs border border-gray-300 rounded hover:border-purple-500" data-width="50" data-height="70">50x70</button>
                                    <button type="button" class="preset-btn px-2 py-1 text-xs border border-gray-300 rounded hover:border-purple-500" data-width="100" data-height="70">100x70</button>
                                    <button type="button" class="preset-btn px-2 py-1 text-xs border border-gray-300 rounded hover:border-purple-500" data-width="150" data-height="100">150x100</button>
                                </div>
                            </div>
                        </div>

                        <!-- Material Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Material</label>
                            <select name="material" id="material" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-purple-500 focus:border-purple-500">
                                @foreach($materials as $key => $material)
                                <option value="{{ $key }}" {{ $key === 'vinyl' ? 'selected' : '' }}>
                                    {{ $material['name'] }} - {{ $material['durability'] }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Quantity -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                            <input type="number" name="quantity" id="quantity" min="1" value="1" required 
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-purple-500 focus:border-purple-500">
                        </div>

                        <!-- Options -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Add-ons</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="lamination" id="lamination" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                                    <span class="ml-2 text-sm text-gray-700">Add Lamination (+RM8.00/m²)</span>
                                </label>
                                @if($product->rush_available)
                                <label class="flex items-center">
                                    <input type="checkbox" name="rush_service" id="rush_service" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                                    <span class="ml-2 text-sm text-gray-700">Rush Service (+RM50.00)</span>
                                </label>
                                @endif
                            </div>
                        </div>

                        <!-- Calculate Button -->
                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-lg font-semibold transition-colors">
                            <i class="fas fa-calculator mr-2"></i>Calculate Price
                        </button>
                    </form>

                    <!-- Price Display -->
                    <div id="price-results" class="hidden mt-6 price-card">
                        <!-- Results will be populated here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // CSRF Token for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Size calculator functions
        function updateAreaDisplay() {
            const width = parseFloat(document.getElementById('width').value) || 0;
            const height = parseFloat(document.getElementById('height').value) || 0;
            const unit = document.getElementById('unit').value;
            
            if (width > 0 && height > 0) {
                fetch('/api/convert-size', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        value: width * height,
                        from_unit: unit,
                        to_unit: 'm'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    const areaSqm = data.converted_value;
                    let displayText;
                    
                    if (areaSqm < 1) {
                        displayText = `${Math.round(areaSqm * 10000)} cm² (${areaSqm.toFixed(4)} m²)`;
                    } else {
                        displayText = `${areaSqm.toFixed(2)} m²`;
                    }
                    
                    document.getElementById('area-display').textContent = `${width} × ${height} ${unit} = ${displayText}`;
                });
            } else {
                document.getElementById('area-display').textContent = 'Enter dimensions to see area';
            }
        }

        // Quick preset buttons
        document.querySelectorAll('.preset-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('width').value = this.dataset.width;
                document.getElementById('height').value = this.dataset.height;
                document.getElementById('unit').value = 'cm';
                updateAreaDisplay();
            });
        });

        // Update area display when inputs change
        ['width', 'height', 'unit'].forEach(id => {
            document.getElementById(id).addEventListener('input', updateAreaDisplay);
        });

        // Material selection visual feedback
        document.querySelectorAll('.material-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.material-option').forEach(opt => {
                    opt.classList.remove('border-purple-500', 'bg-purple-50');
                });
                this.classList.add('border-purple-500', 'bg-purple-50');
                document.getElementById('material').value = this.dataset.material;
            });
        });

        // Pricing form submission
        document.getElementById('pricing-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            
            // Add checkbox values
            data.lamination = document.getElementById('lamination').checked;
            
            fetch(`/products/{{ $product->id }}/calculate`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayPricing(data.pricing, data.delivery);
                } else {
                    alert('Error calculating price. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error calculating price. Please try again.');
            });
        });

        function displayPricing(pricing, delivery) {
            const resultsDiv = document.getElementById('price-results');
            
            resultsDiv.innerHTML = `
                <div class="bg-gradient-to-r from-purple-50 to-blue-50 p-4 rounded-lg border border-purple-200">
                    <h3 class="font-bold text-lg text-gray-900 mb-3">
                        <i class="fas fa-receipt text-purple-600 mr-2"></i>Price Quote
                    </h3>
                    
                    <!-- Size Info -->
                    <div class="bg-white p-3 rounded mb-3 text-sm">
                        <div class="flex justify-between">
                            <span>Size:</span>
                            <span class="font-medium">${pricing.dimensions.width} × ${pricing.dimensions.height} ${pricing.dimensions.unit}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Area:</span>
                            <span class="font-medium">${pricing.dimensions.area_display}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Material:</span>
                            <span class="font-medium">${pricing.options.material}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Quantity:</span>
                            <span class="font-medium">${pricing.options.quantity}</span>
                        </div>
                    </div>

                    <!-- Price Breakdown -->
                    <div class="space-y-2 text-sm mb-4">
                        <div class="flex justify-between">
                            <span>Material Cost:</span>
                            <span>RM${pricing.pricing.material_cost.toFixed(2)}</span>
                        </div>
                        ${pricing.pricing.lamination_cost > 0 ? `
                        <div class="flex justify-between">
                            <span>Lamination:</span>
                            <span>RM${pricing.pricing.lamination_cost.toFixed(2)}</span>
                        </div>` : ''}
                        <div class="flex justify-between">
                            <span>Setup Fee:</span>
                            <span>RM${pricing.pricing.setup_fee.toFixed(2)}</span>
                        </div>
                        ${pricing.pricing.quantity_discount_percent > 0 ? `
                        <div class="flex justify-between text-green-600">
                            <span>Quantity Discount (-${pricing.pricing.quantity_discount_percent}%):</span>
                            <span>Applied</span>
                        </div>` : ''}
                        <div class="border-t border-gray-200 pt-2 flex justify-between font-medium">
                            <span>Subtotal:</span>
                            <span>RM${pricing.pricing.subtotal.toFixed(2)}</span>
                        </div>
                        ${pricing.pricing.tier_discount_amount > 0 ? `
                        <div class="flex justify-between text-purple-600">
                            <span>Member Discount (-${pricing.pricing.tier_discount_percent}%):</span>
                            <span>-RM${pricing.pricing.tier_discount_amount.toFixed(2)}</span>
                        </div>` : ''}
                        <div class="flex justify-between">
                            <span>SST (6%):</span>
                            <span>RM${pricing.pricing.tax_amount.toFixed(2)}</span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="bg-purple-600 text-white p-4 rounded-lg mb-4">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold">Total:</span>
                            <span class="text-2xl font-bold">RM${pricing.pricing.final_total.toFixed(2)}</span>
                        </div>
                    </div>

                    <!-- Delivery Options -->
                    <div class="bg-white p-3 rounded border mb-4">
                        <h4 class="font-semibold mb-2">Delivery Options:</h4>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span>Standard (${delivery.standard_delivery.days} days):</span>
                                <span class="font-medium">${delivery.standard_delivery.date}</span>
                            </div>
                            ${delivery.rush_delivery.additional_cost > 0 ? `
                            <div class="flex justify-between">
                                <span>Rush (${delivery.rush_delivery.days} days):</span>
                                <span class="font-medium">${delivery.rush_delivery.date} (+RM${delivery.rush_delivery.additional_cost})</span>
                            </div>` : ''}
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-2">
                        <button onclick="proceedToOrder()" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-lg font-semibold transition-colors">
                            <i class="fas fa-shopping-cart mr-2"></i>Proceed to Order
                        </button>
                        <button onclick="saveQuote()" class="w-full border border-purple-600 text-purple-600 hover:bg-purple-50 py-2 px-4 rounded-lg transition-colors">
                            <i class="fas fa-save mr-2"></i>Save Quote
                        </button>
                        <button onclick="window.print()" class="w-full border border-gray-300 text-gray-700 hover:bg-gray-50 py-2 px-4 rounded-lg transition-colors">
                            <i class="fas fa-print mr-2"></i>Print Quote
                        </button>
                    </div>
                </div>
            `;
            
            resultsDiv.classList.remove('hidden');
            resultsDiv.scrollIntoView({ behavior: 'smooth' });
        }

        function proceedToOrder() {
            @auth
                // Show order form with current quote
                showOrderForm();
            @else
                if (confirm('You need to login to place an order. Would you like to login now?')) {
                    window.location.href = '/login';
                }
            @endauth
        }

        function showOrderForm() {
            const resultsDiv = document.getElementById('price-results');
            
            // Get current form values
            const formData = new FormData(document.getElementById('pricing-form'));
            const data = Object.fromEntries(formData.entries());
            data.lamination = document.getElementById('lamination').checked;
            
            resultsDiv.innerHTML += `
                <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h3 class="font-bold text-lg text-gray-900 mb-4">
                        <i class="fas fa-file-alt text-blue-600 mr-2"></i>Complete Your Order
                    </h3>
                    
                    <form id="order-form" enctype="multipart/form-data">
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="width" value="${data.width}">
                        <input type="hidden" name="height" value="${data.height}">
                        <input type="hidden" name="unit" value="${data.unit}">
                        <input type="hidden" name="quantity" value="${data.quantity}">
                        <input type="hidden" name="material" value="${data.material}">
                        <input type="hidden" name="lamination" value="${data.lamination}">
                        
                        <div class="space-y-4">
                            <!-- Service Level -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Speed</label>
                                <select name="service_level_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                                    @foreach(\App\Models\ServiceLevel::active()->orderBy('lead_time_days')->get() as $service)
                                    <option value="{{ $service->id }}">
                                        {{ $service->name }} - {{ $service->lead_time_display }} 
                                        @if($service->surcharge_percent > 0)
                                            ({{ $service->surcharge_display }})
                                        @endif
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Artwork Upload -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Artwork File (Optional)</label>
                                <input type="file" name="artwork_file" accept=".pdf,.jpg,.png,.ai,.eps" 
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                                <p class="text-xs text-gray-500 mt-1">Supported formats: PDF, JPG, PNG, AI, EPS (Max: 20MB)</p>
                            </div>

                            <!-- Special Instructions -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Special Instructions</label>
                                <textarea name="notes" rows="3" placeholder="Any special requirements or notes..."
                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>
                        </div>

                        <div class="mt-6 flex space-x-3">
                            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg font-semibold transition-colors">
                                <i class="fas fa-shopping-cart mr-2"></i>Place Order
                            </button>
                            <button type="button" onclick="hideOrderForm()" class="px-4 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            `;

            // Add form submission handler
            document.getElementById('order-form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                // Show loading
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Placing Order...';
                submitBtn.disabled = true;
                
                fetch('/orders', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Order placed successfully! Order #' + data.order_number);
                        window.location.href = data.redirect_url;
                    } else {
                        alert('Error: ' + data.message);
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while placing the order.');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
            });
        }

        function hideOrderForm() {
            const orderForm = document.querySelector('.bg-blue-50');
            if (orderForm) {
                orderForm.remove();
            }
        }

        function saveQuote() {
            alert('Quote saved to your account (feature coming soon)');
        }

        // Initialize
        updateAreaDisplay();
    </script>
</body>
</html>