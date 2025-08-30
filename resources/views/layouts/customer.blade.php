<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'Printing System') }}</title>
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.ts'])
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Styles -->
    <style>
        [x-cloak] { display: none !important; }
        .sidebar-item:hover { background-color: #f3f4f6; }
        .sidebar-item.active { background-color: #3b82f6; color: white; }
        .sidebar-item.active i { color: white; }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-lg flex-shrink-0">
            <!-- Logo -->
            <div class="flex items-center justify-center h-16 border-b border-gray-200">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-print text-blue-600 text-xl"></i>
                    <span class="font-bold text-xl text-gray-800">PrintPro</span>
                </div>
            </div>

            <!-- User Info -->
            <div class="p-4 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <span class="text-blue-600 font-semibold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-sm text-gray-500">{{ ucfirst(Auth::user()->customer_tier ?? 'Standard') }}</p>
                    </div>
                </div>
                <div class="mt-3 p-2 bg-green-50 rounded-lg">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-600">Baki Kredit:</span>
                        <span class="text-sm font-semibold text-green-600">RM {{ number_format(Auth::user()->credit_balance, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="mt-6">
                <div class="px-4">
                    <a href="{{ route('customer.dashboard') }}" 
                       class="sidebar-item flex items-center space-x-3 px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home text-gray-400"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="{{ route('products.simple-order') }}" 
                       class="sidebar-item flex items-center space-x-3 px-3 py-2 rounded-lg mt-2 transition-colors {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i class="fas fa-plus-circle text-gray-400"></i>
                        <span>Pesanan Baru</span>
                    </a>
                    
                    <a href="{{ route('customer.orders') }}" 
                       class="sidebar-item flex items-center space-x-3 px-3 py-2 rounded-lg mt-2 transition-colors {{ request()->routeIs('customer.orders*') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-list text-gray-400"></i>
                        <span>Pesanan Saya</span>
                    </a>
                    
                    <a href="{{ route('customer.credit-history') }}" 
                       class="sidebar-item flex items-center space-x-3 px-3 py-2 rounded-lg mt-2 transition-colors {{ request()->routeIs('customer.credit-history') ? 'active' : '' }}">
                        <i class="fas fa-wallet text-gray-400"></i>
                        <span>Sejarah Kredit</span>
                    </a>
                    
                    <a href="{{ route('customer.profile') }}" 
                       class="sidebar-item flex items-center space-x-3 px-3 py-2 rounded-lg mt-2 transition-colors {{ request()->routeIs('customer.profile') ? 'active' : '' }}">
                        <i class="fas fa-user-cog text-gray-400"></i>
                        <span>Profil Saya</span>
                    </a>
                    
                    <a href="{{ route('customer.notifications') }}" 
                       class="sidebar-item flex items-center space-x-3 px-3 py-2 rounded-lg mt-2 transition-colors {{ request()->routeIs('customer.notifications') ? 'active' : '' }}">
                        <i class="fas fa-bell text-gray-400"></i>
                        <span>Notifikasi</span>
                        @if(Auth::user()->unreadNotifications->count() > 0)
                        <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1">{{ Auth::user()->unreadNotifications->count() }}</span>
                        @endif
                    </a>
                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200 mt-6 pt-6 px-4">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-3">Bantuan</p>
                    
                    <div class="space-y-2">
                        <div class="flex items-center space-x-3 px-3 py-2 text-sm text-gray-600">
                            <i class="fas fa-phone text-gray-400"></i>
                            <span>+60123456789</span>
                        </div>
                        
                        <div class="flex items-center space-x-3 px-3 py-2 text-sm text-gray-600">
                            <i class="fas fa-envelope text-gray-400"></i>
                            <span>support@printing.com</span>
                        </div>
                    </div>
                </div>

                <!-- Logout -->
                <div class="px-4 mt-6 pt-6 border-t border-gray-200">
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="sidebar-item flex items-center space-x-3 px-3 py-2 rounded-lg transition-colors w-full text-left text-red-600 hover:bg-red-50">
                            <i class="fas fa-sign-out-alt text-red-500"></i>
                            <span>Log Keluar</span>
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-xl font-semibold text-gray-900">@yield('title', 'Dashboard')</h1>
                        </div>
                        <div class="flex items-center space-x-4">
                            <!-- Quick Stats -->
                            <div class="hidden md:flex items-center space-x-6">
                                <div class="text-center">
                                    <p class="text-xs text-gray-500">Pesanan Aktif</p>
                                    <p class="text-sm font-semibold text-blue-600">{{ Auth::user()->orders()->whereNotIn('status', ['completed', 'cancelled'])->count() }}</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-xs text-gray-500">Menunggu Artwork</p>
                                    <p class="text-sm font-semibold text-orange-600">{{ Auth::user()->orders()->where('status', 'pending_artwork')->count() }}</p>
                                </div>
                            </div>

                            <!-- Mobile Menu Button -->
                            <button class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100" onclick="toggleSidebar()">
                                <i class="fas fa-bars"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-auto">
                @if(session('success'))
                <div class="mx-6 mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                    <span class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                        <i class="fas fa-times cursor-pointer"></i>
                    </span>
                </div>
                @endif

                @if(session('error'))
                <div class="mx-6 mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                    <span class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                        <i class="fas fa-times cursor-pointer"></i>
                    </span>
                </div>
                @endif

                @if ($errors->any())
                <div class="mx-6 mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <span class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                        <i class="fas fa-times cursor-pointer"></i>
                    </span>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 md:hidden hidden" onclick="toggleSidebar()"></div>

    <script>
        function toggleSidebar() {
            const overlay = document.getElementById('sidebarOverlay');
            const sidebar = document.querySelector('.w-64');
            
            if (overlay.classList.contains('hidden')) {
                overlay.classList.remove('hidden');
                sidebar.style.transform = 'translateX(0)';
            } else {
                overlay.classList.add('hidden');
                sidebar.style.transform = 'translateX(-100%)';
            }
        }

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(alert => alert.remove());
        }, 5000);

        // Real-time credit balance update
        function updateCreditBalance() {
            fetch('{{ route("customer.dashboard.refresh") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const creditElement = document.querySelector('.text-green-600');
                        if (creditElement) {
                            creditElement.textContent = 'RM ' + parseFloat(data.credit_balance).toFixed(2);
                        }
                    }
                })
                .catch(error => console.log('Error updating credit balance:', error));
        }

        // Update credit balance every 60 seconds
        setInterval(updateCreditBalance, 60000);
    </script>
</body>
</html>