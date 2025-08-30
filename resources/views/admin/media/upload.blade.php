@extends('layouts.admin')

@section('title', 'Muat Naik Media')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.media.index') }}" 
           class="mr-4 text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Muat Naik Media</h1>
            <p class="text-gray-600 mt-1">Muat naik gambar, video atau dokumen ke perpustakaan media</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Upload Area -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border">
                <!-- Upload Dropzone -->
                <div id="upload-dropzone" 
                     class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-400 transition-colors cursor-pointer">
                    
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    
                    <div id="upload-text">
                        <p class="text-lg font-medium text-gray-900 mb-2">
                            Klik untuk pilih fail atau seret ke sini
                        </p>
                        <p class="text-sm text-gray-500 mb-4">
                            Disokong: JPG, PNG, WebP, AVIF, GIF, SVG, PDF (Maks: 50MB)
                        </p>
                        
                        <!-- Test Button -->
                        <div class="mt-4">
                            <button id="test-btn" type="button" class="px-4 py-2 bg-red-500 text-white text-xs rounded">
                                Test JavaScript
                            </button>
                            <button id="file-btn" type="button" class="px-4 py-2 bg-green-500 text-white text-xs rounded ml-2">
                                Test File Click
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Hidden File Input -->
                <input type="file" 
                       id="file-input" 
                       multiple 
                       accept="image/*,.pdf"
                       class="hidden">

                <!-- Upload Form -->
                <form id="upload-form" enctype="multipart/form-data" class="hidden mt-6 p-4 bg-gray-50">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Files selected:</label>
                        <div id="file-list" class="text-sm text-gray-600"></div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Alt Text:</label>
                        <input type="text" name="alt_text" class="w-full px-3 py-2 border rounded">
                    </div>
                    <div class="flex space-x-3">
                        <button type="button" id="cancel-btn" class="px-4 py-2 bg-gray-500 text-white rounded">
                            Cancel
                        </button>
                        <button type="submit" id="upload-btn" class="px-6 py-2 bg-blue-600 text-white rounded">
                            Upload Files
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Panel -->
        <div>
            <div class="bg-white rounded-lg shadow-sm border p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Upload Info</h3>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li>• Maximum file size: 50MB</li>
                    <li>• Supported formats: JPG, PNG, WebP, AVIF, GIF, SVG, PDF</li>
                    <li>• Multiple files allowed</li>
                </ul>
                
                <div id="debug-info" class="mt-4 p-3 bg-gray-100 rounded text-xs">
                    <strong>Debug Info:</strong>
                    <div id="debug-content">Loading...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
console.log('📄 Script starting...');

let selectedFiles = [];

