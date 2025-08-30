@extends('layouts.admin')

@section('title', 'Pengurusan Kredit')

@section('content')
<div class="p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Pengurusan Kredit Pelanggan</h1>
        <p class="text-gray-600 mt-1">Urus baki kredit dan transaksi pelanggan</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Jumlah Kredit</p>
                    <p class="text-2xl font-bold text-green-600">RM {{ number_format($statistics['total_credits'] ?? 0, 2) }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-wallet text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Pelanggan Aktif</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $statistics['active_users'] ?? 0 }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-users text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Transaksi Hari Ini</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $statistics['today_transactions'] ?? 0 }}</p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full">
                    <i class="fas fa-exchange-alt text-purple-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Kredit Mingguan</p>
                    <p class="text-2xl font-bold text-orange-600">RM {{ number_format($statistics['weekly_added'] ?? 0, 2) }}</p>
                </div>
                <div class="p-3 bg-orange-100 rounded-full">
                    <i class="fas fa-chart-line text-orange-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Actions -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
        <div class="flex flex-col lg:flex-row gap-4 justify-between items-start lg:items-center">
            <h2 class="text-lg font-semibold text-gray-900">Operasi Kredit</h2>
            <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                <button onclick="openAddCreditsModal()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                    <i class="fas fa-plus mr-2"></i> Tambah Kredit
                </button>
                <button onclick="openDeductCreditsModal()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition flex items-center">
                    <i class="fas fa-minus mr-2"></i> Tolak Kredit
                </button>
                <button onclick="openBulkModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                    <i class="fas fa-layer-group mr-2"></i> Operasi Pukal
                </button>
            </div>
        </div>
    </div>

    <!-- Top Users Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Top Credit Users -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Pelanggan Kredit Tertinggi</h3>
            <div class="space-y-3">
                @forelse($topUsers as $user)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <span class="text-blue-600 font-semibold text-sm">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">{{ $user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-green-600">RM {{ number_format($user->credit_balance, 2) }}</p>
                        <a href="{{ route('admin.credits.user', $user) }}" class="text-xs text-blue-600 hover:underline">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Tiada data pelanggan</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Transaksi Terkini</h3>
            <div class="space-y-3 max-h-96 overflow-y-auto">
                @forelse($recentTransactions as $transaction)
                <div class="flex items-center justify-between p-3 border-l-4 {{ $transaction->amount > 0 ? 'border-green-500 bg-green-50' : 'border-red-500 bg-red-50' }}">
                    <div>
                        <p class="font-medium text-gray-900">{{ $transaction->user->name }}</p>
                        <p class="text-sm text-gray-600">{{ $transaction->description }}</p>
                        <p class="text-xs text-gray-500">{{ $transaction->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold {{ $transaction->amount > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $transaction->amount > 0 ? '+' : '' }}RM {{ number_format($transaction->amount, 2) }}
                        </p>
                        <p class="text-xs text-gray-500">{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</p>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Tiada transaksi terkini</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Export Section -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Eksport Data</h3>
        <form action="{{ route('admin.credits.export') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tarikh Mula</label>
                <input type="date" name="start_date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tarikh Akhir</label>
                <input type="date" name="end_date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Transaksi</label>
                <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Jenis</option>
                    <option value="credit_added">Kredit Ditambah</option>
                    <option value="credit_used">Kredit Digunakan</option>
                    <option value="refund">Pulangan</option>
                    <option value="bonus">Bonus</option>
                    <option value="adjustment">Pelarasan</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition flex items-center justify-center">
                    <i class="fas fa-download mr-2"></i> Eksport CSV
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Add Credits Modal -->
<div id="addCreditsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Tambah Kredit</h3>
                <button onclick="closeAddCreditsModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="addCreditsForm">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Pelanggan</label>
                    <input type="text" id="userSearch" placeholder="Taip nama atau email..." 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div id="userSearchResults" class="absolute z-50 w-full bg-white border border-gray-300 rounded-md shadow-lg hidden max-h-60 overflow-y-auto"></div>
                    <input type="hidden" id="selectedUserId" name="user_id" required>
                    <div id="selectedUserInfo" class="mt-2 p-3 bg-blue-50 rounded-md hidden">
                        <p class="text-sm text-blue-800" id="selectedUserDisplay"></p>
                    </div>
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
                    <button type="button" onclick="closeAddCreditsModal()" 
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

<!-- Deduct Credits Modal -->
<div id="deductCreditsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Tolak Kredit</h3>
                <button onclick="closeDeductCreditsModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="deductCreditsForm">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Pelanggan</label>
                    <input type="text" id="userSearchDeduct" placeholder="Taip nama atau email..." 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <div id="userSearchResultsDeduct" class="absolute z-50 w-full bg-white border border-gray-300 rounded-md shadow-lg hidden max-h-60 overflow-y-auto"></div>
                    <input type="hidden" id="selectedUserIdDeduct" name="user_id" required>
                    <div id="selectedUserInfoDeduct" class="mt-2 p-3 bg-red-50 rounded-md hidden">
                        <p class="text-sm text-red-800" id="selectedUserDisplayDeduct"></p>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah (RM)</label>
                    <input type="number" name="amount" step="0.01" min="0.01" max="10000" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sebab</label>
                    <textarea name="reason" rows="3" required placeholder="Nyatakan sebab penolakan kredit..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeDeductCreditsModal()" 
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
// User search functionality
let searchTimeout;
function setupUserSearch(searchInputId, resultsId, selectedUserIdId, selectedUserInfoId, selectedUserDisplayId) {
    const searchInput = document.getElementById(searchInputId);
    const searchResults = document.getElementById(resultsId);
    const selectedUserId = document.getElementById(selectedUserIdId);
    const selectedUserInfo = document.getElementById(selectedUserInfoId);
    const selectedUserDisplay = document.getElementById(selectedUserDisplayId);

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        if (query.length < 2) {
            searchResults.classList.add('hidden');
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch(`{{ route('admin.credits.search-users') }}?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    searchResults.innerHTML = '';
                    if (data.success && data.users.length > 0) {
                        data.users.forEach(user => {
                            const div = document.createElement('div');
                            div.className = 'p-3 hover:bg-gray-100 cursor-pointer border-b border-gray-200';
                            div.innerHTML = `
                                <p class="font-medium text-gray-900">${user.name}</p>
                                <p class="text-sm text-gray-500">${user.email}</p>
                                <p class="text-sm text-green-600">Baki: ${user.formatted_balance}</p>
                            `;
                            div.addEventListener('click', () => {
                                selectedUserId.value = user.id;
                                searchInput.value = user.name;
                                selectedUserDisplay.textContent = user.display_text;
                                selectedUserInfo.classList.remove('hidden');
                                searchResults.classList.add('hidden');
                            });
                            searchResults.appendChild(div);
                        });
                        searchResults.classList.remove('hidden');
                    } else {
                        searchResults.innerHTML = '<div class="p-3 text-gray-500 text-center">Tiada pelanggan dijumpai</div>';
                        searchResults.classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    searchResults.innerHTML = '<div class="p-3 text-red-500 text-center">Ralat mencari pelanggan</div>';
                    searchResults.classList.remove('hidden');
                });
        }, 300);
    });

    // Hide results when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.add('hidden');
        }
    });
}

// Modal functions
function openAddCreditsModal() {
    document.getElementById('addCreditsModal').classList.remove('hidden');
    setupUserSearch('userSearch', 'userSearchResults', 'selectedUserId', 'selectedUserInfo', 'selectedUserDisplay');
}

function closeAddCreditsModal() {
    document.getElementById('addCreditsModal').classList.add('hidden');
    document.getElementById('addCreditsForm').reset();
    document.getElementById('selectedUserInfo').classList.add('hidden');
}

function openDeductCreditsModal() {
    document.getElementById('deductCreditsModal').classList.remove('hidden');
    setupUserSearch('userSearchDeduct', 'userSearchResultsDeduct', 'selectedUserIdDeduct', 'selectedUserInfoDeduct', 'selectedUserDisplayDeduct');
}

function closeDeductCreditsModal() {
    document.getElementById('deductCreditsModal').classList.add('hidden');
    document.getElementById('deductCreditsForm').reset();
    document.getElementById('selectedUserInfoDeduct').classList.add('hidden');
}

// Form submissions
document.getElementById('addCreditsForm').addEventListener('submit', function(e) {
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
            closeAddCreditsModal();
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

document.getElementById('deductCreditsForm').addEventListener('submit', function(e) {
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
            closeDeductCreditsModal();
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

function openBulkModal() {
    alert('Operasi pukal akan dibina tidak lama lagi');
}
</script>
@endsection