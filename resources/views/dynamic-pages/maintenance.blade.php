@extends('layouts.app')

@section('title', $pageStatus->page_title . ' - Under Maintenance')

@section('content')
<div class="min-h-screen bg-yellow-50 flex flex-col justify-center py-12">
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-lg shadow-lg p-8 text-center">
            <!-- Maintenance Icon -->
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-100 mb-6">
                <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-gray-900 mb-4">
                Under Maintenance
            </h1>

            <h2 class="text-lg text-gray-700 mb-6">
                {{ $pageStatus->page_title }}
            </h2>

            @if($pageStatus->message)
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <p class="text-yellow-800 text-sm">
                    {{ $pageStatus->message }}
                </p>
            </div>
            @endif

            <p class="text-gray-600 mb-8">
                This page is currently undergoing maintenance. We're working to improve your experience 
                and will be back shortly. Thank you for your patience.
            </p>

            <!-- Action Buttons -->
            <div class="space-y-4">
                <a href="{{ route('welcome') }}" 
                   class="w-full inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Back to Homepage
                </a>
                
                <button onclick="window.location.reload()" 
                        class="w-full inline-flex justify-center items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Try Again
                </button>
            </div>
        </div>

        <!-- Status Info -->
        <div class="text-center mt-6">
            <p class="text-yellow-600 text-sm">Status Code: 503 - Service Temporarily Unavailable</p>
        </div>
        
    </div>
</div>
@endsection