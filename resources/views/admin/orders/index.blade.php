@extends('layouts.admin')

@section('title', 'Pengurusan Pesanan')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Pengurusan Pesanan</h1>
        <p class="text-gray-600 mt-1">Urus semua pesanan pelanggan</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Jumlah Pesanan</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $statistics['total_orders'] ?? 0 }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-clipboard-list text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Menunggu Artwork</p>
                    <p class="text-2xl font-bold text-orange-600">{{ $statistics['pending_artwork'] ?? 0 }}</p>
                </div>
                <div class="p-3 bg-orange-100 rounded-full">
                    <i class="fas fa-palette text-orange-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Dalam Produksi</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $statistics['in_production'] ?? 0 }}</p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full">
                    <i class="fas fa-cogs text-purple-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Jumlah Hasil</p>
                    <p class="text-2xl font-bold text-green-600">RM {{ number_format($statistics['total_revenue'] ?? 0, 2) }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-chart-line text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nombor pesanan, nama, email..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="pending_artwork" {{ request('status') === 'pending_artwork' ? 'selected' : '' }}>Menunggu Artwork</option>
                    <option value="pending_payment" {{ request('status') === 'pending_payment' ? 'selected' : '' }}>Menunggu Bayaran</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Disahkan</option>
                    <option value="artwork_review" {{ request('status') === 'artwork_review' ? 'selected' : '' }}>Semakan Artwork</option>
                    <option value="artwork_approved" {{ request('status') === 'artwork_approved' ? 'selected' : '' }}>Artwork Diluluskan</option>
                    <option value="artwork_rejected" {{ request('status') === 'artwork_rejected' ? 'selected' : '' }}>Artwork Ditolak</option>
                    <option value="in_production" {{ request('status') === 'in_production' ? 'selected' : '' }}>Dalam Produksi</option>
                    <option value="quality_check" {{ request('status') === 'quality_check' ? 'selected' : '' }}>Pemeriksaan Kualiti</option>
                    <option value="ready_pickup" {{ request('status') === 'ready_pickup' ? 'selected' : '' }}>Sedia Ambil</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tarikh Mula</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tarikh Akhir</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center justify-center">
                    <i class="fas fa-search mr-2"></i> Cari
                </button>
                <a href="{{ route('admin.orders.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Bulk Actions -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
        <div class="flex flex-col lg:flex-row gap-4 justify-between items-start lg:items-center">
            <h3 class="text-lg font-semibold text-gray-900">Tindakan Pukal</h3>
            <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                <button onclick="selectAllOrders()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition flex items-center justify-center">
                    <i class="fas fa-check-square mr-2"></i> Pilih Semua
                </button>
                <button onclick="clearSelection()" class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 transition flex items-center justify-center">
                    <i class="fas fa-square mr-2"></i> Kosongkan
                </button>
                <button onclick="openBulkStatusModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center justify-center">
                    <i class="fas fa-edit mr-2"></i> Kemaskini Status
                </button>
                <a href="{{ route('admin.orders.export') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" 
                   class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center justify-center">
                    <i class="fas fa-download mr-2"></i> Eksport CSV
                </a>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">
                            <input type="checkbox" id="selectAllCheckbox" class="rounded">
                        </th>
                        <th class="px-4 py-3 text-left font-medium text-gray-900">Nombor Pesanan</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-900">Pelanggan</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-900">Produk</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-900">Status</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-900">Jumlah</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-900">Tarikh</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-900">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <input type="checkbox" name="order_ids[]" value="{{ $order->id }}" class="order-checkbox rounded">
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline font-medium">
                                {{ $order->order_number }}
                            </a>
                        </td>
                        <td class="px-4 py-3">
                            <div>
                                <p class="font-medium text-gray-900">{{ $order->user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $order->user->email }}</p>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div>
                                @foreach($order->orderItems->take(2) as $item)
                                <p class="text-sm text-gray-900">{{ $item->product->name }} ({{ $item->quantity }}x)</p>
                                @endforeach
                                @if($order->orderItems->count() > 2)
                                <p class="text-xs text-gray-500">+{{ $order->orderItems->count() - 2 }} lagi</p>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full font-medium
                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 
                                   ($order->status === 'in_production' ? 'bg-purple-100 text-purple-800' :
                                   ($order->status === 'pending_artwork' ? 'bg-orange-100 text-orange-800' : 'bg-yellow-100 text-yellow-800'))) }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-medium">RM {{ number_format($order->grand_total, 2) }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.orders.show', $order) }}" 
                                   class="text-blue-600 hover:text-blue-800" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button onclick="openQuickStatusModal({{ $order->id }}, '{{ $order->status }}')" 
                                        class="text-green-600 hover:text-green-800" title="Kemaskini Status">
                                    <i class="fas fa-edit"></i>
                                </button>
                                @if($order->status === 'artwork_review')
                                <button onclick="openArtworkModal({{ $order->id }})" 
                                        class="text-purple-600 hover:text-purple-800" title="Semak Artwork">
                                    <i class="fas fa-palette"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                            <i class="fas fa-clipboard-list text-4xl mb-4 opacity-50"></i>
                            <p>Tiada pesanan dijumpai</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
    <div class="mt-6">
        {{ $orders->withQueryString()->links() }}
    </div>
    @endif
</div>

