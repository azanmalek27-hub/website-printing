@extends('layouts.admin')

@section('title', 'Create New Page')

@section('head')
<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Create New Page</h1>
            <p class="text-gray-600 mt-1">Add a new page to the management system</p>
        </div>
        
        <a href="{{ route('admin.super-admin.pages') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Pages
        </a>
    </div>

    <!-- Create Form -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="p-6">
            <form id="create-page-form" action="{{ route('admin.super-admin.pages.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Page Title -->
                    <div>
                        <label for="page_title" class="block text-sm font-medium text-gray-700 mb-2">
                            Page Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="page_title" 
                               name="page_title" 
                               value="{{ old('page_title') }}"
                               required
                               placeholder="e.g., Home Page, About Us"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('page_title') border-red-500 @enderror">
                        @error('page_title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Route Name -->
                    <div>
                        <label for="route_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Route Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="route_name" 
                               name="route_name" 
                               value="{{ old('route_name') }}"
                               required
                               placeholder="e.g., home, about, contact"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('route_name') border-red-500 @enderror">
                        @error('route_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Page URL -->
                    <div>
                        <label for="page_url" class="block text-sm font-medium text-gray-700 mb-2">
                            Page URL <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="page_url" 
                               name="page_url" 
                               value="{{ old('page_url') }}"
                               required
                               placeholder="e.g., /, /about, /contact"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('page_url') border-red-500 @enderror">
                        @error('page_url')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select id="status" 
                                name="status" 
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-500 @enderror">
                            <option value="">Select Status</option>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="blocked" {{ old('status') == 'blocked' ? 'selected' : '' }}>Blocked</option>
                            <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="construction" {{ old('status') == 'construction' ? 'selected' : '' }}>Construction</option>
                            <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Message -->
                <div class="mt-6">
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                        Message (Optional)
                    </label>
                    <textarea id="message" 
                              name="message" 
                              rows="3"
                              placeholder="Optional message to display when page is restricted"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="mt-8 flex justify-end space-x-4">
                    <a href="{{ route('admin.super-admin.pages') }}" 
                       class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                    <button type="submit" 
                            id="submit-btn"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                        <span class="submit-text">Create Page</span>
                        <div class="submit-loading hidden">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Creating...
                        </div>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Enhanced form handling with loading states
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('create-page-form');
    const submitBtn = document.getElementById('submit-btn');
    const submitText = submitBtn.querySelector('.submit-text');
    const submitLoading = submitBtn.querySelector('.submit-loading');

    // Auto-generate route name and URL from title
    const titleInput = document.getElementById('page_title');
    const routeNameInput = document.getElementById('route_name');
    const pageUrlInput = document.getElementById('page_url');

    titleInput.addEventListener('input', function() {
        const title = this.value;
        let slug = title.toLowerCase()
                       .replace(/[^a-z0-9\s-]/g, '')
                       .replace(/\s+/g, '-')
                       .replace(/-+/g, '-')
                       .trim();
        
        // If slug is empty or would conflict with common paths, add suffix
        if (!slug || slug === 'home' || slug === 'admin' || slug === 'api') {
            slug = slug + '-page';
        }
        
        if (!routeNameInput.value || routeNameInput.hasAttribute('data-auto')) {
            routeNameInput.value = slug;
            routeNameInput.setAttribute('data-auto', 'true');
        }
        
        if (!pageUrlInput.value || pageUrlInput.hasAttribute('data-auto')) {
            // Special case for homepage
            if (title.toLowerCase().includes('home') && title.toLowerCase().includes('page')) {
                pageUrlInput.value = '/homepage';
            } else {
                pageUrlInput.value = '/' + slug;
            }
            pageUrlInput.setAttribute('data-auto', 'true');
        }
    });

    // Remove auto flag when user manually edits
    routeNameInput.addEventListener('input', function() {
        this.removeAttribute('data-auto');
    });

    pageUrlInput.addEventListener('input', function() {
        this.removeAttribute('data-auto');
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent normal form submission
        
        // Show loading state
        submitText.classList.add('hidden');
        submitLoading.classList.remove('hidden');
        submitBtn.disabled = true;
        
        // Get form data
        const formData = new FormData(form);
        
        // Submit via AJAX (following media upload pattern)
        console.log('📡 Starting fetch to:', form.action);
        
        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => {
            console.log('📡 Response status:', response.status);
            
            if (!response.ok) {
                // Handle different HTTP status codes
                if (response.status === 422) {
                    return response.json().then(data => {
                        console.error('❌ 422 Validation error:', data);
                        throw new Error(`Validation failed: ${JSON.stringify(data.errors || data.message)}`);
                    });
                } else {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
            }
            
            return response.json();
        })
        .then(result => {
            console.log('✅ Create success:', result);
            
            if (result.success) {
                alert('Page created successfully: ' + result.message);
                
                // Redirect after delay (following media pattern exactly)
                setTimeout(() => {
                    window.location.href = result.redirect_url || '{{ route("admin.super-admin.pages") }}';
                }, 1500);
            } else {
                throw new Error(result.message || 'Page creation failed');
            }
        })
        .catch(error => {
            console.error('❌ Create error:', error);
            alert('Page creation failed: ' + error.message);
            
            // Reset button state
            submitText.classList.remove('hidden');
            submitLoading.classList.add('hidden');
            submitBtn.disabled = false;
        });
    });
});
</script>
@endsection