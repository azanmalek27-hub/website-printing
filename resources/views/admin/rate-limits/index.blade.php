@extends('layouts.admin')

@section('title', 'Rate Limiting Dashboard')

@section('content')
<div class="flex-1 overflow-hidden">
    <div class="flex flex-col h-full">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">Rate Limiting Dashboard</h1>
                        <p class="text-sm text-gray-600">Monitor and manage API rate limiting and security</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.rate-limits.settings') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-cog mr-2"></i>
                            Settings
                        </a>
                        <button onclick="testRateLimit()" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-vial mr-2"></i>
                            Test Limits
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-auto p-6">
            <!-- Rate Limit Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-shield-alt text-2xl text-green-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Active Limits</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['active_limits'] ?? 5 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-2xl text-red-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Violations Today</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['violations_today'] ?? 12 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-ban text-2xl text-orange-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Blocked IPs</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['blocked_ips'] ?? 3 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock text-2xl text-blue-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Avg Response</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['avg_response'] ?? '125ms' }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rate Limit Rules -->
            <div class="bg-white shadow rounded-lg mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Active Rate Limit Rules</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rule</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Endpoint</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Limit</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Window</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">API Authentication</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">/api/auth/*</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">5 requests</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">1 minute</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Active
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                    <button class="text-red-600 hover:text-red-900">Disable</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">File Upload</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">/artwork-files</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">10 requests</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">1 hour</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Active
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                    <button class="text-red-600 hover:text-red-900">Disable</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">General API</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">/api/*</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">100 requests</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">1 minute</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Active
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                                    <button class="text-red-600 hover:text-red-900">Disable</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Violations -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-900">Recent Violations</h3>
                            <a href="{{ route('admin.rate-limits.violators') }}" class="text-sm text-blue-600 hover:text-blue-900">View All</a>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @forelse($recentViolations ?? [] as $violation)
                            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $violation['ip'] ?? '192.168.1.100' }}</div>
                                        <div class="text-xs text-gray-500">{{ $violation['rule'] ?? 'API Authentication' }} - {{ $violation['time'] ?? '5 min ago' }}</div>
                                    </div>
                                </div>
                                <button onclick="blockIP('{{ $violation['ip'] ?? '192.168.1.100' }}')" class="text-red-600 hover:text-red-900 text-sm">
                                    Block
                                </button>
                            </div>
                            @empty
                            <div class="text-center py-4">
                                <i class="fas fa-shield-alt text-4xl text-green-500 mb-2"></i>
                                <div class="text-sm text-gray-500">No recent violations</div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Blocked IPs</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @forelse($blockedIPs ?? [] as $ip)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-ban text-red-500 mr-3"></i>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $ip['address'] ?? '10.0.0.1' }}</div>
                                        <div class="text-xs text-gray-500">Blocked {{ $ip['blocked_at'] ?? '2 hours ago' }}</div>
                                    </div>
                                </div>
                                <button onclick="unblockIP('{{ $ip['address'] ?? '10.0.0.1' }}')" class="text-green-600 hover:text-green-900 text-sm">
                                    Unblock
                                </button>
                            </div>
                            @empty
                            <div class="text-center py-4">
                                <i class="fas fa-check-circle text-4xl text-green-500 mb-2"></i>
                                <div class="text-sm text-gray-500">No blocked IPs</div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <button onclick="checkIPStatus()" class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-search text-2xl text-blue-500 mb-2"></i>
                                <h4 class="font-medium text-gray-900">Check IP Status</h4>
                                <p class="text-sm text-gray-500">Verify if an IP is blocked</p>
                            </div>
                        </button>

                        <button onclick="clearRateLimits()" class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 transition-colors">
                            <div class="text-center">
                                <i class="fas fa-refresh text-2xl text-green-500 mb-2"></i>
                                <h4 class="font-medium text-gray-900">Clear Limits</h4>
                                <p class="text-sm text-gray-500">Reset all rate limit counters</p>
                            </div>
                        </button>

                        <a href="{{ route('admin.rate-limits.export') }}" class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 transition-colors text-center">
                            <div class="text-center">
                                <i class="fas fa-download text-2xl text-purple-500 mb-2"></i>
                                <h4 class="font-medium text-gray-900">Export Stats</h4>
                                <p class="text-sm text-gray-500">Download rate limit statistics</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Check IP Modal -->
<div id="checkIPModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Check IP Status</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">IP Address</label>
                    <input type="text" id="checkIPInput" placeholder="192.168.1.1" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div id="ipStatusResult" class="hidden p-3 rounded-md"></div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="closeCheckIPModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-md">
                    Cancel
                </button>
                <button type="button" onclick="performIPCheck()" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 border border-transparent rounded-md">
                    Check Status
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function testRateLimit() {
    fetch('{{ route("admin.rate-limits.test") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        }
    }).then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Rate limit test completed successfully');
        } else {
            alert('Rate limit test failed: ' + (data.message || 'Unknown error'));
        }
    }).catch(error => {
        console.error('Error:', error);
        alert('Error testing rate limits');
    });
}

function blockIP(ip) {
    if (confirm(`Block IP address ${ip}?`)) {
        fetch('{{ route("admin.rate-limits.blacklist-status") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ ip: ip, action: 'block' })
        }).then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error blocking IP: ' + (data.message || 'Unknown error'));
            }
        });
    }
}

function unblockIP(ip) {
    if (confirm(`Unblock IP address ${ip}?`)) {
        fetch('{{ route("admin.rate-limits.blacklist-status") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ ip: ip, action: 'unblock' })
        }).then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error unblocking IP: ' + (data.message || 'Unknown error'));
            }
        });
    }
}

function checkIPStatus() {
    document.getElementById('checkIPModal').classList.remove('hidden');
    document.getElementById('ipStatusResult').classList.add('hidden');
}

function closeCheckIPModal() {
    document.getElementById('checkIPModal').classList.add('hidden');
}

function performIPCheck() {
    const ip = document.getElementById('checkIPInput').value;
    if (!ip) {
        alert('Please enter an IP address');
        return;
    }

    fetch('{{ route("admin.rate-limits.check-status") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ ip: ip })
    }).then(response => response.json())
    .then(data => {
        const result = document.getElementById('ipStatusResult');
        result.classList.remove('hidden');
        
        if (data.blocked) {
            result.className = 'p-3 rounded-md bg-red-100 border border-red-300';
            result.innerHTML = `<div class="text-red-800"><strong>Blocked:</strong> ${data.reason || 'Rate limit violation'}</div>`;
        } else {
            result.className = 'p-3 rounded-md bg-green-100 border border-green-300';
            result.innerHTML = `<div class="text-green-800"><strong>Status:</strong> Not blocked</div>`;
        }
    }).catch(error => {
        console.error('Error:', error);
        alert('Error checking IP status');
    });
}

function clearRateLimits() {
    if (confirm('Clear all rate limit counters? This will reset all current limits.')) {
        fetch('{{ route("admin.rate-limits.clear") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        }).then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Rate limit counters cleared successfully');
                location.reload();
            } else {
                alert('Error clearing rate limits: ' + (data.message || 'Unknown error'));
            }
        });
    }
}
</script>
@endsection