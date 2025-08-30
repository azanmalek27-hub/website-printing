@extends('layouts.app')

@section('title', $pageStatus->page_title . ' - Archived')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12">
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-lg shadow-lg p-8 text-center">
            <!-- Archive Icon -->
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-gray-100 mb-6">
                <svg class="h-8 w-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8l6 6m-6 0l6-6m2-5v20a1 1 0 01-1 1H6a1 1 0 01-1-1V3a1 1 0 011-1h6l4 4z"></path>
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-gray-900 mb-4">
                Page Archived
            </h1>

            <h2 class="text-lg text-gray-700 mb-6">
                {{ $pageStatus->page_title }}
            </h2>

            @if($pageStatus->message)
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
                <p class="text-gray-700 text-sm">
                    {{ $pageStatus->message }}
                </p>
            </div>
            @endif

            <p class="text-gray-600 mb-8">
                This page has been archived and is no longer available. The content may have been moved 
                or is no longer maintained. Please use the navigation below to find what you're looking for.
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Help Me Find It
                </a>
            </div>
        </div>

        <!-- Status Info -->
        <div class="text-center mt-6">
            <p class="text-gray-500 text-sm">Status Code: 410 - Gone</p>
        </div>
        
    </div>
</div>
@endsection