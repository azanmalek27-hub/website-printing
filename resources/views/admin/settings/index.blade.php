@extends('layouts.admin')

@section('title', 'Settings & Analytics')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="flex-1 overflow-hidden">
    <div class="flex flex-col h-full">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">Settings & Analytics</h1>
                        <p class="text-sm text-gray-600">Configure system settings and view analytics</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-auto p-6">
            <!-- Tabs Navigation -->
            <div class="mb-6">
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <button onclick="showTab('analytics')" id="analytics-tab" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm border-blue-500 text-blue-600">
                            <i class="fas fa-chart-bar mr-2"></i>Analytics
                        </button>
                        <button onclick="showTab('machines')" id="machines-tab" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            <i class="fas fa-cogs mr-2"></i>Machines & Materials
                        </button>
                        <button onclick="showTab('pricing')" id="pricing-tab" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            <i class="fas fa-dollar-sign mr-2"></i>Pricing Settings
                        </button>
                        <button onclick="showTab('system')" id="system-tab" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            <i class="fas fa-server mr-2"></i>System Settings
                        </button>
                    </nav>
                </div>
            </div>

            <!-- Analytics Tab -->
            <div id="analytics-content" class="tab-content">
                <!-- Analytics Charts -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <!-- Revenue Chart -->
                    <div class="bg-white shadow-lg rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Revenue Analytics</h3>
                        </div>
                        <div class="p-6">
                            <canvas id="revenueChart" height="200"></canvas>
                        </div>
                    </div>

                    <!-- Customer Growth Chart -->
                    <div class="bg-white shadow-lg rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Customer Growth</h3>
                        </div>
                        <div class="p-6">
                            <canvas id="customerChart" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Analytics Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white shadow-lg rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-green-500 p-3 rounded-lg">
                                    <i class="fas fa-trending-up text-white text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Growth Rate</p>
                                <p class="text-2xl font-semibold text-gray-900">+23.5%</p>
                                <p class="text-sm text-green-600">vs last month</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white shadow-lg rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-blue-500 p-3 rounded-lg">
                                    <i class="fas fa-clock text-white text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Avg. Order Time</p>
                                <p class="text-2xl font-semibold text-gray-900">2.5 days</p>
                                <p class="text-sm text-blue-600">Processing time</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white shadow-lg rounded-lg border border-gray-200 p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-purple-500 p-3 rounded-lg">
                                    <i class="fas fa-star text-white text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Customer Rating</p>
                                <p class="text-2xl font-semibold text-gray-900">4.8/5</p>
                                <p class="text-sm text-purple-600">Average rating</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Machines & Materials Tab -->
            <div id="machines-content" class="tab-content hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Machines -->
                    <div class="bg-white shadow-lg rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900">Printing Machines</h3>
                            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                                <i class="fas fa-plus mr-2"></i>Add Machine
                            </button>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">HP Latex Printer</h4>
                                        <p class="text-sm text-gray-600">Max width: 1520mm, High resolution</p>
                                    </div>
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm">Active</span>
                                </div>
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Eco-Solvent Printer</h4>
                                        <p class="text-sm text-gray-600">Max width: 1800mm, Outdoor materials</p>
                                    </div>
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm">Active</span>
                                </div>
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">UV Flatbed Printer</h4>
                                        <p class="text-sm text-gray-600">Max size: 2500x1300mm, Rigid materials</p>
                                    </div>
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-sm">Maintenance</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Materials -->
                    <div class="bg-white shadow-lg rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-900">Materials</h3>
                            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                                <i class="fas fa-plus mr-2"></i>Add Material
                            </button>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                @php
                                $materials = [
                                    ['name' => 'Vinyl', 'price' => '15.00', 'stock' => 'In Stock'],
                                    ['name' => 'PVC', 'price' => '25.00', 'stock' => 'In Stock'],
                                    ['name' => 'Canvas', 'price' => '35.00', 'stock' => 'Low Stock'],
                                    ['name' => 'Photo Paper', 'price' => '50.00', 'stock' => 'In Stock'],
                                ];
                                @endphp
                                @foreach($materials as $material)
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">{{ $material['name'] }}</h4>
                                        <p class="text-sm text-gray-600">RM{{ $material['price'] }}/sqm</p>
                                    </div>
                                    <span class="bg-{{ $material['stock'] === 'In Stock' ? 'green' : 'yellow' }}-100 text-{{ $material['stock'] === 'In Stock' ? 'green' : 'yellow' }}-800 px-2 py-1 rounded-full text-sm">
                                        {{ $material['stock'] }}
                                    </span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing Settings Tab -->
            <div id="pricing-content" class="tab-content hidden">
                <div class="bg-white shadow-lg rounded-lg border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Pricing Configuration</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Base Pricing -->
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-4">Base Pricing</h4>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Base Price per sqft (RM)</label>
                                        <input type="number" value="1.30" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Setup Fee (RM)</label>
                                        <input type="number" value="20.00" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Tax Rate (%)</label>
                                        <input type="number" value="6" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                </div>
                            </div>

                            <!-- Discount Settings -->
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-4">Tier Discounts</h4>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Normal Tier (%)</label>
                                        <input type="number" value="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Classic Tier (%)</label>
                                        <input type="number" value="5" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Gold Tier (%)</label>
                                        <input type="number" value="10" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Premium Tier (%)</label>
                                        <input type="number" value="15" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                                <i class="fas fa-save mr-2"></i>Save Pricing Settings
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Settings Tab -->
            <div id="system-content" class="tab-content hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- General Settings -->
                    <div class="bg-white shadow-lg rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">General Settings</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Company Name</label>
                                    <input type="text" value="PrintBanner" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Contact Email</label>
                                    <input type="email" value="admin@printbanner.com" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                    <input type="tel" value="+60123456789" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Business Hours</label>
                                    <input type="text" value="9:00 AM - 6:00 PM (Mon-Fri)" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- System Status -->
                    <div class="bg-white shadow-lg rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">System Status</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                        <span class="text-sm font-medium">Database Connection</span>
                                    </div>
                                    <span class="text-green-600 text-sm">Healthy</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                        <span class="text-sm font-medium">Storage Space</span>
                                    </div>
                                    <span class="text-green-600 text-sm">75% Available</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                        <span class="text-sm font-medium">Application Status</span>
                                    </div>
                                    <span class="text-green-600 text-sm">Running</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                                        <span class="text-sm font-medium">Last Backup</span>
                                    </div>
                                    <span class="text-blue-600 text-sm">2 hours ago</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    <script>
        // Tab functionality
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('button[id$="-tab"]').forEach(tab => {
                tab.classList.remove('border-blue-500', 'text-blue-600');
                tab.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Show selected tab content
            document.getElementById(tabName + '-content').classList.remove('hidden');
            
            // Add active class to selected tab
            const activeTab = document.getElementById(tabName + '-tab');
            activeTab.classList.remove('border-transparent', 'text-gray-500');
            activeTab.classList.add('border-blue-500', 'text-blue-600');
        }

        // Initialize charts
        document.addEventListener('DOMContentLoaded', function() {
            // Revenue Chart
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Revenue (RM)',
                        data: [12000, 19000, 15000, 25000, 22000, 30000],
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            // Customer Chart
            const customerCtx = document.getElementById('customerChart').getContext('2d');
            new Chart(customerCtx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'New Customers',
                        data: [65, 89, 74, 115, 98, 142],
                        backgroundColor: 'rgba(16, 185, 129, 0.8)',
                        borderColor: 'rgb(16, 185, 129)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        });
</script>
        </div>
    </div>
</div>
@endsection