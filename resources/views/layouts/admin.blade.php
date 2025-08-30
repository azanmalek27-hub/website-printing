<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - {{ config('app.name') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.ts'])
    
    <!-- Custom Head Section -->
    @yield('head')
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <div class="flex h-screen bg-gray-100 dark:bg-gray-900">
        <!-- Sidebar -->
        <div class="sidebar fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-br from-purple-900 via-purple-800 to-indigo-900 transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 lg:transform-none flex flex-col">
            <div class="flex items-center justify-center h-20 shadow-md bg-black/20 flex-shrink-0">
                <a href="/" class="text-2xl font-bold text-white hover:opacity-80 transition-opacity">
                    <i class="fas fa-print mr-2"></i>
                    PrintBanner Admin
                </a>
            </div>
            
            <nav class="flex-1 px-4 py-8 overflow-y-auto">
                <div class="space-y-2">
                    <!-- Main Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 text-white' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Dashboard
                    </a>

                    <!-- Enterprise Features -->
                    <a href="{{ route('admin.enterprise') }}" class="flex items-center px-4 py-3 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.enterprise') ? 'bg-white/10 text-white' : '' }}">
                        <i class="fas fa-crown mr-3"></i>
                        Enterprise Features
                    </a>

                    @if(auth()->user() && auth()->user()->hasRole('super-admin'))
                    <!-- Super Admin Panel -->
                    <div class="mt-6">
                        <h3 class="px-4 text-xs font-medium text-white/50 uppercase tracking-wider">Super Admin</h3>
                        <div class="mt-2 space-y-1">
                            <a href="{{ route('admin.super-admin.dashboard') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.super-admin.dashboard') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-tachometer-alt mr-3"></i>
                                Dashboard
                            </a>
                            
                            <a href="{{ route('admin.super-admin.pages') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.super-admin.pages*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-ban mr-3"></i>
                                Page Management
                            </a>
                            
                            <a href="{{ route('admin.super-admin.users') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.super-admin.users*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-users-cog mr-3"></i>
                                User Management
                            </a>
                            
                            <a href="{{ route('admin.super-admin.security') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.super-admin.security*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-shield-alt mr-3"></i>
                                Security Center
                            </a>
                            
                            <a href="{{ route('admin.super-admin.backups') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.super-admin.backups*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-database mr-3"></i>
                                Backups
                            </a>
                            
                            <a href="{{ route('admin.super-admin.logs') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.super-admin.logs*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-file-alt mr-3"></i>
                                System Logs
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Business Management -->
                    <div class="mt-6">
                        <h3 class="px-4 text-xs font-medium text-white/50 uppercase tracking-wider">Business</h3>
                        <div class="mt-2 space-y-1">
                            <a href="{{ route('admin.orders.index') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.orders*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-shopping-cart mr-3"></i>
                                Orders
                            </a>
                            
                            <a href="{{ route('admin.customers') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.customers*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-users mr-3"></i>
                                Customers
                            </a>
                            
                            <a href="{{ route('admin.credits.index') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.credits*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-coins mr-3"></i>
                                Credit Management
                            </a>
                            
                            <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.products*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-box mr-3"></i>
                                Products
                            </a>

                            <a href="{{ route('admin.artwork-files.index') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.artwork-files*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-images mr-3"></i>
                                Artwork Files
                            </a>
                            
                            <a href="{{ route('admin.media.index') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.media*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-photo-video mr-3"></i>
                                Media Library
                            </a>
                        </div>
                    </div>

                    <!-- Inventory & Resources -->
                    <div class="mt-6">
                        <h3 class="px-4 text-xs font-medium text-white/50 uppercase tracking-wider">Inventory</h3>
                        <div class="mt-2 space-y-1">
                            <a href="{{ route('admin.materials') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.materials*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-layer-group mr-3"></i>
                                Materials
                            </a>
                            
                            <a href="{{ route('admin.machines') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.machines*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-print mr-3"></i>
                                Machines
                            </a>

                            <a href="{{ route('admin.service-levels') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.service-levels*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-clock mr-3"></i>
                                Service Levels
                            </a>
                        </div>
                    </div>

                    <!-- User Management -->
                    <div class="mt-6">
                        <h3 class="px-4 text-xs font-medium text-white/50 uppercase tracking-wider">User Management</h3>
                        <div class="mt-2 space-y-1">
                            <a href="{{ route('admin.users') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.users*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-user-cog mr-3"></i>
                                All Users
                            </a>
                        </div>
                    </div>

                    <!-- Analytics & Reports -->
                    <div class="mt-6">
                        <h3 class="px-4 text-xs font-medium text-white/50 uppercase tracking-wider">Analytics</h3>
                        <div class="mt-2 space-y-1">
                            <a href="{{ route('admin.reports.dashboard') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.reports*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-chart-bar mr-3"></i>
                                Advanced Reports
                            </a>
                            
                            <a href="{{ route('admin.exports.index') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.exports*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-download mr-3"></i>
                                Data Export
                            </a>

                            <a href="{{ route('admin.audit-logs.index') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.audit-logs*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-clipboard-list mr-3"></i>
                                Audit Logs
                            </a>
                        </div>
                    </div>

                    <!-- Security -->
                    <div class="mt-6">
                        <h3 class="px-4 text-xs font-medium text-white/50 uppercase tracking-wider">Security</h3>
                        <div class="mt-2 space-y-1">
                            <a href="{{ route('admin.rate-limits.index') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.rate-limits*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-shield-alt mr-3"></i>
                                Rate Limiting
                            </a>

                            <a href="{{ route('two-factor.enable') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('two-factor*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-mobile-alt mr-3"></i>
                                Two-Factor Auth
                            </a>
                        </div>
                    </div>

                    <!-- Communications -->
                    <div class="mt-6">
                        <h3 class="px-4 text-xs font-medium text-white/50 uppercase tracking-wider">Communications</h3>
                        <div class="mt-2 space-y-1">
                            <a href="{{ route('admin.emails.index') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.emails*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-envelope mr-3"></i>
                                Email Management
                            </a>

                            <a href="{{ route('notifications.index') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('notifications*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-bell mr-3"></i>
                                Notifications
                            </a>
                        </div>
                    </div>

                    <!-- System -->
                    <div class="mt-6">
                        <h3 class="px-4 text-xs font-medium text-white/50 uppercase tracking-wider">System</h3>
                        <div class="mt-2 space-y-1">
                            <a href="{{ route('admin.settings') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.settings*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-cog mr-3"></i>
                                Settings
                            </a>

                            <a href="{{ route('admin.website-content') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.website-content*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-globe mr-3"></i>
                                Website Content
                            </a>

                            <a href="{{ route('admin.system-config') }}" class="flex items-center px-4 py-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-colors {{ request()->routeIs('admin.system-config*') ? 'bg-white/10 text-white' : '' }}">
                                <i class="fas fa-server mr-3"></i>
                                System Config
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- User Menu -->
            <div class="flex-shrink-0 p-4 border-t border-white/10">
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-3">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white text-sm"></i>
                        </div>
                        <div class="ml-3 flex-1 min-w-0">
                            <p class="text-white text-sm font-medium truncate">{{ auth()->user()?->name ?? 'Admin' }}</p>
                            <p class="text-white/60 text-xs">
                                @if(auth()->user() && auth()->user()->hasRole('super-admin'))
                                    Super Administrator
                                @else
                                    Administrator
                                @endif
                            </p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="w-full text-left text-white/80 hover:text-white text-sm py-2 px-3 hover:bg-white/10 rounded transition-colors">
                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mobile menu button -->
        <div class="lg:hidden">
            <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-purple-500" onclick="toggleSidebar()">
                <span class="sr-only">Open sidebar</span>
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-h-screen">
            <!-- Header -->
            <div class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700 flex-shrink-0">
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <button type="button" class="lg:hidden text-gray-500 hover:text-gray-700" onclick="toggleSidebar()">
                            <i class="fas fa-bars"></i>
                        </button>
                        <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                            @yield('title', 'Admin Panel')
                        </h1>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            {{ now()->format('M d, Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const toggleButton = document.querySelector('[onclick="toggleSidebar()"]');
            
            if (window.innerWidth < 1024 && !sidebar.contains(event.target) && !toggleButton.contains(event.target)) {
                sidebar.classList.add('-translate-x-full');
            }
        });
    </script>
    
    <!-- Custom Scripts Section -->
    @stack('scripts')
</body>
</html>