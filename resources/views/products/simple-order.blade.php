@extends('layouts.app')

@section('title', $product->name . ' - Order Sekarang')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Product Info & Order Form -->
        <div class="space-y-6">
            <!-- Product Header -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center space-x-4">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded">
                    @endif
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h1>
                        <p class="text-gray-600">{{ $product->type_name }}</p>
                    </div>
                </div>
                
                @if($product->description)
                    <p class="mt-4 text-gray-700">{{ $product->description }}</p>
                @endif
            </div>

            <!-- Order Form -->
            <form id="orderForm" action="{{ route('orders.create-instant') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-lg p-6 space-y-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <!-- Size Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        Pilih Saiz <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($fixedSizes as $size)
                            @if($size['width'] > 0)
                                <label class="border rounded-lg p-3 cursor-pointer hover:bg-gray-50 size-option">
                                    <input type="radio" name="size_preset" value="{{ json_encode($size) }}" class="sr-only">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <div class="font-medium">{{ $size['name'] }}</div>
                                            <div class="text-sm text-gray-500">{{ $size['width'] }}' × {{ $size['height'] }}'</div>
                                        </div>
                                        <div class="text-lg font-bold text-purple-600">
                                            RM {{ number_format($size['price'], 2) }}
                                        </div>
                                    </div>
                                </label>
                            @else
                                <label class="border rounded-lg p-3 cursor-pointer hover:bg-gray-50 size-option">
                                    <input type="radio" name="size_preset" value="custom" class="sr-only">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <div class="font-medium">{{ $size['name'] }}</div>
                                            <div class="text-sm text-gray-500">Masukkan saiz sendiri</div>
                                        </div>
                                        <div class="text-lg font-bold text-purple-600">
                                            Kira Harga
                                        </div>
                                    </div>
                                </label>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Custom Size Inputs -->
                <div id="customSizeInputs" class="hidden">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Lebar (kaki)</label>
                            <input type="number" name="width_ft" step="0.1" min="0.1" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="3.0">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tinggi (kaki)</label>
                            <input type="number" name="height_ft" step="0.1" min="0.1" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="3.0">
                        </div>
                    </div>
                </div>

                <!-- Material Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Bahan (Pilihan)
                    </label>
                    <select name="material_id" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">Standard Material</option>
                        @foreach($materials as $material)
                            <option value="{{ $material->id }}" data-multiplier="{{ $material->price_multiplier }}">
                                {{ $material->name }} 
                                @if($material->price_multiplier != 1)
                                    ({{ $material->multiplier_display }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Quantity -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Kuantiti <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="quantity" value="1" min="1" max="100" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <!-- Finishing Options -->
                @if(!empty($finishingOptions))
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kemasan Tambahan</label>
                    <div class="space-y-2">
                        @foreach($finishingOptions as $option)
                            <label class="flex items-center space-x-3">
                                <input type="checkbox" name="finishing_options[]" value="{{ json_encode($option) }}" class="text-purple-600">
                                <span class="flex-1">{{ $option['name'] }}</span>
                                <span class="font-medium">+RM {{ number_format($option['price'], 2) }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Urgent Option -->
                <div>
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" name="urgent" value="1" class="text-purple-600">
                        <span class="flex-1">
                            <span class="font-medium">Mendesak (Rush Job)</span>
                            <br><small class="text-gray-500">+30% caj tambahan, siap dalam 1-2 hari</small>
                        </span>
                    </label>
                </div>

                <!-- Delivery Method -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Kaedah Penghantaran <span class="text-red-500">*</span>
                    </label>
                    <div class="space-y-2">
                        <label class="flex items-center space-x-3">
                            <input type="radio" name="delivery_method" value="pickup" checked class="text-purple-600">
                            <span>Ambil Sendiri (Percuma)</span>
                        </label>
                        <label class="flex items-center space-x-3">
                            <input type="radio" name="delivery_method" value="delivery" class="text-purple-600">
                            <span>Penghantaran (Caj akan dikenakan)</span>
                        </label>
                    </div>
                </div>

                <!-- Delivery Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tarikh Kehendak</label>
                    <select name="delivery_date" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">Secepat mungkin</option>
                        @foreach($deliveryDates as $date)
                            <option value="{{ $date['date'] }}" {{ $date['is_urgent'] ? 'class=text-red-600' : '' }}>
                                {{ $date['display'] }}
                                {{ $date['is_urgent'] ? '(Urgent)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Artwork Upload -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Muat Naik Artwork (Pilihan)
                    </label>
                    <input type="file" name="artwork_file" accept=".jpg,.jpeg,.png,.pdf,.ai,.psd" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <p class="mt-1 text-sm text-gray-500">
                        Format disokong: JPG, PNG, PDF, AI, PSD. Maksimum 100MB.
                        <br><small>Jika tiada artwork, kami akan hubungi anda nanti.</small>
                    </p>
                </div>

                <!-- Custom Requirements -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keperluan Khas</label>
                    <textarea name="custom_requirements" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Nyatakan sebarang keperluan khas..."></textarea>
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nota Tambahan</label>
                    <textarea name="notes" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Sebarang nota untuk tempahan ini..."></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submitBtn" class="w-full bg-purple-600 text-white py-3 px-4 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 font-medium text-lg" disabled>
                    <span id="submitText">Hantar Tempahan</span>
                    <span id="submitLoading" class="hidden">
                        <i class="fas fa-spinner fa-spin mr-2"></i>Menghantar...
                    </span>
                </button>
            </form>
        </div>

        <!-- Price Display -->
        <div class="space-y-6">
            <!-- Price Calculation -->
            <div class="bg-white rounded-lg shadow-lg p-6 sticky top-4">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Anggaran Harga</h3>
                
                <div id="priceDisplay" class="space-y-3">
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-calculator text-4xl mb-4"></i>
                        <p>Pilih saiz untuk melihat harga</p>
                    </div>
                </div>

                <div id="priceBreakdown" class="hidden">
                    <div class="space-y-2 text-sm border-b border-gray-200 pb-4 mb-4">
                        <div class="flex justify-between">
                            <span>Harga Asas:</span>
                            <span id="basePrice">RM 0.00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Kuantiti:</span>
                            <span id="quantityDisplay">1</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span id="subtotalPrice">RM 0.00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>SST (6%):</span>
                            <span id="sstAmount">RM 0.00</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between text-lg font-bold">
                        <span>Jumlah Keseluruhan:</span>
                        <span id="grandTotal" class="text-purple-600">RM 0.00</span>
                    </div>

                    <div class="mt-4 p-3 bg-green-50 border border-green-200 rounded-md">
                        <p class="text-sm text-green-800">
                            <i class="fas fa-info-circle mr-1"></i>
                            Harga termasuk SST 6%. Harga akhir mungkin berbeza bergantung kepada keperluan artwork.
                        </p>
                    </div>
                </div>

                <!-- Credit Balance Display -->
                @auth
                <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-md">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-blue-800">Baki Kredit Anda:</span>
                        <span class="font-bold text-blue-900">RM {{ number_format(auth()->user()->credit_balance ?? 0, 2) }}</span>
                    </div>
                </div>
                @endauth
            </div>

            <!-- Product Information -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Maklumat Produk</h3>
                
                @if($product->specifications)
                <div class="space-y-2">
                    <h4 class="font-medium text-gray-800">Spesifikasi:</h4>
                    <ul class="text-sm text-gray-600 space-y-1">
                        @foreach($product->specifications as $key => $spec)
                            <li>• {{ ucfirst($key) }}: {{ $spec }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if($product->artwork_guidelines)
                <div class="mt-4 space-y-2">
                    <h4 class="font-medium text-gray-800">Panduan Artwork:</h4>
                    <p class="text-sm text-gray-600">{{ $product->artwork_guidelines }}</p>
                </div>
                @endif

                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-md">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-clock mr-1"></i>
                        Masa pemprosesan standard: 3-5 hari bekerja selepas artwork diluluskan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sizeOptions = document.querySelectorAll('input[name="size_preset"]');
    const customSizeInputs = document.getElementById('customSizeInputs');
    const submitBtn = document.getElementById('submitBtn');
    const orderForm = document.getElementById('orderForm');
    
    let currentPricing = null;

    // Handle size selection
    sizeOptions.forEach(option => {
        option.addEventListener('change', function() {
            if (this.value === 'custom') {
                customSizeInputs.classList.remove('hidden');
                clearPricing();
            } else {
                customSizeInputs.classList.add('hidden');
                const sizeData = JSON.parse(this.value);
                updatePricing(sizeData.width, sizeData.height);
                
                // Set hidden inputs
                document.querySelector('input[name="width_ft"]').value = sizeData.width;
                document.querySelector('input[name="height_ft"]').value = sizeData.height;
            }
            validateForm();
        });
    });

    // Handle custom size inputs
    const widthInput = document.querySelector('input[name="width_ft"]');
    const heightInput = document.querySelector('input[name="height_ft"]');
    
    [widthInput, heightInput].forEach(input => {
        input?.addEventListener('input', function() {
            const width = parseFloat(widthInput.value) || 0;
            const height = parseFloat(heightInput.value) || 0;
            
            if (width > 0 && height > 0) {
                updatePricing(width, height);
            } else {
                clearPricing();
            }
            validateForm();
        });
    });

    // Handle other inputs that affect pricing
    const pricingInputs = document.querySelectorAll('select[name="material_id"], input[name="quantity"], input[name="urgent"], input[type="checkbox"][name="finishing_options[]"]');
    pricingInputs.forEach(input => {
        input.addEventListener('change', function() {
            if (currentPricing) {
                recalculatePricing();
            }
        });
    });

    function updatePricing(width, height) {
        const formData = new FormData(orderForm);
        formData.set('width_ft', width);
        formData.set('height_ft', height);
        formData.set('product_id', '{{ $product->id }}');

        fetch('/api/orders/instant-price', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayPricing(data.pricing, data.formatted);
                currentPricing = data.pricing;
            }
        })
        .catch(error => console.error('Error:', error));
    }

    function recalculatePricing() {
        const width = parseFloat(document.querySelector('input[name="width_ft"]').value) || 0;
        const height = parseFloat(document.querySelector('input[name="height_ft"]').value) || 0;
        
        if (width > 0 && height > 0) {
            updatePricing(width, height);
        }
    }

    function displayPricing(pricing, formatted) {
        document.getElementById('priceDisplay').innerHTML = `
            <div class="text-center">
                <div class="text-3xl font-bold text-purple-600 mb-2">${formatted.grand_total}</div>
                <div class="text-sm text-gray-500">Jumlah Keseluruhan (termasuk SST)</div>
            </div>
        `;

        document.getElementById('basePrice').textContent = formatted.unit_price;
        document.getElementById('quantityDisplay').textContent = document.querySelector('input[name="quantity"]').value;
        document.getElementById('subtotalPrice').textContent = formatted.subtotal;
        document.getElementById('sstAmount').textContent = formatted.sst_amount;
        document.getElementById('grandTotal').textContent = formatted.grand_total;

        document.getElementById('priceBreakdown').classList.remove('hidden');
    }

    function clearPricing() {
        document.getElementById('priceDisplay').innerHTML = `
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-calculator text-4xl mb-4"></i>
                <p>Pilih saiz untuk melihat harga</p>
            </div>
        `;
        document.getElementById('priceBreakdown').classList.add('hidden');
        currentPricing = null;
    }

    function validateForm() {
        const hasSize = document.querySelector('input[name="size_preset"]:checked') !== null;
        const hasCustomSize = document.querySelector('input[name="width_ft"]').value > 0 && 
                             document.querySelector('input[name="height_ft"]').value > 0;
        const hasQuantity = document.querySelector('input[name="quantity"]').value > 0;
        
        const isValid = (hasSize || hasCustomSize) && hasQuantity;
        submitBtn.disabled = !isValid;
        
        if (isValid) {
            submitBtn.classList.remove('bg-gray-400');
            submitBtn.classList.add('bg-purple-600', 'hover:bg-purple-700');
        } else {
            submitBtn.classList.add('bg-gray-400');
            submitBtn.classList.remove('bg-purple-600', 'hover:bg-purple-700');
        }
    }

    // Handle form submission
    orderForm.addEventListener('submit', function(e) {
        const submitText = document.getElementById('submitText');
        const submitLoading = document.getElementById('submitLoading');
        
        submitText.classList.add('hidden');
        submitLoading.classList.remove('hidden');
        submitBtn.disabled = true;
    });

    // Initialize
    validateForm();
});
</script>
@endsection