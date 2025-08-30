@extends('layouts.app')

@section('title', 'Customer Dashboard')

@section('content')
<!-- Header -->
<div class="md:flex md:items-center md:justify-between mb-8">
    <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
            Welcome back, {{ auth()->user()->name }}!
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            Here's what's happening with your orders and account
        </p>
    </div>
    <div class="mt-4 md:mt-0 md:ml-4">
        <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
            <i class="fas fa-plus mr-2"></i>
            New Order
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white overflow-hidden shadow-lg rounded-lg border border-gray-200 hover:shadow-xl transition-shadow duration-200">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-3 rounded-lg">
                        <i class="fas fa-shopping-cart text-white text-xl"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Orders</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ $stats['total_orders'] ?? 0 }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-lg rounded-lg border border-gray-200 hover:shadow-xl transition-shadow duration-200">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="bg-gradient-to-br from-green-500 to-green-600 p-3 rounded-lg">
                        <i class="fas fa-clock text-white text-xl"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">In Progress</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ $stats['in_progress'] ?? 0 }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-lg rounded-lg border border-gray-200 hover:shadow-xl transition-shadow duration-200">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-3 rounded-lg">
                        <i class="fas fa-dollar-sign text-white text-xl"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Spent</dt>
                        <dd class="text-2xl font-semibold text-gray-900">RM {{ number_format($stats['total_spent'] ?? 0, 2) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-lg rounded-lg border border-gray-200 hover:shadow-xl transition-shadow duration-200">
        <div class="p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="bg-gradient-to-br from-yellow-500 to-orange-500 p-3 rounded-lg">
                        <i class="fas fa-star text-white text-xl"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Member Status</dt>
                        <dd class="text-lg font-semibold text-gray-900">{{ ucfirst(auth()->user()->tier) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white shadow-lg rounded-lg border border-gray-200 mb-8">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('products.index', ['type' => 'banner']) }}" class="group p-4 border-2 border-gray-200 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-all duration-200">
                <div class="flex items-center">
                    <i class="fas fa-flag text-2xl text-purple-500 mr-4 group-hover:text-purple-600"></i>
                    <div>
                        <h4 class="font-medium text-gray-900 group-hover:text-purple-900">Order Banners</h4>
                        <p class="text-sm text-gray-500">Custom vinyl banners</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('products.index', ['type' => 'poster']) }}" class="group p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-all duration-200">
                <div class="flex items-center">
                    <i class="fas fa-image text-2xl text-blue-500 mr-4 group-hover:text-blue-600"></i>
                    <div>
                        <h4 class="font-medium text-gray-900 group-hover:text-blue-900">Order Posters</h4>
                        <p class="text-sm text-gray-500">High-quality posters</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('products.index', ['type' => 'sticker']) }}" class="group p-4 border-2 border-gray-200 rounded-lg hover:border-green-500 hover:bg-green-50 transition-all duration-200">
                <div class="flex items-center">
                    <i class="fas fa-certificate text-2xl text-green-500 mr-4 group-hover:text-green-600"></i>
                    <div>
                        <h4 class="font-medium text-gray-900 group-hover:text-green-900">Order Stickers</h4>
                        <p class="text-sm text-gray-500">Custom stickers</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Recent Orders and Notifications -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Orders -->
    <div class="bg-white shadow-lg rounded-lg border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Recent Orders</h3>
                <a href="{{ route('dashboard.orders') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">
                    View All
                </a>
            </div>
        </div>
        <div class="p-6">
            @forelse($recentOrders ?? [] as $order)
            <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg mb-2 last:mb-0">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-pink-500 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-receipt text-white text-sm"></i>
                    </div>
                    <div>
                        <div class="text-sm font-medium text-gray-900">Order #{{ $order['id'] ?? '001' }}</div>
                        <div class="text-xs text-gray-500">{{ $order['created_at'] ?? '2 hours ago' }}</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-sm font-medium text-gray-900">RM {{ number_format($order['total'] ?? 150.00, 2) }}</div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        @if(($order['status'] ?? 'pending') === 'completed') bg-green-100 text-green-800
                        @elseif($order['status'] === 'processing') bg-blue-100 text-blue-800
                        @elseif($order['status'] === 'pending') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($order['status'] ?? 'pending') }}
                    </span>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-4"></i>
                <h4 class="text-lg font-medium text-gray-900 mb-2">No orders yet</h4>
                <p class="text-gray-500 mb-4">Start by browsing our products</p>
                <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Place Your First Order
                </a>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Notifications -->
    <div class="bg-white shadow-lg rounded-lg border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Recent Notifications</h3>
                <a href="{{ route('notifications.index') }}" class="text-sm text-purple-600 hover:text-purple-800 font-medium">
                    View All
                </a>
            </div>
        </div>
        <div class="p-6">
            @forelse($recentNotifications ?? [] as $notification)
            <div class="flex items-start p-3 hover:bg-gray-50 rounded-lg mb-2 last:mb-0">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0 mt-1">
                    <i class="fas fa-bell text-blue-600 text-sm"></i>
                </div>
                <div class="flex-1">
                    <div class="text-sm font-medium text-gray-900 mb-1">{{ $notification['title'] ?? 'Order Update' }}</div>
                    <div class="text-sm text-gray-600 mb-2">{{ $notification['message'] ?? 'Your order has been updated' }}</div>
                    <div class="text-xs text-gray-500">{{ $notification['created_at'] ?? '30 minutes ago' }}</div>
                </div>
                @if(!($notification['read_at'] ?? false))
                <div class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0 mt-2"></div>
                @endif
            </div>
            @empty
            <div class="text-center py-8">
                <i class="fas fa-bell-slash text-4xl text-gray-300 mb-4"></i>
                <h4 class="text-lg font-medium text-gray-900 mb-2">No notifications</h4>
                <p class="text-gray-500">You're all caught up!</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Account Status Banner -->
@if(auth()->user()->tier === 'normal')
<div class="mt-8 bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg shadow-lg">
    <div class="px-6 py-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold mb-2">Upgrade Your Membership</h3>
                <p class="text-purple-100">Get exclusive discounts and priority support with Premium membership!</p>
            </div>
            <div class="ml-6">
                <a href="{{ route('dashboard.profile') }}" class="bg-white text-purple-600 px-6 py-2 rounded-lg font-medium hover:bg-gray-100 transition-colors">
                    Learn More
                </a>
            </div>
        </div>
    </div>
</div>
@endif
@endsection