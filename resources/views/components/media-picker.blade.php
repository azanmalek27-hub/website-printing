{{-- Media Picker Modal Component --}}
<div id="media-picker-modal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeMediaPicker()"></div>
    
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-6xl w-full h-5/6 flex flex-col">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Pilih Media</h2>
                    <p class="text-sm text-gray-500 mt-1">Pilih imej atau fail untuk dilampirkan</p>
                </div>
                
                <div class="flex items-center space-x-3">
                    <div class="text-sm text-gray-600">
                        <span id="picker-selected-count">0</span> dipilih
                    </div>
                    
                    <button onclick="closeMediaPicker()" 
                            class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Filters -->
            <div class="px-6 py-4 border-b bg-gray-50">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <input type="text" 
                               id="picker-search" 
                               placeholder="Cari media..."
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <select id="picker-tag" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Tag</option>
                            <!-- Akan diisi via JavaScript -->
                        </select>
                    </div>
                    
                    <div>
                        <select id="picker-type" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <option value="all">Semua Jenis</option>
                            <option value="images">Imej</option>
                            <option value="videos">Video</option>
                            <option value="documents">Dokumen</option>
                        </select>
                    </div>
                    
                    <div>
                        <select id="picker-used" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua</option>
                            <option value="yes">Digunakan</option>
                            <option value="no">Tidak Digunakan</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Media Grid -->
            <div class="flex-1 overflow-y-auto p-6">
                <div id="picker-loading" class="flex items-center justify-center h-32">
                    <svg class="animate-spin h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
                
                <div id="picker-grid" class="hidden grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4"></div>
                
                <div id="picker-empty" class="hidden text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Tiada media dijumpai</h3>
                    <p class="mt-1 text-sm text-gray-500">Cuba tukar kriteria carian anda.</p>
                </div>
                
                <!-- Pagination -->
                <div id="picker-pagination" class="hidden mt-6 flex justify-center">
                    <div class="flex items-center space-x-2">
                        <button id="picker-prev-btn" 
                                onclick="loadPickerPage(pickerCurrentPage - 1)"
                                class="px-3 py-2 text-sm text-gray-600 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                            Sebelum
                        </button>
                        
                        <div id="picker-page-info" class="text-sm text-gray-600"></div>
                        
                        <button id="picker-next-btn" 
                                onclick="loadPickerPage(pickerCurrentPage + 1)"
                                class="px-3 py-2 text-sm text-gray-600 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                            Seterusnya
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="px-6 py-4 border-t bg-gray-50 flex justify-between items-center">
                <div class="text-sm text-gray-600">
                    <span id="picker-selection-info">Tiada media dipilih</span>
                </div>
                
                <div class="flex space-x-3">
                    <button onclick="closeMediaPicker()" 
                            class="px-4 py-2 text-gray-600 bg-white border border-gray-300 hover:bg-gray-50 rounded-md">
                        Batal
                    </button>
                    
                    <button id="picker-attach-btn" 
                            onclick="attachSelectedMedia()"
                            disabled
                            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md disabled:opacity-50 disabled:cursor-not-allowed">
                        Lampirkan Media
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
let pickerSelectedMedia = [];
let pickerCurrentPage = 1;
let pickerTotalPages = 1;
let pickerConfig = {};
let pickerSearchTimeout;

// Initialize media picker
function initializeMediaPicker() {
    // Setup search debouncing
    document.getElementById('picker-search').addEventListener('input', function(e) {
        clearTimeout(pickerSearchTimeout);
        pickerSearchTimeout = setTimeout(() => {
            pickerCurrentPage = 1;
            loadPickerMedia();
        }, 500);
    });
    
    // Setup filter change handlers
    ['picker-tag', 'picker-type', 'picker-used'].forEach(id => {
        document.getElementById(id).addEventListener('change', function() {
            pickerCurrentPage = 1;
            loadPickerMedia();
        });
    });
    
    // Load initial data
    loadPickerTags();
}

// Open media picker modal
function openMediaPicker(config = {}) {
    pickerConfig = {
        multiple: config.multiple || false,
        slot: config.slot || 'gallery',
        attachableType: config.attachableType || null,
        attachableId: config.attachableId || null,
        onSelect: config.onSelect || null,
        allowedTypes: config.allowedTypes || ['all'],
        ...config
    };
    
    // Reset selections
    pickerSelectedMedia = [];
    updatePickerSelectionInfo();
    
    // Show modal
    document.getElementById('media-picker-modal').classList.remove('hidden');
    
    // Load media
    loadPickerMedia();
}

