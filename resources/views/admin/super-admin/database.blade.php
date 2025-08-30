@extends('layouts.admin')

@section('title', 'Database Management')

@section('content')
<div class="space-y-6">
    <!-- Database Overview -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Database Management</h1>
                    <p class="text-gray-600 mt-2">Monitor, optimize, and manage database operations</p>
                </div>
                <div class="flex space-x-2">
                    <button id="optimize-db" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                        <i class="fas fa-cog mr-2"></i>Optimize
                    </button>
                    <button id="backup-db" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-download mr-2"></i>Backup
                    </button>
                </div>
            </div>
        </div>

        <!-- Database Stats Cards -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100">Database Size</p>
                            <p class="text-2xl font-bold" id="db-size">{{ $dbStats['size'] ?? '0 MB' }}</p>
                        </div>
                        <i class="fas fa-database text-4xl text-blue-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100">Total Tables</p>
                            <p class="text-2xl font-bold" id="table-count">{{ $dbStats['tables'] ?? 0 }}</p>
                        </div>
                        <i class="fas fa-table text-4xl text-green-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100">Total Records</p>
                            <p class="text-2xl font-bold" id="record-count">{{ $dbStats['records'] ?? 0 }}</p>
                        </div>
                        <i class="fas fa-list text-4xl text-purple-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-orange-100">Last Backup</p>
                            <p class="text-sm font-bold" id="last-backup">{{ $dbStats['last_backup'] ?? 'Never' }}</p>
                        </div>
                        <i class="fas fa-archive text-4xl text-orange-200"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Database Tabs -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8" aria-label="Tabs">
                <button class="db-tab active py-4 px-1 border-b-2 font-medium text-sm" data-tab="tables">
                    <i class="fas fa-table mr-2"></i>Tables
                </button>
                <button class="db-tab py-4 px-1 border-b-2 font-medium text-sm" data-tab="queries">
                    <i class="fas fa-search mr-2"></i>Query Browser
                </button>
                <button class="db-tab py-4 px-1 border-b-2 font-medium text-sm" data-tab="maintenance">
                    <i class="fas fa-tools mr-2"></i>Maintenance
                </button>
                <button class="db-tab py-4 px-1 border-b-2 font-medium text-sm" data-tab="performance">
                    <i class="fas fa-chart-line mr-2"></i>Performance
                </button>
            </nav>
        </div>

        <!-- Tables Tab -->
        <div id="tables-content" class="tab-content p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Database Tables</h3>
                <div class="flex space-x-2">
                    <input type="text" id="table-search" placeholder="Search tables..." class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button id="refresh-tables" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Table Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Records</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tables-list" class="bg-white divide-y divide-gray-200">
                        <!-- Tables will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Query Browser Tab -->
        <div id="queries-content" class="tab-content p-6 hidden">
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">SQL Query Browser</h3>
                    <div class="flex space-x-2">
                        <button id="save-query" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                            <i class="fas fa-save mr-2"></i>Save Query
                        </button>
                        <button id="clear-query" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                            <i class="fas fa-trash mr-2"></i>Clear
                        </button>
                    </div>
                </div>

                <!-- Query Editor -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">SQL Query</label>
                    <textarea id="sql-query" rows="8" class="w-full px-3 py-2 border border-gray-300 rounded-md font-mono text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="SELECT * FROM users LIMIT 10;"></textarea>
                    <div class="flex justify-between items-center mt-4">
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-exclamation-triangle text-yellow-500 mr-1"></i>
                            Be careful with UPDATE, DELETE, and DROP queries
                        </div>
                        <button id="execute-query" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                            <i class="fas fa-play mr-2"></i>Execute Query
                        </button>
                    </div>
                </div>

                <!-- Query Results -->
                <div id="query-results" class="bg-white border border-gray-200 rounded-lg">
                    <div class="p-4 border-b border-gray-200">
                        <h4 class="font-semibold text-gray-900">Query Results</h4>
                    </div>
                    <div id="query-output" class="p-4">
                        <p class="text-gray-500 italic">No queries executed yet</p>
                    </div>
                </div>

                <!-- Saved Queries -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-900 mb-3">Saved Queries</h4>
                    <div id="saved-queries" class="space-y-2">
                        <div class="flex items-center justify-between p-2 bg-white rounded border">
                            <span class="text-sm text-gray-700">Get all active users</span>
                            <div class="flex space-x-2">
                                <button class="text-blue-600 hover:text-blue-800 text-xs">Load</button>
                                <button class="text-red-600 hover:text-red-800 text-xs">Delete</button>
                            </div>
                        </div>
                        <div class="flex items-center justify-between p-2 bg-white rounded border">
                            <span class="text-sm text-gray-700">Order statistics by month</span>
                            <div class="flex space-x-2">
                                <button class="text-blue-600 hover:text-blue-800 text-xs">Load</button>
                                <button class="text-red-600 hover:text-red-800 text-xs">Delete</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Maintenance Tab -->
        <div id="maintenance-content" class="tab-content p-6 hidden">
            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-900">Database Maintenance</h3>

                <!-- Maintenance Actions -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-md font-semibold text-gray-900 mb-4">Optimization Tasks</h4>
                        <div class="space-y-3">
                            <button id="optimize-tables" class="w-full text-left px-4 py-3 bg-white rounded-md border hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900">Optimize All Tables</p>
                                        <p class="text-sm text-gray-500">Optimize table structure and indexes</p>
                                    </div>
                                    <i class="fas fa-cog text-gray-400"></i>
                                </div>
                            </button>
                            <button id="rebuild-indexes" class="w-full text-left px-4 py-3 bg-white rounded-md border hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900">Rebuild Indexes</p>
                                        <p class="text-sm text-gray-500">Rebuild all database indexes</p>
                                    </div>
                                    <i class="fas fa-list text-gray-400"></i>
                                </div>
                            </button>
                            <button id="analyze-tables" class="w-full text-left px-4 py-3 bg-white rounded-md border hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900">Analyze Tables</p>
                                        <p class="text-sm text-gray-500">Update table statistics</p>
                                    </div>
                                    <i class="fas fa-chart-bar text-gray-400"></i>
                                </div>
                            </button>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-md font-semibold text-gray-900 mb-4">Cleanup Tasks</h4>
                        <div class="space-y-3">
                            <button id="clear-cache" class="w-full text-left px-4 py-3 bg-white rounded-md border hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900">Clear Query Cache</p>
                                        <p class="text-sm text-gray-500">Clear all cached queries</p>
                                    </div>
                                    <i class="fas fa-broom text-gray-400"></i>
                                </div>
                            </button>
                            <button id="cleanup-logs" class="w-full text-left px-4 py-3 bg-white rounded-md border hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900">Clean Old Logs</p>
                                        <p class="text-sm text-gray-500">Remove logs older than 30 days</p>
                                    </div>
                                    <i class="fas fa-trash-alt text-gray-400"></i>
                                </div>
                            </button>
                            <button id="cleanup-sessions" class="w-full text-left px-4 py-3 bg-white rounded-md border hover:bg-gray-50">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900">Clean Expired Sessions</p>
                                        <p class="text-sm text-gray-500">Remove expired user sessions</p>
                                    </div>
                                    <i class="fas fa-user-times text-gray-400"></i>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Maintenance Schedule -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h4 class="text-md font-semibold text-gray-900 mb-4">Maintenance Schedule</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Task</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Run</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Next Run</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-900">Daily Optimization</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">2 hours ago</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">22 hours</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <button class="text-blue-600 hover:text-blue-800">Configure</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-900">Weekly Backup</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">3 days ago</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">4 days</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <button class="text-blue-600 hover:text-blue-800">Configure</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Tab -->
        <div id="performance-content" class="tab-content p-6 hidden">
            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-900">Database Performance</h3>

                <!-- Performance Metrics -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-md font-semibold text-gray-900 mb-4">Query Performance</h4>
                        <canvas id="queryPerformanceChart" width="400" height="200"></canvas>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-md font-semibold text-gray-900 mb-4">Connection Statistics</h4>
                        <canvas id="connectionChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <!-- Slow Queries -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-md font-semibold text-gray-900">Slow Queries</h4>
                        <button id="refresh-slow-queries" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            <i class="fas fa-sync-alt mr-2"></i>Refresh
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Query</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Execution Time</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Called</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="slow-queries-list" class="bg-white divide-y divide-gray-200">
                                <!-- Slow queries will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching functionality
    document.querySelectorAll('.db-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            switchTab(targetTab);
        });
    });

    function switchTab(targetTab) {
        // Remove active class from all tabs
        document.querySelectorAll('.db-tab').forEach(tab => {
            tab.classList.remove('active', 'border-blue-500', 'text-blue-600');
            tab.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
        });

        // Hide all tab content
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });

        // Show target tab content
        const targetContent = document.getElementById(targetTab + '-content');
        if (targetContent) {
            targetContent.classList.remove('hidden');
        }

        // Add active class to clicked tab
        const activeTab = document.querySelector(`[data-tab="${targetTab}"]`);
        if (activeTab) {
            activeTab.classList.add('active', 'border-blue-500', 'text-blue-600');
            activeTab.classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
        }

        // Load specific content based on tab
        if (targetTab === 'tables') {
            loadTables();
        } else if (targetTab === 'performance') {
            loadPerformanceCharts();
        }
    }

    function loadTables() {
        fetch('{{ route("admin.super-admin.database.tables") }}', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderTables(data.tables);
            }
        })
        .catch(error => console.error('Error loading tables:', error));
    }

    function renderTables(tables) {
        const tbody = document.getElementById('tables-list');
        tbody.innerHTML = '';

        tables.forEach(table => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="px-6 py-4 text-sm font-medium text-gray-900">${table.name}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${table.rows.toLocaleString()}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${table.size}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${new Date(table.created_at).toLocaleDateString()}</td>
                <td class="px-6 py-4 text-sm">
                    <div class="flex space-x-2">
                        <button onclick="browseTable('${table.name}')" class="text-blue-600 hover:text-blue-800">Browse</button>
                        <button onclick="optimizeTable('${table.name}')" class="text-green-600 hover:text-green-800">Optimize</button>
                        <button onclick="exportTable('${table.name}')" class="text-purple-600 hover:text-purple-800">Export</button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        });
    }

    function loadPerformanceCharts() {
        // Query Performance Chart
        const queryCtx = document.getElementById('queryPerformanceChart').getContext('2d');
        new Chart(queryCtx, {
            type: 'line',
            data: {
                labels: ['1h ago', '45m ago', '30m ago', '15m ago', 'Now'],
                datasets: [{
                    label: 'Query Time (ms)',
                    data: [45, 52, 48, 61, 55],
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Connection Chart
        const connCtx = document.getElementById('connectionChart').getContext('2d');
        new Chart(connCtx, {
            type: 'doughnut',
            data: {
                labels: ['Active', 'Idle', 'Sleeping'],
                datasets: [{
                    data: [25, 15, 5],
                    backgroundColor: [
                        '#10B981',
                        '#F59E0B',
                        '#6B7280'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Event listeners for database actions
    document.getElementById('optimize-db').addEventListener('click', function() {
        if (confirm('This will optimize all database tables. Continue?')) {
            fetch('{{ route("admin.super-admin.database.optimize") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Database optimization completed successfully!');
                }
            })
            .catch(error => console.error('Error:', error));
        }
    });

    document.getElementById('backup-db').addEventListener('click', function() {
        window.open('{{ route("admin.super-admin.database.backup") }}', '_blank');
    });

    document.getElementById('execute-query').addEventListener('click', function() {
        const query = document.getElementById('sql-query').value.trim();
        if (!query) {
            alert('Please enter a SQL query');
            return;
        }

        if (confirm('Are you sure you want to execute this query?')) {
            fetch('{{ route("admin.super-admin.database.query") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ query: query })
            })
            .then(response => response.json())
            .then(data => {
                displayQueryResults(data);
            })
            .catch(error => {
                console.error('Error:', error);
                displayQueryResults({ success: false, message: 'Query execution failed' });
            });
        }
    });

    function displayQueryResults(data) {
        const output = document.getElementById('query-output');
        
        if (data.success) {
            if (data.results && data.results.length > 0) {
                let html = '<div class="overflow-x-auto"><table class="min-w-full divide-y divide-gray-200">';
                
                // Headers
                html += '<thead class="bg-gray-50"><tr>';
                Object.keys(data.results[0]).forEach(key => {
                    html += `<th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">${key}</th>`;
                });
                html += '</tr></thead>';
                
                // Data
                html += '<tbody class="bg-white divide-y divide-gray-200">';
                data.results.forEach(row => {
                    html += '<tr>';
                    Object.values(row).forEach(value => {
                        html += `<td class="px-4 py-2 text-sm text-gray-900">${value || ''}</td>`;
                    });
                    html += '</tr>';
                });
                html += '</tbody></table></div>';
                
                html += `<div class="mt-4 text-sm text-gray-500">
                    Query executed successfully. ${data.results.length} rows returned.
                    <br>Execution time: ${data.execution_time || 'N/A'}
                </div>`;
                
                output.innerHTML = html;
            } else {
                output.innerHTML = `<div class="text-green-600">
                    <i class="fas fa-check mr-2"></i>Query executed successfully. 
                    ${data.affected_rows || 0} rows affected.
                    <br><span class="text-sm text-gray-500">Execution time: ${data.execution_time || 'N/A'}</span>
                </div>`;
            }
        } else {
            output.innerHTML = `<div class="text-red-600">
                <i class="fas fa-exclamation-triangle mr-2"></i>Error: ${data.message || 'Unknown error occurred'}
            </div>`;
        }
    }

    // Initialize the first tab
    switchTab('tables');

    // Global functions
    window.browseTable = function(tableName) {
        document.getElementById('sql-query').value = `SELECT * FROM ${tableName} LIMIT 100;`;
        switchTab('queries');
        document.getElementById('execute-query').click();
    };

    window.optimizeTable = function(tableName) {
        if (confirm(`Optimize table ${tableName}?`)) {
            fetch('{{ route("admin.super-admin.database.optimize-table") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ table: tableName })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Table ${tableName} optimized successfully!`);
                    loadTables();
                }
            })
            .catch(error => console.error('Error:', error));
        }
    };

    window.exportTable = function(tableName) {
        window.open(`{{ route('admin.super-admin.database.export-table', '') }}/${tableName}`, '_blank');
    };
});
</script>
@endsection