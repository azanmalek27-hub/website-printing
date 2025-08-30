<!-- Media Detail Modal Content -->
<div class="flex flex-col lg:flex-row max-h-screen">
    <!-- Left Panel - Media Preview -->
    <div class="lg:w-2/3 bg-gray-50 flex items-center justify-center p-4 relative">
        @if($mediaAsset->isImage())
            <div class="relative group cursor-pointer" onclick="openImageFullscreen('{{ $mediaAsset->getOriginalUrl() }}', '{{ $mediaAsset->alt_text ?? $mediaAsset->title }}')">
                <img src="{{ $mediaAsset->getOriginalUrl() }}" 
                     alt="{{ $mediaAsset->alt_text ?? $mediaAsset->title }}"
                     class="max-w-full max-h-[70vh] object-contain rounded-lg shadow-sm transition-transform hover:scale-105">
                <!-- Zoom Indicator -->
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-200 rounded-lg flex items-center justify-center">
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity bg-white rounded-full p-3">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                        </svg>
                    </div>
                </div>
            </div>
        @elseif($mediaAsset->isPdf())
            <div class="text-center">
                <svg class="mx-auto w-24 h-24 text-red-500 mb-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">{{ $mediaAsset->title }}</h3>
                <p class="text-sm text-gray-500 mb-4">PDF Document - {{ $mediaAsset->getSizeFormatted() }}</p>
                <a href="{{ $mediaAsset->getOriginalUrl() }}" 
                   target="_blank" 
                   class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                    Buka PDF
                </a>
            </div>
        @else
            <div class="text-center">
                <svg class="mx-auto w-24 h-24 text-gray-400 mb-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">{{ $mediaAsset->title }}</h3>
                <p class="text-sm text-gray-500 mb-4">{{ $mediaAsset->mime }} - {{ $mediaAsset->getSizeFormatted() }}</p>
                <a href="{{ $mediaAsset->getOriginalUrl() }}" 
                   target="_blank" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-md">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M7 7h10a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V9a2 2 0 012-2z"></path>
                    </svg>
                    Muat Turun
                </a>
            </div>
        @endif
    </div>

    <!-- Right Panel - Media Info & Actions -->
    <div class="lg:w-1/3 p-6 bg-white overflow-y-auto">
        <!-- Header -->
        <div class="flex justify-between items-start mb-6">
            <h2 class="text-xl font-bold text-gray-900">{{ $mediaAsset->title }}</h2>
            <button onclick="closeMediaModal()" 
                    class="text-gray-400 hover:text-gray-600 p-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Basic Info -->
        <div class="space-y-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Fail Asal</label>
                <p class="text-sm text-gray-600">{{ $mediaAsset->original_filename }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis</label>
                    <p class="text-sm text-gray-600">{{ strtoupper($mediaAsset->ext) }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Saiz</label>
                    <p class="text-sm text-gray-600">{{ $mediaAsset->getSizeFormatted() }}</p>
                </div>
            </div>

            @if($mediaAsset->width && $mediaAsset->height)
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dimensi</label>
                <p class="text-sm text-gray-600">{{ $mediaAsset->getDimensionsText() }}</p>
            </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dimuat naik pada</label>
                <p class="text-sm text-gray-600">{{ $mediaAsset->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <!-- Tags -->
        @if($mediaAsset->tags->count() > 0)
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Tag</label>
            <div class="flex flex-wrap gap-2">
                @foreach($mediaAsset->tags as $tag)
                    <span class="text-xs px-2 py-1 rounded-full text-white"
                          style="background-color: {{ $tag->color }}">
                        {{ $tag->name }}
                    </span>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Usage Info -->
        @php $usageCount = $mediaAsset->getUsageCount() @endphp
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Penggunaan</label>
            <p class="text-sm {{ $usageCount > 0 ? 'text-green-600' : 'text-gray-500' }}">
                @if($usageCount > 0)
                    Digunakan dalam {{ $usageCount }} tempat
                @else
                    Tidak digunakan
                @endif
            </p>
        </div>

        <!-- Alt Text -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Alt Text</label>
            <p class="text-sm text-gray-600">{{ $mediaAsset->alt_text ?: 'Tidak ditetapkan' }}</p>
        </div>

        <!-- Caption -->
        @if($mediaAsset->caption)
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
            <p class="text-sm text-gray-600">{{ $mediaAsset->caption }}</p>
        </div>
        @endif

        <!-- Actions -->
        <div class="border-t pt-6 space-y-3">
            <!-- Edit Button -->
            @can('update', $mediaAsset)
            <button onclick="editMedia('{{ $mediaAsset->uuid }}')" 
                    class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Media
            </button>
            @endcan

            <!-- Copy URL -->
            <button onclick="copyToClipboard('{{ $mediaAsset->getOriginalUrl() }}')" 
                    class="w-full flex items-center justify-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-md">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
                Salin URL
            </button>

            <!-- Download -->
            <a href="{{ $mediaAsset->getOriginalUrl() }}" 
               download="{{ $mediaAsset->original_filename }}"
               class="w-full flex items-center justify-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M7 7h10a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V9a2 2 0 012-2z"></path>
                </svg>
                Muat Turun
            </a>

            <!-- Delete Button -->
            @can('delete', $mediaAsset)
            <button onclick="deleteMedia('{{ $mediaAsset->uuid }}')" 
                    class="w-full flex items-center justify-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Padam Media
            </button>
            @endcan
        </div>

        <!-- Technical Info (collapsible) -->
        <div class="border-t pt-6 mt-6">
            <button onclick="toggleTechnicalInfo()" 
                    class="flex items-center justify-between w-full text-left text-sm font-medium text-gray-700">
                Maklumat Teknikal
                <svg id="technical-chevron" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            
            <div id="technical-info" class="hidden mt-3 space-y-2 text-xs text-gray-500">
                <div>UUID: {{ $mediaAsset->uuid }}</div>
                <div>MIME: {{ $mediaAsset->mime }}</div>
                <div>Lokasi: {{ $mediaAsset->original_path }}</div>
                <div>Checksum: {{ substr($mediaAsset->checksum_sha256, 0, 16) }}...</div>
                @if($mediaAsset->exif_data)
                <div>EXIF: Ada</div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('URL telah disalin ke clipboard!');
    }).catch(() => {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            document.execCommand('copy');
            alert('URL telah disalin ke clipboard!');
        } catch (err) {
            console.error('Failed to copy: ', err);
        }
        document.body.removeChild(textArea);
    });
}