<!-- Quick Status Update Modal -->
<div id="quickStatusModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Kemaskini Status Pesanan</h3>
                <button onclick="closeQuickStatusModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="quickStatusForm">
                @csrf
                <input type="hidden" id="quickOrderId" name="order_id">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Baru</label>
                    <select id="quickStatus" name="status" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="confirmed">Disahkan</option>
                        <option value="artwork_review">Semakan Artwork</option>
                        <option value="artwork_approved">Artwork Diluluskan</option>
                        <option value="artwork_rejected">Artwork Ditolak</option>
                        <option value="in_production">Dalam Produksi</option>
                        <option value="quality_check">Pemeriksaan Kualiti</option>
                        <option value="ready_pickup">Sedia Ambil</option>
                        <option value="completed">Selesai</option>
                        <option value="cancelled">Dibatalkan</option>
                        <option value="on_hold">Ditangguhkan</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sebab (Pilihan)</label>
                    <textarea name="reason" rows="3" placeholder="Nyatakan sebab perubahan status..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="notify_customer" value="1" class="rounded">
                        <span class="ml-2 text-sm text-gray-700">Hantar notifikasi kepada pelanggan</span>
                    </label>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeQuickStatusModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                        Kemaskini
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bulk Status Update Modal -->
<div id="bulkStatusModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Kemaskini Status Pukal</h3>
                <button onclick="closeBulkStatusModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="bulkStatusForm">
                @csrf
                <div class="mb-4">
                    <p class="text-sm text-gray-600 mb-2">
                        <span id="selectedCount">0</span> pesanan dipilih
                    </p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Baru</label>
                    <select name="status" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="confirmed">Disahkan</option>
                        <option value="artwork_review">Semakan Artwork</option>
                        <option value="artwork_approved">Artwork Diluluskan</option>
                        <option value="in_production">Dalam Produksi</option>
                        <option value="quality_check">Pemeriksaan Kualiti</option>
                        <option value="ready_pickup">Sedia Ambil</option>
                        <option value="completed">Selesai</option>
                        <option value="cancelled">Dibatalkan</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sebab (Pilihan)</label>
                    <textarea name="reason" rows="3" placeholder="Nyatakan sebab perubahan status..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeBulkStatusModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                        Kemaskini Semua
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Checkbox management
function selectAllOrders() {
    const checkboxes = document.querySelectorAll('.order-checkbox');
    const selectAll = document.getElementById('selectAllCheckbox');
    checkboxes.forEach(cb => cb.checked = true);
    selectAll.checked = true;
    updateSelectedCount();
}

function clearSelection() {
    const checkboxes = document.querySelectorAll('.order-checkbox');
    const selectAll = document.getElementById('selectAllCheckbox');
    checkboxes.forEach(cb => cb.checked = false);
    selectAll.checked = false;
    updateSelectedCount();
}

function updateSelectedCount() {
    const selected = document.querySelectorAll('.order-checkbox:checked');
    document.getElementById('selectedCount').textContent = selected.length;
}

// Handle master checkbox
document.getElementById('selectAllCheckbox').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.order-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
    updateSelectedCount();
});

// Handle individual checkboxes
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('order-checkbox')) {
        updateSelectedCount();
        
        // Update master checkbox
        const selected = document.querySelectorAll('.order-checkbox:checked');
        const total = document.querySelectorAll('.order-checkbox');
        const master = document.getElementById('selectAllCheckbox');
        master.checked = selected.length === total.length;
        master.indeterminate = selected.length > 0 && selected.length < total.length;
    }
});

// Modal functions
function openQuickStatusModal(orderId, currentStatus) {
    document.getElementById('quickOrderId').value = orderId;
    document.getElementById('quickStatus').value = currentStatus;
    document.getElementById('quickStatusModal').classList.remove('hidden');
}

function closeQuickStatusModal() {
    document.getElementById('quickStatusModal').classList.add('hidden');
    document.getElementById('quickStatusForm').reset();
}

function openBulkStatusModal() {
    const selected = document.querySelectorAll('.order-checkbox:checked');
    if (selected.length === 0) {
        alert('Sila pilih sekurang-kurangnya satu pesanan');
        return;
    }
    updateSelectedCount();
    document.getElementById('bulkStatusModal').classList.remove('hidden');
}

function closeBulkStatusModal() {
    document.getElementById('bulkStatusModal').classList.add('hidden');
    document.getElementById('bulkStatusForm').reset();
}

// Form submissions
document.getElementById('quickStatusForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const orderId = formData.get('order_id');
    
    fetch(`/admin/orders/${orderId}/status`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeQuickStatusModal();
            location.reload();
        } else {
            alert('Ralat: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ralat mengemas kini status');
    });
});

document.getElementById('bulkStatusForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const selected = document.querySelectorAll('.order-checkbox:checked');
    const orderIds = Array.from(selected).map(cb => cb.value);
    
    if (orderIds.length === 0) {
        alert('Sila pilih sekurang-kurangnya satu pesanan');
        return;
    }
    
    const formData = new FormData(this);
    formData.append('order_ids', JSON.stringify(orderIds));
    
    fetch('{{ route("admin.orders.bulk-status") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeBulkStatusModal();
            location.reload();
        } else {
            alert('Ralat: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ralat mengemas kini status pukal');
    });
});

// Initialize count
updateSelectedCount();
</script>
@endsection