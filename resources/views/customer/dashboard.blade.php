@extends('layouts.customer')

@section('title', 'Dashboard Pelanggan')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Selamat Datang, {{ Auth::user()->name }}</h1>
            <p class="text-gray-600 mt-1">Urus pesanan dan akaun anda dengan mudah</p>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Baki Kredit</p>
                        <p class="text-2xl font-bold text-green-600">RM {{ number_format(Auth::user()->credit_balance, 2) }}</p>
                    </div>
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-wallet text-green-600"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="#credit-history" class="text-sm text-blue-600 hover:underline">Lihat Sejarah</a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Jumlah Pesanan</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $orderStats['total'] ?? 0 }}</p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-full">
                        <i class="fas fa-clipboard-list text-blue-600"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="#orders" class="text-sm text-blue-600 hover:underline">Lihat Pesanan</a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Menunggu Artwork</p>
                        <p class="text-2xl font-bold text-orange-600">{{ $orderStats['pending_artwork'] ?? 0 }}</p>
                    </div>
                    <div class="p-3 bg-orange-100 rounded-full">
                        <i class="fas fa-palette text-orange-600"></i>
                    </div>
                </div>
                @if(($orderStats['pending_artwork'] ?? 0) > 0)
                <div class="mt-4">
                    <span class="text-sm text-orange-600">Perlu muat naik fail</span>
                </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Tier Pelanggan</p>
                        <p class="text-2xl font-bold text-purple-600">{{ ucfirst(Auth::user()->customer_tier ?? 'Standard') }}</p>
                    </div>
                    <div class="p-3 bg-purple-100 rounded-full">
                        <i class="fas fa-star text-purple-600"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <span class="text-sm text-gray-500">
                        @if(Auth::user()->customer_tier === 'premium')
                        Diskaun 10%
                        @elseif(Auth::user()->customer_tier === 'vip')
                        Diskaun 15%
                        @else
                        Tiada diskaun
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Recent Orders -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-lg font-semibold text-gray-900">Pesanan Terkini</h2>
                        <a href="{{ route('customer.orders') }}" class="text-blue-600 hover:underline text-sm">Lihat Semua</a>
                    </div>

                    @if($recentOrders && $recentOrders->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentOrders as $order)
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3">
                                        <h3 class="font-medium text-gray-900">{{ $order->order_number }}</h3>
                                        <span class="px-2 py-1 text-xs rounded-full font-medium
                                            {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                               ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 
                                               ($order->status === 'in_production' ? 'bg-purple-100 text-purple-800' :
                                               ($order->status === 'pending_artwork' ? 'bg-orange-100 text-orange-800' : 'bg-yellow-100 text-yellow-800'))) }}">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </div>
                                    <div class="mt-1 flex items-center space-x-4 text-sm text-gray-500">
                                        <span>{{ $order->orderItems->count() }} item{{ $order->orderItems->count() > 1 ? 's' : '' }}</span>
                                        <span>RM {{ number_format($order->grand_total, 2) }}</span>
                                        <span>{{ $order->created_at->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="mt-2">
                                        @foreach($order->orderItems->take(2) as $item)
                                        <span class="text-sm text-gray-700">{{ $item->product->name }}{{ !$loop->last ? ', ' : '' }}</span>
                                        @endforeach
                                        @if($order->orderItems->count() > 2)
                                        <span class="text-sm text-gray-500">+{{ $order->orderItems->count() - 2 }} lagi</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <a href="{{ route('customer.orders.show', $order) }}" 
                                       class="text-blue-600 hover:text-blue-800" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($order->status === 'pending_artwork')
                                    <button onclick="uploadArtworkModal('{{ $order->id }}')" 
                                            class="text-orange-600 hover:text-orange-800" title="Muat Naik Artwork">
                                        <i class="fas fa-upload"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-8">
                        <i class="fas fa-clipboard-list text-gray-300 text-4xl mb-4"></i>
                        <p class="text-gray-500 mb-4">Tiada pesanan lagi</p>
                        <a href="{{ route('products.index') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                            Buat Pesanan Pertama
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Tindakan Pantas</h3>
                    <div class="space-y-3">
                        <a href="{{ route('products.simple-order') }}" 
                           class="flex items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                            <i class="fas fa-plus-circle text-blue-600 mr-3"></i>
                            <span class="text-blue-700 font-medium">Pesanan Baru</span>
                        </a>
                        <a href="{{ route('customer.orders') }}" 
                           class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <i class="fas fa-history text-gray-600 mr-3"></i>
                            <span class="text-gray-700 font-medium">Sejarah Pesanan</span>
                        </a>
                        <a href="{{ route('customer.profile') }}" 
                           class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <i class="fas fa-user-cog text-gray-600 mr-3"></i>
                            <span class="text-gray-700 font-medium">Kemas Kini Profil</span>
                        </a>
                    </div>
                </div>

                <!-- Credit History -->
                <div id="credit-history" class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Sejarah Kredit Terkini</h3>
                    @if($creditHistory && count($creditHistory) > 0)
                    <div class="space-y-3 max-h-64 overflow-y-auto">
                        @foreach($creditHistory as $transaction)
                        <div class="flex items-center justify-between p-3 border-l-4 {{ $transaction['amount'] > 0 ? 'border-green-500 bg-green-50' : 'border-red-500 bg-red-50' }}">
                            <div class="flex-1">
                                <p class="text-sm text-gray-900">{{ $transaction['description'] }}</p>
                                <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($transaction['created_at'])->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold {{ $transaction['amount'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $transaction['amount'] > 0 ? '+' : '' }}RM {{ number_format(abs($transaction['amount']), 2) }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-wallet text-gray-300 text-3xl mb-2"></i>
                        <p class="text-gray-500 text-sm">Tiada sejarah kredit</p>
                    </div>
                    @endif
                </div>

                <!-- Support -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Bantuan</h3>
                    <div class="space-y-3">
                        <div class="flex items-center p-3 bg-yellow-50 rounded-lg">
                            <i class="fas fa-phone text-yellow-600 mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Hubungi Kami</p>
                                <p class="text-sm text-gray-600">+60123456789</p>
                            </div>
                        </div>
                        <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                            <i class="fas fa-envelope text-blue-600 mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Email</p>
                                <p class="text-sm text-gray-600">support@printing.com</p>
                            </div>
                        </div>
                        <div class="flex items-center p-3 bg-green-50 rounded-lg">
                            <i class="fab fa-whatsapp text-green-600 mr-3"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900">WhatsApp</p>
                                <p class="text-sm text-gray-600">+60123456789</p>
                            </div>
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
            <p class="text-sm text-gray-600 mb-4">Sila muat naik fail artwork untuk pesanan anda.</p>
            <div class="text-center py-8">
                <i class="fas fa-cloud-upload-alt text-gray-300 text-4xl mb-4"></i>
                <p class="text-gray-500">Fungsi muat naik akan tersedia tidak lama lagi</p>
            </div>
            <div class="flex justify-end">
                <button onclick="closeUploadModal()" 
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function uploadArtworkModal(orderId) {
    document.getElementById('uploadArtworkModal').classList.remove('hidden');
}

function closeUploadModal() {
    document.getElementById('uploadArtworkModal').classList.add('hidden');
}

// Auto-refresh dashboard data every 30 seconds
setInterval(function() {
    fetch('{{ route("customer.dashboard.refresh") }}')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update credit balance
                document.querySelector('.text-green-600').textContent = 'RM ' + parseFloat(data.credit_balance).toFixed(2);
                
                // Update order counts
                if (data.order_stats) {
                    document.querySelector('.text-blue-600').textContent = data.order_stats.total;
                    document.querySelector('.text-orange-600').textContent = data.order_stats.pending_artwork;
                }
            }
        })
        .catch(error => console.log('Refresh error:', error));
}, 30000);
</script>
@endsection