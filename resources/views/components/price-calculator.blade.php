<div id="price-calculator" class="bg-white rounded-lg shadow-lg p-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Configuration Panel -->
        <div class="space-y-6">
            <div class="border-b pb-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Kalkulator Harga Printing</h3>
                <p class="text-sm text-gray-600">Dapatkan anggaran harga segera untuk projek printing anda.</p>
            </div>

            <!-- Product Selection -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jenis Produk <span class="text-red-500">*</span>
                </label>
                <select id="product-select" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">Pilih produk...</option>
                    @foreach(\App\Models\Product::active()->orderBySort()->get() as $product)
                    <option value="{{ $product->id }}" data-type="{{ $product->type }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Dimensions -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Lebar <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="width-input" step="0.1" min="0.1" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="0.0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tinggi <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="height-input" step="0.1" min="0.1" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="0.0">
                </div>
            </div>

            <!-- Unit Selection -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Unit</label>
                <div class="flex space-x-4">
                    <label class="flex items-center">
                        <input type="radio" name="unit" value="ft" checked class="mr-2 text-purple-600">
                        <span class="text-sm">Kaki (ft)</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="unit" value="cm" class="mr-2 text-purple-600">
                        <span class="text-sm">Sentimeter (cm)</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="unit" value="inches" class="mr-2 text-purple-600">
                        <span class="text-sm">Inci (inches)</span>
                    </label>
                </div>
            </div>

            <!-- Preset Sizes -->
            <div id="preset-sizes" style="display: none;">
                <label class="block text-sm font-medium text-gray-700 mb-2">Saiz Popular</label>
                <div id="preset-buttons" class="grid grid-cols-2 gap-2"></div>
            </div>

            <!-- Material & Machine Selection -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Bahan <span class="text-red-500">*</span>
                    </label>
                    <select id="material-select" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500" disabled>
                        <option value="">Pilih bahan...</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Mesin <span class="text-red-500">*</span>
                    </label>
                    <select id="machine-select" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500" disabled>
                        <option value="">Pilih mesin...</option>
                    </select>
                </div>
            </div>

            <!-- Quantity -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Kuantiti <span class="text-red-500">*</span>
                </label>
                <input type="number" id="quantity-input" min="1" max="10000" value="1" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <!-- Service Level -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tahap Perkhidmatan</label>
                <select id="service-level-select" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">Standard</option>
                </select>
            </div>

            <!-- Finishing Options -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-sm font-medium text-gray-700">Kemasan Tambahan</label>
                    <button type="button" id="browse-finishing-btn" 
                            class="text-sm text-purple-600 hover:text-purple-700 font-medium"
                            onclick="openFinishingModal(document.getElementById('product-select').value, document.getElementById('material-select').value)"
                            disabled>
                        <i class="fas fa-images mr-1"></i>Browse Options
                    </button>
                </div>
                <div id="finishing-options" class="space-y-2"></div>
                <div id="selected-finishing-display" class="mt-3 space-y-2"></div>
            </div>

            <!-- Calculate Button -->
            <button id="calculate-btn" type="button" class="w-full bg-purple-600 text-white py-3 px-4 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 font-medium" disabled>
                <span id="calculate-text">Kira Harga</span>
                <span id="calculate-loading" class="hidden">
                    <i class="fas fa-spinner fa-spin mr-2"></i>Mengira...
                </span>
            </button>
        </div>

        <!-- Price Display Panel -->
        <div class="space-y-6">
            <div class="border-b pb-4">
                <h3 class="text-lg font-semibold text-gray-900">Anggaran Harga</h3>
            </div>

            <!-- Price Result -->
            <div id="price-result" class="hidden">
                <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-lg p-6 border border-purple-200">
                    <div class="text-center mb-4">
                        <div class="text-3xl font-bold text-purple-900" id="final-price">RM 0.00</div>
                        <div class="text-sm text-gray-600">Jumlah Keseluruhan (termasuk SST 6%)</div>
                    </div>
                    
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span id="subtotal">RM 0.00</span>
                        </div>
                        <div id="discounts-section" class="hidden">
                            <div class="text-green-600 font-medium">Diskaun:</div>
                            <div id="discount-list" class="ml-4 space-y-1"></div>
                        </div>
                        <div class="flex justify-between">
                            <span>Harga Selepas Diskaun:</span>
                            <span id="discounted-price">RM 0.00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>SST (6%):</span>
                            <span id="sst-amount">RM 0.00</span>
                        </div>
                        <div class="border-t pt-2 flex justify-between font-bold text-lg">
                            <span>Jumlah:</span>
                            <span id="grand-total">RM 0.00</span>
                        </div>
                    </div>
                </div>

                <!-- Breakdown Details -->
                <div class="mt-6 bg-gray-50 rounded-lg p-4">
                    <h4 class="font-medium text-gray-900 mb-3">Butiran Pengiraan</h4>
                    <div class="space-y-2 text-sm">
                        <div id="breakdown-details"></div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 space-y-3">
                    @auth
                    <button type="button" class="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 font-medium" onclick="addToCart()">
                        <i class="fas fa-cart-plus mr-2"></i>Tambah ke Keranjang
                    </button>
                    @else
                    <div class="text-center">
                        <p class="text-sm text-gray-600 mb-2">Log masuk untuk membuat tempahan</p>
                        <a href="{{ route('login') }}" class="w-full inline-block bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 font-medium text-center">
                            Log Masuk & Tempah
                        </a>
                    </div>
                    @endauth
                    
                    <button type="button" class="w-full bg-gray-200 text-gray-800 py-2 px-4 rounded-md hover:bg-gray-300 focus:outline-none font-medium" onclick="printQuote()">
                        <i class="fas fa-print mr-2"></i>Cetak Sebut Harga
                    </button>
                </div>
            </div>

            <!-- Error Display -->
            <div id="error-message" class="hidden bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Ralat</h3>
                        <div class="mt-2 text-sm text-red-700" id="error-text"></div>
                    </div>
                </div>
            </div>

            <!-- Loading State -->
            <div id="loading-state" class="text-center py-8">
                <i class="fas fa-calculator text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">Sila lengkapkan maklumat untuk mendapatkan anggaran harga.</p>
            </div>
        </div>
    </div>