function toggleTechnicalInfo() {
    const info = document.getElementById('technical-info');
    const chevron = document.getElementById('technical-chevron');
    
    info.classList.toggle('hidden');
    chevron.classList.toggle('rotate-180');
}

function editMedia(uuid) {
    closeMediaModal();
    window.location.href = `/admin/media/${uuid}/edit`;
}

function deleteMedia(uuid) {
    if (confirm('Adakah anda pasti ingin memadam media ini? Tindakan ini tidak boleh dibuat asal.')) {
        fetch(`/admin/media/${uuid}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                closeMediaModal();
                location.reload(); // Refresh the media library
            } else {
                alert('Gagal memadam media: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal memadam media.');
        });
    }
}

function openImageFullscreen(imageUrl, altText) {
    // Create fullscreen modal
    const fullscreenModal = document.createElement('div');
    fullscreenModal.id = 'fullscreen-image-modal';
    fullscreenModal.className = 'fixed inset-0 z-[9999] bg-black bg-opacity-90 flex items-center justify-center p-4';
    fullscreenModal.style.backdropFilter = 'blur(5px)';
    
    // Close button
    const closeButton = document.createElement('button');
    closeButton.className = 'absolute top-4 right-4 z-10 text-white hover:text-gray-300 transition-colors p-2 bg-black bg-opacity-50 rounded-full';
    closeButton.innerHTML = `
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    `;
    
    // Image container
    const imageContainer = document.createElement('div');
    imageContainer.className = 'relative max-w-full max-h-full flex items-center justify-center';
    
    // Image element
    const image = document.createElement('img');
    image.src = imageUrl;
    image.alt = altText;
    image.className = 'max-w-full max-h-[95vh] object-contain rounded-lg shadow-2xl';
    image.style.transition = 'transform 0.3s ease-in-out';
    
    // Image controls
    const controls = document.createElement('div');
    controls.className = 'absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2 bg-black bg-opacity-50 rounded-full px-4 py-2';
    
    // Zoom controls
    let scale = 1;
    const zoomInBtn = document.createElement('button');
    zoomInBtn.className = 'text-white hover:text-gray-300 p-2';
    zoomInBtn.innerHTML = `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
        </svg>
    `;
    
    const zoomOutBtn = document.createElement('button');
    zoomOutBtn.className = 'text-white hover:text-gray-300 p-2';
    zoomOutBtn.innerHTML = `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM7 10h6"></path>
        </svg>
    `;
    
    const resetBtn = document.createElement('button');
    resetBtn.className = 'text-white hover:text-gray-300 p-2';
    resetBtn.innerHTML = `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
        </svg>
    `;
    
    // Download button
    const downloadBtn = document.createElement('a');
    downloadBtn.href = imageUrl;
    downloadBtn.download = altText;
    downloadBtn.className = 'text-white hover:text-gray-300 p-2 inline-block';
    downloadBtn.innerHTML = `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M7 7h10a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V9a2 2 0 012-2z"></path>
        </svg>
    `;
    
    // Event listeners
    zoomInBtn.onclick = () => {
        scale = Math.min(scale * 1.2, 3);
        image.style.transform = `scale(${scale})`;
    };
    
    zoomOutBtn.onclick = () => {
        scale = Math.max(scale / 1.2, 0.5);
        image.style.transform = `scale(${scale})`;
    };
    
    resetBtn.onclick = () => {
        scale = 1;
        image.style.transform = 'scale(1)';
    };
    
    // Close modal function
    const closeFullscreen = () => {
        document.body.removeChild(fullscreenModal);
        document.body.style.overflow = 'auto';
    };
    
    closeButton.onclick = closeFullscreen;
    
    // Close on click outside image
    fullscreenModal.onclick = (e) => {
        if (e.target === fullscreenModal) {
            closeFullscreen();
        }
    };
    
    // Close on Escape key
    const handleEscape = (e) => {
        if (e.key === 'Escape') {
            closeFullscreen();
            document.removeEventListener('keydown', handleEscape);
        }
    };
    document.addEventListener('keydown', handleEscape);
    
    // Assemble modal
    controls.appendChild(zoomOutBtn);
    controls.appendChild(resetBtn);
    controls.appendChild(zoomInBtn);
    controls.appendChild(downloadBtn);
    
    imageContainer.appendChild(image);
    imageContainer.appendChild(controls);
    
    fullscreenModal.appendChild(closeButton);
    fullscreenModal.appendChild(imageContainer);
    
    // Add to DOM
    document.body.appendChild(fullscreenModal);
    document.body.style.overflow = 'hidden';
    
    // Fade in animation
    fullscreenModal.style.opacity = '0';
    setTimeout(() => {
        fullscreenModal.style.transition = 'opacity 0.3s ease-in-out';
        fullscreenModal.style.opacity = '1';
    }, 10);
}
</script>