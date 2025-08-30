@extends('layouts.admin')

@section('title', 'Perpustakaan Media')

@section('head')
<!-- Ensure CSRF token is available -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
/* Fix CSS overlays and pointer-events */
.media-card { 
    position: relative; 
}
.media-card .actions { 
    pointer-events: auto !important;
    z-index: 20;
}
.media-card img { 
    display: block; 
}
.media-actions {
    position: absolute;
    top: 8px;
    right: 8px;
    z-index: 20;
    pointer-events: auto !important;
}
.media-actions button {
    pointer-events: auto !important;
    cursor: pointer !important;
}
/* Ensure no overlays block buttons */
.group:hover .media-actions {
    opacity: 1;
}
</style>

<script>
// Global media management configuration
window.MediaLibrary = {
    baseUrl: '{{ url('/admin/media') }}',
    csrfToken: '{{ csrf_token() }}',
    routes: {
        edit: '{{ route('admin.media.edit', ':id') }}',
        destroy: '{{ route('admin.media.destroy', ':id') }}',
        bulkDelete: '{{ route('admin.media.bulk-delete') }}'
    }
};

// Enhanced Edit Media Function
function editMedia(mediaId) {
    console.log('🔧 EDIT MEDIA CALLED:', mediaId);
    
    if (!mediaId) {
        console.error('❌ Media ID missing');
        alert('ID media tidak sah');
        return false;
    }
    
    const editUrl = window.MediaLibrary.routes.edit.replace(':id', mediaId);
    console.log('🔗 Navigating to:', editUrl);
    
    window.location.href = editUrl;
    return true;
}

// Enhanced Delete Media Function with proper error handling
function deleteMedia(mediaId, mediaTitle) {
    console.log('🗑️ DELETE MEDIA CALLED:', mediaId, mediaTitle);
    
    if (!mediaId) {
        console.error('❌ Media ID missing');
        alert('ID media tidak sah');
        return false;
    }
    
    // Enhanced confirmation
    const confirmed = confirm(
        `⚠️ PENGESAHAN PEMADAMAN\n\n` +
        `Anda pasti mahu memadam "${mediaTitle || 'media ini'}"?\n\n` +
        `⚠️ Tindakan ini tidak boleh diundur!`
    );
    
    if (!confirmed) {
        console.log('❌ User cancelled deletion');
        return false;
    }
    
    const deleteUrl = window.MediaLibrary.routes.destroy.replace(':id', mediaId);
    console.log('🔗 Deleting via URL:', deleteUrl);
    
    // Get button for loading state
    const deleteBtn = event?.target?.closest('button');
    
    // Show loading state
    if (deleteBtn) {
        deleteBtn.disabled = true;
        deleteBtn.innerHTML = `<div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>`;
    }
    
    fetch(deleteUrl, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': window.MediaLibrary.csrfToken,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        console.log('📡 Response status:', response.status);
        
        if (response.status === 419) {
            throw new Error('CSRF token tidak sah. Sila refresh halaman.');
        }
        
        if (response.status === 403) {
            throw new Error('Anda tidak mempunyai kebenaran untuk memadam media ini.');
        }
        
        if (!response.ok) {
            throw new Error(`Server error: ${response.status}`);
        }
        
        return response.json();
    })
    .then(data => {
        console.log('📦 Response data:', data);
        
        if (data.success) {
            console.log('✅ Media deleted successfully');
            
            // Remove media card with animation
            const mediaCard = deleteBtn?.closest('.media-card') || deleteBtn?.closest('.group');
            if (mediaCard) {
                mediaCard.style.transition = 'all 0.3s ease';
                mediaCard.style.transform = 'scale(0.8)';
                mediaCard.style.opacity = '0';
                
                setTimeout(() => {
                    mediaCard.remove();
                    showNotification('✅ Media berjaya dipadam!', 'success');
                }, 300);
            } else {
                location.reload();
            }
        } else {
            throw new Error(data.message || 'Gagal memadam media');
        }
    })
    .catch(error => {
        console.error('❌ Delete error:', error);
        
        // Restore button state
        if (deleteBtn) {
            deleteBtn.disabled = false;
            deleteBtn.innerHTML = `
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            `;
        }
        
        showNotification(`❌ Ralat: ${error.message}`, 'error');
    });
    
    return false;
}