</div>

<!-- Include Finishing Modal -->
@include('components.finishing-modal')

<script>
class PriceCalculator {
    constructor() {
        this.currentConfig = {};
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.loadPresets();
    }

    setupEventListeners() {
        // Product selection
        document.getElementById('product-select').addEventListener('change', (e) => {
            this.handleProductChange(e.target.value);
        });

        // Dimension inputs
        ['width-input', 'height-input'].forEach(id => {
            document.getElementById(id).addEventListener('input', () => {
                this.handleDimensionChange();
            });
        });

        // Unit radio buttons
        document.querySelectorAll('input[name="unit"]').forEach(radio => {
            radio.addEventListener('change', () => {
                this.handleUnitChange();
            });
        });

        // Material and machine selects
        ['material-select', 'machine-select'].forEach(id => {
            document.getElementById(id).addEventListener('change', () => {
                this.updateOptions();
                this.validateAndCalculate();
            });
        });

        // Quantity
        document.getElementById('quantity-input').addEventListener('input', () => {
            this.validateAndCalculate();
        });

        // Service level
        document.getElementById('service-level-select').addEventListener('change', () => {
            this.validateAndCalculate();
        });

        // Calculate button
        document.getElementById('calculate-btn').addEventListener('click', () => {
            this.calculatePrice();
        });
    }

    async handleProductChange(productId) {
        if (!productId) {
            this.resetSelections();
            return;
        }

        this.currentConfig.product_id = parseInt(productId);
        
        // Load presets for product type
        const productOption = document.querySelector(`#product-select option[value="${productId}"]`);
        const productType = productOption?.getAttribute('data-type');
        if (productType) {
            this.loadPresets(productType);
        }

        await this.loadOptions();
        this.enableSelections();
    }

    async loadOptions() {
        try {
            const response = await fetch(`/api/calculator/options?product_id=${this.currentConfig.product_id}`);
            const data = await response.json();

            if (data.success) {
                this.populateSelects(data.data);
            }
        } catch (error) {
            console.error('Error loading options:', error);
        }
    }

