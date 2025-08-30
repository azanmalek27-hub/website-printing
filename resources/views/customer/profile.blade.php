@extends('layouts.customer')

@section('title', 'Profil Saya')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Profil Saya</h1>
            <p class="text-gray-600 mt-1">Kemaskini maklumat akaun anda</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Profile Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Maklumat Peribadi</h3>
                    
                    <form method="POST" action="{{ route('customer.profile.update') }}">
                        @csrf
                        @method('PATCH')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Penuh</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Telefon</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Syarikat</label>
                                <input type="text" name="company" value="{{ old('company', $user->company) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                            <textarea name="address" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address', $user->address) }}</textarea>
                        </div>
                        
                        <div class="mt-6">
                            <button type="submit" 
                                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                                Kemaskini Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Profile Summary -->
            <div class="space-y-6">
                <!-- Account Info -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Maklumat Akaun</h3>
                    <div class="space-y-4">
                        <div>
                            <span class="text-sm text-gray-600">Tier Pelanggan:</span>
                            <div class="flex items-center space-x-2 mt-1">
                                <span class="px-3 py-1 text-sm rounded-full font-medium
                                    {{ $user->customer_tier === 'vip' ? 'bg-purple-100 text-purple-800' :
                                       ($user->customer_tier === 'premium' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                                    {{ ucfirst($user->customer_tier ?? 'Standard') }}
                                </span>
                                <span class="text-sm text-gray-500">({{ $tierBenefits['discount'] }} diskaun)</span>
                            </div>
                        </div>
                        
                        <div>
                            <span class="text-sm text-gray-600">Baki Kredit:</span>
                            <p class="text-lg font-semibold text-green-600">RM {{ number_format($user->credit_balance, 2) }}</p>
                        </div>
                        
                        <div>
                            <span class="text-sm text-gray-600">Tarikh Daftar:</span>
                            <p class="font-medium text-gray-900">{{ $user->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Jumlah Pesanan:</span>
                            <span class="font-medium text-blue-600">{{ $orderSummary['total_orders'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Selesai:</span>
                            <span class="font-medium text-green-600">{{ $orderSummary['completed_orders'] }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Menunggu:</span>
                            <span class="font-medium text-orange-600">{{ $orderSummary['pending_orders'] }}</span>
                        </div>
                        <div class="flex justify-between border-t pt-3">
                            <span class="text-sm text-gray-600">Jumlah Belanja:</span>
                            <span class="font-semibold text-gray-900">RM {{ number_format($orderSummary['total_spent'], 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Tier Benefits -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Faedah Tier</h3>
                    <div class="space-y-2">
                        @foreach($tierBenefits['features'] as $feature)
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-check text-green-600 text-sm"></i>
                            <span class="text-sm text-gray-700">{{ $feature }}</span>
                        </div>
                        @endforeach
                    </div>
                    
                    @if($user->customer_tier === 'standard')
                    <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                        <p class="text-sm text-blue-800">
                            <strong>Naik taraf ke Premium</strong><br>
                            Buat 10 pesanan lagi untuk layak mendapat Premium tier!
                        </p>
                    </div>
                    @endif
                </div>

                <!-- Security -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Keselamatan</h3>
                    <div class="space-y-3">
                        <button onclick="changePassword()" 
                                class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg transition">
                            <i class="fas fa-lock mr-2"></i> Tukar Kata Laluan
                        </button>
                        
                        <button onclick="enableTwoFactor()" 
                                class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg transition">
                            <i class="fas fa-shield-alt mr-2"></i> 2FA Authentication
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div id="changePasswordModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Tukar Kata Laluan</h3>
                <button onclick="closePasswordModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="changePasswordForm">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kata Laluan Semasa</label>
                    <input type="password" name="current_password" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kata Laluan Baru</label>
                    <input type="password" name="password" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sahkan Kata Laluan Baru</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closePasswordModal()" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                        Tukar Kata Laluan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function changePassword() {
    document.getElementById('changePasswordModal').classList.remove('hidden');
}

function closePasswordModal() {
    document.getElementById('changePasswordModal').classList.add('hidden');
    document.getElementById('changePasswordForm').reset();
}

function enableTwoFactor() {
    alert('Fungsi 2FA akan tersedia tidak lama lagi');
}

document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/customer/change-password', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closePasswordModal();
            alert('Kata laluan berjaya ditukar');
        } else {
            alert('Ralat: ' + (data.message || 'Gagal menukar kata laluan'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ralat menukar kata laluan');
    });
});
</script>
@endsection