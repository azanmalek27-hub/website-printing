@extends('layouts.admin')

@section('title', 'System Logs')

@section('content')
<div class="space-y-6">
    <!-- Logs Overview -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">System Logs</h1>
                    <p class="text-gray-600 mt-2">Monitor system activity, errors, and application logs</p>
                </div>
                <div class="flex space-x-2">
                    <button id="clear-logs" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">
                        <i class="fas fa-trash mr-2"></i>Clear Logs
                    </button>
                    <button id="export-logs" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                        <i class="fas fa-download mr-2"></i>Export
                    </button>
                    <button id="refresh-logs" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                </div>
            </div>
        </div>

        <!-- Log Stats Cards -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-r from-red-500 to-red-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-red-100">Errors (24h)</p>
                            <p class="text-3xl font-bold" id="error-count">{{ $logStats['errors'] ?? 0 }}</p>
                        </div>
                        <i class="fas fa-exclamation-circle text-4xl text-red-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-100">Warnings (24h)</p>
                            <p class="text-3xl font-bold" id="warning-count">{{ $logStats['warnings'] ?? 0 }}</p>
                        </div>
                        <i class="fas fa-exclamation-triangle text-4xl text-yellow-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100">Info Logs (24h)</p>
                            <p class="text-3xl font-bold" id="info-count">{{ $logStats['info'] ?? 0 }}</p>
                        </div>
                        <i class="fas fa-info-circle text-4xl text-blue-200"></i>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-gray-500 to-gray-600 text-white p-6 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-100">Log Files</p>
                            <p class="text-3xl font-bold" id="file-count">{{ $logStats['files'] ?? 0 }}</p>
                        </div>
                        <i class="fas fa-file-alt text-4xl text-gray-200"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Log Viewer -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8" aria-label="Tabs">
                <button class="log-tab active py-4 px-1 border-b-2 font-medium text-sm" data-tab="live">
                    <i class="fas fa-play-circle mr-2"></i>Live Logs
                </button>
                <button class="log-tab py-4 px-1 border-b-2 font-medium text-sm" data-tab="application">
                    <i class="fas fa-code mr-2"></i>Application
                </button>
                <button class="log-tab py-4 px-1 border-b-2 font-medium text-sm" data-tab="error">
                    <i class="fas fa-bug mr-2"></i>Error Logs
                </button>
                <button class="log-tab py-4 px-1 border-b-2 font-medium text-sm" data-tab="access">
                    <i class="fas fa-globe mr-2"></i>Access Logs
                </button>
                <button class="log-tab py-4 px-1 border-b-2 font-medium text-sm" data-tab="security">
                    <i class="fas fa-shield-alt mr-2"></i>Security Logs
                </button>
            </nav>
        </div>

        <!-- Live Logs Tab -->
        <div id="live-content" class="tab-content">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-4">
                        <h3 class="text-lg font-semibold text-gray-900">Live Log Stream</h3>
                        <div class="flex items-center space-x-2">
                            <div id="live-indicator" class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-sm text-gray-600">Live</span>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <button id="pause-live" class="bg-yellow-600 text-white px-3 py-1 rounded text-sm hover:bg-yellow-700">
                            <i class="fas fa-pause mr-1"></i>Pause
                        </button>
                        <button id="clear-live" class="bg-gray-600 text-white px-3 py-1 rounded text-sm hover:bg-gray-700">
                            <i class="fas fa-broom mr-1"></i>Clear
                        </button>
                    </div>
                </div>

                <!-- Log Filters -->
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <select id="level-filter" class="px-3 py-2 border border-gray-300 rounded-md text-sm">
                            <option value="">All Levels</option>
                            <option value="error">Error</option>
                            <option value="warning">Warning</option>
                            <option value="info">Info</option>
                            <option value="debug">Debug</option>
                        </select>
                        <select id="source-filter" class="px-3 py-2 border border-gray-300 rounded-md text-sm">
                            <option value="">All Sources</option>
                            <option value="laravel">Laravel</option>
                            <option value="apache">Apache</option>
                            <option value="mysql">MySQL</option>
                            <option value="custom">Custom</option>
                        </select>
                        <input type="text" id="search-filter" placeholder="Search logs..." class="px-3 py-2 border border-gray-300 rounded-md text-sm">
                        <button id="apply-filters" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm">Apply</button>
                    </div>
                </div>

                <!-- Live Log Display -->
                <div class="bg-gray-900 text-green-400 p-4 rounded-lg font-mono text-sm h-96 overflow-y-auto" id="live-log-display">
                    <div class="text-gray-500">Waiting for log entries...</div>
                </div>
            </div>
        </div>

        <!-- Application Logs Tab -->
        <div id="application-content" class="tab-content hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Application Logs</h3>
                    <div class="flex space-x-2">
                        <select id="app-date-filter" class="px-3 py-2 border border-gray-300 rounded-md text-sm">
                            <option value="today">Today</option>
                            <option value="yesterday">Yesterday</option>
                            <option value="week">Last Week</option>
                            <option value="month">Last Month</option>
                        </select>
                        <button id="load-app-logs" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm">Load</button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Level</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Context</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                            </tr>
                        </thead>
                        <tbody id="app-logs-table" class="bg-white divide-y divide-gray-200">
                            <!-- Application logs will be loaded here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Error Logs Tab -->
        <div id="error-content" class="tab-content hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Error Logs</h3>
                    <div class="flex space-x-2">
                        <select id="error-severity" class="px-3 py-2 border border-gray-300 rounded-md text-sm">
                            <option value="">All Severities</option>
                            <option value="critical">Critical</option>
                            <option value="error">Error</option>
                            <option value="warning">Warning</option>
                        </select>
                        <button id="load-error-logs" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm">Load</button>
                    </div>
                </div>

                <div id="error-logs-container" class="space-y-4">
                    <!-- Error logs will be displayed here -->
                </div>
            </div>
        </div>

        <!-- Access Logs Tab -->
        <div id="access-content" class="tab-content hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Access Logs</h3>
                    <div class="flex space-x-2">
                        <select id="access-status" class="px-3 py-2 border border-gray-300 rounded-md text-sm">
                            <option value="">All Status</option>
                            <option value="200">200 (Success)</option>
                            <option value="404">404 (Not Found)</option>
                            <option value="500">500 (Server Error)</option>
                            <option value="403">403 (Forbidden)</option>
                        </select>
                        <input type="text" id="access-ip" placeholder="Filter by IP..." class="px-3 py-2 border border-gray-300 rounded-md text-sm">
                        <button id="load-access-logs" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm">Load</button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">URL</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User Agent</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                            </tr>
                        </thead>
                        <tbody id="access-logs-table" class="bg-white divide-y divide-gray-200">
                            <!-- Access logs will be loaded here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Security Logs Tab -->
        <div id="security-content" class="tab-content hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Security Logs</h3>
                    <div class="flex space-x-2">
                        <select id="security-type" class="px-3 py-2 border border-gray-300 rounded-md text-sm">
                            <option value="">All Events</option>
                            <option value="login">Login Attempts</option>
                            <option value="permission">Permission Changes</option>
                            <option value="blocked">Blocked Requests</option>
                            <option value="suspicious">Suspicious Activity</option>
                        </select>
                        <button id="load-security-logs" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 text-sm">Load</button>
                    </div>
                </div>

                <div id="security-logs-container" class="space-y-4">
                    <!-- Security logs will be displayed here -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let liveLogInterval;
    let isLivePaused = false;

    // Tab switching functionality
    document.querySelectorAll('.log-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            switchTab(targetTab);
        });
    });

    function switchTab(targetTab) {
        // Stop live logs when switching away
        if (liveLogInterval) {
            clearInterval(liveLogInterval);
            liveLogInterval = null;
        }

        // Remove active class from all tabs
        document.querySelectorAll('.log-tab').forEach(tab => {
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
        if (targetTab === 'live') {
            startLiveLogs();
        } else if (targetTab === 'application') {
            loadApplicationLogs();
        } else if (targetTab === 'error') {
            loadErrorLogs();
        } else if (targetTab === 'access') {
            loadAccessLogs();
        } else if (targetTab === 'security') {
            loadSecurityLogs();
        }
    }

    function startLiveLogs() {
        if (!isLivePaused) {
            liveLogInterval = setInterval(fetchLiveLogs, 2000);
            fetchLiveLogs(); // Initial load
        }
    }

    function fetchLiveLogs() {
        const levelFilter = document.getElementById('level-filter').value;
        const sourceFilter = document.getElementById('source-filter').value;
        const searchFilter = document.getElementById('search-filter').value;

        const params = new URLSearchParams({
            level: levelFilter,
            source: sourceFilter,
            search: searchFilter
        });

        fetch(`{{ route('admin.super-admin.logs.live') }}?${params}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateLiveLogDisplay(data.logs);
            }
        })
        .catch(error => console.error('Error fetching live logs:', error));
    }

    function updateLiveLogDisplay(logs) {
        const display = document.getElementById('live-log-display');
        
        logs.forEach(log => {
            const logEntry = document.createElement('div');
            logEntry.className = 'mb-1';
            logEntry.innerHTML = `
                <span class="text-gray-400">[${log.timestamp}]</span>
                <span class="${getLogLevelClass(log.level)}">${log.level.toUpperCase()}</span>
                <span class="text-white">${log.message}</span>
            `;
            display.appendChild(logEntry);
        });

        // Keep only the last 100 entries
        while (display.children.length > 100) {
            display.removeChild(display.firstChild);
        }

        // Auto scroll to bottom
        display.scrollTop = display.scrollHeight;
    }

    function getLogLevelClass(level) {
        switch(level.toLowerCase()) {
            case 'error': return 'text-red-400 font-bold';
            case 'warning': return 'text-yellow-400 font-bold';
            case 'info': return 'text-blue-400 font-bold';
            case 'debug': return 'text-gray-300';
            default: return 'text-white';
        }
    }

    function loadApplicationLogs() {
        const dateFilter = document.getElementById('app-date-filter').value;
        
        fetch(`{{ route('admin.super-admin.logs.application') }}?date=${dateFilter}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderApplicationLogs(data.logs);
            }
        })
        .catch(error => console.error('Error loading application logs:', error));
    }

    function renderApplicationLogs(logs) {
        const tbody = document.getElementById('app-logs-table');
        tbody.innerHTML = '';

        logs.forEach(log => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="px-6 py-4 text-sm">
                    <span class="px-2 py-1 text-xs rounded-full ${getLogLevelBadge(log.level)}">${log.level}</span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-900">${log.message.substring(0, 100)}${log.message.length > 100 ? '...' : ''}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${log.context || '-'}</td>
                <td class="px-6 py-4 text-sm text-gray-500">${new Date(log.timestamp).toLocaleString()}</td>
            `;
            tbody.appendChild(row);
        });
    }

    function getLogLevelBadge(level) {
        switch(level.toLowerCase()) {
            case 'error': return 'bg-red-100 text-red-800';
            case 'warning': return 'bg-yellow-100 text-yellow-800';
            case 'info': return 'bg-blue-100 text-blue-800';
            case 'debug': return 'bg-gray-100 text-gray-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    }

    function loadErrorLogs() {
        const severity = document.getElementById('error-severity').value;
        
        fetch(`{{ route('admin.super-admin.logs.errors') }}?severity=${severity}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderErrorLogs(data.logs);
            }
        })
        .catch(error => console.error('Error loading error logs:', error));
    }

    function renderErrorLogs(logs) {
        const container = document.getElementById('error-logs-container');
        container.innerHTML = '';

        logs.forEach(log => {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'bg-red-50 border border-red-200 rounded-lg p-4';
            errorDiv.innerHTML = `
                <div class="flex items-start justify-between">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-exclamation-triangle text-red-500 mt-1"></i>
                        <div>
                            <p class="font-medium text-red-900">${log.message}</p>
                            <p class="text-sm text-red-700 mt-1">${log.file}:${log.line}</p>
                            <p class="text-xs text-red-600 mt-2">${new Date(log.timestamp).toLocaleString()}</p>
                        </div>
                    </div>
                    <button onclick="showErrorDetails('${log.id}')" class="text-red-600 hover:text-red-800">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            `;
            container.appendChild(errorDiv);
        });
    }

    function loadAccessLogs() {
        const status = document.getElementById('access-status').value;
        const ip = document.getElementById('access-ip').value;
        
        const params = new URLSearchParams({
            status: status,
            ip: ip
        });

        fetch(`{{ route('admin.super-admin.logs.access') }}?${params}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderAccessLogs(data.logs);
            }
        })
        .catch(error => console.error('Error loading access logs:', error));
    }

    function renderAccessLogs(logs) {
        const tbody = document.getElementById('access-logs-table');
        tbody.innerHTML = '';

        logs.forEach(log => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="px-6 py-4 text-sm text-gray-900">${log.ip}</td>
                <td class="px-6 py-4 text-sm">
                    <span class="px-2 py-1 text-xs rounded-full ${getMethodBadge(log.method)}">${log.method}</span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-900">${log.url}</td>
                <td class="px-6 py-4 text-sm">
                    <span class="px-2 py-1 text-xs rounded-full ${getStatusBadge(log.status)}">${log.status}</span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">${log.user_agent.substring(0, 50)}...</td>
                <td class="px-6 py-4 text-sm text-gray-500">${new Date(log.timestamp).toLocaleString()}</td>
            `;
            tbody.appendChild(row);
        });
    }

    function getMethodBadge(method) {
        switch(method) {
            case 'GET': return 'bg-green-100 text-green-800';
            case 'POST': return 'bg-blue-100 text-blue-800';
            case 'PUT': return 'bg-yellow-100 text-yellow-800';
            case 'DELETE': return 'bg-red-100 text-red-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    }

    function getStatusBadge(status) {
        if (status >= 200 && status < 300) return 'bg-green-100 text-green-800';
        if (status >= 300 && status < 400) return 'bg-blue-100 text-blue-800';
        if (status >= 400 && status < 500) return 'bg-yellow-100 text-yellow-800';
        if (status >= 500) return 'bg-red-100 text-red-800';
        return 'bg-gray-100 text-gray-800';
    }

    function loadSecurityLogs() {
        const type = document.getElementById('security-type').value;
        
        fetch(`{{ route('admin.super-admin.logs.security') }}?type=${type}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderSecurityLogs(data.logs);
            }
        })
        .catch(error => console.error('Error loading security logs:', error));
    }

    function renderSecurityLogs(logs) {
        const container = document.getElementById('security-logs-container');
        container.innerHTML = '';

        logs.forEach(log => {
            const securityDiv = document.createElement('div');
            securityDiv.className = `bg-${getSecurityColor(log.severity)}-50 border border-${getSecurityColor(log.severity)}-200 rounded-lg p-4`;
            securityDiv.innerHTML = `
                <div class="flex items-start justify-between">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-shield-alt text-${getSecurityColor(log.severity)}-500 mt-1"></i>
                        <div>
                            <p class="font-medium text-${getSecurityColor(log.severity)}-900">${log.event}</p>
                            <p class="text-sm text-${getSecurityColor(log.severity)}-700 mt-1">${log.description}</p>
                            <p class="text-xs text-${getSecurityColor(log.severity)}-600 mt-2">
                                IP: ${log.ip} • ${new Date(log.timestamp).toLocaleString()}
                            </p>
                        </div>
                    </div>
                    <span class="px-2 py-1 text-xs rounded-full bg-${getSecurityColor(log.severity)}-100 text-${getSecurityColor(log.severity)}-800">
                        ${log.severity}
                    </span>
                </div>
            `;
            container.appendChild(securityDiv);
        });
    }

    function getSecurityColor(severity) {
        switch(severity) {
            case 'high': return 'red';
            case 'medium': return 'yellow';
            case 'low': return 'blue';
            default: return 'gray';
        }
    }

    // Event listeners
    document.getElementById('pause-live').addEventListener('click', function() {
        isLivePaused = !isLivePaused;
        if (isLivePaused) {
            clearInterval(liveLogInterval);
            this.innerHTML = '<i class="fas fa-play mr-1"></i>Resume';
            this.classList.replace('bg-yellow-600', 'bg-green-600');
            this.classList.replace('hover:bg-yellow-700', 'hover:bg-green-700');
            document.getElementById('live-indicator').classList.remove('animate-pulse');
        } else {
            startLiveLogs();
            this.innerHTML = '<i class="fas fa-pause mr-1"></i>Pause';
            this.classList.replace('bg-green-600', 'bg-yellow-600');
            this.classList.replace('hover:bg-green-700', 'hover:bg-yellow-700');
            document.getElementById('live-indicator').classList.add('animate-pulse');
        }
    });

    document.getElementById('clear-live').addEventListener('click', function() {
        document.getElementById('live-log-display').innerHTML = '<div class="text-gray-500">Log display cleared...</div>';
    });

    document.getElementById('clear-logs').addEventListener('click', function() {
        if (confirm('Are you sure you want to clear all logs? This action cannot be undone.')) {
            fetch('{{ route("admin.super-admin.logs.clear") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Logs cleared successfully!');
                    location.reload();
                }
            })
            .catch(error => console.error('Error:', error));
        }
    });

    document.getElementById('export-logs').addEventListener('click', function() {
        window.open('{{ route("admin.super-admin.logs.export") }}', '_blank');
    });

    // Load event listeners for individual tabs
    document.getElementById('load-app-logs').addEventListener('click', loadApplicationLogs);
    document.getElementById('load-error-logs').addEventListener('click', loadErrorLogs);
    document.getElementById('load-access-logs').addEventListener('click', loadAccessLogs);
    document.getElementById('load-security-logs').addEventListener('click', loadSecurityLogs);

    // Initialize the first tab
    switchTab('live');

    // Global functions
    window.showErrorDetails = function(errorId) {
        // Implementation for showing error details in a modal
        alert('Error details functionality would be implemented here');
    };
});
</script>
@endsection