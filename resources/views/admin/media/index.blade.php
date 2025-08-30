@extends('layouts.admin')

@section('title', 'Perpustakaan Media')

@section('head')
<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Simple CSS Fix -->
<style>
.media-card { position: relative; }
.media-actions {
    position: absolute !important;
    top: 8px !important;
    right: 8px !important;
    z-index: 999 !important;
    pointer-events: auto !important;
}
.media-actions button {
    pointer-events: auto !important;
    cursor: pointer !important;
    z-index: 999 !important;
}
</style>

<!-- Simple JavaScript - No complex functions -->
<script>
console.log('🚀 Media Library JavaScript Loading...');

// Simple global variables
window.CSRF_TOKEN = '{{ csrf_token() }}';
window.BASE_URL = '{{ url('/admin/media') }}';

// Simple delete function that WILL work (now using UUID)
function simpleDeleteMedia(mediaUuid, mediaTitle, mediaDbId) {
    console.log('🗑️ Simple Delete Called - UUID:', mediaUuid, 'Title:', mediaTitle, 'DB ID:', mediaDbId);
    
    // Basic validation
    if (!mediaUuid) {
        alert('Media UUID tidak sah');
        return false;
    }
    
    // Confirmation
    if (!confirm('Anda pasti mahu memadam "' + mediaTitle + '"?')) {
        return false;
    }
    
    console.log('✅ User confirmed deletion');
    
    // Construct URL properly with UUID (Laravel route model binding uses UUID)
    const deleteUrl = '{{ url('/admin/media') }}' + '/' + mediaUuid;
    console.log('🔗 Delete URL:', deleteUrl);
    console.log('🔑 CSRF Token:', window.CSRF_TOKEN);
    
    // Show loading indicator using DB ID for DOM selector
    const button = document.querySelector('[data-media-id="' + mediaDbId + '"][data-action="delete"]');
    if (button) {
        button.innerHTML = '<div class="w-3 h-3 border border-white border-t-transparent rounded-full animate-spin"></div>';
        button.disabled = true;
    }
    
    // Make DELETE request with proper error handling
    fetch(deleteUrl, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': window.CSRF_TOKEN,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
    })
    .then(function(response) {
        console.log('📡 Response Status:', response.status);
        console.log('📡 Response Headers:', response.headers);
        
        if (response.status === 419) {
            alert('CSRF Token expired - Sila refresh halaman');
            location.reload();
            return Promise.reject('CSRF Error');
        }
        
        if (response.status === 403) {
            alert('Tiada kebenaran untuk memadam media ini');
            return Promise.reject('Permission Error');
        }
        
        if (response.status === 404) {
            alert('Media tidak dijumpai atau sudah dipadam');
            location.reload();
            return Promise.reject('Not Found Error');
        }
        
        if (!response.ok) {
            throw new Error('HTTP Error: ' + response.status + ' ' + response.statusText);
        }
        
        // Handle both JSON and text responses
        const contentType = response.headers.get('content-type');
        if (contentType && contentType.includes('application/json')) {
            return response.json();
        } else {
            return response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    return { success: true, message: 'Media deleted successfully' };
                }
            });
        }
    })
    .then(function(data) {
        console.log('📦 Response Data:', data);
        
        if (data && (data.success || data.message)) {
            // Remove the media card from DOM immediately using DB ID
            const mediaCard = document.querySelector('[data-media-id="' + mediaDbId + '"]').closest('.media-card');
            if (mediaCard) {
                mediaCard.style.opacity = '0.5';
                mediaCard.style.pointerEvents = 'none';
                setTimeout(function() {
                    mediaCard.remove();
                }, 300);
            }
            
            // Show success message
            alert('Media berjaya dipadam!');
            
            // Reload page after short delay to ensure consistency
            setTimeout(function() {
                location.reload();
            }, 1000);
        } else {
            throw new Error(data.message || 'Unexpected response format');
        }
    })
    .catch(function(error) {
        console.error('❌ Fetch Error:', error);
        
        // Reset button state
        if (button) {
            button.innerHTML = '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>';
            button.disabled = false;
        }
        
        // Show user-friendly error
        if (error.message && error.message !== 'CSRF Error' && error.message !== 'Permission Error' && error.message !== 'Not Found Error') {
            alert('Ralat memadam media: ' + error.message);
        }
    });
    
    return false;
}

// Simple edit function (now using UUID)
function simpleEditMedia(mediaUuid) {
    console.log('✏️ Edit Called - UUID:', mediaUuid);
    if (!mediaUuid) {
        alert('Media UUID tidak sah');
        return;
    }
    
    const editUrl = window.BASE_URL + '/' + mediaUuid + '/edit';
    console.log('🔗 Edit URL:', editUrl);
    window.location.href = editUrl;
}

