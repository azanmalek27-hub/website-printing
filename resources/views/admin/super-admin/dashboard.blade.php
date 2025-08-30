@extends('layouts.admin')

@section('title', 'Super Admin Dashboard')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-gray-900">Super Admin Dashboard</h1>
            <div class="flex space-x-2">
                <button id="refresh-stats" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                    <i class="fas fa-sync-alt mr-2"></i>Refresh Stats
                </button>
                <button id="system-health" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                    <i class="fas fa-heartbeat mr-2"></i>System Health
                </button>
            </div>
        </div>
    </div>

    <!-- System Overview Cards -->
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100">Total Users</p>
                        <p class="text-3xl font-bold" id="total-users">{{ $systemStats['total_users'] ?? 0 }}</p>
                    </div>
                    <i class="fas fa-users text-4xl text-blue-200"></i>
                </div>
            </div>
            
            <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100">System Uptime</p>
                        <p class="text-xl font-bold" id="system-uptime">{{ $systemStats['system_uptime'] ?? 'N/A' }}</p>
                    </div>
                    <i class="fas fa-server text-4xl text-green-200"></i>
                </div>
            </div>
            
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100">Memory Usage</p>
                        <p class="text-xl font-bold" id="memory-usage">{{ $systemStats['memory_usage'] ?? 'N/A' }}</p>
                    </div>
                    <i class="fas fa-memory text-4xl text-purple-200"></i>
                </div>
            </div>
            
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6 rounded-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100">Database Size</p>
                        <p class="text-xl font-bold" id="database-size">{{ $systemStats['database_size'] ?? 'N/A' }}</p>
                    </div>
                    <i class="fas fa-database text-4xl text-orange-200"></i>
                </div>
            </div>
        </div>

        <!-- System Health Status -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">System Health Status</h3>
                <div id="health-status">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Database Connection</span>
                            <span class="px-2 py-1 rounded-full text-sm bg-green-100 text-green-800" id="db-status">Online</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Cache System</span>
                            <span class="px-2 py-1 rounded-full text-sm bg-green-100 text-green-800" id="cache-status">Active</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Queue System</span>
                            <span class="px-2 py-1 rounded-full text-sm bg-yellow-100 text-yellow-800" id="queue-status">Monitoring</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">File Storage</span>
                            <span class="px-2 py-1 rounded-full text-sm bg-green-100 text-green-800" id="storage-status">Available</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent System Activities</h3>
                <div id="recent-activities" class="space-y-3">
                    <div class="flex items-start space-x-3">
                        <div class="w-2 h-2 rounded-full bg-blue-500 mt-2"></div>
                        <div>
                            <p class="text-sm text-gray-900">System backup completed</p>
                            <p class="text-xs text-gray-500">2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-2 h-2 rounded-full bg-green-500 mt-2"></div>
                        <div>
                            <p class="text-sm text-gray-900">Database optimization completed</p>
                            <p class="text-xs text-gray-500">6 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-2 h-2 rounded-full bg-yellow-500 mt-2"></div>
                        <div>
                            <p class="text-sm text-gray-900">Cache cleared automatically</p>
                            <p class="text-xs text-gray-500">1 day ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick System Actions</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <a href="{{ route('admin.super-admin.users') }}" class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                    <i class="fas fa-users text-2xl text-blue-600 mb-2"></i>
                    <span class="text-sm text-blue-600 font-medium">User Management</span>
                </a>
                
                <a href="{{ route('admin.super-admin.security') }}" class="flex flex-col items-center p-4 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                    <i class="fas fa-shield-alt text-2xl text-red-600 mb-2"></i>
                    <span class="text-sm text-red-600 font-medium">Security Center</span>
                </a>
                
                <a href="{{ route('admin.super-admin.database') }}" class="flex flex-col items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <i class="fas fa-database text-2xl text-green-600 mb-2"></i>
                    <span class="text-sm text-green-600 font-medium">Database</span>
                </a>
                
                <a href="{{ route('admin.super-admin.backups') }}" class="flex flex-col items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                    <i class="fas fa-backup text-2xl text-purple-600 mb-2"></i>
                    <span class="text-sm text-purple-600 font-medium">Backups</span>
                </a>
                
                <a href="{{ route('admin.super-admin.logs') }}" class="flex flex-col items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                    <i class="fas fa-file-alt text-2xl text-yellow-600 mb-2"></i>
                    <span class="text-sm text-yellow-600 font-medium">System Logs</span>
                </a>
                
                <button id="clear-cache" class="flex flex-col items-center p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors">
                    <i class="fas fa-broom text-2xl text-orange-600 mb-2"></i>
                    <span class="text-sm text-orange-600 font-medium">Clear Cache</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Performance Chart -->
<div class="bg-white rounded-lg shadow-sm mt-6">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">System Performance</h3>
    </div>
    <div class="p-6">
        <canvas id="performanceChart" width="400" height="200"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize performance chart
    const ctx = document.getElementById('performanceChart').getContext('2d');
    const performanceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['6h ago', '5h ago', '4h ago', '3h ago', '2h ago', '1h ago', 'Now'],
            datasets: [{
                label: 'CPU Usage (%)',
                data: [45, 52, 48, 61, 55, 67, 58],
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.1
            }, {
                label: 'Memory Usage (%)',
                data: [30, 35, 32, 40, 38, 45, 42],
                borderColor: 'rgb(16, 185, 129)',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });

    // Refresh stats functionality
    document.getElementById('refresh-stats').addEventListener('click', function() {
        fetch('{{ route("admin.super-admin.refresh-stats") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('total-users').textContent = data.stats.total_users;
                document.getElementById('system-uptime').textContent = data.stats.system_uptime;
                document.getElementById('memory-usage').textContent = data.stats.memory_usage;
                document.getElementById('database-size').textContent = data.stats.database_size;
            }
        })
        .catch(error => console.error('Error:', error));
    });

    // System health check
    document.getElementById('system-health').addEventListener('click', function() {
        fetch('{{ route("admin.super-admin.health-check") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateHealthStatus(data.health);
            }
        })
        .catch(error => console.error('Error:', error));
    });

    // Clear cache functionality
    document.getElementById('clear-cache').addEventListener('click', function() {
        if (confirm('Are you sure you want to clear all system cache?')) {
            fetch('{{ route("admin.super-admin.clear-cache") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Cache cleared successfully!');
                }
            })
            .catch(error => console.error('Error:', error));
        }
    });

    function updateHealthStatus(health) {
        const statusMap = {
            'online': 'bg-green-100 text-green-800',
            'offline': 'bg-red-100 text-red-800',
            'warning': 'bg-yellow-100 text-yellow-800'
        };
        
        Object.keys(health).forEach(key => {
            const element = document.getElementById(key + '-status');
            if (element) {
                element.className = `px-2 py-1 rounded-full text-sm ${statusMap[health[key].status] || 'bg-gray-100 text-gray-800'}`;
                element.textContent = health[key].message || health[key].status;
            }
        });
    }

    // Auto-refresh stats every 30 seconds
    setInterval(function() {
        document.getElementById('refresh-stats').click();
    }, 30000);
});
</script>
@endsection