@props(['orderItemId'])

<div class="file-upload-component" data-order-item-id="{{ $orderItemId }}">
    <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 text-center hover:border-purple-500 dark:hover:border-purple-400 transition-colors cursor-pointer" onclick="triggerFileInput({{ $orderItemId }})">
        <div class="space-y-4">
            <div class="flex justify-center">
                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 dark:text-gray-500"></i>
            </div>
            <div>
                <p class="text-lg font-medium text-gray-900 dark:text-white">Upload Artwork Files</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Drag and drop files here or click to browse
                </p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-2">
                    Supported formats: JPG, PNG, PDF, AI, EPS, PSD (Max 50MB each)
                </p>
            </div>
        </div>
    </div>

    <input type="file" id="fileInput{{ $orderItemId }}" class="hidden" multiple accept=".jpg,.jpeg,.png,.gif,.pdf,.ai,.eps,.psd" onchange="handleFileUpload({{ $orderItemId }}, this.files)">

    <!-- Upload Progress -->
    <div id="uploadProgress{{ $orderItemId }}" class="hidden mt-4">
        <div class="bg-gray-200 dark:bg-gray-700 rounded-full h-2">
            <div class="bg-purple-600 h-2 rounded-full transition-all duration-300" style="width: 0%" id="progressBar{{ $orderItemId }}"></div>
        </div>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-2" id="progressText{{ $orderItemId }}">Uploading...</p>
    </div>

    <!-- Uploaded Files List -->
    <div id="filesList{{ $orderItemId }}" class="mt-4 space-y-2"></div>
</div>

<script>
function triggerFileInput(orderItemId) {
    document.getElementById(`fileInput${orderItemId}`).click();
}

// Handle drag and drop
document.addEventListener('DOMContentLoaded', function() {
    const uploadAreas = document.querySelectorAll('.file-upload-component');
    
    uploadAreas.forEach(area => {
        const orderItemId = area.dataset.orderItemId;
        
        area.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('border-purple-500', 'dark:border-purple-400');
        });

        area.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('border-purple-500', 'dark:border-purple-400');
        });

        area.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('border-purple-500', 'dark:border-purple-400');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFileUpload(orderItemId, files);
            }
        });
    });
});

async function handleFileUpload(orderItemId, files) {
    if (files.length === 0) return;

    const progressDiv = document.getElementById(`uploadProgress${orderItemId}`);
    const progressBar = document.getElementById(`progressBar${orderItemId}`);
    const progressText = document.getElementById(`progressText${orderItemId}`);
    const filesList = document.getElementById(`filesList${orderItemId}`);

    progressDiv.classList.remove('hidden');

    const formData = new FormData();
    formData.append('order_item_id', orderItemId);
    
    // Add all files to form data
    Array.from(files).forEach((file, index) => {
        formData.append(`artwork_files[${index}]`, file);
    });

    try {
        const xhr = new XMLHttpRequest();
        
        // Track upload progress
        xhr.upload.addEventListener('progress', function(e) {
            if (e.lengthComputable) {
                const percentComplete = (e.loaded / e.total) * 100;
                progressBar.style.width = percentComplete + '%';
                progressText.textContent = `Uploading... ${Math.round(percentComplete)}%`;
            }
        });

        xhr.onload = function() {
            if (xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        progressText.textContent = `✅ ${response.message}`;
                        progressBar.style.width = '100%';
                        progressBar.classList.remove('bg-purple-600');
                        progressBar.classList.add('bg-green-500');
                        
                        // Display uploaded files
                        displayUploadedFiles(orderItemId, response.files);
                        
                        // Hide progress after 3 seconds
                        setTimeout(() => {
                            progressDiv.classList.add('hidden');
                            progressBar.style.width = '0%';
                            progressBar.classList.remove('bg-green-500');
                            progressBar.classList.add('bg-purple-600');
                        }, 3000);
                    } else {
                        throw new Error(response.message || 'Upload failed');
                    }
                } catch (e) {
                    throw new Error('Invalid response from server');
                }
            } else {
                throw new Error(`HTTP ${xhr.status}: ${xhr.statusText}`);
            }
        };

        xhr.onerror = function() {
            throw new Error('Network error occurred during upload');
        };

        xhr.open('POST', '/artwork-files');
        xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        xhr.send(formData);

    } catch (error) {
        console.error('Upload error:', error);
        progressText.textContent = '❌ Upload failed: ' + error.message;
        progressBar.classList.remove('bg-purple-600');
        progressBar.classList.add('bg-red-500');
    }
}

function displayUploadedFiles(orderItemId, files) {
    const filesList = document.getElementById(`filesList${orderItemId}`);
    
    files.forEach(file => {
        const fileItem = document.createElement('div');
        fileItem.className = 'bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-3 flex items-center justify-between';
        
        fileItem.innerHTML = `
            <div class="flex items-center space-x-3">
                <i class="fas fa-file text-green-600 dark:text-green-400"></i>
                <div>
                    <p class="text-sm font-medium text-green-800 dark:text-green-200">${file.original_name}</p>
                    <p class="text-xs text-green-600 dark:text-green-400">${file.file_size_formatted} • Uploaded successfully</p>
                </div>
            </div>
            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400">
                Pending Review
            </span>
        `;
        
        filesList.appendChild(fileItem);
    });
}
</script>

<style>
.file-upload-component {
    position: relative;
}

.file-upload-component.dragover {
    background-color: rgba(139, 92, 246, 0.05);
}
</style>