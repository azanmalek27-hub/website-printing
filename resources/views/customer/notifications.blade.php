@extends('layouts.customer')

@section('title', 'Notifikasi')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold text-gray-900">Notifikasi</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">{{ $notifications->count() }} notifikasi</span>
                    @if($notifications->where('read_at', null)->count() > 0)
                        <form method="POST" action="{{ route('customer.notifications.mark-all-read') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                Tandai semua dibaca
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Notification Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2L3 7v11a1 1 0 001 1h3a1 1 0 001-1v-4h4v4a1 1 0 001 1h3a1 1 0 001-1V7l-7-5z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Belum Dibaca</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $notifications->where('read_at', null)->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Telah Dibaca</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $notifications->where('read_at', '!=', null)->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Jumlah</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $notifications->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications List -->
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Senarai Notifikasi</h3>
            </div>
            <ul class="divide-y divide-gray-200">
                @forelse($notifications as $notification)
                    <li class="px-4 py-4 sm:px-6 {{ $notification->read_at ? 'bg-white' : 'bg-blue-50' }}">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    @php
                                        $iconClass = 'w-8 h-8 rounded-full flex items-center justify-center';
                                        $iconColor = 'bg-gray-100';
                                        $textColor = 'text-gray-600';
                                        
                                        switch($notification->type) {
                                            case 'order_status_changed':
                                                $iconColor = 'bg-blue-100';
                                                $textColor = 'text-blue-600';
                                                break;
                                            case 'credit_added':
                                                $iconColor = 'bg-green-100';
                                                $textColor = 'text-green-600';
                                                break;
                                            case 'credit_deducted':
                                                $iconColor = 'bg-red-100';
                                                $textColor = 'text-red-600';
                                                break;
                                            case 'artwork_approved':
                                                $iconColor = 'bg-green-100';
                                                $textColor = 'text-green-600';
                                                break;
                                            case 'artwork_rejected':
                                                $iconColor = 'bg-red-100';
                                                $textColor = 'text-red-600';
                                                break;
                                        }
                                    @endphp
                                    
                                    <div class="{{ $iconClass }} {{ $iconColor }}">
                                        @switch($notification->type)
                                            @case('order_status_changed')
                                                <svg class="w-4 h-4 {{ $textColor }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
                                                </svg>
                                                @break
                                            @case('credit_added')
                                            @case('credit_deducted')
                                                <svg class="w-4 h-4 {{ $textColor }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                                </svg>
                                                @break
                                            @case('artwork_approved')
                                            @case('artwork_rejected')
                                                <svg class="w-4 h-4 {{ $textColor }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                                </svg>
                                                @break
                                            @default
                                                <svg class="w-4 h-4 {{ $textColor }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                                </svg>
                                        @endswitch
                                    </div>
                                </div>
                                
                                <div class="ml-4 min-w-0 flex-1">
                                    <div class="flex items-center">
                                        <p class="text-sm font-medium text-gray-900">{{ $notification->data['title'] ?? 'Notifikasi' }}</p>
                                        @if(!$notification->read_at)
                                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Baharu
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-sm text-gray-600">{{ $notification->data['message'] ?? $notification->data['body'] }}</p>
                                    @if(isset($notification->data['order_number']))
                                        <p class="mt-1 text-xs text-blue-600">
                                            <a href="{{ route('customer.orders.show', ['order' => $notification->data['order_id'] ?? '#']) }}" class="hover:underline">
                                                Pesanan: {{ $notification->data['order_number'] }}
                                            </a>
                                        </p>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="flex flex-col items-end">
                                <p class="text-xs text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
                                <p class="text-xs text-gray-400">{{ $notification->created_at->format('d/m/Y H:i') }}</p>
                                
                                @if(!$notification->read_at)
                                    <form method="POST" action="{{ route('customer.notifications.mark-read', $notification->id) }}" class="mt-2">
                                        @csrf
                                        <button type="submit" class="text-xs text-blue-600 hover:text-blue-700">
                                            Tandai dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="px-4 py-8 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2L3 7v11a1 1 0 001 1h3a1 1 0 001-1v-4h4v4a1 1 0 001 1h3a1 1 0 001-1V7l-7-5z"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Tiada Notifikasi</h3>
                            <p class="text-gray-500">Anda akan menerima notifikasi mengenai pesanan dan kredit di sini.</p>
                        </div>
                    </li>
                @endforelse
            </ul>
            
            @if($notifications->hasPages())
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection