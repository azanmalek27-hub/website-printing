@extends('layouts.admin')

@section('title', 'Detail Kredit - ' . $user->name)

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('admin.credits.index') }}" class="text-blue-600 hover:underline flex items-center mb-2">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Senarai
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Detail Kredit Pelanggan</h1>
            <p class="text-gray-600 mt-1">{{ $user->name }} ({{ $user->email }})</p>
        </div>
        <div class="text-right">
            <p class="text-sm text-gray-600">Baki Semasa</p>
            <p class="text-3xl font-bold text-green-600">RM {{ number_format($user->credit_balance, 2) }}</p>
        </div>
    </div>

    <!-- User Info Card -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center md:text-left">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto md:mx-0 mb-3">
                    <span class="text-blue-600 font-bold text-xl">{{ substr($user->name, 0, 1) }}</span>
                </div>
                <h3 class="font-semibold text-gray-900">{{ $user->name }}</h3>
                <p class="text-gray-600">{{ $user->email }}</p>
                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full mt-2">
                    {{ ucfirst($user->customer_tier ?? 'standard') }}
                </span>
            </div>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-500">Tarikh Daftar</label>
                    <p class="text-gray-900">{{ $user->created_at->format('d/m/Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Status Akaun</label>
                    <p class="text-gray-900">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Aktif
                        </span>
                    </p>
                </div>
            </div>
            <div class="flex flex-col space-y-2">
                <button onclick="openQuickAddModal()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center justify-center">
                    <i class="fas fa-plus mr-2"></i> Tambah Kredit
                </button>
                <button onclick="openQuickDeductModal()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition flex items-center justify-center">
                    <i class="fas fa-minus mr-2"></i> Tolak Kredit
                </button>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    @if($userOrders->count() > 0)
    <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pesanan Menggunakan Kredit</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-900">Nombor Pesanan</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-900">Status</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-900">Jumlah</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-900">Tarikh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($userOrders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline font-medium">
                                {{ $order->order_number }}
                            </a>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-medium">RM {{ number_format($order->grand_total, 2) }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $order->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Credit History -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Sejarah Transaksi Kredit</h3>
            <div class="text-sm text-gray-500">
                Menunjukkan {{ count($creditHistory) }} transaksi terkini
            </div>
        </div>
        
        @if(count($creditHistory) > 0)
        <div class="space-y-4 max-h-96 overflow-y-auto">
            @foreach($creditHistory as $transaction)
            <div class="flex items-center justify-between p-4 border-l-4 {{ $transaction['amount'] > 0 ? 'border-green-500 bg-green-50' : 'border-red-500 bg-red-50' }}">
                <div class="flex-1">
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 text-xs rounded-full font-medium
                            {{ $transaction['type'] === 'credit_added' ? 'bg-green-100 text-green-800' :
                               ($transaction['type'] === 'credit_used' ? 'bg-blue-100 text-blue-800' :
                               ($transaction['type'] === 'refund' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                            {{ ucfirst(str_replace('_', ' ', $transaction['type'])) }}
                        </span>
                        @if($transaction['processed_by'])
                        <span class="text-xs text-gray-500">
                            oleh Admin
                        </span>
                        @endif
                    </div>
                    <p class="text-gray-900 mt-1">{{ $transaction['description'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ \Carbon\Carbon::parse($transaction['created_at'])->format('d/m/Y H:i') }}
                    </p>
                    @if($transaction['reference_type'])
                    <p class="text-xs text-blue-600 mt-1">
                        Rujukan: {{ ucfirst(str_replace('_', ' ', $transaction['reference_type'])) }}
                        @if($transaction['reference_id'])
                            #{{ $transaction['reference_id'] }}
                        @endif
                    </p>
                    @endif
                </div>
                <div class="text-right ml-4">
                    <p class="font-semibold {{ $transaction['amount'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $transaction['amount'] > 0 ? '+' : '' }}RM {{ number_format(abs($transaction['amount']), 2) }}
                    </p>
                    <p class="text-xs text-gray-500">
                        Baki: RM {{ number_format($transaction['balance_after'], 2) }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8">
            <i class="fas fa-history text-gray-300 text-4xl mb-4"></i>
            <p class="text-gray-500">Tiada sejarah transaksi kredit</p>
        </div>
        @endif
    </div>
</div>

<!-- Quick Add Credits Modal -->
<div id="quickAddModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Tambah Kredit</h3>
                <button onclick="closeQuickAddModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="quickAddForm">
                @csrf
                <input type="hidden" name="user_id" value="{{ $user->id }}">
                
                <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                    <p class="text-sm text-blue-800">
                        <strong>{{ $user->name }}</strong><br>
                        {{ $user->email }}<br>
                        Baki semasa: <strong>RM {{ number_format($user->credit_balance, 2) }}</strong>
                    </p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah (RM)</label>
                    <input type="number" name="amount" step="0.01" min="0.01" max="10000" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sebab</label>
                    <textarea name="reason" rows="3" required placeholder="Nyatakan sebab penambahan kredit..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeQuickAddModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
                        Tambah Kredit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Quick Deduct Credits Modal -->
<div id="quickDeductModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Tolak Kredit</h3>
                <button onclick="closeQuickDeductModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="quickDeductForm">
                @csrf
                <input type="hidden" name="user_id" value="{{ $user->id }}">
                
                <div class="mb-4 p-3 bg-red-50 rounded-lg">
                    <p class="text-sm text-red-800">
                        <strong>{{ $user->name }}</strong><br>
                        {{ $user->email }}<br>
                        Baki semasa: <strong>RM {{ number_format($user->credit_balance, 2) }}</strong>
                    </p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah (RM)</label>
                    <input type="number" name="amount" step="0.01" min="0.01" max="{{ $user->credit_balance }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Maksimum: RM {{ number_format($user->credit_balance, 2) }}</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sebab</label>
                    <textarea name="reason" rows="3" required placeholder="Nyatakan sebab penolakan kredit..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeQuickDeductModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition">
                        Tolak Kredit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openQuickAddModal() {
    document.getElementById('quickAddModal').classList.remove('hidden');
}

function closeQuickAddModal() {
    document.getElementById('quickAddModal').classList.add('hidden');
    document.getElementById('quickAddForm').reset();
}

function openQuickDeductModal() {
    document.getElementById('quickDeductModal').classList.remove('hidden');
}

function closeQuickDeductModal() {
    document.getElementById('quickDeductModal').classList.add('hidden');
    document.getElementById('quickDeductForm').reset();
}

// Form submissions
document.getElementById('quickAddForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('{{ route("admin.credits.add") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeQuickAddModal();
            location.reload();
        } else {
            alert('Ralat: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ralat menambah kredit');
    });
});

document.getElementById('quickDeductForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('{{ route("admin.credits.deduct") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeQuickDeductModal();
            location.reload();
        } else {
            alert('Ralat: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ralat menolak kredit');
    });
});
</script>
@endsection