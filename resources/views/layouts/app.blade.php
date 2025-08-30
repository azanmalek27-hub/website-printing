<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.ts'])
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="min-h-screen bg-gray-50">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg border-b border-gray-200 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <a href="{{ route('welcome') }}" class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-600 to-blue-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-print text-white text-lg"></i>
                            </div>
                            <span class="text-xl font-bold text-gray-900">PrintBanner</span>
                        </a>
                    </div>
                    
                    <!-- Desktop Navigation -->
                    <div class="hidden md:flex items-center space-x-6">
                        <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-purple-600 transition-colors">
                            <i class="fas fa-box mr-2"></i>Products
                        </a>
                        <a href="{{ route('dashboard.index') }}" class="text-gray-600 hover:text-purple-600 transition-colors {{ request()->routeIs('dashboard.index') ? 'text-purple-600 font-medium' : '' }}">
                            <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                        </a>
                        <a href="{{ route('dashboard.orders') }}" class="text-gray-600 hover:text-purple-600 transition-colors {{ request()->routeIs('dashboard.orders') ? 'text-purple-600 font-medium' : '' }}">
                            <i class="fas fa-shopping-cart mr-2"></i>My Orders
                        </a>
                        <a href="{{ route('dashboard.profile') }}" class="text-gray-600 hover:text-purple-600 transition-colors {{ request()->routeIs('dashboard.profile*') ? 'text-purple-600 font-medium' : '' }}">
                            <i class="fas fa-user mr-2"></i>Profile
                        </a>
                        <a href="{{ route('notifications.index') }}" class="text-gray-600 hover:text-purple-600 transition-colors relative">
                            <i class="fas fa-bell mr-2"></i>Notifications
                            @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                            @endif
                        </a>
                        
                        <!-- User Menu -->
                        <div class="relative ml-3">
                            <div class="flex items-center space-x-3">
                                <!-- Tier Badge -->
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if(auth()->user()->tier === 'premium') bg-yellow-100 text-yellow-800
                                    @elseif(auth()->user()->tier === 'gold') bg-yellow-50 text-yellow-700
                                    @elseif(auth()->user()->tier === 'classic') bg-gray-100 text-gray-800
                                    @else bg-gray-50 text-gray-600 @endif">
                                    <i class="fas fa-star mr-1"></i>
                                    {{ ucfirst(auth()->user()->tier) }}
                                </span>
                                
                                <!-- User Info -->
                                <div class="text-sm text-right">
                                    <div class="font-medium text-gray-700">{{ auth()->user()->name }}</div>
                                    <div class="text-gray-500">{{ auth()->user()->email }}</div>
                                </div>
                                
                                <!-- User Avatar -->
                                <div class="w-8 h-8 bg-gradient-to-br from-purple-400 to-pink-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-sm font-medium">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                </div>
                                
                                <!-- Logout -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm transition-colors">
                                        <i class="fas fa-sign-out-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile menu button -->
                    <div class="md:hidden flex items-center">
                        <button type="button" class="text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-purple-500 p-2 rounded-md" onclick="toggleMobileMenu()">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Navigation Menu -->
            <div id="mobileMenu" class="md:hidden hidden bg-white border-t border-gray-200">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="{{ route('products.index') }}" class="block px-3 py-2 text-gray-600 hover:text-purple-600 hover:bg-gray-50 rounded-md">
                        <i class="fas fa-box mr-2"></i>Products
                    </a>
                    <a href="{{ route('dashboard.index') }}" class="block px-3 py-2 text-gray-600 hover:text-purple-600 hover:bg-gray-50 rounded-md {{ request()->routeIs('dashboard.index') ? 'text-purple-600 bg-purple-50' : '' }}">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>
                    <a href="{{ route('dashboard.orders') }}" class="block px-3 py-2 text-gray-600 hover:text-purple-600 hover:bg-gray-50 rounded-md {{ request()->routeIs('dashboard.orders') ? 'text-purple-600 bg-purple-50' : '' }}">
                        <i class="fas fa-shopping-cart mr-2"></i>My Orders
                    </a>
                    <a href="{{ route('dashboard.profile') }}" class="block px-3 py-2 text-gray-600 hover:text-purple-600 hover:bg-gray-50 rounded-md {{ request()->routeIs('dashboard.profile*') ? 'text-purple-600 bg-purple-50' : '' }}">
                        <i class="fas fa-user mr-2"></i>Profile
                    </a>
                    <a href="{{ route('notifications.index') }}" class="block px-3 py-2 text-gray-600 hover:text-purple-600 hover:bg-gray-50 rounded-md">
                        <i class="fas fa-bell mr-2"></i>Notifications
                        @if(auth()->user()->unreadNotifications->count() > 0)
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 ml-2">
                            {{ auth()->user()->unreadNotifications->count() }}
                        </span>
                        @endif
                    </a>
                </div>
                <div class="pt-4 pb-3 border-t border-gray-200">
                    <div class="px-3 pb-3">
                        <div class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</div>
                        <div class="text-sm text-gray-500">{{ auth()->user()->email }}</div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-2
                            @if(auth()->user()->tier === 'premium') bg-yellow-100 text-yellow-800
                            @elseif(auth()->user()->tier === 'gold') bg-yellow-50 text-yellow-700
                            @elseif(auth()->user()->tier === 'classic') bg-gray-100 text-gray-800
                            @else bg-gray-50 text-gray-600 @endif">
                            <i class="fas fa-star mr-1"></i>
                            {{ ucfirst(auth()->user()->tier) }} Member
                        </span>
                    </div>
                    <div class="px-3">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 text-gray-600 hover:text-red-600 hover:bg-gray-50 rounded-md">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Breadcrumb -->
        @if(isset($breadcrumbs))
        <div class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        @foreach($breadcrumbs as $breadcrumb)
                        <li class="inline-flex items-center">
                            @if(!$loop->first)
                                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            @endif
                            @if($loop->last)
                                <span class="text-sm font-medium text-gray-500">{{ $breadcrumb['name'] }}</span>
                            @else
                                <a href="{{ $breadcrumb['url'] }}" class="text-sm font-medium text-purple-600 hover:text-purple-800">
                                    {{ $breadcrumb['name'] }}
                                </a>
                            @endif
                        </li>
                        @endforeach
                    </ol>
                </nav>
            </div>
        </div>
        @endif

        <!-- Flash Messages -->
        @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" onclick="this.parentElement.parentElement.style.display='none';">
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </span>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" onclick="this.parentElement.parentElement.style.display='none';">
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </span>
            </div>
        </div>
        @endif

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 mt-12">
            <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <a href="/" class="flex items-center space-x-3 mb-4 hover:opacity-80 transition-opacity">
                            <div class="w-8 h-8 bg-gradient-to-br from-purple-600 to-blue-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-print text-white text-sm"></i>
                            </div>
                            <span class="text-lg font-bold text-gray-900">PrintBanner</span>
                        </a>
                        <p class="text-gray-600 text-sm">Professional printing services for all your business needs.</p>
                    </div>
                    
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Products</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('products.index') }}?type=banner" class="text-gray-600 hover:text-purple-600 text-sm">Banners</a></li>
                            <li><a href="{{ route('products.index') }}?type=poster" class="text-gray-600 hover:text-purple-600 text-sm">Posters</a></li>
                            <li><a href="{{ route('products.index') }}?type=sticker" class="text-gray-600 hover:text-purple-600 text-sm">Stickers</a></li>
                            <li><a href="{{ route('products.index') }}?type=backdrop" class="text-gray-600 hover:text-purple-600 text-sm">Backdrops</a></li>
                        </ul>
                    </div>
                    
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Account</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('dashboard.index') }}" class="text-gray-600 hover:text-purple-600 text-sm">Dashboard</a></li>
                            <li><a href="{{ route('dashboard.orders') }}" class="text-gray-600 hover:text-purple-600 text-sm">My Orders</a></li>
                            <li><a href="{{ route('dashboard.profile') }}" class="text-gray-600 hover:text-purple-600 text-sm">Profile</a></li>
                            <li><a href="{{ route('notifications.index') }}" class="text-gray-600 hover:text-purple-600 text-sm">Notifications</a></li>
                        </ul>
                    </div>
                    
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-4">Support</h3>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-600 hover:text-purple-600 text-sm">Help Center</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-purple-600 text-sm">Contact Us</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-purple-600 text-sm">Terms of Service</a></li>
                            <li><a href="#" class="text-gray-600 hover:text-purple-600 text-sm">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 mt-8 pt-8">
                    <p class="text-center text-gray-500 text-sm">
                        &copy; {{ date('Y') }} PrintBanner. All rights reserved.
                    </p>
                </div>
            </div>
        </footer>
    </div>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('mobileMenu');
            const button = event.target.closest('button');
            
            if (!menu.contains(event.target) && !button?.onclick?.toString().includes('toggleMobileMenu')) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>