document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 DOM loaded, initializing...');
    
    // Get elements
    const dropzone = document.getElementById('upload-dropzone');
    const fileInput = document.getElementById('file-input');
    const testBtn = document.getElementById('test-btn');
    const fileBtn = document.getElementById('file-btn');
    const uploadForm = document.getElementById('upload-form');
    const fileList = document.getElementById('file-list');
    const uploadBtn = document.getElementById('upload-btn');
    const cancelBtn = document.getElementById('cancel-btn');
    const debugContent = document.getElementById('debug-content');
    
    // Update debug info
    debugContent.innerHTML = `
        Dropzone: ${dropzone ? '✅' : '❌'}<br>
        FileInput: ${fileInput ? '✅' : '❌'}<br>
        TestBtn: ${testBtn ? '✅' : '❌'}<br>
        FileBtn: ${fileBtn ? '✅' : '❌'}<br>
        Form: ${uploadForm ? '✅' : '❌'}
    `;
    
    // Test button (existing, working)
    if (testBtn) {
        testBtn.onclick = function() {
            console.log('🔴 Test button clicked');
            alert('JavaScript berfungsi! Sekarang cuba klik butang hijau atau dropzone.');
        };
    }
    
    // Test file button (direct test)
    if (fileBtn && fileInput) {
        fileBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('🟢 File button clicked - triggering file input');
            fileInput.click();
        });
    }
    
    // File input change handler
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            console.log('📋 File input changed, files:', e.target.files.length);
            selectedFiles = Array.from(e.target.files);
            
            if (selectedFiles.length > 0) {
                console.log('📄 Files selected:', selectedFiles.map(f => f.name));
                
                // Show form
                if (uploadForm) {
                    uploadForm.classList.remove('hidden');
                }
                
                // Update file list
                if (fileList) {
                    fileList.innerHTML = selectedFiles.map(f => `${f.name} (${Math.round(f.size/1024)}KB)`).join('<br>');
                }
            }
        });
    }
    
    // Dropzone click handler
    if (dropzone && fileInput) {
        dropzone.addEventListener('click', function(e) {
            console.log('📁 Dropzone clicked - triggering file input');
            e.preventDefault();
            e.stopPropagation();
            fileInput.click();
        });
    }
    
    // Drag and Drop functionality
    if (dropzone) {
        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        // Highlight drop area when item is dragged over
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, function() {
                console.log('🔵 Drag enter/over');
                dropzone.classList.add('border-blue-500', 'bg-blue-50');
            }, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, function() {
                console.log('🔵 Drag leave/drop');
                dropzone.classList.remove('border-blue-500', 'bg-blue-50');
            }, false);
        });
        
        // Handle dropped files
        dropzone.addEventListener('drop', function(e) {
            console.log('📦 Files dropped');
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                console.log('📂 Processing dropped files:', files.length);
                
                // Set files to file input (simulate selection)
                fileInput.files = files;
                
                // Trigger change event manually
                const event = new Event('change', { bubbles: true });
                fileInput.dispatchEvent(event);
            }
        }, false);
    }
    
    // Cancel button
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            selectedFiles = [];
            fileInput.value = '';
            if (uploadForm) {
                uploadForm.classList.add('hidden');
            }
            console.log('❌ Upload cancelled');
        });
    }
    
    // Upload form submission
    if (uploadForm && uploadBtn) {
        uploadForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('🚀 Starting upload...');
            
            if (selectedFiles.length === 0) {
                alert('No files selected');
                return;
            }
            
            // Prepare form data
            const formData = new FormData();
            selectedFiles.forEach((file, index) => {
                console.log(`📎 Adding file ${index + 1}: ${file.name}`);
                formData.append('files[]', file);
            });
            
            // Add metadata
            const altText = uploadForm.querySelector('[name="alt_text"]').value;
            if (altText) {
                formData.append('alt_text', altText);
                console.log('📝 Alt text added:', altText);
            }
            
            // Upload
            uploadBtn.disabled = true;
            uploadBtn.textContent = 'Uploading...';
            console.log('📡 Starting fetch to:', '{{ route("admin.media.store") }}');
            
            fetch('{{ route("admin.media.store") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => {
                console.log('📡 Response status:', response.status);
                console.log('📡 Response headers:', response.headers);
                
                if (!response.ok) {
                    return response.text().then(text => {
                        console.error('❌ Error response body:', text);
                        throw new Error(`HTTP ${response.status}: ${text}`);
                    });
                }
                return response.json();
            })
            .then(result => {
                console.log('✅ Upload success:', result);
                alert('Upload successful: ' + (result.message || 'Files uploaded'));
                
                // Redirect after delay
                setTimeout(() => {
                    window.location.href = '{{ route("admin.media.index") }}';
                }, 1500);
            })
            .catch(error => {
                console.error('❌ Upload error:', error);
                alert('Upload failed: ' + error.message);
            })
            .finally(() => {
                uploadBtn.disabled = false;
                uploadBtn.textContent = 'Upload Files';
                console.log('🔄 Upload process completed');
            });
        });
    }
    
    console.log('✅ Initialization complete - all handlers attached');
});
</script>
@endsection