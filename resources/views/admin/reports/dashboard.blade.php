@extends('layouts.admin')

@section('title', 'Advanced Reports Dashboard')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="flex-1 overflow-hidden">
    <div class="flex flex-col h-full">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">Advanced Reports Dashboard</h1>
                        <p class="text-sm text-gray-600">Comprehensive business intelligence and analytics</p>
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="exportReport()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-download mr-2"></i>
                            Export
                        </button>
                        <button onclick="refreshData()" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-sync mr-2"></i>
                            Refresh
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-auto p-6">
            <!-- Key Metrics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Total Revenue</h3>
                            <p class="text-3xl font-bold">RM {{ number_format($metrics['revenue'] ?? 125450, 2) }}</p>
                            <p class="text-sm opacity-80">+12.5% from last month</p>
                        </div>
                        <i class="fas fa-dollar-sign text-4xl opacity-80"></i>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Orders</h3>
                            <p class="text-3xl font-bold">{{ $metrics['orders'] ?? 892 }}</p>
                            <p class="text-sm opacity-80">+8.3% from last month</p>
                        </div>
                        <i class="fas fa-shopping-cart text-4xl opacity-80"></i>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Customers</h3>
                            <p class="text-3xl font-bold">{{ $metrics['customers'] ?? 245 }}</p>
                            <p class="text-sm opacity-80">+15.2% from last month</p>
                        </div>
                        <i class="fas fa-users text-4xl opacity-80"></i>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Avg Order Value</h3>
                            <p class="text-3xl font-bold">RM {{ number_format($metrics['avg_order'] ?? 140.50, 2) }}</p>
                            <p class="text-sm opacity-80">+3.8% from last month</p>
                        </div>
                        <i class="fas fa-chart-line text-4xl opacity-80"></i>
                    </div>
                </div>
            </div>

            <!-- Report Categories -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <a href="{{ route('admin.reports.revenue') }}" class="bg-white p-6 rounded-lg shadow-sm border-2 border-gray-200 hover:border-blue-500 transition-colors">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-chart-bar text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Revenue Reports</h3>
                            <p class="text-sm text-gray-600">Financial performance and trends</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.reports.orders') }}" class="bg-white p-6 rounded-lg shadow-sm border-2 border-gray-200 hover:border-blue-500 transition-colors">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Order Analytics</h3>
                            <p class="text-sm text-gray-600">Order patterns and fulfillment</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.reports.customers') }}" class="bg-white p-6 rounded-lg shadow-sm border-2 border-gray-200 hover:border-blue-500 transition-colors">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-users text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Customer Insights</h3>
                            <p class="text-sm text-gray-600">Customer behavior and segmentation</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.reports.products') }}" class="bg-white p-6 rounded-lg shadow-sm border-2 border-gray-200 hover:border-blue-500 transition-colors">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-box text-yellow-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Product Performance</h3>
                            <p class="text-sm text-gray-600">Best sellers and inventory</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.reports.security') }}" class="bg-white p-6 rounded-lg shadow-sm border-2 border-gray-200 hover:border-blue-500 transition-colors">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-shield-alt text-red-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Security Reports</h3>
                            <p class="text-sm text-gray-600">Security events and monitoring</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.reports.custom') }}" class="bg-white p-6 rounded-lg shadow-sm border-2 border-gray-200 hover:border-blue-500 transition-colors">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-cog text-gray-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Custom Reports</h3>
                            <p class="text-sm text-gray-600">Build your own reports</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Revenue Chart -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Revenue Trend</h3>
                        <select class="text-sm border-gray-300 rounded-md" onchange="updateRevenueChart(this.value)">
                            <option value="7">Last 7 days</option>
                            <option value="30" selected>Last 30 days</option>
                            <option value="90">Last 3 months</option>
                        </select>
                    </div>
                    <div class="h-64">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <!-- Orders Chart -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Order Status Distribution</h3>
                        <button onclick="refreshOrderChart()" class="text-sm text-blue-600 hover:text-blue-800">
                            <i class="fas fa-sync mr-1"></i>Refresh
                        </button>
                    </div>
                    <div class="h-64">
                        <canvas id="orderChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Performance Metrics -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Key Performance Indicators</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-full mx-auto mb-3 flex items-center justify-center">
                            <i class="fas fa-clock text-blue-600 text-xl"></i>
                        </div>
                        <div class="text-2xl font-bold text-gray-900">{{ $kpis['avg_processing_time'] ?? '2.3' }} days</div>
                        <div class="text-sm text-gray-600">Avg Processing Time</div>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full mx-auto mb-3 flex items-center justify-center">
                            <i class="fas fa-percentage text-green-600 text-xl"></i>
                        </div>
                        <div class="text-2xl font-bold text-gray-900">{{ $kpis['completion_rate'] ?? '94.5' }}%</div>
                        <div class="text-sm text-gray-600">Completion Rate</div>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-purple-100 rounded-full mx-auto mb-3 flex items-center justify-center">
                            <i class="fas fa-star text-purple-600 text-xl"></i>
                        </div>
                        <div class="text-2xl font-bold text-gray-900">{{ $kpis['customer_satisfaction'] ?? '4.7' }}/5</div>
                        <div class="text-sm text-gray-600">Customer Satisfaction</div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
                        <a href="{{ route('admin.reports.real-time') }}" class="text-sm text-blue-600 hover:text-blue-800">View Real-time</a>
                    </div>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($recentActivity ?? [] as $activity)
                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-{{ $activity['icon'] ?? 'info' }} text-blue-600 text-sm"></i>
                            </div>
                            <div class="flex-1">
                                <div class="text-sm font-medium text-gray-900">{{ $activity['description'] ?? 'New order received' }}</div>
                                <div class="text-xs text-gray-500">{{ $activity['time'] ?? '5 minutes ago' }}</div>
                            </div>
                            <div class="text-sm text-gray-500">{{ $activity['value'] ?? 'RM 150.00' }}</div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <i class="fas fa-chart-line text-4xl text-gray-300 mb-3"></i>
                            <div class="text-sm text-gray-500">No recent activity</div>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartData['revenue']['labels'] ?? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']) !!},
        datasets: [{
            label: 'Revenue (RM)',
            data: {!! json_encode($chartData['revenue']['data'] ?? [12000, 19000, 15000, 25000, 22000, 30000]) !!},
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'RM ' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Order Chart
const orderCtx = document.getElementById('orderChart').getContext('2d');
const orderChart = new Chart(orderCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($chartData['orders']['labels'] ?? ['Completed', 'Processing', 'Pending', 'Cancelled']) !!},
        datasets: [{
            data: {!! json_encode($chartData['orders']['data'] ?? [65, 20, 10, 5]) !!},
            backgroundColor: [
                'rgb(34, 197, 94)',
                'rgb(59, 130, 246)', 
                'rgb(251, 191, 36)',
                'rgb(239, 68, 68)'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

function updateRevenueChart(days) {
    // Fetch new data based on selected period
    fetch(`{{ route('admin.reports.chart-data') }}?type=revenue&days=${days}`)
        .then(response => response.json())
        .then(data => {
            revenueChart.data.labels = data.labels;
            revenueChart.data.datasets[0].data = data.data;
            revenueChart.update();
        })
        .catch(error => console.error('Error:', error));
}

function refreshOrderChart() {
    fetch(`{{ route('admin.reports.chart-data') }}?type=orders`)
        .then(response => response.json())
        .then(data => {
            orderChart.data.labels = data.labels;
            orderChart.data.datasets[0].data = data.data;
            orderChart.update();
        })
        .catch(error => console.error('Error:', error));
}

function exportReport() {
    window.open('{{ route("admin.reports.export") }}?format=pdf', '_blank');
}

function refreshData() {
    location.reload();
}

// Auto-refresh every 5 minutes
setInterval(() => {
    refreshOrderChart();
}, 300000);
</script>
@endsection