    populateSelects(options) {
        // Materials
        const materialSelect = document.getElementById('material-select');
        materialSelect.innerHTML = '<option value="">Pilih bahan...</option>';
        options.materials.forEach(material => {
            materialSelect.innerHTML += `<option value="${material.id}">${material.full_name} (${material.multiplier_display})</option>`;
        });

        // Machines
        const machineSelect = document.getElementById('machine-select');
        machineSelect.innerHTML = '<option value="">Pilih mesin...</option>';
        options.machines.forEach(machine => {
            machineSelect.innerHTML += `<option value="${machine.id}">${machine.name}</option>`;
        });

        // Service levels
        const serviceLevelSelect = document.getElementById('service-level-select');
        serviceLevelSelect.innerHTML = '<option value="">Standard</option>';
        options.service_levels.forEach(level => {
            serviceLevelSelect.innerHTML += `<option value="${level.id}">${level.name} (+${level.price_display})</option>`;
        });

        // Finishing options
        const finishingDiv = document.getElementById('finishing-options');
        finishingDiv.innerHTML = '';
        options.finishing_options.forEach(option => {
            finishingDiv.innerHTML += `
                <label class="flex items-center">
                    <input type="checkbox" value="${option.id}" class="mr-2 text-purple-600 finishing-option">
                    <span class="text-sm">${option.name} (+${option.price_display})</span>
                </label>
            `;
        });

        // Add finishing option listeners
        document.querySelectorAll('.finishing-option').forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                this.validateAndCalculate();
            });
        });
    }

    async loadPresets(productType = null) {
        try {
            const response = await fetch('/api/calculator/presets');
            const data = await response.json();

            if (data.success && productType && data.data[productType]) {
                const presetDiv = document.getElementById('preset-sizes');
                const buttonDiv = document.getElementById('preset-buttons');
                
                buttonDiv.innerHTML = '';
                data.data[productType].forEach(preset => {
                    buttonDiv.innerHTML += `
                        <button type="button" class="text-xs p-2 bg-gray-100 hover:bg-gray-200 rounded-md text-gray-700 preset-btn" 
                                data-width="${preset.width}" data-height="${preset.height}" data-unit="${preset.unit}">
                            ${preset.name}
                        </button>
                    `;
                });

                // Add preset button listeners
                document.querySelectorAll('.preset-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        const width = e.target.getAttribute('data-width');
                        const height = e.target.getAttribute('data-height');
                        const unit = e.target.getAttribute('data-unit');
                        
                        document.getElementById('width-input').value = width;
                        document.getElementById('height-input').value = height;
                        document.querySelector(`input[name="unit"][value="${unit}"]`).checked = true;
                        
                        this.handleDimensionChange();
                    });
                });

                presetDiv.style.display = 'block';
            }
        } catch (error) {
            console.error('Error loading presets:', error);
        }
    }

    handleDimensionChange() {
        this.validateAndCalculate();
    }

    handleUnitChange() {
        this.validateAndCalculate();
    }

    updateOptions() {
        // This can be expanded for dependent dropdowns
    }

    validateAndCalculate() {
        const isValid = this.validateForm();
        document.getElementById('calculate-btn').disabled = !isValid;
        
        if (isValid) {
            this.calculatePrice();
        }
    }

    validateForm() {
        const productId = document.getElementById('product-select').value;
        const width = document.getElementById('width-input').value;
        const height = document.getElementById('height-input').value;
        const materialId = document.getElementById('material-select').value;
        const machineId = document.getElementById('machine-select').value;
        const quantity = document.getElementById('quantity-input').value;

        return productId && width && height && materialId && machineId && quantity && 
               parseFloat(width) > 0 && parseFloat(height) > 0 && parseInt(quantity) > 0;
    }

    async calculatePrice() {
        if (!this.validateForm()) return;

        this.showLoading(true);
        this.hideError();

        const config = this.getConfiguration();

        try {
            const response = await fetch('/api/calculator/calculate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(config)
            });

            const data = await response.json();

            if (data.success) {
                this.displayResult(data.data);
            } else {
                this.showError(data.errors || [data.message || 'Ralat tidak diketahui']);
            }
        } catch (error) {
            console.error('Calculation error:', error);
            this.showError(['Ralat rangkaian. Sila cuba lagi.']);
        } finally {
            this.showLoading(false);
        }
    }

    getConfiguration() {
        const finishingOptions = [];
        document.querySelectorAll('.finishing-option:checked').forEach(checkbox => {
            finishingOptions.push(parseInt(checkbox.value));
        });

        return {
            product_id: parseInt(document.getElementById('product-select').value),
            width: parseFloat(document.getElementById('width-input').value),
            height: parseFloat(document.getElementById('height-input').value),
            unit: document.querySelector('input[name="unit"]:checked').value,
            material_id: parseInt(document.getElementById('material-select').value),
            machine_id: parseInt(document.getElementById('machine-select').value),
            quantity: parseInt(document.getElementById('quantity-input').value),
            service_level_id: document.getElementById('service-level-select').value ? 
                parseInt(document.getElementById('service-level-select').value) : null,
            finishing_options: finishingOptions
        };
    }

    displayResult(data) {
        // Update price displays
        document.getElementById('final-price').textContent = data.formatted_total;
        document.getElementById('subtotal').textContent = `RM ${data.subtotal.toFixed(2)}`;
        document.getElementById('discounted-price').textContent = `RM ${data.final_price.toFixed(2)}`;
        document.getElementById('sst-amount').textContent = `RM ${data.sst_amount.toFixed(2)}`;
        document.getElementById('grand-total').textContent = `RM ${data.grand_total.toFixed(2)}`;

        // Display discounts
        if (data.discounts.rules && data.discounts.rules.length > 0) {
            const discountList = document.getElementById('discount-list');
            discountList.innerHTML = '';
            data.discounts.rules.forEach(discount => {
                discountList.innerHTML += `
                    <div class="text-green-600 text-xs">-${discount.formatted} (${discount.name})</div>
                `;
            });
            document.getElementById('discounts-section').classList.remove('hidden');
        } else {
            document.getElementById('discounts-section').classList.add('hidden');
        }

        // Display breakdown
        const breakdown = document.getElementById('breakdown-details');
        breakdown.innerHTML = `
            <div><strong>Produk:</strong> ${data.breakdown.product_name}</div>
            <div><strong>Bahan:</strong> ${data.breakdown.material_name}</div>
            <div><strong>Mesin:</strong> ${data.breakdown.machine_name}</div>
            <div><strong>Saiz:</strong> ${data.breakdown.dimensions_display}</div>
            <div><strong>Luas:</strong> ${data.breakdown.area_display}</div>
            <div><strong>Harga Asas:</strong> ${data.breakdown.base_price_display}</div>
            <div><strong>Kuantiti:</strong> ${data.breakdown.quantity}</div>
        `;

        // Show result and hide loading
        document.getElementById('loading-state').classList.add('hidden');
        document.getElementById('price-result').classList.remove('hidden');
        
        // Store current calculation for cart/order
        this.currentCalculation = data;
    }

    showLoading(show) {
        const loadingText = document.getElementById('calculate-text');
        const loadingSpinner = document.getElementById('calculate-loading');
        
        if (show) {
            loadingText.classList.add('hidden');
            loadingSpinner.classList.remove('hidden');
        } else {
            loadingText.classList.remove('hidden');
            loadingSpinner.classList.add('hidden');
        }
    }

    showError(errors) {
        const errorDiv = document.getElementById('error-message');
        const errorText = document.getElementById('error-text');
        
        if (Array.isArray(errors)) {
            errorText.innerHTML = errors.map(error => `• ${error}`).join('<br>');
        } else {
            errorText.textContent = errors;
        }
        
        errorDiv.classList.remove('hidden');
        document.getElementById('price-result').classList.add('hidden');
    }

    hideError() {
        document.getElementById('error-message').classList.add('hidden');
    }

    enableSelections() {
        document.getElementById('material-select').disabled = false;
        document.getElementById('machine-select').disabled = false;
        document.getElementById('browse-finishing-btn').disabled = false;
    }

    resetSelections() {
        document.getElementById('material-select').disabled = true;
        document.getElementById('machine-select').disabled = true;
        document.getElementById('browse-finishing-btn').disabled = true;
        document.getElementById('calculate-btn').disabled = true;
        document.getElementById('price-result').classList.add('hidden');
        document.getElementById('loading-state').classList.remove('hidden');
        document.getElementById('preset-sizes').style.display = 'none';
        document.getElementById('selected-finishing-display').innerHTML = '';
        this.hideError();
    }
}

