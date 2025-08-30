@extends('layouts.admin')

@section('title', 'Edit Media - ' . $mediaAsset->title)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.media.show', $mediaAsset) }}" 
           class="mr-4 text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Edit Media</h1>
            <p class="text-gray-600 mt-1">{{ $mediaAsset->original_filename }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Edit Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-medium text-gray-900">Media Information</h3>
                </div>

                <form action="{{ route('admin.media.update', $mediaAsset) }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')

                    <!-- Title -->
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                        <input type="text" 
                               id="title"
                               name="title" 
                               value="{{ old('title', $mediaAsset->title) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alt Text -->
                    <div class="mb-6">
                        <label for="alt_text" class="block text-sm font-medium text-gray-700 mb-2">Alt Text</label>
                        <input type="text" 
                               id="alt_text"
                               name="alt_text" 
                               value="{{ old('alt_text', $mediaAsset->alt_text) }}"
                               placeholder="Describe the image for screen readers..."
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('alt_text') border-red-500 @enderror">
                        @error('alt_text')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Caption -->
                    <div class="mb-6">
                        <label for="caption" class="block text-sm font-medium text-gray-700 mb-2">Caption</label>
                        <textarea id="caption"
                                  name="caption" 
                                  rows="3"
                                  placeholder="Optional caption or description..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('caption') border-red-500 @enderror">{{ old('caption', $mediaAsset->caption) }}</textarea>
                        @error('caption')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Credit -->
                    <div class="mb-6">
                        <label for="credit" class="block text-sm font-medium text-gray-700 mb-2">Credit/Attribution</label>
                        <input type="text" 
                               id="credit"
                               name="credit" 
                               value="{{ old('credit', $mediaAsset->credit) }}"
                               placeholder="Photo credit, copyright info..."
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('credit') border-red-500 @enderror">
                        @error('credit')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- License -->
                    <div class="mb-6">
                        <label for="licence" class="block text-sm font-medium text-gray-700 mb-2">License</label>
                        <select id="licence"
                                name="licence"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('licence') border-red-500 @enderror">
                            <option value="">Select license (optional)</option>
                            <option value="CC0" {{ old('licence', $mediaAsset->licence) == 'CC0' ? 'selected' : '' }}>CC0 (Public Domain)</option>
                            <option value="CC BY" {{ old('licence', $mediaAsset->licence) == 'CC BY' ? 'selected' : '' }}>CC BY (Attribution)</option>
                            <option value="CC BY-SA" {{ old('licence', $mediaAsset->licence) == 'CC BY-SA' ? 'selected' : '' }}>CC BY-SA (Attribution-ShareAlike)</option>
                            <option value="CC BY-NC" {{ old('licence', $mediaAsset->licence) == 'CC BY-NC' ? 'selected' : '' }}>CC BY-NC (Attribution-NonCommercial)</option>
                            <option value="All Rights Reserved" {{ old('licence', $mediaAsset->licence) == 'All Rights Reserved' ? 'selected' : '' }}>All Rights Reserved</option>
                            <option value="Custom" {{ old('licence', $mediaAsset->licence) == 'Custom' ? 'selected' : '' }}>Custom</option>
                        </select>
                        @error('licence')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Source URL -->
                    <div class="mb-6">
                        <label for="source_url" class="block text-sm font-medium text-gray-700 mb-2">Source URL</label>
                        <input type="url" 
                               id="source_url"
                               name="source_url" 
                               value="{{ old('source_url', $mediaAsset->source_url) }}"
                               placeholder="https://example.com/source"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('source_url') border-red-500 @enderror">
                        @error('source_url')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Focal Point (for images) -->
                    @if($mediaAsset->isImage())
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Focal Point</label>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="focal_x" class="block text-xs font-medium text-gray-600 mb-1">X (%)</label>
                                <input type="number" 
                                       id="focal_x"
                                       name="focal_x" 
                                       value="{{ old('focal_x', $mediaAsset->focal_x ?? 50) }}"
                                       min="0" max="100" step="0.1"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label for="focal_y" class="block text-xs font-medium text-gray-600 mb-1">Y (%)</label>
                                <input type="number" 
                                       id="focal_y"
                                       name="focal_y" 
                                       value="{{ old('focal_y', $mediaAsset->focal_y ?? 50) }}"
                                       min="0" max="100" step="0.1"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Used for cropping and positioning in responsive layouts</p>
                    </div>
                    @endif

                    <!-- Tags -->
                    <div class="mb-8">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                        
                        <!-- Tag Input -->
                        <div class="flex mb-3">
                            <input type="text" 
                                   id="new-tag-input"
                                   placeholder="Add new tag..."
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-l-md focus:ring-blue-500 focus:border-blue-500">
                            <button type="button" 
                                    onclick="addTag()"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-r-md hover:bg-blue-700">
                                Add
                            </button>
                        </div>

                        <!-- Selected Tags -->
                        <div id="selected-tags" class="flex flex-wrap gap-2 mb-3">
                            @foreach($mediaAsset->tags as $tag)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm text-white tag-item"
                                      style="background-color: {{ $tag->color }}"
                                      data-tag-id="{{ $tag->id }}">
                                    {{ $tag->name }}
                                    <button type="button" 
                                            onclick="removeTag({{ $tag->id }})"
                                            class="ml-2 text-white hover:text-gray-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                    <input type="hidden" name="tags[]" value="{{ $tag->id }}">
                                </span>
                            @endforeach
                        </div>

                        <!-- Available Tags -->
                        <div class="text-sm text-gray-600 mb-2">Available tags:</div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($availableTags as $tag)
                                @if(!$mediaAsset->tags->contains($tag))
                                    <button type="button"
                                            onclick="selectTag({{ $tag->id }}, '{{ $tag->name }}', '{{ $tag->color }}')"
                                            class="px-2 py-1 text-xs rounded-full border hover:bg-gray-100"
                                            style="border-color: {{ $tag->color }}; color: {{ $tag->color }}">
                                        {{ $tag->name }}
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('admin.media.show', $mediaAsset) }}" 
                           class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                            Update Media
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Preview Panel -->
        <div>
            <div class="bg-white rounded-lg shadow-sm border sticky top-6">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-medium text-gray-900">Preview</h3>
                </div>

                <div class="p-6">
                    @if($mediaAsset->isImage())
                        <img src="{{ $mediaAsset->getOriginalUrl() }}" 
                             alt="{{ $mediaAsset->alt_text ?? $mediaAsset->title }}"
                             class="w-full rounded-lg shadow-sm mb-4">
                    @elseif($mediaAsset->isPdf())
                        <div class="flex items-center justify-center h-48 bg-gray-100 rounded-lg mb-4">
                            <svg class="w-16 h-16 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                            </svg>
                        </div>
                    @else
                        <div class="flex items-center justify-center h-48 bg-gray-100 rounded-lg mb-4">
                            <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                            </svg>
                        </div>
                    @endif

                    <!-- File Info -->
                    <div class="text-sm text-gray-600 space-y-1">
                        <div><strong>Size:</strong> {{ $mediaAsset->getSizeFormatted() }}</div>
                        <div><strong>Type:</strong> {{ strtoupper($mediaAsset->ext) }}</div>
                        @if($mediaAsset->width && $mediaAsset->height)
                        <div><strong>Dimensions:</strong> {{ $mediaAsset->getDimensionsText() }}</div>
                        @endif
                        <div><strong>Uploaded:</strong> {{ $mediaAsset->created_at->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function addTag() {
    const input = document.getElementById('new-tag-input');
    const tagName = input.value.trim();
    
    if (tagName) {
        // In a real implementation, you'd create the tag via AJAX
        // For now, we'll just add it visually
        alert('New tag creation would happen here: ' + tagName);
        input.value = '';
    }
}

function selectTag(id, name, color) {
    // Check if tag is already selected
    if (document.querySelector(`[data-tag-id="${id}"]`)) {
        return;
    }

    const container = document.getElementById('selected-tags');
    const tagElement = document.createElement('span');
    tagElement.className = 'inline-flex items-center px-3 py-1 rounded-full text-sm text-white tag-item';
    tagElement.style.backgroundColor = color;
    tagElement.setAttribute('data-tag-id', id);
    tagElement.innerHTML = `
        ${name}
        <button type="button" 
                onclick="removeTag(${id})"
                class="ml-2 text-white hover:text-gray-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <input type="hidden" name="tags[]" value="${id}">
    `;
    
    container.appendChild(tagElement);
    
    // Hide the available tag button
    event.target.style.display = 'none';
}

function removeTag(id) {
    const tagElement = document.querySelector(`[data-tag-id="${id}"]`);
    if (tagElement) {
        tagElement.remove();
        
        // Show the available tag button again
        const availableButton = document.querySelector(`button[onclick="selectTag(${id},`);
        if (availableButton) {
            availableButton.style.display = 'inline-block';
        }
    }
}
</script>
@endpush
@endsection