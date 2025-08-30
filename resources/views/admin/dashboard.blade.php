@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="p-6 max-w-full">
    <!-- Welcome Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Admin Dashboard</h1>
        <p class="mt-2 text-gray-600 dark:text-gray-300">Welcome back, {{ auth()->user()->name }}. Here's what's happening with your business.</p>
    </div>

    <!-- Enterprise Features Quick Access -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Enterprise Features</h2>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors">
                <i class="fas fa-crown mr-2"></i>
                View All Features
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <a href="{{ route('admin.orders.index') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white p-4 rounded-lg transition-all transform hover:scale-105">
                <div class="flex items-center">
                    <i class="fas fa-chart-bar text-2xl mr-3"></i>
                    <div>
                        <div class="font-semibold">Analytics</div>
                        <div class="text-sm opacity-90">Advanced Reports</div>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('admin.media.index') }}" class="bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white p-4 rounded-lg transition-all transform hover:scale-105">
                <div class="flex items-center">
                    <i class="fas fa-images text-2xl mr-3"></i>
                    <div>
                        <div class="font-semibold">Media Library</div>
                        <div class="text-sm opacity-90">Asset Management</div>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('admin.credits.index') }}" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white p-4 rounded-lg transition-all transform hover:scale-105">
                <div class="flex items-center">
                    <i class="fas fa-shield-alt text-2xl mr-3"></i>
                    <div>
                        <div class="font-semibold">Security</div>
                        <div class="text-sm opacity-90">Rate Limiting</div>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('admin.credits.export') }}" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white p-4 rounded-lg transition-all transform hover:scale-105">
                <div class="flex items-center">
                    <i class="fas fa-download text-2xl mr-3"></i>
                    <div>
                        <div class="font-semibold">Export</div>
                        <div class="text-sm opacity-90">Data Management</div>
                    </div>
                </div>
            </a>
            
            <a href="{{ route('admin.audit-logs.index') }}" class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white p-4 rounded-lg transition-all transform hover:scale-105">
                <div class="flex items-center">
                    <i class="fas fa-clipboard-list text-2xl mr-3"></i>
                    <div>
                        <div class="font-semibold">Audit</div>
                        <div class="text-sm opacity-90">System Logs</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Business Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Orders -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-md flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-blue-600 dark:text-blue-400"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Orders</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ number_format($businessStats['total_orders'] ?? 0) }}</p>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                    <span class="text-green-600 dark:text-green-400 mr-1">{{ $businessStats['pending_orders'] ?? 0 }}</span>
                    pending orders
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 dark:bg-green-900 rounded-md flex items-center justify-center">
                        <i class="fas fa-users text-green-600 dark:text-green-400"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Customers</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ number_format($businessStats['total_customers'] ?? 0) }}</p>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                    <span class="text-green-600 dark:text-green-400 mr-1">{{ $businessStats['active_customers'] ?? 0 }}</span>
                    active customers
                </div>
            </div>
        </div>

        <!-- Monthly Revenue -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-yellow-100 dark:bg-yellow-900 rounded-md flex items-center justify-center">
                        <i class="fas fa-dollar-sign text-yellow-600 dark:text-yellow-400"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">This Month</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-white">RM {{ number_format($businessStats['revenue_this_month'] ?? 0, 2) }}</p>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                    Today: <span class="text-green-600 dark:text-green-400 ml-1">RM {{ number_format($businessStats['revenue_today'] ?? 0, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Credit Management -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900 rounded-md flex items-center justify-center">
                        <i class="fas fa-coins text-purple-600 dark:text-purple-400"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Credits</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-white">RM {{ number_format($creditStats['total_credits'] ?? 0, 2) }}</p>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                    <a href="{{ route('admin.credits.index') }}" class="text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300">
                        Manage Credits →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Enterprise Features Status -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Security Features -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Security Features</h3>
            </div>
            <div class="p-6">
                @foreach($enterpriseFeatures ?? [] as $key => $feature)
                @if(in_array($key, ['two_factor_auth', 'rate_limiting']))
                <div class="flex items-center justify-between py-3 {{ !$loop->last ? 'border-b border-gray-100 dark:border-gray-700' : '' }}">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                            @if($key === 'two_factor_auth') Two-Factor Authentication
                            @elseif($key === 'rate_limiting') Rate Limiting
                            @endif
                        </span>
                    </div>
                    <span class="text-sm text-gray-500 dark:text-gray-400">
                        @if($key === 'two_factor_auth') {{ $feature['users_enrolled'] ?? 0 }} users enrolled
                        @elseif($key === 'rate_limiting') {{ $feature['violations_today'] ?? 0 }} violations today
                        @endif
                    </span>
                </div>
                @endif
                @endforeach
            </div>
        </div>

        <!-- System Features -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">System Features</h3>
            </div>
            <div class="p-6">
                @foreach($enterpriseFeatures ?? [] as $key => $feature)
                @if(in_array($key, ['audit_logging', 'email_notifications']))
                <div class="flex items-center justify-between py-3 {{ !$loop->last ? 'border-b border-gray-100 dark:border-gray-700' : '' }}">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                            @if($key === 'audit_logging') Audit Logging
                            @elseif($key === 'email_notifications') Email Notifications
                            @endif
                        </span>
                    </div>
                    <span class="text-sm text-gray-500 dark:text-gray-400">
                        @if($key === 'audit_logging') {{ $feature['entries_today'] ?? 0 }} entries today
                        @elseif($key === 'email_notifications') {{ $feature['sent_today'] ?? 0 }} sent today
                        @endif
                    </span>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Activities & Orders -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Activities -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Activities</h3>
                <a href="{{ route('admin.audit-logs.index') }}" class="text-sm text-purple-600 hover:text-purple-700 dark:text-purple-400">View All</a>
            </div>
            <div class="p-6">
                @forelse($recentActivities ?? [] as $activity)
                <div class="flex items-start space-x-3 py-3 {{ !$loop->last ? 'border-b border-gray-100 dark:border-gray-700' : '' }}">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-circle text-purple-600 dark:text-purple-400 text-xs"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $activity->user?->name ?? 'System' }}
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $activity->description }}
                        </p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                            {{ $activity->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <i class="fas fa-clipboard-list text-gray-400 text-3xl mb-4"></i>
                    <p class="text-gray-500 dark:text-gray-400">No recent activities</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Orders</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-purple-600 hover:text-purple-700 dark:text-purple-400">View All</a>
            </div>
            <div class="p-6">
                @forelse($recentOrders ?? [] as $order)
                <div class="flex items-center justify-between py-3 {{ !$loop->last ? 'border-b border-gray-100 dark:border-gray-700' : '' }}">
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-blue-600 dark:text-blue-400 text-xs"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                Order #{{ $order->id }}
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $order->user?->name ?? 'Guest' }}
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                            RM {{ number_format($order->total_amount, 2) }}
                        </p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">
                            {{ $order->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <i class="fas fa-shopping-cart text-gray-400 text-3xl mb-4"></i>
                    <p class="text-gray-500 dark:text-gray-400">No recent orders</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Security Events -->
    @if(($recentSecurityEvents ?? collect())->count() > 0)
    <div class="mt-8">
        <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border border-yellow-200 dark:border-yellow-800 p-6">
            <div class="flex items-center mb-4">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-600 dark:text-yellow-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
                        Recent Security Events
                    </h3>
                </div>
            </div>
            <div class="space-y-2">
                @foreach($recentSecurityEvents ?? [] as $event)
                <div class="text-sm text-yellow-700 dark:text-yellow-300">
                    Failed login from {{ $event->ip_address }} 
                    @if($event->user)
                        for user {{ $event->user->email }}
                    @endif
                    - {{ $event->attempted_at->diffForHumans() }}
                </div>
                @endforeach
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.credits.index') }}" class="text-sm font-medium text-yellow-600 dark:text-yellow-400 hover:text-yellow-500">
                    Review security settings →
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection