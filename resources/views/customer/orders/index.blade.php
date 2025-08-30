@extends('layouts.customer')

@section('title', 'Pesanan Saya')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Pesanan Saya</h1>
                    <p class="text-gray-600 mt-1">Pantau status dan sejarah pesanan anda</p>
                </div>
                <a href="{{ route('products.simple-order') }}" 
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition flex items-center">
                    <i class="fas fa-plus mr-2"></i> Pesanan Baru
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
            <form method="GET" action="{{ route('customer.orders') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nombor pesanan, produk..."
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
                <div class="flex items-end space-x-2">
                    <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center justify-center">
                        <i class="fas fa-search mr-2"></i> Cari
                    </button>
                    <a href="{{ route('customer.orders') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition flex items-center justify-center">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </form>
        </div>

        <!-- Orders List -->
        <div class="space-y-6">
            @forelse($orders as $order)
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <div class="flex items-center space-x-3">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $order->order_number }}</h3>
                                <span class="px-3 py-1 text-sm rounded-full font-medium
                                    {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                       ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 
                                       ($order->status === 'in_production' ? 'bg-purple-100 text-purple-800' :
                                       ($order->status === 'pending_artwork' ? 'bg-orange-100 text-orange-800' : 'bg-yellow-100 text-yellow-800'))) }}">
                                    {{ $this->getStatusText($order->status) }}
                                </span>
                            </div>
                            <div class="flex items-center space-x-6 mt-2 text-sm text-gray-500">
                                <span><i class="fas fa-calendar mr-1"></i> {{ $order->created_at->format('d/m/Y H:i') }}</span>
                                <span><i class="fas fa-box mr-1"></i> {{ $order->orderItems->count() }} item{{ $order->orderItems->count() > 1 ? 's' : '' }}</span>
                                <span><i class="fas fa-money-bill mr-1"></i> RM {{ number_format($order->grand_total, 2) }}</span>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('customer.orders.show', $order) }}" 
                               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                                Lihat Detail
                            </a>
                            @if($order->status === 'pending_artwork')
                            <button onclick="uploadArtworkModal('{{ $order->id }}')" 
                                    class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition text-sm">
                                <i class="fas fa-upload mr-1"></i> Upload Artwork
                            </button>
                            @endif
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="border-t pt-4">
                        <h4 class="font-medium text-gray-900 mb-3">Item Pesanan</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($order->orderItems as $item)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <h5 class="font-medium text-gray-900">{{ $item->product->name }}</h5>
                                        <div class="mt-1 text-sm text-gray-600">
                                            <p>Kuantiti: {{ $item->quantity }}</p>
                                            <p>Saiz: {{ $item->width_ft }}' x {{ $item->height_ft }}'</p>
                                            @if($item->material)
                                            <p>Bahan: {{ $item->material->name }}</p>
                                            @endif
                                        </div>
                                        <div class="mt-2 flex items-center justify-between">
                                            <span class="font-semibold text-gray-900">RM {{ number_format($item->total_price, 2) }}</span>
                                            @if($item->artwork_status)
                                            <span class="px-2 py-1 text-xs rounded-full
                                                {{ $item->artwork_status === 'approved' ? 'bg-green-100 text-green-800' :
                                                   ($item->artwork_status === 'rejected' ? 'bg-red-100 text-red-800' :
                                                   ($item->artwork_status === 'pending' ? 'bg-orange-100 text-orange-800' : 'bg-gray-100 text-gray-800')) }}">
                                                {{ ucfirst($item->artwork_status) }}
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                @if($item->artworkFiles->count() > 0)
                                <div class="mt-3 pt-3 border-t">
                                    <p class="text-xs text-gray-500 mb-2">Artwork Files:</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($item->artworkFiles as $file)
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded">
                                            {{ $file->original_filename }}
                                        </span>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Order Status Timeline -->
                    @if($order->status_history)
                    <div class="border-t pt-4 mt-4">
                        <h4 class="font-medium text-gray-900 mb-3">Sejarah Status</h4>
                        <div class="space-y-3">
                            @foreach(array_reverse($order->status_history) as $history)
                            <div class="flex items-center space-x-3">
                                <div class="w-3 h-3 bg-blue-600 rounded-full"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">{{ $this->getStatusText($history['status']) }}</p>
                                    <div class="flex items-center space-x-4 text-xs text-gray-500">
                                        <span>{{ \Carbon\Carbon::parse($history['updated_at'])->format('d/m/Y H:i') }}</span>
                                        @if(isset($history['reason']) && $history['reason'])
                                        <span>Sebab: {{ $history['reason'] }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <i class="fas fa-clipboard-list text-gray-300 text-5xl mb-4"></i>
                <h3 class="text-xl font-medium text-gray-900 mb-2">Tiada Pesanan Dijumpai</h3>
                <p class="text-gray-500 mb-6">Anda belum membuat sebarang pesanan lagi.</p>
                <a href="{{ route('products.simple-order') }}" 
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition inline-flex items-center">
                    <i class="fas fa-plus mr-2"></i> Buat Pesanan Pertama
                </a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($orders->hasPages())
        <div class="mt-8">
            {{ $orders->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Upload Artwork Modal -->
<div id="uploadArtworkModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Muat Naik Artwork</h3>
                <button onclick="closeUploadModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="uploadArtworkForm" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Item Pesanan</label>
                    <select id="orderItemSelect" name="order_item_id" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih item...</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fail Artwork</label>
                    <input type="file" name="artwork_files[]" multiple accept=".jpg,.jpeg,.png,.gif,.pdf,.ai,.eps,.psd" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, PDF, AI, EPS, PSD. Maksimum 10MB per fail.</p>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeUploadModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                        Muat Naik
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentOrderId = null;

function uploadArtworkModal(orderId) {
    currentOrderId = orderId;
    
    // Populate order items for the selected order
    fetch(`/customer/orders/${orderId}/items`)
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('orderItemSelect');
            select.innerHTML = '<option value="">Pilih item...</option>';
            
            if (data.success) {
                data.items.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = `${item.product.name} (${item.width_ft}' x ${item.height_ft}')`;
                    select.appendChild(option);
                });
            }
        })
        .catch(error => console.error('Error:', error));
    
    document.getElementById('uploadArtworkModal').classList.remove('hidden');
}

