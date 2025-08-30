@extends('layouts.admin')

@section('title', 'Data Export Management')

@section('content')
<div class="flex-1 overflow-hidden">
    <div class="flex flex-col h-full">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">Data Export Management</h1>
                        <p class="text-sm text-gray-600">Export data and manage export schedules</p>
                    </div>
                    <button onclick="openExportModal()" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        <i class="fas fa-download mr-2"></i>
                        New Export
                    </button>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-auto p-6">
            <!-- Export Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-download text-2xl text-blue-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Exports</dt>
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
                                <i class="fas fa-clock text-2xl text-yellow-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Scheduled</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['scheduled'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-2xl text-green-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Completed</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['completed'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-hdd text-2xl text-purple-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Storage Used</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['storage'] ?? '0 MB' }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Export Types -->
            <div class="bg-white shadow rounded-lg mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Quick Export</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <button onclick="quickExport('orders')" class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 transition-colors">
                            <div class="flex items-center">
                                <i class="fas fa-shopping-cart text-2xl text-blue-500 mr-4"></i>
                                <div class="text-left">
                                    <h4 class="font-medium text-gray-900">Orders</h4>
                                    <p class="text-sm text-gray-500">Export all order data</p>
                                </div>
                            </div>
                        </button>

                        <button onclick="quickExport('customers')" class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 transition-colors">
                            <div class="flex items-center">
                                <i class="fas fa-users text-2xl text-green-500 mr-4"></i>
                                <div class="text-left">
                                    <h4 class="font-medium text-gray-900">Customers</h4>
                                    <p class="text-sm text-gray-500">Export customer data</p>
                                </div>
                            </div>
                        </button>

                        <button onclick="quickExport('products')" class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 transition-colors">
                            <div class="flex items-center">
                                <i class="fas fa-box text-2xl text-purple-500 mr-4"></i>
                                <div class="text-left">
                                    <h4 class="font-medium text-gray-900">Products</h4>
                                    <p class="text-sm text-gray-500">Export product catalog</p>
                                </div>
                            </div>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Export History -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">Export History</h3>
                        <button onclick="cleanupExports()" class="text-red-600 hover:text-red-900 text-sm">
                            <i class="fas fa-trash mr-1"></i>
                            Cleanup Old Files
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">File</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($exports ?? [] as $export)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <i class="fas fa-file-csv text-green-500 mr-3"></i>
                                        <div class="text-sm font-medium text-gray-900">{{ $export['filename'] ?? 'export.csv' }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $export['type'] ?? 'CSV' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $export['size'] ?? '1.2 MB' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $export['created_at'] ?? '1 hour ago' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.exports.download', $export['filename'] ?? 'export.csv') }}" class="text-blue-600 hover:text-blue-900">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <button onclick="deleteExport('{{ $export['filename'] ?? 'export.csv' }}')" class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    No exports found. Create your first export above.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div id="exportModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-10 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Create Export</h3>
            <form method="POST" action="{{ route('admin.exports.export') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Data Type</label>
                        <select name="type" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select data type</option>
                            <option value="orders">Orders</option>
                            <option value="customers">Customers</option>
                            <option value="products">Products</option>
                            <option value="materials">Materials</option>
                            <option value="machines">Machines</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Format</label>
                        <select name="format" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="csv">CSV</option>
                            <option value="excel">Excel</option>
                            <option value="json">JSON</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date Range</label>
                        <div class="mt-1 flex space-x-2">
                            <input type="date" name="start_date" class="flex-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <input type="date" name="end_date" class="flex-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeExportModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-md">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 border border-transparent rounded-md">
                        Create Export
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openExportModal() {
    document.getElementById('exportModal').classList.remove('hidden');
}

function closeExportModal() {
    document.getElementById('exportModal').classList.add('hidden');
}

function quickExport(type) {
    if (confirm(`Export all ${type} data?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.exports.export") }}';
        
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        
        const typeInput = document.createElement('input');
        typeInput.type = 'hidden';
        typeInput.name = 'type';
        typeInput.value = type;
        
        const formatInput = document.createElement('input');
        formatInput.type = 'hidden';
        formatInput.name = 'format';
        formatInput.value = 'csv';
        
        form.appendChild(csrf);
        form.appendChild(typeInput);
        form.appendChild(formatInput);
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }
}

function deleteExport(filename) {
    if (confirm('Are you sure you want to delete this export?')) {
        fetch(`{{ route('admin.exports.delete', '') }}/${filename}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        }).then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error deleting export');
            }
        });
    }
}

function cleanupExports() {
    if (confirm('Delete all old export files? This cannot be undone.')) {
        fetch('{{ route("admin.exports.cleanup") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        }).then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
                alert('Export cleanup completed');
            } else {
                alert('Error during cleanup');
            }
        });
    }
}
</script>
@endsection