// Page load event
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ DOM Ready');
    console.log('🔍 Found delete buttons:', document.querySelectorAll('[data-action="delete"]').length);
    console.log('🔍 Found edit buttons:', document.querySelectorAll('[data-action="edit"]').length);
});
</script>
@endsection

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Perpustakaan Media</h1>
            <p class="text-gray-600 mt-1">Urus gambar, video dan dokumen untuk website anda</p>
        </div>
        
        <div class="flex space-x-3">
            @can('create', App\Models\MediaAsset::class)
            <a href="{{ route('admin.media.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Muat Naik Media
            </a>
            @endcan
        </div>
    </div>

    <!-- Media Grid -->
    <div class="bg-white rounded-lg shadow-sm">
        @if($mediaAssets->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 p-6">
                @foreach($mediaAssets as $media)
                    <div class="group media-card relative bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border hover:border-blue-200">
                        
                        <!-- Preview Image -->
                        <div class="aspect-[4/3] bg-gray-50 flex items-center justify-center relative overflow-hidden">
                            @if($media->isImage())
                                <img src="{{ $media->getVariantUrl('thumb') ?? $media->getOriginalUrl() }}" 
                                     alt="{{ $media->alt_text ?? $media->title }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            @else
                                <div class="text-center p-4">
                                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                                    </svg>
                                    <span class="text-sm text-gray-600 font-medium">{{ strtoupper($media->ext ?? 'FILE') }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- SIMPLE ACTION BUTTONS - GUARANTEED TO WORK -->
                        <div class="media-actions opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <div class="flex space-x-1">
                                @can('update', $media)
                                <!-- Simple Edit Button (Using UUID) -->
                                <button type="button" 
                                        onclick="simpleEditMedia('{{ $media->uuid }}'); return false;"
                                        class="bg-blue-500 hover:bg-blue-600 text-white rounded-full p-2 shadow-lg transition-all duration-200"
                                        title="Edit Media"
                                        data-action="edit"
                                        data-media-id="{{ $media->id }}"
                                        data-media-uuid="{{ $media->uuid }}">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                @endcan
                                
                                @can('delete', $media)
                                <!-- Simple Delete Button (Using UUID) -->
                                <button type="button" 
                                        onclick="simpleDeleteMedia('{{ $media->uuid }}', '{{ addslashes($media->title) }}', {{ $media->id }}); return false;"
                                        class="bg-red-500 hover:bg-red-600 text-white rounded-full p-2 shadow-lg transition-all duration-200"
                                        title="Delete Media"
                                        data-action="delete"
                                        data-media-id="{{ $media->id }}"
                                        data-media-uuid="{{ $media->uuid }}">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                                @endcan
                            </div>
                        </div>

                        <!-- Fallback Forms (for non-JavaScript) -->
                        <noscript>
                            <div class="absolute top-2 right-2 z-50">
                                @can('update', $media)
                                <form action="{{ route('admin.media.edit', $media) }}" method="GET" class="inline-block">
                                    <button type="submit" class="bg-blue-500 text-white p-1 rounded text-xs">Edit</button>
                                </form>
                                @endcan
                                
                                @can('delete', $media)
                                <form action="{{ route('admin.media.destroy', $media) }}" method="POST" class="inline-block" 
                                      onsubmit="return confirm('Padam media ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white p-1 rounded text-xs">Delete</button>
                                </form>
                                @endcan
                            </div>
                        </noscript>

                        <!-- Media Info -->
                        <div class="p-4">
                            <h3 class="font-semibold text-sm text-gray-900 truncate mb-1">{{ $media->title }}</h3>
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs text-gray-500">{{ $media->getSizeFormatted() }}</span>
                                @if($media->width && $media->height)
                                    <span class="text-xs text-gray-400">{{ $media->width }}×{{ $media->height }}</span>
                                @endif
                            </div>
                            
                            <!-- Usage Indicator -->
                            @php $usageCount = $media->getUsageCount() @endphp
                            <div class="flex items-center">
                                <div class="w-2 h-2 rounded-full mr-2 {{ $usageCount > 0 ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                                <span class="text-xs {{ $usageCount > 0 ? 'text-green-600' : 'text-gray-500' }}">
                                    @if($usageCount > 0)
                                        Digunakan ({{ $usageCount }})
                                    @else
                                        Tidak digunakan
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t">
                {{ $mediaAssets->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Tiada media dijumpai</h3>
                <p class="mt-1 text-sm text-gray-500">Muat naik gambar, video atau dokumen pertama anda.</p>
                
                @can('create', App\Models\MediaAsset::class)
                <div class="mt-6">
                    <a href="{{ route('admin.media.create') }}" 
                       class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Muat Naik Media
                    </a>
                </div>
                @endcan
            </div>
        @endif
    </div>
</div>
@endsection