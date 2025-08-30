@extends('layouts.customer')

@section('title', 'Detail Pesanan - ' . $order->order_number)

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <a href="{{ route('customer.orders') }}" class="text-blue-600 hover:underline flex items-center mb-2">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Senarai
                    </a>
                    <div class="flex items-center space-x-4">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $order->order_number }}</h1>
                        <span class="px-4 py-2 text-sm rounded-full font-medium
                            {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                               ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 
                               ($order->status === 'in_production' ? 'bg-purple-100 text-purple-800' :
                               ($order->status === 'pending_artwork' ? 'bg-orange-100 text-orange-800' : 'bg-yellow-100 text-yellow-800'))) }}">
                            {{ $this->getStatusText($order->status) }}
                        </span>
                    </div>
                    <p class="text-gray-600 mt-1">Tarikh Pesanan: {{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
                
                @if($order->status === 'pending_artwork')
                <button onclick="uploadArtworkModal()" 
                        class="bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700 transition flex items-center">
                    <i class="fas fa-upload mr-2"></i> Upload Artwork
                </button>
                @endif
            </div>
        </div>

        <!-- Order Info Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Order Summary -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Item Pesanan</h3>
                    <div class="space-y-4">
                        @foreach($order->orderItems as $item)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900">{{ $item->product->name }}</h4>
                                    <div class="mt-2 grid grid-cols-2 md:grid-cols-3 gap-4 text-sm text-gray-600">
                                        <div>
                                            <span class="font-medium">Kuantiti:</span> {{ $item->quantity }}
                                        </div>
                                        <div>
                                            <span class="font-medium">Saiz:</span> {{ $item->width_ft }}' x {{ $item->height_ft }}'
                                        </div>
                                        <div>
                                            <span class="font-medium">Luas:</span> {{ number_format($item->area_sqft, 2) }} kaki²
                                        </div>
                                        @if($item->material)
                                        <div>
                                            <span class="font-medium">Bahan:</span> {{ $item->material->name }}
                                        </div>
                                        @endif
                                        @if($item->machine)
                                        <div>
                                            <span class="font-medium">Mesin:</span> {{ $item->machine->name }}
                                        </div>
                                        @endif
                                        <div>
                                            <span class="font-medium">Harga Unit:</span> RM {{ number_format($item->unit_price, 2) }}
                                        </div>
                                    </div>
                                    
                                    <!-- Artwork Status -->
                                    <div class="mt-3 flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-sm font-medium text-gray-700">Status Artwork:</span>
                                            <span class="px-2 py-1 text-xs rounded-full
                                                {{ $item->artwork_status === 'approved' ? 'bg-green-100 text-green-800' :
                                                   ($item->artwork_status === 'rejected' ? 'bg-red-100 text-red-800' :
                                                   ($item->artwork_status === 'pending' ? 'bg-orange-100 text-orange-800' : 'bg-gray-100 text-gray-800')) }}">
                                                {{ ucfirst($item->artwork_status) }}
                                            </span>
                                        </div>
                                        <div class="font-semibold text-lg text-gray-900">
                                            RM {{ number_format($item->total_price, 2) }}
                                        </div>
                                    </div>
                                    
                                    @if($item->artwork_notes)
                                    <div class="mt-2 p-3 bg-blue-50 rounded-lg">
                                        <p class="text-sm text-blue-800"><strong>Nota Artwork:</strong> {{ $item->artwork_notes }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Artwork Files -->
                            @if($item->artworkFiles->count() > 0)
                            <div class="mt-4 pt-4 border-t">
                                <h5 class="text-sm font-medium text-gray-700 mb-2">Fail Artwork:</h5>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                    @foreach($item->artworkFiles as $file)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $file->original_filename }}</p>
                                            <p class="text-xs text-gray-500">{{ number_format($file->file_size / 1024, 0) }} KB</p>
                                            <span class="inline-block px-2 py-1 text-xs rounded-full mt-1
                                                {{ $file->status === 'approved' ? 'bg-green-100 text-green-800' :
                                                   ($file->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                {{ ucfirst($file->status) }}
                                            </span>
                                        </div>
                                        <a href="{{ route('artwork-files.download', $file) }}" 
                                           class="text-blue-600 hover:text-blue-800" title="Muat Turun">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                    @endforeach
                                </div>
                                
                                @if($order->status === 'pending_artwork')
                                <button onclick="uploadMoreArtwork({{ $item->id }})" 
                                        class="mt-3 text-sm text-blue-600 hover:underline flex items-center">
                                    <i class="fas fa-plus mr-1"></i> Tambah Fail Artwork
                                </button>
                                @endif
                            </div>
                            @elseif($order->status === 'pending_artwork')
                            <div class="mt-4 pt-4 border-t">
                                <div class="text-center py-4">
                                    <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2"></i>
                                    <p class="text-gray-600 mb-3">Belum ada fail artwork dimuat naik</p>
                                    <button onclick="uploadArtworkForItem({{ $item->id }})" 
                                            class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition text-sm">
                                        <i class="fas fa-upload mr-1"></i> Upload Artwork
                                    </button>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Status Timeline -->
                @if($order->status_history)
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Sejarah Status</h3>
                    <div class="space-y-4">
                        @foreach(array_reverse($order->status_history) as $index => $history)
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-4 h-4 {{ $index === 0 ? 'bg-blue-600' : 'bg-gray-400' }} rounded-full"></div>
                                @if(!$loop->last)
                                <div class="w-px h-8 bg-gray-300 ml-2 mt-1"></div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-sm font-medium text-gray-900">{{ $this->getStatusText($history['status']) }}</h4>
                                    <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($history['updated_at'])->format('d/m/Y H:i') }}</span>
                                </div>
                                @if(isset($history['reason']) && $history['reason'])
                                <p class="text-sm text-gray-600 mt-1">{{ $history['reason'] }}</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Internal Notes (if any visible to customer) -->
                @if($order->notes)
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Nota</h3>
                    <p class="text-gray-700">{{ $order->notes }}</p>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Order Summary Card -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal:</span>
                            <span class="font-medium">RM {{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        @if($order->discount_amount > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Diskaun:</span>
                            <span class="font-medium text-green-600">-RM {{ number_format($order->discount_amount, 2) }}</span>
                        </div>
                        @endif
                        @if($order->tax_amount > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Cukai (SST 6%):</span>
                            <span class="font-medium">RM {{ number_format($order->tax_amount, 2) }}</span>
                        </div>
                        @endif
                        <div class="border-t pt-3">
                            <div class="flex justify-between">
                                <span class="font-semibold text-gray-900">Jumlah:</span>
                                <span class="font-semibold text-lg text-gray-900">RM {{ number_format($order->grand_total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Maklumat Pembayaran</h3>
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm text-gray-600">Kaedah Bayaran:</span>
                            <p class="font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'Belum dipilih')) }}</p>
                        </div>
                        <div>
                            <span class="text-sm text-gray-600">Status Bayaran:</span>
                            <span class="inline-block px-2 py-1 text-xs rounded-full font-medium
                                {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' :
                                   ($order->payment_status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($order->payment_status ?? 'Belum dibayar') }}
                            </span>
                        </div>
                        @if($order->paid_at)
                        <div>
                            <span class="text-sm text-gray-600">Tarikh Bayaran:</span>
                            <p class="font-medium text-gray-900">{{ $order->paid_at->format('d/m/Y H:i') }}</p>
                        </div>
                        @endif
                    </div>
                    
                    @if($order->payment_status !== 'paid' && $order->status !== 'cancelled')
                    <div class="mt-4 pt-4 border-t">
                        <button onclick="payWithCredit()" 
                                class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            Bayar dengan Kredit
                        </button>
                    </div>
                    @endif
                </div>

                <!-- Delivery Info -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Maklumat Penghantaran</h3>
                    <div class="space-y-3">
                        <div>
                            <span class="text-sm text-gray-600">Kaedah:</span>
                            <p class="font-medium text-gray-900">{{ ucfirst($order->delivery_method ?? 'pickup') === 'pickup' ? 'Ambil Sendiri' : 'Penghantaran' }}</p>
                        </div>
                        @if($order->delivery_date_requested)
                        <div>
                            <span class="text-sm text-gray-600">Tarikh Diminta:</span>
                            <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($order->delivery_date_requested)->format('d/m/Y') }}</p>
                        </div>
                        @endif
                        @if($order->status === 'ready_pickup')
                        <div class="mt-3 p-3 bg-green-50 rounded-lg">
                            <p class="text-sm text-green-800 font-medium">
                                <i class="fas fa-check-circle mr-1"></i> Pesanan anda sedia untuk diambil!
                            </p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Contact Support -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Bantuan</h3>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3 text-sm">
                            <i class="fas fa-phone text-blue-600"></i>
                            <span>+60123456789</span>
                        </div>
                        <div class="flex items-center space-x-3 text-sm">
                            <i class="fas fa-envelope text-blue-600"></i>
                            <span>support@printing.com</span>
                        </div>
                        <div class="flex items-center space-x-3 text-sm">
                            <i class="fab fa-whatsapp text-green-600"></i>
                            <span>+60123456789</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Item</label>
                    <select id="orderItemSelect" name="order_item_id" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih item...</option>
                        @foreach($order->orderItems as $item)
                        <option value="{{ $item->id }}">{{ $item->product->name }} ({{ $item->width_ft }}' x {{ $item->height_ft }}')</option>
                        @endforeach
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
                    <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 transition">
                        Muat Naik
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function uploadArtworkModal() {
    document.getElementById('uploadArtworkModal').classList.remove('hidden');
}

function closeUploadModal() {
    document.getElementById('uploadArtworkModal').classList.add('hidden');
    document.getElementById('uploadArtworkForm').reset();
}

function uploadArtworkForItem(itemId) {
    document.getElementById('orderItemSelect').value = itemId;
    uploadArtworkModal();
}

function uploadMoreArtwork(itemId) {
    uploadArtworkForItem(itemId);
}

function payWithCredit() {
    if (confirm('Adakah anda pasti mahu membayar menggunakan kredit?')) {
        fetch(`{{ route('orders.pay-credit', $order) }}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Ralat: ' + (data.message || 'Gagal membuat pembayaran'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Ralat membuat pembayaran');
        });
    }
}

document.getElementById('uploadArtworkForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch(`{{ route('customer.orders.upload-artwork', $order) }}`, {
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