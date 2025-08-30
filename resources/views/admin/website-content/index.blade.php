@extends('layouts.admin')

@section('title', 'Website Content Management')

@section('content')
<div class="flex-1 overflow-hidden">
    <div class="flex flex-col h-full">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">Website Content Management</h1>
                        <p class="text-sm text-gray-600">Manage all website content and settings</p>
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="previewWebsite()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-eye mr-2"></i>
                            Preview Website
                        </button>
                        <button onclick="saveAllContent()" class="bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-save mr-2"></i>
                            Save All Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="flex-1 overflow-auto p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <!-- Homepage Content -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-home text-white"></i>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">Homepage Content</h2>
                    </div>
                    
                    <form action="{{ route('admin.website-content.update') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="content_type" value="homepage">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hero Title</label>
                            <input type="text" name="content[hero_title]" value="{{ $content['homepage']['hero_title'] }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hero Subtitle</label>
                            <textarea name="content[hero_subtitle]" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">{{ $content['homepage']['hero_subtitle'] }}</textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Key Features</label>
                            <div class="space-y-2">
                                @foreach($content['homepage']['features'] as $index => $feature)
                                <div class="flex items-center space-x-2">
                                    <input type="text" name="content[features][]" value="{{ $feature }}" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                    <button type="button" onclick="removeFeature(this)" class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                @endforeach
                                <button type="button" onclick="addFeature()" class="text-blue-600 hover:text-blue-800 text-sm">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add Feature
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-md transition-colors">
                            Update Homepage
                        </button>
                    </form>
                </div>

                <!-- About Content -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-teal-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-info-circle text-white"></i>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">About Page Content</h2>
                    </div>
                    
                    <form action="{{ route('admin.website-content.update') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="content_type" value="about">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Page Title</label>
                            <input type="text" name="content[title]" value="{{ $content['about']['title'] }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">About Content</label>
                            <textarea name="content[content]" rows="8" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">{{ $content['about']['content'] }}</textarea>
                        </div>
                        
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-md transition-colors">
                            Update About Page
                        </button>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-red-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-phone text-white"></i>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">Contact Information</h2>
                    </div>
                    
                    <form action="{{ route('admin.website-content.update') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="content_type" value="contact">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                            <input type="text" name="content[phone]" value="{{ $content['contact']['phone'] }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" name="content[email]" value="{{ $content['contact']['email'] }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Business Address</label>
                            <textarea name="content[address]" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">{{ $content['contact']['address'] }}</textarea>
                        </div>
                        
                        <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white py-2 px-4 rounded-md transition-colors">
                            Update Contact Info
                        </button>
                    </form>
                </div>

                <!-- SEO Settings -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-search text-white"></i>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">SEO Settings</h2>
                    </div>
                    
                    <form action="{{ route('admin.website-content.update') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="content_type" value="seo">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Meta Title</label>
                            <input type="text" name="content[meta_title]" value="PrintBanner Studio - Premium Printing Solutions" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Meta Description</label>
                            <textarea name="content[meta_description]" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">Professional printing services for banners, posters, stickers and more. Fast turnaround, competitive prices, high quality results.</textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Keywords</label>
                            <input type="text" name="content[keywords]" value="printing, banner, poster, sticker, professional printing, Malaysia" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <p class="text-xs text-gray-500 mt-1">Separate keywords with commas</p>
                        </div>
                        
                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 px-4 rounded-md transition-colors">
                            Update SEO Settings
                        </button>
                    </form>
                </div>
                
            </div>

            <!-- Preview Section -->
            <div class="mt-8 bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Content Preview</h2>
                    <div class="flex space-x-2">
                        <button onclick="previewHomepage()" class="px-3 py-1 bg-blue-100 text-blue-700 rounded text-sm hover:bg-blue-200">
                            Homepage
                        </button>
                        <button onclick="previewProducts()" class="px-3 py-1 bg-green-100 text-green-700 rounded text-sm hover:bg-green-200">
                            Products
                        </button>
                        <button onclick="previewAbout()" class="px-3 py-1 bg-purple-100 text-purple-700 rounded text-sm hover:bg-purple-200">
                            About
                        </button>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4 min-h-40">
                    <div id="previewContent" class="text-gray-500 text-center">
                        Select a page to preview above
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function addFeature() {
    const container = event.target.closest('.space-y-2');
    const newFeature = document.createElement('div');
    newFeature.className = 'flex items-center space-x-2';
    newFeature.innerHTML = `
        <input type="text" name="content[features][]" placeholder="New feature" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
        <button type="button" onclick="removeFeature(this)" class="text-red-500 hover:text-red-700">
            <i class="fas fa-times"></i>
        </button>
    `;
    event.target.parentNode.insertBefore(newFeature, event.target.parentNode.lastElementChild);
}

function removeFeature(button) {
    button.closest('.flex').remove();
}

function previewWebsite() {
    window.open('/', '_blank');
}

function previewHomepage() {
    document.getElementById('previewContent').innerHTML = `
        <div class="text-left">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $content['homepage']['hero_title'] }}</h1>
            <p class="text-gray-600 mb-4">{{ $content['homepage']['hero_subtitle'] }}</p>
            <div class="grid grid-cols-2 gap-2">
                @foreach($content['homepage']['features'] as $feature)
                <div class="bg-white p-2 rounded border text-sm">{{ $feature }}</div>
                @endforeach
            </div>
        </div>
    `;
}

function previewProducts() {
    document.getElementById('previewContent').innerHTML = `
        <div class="text-left">
            <h2 class="text-xl font-semibold mb-3">Our Products</h2>
            <div class="grid grid-cols-3 gap-3">
                <div class="bg-white p-3 rounded border text-center">
                    <i class="fas fa-flag text-blue-500 text-2xl mb-2"></i>
                    <p class="text-sm">Banners</p>
                </div>
                <div class="bg-white p-3 rounded border text-center">
                    <i class="fas fa-image text-green-500 text-2xl mb-2"></i>
                    <p class="text-sm">Posters</p>
                </div>
                <div class="bg-white p-3 rounded border text-center">
                    <i class="fas fa-sticky-note text-yellow-500 text-2xl mb-2"></i>
                    <p class="text-sm">Stickers</p>
                </div>
            </div>
        </div>
    `;
}

function previewAbout() {
    document.getElementById('previewContent').innerHTML = `
        <div class="text-left">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $content['about']['title'] }}</h1>
            <p class="text-gray-600">{{ $content['about']['content'] }}</p>
            <div class="mt-4 p-3 bg-blue-50 rounded">
                <h3 class="font-semibold text-sm">Contact Information</h3>
                <p class="text-sm text-gray-600">Phone: {{ $content['contact']['phone'] }}</p>
                <p class="text-sm text-gray-600">Email: {{ $content['contact']['email'] }}</p>
            </div>
        </div>
    `;
}

function saveAllContent() {
    if (confirm('Save all content changes?')) {
        alert('All content has been saved successfully!');
    }
}
</script>
@endsection