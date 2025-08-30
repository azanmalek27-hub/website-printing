/**
 * Media Picker Helper Functions
 * Provides easy integration for forms and content management
 */

class MediaPickerHelper {
    constructor() {
        this.initialized = false;
        this.currentPickerInstance = null;
    }

    /**
     * Initialize media picker component if not already initialized
     */
    init() {
        if (this.initialized) return;
        
        // Add media picker modal to body if not exists
        if (!document.getElementById('media-picker-modal')) {
            this.injectModalHTML();
        }
        
        this.initialized = true;
    }

    /**
     * Open media picker for single image selection
     */
    selectImage(options = {}) {
        this.init();
        
        const config = {
            multiple: false,
            allowedTypes: ['images'],
            slot: options.slot || 'cover',
            onSelect: (selectedMedia) => {
                if (options.onSelect && selectedMedia.length > 0) {
                    options.onSelect(selectedMedia[0]);
                }
            },
            ...options
        };
        
        return this.openPicker(config);
    }

    /**
     * Open media picker for multiple image selection  
     */
    selectImages(options = {}) {
        this.init();
        
        const config = {
            multiple: true,
            allowedTypes: ['images'],
            slot: options.slot || 'gallery',
            onSelect: (selectedMedia) => {
                if (options.onSelect) {
                    options.onSelect(selectedMedia);
                }
            },
            ...options
        };
        
        return this.openPicker(config);
    }

    /**
     * Open media picker for any file type
     */
    selectMedia(options = {}) {
        this.init();
        
        const config = {
            multiple: options.multiple || false,
            allowedTypes: options.allowedTypes || ['all'],
            slot: options.slot || 'attachment',
            onSelect: (selectedMedia) => {
                if (options.onSelect) {
                    options.onSelect(options.multiple ? selectedMedia : selectedMedia[0]);
                }
            },
            ...options
        };
        
        return this.openPicker(config);
    }

    /**
     * Attach media to specific entity
     */
    attachToEntity(entityType, entityId, slot, options = {}) {
        this.init();
        
        const config = {
            multiple: options.multiple || true,
            attachableType: entityType,
            attachableId: entityId,
            slot: slot,
            onSuccess: (attachedMedia) => {
                if (options.onSuccess) {
                    options.onSuccess(attachedMedia);
                }
            },
            ...options
        };
        
        return this.openPicker(config);
    }

    /**
     * Open media picker with custom configuration
     */
    openPicker(config) {
        if (typeof openMediaPicker === 'function') {
            return openMediaPicker(config);
        } else {
            console.error('Media picker not initialized. Make sure the component is loaded.');
        }
    }

    /**
     * Create image input field with picker integration
     */
    createImageInput(container, options = {}) {
        const inputId = options.inputId || `media-input-${Date.now()}`;
        const inputName = options.inputName || 'media_id';
        const placeholder = options.placeholder || 'Klik untuk pilih imej';
        const currentImageId = options.currentImageId || null;
        const currentImageUrl = options.currentImageUrl || null;
        
        const inputHTML = `
            <div class="media-input-wrapper" data-input-id="${inputId}">
                <input type="hidden" name="${inputName}" id="${inputId}" value="${currentImageId || ''}">
                
                <div class="media-preview border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-400 transition-colors cursor-pointer" 
                     onclick="mediaPicker.selectImage({ onSelect: (media) => mediaPicker.handleImageSelection('${inputId}', media) })">
                    
                    <div class="media-preview-content">
                        ${currentImageUrl ? `
                            <img src="${currentImageUrl}" alt="Selected image" class="max-w-full max-h-48 mx-auto rounded mb-2">
                            <p class="text-sm text-gray-600">${placeholder}</p>
                        ` : `
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-sm text-gray-600">${placeholder}</p>
                        `}
                    </div>
                    
                    ${currentImageId ? `
                        <button type="button" 
                                class="mt-2 text-sm text-red-600 hover:text-red-800"
                                onclick="event.stopPropagation(); mediaPicker.clearImageSelection('${inputId}')">
                            Buang imej
                        </button>
                    ` : ''}
                </div>
            </div>
        `;
        
        if (typeof container === 'string') {
            document.querySelector(container).innerHTML = inputHTML;
        } else {
            container.innerHTML = inputHTML;
        }
    }

