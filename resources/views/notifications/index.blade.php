@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-50 via-blue-50 to-indigo-100 dark:from-gray-900 dark:via-purple-900 dark:to-indigo-900">
    <div class="container mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                    <i class="fas fa-bell mr-3 text-purple-600"></i>
                    Notifications
                </h1>
                <p class="text-gray-600 dark:text-gray-300 mt-2">Stay updated with your orders and system updates</p>
            </div>
            
            <div class="flex items-center space-x-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg px-4 py-2 shadow-sm border">
                    <div class="flex items-center space-x-4 text-sm">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                            <span class="text-gray-600 dark:text-gray-300">Total: {{ $stats['total'] }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                            <span class="text-gray-600 dark:text-gray-300">Unread: {{ $stats['unread'] }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                            <span class="text-gray-600 dark:text-gray-300">Important: {{ $stats['important'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 mb-6">
            <form method="GET" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Category</label>
                    <select name="category" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-white">
                        <option value="">All Categories</option>
                        <option value="order" {{ request('category') === 'order' ? 'selected' : '' }}>Orders</option>
                        <option value="artwork" {{ request('category') === 'artwork' ? 'selected' : '' }}>Artwork</option>
                        <option value="payment" {{ request('category') === 'payment' ? 'selected' : '' }}>Payment</option>
                        <option value="system" {{ request('category') === 'system' ? 'selected' : '' }}>System</option>
                        <option value="account" {{ request('category') === 'account' ? 'selected' : '' }}>Account</option>
                    </select>
                </div>

                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                    <select name="read_status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-white">
                        <option value="">All</option>
                        <option value="unread" {{ request('read_status') === 'unread' ? 'selected' : '' }}>Unread</option>
                        <option value="read" {{ request('read_status') === 'read' ? 'selected' : '' }}>Read</option>
                    </select>
                </div>

                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type</label>
                    <select name="type" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-white">
                        <option value="">All Types</option>
                        <option value="success" {{ request('type') === 'success' ? 'selected' : '' }}>Success</option>
                        <option value="info" {{ request('type') === 'info' ? 'selected' : '' }}>Info</option>
                        <option value="warning" {{ request('type') === 'warning' ? 'selected' : '' }}>Warning</option>
                        <option value="error" {{ request('type') === 'error' ? 'selected' : '' }}>Error</option>
                    </select>
                </div>

                <div class="flex items-center space-x-2">
                    <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <i class="fas fa-filter mr-2"></i>
                        Filter
                    </button>
                    
                    <a href="{{ route('notifications.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800 dark:text-gray-400 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                        Clear
                    </a>

                    @if($stats['unread'] > 0)
                        <form method="POST" action="{{ route('notifications.mark-all-read') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 text-purple-600 hover:text-purple-800 border border-purple-300 rounded-lg hover:bg-purple-50">
                                <i class="fas fa-check mr-2"></i>
                                Mark All Read
                            </button>
                        </form>
                    @endif
                </div>
            </form>
        </div>

        <!-- Notifications List -->
        <div class="space-y-4">
            @forelse($notifications as $notification)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden
                           {{ !$notification->is_read ? 'ring-2 ring-purple-500/20' : '' }}">
                    
                    <div class="p-6">
                        <div class="flex items-start space-x-4">
                            <!-- Icon -->
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center
                                           {{ $notification->type === 'success' ? 'bg-green-100 text-green-600 dark:bg-green-900/20 dark:text-green-400' : '' }}
                                           {{ $notification->type === 'info' ? 'bg-blue-100 text-blue-600 dark:bg-blue-900/20 dark:text-blue-400' : '' }}
                                           {{ $notification->type === 'warning' ? 'bg-yellow-100 text-yellow-600 dark:bg-yellow-900/20 dark:text-yellow-400' : '' }}
                                           {{ $notification->type === 'error' ? 'bg-red-100 text-red-600 dark:bg-red-900/20 dark:text-red-400' : '' }}">
                                    <i class="{{ $notification->type_icon }} text-lg"></i>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3 mb-2">
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                                {{ $notification->title }}
                                            </h3>
                                            
                                            <div class="flex items-center space-x-2">
                                                @if(!$notification->is_read)
                                                    <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                                                @endif
                                                
                                                @if($notification->is_important)
                                                    <span class="text-red-500" title="Important">
                                                        <i class="fas fa-exclamation-triangle"></i>
                                                    </span>
                                                @endif

                                                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full
                                                             {{ $notification->category === 'order' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/20 dark:text-purple-400' : '' }}
                                                             {{ $notification->category === 'artwork' ? 'bg-pink-100 text-pink-800 dark:bg-pink-900/20 dark:text-pink-400' : '' }}
                                                             {{ $notification->category === 'payment' ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400' : '' }}
                                                             {{ $notification->category === 'system' ? 'bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-400' : '' }}
                                                             {{ $notification->category === 'account' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400' : '' }}">
                                                    <i class="{{ $notification->category_icon }} mr-1"></i>
                                                    {{ ucfirst($notification->category) }}
                                                </span>
                                            </div>
                                        </div>

                                        <p class="text-gray-700 dark:text-gray-300 mb-3">{{ $notification->message }}</p>

                                        <div class="flex items-center justify-between">
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $notification->time_ago }}
                                            </p>

                                            <div class="flex items-center space-x-3">
                                                @if(!$notification->is_read)
                                                    <form method="POST" action="{{ route('notifications.mark-read', $notification) }}" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-sm text-purple-600 hover:text-purple-800 dark:text-purple-400">
                                                            Mark as read
                                                        </button>
                                                    </form>
                                                @else
                                                    <form method="POST" action="{{ route('notifications.mark-unread', $notification) }}" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-sm text-gray-600 hover:text-gray-800 dark:text-gray-400">
                                                            Mark as unread
                                                        </button>
                                                    </form>
                                                @endif

                                                <form method="POST" action="{{ route('notifications.destroy', $notification) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this notification?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 dark:text-red-400">
                                                        Delete
                                                    </button>
                                                </form>

                                                @if($notification->related_type && $notification->related_id)
                                                    @if($notification->category === 'order')
                                                        <a href="{{ route('dashboard.orders') }}" class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400">
                                                            View Order
                                                        </a>
                                                    @elseif($notification->category === 'artwork')
                                                        <a href="{{ route('dashboard.orders') }}" class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400">
                                                            View Artwork
                                                        </a>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-12 text-center">
                    <i class="fas fa-bell-slash text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No notifications found</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">
                        @if(request()->hasAny(['category', 'read_status', 'type']))
                            Try adjusting your filters to see more notifications.
                        @else
                            You're all caught up! New notifications will appear here.
                        @endif
                    </p>
                    
                    @if(request()->hasAny(['category', 'read_status', 'type']))
                        <a href="{{ route('notifications.index') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                            <i class="fas fa-refresh mr-2"></i>
                            Clear Filters
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($notifications->hasPages())
            <div class="mt-8">
                {{ $notifications->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50" id="success-toast">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-3"></i>
            {{ session('success') }}
        </div>
    </div>

    <script>
        setTimeout(function() {
            document.getElementById('success-toast').style.display = 'none';
        }, 5000);
    </script>
@endif
@endsection