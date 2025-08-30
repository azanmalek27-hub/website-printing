@extends('layouts.app')

@section('title', $pageStatus->page_title)

@section('meta-description', $pageStatus->message ?: 'Welcome to ' . $pageStatus->page_title)

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Page Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                {{ $pageStatus->page_title }}
            </h1>
            
            @if($pageStatus->message)
            <div class="max-w-3xl mx-auto">
                <p class="text-xl text-gray-600 leading-relaxed">
                    {{ $pageStatus->message }}
                </p>
            </div>
            @endif
        </div>

        <!-- Page Content -->
        <div class="bg-white rounded-lg shadow-sm p-8 mb-8">
            <div class="prose prose-lg max-w-none">
                @if($pageStatus->message)
                    <p class="text-gray-700 leading-relaxed mb-6">
                        {{ $pageStatus->message }}
                    </p>
                @endif

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-lg font-medium text-blue-900">
                                Welcome to {{ $pageStatus->page_title }}
                            </h3>
                            <div class="mt-2 text-blue-800">
                                <p>This is a dynamically managed page. Content and functionality can be customized through the admin panel.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('welcome') }}" 
                       class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Back to Homepage
                    </a>
                    
                    <a href="{{ route('contact') }}" 
                       class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-3.582 8-8 8a8.013 8.013 0 01-2.319-.371l-4.681 1.37 1.37-4.681A8.013 8.013 0 013 12c0-4.418 3.582-8 8-8s8 3.582 8 8z"></path>
                        </svg>
                        Contact Us
                    </a>
                </div>
            </div>
        </div>

        <!-- Page Info (for development/admin) -->
        @auth
            @php
                $isAdmin = false;
                try {
                    $isAdmin = auth()->user()->hasRole(['admin', 'super-admin']);
                } catch (Exception $e) {
                    // Fallback if hasRole method fails
                    $isAdmin = false;
                }
            @endphp
            @if($isAdmin)
            <div class="bg-gray-100 rounded-lg p-4 text-sm text-gray-600">
                <strong>Admin Info:</strong> 
                Route: {{ $pageStatus->route_name }} | 
                URL: {{ $pageStatus->page_url }} | 
                Status: <span class="px-2 py-1 bg-green-100 text-green-800 rounded">{{ ucfirst($pageStatus->status) }}</span> |
                Managed: {{ $pageStatus->is_managed ? 'Yes' : 'No' }}
            </div>
            @endif
        @endauth
        
    </div>
</div>
@endsection