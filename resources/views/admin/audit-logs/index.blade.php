@extends('layouts.admin')

@section('title', 'Audit Logs')

@section('content')
<div class="flex-1 overflow-hidden">
    <div class="flex flex-col h-full">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">Audit Logs</h1>
                        <p class="text-sm text-gray-600">Track system activities and security events</p>
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="cleanupLogs()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-trash mr-2"></i>
                            Cleanup Old Logs
                        </button>
                        <a href="{{ route('admin.audit-logs.statistics') }}" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-chart-bar mr-2"></i>
                            Statistics
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-auto p-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clipboard-list text-2xl text-blue-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Logs</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['total'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-calendar-day text-2xl text-green-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Today</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['today'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-2xl text-yellow-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Warnings</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['warnings'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-shield text-2xl text-purple-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Active Users</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['active_users'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white shadow rounded-lg mb-6">
                <div class="p-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Filters</h3>
                </div>
                <div class="p-6">
                    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Action</label>
                            <select name="action" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">All Actions</option>
                                <option value="create">Create</option>
                                <option value="update">Update</option>
                                <option value="delete">Delete</option>
                                <option value="login">Login</option>
                                <option value="logout">Logout</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Table</label>
                            <select name="table" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="">All Tables</option>
                                <option value="users">Users</option>
                                <option value="orders">Orders</option>
                                <option value="products">Products</option>
                                <option value="customers">Customers</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date Range</label>
                            <input type="date" name="date" value="{{ request('date') }}" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition-colors">
                                Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Audit Logs Table -->
            <div class="bg-white shadow rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Resource</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($auditLogs ?? [] as $log)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $log['created_at'] ?? now()->format('Y-m-d H:i:s') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-user text-gray-600 text-xs"></i>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $log['user']['name'] ?? 'System' }}</div>
                                            <div class="text-xs text-gray-500">{{ $log['user']['email'] ?? 'system@localhost' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if(($log['action'] ?? 'create') === 'create') bg-green-100 text-green-800
                                        @elseif(($log['action'] ?? '') === 'update') bg-blue-100 text-blue-800
                                        @elseif(($log['action'] ?? '') === 'delete') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($log['action'] ?? 'create') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ ucfirst($log['table_name'] ?? 'orders') }}</div>
                                    <div class="text-xs text-gray-500">ID: {{ $log['record_id'] ?? '1' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $log['ip_address'] ?? '127.0.0.1' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="viewLogDetails({{ $log['id'] ?? 1 }})" class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    No audit logs found.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    @if(isset($auditLogs) && method_exists($auditLogs, 'links'))
                        {{ $auditLogs->links() }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Log Details Modal -->
<div id="logDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-10 mx-auto p-5 border w-4/5 max-w-4xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Audit Log Details</h3>
                <button onclick="closeLogModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="logDetailsContent">
                <!-- Log details will be loaded here -->
            </div>
            <div class="flex justify-end mt-6">
                <button onclick="closeLogModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-md">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function viewLogDetails(id) {
    fetch(`{{ route('admin.audit-logs.show', '') }}/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const log = data.auditLog;
                document.getElementById('logDetailsContent').innerHTML = `
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Timestamp</label>
                                <div class="mt-1 text-sm text-gray-900">${log.created_at}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">User</label>
                                <div class="mt-1 text-sm text-gray-900">${log.user ? log.user.name : 'System'}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Action</label>
                                <div class="mt-1 text-sm text-gray-900">${log.action}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Table</label>
                                <div class="mt-1 text-sm text-gray-900">${log.table_name}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Record ID</label>
                                <div class="mt-1 text-sm text-gray-900">${log.record_id}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">IP Address</label>
                                <div class="mt-1 text-sm text-gray-900">${log.ip_address}</div>
                            </div>
                        </div>
                        
                        ${log.old_values ? `
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Old Values</label>
                            <div class="mt-1 p-3 bg-gray-50 rounded-md">
                                <pre class="text-xs text-gray-900">${JSON.stringify(log.old_values, null, 2)}</pre>
                            </div>
                        </div>
                        ` : ''}
                        
                        ${log.new_values ? `
                        <div>
                            <label class="block text-sm font-medium text-gray-700">New Values</label>
                            <div class="mt-1 p-3 bg-gray-50 rounded-md">
                                <pre class="text-xs text-gray-900">${JSON.stringify(log.new_values, null, 2)}</pre>
                            </div>
                        </div>
                        ` : ''}
                        
                        ${log.user_agent ? `
                        <div>
                            <label class="block text-sm font-medium text-gray-700">User Agent</label>
                            <div class="mt-1 text-sm text-gray-900 break-all">${log.user_agent}</div>
                        </div>
                        ` : ''}
                    </div>
                `;
                document.getElementById('logDetailsModal').classList.remove('hidden');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading log details');
        });
}

function closeLogModal() {
    document.getElementById('logDetailsModal').classList.add('hidden');
}

function cleanupLogs() {
    if (confirm('Delete all audit logs older than 30 days? This cannot be undone.')) {
        fetch('{{ route("admin.audit-logs.cleanup") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        }).then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
                alert('Audit logs cleanup completed');
            } else {
                alert('Error during cleanup');
            }
        });
    }
}
</script>
@endsection