// Notification system
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full ${
        type === 'success' ? 'bg-green-500 text-white' :
        type === 'error' ? 'bg-red-500 text-white' :
        'bg-blue-500 text-white'
    }`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Animate out and remove
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Bulk mode functionality
function toggleBulkMode() {
    const bulkToolbar = document.getElementById('bulk-toolbar');
    const checkboxes = document.querySelectorAll('.bulk-checkbox');
    const bulkBtn = document.getElementById('bulk-mode-btn');
    const bulkBtnText = document.getElementById('bulk-mode-text');
    
    if (bulkToolbar.classList.contains('hidden')) {
        // Enable bulk mode
        bulkToolbar.classList.remove('hidden');
        checkboxes.forEach(cb => cb.classList.remove('hidden'));
        bulkBtn.classList.remove('bg-gray-100', 'hover:bg-gray-200', 'text-gray-700');
        bulkBtn.classList.add('bg-blue-600', 'hover:bg-blue-700', 'text-white');
        bulkBtnText.textContent = 'Keluar Mode Pilih';
    } else {
        // Disable bulk mode
        bulkToolbar.classList.add('hidden');
        checkboxes.forEach(cb => {
            cb.classList.add('hidden');
            cb.querySelector('input').checked = false;
        });
        bulkBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700', 'text-white');
        bulkBtn.classList.add('bg-gray-100', 'hover:bg-gray-200', 'text-gray-700');
        bulkBtnText.textContent = 'Pilih Banyak';
        updateSelectionCount();
    }
}

function updateSelectionCount() {
    const selectedCheckboxes = document.querySelectorAll('.media-checkbox:checked');
    const countEl = document.getElementById('selected-count');
    const count = selectedCheckboxes.length;
    
    if (countEl) {
        countEl.textContent = count + ' item dipilih';
    }
}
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

            <button onclick="toggleBulkMode()" id="bulk-mode-btn"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span id="bulk-mode-text">Pilih Banyak</span>
            </button>
            
            <button onclick="toggleFilters()" 
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
                Penapis
            </button>
        </div>
    </div>

    <!-- Bulk Actions Toolbar -->
    <div id="bulk-toolbar" class="hidden bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <span id="selected-count" class="text-blue-800 font-medium">0 item dipilih</span>
                <button onclick="selectAll()" class="text-blue-600 hover:text-blue-800 text-sm">Pilih Semua</button>
                <button onclick="deselectAll()" class="text-blue-600 hover:text-blue-800 text-sm">Nyahpilih Semua</button>
            </div>
            
            <div class="flex space-x-3">
                <button onclick="bulkDelete()" 
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Padam
                </button>
            </div>
        </div>
    </div>

    <!-- Filters Panel -->
    <div id="filters-panel" class="bg-white rounded-lg shadow-sm border p-4 mb-6 {{ request()->hasAny(['search', 'tag', 'type', 'used']) ? '' : 'hidden' }}">
        <form method="GET" action="{{ route('admin.media.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Carian</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari tajuk, alt text, caption..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Tag Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tag</label>
                    <select name="tag" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Tag</option>
                        @foreach($popularTags as $tag)
                            <option value="{{ $tag->slug }}" {{ request('tag') == $tag->slug ? 'selected' : '' }}>
                                {{ $tag->name }} ({{ $tag->usage_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Type Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis</label>
                    <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Jenis</option>
                        <option value="images" {{ request('type') == 'images' ? 'selected' : '' }}>Gambar</option>
                        <option value="documents" {{ request('type') == 'documents' ? 'selected' : '' }}>Dokumen</option>
                    </select>
                </div>

                <!-- Usage Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Penggunaan</label>
                    <select name="used" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua</option>
                        <option value="yes" {{ request('used') == 'yes' ? 'selected' : '' }}>Digunakan</option>
                        <option value="no" {{ request('used') == 'no' ? 'selected' : '' }}>Tidak Digunakan</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-between items-center pt-4 border-t">
                <a href="{{ route('admin.media.index') }}" 
                   class="text-gray-600 hover:text-gray-800">Reset Penapis</a>
                
                <div class="flex space-x-2">
                    <button type="button" onclick="toggleFilters()" 
                            class="px-4 py-2 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-md">
                        Tutup
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                        Tapis
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Media Grid -->
    <div class="bg-white rounded-lg shadow-sm">
        @if($mediaAssets->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 p-6">
                @foreach($mediaAssets as $media)
                    <div class="group media-card relative bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer border hover:border-blue-200">
                        
                        <!-- Preview Image -->
                        <div class="aspect-[4/3] bg-gray-50 flex items-center justify-center relative overflow-hidden">
                            @if($media->isImage())
                                <img src="{{ $media->getVariantUrl('thumb') ?? $media->getOriginalUrl() }}" 
                                     alt="{{ $media->alt_text ?? $media->title }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            @elseif($media->isPdf())
                                <div class="text-center p-4">
                                    <svg class="w-16 h-16 text-red-500 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                                    </svg>
                                    <span class="text-sm text-gray-600 font-medium">PDF</span>
                                </div>
                            @else
                                <div class="text-center p-4">
                                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                                    </svg>
                                    <span class="text-sm text-gray-600 font-medium">{{ strtoupper($media->ext ?? 'FILE') }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Bulk Selection Checkbox -->
                        <div class="bulk-checkbox hidden absolute top-2 left-2 z-10">
                            <input type="checkbox" 
                                   class="media-checkbox w-5 h-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500"
                                   data-media-id="{{ $media->id }}"
                                   onclick="event.stopPropagation(); updateSelectionCount()">
                        </div>

                        <!-- Management Actions - FIXED POSITIONING -->
                        <div class="media-actions opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <div class="flex space-x-2">
                                @can('update', $media)
                                <!-- Edit Button with JS Fallback Form -->
                                <form action="{{ route('admin.media.edit', $media) }}" method="GET" class="inline-block">
                                    <button type="button" 
                                            onclick="event.stopPropagation(); editMedia({{ $media->id }})" 
                                            class="bg-blue-500 hover:bg-blue-600 text-white rounded-full p-2 shadow-lg transition-all duration-200 hover:scale-110"
                                            title="Edit Media"
                                            data-media-id="{{ $media->id }}"
                                            data-action="edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </button>
                                    <!-- Fallback for non-JS -->
                                    <noscript>
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white rounded-full p-2 shadow-lg">
                                            Edit
                                        </button>
                                    </noscript>
                                </form>
                                @endcan
                                
                                @can('delete', $media)
                                <!-- Delete Button with JS Fallback Form -->
                                <form action="{{ route('admin.media.destroy', $media) }}" method="POST" class="inline-block delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" 
                                            onclick="event.stopPropagation(); deleteMedia({{ $media->id }}, {{ json_encode($media->title) }})" 
                                            class="bg-red-500 hover:bg-red-600 text-white rounded-full p-2 shadow-lg transition-all duration-200 hover:scale-110"
                                            title="Delete Media"
                                            data-media-id="{{ $media->id }}"
                                            data-media-title="{{ $media->title }}"
                                            data-action="delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                    <!-- Fallback for non-JS -->
                                    <noscript>
                                        <button type="submit" 
                                                onclick="return confirm('Anda pasti mahu memadam media ini?')"
                                                class="bg-red-500 hover:bg-red-600 text-white rounded-full p-2 shadow-lg">
                                            Delete
                                        </button>
                                    </noscript>
                                </form>
                                @endcan
                            </div>
                        </div>

                        <!-- Media Info -->
                        <div class="p-4">
                            <h3 class="font-semibold text-sm text-gray-900 truncate mb-1">{{ $media->title }}</h3>
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs text-gray-500">{{ $media->getSizeFormatted() }}</span>
                                @if($media->width && $media->height)
                                    <span class="text-xs text-gray-400">{{ $media->width }}×{{ $media->height }}</span>
                                @endif
                            </div>
                            
                            <!-- Tags -->
                            @if($media->tags->count() > 0)
                                <div class="flex flex-wrap gap-1 mb-3">
                                    @foreach($media->tags->take(2) as $tag)
                                        <span class="text-xs px-2 py-1 rounded-full text-white shadow-sm"
                                              style="background-color: {{ $tag->color }}">
                                            {{ $tag->name }}
                                        </span>
                                    @endforeach
                                    @if($media->tags->count() > 2)
                                        <span class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded-full border">
                                            +{{ $media->tags->count() - 2 }}
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <!-- Usage Indicator -->
                            @php $usageCount = $media->getUsageCount() @endphp
                            <div class="flex justify-between items-center">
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
                <p class="mt-1 text-sm text-gray-500">
                    @if(request()->hasAny(['search', 'tag', 'type', 'used']))
                        Tiada media yang sepadan dengan kriteria penapis anda.
                    @else
                        Muat naik gambar, video atau dokumen pertama anda.
                    @endif
                </p>
                @if(request()->hasAny(['search', 'tag', 'type', 'used']))
                    <div class="mt-6">
                        <a href="{{ route('admin.media.index') }}" 
                           class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200">
                            Reset Penapis
                        </a>
                    </div>
                @else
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
                @endif
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
// Additional helper functions
function toggleFilters() {
    const panel = document.getElementById('filters-panel');
    panel.classList.toggle('hidden');
}

function selectAll() {
    const checkboxes = document.querySelectorAll('.media-checkbox');
    checkboxes.forEach(cb => cb.checked = true);
    updateSelectionCount();
}

function deselectAll() {
    const checkboxes = document.querySelectorAll('.media-checkbox');
    checkboxes.forEach(cb => cb.checked = false);
    updateSelectionCount();
}

function getSelectedMediaIds() {
    const selectedCheckboxes = document.querySelectorAll('.media-checkbox:checked');
    return Array.from(selectedCheckboxes).map(cb => parseInt(cb.dataset.mediaId));
}

function bulkDelete() {
    const selectedIds = getSelectedMediaIds();
    if (selectedIds.length === 0) {
        alert('Sila pilih sekurang-kurangnya satu item untuk dipadam');
        return;
    }
    
    if (!confirm(`Anda pasti mahu memadam ${selectedIds.length} item yang dipilih?`)) {
        return;
    }
    
    fetch(window.MediaLibrary.routes.bulkDelete, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': window.MediaLibrary.csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            media_ids: selectedIds
        })
    })
    .then(response => response.json())
    .then(data => {
        showNotification(data.message, data.success ? 'success' : 'error');
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Ralat semasa memadam media', 'error');
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Media Library initialized');
    console.log('📊 Config:', window.MediaLibrary);
    
    // Test buttons are clickable
    const editButtons = document.querySelectorAll('[data-action="edit"]');
    const deleteButtons = document.querySelectorAll('[data-action="delete"]');
    
    console.log(`📝 Found ${editButtons.length} edit buttons`);
    console.log(`🗑️ Found ${deleteButtons.length} delete buttons`);
    
    // Add click event listeners as backup
    editButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const mediaId = this.dataset.mediaId;
            console.log('🔧 Edit clicked via event listener:', mediaId);
            editMedia(mediaId);
        });
    });
    
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const mediaId = this.dataset.mediaId;
            const mediaTitle = this.dataset.mediaTitle;
            console.log('🗑️ Delete clicked via event listener:', mediaId, mediaTitle);
            deleteMedia(mediaId, mediaTitle);
        });
    });
});
</script>
@endpush
@endsection