    /**
     * Handle image selection for input fields
     */
    handleImageSelection(inputId, media) {
        const input = document.getElementById(inputId);
        const wrapper = document.querySelector(`[data-input-id="${inputId}"]`);
        
        if (input && wrapper) {
            input.value = media.id;
            
            // Update preview
            const previewContent = wrapper.querySelector('.media-preview-content');
            const thumbnailUrl = this.getMediaThumbnailUrl(media);
            
            previewContent.innerHTML = `
                <img src="${thumbnailUrl}" alt="${media.alt_text || media.title}" class="max-w-full max-h-48 mx-auto rounded mb-2">
                <p class="text-sm text-gray-600">${media.title}</p>
            `;
            
            // Add remove button if not exists
            if (!wrapper.querySelector('.media-remove-btn')) {
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'mt-2 text-sm text-red-600 hover:text-red-800 media-remove-btn';
                removeBtn.innerHTML = 'Buang imej';
                removeBtn.onclick = (e) => {
                    e.stopPropagation();
                    this.clearImageSelection(inputId);
                };
                wrapper.querySelector('.media-preview').appendChild(removeBtn);
            }
        }
    }

    /**
     * Clear image selection
     */
    clearImageSelection(inputId) {
        const input = document.getElementById(inputId);
        const wrapper = document.querySelector(`[data-input-id="${inputId}"]`);
        
        if (input && wrapper) {
            input.value = '';
            
            const previewContent = wrapper.querySelector('.media-preview-content');
            previewContent.innerHTML = `
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p class="text-sm text-gray-600">Klik untuk pilih imej</p>
            `;
            
            // Remove the remove button
            const removeBtn = wrapper.querySelector('.media-remove-btn');
            if (removeBtn) {
                removeBtn.remove();
            }
        }
    }

    /**
     * Create gallery input for multiple images
     */
    createGalleryInput(container, options = {}) {
        const inputName = options.inputName || 'media_ids[]';
        const maxImages = options.maxImages || 10;
        const currentImages = options.currentImages || [];
        
        const galleryId = `gallery-${Date.now()}`;
        
        const galleryHTML = `
            <div class="media-gallery-wrapper" data-gallery-id="${galleryId}">
                <div class="media-gallery-grid grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mb-4"></div>
                
                <button type="button" 
                        class="w-full border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-400 transition-colors"
                        onclick="mediaPicker.selectImages({ 
                            onSelect: (media) => mediaPicker.handleGallerySelection('${galleryId}', media, '${inputName}', ${maxImages}) 
                        })">
                    <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <p class="text-sm text-gray-600">Tambah imej ke galeri</p>
                    <p class="text-xs text-gray-400 mt-1">Maksimum ${maxImages} imej</p>
                </button>
            </div>
        `;
        
        if (typeof container === 'string') {
            document.querySelector(container).innerHTML = galleryHTML;
        } else {
            container.innerHTML = galleryHTML;
        }
        
        // Load current images if any
        if (currentImages.length > 0) {
            this.handleGallerySelection(galleryId, currentImages, inputName, maxImages);
        }
    }

    /**
     * Handle gallery selection
     */
    handleGallerySelection(galleryId, mediaArray, inputName, maxImages) {
        const wrapper = document.querySelector(`[data-gallery-id="${galleryId}"]`);
        const grid = wrapper.querySelector('.media-gallery-grid');
        
        // Clear existing content
        grid.innerHTML = '';
        
        // Add each media item
        mediaArray.slice(0, maxImages).forEach((media, index) => {
            const thumbnailUrl = this.getMediaThumbnailUrl(media);
            
            const itemHTML = `
                <div class="relative group">
                    <input type="hidden" name="${inputName}" value="${media.id}">
                    
                    <img src="${thumbnailUrl}" 
                         alt="${media.alt_text || media.title}" 
                         class="w-full aspect-square object-cover rounded-lg">
                    
                    <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg flex items-center justify-center">
                        <button type="button" 
                                class="text-white bg-red-600 hover:bg-red-700 rounded-full p-2"
                                onclick="this.closest('.relative').remove()">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <p class="text-xs text-gray-600 mt-1 truncate" title="${media.title}">
                        ${media.title}
                    </p>
                </div>
            `;
            
            const itemDiv = document.createElement('div');
            itemDiv.innerHTML = itemHTML;
            grid.appendChild(itemDiv.firstElementChild);
        });
    }

    /**
     * Get thumbnail URL for media item
     */
    getMediaThumbnailUrl(media) {
        // Try to find thumbnail variant
        if (media.variants) {
            const thumbnail = media.variants.find(v => v.variant_key === 'thumb');
            if (thumbnail) {
                return thumbnail.url || thumbnail.path;
            }
        }
        
        // Fallback to original URL
        return media.original_url || media.url || media.path;
    }

    /**
     * Inject modal HTML into document
     */
    injectModalHTML() {
        // This would normally load the component HTML
        // For now, we assume it's already included in the layout
        console.log('Media picker modal should be included in your layout');
    }
}

// Create global instance
window.mediaPicker = new MediaPickerHelper();

// Auto-initialize on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    window.mediaPicker.init();
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = MediaPickerHelper;
}