// Close media picker modal
function closeMediaPicker() {
    document.getElementById('media-picker-modal').classList.add('hidden');
    pickerSelectedMedia = [];
    pickerConfig = {};
}

// Load media data from API
async function loadPickerMedia() {
    showPickerLoading();
    
    try {
        const params = new URLSearchParams({
            page: pickerCurrentPage,
            per_page: 20,
            query: document.getElementById('picker-search').value,
            tag: document.getElementById('picker-tag').value,
            type: document.getElementById('picker-type').value,
            used: document.getElementById('picker-used').value,
        });
        
        const response = await fetch(`/api/media?${params}`, {
            headers: {
                'Authorization': `Bearer ${getAuthToken()}`,
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            displayPickerMedia(data.data);
            updatePickerPagination(data.meta);
        } else {
            showPickerEmpty();
        }
    } catch (error) {
        console.error('Error loading media:', error);
        showPickerEmpty();
    }
}

// Load available tags for filter
async function loadPickerTags() {
    try {
        const response = await fetch('/admin/media/tags/search?limit=50');
        const data = await response.json();
        
        if (data.success) {
            const tagSelect = document.getElementById('picker-tag');
            const currentValue = tagSelect.value;
            
            tagSelect.innerHTML = '<option value="">Semua Tag</option>' +
                data.data.map(tag => `
                    <option value="${tag.slug}" ${tag.slug === currentValue ? 'selected' : ''}>
                        ${tag.name} (${tag.usage_count})
                    </option>
                `).join('');
        }
    } catch (error) {
        console.error('Error loading tags:', error);
    }
}

// Display media grid
function displayPickerMedia(media) {
    const grid = document.getElementById('picker-grid');
    
    if (media.length === 0) {
        showPickerEmpty();
        return;
    }
    
    grid.innerHTML = media.map(item => {
        const isSelected = pickerSelectedMedia.some(m => m.id === item.id);
        const thumbnailUrl = item.variants?.find(v => v.variant_key === 'thumb')?.path || 
                           item.original_path;
        
        return `
            <div class="relative group cursor-pointer ${isSelected ? 'ring-2 ring-blue-500 ring-offset-2' : ''}"
                 onclick="togglePickerMediaSelection(${JSON.stringify(item).replace(/"/g, '&quot;')})">
                
                <!-- Preview -->
                <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden">
                    ${item.mime?.startsWith('image/') ? `
                        <img src="${thumbnailUrl}" 
                             alt="${item.alt_text || item.title}"
                             class="w-full h-full object-cover">
                    ` : `
                        <div class="w-full h-full flex items-center justify-center">
                            ${getFileTypeIcon(item.mime)}
                        </div>
                    `}
                </div>
                
                <!-- Selection indicator -->
                <div class="absolute top-2 right-2 w-6 h-6 rounded-full border-2 border-white shadow-sm flex items-center justify-center
                           ${isSelected ? 'bg-blue-600' : 'bg-white bg-opacity-75'}">
                    ${isSelected ? `
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    ` : ''}
                </div>
                
                <!-- Info -->
                <div class="mt-2">
                    <p class="text-sm font-medium text-gray-900 truncate" title="${item.title}">
                        ${item.title}
                    </p>
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span>${formatFileSize(item.size_bytes)}</span>
                        ${item.width && item.height ? `
                            <span>${item.width}×${item.height}</span>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
    }).join('');
    
    showPickerGrid();
}

// Toggle media selection
function togglePickerMediaSelection(mediaItem) {
    const existingIndex = pickerSelectedMedia.findIndex(m => m.id === mediaItem.id);
    
    if (existingIndex >= 0) {
        // Deselect
        pickerSelectedMedia.splice(existingIndex, 1);
    } else {
        // Select
        if (!pickerConfig.multiple) {
            // Single selection mode - replace current selection
            pickerSelectedMedia = [mediaItem];
        } else {
            // Multiple selection mode - add to selection
            pickerSelectedMedia.push(mediaItem);
        }
    }
    
    updatePickerSelectionInfo();
    loadPickerMedia(); // Refresh to show updated selection states
}

// Update selection info and button states
function updatePickerSelectionInfo() {
    const count = pickerSelectedMedia.length;
    const countSpan = document.getElementById('picker-selected-count');
    const infoSpan = document.getElementById('picker-selection-info');
    const attachBtn = document.getElementById('picker-attach-btn');
    
    countSpan.textContent = count;
    
    if (count === 0) {
        infoSpan.textContent = 'Tiada media dipilih';
        attachBtn.disabled = true;
    } else if (count === 1) {
        infoSpan.textContent = `1 media dipilih: ${pickerSelectedMedia[0].title}`;
        attachBtn.disabled = false;
    } else {
        infoSpan.textContent = `${count} media dipilih`;
        attachBtn.disabled = false;
    }
}

// Update pagination
function updatePickerPagination(meta) {
    pickerCurrentPage = meta.current_page;
    pickerTotalPages = meta.last_page;
    
    const pagination = document.getElementById('picker-pagination');
    const prevBtn = document.getElementById('picker-prev-btn');
    const nextBtn = document.getElementById('picker-next-btn');
    const pageInfo = document.getElementById('picker-page-info');
    
    if (pickerTotalPages > 1) {
        pagination.classList.remove('hidden');
        prevBtn.disabled = pickerCurrentPage <= 1;
        nextBtn.disabled = pickerCurrentPage >= pickerTotalPages;
        pageInfo.textContent = `Halaman ${pickerCurrentPage} dari ${pickerTotalPages}`;
    } else {
        pagination.classList.add('hidden');
    }
}

// Load specific page
function loadPickerPage(page) {
    if (page >= 1 && page <= pickerTotalPages) {
        pickerCurrentPage = page;
        loadPickerMedia();
    }
}

// Attach selected media
async function attachSelectedMedia() {
    if (pickerSelectedMedia.length === 0) return;
    
    // If callback provided, use it instead of API call
    if (pickerConfig.onSelect) {
        pickerConfig.onSelect(pickerSelectedMedia);
        closeMediaPicker();
        return;
    }
    
    // Make API call to attach media
    if (!pickerConfig.attachableType || !pickerConfig.attachableId) {
        console.error('Missing attachable type or ID');
        return;
    }
    
    try {
        const response = await fetch('/api/media/attach', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${getAuthToken()}`,
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                media_ids: pickerSelectedMedia.map(m => m.id),
                attachable_type: pickerConfig.attachableType,
                attachable_id: pickerConfig.attachableId,
                slot: pickerConfig.slot,
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Show success message
            showNotification('success', result.message);
            
            // Trigger refresh event if needed
            if (pickerConfig.onSuccess) {
                pickerConfig.onSuccess(result.data);
            }
            
            closeMediaPicker();
        } else {
            showNotification('error', result.message);
        }
    } catch (error) {
        console.error('Error attaching media:', error);
        showNotification('error', 'Gagal melampirkan media. Sila cuba lagi.');
    }
}

// UI helper functions
function showPickerLoading() {
    document.getElementById('picker-loading').classList.remove('hidden');
    document.getElementById('picker-grid').classList.add('hidden');
    document.getElementById('picker-empty').classList.add('hidden');
    document.getElementById('picker-pagination').classList.add('hidden');
}

function showPickerGrid() {
    document.getElementById('picker-loading').classList.add('hidden');
    document.getElementById('picker-grid').classList.remove('hidden');
    document.getElementById('picker-empty').classList.add('hidden');
}

function showPickerEmpty() {
    document.getElementById('picker-loading').classList.add('hidden');
    document.getElementById('picker-grid').classList.add('hidden');
    document.getElementById('picker-empty').classList.remove('hidden');
    document.getElementById('picker-pagination').classList.add('hidden');
}

function getFileTypeIcon(mime) {
    if (mime?.startsWith('image/')) {
        return '<svg class="w-8 h-8 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path></svg>';
    } else if (mime === 'application/pdf') {
        return '<svg class="w-8 h-8 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path></svg>';
    } else {
        return '<svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path></svg>';
    }
}

function formatFileSize(bytes) {
    const sizes = ['B', 'KB', 'MB', 'GB'];
    if (bytes === 0) return '0 B';
    const i = Math.floor(Math.log(bytes) / Math.log(1024));
    return Math.round(bytes / Math.pow(1024, i) * 100) / 100 + ' ' + sizes[i];
}

function getAuthToken() {
    // Get auth token from meta tag, localStorage, or other source
    return document.querySelector('meta[name="api-token"]')?.content || '';
}

function showNotification(type, message) {
    // Implement your notification system here
    // Could be toast, alert, or other notification method
    if (type === 'success') {
        alert('Success: ' + message);
    } else {
        alert('Error: ' + message);
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initializeMediaPicker();
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape' && !document.getElementById('media-picker-modal').classList.contains('hidden')) {
        closeMediaPicker();
    }
});
</script>