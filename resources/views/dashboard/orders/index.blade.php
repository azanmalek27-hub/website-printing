@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<!-- Header -->
        <div class="md:flex md:items-center md:justify-between mb-8">
            <div class="flex-1 min-w-0">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                    My Orders
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Track and manage your printing orders
                </p>
            </div>
            <div class="mt-4 md:mt-0 md:ml-4">
                <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                    <i class="fas fa-plus mr-2"></i>New Order
                </a>
            </div>
        </div>

        <!-- Order Status Tabs -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                    <a href="{{ request()->fullUrlWithQuery(['status' => '']) }}" 
                       class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm {{ request('status') == '' ? 'border-purple-500 text-purple-600' : '' }}">
                        All Orders ({{ $statusCounts['all'] ?? 0 }})
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}" 
                       class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm {{ request('status') == 'pending' ? 'border-yellow-500 text-yellow-600' : '' }}">
                        Pending ({{ $statusCounts['pending'] ?? 0 }})
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'processing']) }}" 
                       class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm {{ request('status') == 'processing' ? 'border-blue-500 text-blue-600' : '' }}">
                        Processing ({{ $statusCounts['processing'] ?? 0 }})
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'completed']) }}" 
                       class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm {{ request('status') == 'completed' ? 'border-green-500 text-green-600' : '' }}">
                        Completed ({{ $statusCounts['completed'] ?? 0 }})
                    </a>
                </nav>
            </div>
        </div>

        <!-- Orders List -->
        <div class="bg-white shadow-lg rounded-lg border border-gray-200">
            @forelse($orders ?? collect() as $order)
            <div class="border-b border-gray-200 last:border-b-0">
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">#{{ $order->order_number ?? $order->id }}</h3>
                                <p class="text-sm text-gray-500">{{ $order->created_at->format('M j, Y g:i A') }}</p>
                            </div>
                            <div class="flex items-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                       ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                       ($order->status === 'processing' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800')) }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="text-right">
                                <p class="text-lg font-semibold text-gray-900">RM{{ number_format($order->total, 2) }}</p>
                                <p class="text-sm text-gray-500">{{ $order->orderItems->count() }} item(s)</p>
                            </div>
                            <div class="flex space-x-2">
                                <button class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                                    <i class="fas fa-eye mr-2"></i>View
                                </button>
                                @if($order->status === 'pending')
                                <button class="inline-flex items-center px-3 py-2 border border-red-300 shadow-sm text-sm leading-4 font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    <i class="fas fa-times mr-2"></i>Cancel
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Order Items Summary -->
                    @if($order->orderItems->count() > 0)
                    <div class="mt-4 border-t border-gray-200 pt-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach($order->orderItems->take(3) as $item)
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-print text-purple-600"></i>
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $item->product->name ?? 'Product' }}</p>
                                    <p class="text-sm text-gray-500">Qty: {{ $item->quantity }}</p>
                                </div>
                            </div>
                            @endforeach
                            @if($order->orderItems->count() > 3)
                            <div class="text-sm text-gray-500">
                                +{{ $order->orderItems->count() - 3 }} more items
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-12">
                <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No orders yet</h3>
                <p class="text-gray-600 mb-4">You haven't placed any orders yet. Start browsing our products!</p>
                <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 transition-all duration-200">
                    <i class="fas fa-plus mr-2"></i>Create Your First Order
                </a>
            </div>
            @endforelse
        </div>

<!-- Pagination -->
@if(isset($orders) && $orders->hasPages())
<div class="mt-6 flex justify-center">
    {{ $orders->links() }}
</div>
@endif
@endsection