function closeUploadModal() {
    document.getElementById('uploadArtworkModal').classList.add('hidden');
    document.getElementById('uploadArtworkForm').reset();
    currentOrderId = null;
}

document.getElementById('uploadArtworkForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    if (!currentOrderId) {
        alert('Ralat sistem. Sila cuba lagi.');
        return;
    }
    
    fetch(`/customer/orders/${currentOrderId}/upload-artwork`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeUploadModal();
            location.reload();
        } else {
            alert('Ralat: ' + (data.message || 'Gagal memuat naik artwork'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ralat memuat naik artwork');
    });
});

// Helper function for status text (would be better as a blade helper)
function getStatusText(status) {
    const statusMap = {
        'pending_artwork': 'Menunggu Artwork',
        'pending_payment': 'Menunggu Bayaran',
        'confirmed': 'Disahkan',
        'artwork_review': 'Semakan Artwork',
        'artwork_approved': 'Artwork Diluluskan',
        'artwork_rejected': 'Artwork Ditolak',
        'in_production': 'Dalam Produksi',
        'quality_check': 'Pemeriksaan Kualiti',
        'ready_pickup': 'Sedia Ambil',
        'completed': 'Selesai',
        'cancelled': 'Dibatalkan'
    };
    return statusMap[status] || status;
}
</script>

@php
    $this->getStatusText = function($status) {
        return match($status) {
            'pending_artwork' => 'Menunggu Artwork',
            'pending_payment' => 'Menunggu Bayaran',
            'confirmed' => 'Disahkan',
            'artwork_review' => 'Semakan Artwork',
            'artwork_approved' => 'Artwork Diluluskan',
            'artwork_rejected' => 'Artwork Ditolak',
            'in_production' => 'Dalam Produksi',
            'quality_check' => 'Pemeriksaan Kualiti',
            'ready_pickup' => 'Sedia Ambil',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $status))
        };
    };
@endphp
@endsection