@extends('layouts.admin')

@section('title', 'Security Center')

@section('content')
<div class="space-y-6">
    <!-- Security Overview -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h1 class="text-2xl font-semibold text-gray-900">Security Center</h1>
            <p class="text-gray-600 mt-2">Monitor and manage system security, threats, and access controls</p>
        </div>

        <!-- Security Status Cards -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100">Security Score</p>
                            <p class="text-3xl font-bold" id="security-score">95%</p>
                        </div>
                        <i class="fas fa-shield-alt text-4xl text-green-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-red-500 to-red-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-red-100">Active Threats</p>
                            <p class="text-3xl font-bold" id="active-threats">2</p>
                        </div>
                        <i class="fas fa-exclamation-triangle text-4xl text-red-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100">Failed Logins (24h)</p>
                            <p class="text-3xl font-bold" id="failed-logins">12</p>
                        </div>
                        <i class="fas fa-ban text-4xl text-blue-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100">Blocked IPs</p>
                            <p class="text-3xl font-bold" id="blocked-ips">8</p>
                        </div>
                        <i class="fas fa-ban text-4xl text-purple-200"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Security Tabs -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8" aria-label="Tabs">
                <button class="security-tab active py-4 px-1 border-b-2 font-medium text-sm" data-tab="threats">
                    <i class="fas fa-bug mr-2"></i>Threat Detection
                </button>
                <button class="security-tab py-4 px-1 border-b-2 font-medium text-sm" data-tab="access">
                    <i class="fas fa-key mr-2"></i>Access Control
                </button>
                <button class="security-tab py-4 px-1 border-b-2 font-medium text-sm" data-tab="audit">
                    <i class="fas fa-clipboard-list mr-2"></i>Security Audit
                </button>
                <button class="security-tab py-4 px-1 border-b-2 font-medium text-sm" data-tab="firewall">
                    <i class="fas fa-shield text-blue-600 mr-2"></i>Firewall Rules
                </button>
            </nav>
        </div>

        <!-- Threat Detection Tab -->
        <div id="threats-content" class="tab-content p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Threats -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Threats</h3>
                        <button id="scan-threats" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">
                            <i class="fas fa-search mr-2"></i>Scan Now
                        </button>
                    </div>
                    <div id="threats-list" class="space-y-3">
                        <div class="flex items-start space-x-3 p-3 bg-white rounded-lg border border-red-200">
                            <div class="w-3 h-3 bg-red-500 rounded-full mt-1"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Suspicious Login Pattern</p>
                                <p class="text-xs text-gray-500">IP: 192.168.1.100 - Multiple failed attempts</p>
                                <p class="text-xs text-gray-400">2 minutes ago</p>
                            </div>
                            <button class="text-red-600 hover:text-red-800">
                                <i class="fas fa-ban"></i>
                            </button>
                        </div>
                        <div class="flex items-start space-x-3 p-3 bg-white rounded-lg border border-yellow-200">
                            <div class="w-3 h-3 bg-yellow-500 rounded-full mt-1"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Unusual File Access</p>
                                <p class="text-xs text-gray-500">User: admin@example.com - Config files</p>
                                <p class="text-xs text-gray-400">15 minutes ago</p>
                            </div>
                            <button class="text-yellow-600 hover:text-yellow-800">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Threat Analysis -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Threat Analysis</h3>
                    <canvas id="threatChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Access Control Tab -->
        <div id="access-content" class="tab-content p-6 hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Active Sessions -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Active Sessions</h3>
                        <button id="refresh-sessions" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                            <i class="fas fa-sync-alt mr-2"></i>Refresh
                        </button>
                    </div>
                    <div id="active-sessions" class="space-y-3">
                        <!-- Sessions will be loaded here -->
                    </div>
                </div>

                <!-- Access Permissions -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Role Permissions</h3>
                        <button id="manage-permissions" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                            <i class="fas fa-cog mr-2"></i>Manage
                        </button>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-white rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">Super Admin</p>
                                <p class="text-sm text-gray-500">Full system access</p>
                            </div>
                            <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">All Permissions</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">Admin</p>
                                <p class="text-sm text-gray-500">Limited admin access</p>
                            </div>
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">15 Permissions</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">Customer</p>
                                <p class="text-sm text-gray-500">Basic user access</p>
                            </div>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">5 Permissions</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Audit Tab -->
        <div id="audit-content" class="tab-content p-6 hidden">
            <div class="space-y-6">
                <!-- Audit Controls -->
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Security Audit Log</h3>
                        <p class="text-gray-600">Monitor all security-related events and actions</p>
                    </div>
                    <div class="flex space-x-2">
                        <button id="export-audit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                            <i class="fas fa-download mr-2"></i>Export
                        </button>
                        <button id="clear-audit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">
                            <i class="fas fa-trash mr-2"></i>Clear Old Logs
                        </button>
                    </div>
                </div>

                <!-- Audit Filters -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <select id="audit-event-filter" class="px-3 py-2 border border-gray-300 rounded-md">
                            <option value="">All Events</option>
                            <option value="login">Login Events</option>
                            <option value="permission">Permission Changes</option>
                            <option value="data">Data Access</option>
                            <option value="system">System Changes</option>
                        </select>
                        <select id="audit-user-filter" class="px-3 py-2 border border-gray-300 rounded-md">
                            <option value="">All Users</option>
                            <option value="admin">Admins Only</option>
                            <option value="customer">Customers Only</option>
                        </select>
                        <input type="date" id="audit-date-filter" class="px-3 py-2 border border-gray-300 rounded-md">
                        <button id="apply-audit-filters" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Apply</button>
                    </div>
                </div>

                <!-- Audit Log Table -->
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                                </tr>
                            </thead>
                            <tbody id="audit-table-body" class="bg-white divide-y divide-gray-200">
                                <!-- Audit entries will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Firewall Rules Tab -->
        <div id="firewall-content" class="tab-content p-6 hidden">
            <div class="space-y-6">
                <!-- Firewall Controls -->
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Firewall Rules</h3>
                        <p class="text-gray-600">Configure IP blocking and access restrictions</p>
                    </div>
                    <div class="flex space-x-2">
                        <button id="add-firewall-rule" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                            <i class="fas fa-plus mr-2"></i>Add Rule
                        </button>
                        <button id="import-rules" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                            <i class="fas fa-upload mr-2"></i>Import
                        </button>
                    </div>
                </div>

                <!-- Active Firewall Rules -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h4 class="text-md font-semibold text-gray-900 mb-4">Active Rules</h4>
                    <div id="firewall-rules" class="space-y-3">
                        <div class="flex items-center justify-between p-4 bg-white rounded-lg border">
                            <div class="flex items-center space-x-4">
                                <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                                <div>
                                    <p class="font-medium text-gray-900">Block IP Range: 192.168.1.0/24</p>
                                    <p class="text-sm text-gray-500">Suspicious activity detected</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Block</span>
                                <button class="text-gray-400 hover:text-red-600">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center justify-between p-4 bg-white rounded-lg border">
                            <div class="flex items-center space-x-4">
                                <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                                <div>
                                    <p class="font-medium text-gray-900">Allow Admin Access: 203.45.67.89</p>
                                    <p class="text-sm text-gray-500">Trusted admin IP</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Allow</span>
                                <button class="text-gray-400 hover:text-red-600">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rate Limiting -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-md font-semibold text-gray-900 mb-4">Rate Limiting</h4>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-700">Login Attempts</span>
                                <span class="font-medium">5 per minute</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-700">API Requests</span>
                                <span class="font-medium">100 per minute</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-700">File Uploads</span>
                                <span class="font-medium">10 per hour</span>
                            </div>
                            <button class="w-full mt-4 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                Configure Limits
                            </button>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <h4 class="text-md font-semibold text-gray-900 mb-4">Geographic Restrictions</h4>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-700">Blocked Countries</span>
                                <span class="font-medium">3 countries</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-700">Admin Access Regions</span>
                                <span class="font-medium">Restricted</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-700">VPN Detection</span>
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Enabled</span>
                            </div>
                            <button class="w-full mt-4 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                Manage Regions
                            </button>
                        </div>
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
    document.querySelectorAll('.security-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            switchTab(targetTab);
        });
    });

    function switchTab(targetTab) {
        // Remove active class from all tabs
        document.querySelectorAll('.security-tab').forEach(tab => {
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
        if (targetTab === 'threats') {
            loadThreatData();
        } else if (targetTab === 'access') {
            loadAccessData();
        } else if (targetTab === 'audit') {
            loadAuditData();
        } else if (targetTab === 'firewall') {
            loadFirewallData();
        }
    }

    // Initialize threat chart
    function initThreatChart() {
        const ctx = document.getElementById('threatChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Safe', 'Low Risk', 'Medium Risk', 'High Risk'],
                datasets: [{
                    data: [75, 15, 7, 3],
                    backgroundColor: [
                        '#10B981',
                        '#F59E0B',
                        '#F97316',
                        '#EF4444'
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

    function loadThreatData() {
        initThreatChart();
        // Load real threat data here
    }

    function loadAccessData() {
        fetch('{{ route("admin.super-admin.security.sessions") }}', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderActiveSessions(data.sessions);
            }
        })
        .catch(error => console.error('Error loading access data:', error));
    }

    function loadAuditData() {
        fetch('{{ route("admin.super-admin.security.audit") }}', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderAuditLog(data.logs);
            }
        })
        .catch(error => console.error('Error loading audit data:', error));
    }

    function loadFirewallData() {
        // Load firewall rules data
    }

    function renderActiveSessions(sessions) {
        const container = document.getElementById('active-sessions');
        container.innerHTML = '';

        sessions.forEach(session => {
            const sessionDiv = document.createElement('div');
            sessionDiv.className = 'flex items-center justify-between p-3 bg-white rounded-lg border';
            sessionDiv.innerHTML = `
                <div class="flex items-center space-x-3">
                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                    <div>
                        <p class="font-medium text-gray-900">${session.user_name}</p>
                        <p class="text-sm text-gray-500">${session.ip_address} • ${session.user_agent.substring(0, 30)}...</p>
                    </div>
                </div>
                <button onclick="terminateSession('${session.id}')" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(sessionDiv);
        });
    }

    function renderAuditLog(logs) {
        const tbody = document.getElementById('audit-table-body');
        tbody.innerHTML = '';

        logs.forEach(log => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="px-6 py-4 text-sm text-gray-900">${log.event}</td>
                <td class="px-6 py-4 text-sm text-gray-900">${log.user_name || 'System'}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${log.details}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${log.ip_address}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${new Date(log.created_at).toLocaleString()}</td>
            `;
            tbody.appendChild(row);
        });
    }

    // Initialize the first tab
    switchTab('threats');

    // Event listeners for security actions
    document.getElementById('scan-threats').addEventListener('click', function() {
        // Implement threat scanning
        alert('Threat scan initiated...');
    });

    document.getElementById('refresh-sessions').addEventListener('click', function() {
        loadAccessData();
    });

    document.getElementById('export-audit').addEventListener('click', function() {
        window.open('{{ route("admin.super-admin.security.export-audit") }}', '_blank');
    });

    // Global functions
    window.terminateSession = function(sessionId) {
        if (confirm('Are you sure you want to terminate this session?')) {
            fetch(`{{ route('admin.super-admin.security.terminate-session', '') }}/${sessionId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadAccessData();
                }
            })
            .catch(error => console.error('Error:', error));
        }
    };

    // Auto-refresh security data every 60 seconds
    setInterval(function() {
        loadThreatData();
        updateSecurityStats();
    }, 60000);

    function updateSecurityStats() {
        fetch('{{ route("admin.super-admin.security.stats") }}', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('security-score').textContent = data.stats.security_score + '%';
                document.getElementById('active-threats').textContent = data.stats.active_threats;
                document.getElementById('failed-logins').textContent = data.stats.failed_logins;
                document.getElementById('blocked-ips').textContent = data.stats.blocked_ips;
            }
        })
        .catch(error => console.error('Error:', error));
    }
});
</script>
@endsection