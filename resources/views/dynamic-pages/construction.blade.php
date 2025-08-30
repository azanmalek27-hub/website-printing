@extends('layouts.app')

@section('title', $pageStatus->page_title . ' - Under Construction')

@section('content')
<div class="min-h-screen bg-orange-50 flex flex-col justify-center py-12">
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-lg shadow-lg p-8 text-center">
            <!-- Construction Icon -->
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-orange-100 mb-6">
                <svg class="h-8 w-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-gray-900 mb-4">
                Under Construction
            </h1>

            <h2 class="text-lg text-gray-700 mb-6">
                {{ $pageStatus->page_title }}
            </h2>

            @if($pageStatus->message)
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-6">
                <p class="text-orange-800 text-sm">
                    {{ $pageStatus->message }}
                </p>
            </div>
            @endif

            <p class="text-gray-600 mb-8">
                This page is currently under construction. We're working hard to bring you something amazing. 
                Please check back soon for updates!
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
                
                <a href="{{ route('contact') }}" 
                   class="w-full inline-flex justify-center items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-3.582 8-8 8a8.013 8.013 0 01-2.319-.371l-4.681 1.37 1.37-4.681A8.013 8.013 0 013 12c0-4.418 3.582-8 8-8s8 3.582 8 8z"></path>
                    </svg>
                    Notify When Ready
                </a>
            </div>
        </div>

        <!-- Status Info -->
        <div class="text-center mt-6">
            <p class="text-orange-600 text-sm">Status Code: 503 - Service Under Construction</p>
        </div>
        
    </div>
</div>
@endsection