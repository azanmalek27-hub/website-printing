@extends('layouts.customer')

@section('title', 'Sejarah Kredit')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Sejarah Kredit</h1>
            <p class="text-gray-600 mt-1">Jejak semua transaksi kredit anda</p>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Baki Semasa</p>
                        <p class="text-2xl font-bold text-green-600">RM {{ number_format(Auth::user()->credit_balance, 2) }}</p>
                    </div>
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-wallet text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Kredit Ditambah</p>
                        <p class="text-2xl font-bold text-blue-600">RM {{ number_format($monthlyStats['credits_added'], 2) }}</p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-full">
                        <i class="fas fa-plus-circle text-blue-600"></i>
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-2">Bulan ini</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Kredit Digunakan</p>
                        <p class="text-2xl font-bold text-orange-600">RM {{ number_format($monthlyStats['credits_used'], 2) }}</p>
                    </div>
                    <div class="p-3 bg-orange-100 rounded-full">
                        <i class="fas fa-minus-circle text-orange-600"></i>
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-2">Bulan ini</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Jumlah Transaksi</p>
                        <p class="text-2xl font-bold text-purple-600">{{ $monthlyStats['total_transactions'] }}</p>
                    </div>
                    <div class="p-3 bg-purple-100 rounded-full">
                        <i class="fas fa-exchange-alt text-purple-600"></i>
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-2">Bulan ini</p>
            </div>
        </div>

        <!-- Credit History -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-gray-900">Sejarah Transaksi</h2>
                <div class="flex items-center space-x-3">
                    <select onchange="filterTransactions(this.value)" 
                            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Jenis</option>
                        <option value="credit_added">Kredit Ditambah</option>
                        <option value="credit_used">Kredit Digunakan</option>
                        <option value="refund">Pulangan</option>
                        <option value="bonus">Bonus</option>
                        <option value="adjustment">Pelarasan</option>
                    </select>
                </div>
            </div>

            @if(count($creditHistory) > 0)
            <div class="space-y-4">
                @foreach($creditHistory as $transaction)
                <div class="flex items-center justify-between p-4 border-l-4 {{ $transaction['amount'] > 0 ? 'border-green-500 bg-green-50' : 'border-red-500 bg-red-50' }} transaction-item" 
                     data-type="{{ $transaction['type'] }}">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <span class="px-3 py-1 text-xs rounded-full font-medium
                                {{ $transaction['type'] === 'credit_added' ? 'bg-green-100 text-green-800' :
                                   ($transaction['type'] === 'credit_used' ? 'bg-blue-100 text-blue-800' :
                                   ($transaction['type'] === 'refund' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                                {{ $this->getTransactionTypeText($transaction['type']) }}
                            </span>
                            @if($transaction['processed_by'])
                            <span class="text-xs text-gray-500">
                                <i class="fas fa-user-tie mr-1"></i> Oleh Admin
                            </span>
                            @endif
                        </div>
                        <p class="text-gray-900 mt-2 font-medium">{{ $transaction['description'] }}</p>
                        <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                            <span>
                                <i class="fas fa-calendar mr-1"></i>
                                {{ \Carbon\Carbon::parse($transaction['created_at'])->format('d/m/Y H:i') }}
                            </span>
                            @if($transaction['reference_type'])
                            <span>
                                <i class="fas fa-link mr-1"></i>
                                {{ ucfirst(str_replace('_', ' ', $transaction['reference_type'])) }}
                                @if($transaction['reference_id'])
                                    #{{ $transaction['reference_id'] }}
                                @endif
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="text-right ml-4">
                        <p class="text-lg font-bold {{ $transaction['amount'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $transaction['amount'] > 0 ? '+' : '' }}RM {{ number_format(abs($transaction['amount']), 2) }}
                        </p>
                        <div class="text-sm text-gray-500">
                            <p>Baki Selepas: <span class="font-medium">RM {{ number_format($transaction['balance_after'], 2) }}</span></p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Load More Button -->
            <div class="mt-8 text-center">
                <button onclick="loadMoreTransactions()" 
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    Muat Lebih Banyak
                </button>
            </div>
            @else
            <div class="text-center py-12">
                <i class="fas fa-wallet text-gray-300 text-5xl mb-4"></i>
                <h3 class="text-xl font-medium text-gray-900 mb-2">Tiada Sejarah Kredit</h3>
                <p class="text-gray-500 mb-6">Anda belum mempunyai sebarang transaksi kredit.</p>
                <a href="{{ route('customer.orders') }}" 
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition inline-flex items-center">
                    <i class="fas fa-plus mr-2"></i> Buat Pesanan Pertama
                </a>
            </div>
            @endif
        </div>

        <!-- Credit Usage Tips -->
        <div class="mt-8 bg-blue-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-blue-900 mb-4">
                <i class="fas fa-lightbulb mr-2"></i> Tips Penggunaan Kredit
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <h4 class="font-medium text-blue-800">Cara Mendapat Kredit:</h4>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>• Penambahan manual oleh admin</li>
                        <li>• Bonus untuk pelanggan setia</li>
                        <li>• Pulangan dari pesanan yang dibatalkan</li>
                        <li>• Program promosi khas</li>
                    </ul>
                </div>
                <div class="space-y-2">
                    <h4 class="font-medium text-blue-800">Cara Menggunakan Kredit:</h4>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>• Bayar pesanan secara automatik</li>
                        <li>• Pilih "Bayar dengan Kredit" semasa checkout</li>
                        <li>• Kredit akan ditolak dari baki anda</li>
                        <li>• Baki sentiasa dikemas kini secara real-time</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterTransactions(type) {
    const transactions = document.querySelectorAll('.transaction-item');
    
    transactions.forEach(transaction => {
        const transactionType = transaction.getAttribute('data-type');
        
        if (type === '' || transactionType === type) {
            transaction.style.display = 'flex';
        } else {
            transaction.style.display = 'none';
        }
    });
}

function loadMoreTransactions() {
    // This would typically load more transactions via AJAX
    alert('Fungsi muat lebih akan tersedia tidak lama lagi');
}

// Auto-refresh credit balance
function refreshCreditBalance() {
    fetch('{{ route("customer.dashboard.refresh") }}')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const balanceElement = document.querySelector('.text-green-600');
                if (balanceElement) {
                    balanceElement.textContent = 'RM ' + parseFloat(data.credit_balance).toFixed(2);
                }
            }
        })
        .catch(error => console.log('Error refreshing balance:', error));
}

// Refresh every 60 seconds
setInterval(refreshCreditBalance, 60000);
</script>

@php
    $this->getTransactionTypeText = function($type) {
        return match($type) {
            'credit_added' => 'Kredit Ditambah',
            'credit_used' => 'Kredit Digunakan',
            'refund' => 'Pulangan',
            'bonus' => 'Bonus',
            'adjustment' => 'Pelarasan',
            default => ucfirst(str_replace('_', ' ', $type))
        };
    };
@endphp
@endsection