// Initialize calculator when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.priceCalculator = new PriceCalculator();
    
    // Listen for finishing selection from modal
    document.addEventListener('finishingSelected', function(event) {
        updateFinishingDisplay();
        window.priceCalculator.validateAndCalculate();
    });
});

// Function to update finishing display
function updateFinishingDisplay() {
    const selectedFinishings = [];
    const checkboxes = document.querySelectorAll('.finishing-option:checked');
    
    checkboxes.forEach(checkbox => {
        const label = checkbox.closest('label');
        if (label) {
            const text = label.textContent.trim();
            selectedFinishings.push({
                id: checkbox.value,
                text: text
            });
        }
    });
    
    const display = document.getElementById('selected-finishing-display');
    if (selectedFinishings.length > 0) {
        display.innerHTML = `
            <div class="text-sm text-gray-600 font-medium">Selected Finishing:</div>
            ${selectedFinishings.map(f => `
                <div class="flex items-center justify-between bg-purple-50 text-purple-800 px-3 py-2 rounded-md text-sm">
                    <span>${f.text}</span>
                    <button type="button" onclick="removeFinishing(${f.id})" class="text-purple-600 hover:text-purple-800">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `).join('')}
        `;
    } else {
        display.innerHTML = '';
    }
}

function removeFinishing(finishingId) {
    const checkbox = document.querySelector(`input.finishing-option[value="${finishingId}"]`);
    if (checkbox) {
        checkbox.checked = false;
        checkbox.dispatchEvent(new Event('change'));
        updateFinishingDisplay();
        window.priceCalculator.validateAndCalculate();
    }
}

// Additional functions for cart and print
function addToCart() {
    if (!window.priceCalculator.currentCalculation) {
        alert('Sila kira harga terlebih dahulu.');
        return;
    }

    const config = window.priceCalculator.getConfiguration();
    const calculation = window.priceCalculator.currentCalculation;

    // Add to cart logic here
    console.log('Adding to cart:', { config, calculation });
    alert('Produk berjaya ditambah ke keranjang!');
}

function printQuote() {
    if (!window.priceCalculator.currentCalculation) {
        alert('Sila kira harga terlebih dahulu.');
        return;
    }

    // Print quote logic here
    window.print();
}
</script>