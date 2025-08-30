@extends('layouts.admin')

@section('title', 'Page Management')

@section('content')
<div class="p-6 space-y-6">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 relative" role="alert">
            <div class="flex">
                <div class="py-1">
                    <svg class="fill-current h-6 w-6 text-green-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"/>
                    </svg>
                </div>
                <div class="flex-grow">
                    <p class="font-bold">Success!</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-green-500 hover:text-green-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 relative" role="alert">
            <div class="flex">
                <div class="py-1">
                    <svg class="fill-current h-6 w-6 text-red-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm1.41-1.41A8 8 0 1 0 15.66 4.34 8 8 0 0 0 4.34 15.66zm9.9-8.49L11.41 10l2.83 2.83-1.41 1.41L10 11.41l-2.83 2.83-1.41-1.41L8.59 10 5.76 7.17l1.41-1.41L10 8.59l2.83-2.83 1.41 1.41z"/>
                    </svg>
                </div>
                <div class="flex-grow">
                    <p class="font-bold">Error!</p>
                    <p class="text-sm">{{ session('error') }}</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-red-500 hover:text-red-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    @endif

    <!-- Header Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Page Management</h1>
                    <p class="text-gray-600 mt-1">Control access to individual pages across your website</p>
                </div>
                <a href="{{ route('admin.super-admin.pages.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Add New Page
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Page Status Overview</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-xl p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-2 bg-green-500 rounded-lg">
                            <i class="fas fa-check-circle text-white text-lg"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-green-700 text-sm font-medium">Active</p>
                            <p class="text-2xl font-bold text-green-900">{{ $pageStats['active_pages'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-red-50 to-red-100 border border-red-200 rounded-xl p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-2 bg-red-500 rounded-lg">
                            <i class="fas fa-ban text-white text-lg"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-red-700 text-sm font-medium">Blocked</p>
                            <p class="text-2xl font-bold text-red-900">{{ $pageStats['blocked_pages'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 border border-yellow-200 rounded-xl p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-2 bg-yellow-500 rounded-lg">
                            <i class="fas fa-tools text-white text-lg"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-yellow-700 text-sm font-medium">Maintenance</p>
                            <p class="text-2xl font-bold text-yellow-900">{{ $pageStats['maintenance_pages'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200 rounded-xl p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-2 bg-orange-500 rounded-lg">
                            <i class="fas fa-hard-hat text-white text-lg"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-orange-700 text-sm font-medium">Construction</p>
                            <p class="text-2xl font-bold text-orange-900">{{ $pageStats['construction_pages'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-2 bg-gray-500 rounded-lg">
                            <i class="fas fa-archive text-white text-lg"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-gray-700 text-sm font-medium">Archived</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $pageStats['archived_pages'] ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-xl p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-2 bg-blue-500 rounded-lg">
                            <i class="fas fa-list text-white text-lg"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-blue-700 text-sm font-medium">Total Pages</p>
                            <p class="text-2xl font-bold text-blue-900">{{ $pageStats['total_pages'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pages Table Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <h2 class="text-lg font-semibold text-gray-900">Managed Pages</h2>
                <div class="flex items-center space-x-3">
                    <div class="relative">
                        <input id="search-input" type="text" placeholder="Search pages..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    <select id="status-filter" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="blocked">Blocked</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="construction">Construction</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" id="pages-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <button class="sort-header flex items-center space-x-1 hover:text-gray-700 transition-colors" data-column="page_title">
                                <span>Page Information</span>
                                <div class="flex flex-col">
                                    <i class="fas fa-caret-up text-xs -mb-1 opacity-50"></i>
                                    <i class="fas fa-caret-down text-xs opacity-50"></i>
                                </div>
                            </button>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <button class="sort-header flex items-center space-x-1 hover:text-gray-700 transition-colors" data-column="page_url">
                                <span>URL Path</span>
                                <div class="flex flex-col">
                                    <i class="fas fa-caret-up text-xs -mb-1 opacity-50"></i>
                                    <i class="fas fa-caret-down text-xs opacity-50"></i>
                                </div>
                            </button>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <button class="sort-header flex items-center space-x-1 hover:text-gray-700 transition-colors" data-column="status">
                                <span>Status</span>
                                <div class="flex flex-col">
                                    <i class="fas fa-caret-up text-xs -mb-1 opacity-50"></i>
                                    <i class="fas fa-caret-down text-xs opacity-50"></i>
                                </div>
                            </button>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider max-w-xs">Message</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <button class="sort-header flex items-center space-x-1 hover:text-gray-700 transition-colors" data-column="updated_at">
                                <span>Last Updated</span>
                                <div class="flex flex-col">
                                    <i class="fas fa-caret-up text-xs -mb-1 opacity-50"></i>
                                    <i class="fas fa-caret-down text-xs opacity-50"></i>
                                </div>
                            </button>
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pages as $page)
                    <tr class="page-row hover:bg-gray-50 transition-colors" data-page-id="{{ $page->id }}">
                        <td class="px-6 py-4">
                            <div>
                                <div class="text-sm font-semibold text-gray-900">{{ $page->page_title }}</div>
                                <div class="text-xs text-gray-500 font-mono">{{ $page->route_name }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="inline-flex items-center">
                                <code class="text-sm bg-gray-100 px-3 py-1 rounded-lg border text-gray-700">{{ $page->page_url }}</code>
                                <button onclick="copyToClipboard('{{ $page->page_url }}')" class="ml-2 text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-copy text-xs"></i>
                                </button>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="status-badge inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                @if($page->status === 'active') bg-green-100 text-green-800 border border-green-200
                                @elseif($page->status === 'blocked') bg-red-100 text-red-800 border border-red-200
                                @elseif($page->status === 'maintenance') bg-yellow-100 text-yellow-800 border border-yellow-200
                                @elseif($page->status === 'construction') bg-orange-100 text-orange-800 border border-orange-200
                                @elseif($page->status === 'archived') bg-gray-100 text-gray-800 border border-gray-200
                                @endif">
                                @if($page->status === 'active')
                                    <i class="fas fa-check-circle mr-1.5"></i>
                                @elseif($page->status === 'blocked')
                                    <i class="fas fa-ban mr-1.5"></i>
                                @elseif($page->status === 'maintenance')
                                    <i class="fas fa-tools mr-1.5"></i>
                                @elseif($page->status === 'construction')
                                    <i class="fas fa-hard-hat mr-1.5"></i>
                                @elseif($page->status === 'archived')
                                    <i class="fas fa-archive mr-1.5"></i>
                                @endif
                                {{ $page->status_display }}
                            </span>
                        </td>
                        <td class="px-6 py-4 max-w-xs">
                            <div class="text-sm text-gray-700">
                                @if($page->message)
                                    <div class="truncate" title="{{ $page->message }}">{{ Str::limit($page->message, 40) }}</div>
                                @else
                                    <span class="text-gray-400 italic">Default message</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($page->blockedByUser)
                                <div class="text-sm">
                                    <div class="font-medium text-gray-900">{{ $page->blockedByUser->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $page->blocked_at?->format('M j, Y') }}</div>
                                    <div class="text-xs text-gray-400">{{ $page->blocked_at?->format('g:i A') }}</div>
                                </div>
                            @else
                                <div class="text-center">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-500">
                                        <i class="fas fa-minus mr-1"></i>
                                        Not managed
                                    </span>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="inline-flex items-center space-x-1">
                                <button type="button" onclick="editPage({{ $page->id }}, '{{ addslashes($page->page_title) }}', '{{ $page->route_name }}', '{{ $page->page_url }}', '{{ $page->status }}', '{{ addslashes($page->message ?? '') }}'); return false;" 
                                        class="inline-flex items-center justify-center w-8 h-8 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition-colors" 
                                        title="Edit Page"
                                        data-action="edit"
                                        data-page-id="{{ $page->id }}">
                                    <i class="fas fa-edit text-sm"></i>
                                </button>
                                <button type="button" onclick="togglePage({{ $page->id }}, '{{ addslashes($page->page_title) }}', '{{ $page->status }}'); return false;"
                                        class="inline-flex items-center justify-center w-8 h-8 text-{{ $page->status === 'active' ? 'red' : 'green' }}-600 hover:text-{{ $page->status === 'active' ? 'red' : 'green' }}-800 hover:bg-{{ $page->status === 'active' ? 'red' : 'green' }}-50 rounded-lg transition-colors" 
                                        title="{{ $page->status === 'active' ? 'Block Page' : 'Activate Page' }}"
                                        data-action="toggle"
                                        data-page-id="{{ $page->id }}">
                                    <i class="fas fa-{{ $page->status === 'active' ? 'ban' : 'check' }} text-sm"></i>
                                </button>
                                <button type="button" onclick="deletePage({{ $page->id }}, '{{ addslashes($page->page_title) }}'); return false;"
                                        class="inline-flex items-center justify-center w-8 h-8 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition-colors" 
                                        title="Delete Page"
                                        data-action="delete"
                                        data-page-id="{{ $page->id }}">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-file-alt text-2xl text-gray-400"></i>
                                </div>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No Managed Pages</h3>
                                <p class="text-gray-500 mb-4 max-w-sm">No pages are currently being managed. Add your first page to start controlling access.</p>
                                <a href="{{ route('admin.super-admin.pages.create') }}" 
                                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-plus mr-2"></i>
                                    Add Your First Page
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Enhanced Page Management Modal -->
<div id="page-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
        
        <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-6xl sm:w-full border border-gray-200">
            <div class="bg-white">
                <!-- Header -->
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-blue-500 rounded-lg">
                                <i class="fas fa-layer-group text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Page Management Dashboard</h3>
                                <p class="text-sm text-gray-600">Select pages and apply bulk actions to manage access control</p>
                            </div>
                        </div>
                        <button id="close-modal-btn" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fas fa-times text-gray-500"></i>
                        </button>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                        
                        <!-- Left: Available Pages List -->
                        <div class="lg:col-span-3">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-900">Available Pages</h4>
                                    <p class="text-sm text-gray-600">Select pages to manage (hold Ctrl/Cmd for multiple selection)</p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span id="selection-counter" class="text-sm font-medium text-blue-600">0 selected</span>
                                    <button id="select-all-btn" class="px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition-colors">
                                        Select All
                                    </button>
                                    <button id="clear-all-btn" class="px-3 py-1 text-sm bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition-colors">
                                        Clear All
                                    </button>
                                </div>
                            </div>

                            <!-- Search and Filters -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                                <div class="relative">
                                    <input type="text" id="page-search" placeholder="Search pages..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                                <select id="status-filter" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">All Status</option>
                                    <option value="active">Active</option>
                                    <option value="blocked">Blocked</option>
                                    <option value="maintenance">Maintenance</option>
                                    <option value="construction">Construction</option>
                                    <option value="archived">Archived</option>
                                </select>
                                <select id="managed-filter" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">All Pages</option>
                                    <option value="1">Managed Only</option>
                                    <option value="0">Unmanaged Only</option>
                                </select>
                            </div>

                            <!-- Pages Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 max-h-96 overflow-y-auto" id="available-pages-grid">
                                <div id="loading-pages" class="col-span-full text-center py-8">
                                    <i class="fas fa-spinner fa-spin text-2xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-500">Loading pages...</p>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Action Panel -->
                        <div class="border-l border-gray-200 pl-6">
                            <!-- Batch Actions Panel -->
                            <div id="batch-action-panel" class="hidden">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">Batch Actions</h4>
                                
                                <!-- Selected Pages Counter -->
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                                    <div class="flex items-center space-x-3">
                                        <div class="p-2 bg-blue-100 rounded-lg">
                                            <i class="fas fa-layer-group text-blue-600"></i>
                                        </div>
                                        <div>
                                            <p id="selected-count" class="font-semibold text-blue-900">0 pages selected</p>
                                            <p class="text-sm text-blue-600">Choose an action to apply to all selected pages</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="space-y-3 mb-6">
                                    <button class="batch-action-btn w-full flex items-center space-x-3 p-3 border-2 border-green-200 rounded-lg hover:border-green-300 hover:bg-green-50 transition-colors" data-action="activate">
                                        <div class="p-2 bg-green-100 rounded-lg">
                                            <i class="fas fa-check-circle text-green-600"></i>
                                        </div>
                                        <div class="text-left">
                                            <p class="font-medium text-green-900">Activate All</p>
                                            <p class="text-sm text-green-600">Set all pages to active status</p>
                                        </div>
                                    </button>

                                    <button class="batch-action-btn w-full flex items-center space-x-3 p-3 border-2 border-red-200 rounded-lg hover:border-red-300 hover:bg-red-50 transition-colors" data-action="block">
                                        <div class="p-2 bg-red-100 rounded-lg">
                                            <i class="fas fa-ban text-red-600"></i>
                                        </div>
                                        <div class="text-left">
                                            <p class="font-medium text-red-900">Block All</p>
                                            <p class="text-sm text-red-600">Block access to all pages</p>
                                        </div>
                                    </button>

                                    <button class="batch-action-btn w-full flex items-center space-x-3 p-3 border-2 border-yellow-200 rounded-lg hover:border-yellow-300 hover:bg-yellow-50 transition-colors" data-action="maintenance">
                                        <div class="p-2 bg-yellow-100 rounded-lg">
                                            <i class="fas fa-tools text-yellow-600"></i>
                                        </div>
                                        <div class="text-left">
                                            <p class="font-medium text-yellow-900">Maintenance</p>
                                            <p class="text-sm text-yellow-600">Set maintenance mode</p>
                                        </div>
                                    </button>

                                    <button class="batch-action-btn w-full flex items-center space-x-3 p-3 border-2 border-orange-200 rounded-lg hover:border-orange-300 hover:bg-orange-50 transition-colors" data-action="construction">
                                        <div class="p-2 bg-orange-100 rounded-lg">
                                            <i class="fas fa-hard-hat text-orange-600"></i>
                                        </div>
                                        <div class="text-left">
                                            <p class="font-medium text-orange-900">Construction</p>
                                            <p class="text-sm text-orange-600">Set construction mode</p>
                                        </div>
                                    </button>

                                    <button class="batch-action-btn w-full flex items-center space-x-3 p-3 border-2 border-gray-200 rounded-lg hover:border-gray-300 hover:bg-gray-50 transition-colors" data-action="archive">
                                        <div class="p-2 bg-gray-100 rounded-lg">
                                            <i class="fas fa-archive text-gray-600"></i>
                                        </div>
                                        <div class="text-left">
                                            <p class="font-medium text-gray-900">Archive All</p>
                                            <p class="text-sm text-gray-600">Archive all pages</p>
                                        </div>
                                    </button>
                                </div>

                                <!-- Notes -->
                                <div class="mb-6">
                                    <label for="batch-notes" class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                                    <textarea id="batch-notes" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Add notes for this action..."></textarea>
                                </div>

                                <!-- Submit Button -->
                                <button id="apply-batch-action-btn" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors" disabled>
                                    <i class="fas fa-check mr-2"></i>
                                    Apply to Selected Pages
                                </button>
                            </div>

                            <!-- No Selection State -->
                            <div id="no-selection" class="text-center py-12">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-mouse-pointer text-2xl text-gray-400"></i>
                                </div>
                                <h4 class="text-lg font-medium text-gray-900 mb-2">Select Pages</h4>
                                <p class="text-gray-500">Choose one or more pages from the list to manage their access control</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Page Modal -->
<div id="edit-page-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-screen overflow-y-auto">
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-900">Edit Page</h2>
                    <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>
            
            <!-- Modal Body -->
            <div class="px-6 py-4">
                <form id="edit-page-form">
                    <input type="hidden" id="edit-page-id" name="page_id">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Page Title -->
                        <div>
                            <label for="edit-page-title" class="block text-sm font-medium text-gray-700 mb-2">
                                Page Title <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="edit-page-title" 
                                   name="page_title" 
                                   required
                                   placeholder="e.g., Home Page, About Us"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <div class="edit-error-message hidden mt-1 text-sm text-red-600"></div>
                        </div>

                        <!-- Route Name -->
                        <div>
                            <label for="edit-route-name" class="block text-sm font-medium text-gray-700 mb-2">
                                Route Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="edit-route-name" 
                                   name="route_name" 
                                   required
                                   placeholder="e.g., home, about, contact"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <div class="edit-error-message hidden mt-1 text-sm text-red-600"></div>
                        </div>

                        <!-- Page URL -->
                        <div>
                            <label for="edit-page-url" class="block text-sm font-medium text-gray-700 mb-2">
                                Page URL <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="edit-page-url" 
                                   name="page_url" 
                                   required
                                   placeholder="e.g., /, /about, /contact"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <div class="edit-error-message hidden mt-1 text-sm text-red-600"></div>
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="edit-status" class="block text-sm font-medium text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select id="edit-status" 
                                    name="status" 
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Status</option>
                                <option value="active">Active</option>
                                <option value="blocked">Blocked</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="construction">Construction</option>
                                <option value="archived">Archived</option>
                            </select>
                            <div class="edit-error-message hidden mt-1 text-sm text-red-600"></div>
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="mt-6">
                        <label for="edit-message" class="block text-sm font-medium text-gray-700 mb-2">
                            Message (Optional)
                        </label>
                        <textarea id="edit-message" 
                                  name="message" 
                                  rows="3"
                                  placeholder="Optional message to display when page is restricted"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        <div class="edit-error-message hidden mt-1 text-sm text-red-600"></div>
                    </div>
                </form>
            </div>
            
            <!-- Modal Footer -->
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-4">
                <button onclick="closeEditModal()" 
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Cancel
                </button>
                <button onclick="savePageEdit()" 
                        id="save-edit-btn"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    <span class="save-text">Save Changes</span>
                    <div class="save-loading hidden">
                        <i class="fas fa-spinner fa-spin mr-2"></i>
                        Saving...
                    </div>
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('head')
<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Simple JavaScript - No complex functions -->
<script>
console.log('🚀 Page Management JavaScript Loading...');

// Simple global variables
window.CSRF_TOKEN = '{{ csrf_token() }}';
window.BASE_URL = '{{ url('/admin/super-admin/pages') }}';

// Simple toast function (following media page pattern)
function showToast(message, type = 'info') {
    console.log('📢 Toast:', message, type);
    
    // Remove existing toast
    const existingToast = document.querySelector('.page-toast');
    if (existingToast) {
        existingToast.remove();
    }
    
    const toast = document.createElement('div');
    toast.className = `page-toast fixed bottom-4 right-4 px-4 py-3 rounded-lg text-white z-50 transform transition-all duration-300 ${
        type === 'success' ? 'bg-green-500' : 
        type === 'error' ? 'bg-red-500' : 
        type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500'
    }`;
    toast.innerHTML = `
        <div class="flex items-center space-x-2">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    // Show and auto-hide
    setTimeout(() => {
        toast.style.transform = 'translateX(0)';
        toast.style.opacity = '1';
    }, 100);
    
    setTimeout(() => {
        if (toast.parentNode) {
            toast.style.transform = 'translateX(100%)';
            toast.style.opacity = '0';
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 300);
        }
    }, 4000);
}

// Simple edit page function - shows edit instructions
function editPageAction(pageId, pageTitle, routeName, pageUrl, status) {
    console.log('✏️ Edit Page Called - ID:', pageId, 'Title:', pageTitle);
    
    if (!pageId) {
        alert('Page ID tidak sah');
        return false;
    }
    
    // Create edit instructions content
    const instructions = `
        <div class="mb-4">
            <h4 class="text-lg font-semibold text-gray-900 mb-2">Edit Page: ${pageTitle}</h4>
            <p class="text-gray-600 mb-4">Maklumat halaman dan panduan untuk mengedit:</p>
        </div>
        <div class="space-y-4 text-sm">
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="font-semibold text-gray-700">Page ID:</label>
                        <p class="text-gray-900">${pageId}</p>
                    </div>
                    <div>
                        <label class="font-semibold text-gray-700">Status:</label>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${
                            status === 'active' ? 'bg-green-100 text-green-800' : 
                            status === 'blocked' ? 'bg-red-100 text-red-800' : 
                            'bg-gray-100 text-gray-800'
                        }">${status.toUpperCase()}</span>
                    </div>
                    <div>
                        <label class="font-semibold text-gray-700">Route Name:</label>
                        <p class="text-gray-900 font-mono text-xs">${routeName || 'N/A'}</p>
                    </div>
                    <div>
                        <label class="font-semibold text-gray-700">URL Path:</label>
                        <p class="text-gray-900 font-mono text-xs">${pageUrl}</p>
                    </div>
                </div>
            </div>
            
            <div class="border-l-4 border-blue-500 bg-blue-50 p-4">
                <div class="flex">
                    <div class="ml-3">
                        <h3 class="text-sm font-semibold text-blue-800">Panduan Edit Page:</h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <ul class="list-disc list-inside space-y-1">
                                <li>Gunakan <strong>Activate/Block button</strong> (hijau/merah) untuk tukar status</li>
                                <li>Gunakan <strong>Delete button</strong> (merah) untuk buang dari pengurusan</li>
                                <li>Untuk edit kandungan sebenar, navigate ke: <code class="bg-blue-100 px-2 py-1 rounded text-xs">${pageUrl}</code></li>
                                <li>Atau hubungi developer untuk edit view/controller file</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                <div class="flex items-start space-x-2">
                    <i class="fas fa-lightbulb text-yellow-600 mt-0.5"></i>
                    <div>
                        <p class="text-yellow-800 text-sm"><strong>Tips:</strong></p>
                        <p class="text-yellow-700 text-sm">Setiap halaman mempunyai button tersendiri untuk tindakan pantas. Edit button ini hanya untuk maklumat dan panduan sahaja.</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    showModal('Edit Page Information', instructions);
    showToast('Showing edit information for ' + pageTitle, 'info');
    
    return false;
}

// Simple toggle page function (following media page pattern)
function togglePageAction(pageId, pageTitle, currentStatus) {
    console.log('🔄 Toggle Page Called - ID:', pageId, 'Title:', pageTitle, 'Status:', currentStatus);
    
    if (!pageId) {
        alert('Page ID tidak sah');
        return false;
    }
    
    const newStatus = currentStatus === 'active' ? 'blocked' : 'active';
    const actionText = newStatus === 'active' ? 'activate' : 'block';
    
    // Confirmation
    if (!confirm(`Anda pasti mahu ${actionText} halaman "${pageTitle}"?`)) {
        return false;
    }
    
    console.log('✅ User confirmed toggle action');
    
    // Show loading indicator
    const button = document.querySelector('[data-page-id="' + pageId + '"][data-action="toggle"]');
    if (button) {
        button.innerHTML = '<div class="w-3 h-3 border border-current border-t-transparent rounded-full animate-spin"></div>';
        button.disabled = true;
    }
    
    // Make request
    fetch('{{ route("admin.super-admin.pages.toggle-status") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': window.CSRF_TOKEN,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin',
        body: JSON.stringify({ id: pageId })
    })
    .then(function(response) {
        console.log('📡 Response Status:', response.status);
        
        if (response.status === 419) {
            alert('CSRF Token expired - Sila refresh halaman');
            location.reload();
            return Promise.reject('CSRF Error');
        }
        
        if (!response.ok) {
            throw new Error('HTTP Error: ' + response.status);
        }
        
        return response.json();
    })
    .then(function(data) {
        console.log('✅ Toggle Success:', data);
        
        if (data.success) {
            showToast(data.message || `Page "${pageTitle}" ${actionText}d successfully`, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            throw new Error(data.message || 'Failed to toggle page status');
        }
    })
    .catch(function(error) {
        console.error('❌ Toggle Error:', error);
        showToast('Error: ' + error.message, 'error');
        
        // Restore button
        if (button) {
            button.innerHTML = `<i class="fas fa-${currentStatus === 'active' ? 'ban' : 'check'} text-sm"></i>`;
            button.disabled = false;
        }
    });
    
    return false;
}

// Simple delete page function (following media page pattern)


// Simple modal function (following media page pattern)
function showModal(title, content) {
    console.log('📋 Showing Modal:', title);
    
    // Remove existing modal
    const existingModal = document.getElementById('info-modal');
    if (existingModal) {
        existingModal.remove();
    }
    
    const modalHtml = `
        <div id="info-modal" class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="document.getElementById('info-modal').remove()"></div>
                
                <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-gray-200">
                    <div class="bg-white">
                        <!-- Header -->
                        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
                            <div class="flex items-center justify-between">
                                <h3 class="text-xl font-bold text-gray-900">${title}</h3>
                                <button onclick="document.getElementById('info-modal').remove()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                                    <i class="fas fa-times text-gray-500"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            ${content}
                        </div>

                        <!-- Footer -->
                        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                            <button onclick="document.getElementById('info-modal').remove()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                                Faham
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', modalHtml);
}

// Simple delete function that WILL work (following media pattern exactly)
function deletePage(pageId, pageTitle) {
    console.log('🗑️ Simple Delete Called - ID:', pageId, 'Title:', pageTitle);
    
    // Basic validation
    if (!pageId) {
        alert('Page ID tidak sah');
        return false;
    }
    
    // Confirmation
    if (!confirm('Anda pasti mahu memadam halaman "' + pageTitle + '"?\n\nTindakan ini tidak boleh dibuat asal.')) {
        return false;
    }
    
    console.log('✅ User confirmed deletion');
    
    // Construct URL properly
    const deleteUrl = '{{ url('/admin/super-admin/pages') }}' + '/' + pageId;
    console.log('🔗 Delete URL:', deleteUrl);
    console.log('🔑 CSRF Token:', window.CSRF_TOKEN);
    
    // Show loading indicator
    const button = document.querySelector('[data-page-id="' + pageId + '"][data-action="delete"]');
    if (button) {
        button.innerHTML = '<div class="w-3 h-3 border border-white border-t-transparent rounded-full animate-spin"></div>';
        button.disabled = true;
    }
    
    // Make DELETE request with improved error handling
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
    .then(async function(response) {
        console.log('📡 Response Status:', response.status);
        console.log('📡 Response OK:', response.ok);
        
        // Handle different status codes
        if (response.status === 419) {
            alert('CSRF Token expired - Sila refresh halaman');
            location.reload();
            throw new Error('CSRF Error');
        }
        
        if (response.status === 403) {
            alert('Tiada kebenaran untuk memadam halaman ini');
            throw new Error('Permission Error');
        }
        
        if (response.status === 404) {
            alert('Halaman tidak dijumpai atau sudah dipadam');
            location.reload();
            throw new Error('Not Found Error');
        }
        
        // Try to parse JSON response regardless of status
        let data;
        try {
            const text = await response.text();
            console.log('📡 Raw Response:', text);
            
            if (text.trim()) {
                data = JSON.parse(text);
            } else {
                data = { success: response.ok, message: 'Empty response' };
            }
        } catch (parseError) {
            console.error('JSON Parse Error:', parseError);
            // If JSON parsing fails but response is OK, assume success
            data = { 
                success: response.ok, 
                message: response.ok ? 'Page deleted successfully' : 'Server error occurred'
            };
        }
        
        console.log('📦 Parsed Data:', data);
        
        // If response is not OK but we have error data, throw with the message
        if (!response.ok) {
            throw new Error(data.message || `HTTP Error: ${response.status} ${response.statusText}`);
        }
        
        return data;
    })
    .then(function(data) {
        console.log('✅ Delete Success:', data);
        
        // Check for success in response data
        if (data && (data.success === true || data.success === undefined)) {
            // Remove the page row from DOM immediately
            const pageRow = document.querySelector('[data-page-id="' + pageId + '"]');
            if (pageRow) {
                pageRow.style.opacity = '0.5';
                pageRow.style.pointerEvents = 'none';
                setTimeout(function() {
                    pageRow.remove();
                }, 300);
            }
            
            // Show success message
            alert(data.message || 'Halaman berjaya dipadam!');
            
            // Reload page after short delay to ensure consistency
            setTimeout(function() {
                location.reload();
            }, 1000);
        } else {
            throw new Error(data.message || 'Delete operation failed');
        }
    })
    .catch(function(error) {
        console.error('❌ Delete Error:', error);
        
        // Reset button state
        if (button) {
            button.innerHTML = '<i class="fas fa-trash text-sm"></i>';
            button.disabled = false;
        }
        
        // Show user-friendly error (skip known handled errors)
        if (!['CSRF Error', 'Permission Error', 'Not Found Error'].includes(error.message)) {
            alert('Ralat memadam halaman: ' + error.message);
        }
    });
    
    return false;
}

// Simple toggle function (following media pattern)
function togglePage(pageId, pageTitle, currentStatus) {
    console.log('🔄 Toggle Called - ID:', pageId, 'Title:', pageTitle, 'Status:', currentStatus);
    
    if (!pageId) {
        alert('Page ID tidak sah');
        return;
    }
    
    const newStatus = currentStatus === 'active' ? 'blocked' : 'active';
    const action = newStatus === 'active' ? 'mengaktifkan' : 'menyekat';
    
    if (!confirm('Anda pasti mahu ' + action + ' halaman "' + pageTitle + '"?')) {
        return;
    }
    
    console.log('✅ User confirmed toggle to:', newStatus);
    
    const toggleUrl = window.BASE_URL + '/toggle-status';
    console.log('🔗 Toggle URL:', toggleUrl);
    
    // Show loading indicator
    const button = document.querySelector('[data-page-id="' + pageId + '"][data-action="toggle"]');
    if (button) {
        button.innerHTML = '<div class="w-3 h-3 border border-gray-400 border-t-transparent rounded-full animate-spin"></div>';
        button.disabled = true;
    }
    
    fetch(toggleUrl, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': window.CSRF_TOKEN,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            id: pageId
        }),
        credentials: 'same-origin'
    })
    .then(function(response) {
        console.log('📡 Toggle Response Status:', response.status);
        
        if (response.status === 419) {
            alert('CSRF Token expired - Sila refresh halaman');
            location.reload();
            return Promise.reject('CSRF Error');
        }
        
        if (response.status === 403) {
            alert('Tiada kebenaran untuk mengubah halaman ini');
            return Promise.reject('Permission Error');
        }
        
        if (response.status === 404) {
            alert('Halaman tidak dijumpai');
            location.reload();
            return Promise.reject('Not Found Error');
        }
        
        if (!response.ok) {
            throw new Error('HTTP Error: ' + response.status + ' ' + response.statusText);
        }
        
        const contentType = response.headers.get('content-type');
        if (contentType && contentType.includes('application/json')) {
            return response.json();
        } else {
            return response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    return { success: true, message: 'Page status updated successfully' };
                }
            });
        }
    })
    .then(function(data) {
        console.log('📦 Toggle Response Data:', data);
        
        if (data && (data.success || data.message)) {
            alert('Status halaman berjaya diubah ke ' + newStatus + '!');
            
            setTimeout(function() {
                location.reload();
            }, 1000);
        } else {
            throw new Error(data.message || 'Unexpected response format');
        }
    })
    .catch(function(error) {
        console.error('❌ Toggle Fetch Error:', error);
        
        if (button) {
            button.innerHTML = '<i class="fas fa-' + (currentStatus === 'active' ? 'ban' : 'check') + ' text-sm"></i>';
            button.disabled = false;
        }
        
        if (error.message && error.message !== 'CSRF Error' && error.message !== 'Permission Error' && error.message !== 'Not Found Error') {
            alert('Ralat mengubah status halaman: ' + error.message);
        }
    });
}

// Edit page functionality
function editPage(pageId, pageTitle, routeName, pageUrl, status, message) {
    console.log('✏️ Edit Called - ID:', pageId, 'Title:', pageTitle);
    if (!pageId) {
        alert('Page ID tidak sah');
        return;
    }
    
    // Populate the edit modal with current data
    document.getElementById('edit-page-id').value = pageId;
    document.getElementById('edit-page-title').value = pageTitle || '';
    document.getElementById('edit-route-name').value = routeName || '';
    document.getElementById('edit-page-url').value = pageUrl || '';
    document.getElementById('edit-status').value = status || '';
    document.getElementById('edit-message').value = message || '';
    
    // Clear any previous error messages
    clearEditErrors();
    
    // Show the modal
    document.getElementById('edit-page-modal').classList.remove('hidden');
    console.log('✅ Edit modal opened for page:', pageTitle);
}

function closeEditModal() {
    document.getElementById('edit-page-modal').classList.add('hidden');
    clearEditErrors();
    console.log('🚪 Edit modal closed');
}

function clearEditErrors() {
    const errorMessages = document.querySelectorAll('#edit-page-modal .edit-error-message');
    errorMessages.forEach(error => {
        error.classList.add('hidden');
        error.textContent = '';
    });
    
    // Remove error styling from inputs
    const inputs = document.querySelectorAll('#edit-page-modal input, #edit-page-modal select, #edit-page-modal textarea');
    inputs.forEach(input => {
        input.classList.remove('border-red-500');
    });
}

function showEditErrors(errors) {
    clearEditErrors();
    
    Object.keys(errors).forEach(field => {
        const input = document.querySelector(`#edit-${field.replace('_', '-')}`);
        const errorDiv = input ? input.nextElementSibling : null;
        
        if (input && errorDiv && errorDiv.classList.contains('edit-error-message')) {
            input.classList.add('border-red-500');
            errorDiv.classList.remove('hidden');
            errorDiv.textContent = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
        }
    });
}

function savePageEdit() {
    const pageId = document.getElementById('edit-page-id').value;
    const form = document.getElementById('edit-page-form');
    const saveBtn = document.getElementById('save-edit-btn');
    const saveText = saveBtn.querySelector('.save-text');
    const saveLoading = saveBtn.querySelector('.save-loading');
    
    if (!pageId) {
        alert('Page ID tidak sah');
        return;
    }
    
    console.log('💾 Saving page edit for ID:', pageId);
    
    // Show loading state
    saveText.classList.add('hidden');
    saveLoading.classList.remove('hidden');
    saveBtn.disabled = true;
    
    // Prepare form data
    const formData = {
        page_title: document.getElementById('edit-page-title').value.trim(),
        route_name: document.getElementById('edit-route-name').value.trim(),
        page_url: document.getElementById('edit-page-url').value.trim(),
        status: document.getElementById('edit-status').value,
        message: document.getElementById('edit-message').value.trim()
    };
    
    console.log('📦 Form data:', formData);
    
    const updateUrl = window.BASE_URL + '/' + pageId;
    console.log('🔗 Update URL:', updateUrl);
    
    fetch(updateUrl, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': window.CSRF_TOKEN,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(formData),
        credentials: 'same-origin'
    })
    .then(function(response) {
        console.log('📡 Edit Response Status:', response.status);
        
        if (response.status === 419) {
            alert('CSRF Token expired - Sila refresh halaman');
            location.reload();
            throw new Error('CSRF Error');
        }
        
        if (response.status === 403) {
            alert('Tiada kebenaran untuk mengubah halaman ini');
            throw new Error('Permission Error');
        }
        
        if (response.status === 422) {
            return response.json().then(data => {
                console.log('❌ Validation errors:', data.errors);
                showEditErrors(data.errors || {});
                throw new Error('Validation failed');
            });
        }
        
        if (!response.ok) {
            throw new Error('HTTP Error: ' + response.status + ' ' + response.statusText);
        }
        
        return response.json();
    })
    .then(function(data) {
        console.log('✅ Edit Success:', data);
        
        if (data.success) {
            alert('Page updated successfully: ' + data.message);
            closeEditModal();
            
            // Reload page to show updated data
            setTimeout(function() {
                location.reload();
            }, 1000);
        } else {
            throw new Error(data.message || 'Update failed');
        }
    })
    .catch(function(error) {
        console.error('❌ Edit Error:', error);
        
        if (error.message !== 'CSRF Error' && error.message !== 'Permission Error' && error.message !== 'Validation failed') {
            alert('Ralat mengubah halaman: ' + error.message);
        }
    })
    .finally(function() {
        // Reset button state
        saveText.classList.remove('hidden');
        saveLoading.classList.add('hidden');
        saveBtn.disabled = false;
    });
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('edit-page-modal');
    if (modal && event.target === modal) {
        closeEditModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modal = document.getElementById('edit-page-modal');
        if (modal && !modal.classList.contains('hidden')) {
            closeEditModal();
        }
    }
});

// Simple copy function
function copyToClipboard(text) {
    console.log('📋 Copy to clipboard:', text);
    
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(function() {
            alert('URL disalin ke clipboard!');
        }).catch(function(err) {
            console.error('Could not copy text: ', err);
            alert('Ralat menyalin URL');
        });
    } else {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        try {
            document.execCommand('copy');
            alert('URL disalin ke clipboard!');
        } catch (err) {
            console.error('Fallback: Oops, unable to copy', err);
            alert('Ralat menyalin URL');
        }
        document.body.removeChild(textArea);
    }
}

// Table sorting functionality
let currentSortColumn = '';
let currentSortDirection = 'asc';

function initializeTableSorting() {
    console.log('🔄 Initializing table sorting...');
    
    const sortHeaders = document.querySelectorAll('.sort-header');
    console.log('🔍 Found sort headers:', sortHeaders.length);
    
    sortHeaders.forEach(header => {
        header.addEventListener('click', function() {
            const column = this.getAttribute('data-column');
            console.log('🔄 Sorting by column:', column);
            
            // Toggle sort direction
            if (currentSortColumn === column) {
                currentSortDirection = currentSortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                currentSortColumn = column;
                currentSortDirection = 'asc';
            }
            
            sortTable(column, currentSortDirection);
            updateSortIndicators(column, currentSortDirection);
        });
    });
}

function sortTable(column, direction) {
    const tbody = document.querySelector('#pages-table tbody');
    if (!tbody) return;
    
    const rows = Array.from(tbody.querySelectorAll('.page-row'));
    console.log('📊 Sorting', rows.length, 'rows by', column, direction);
    
    rows.sort((a, b) => {
        let aValue = getSortValue(a, column);
        let bValue = getSortValue(b, column);
        
        // Handle different data types
        if (column === 'updated_at') {
            aValue = new Date(aValue || 0).getTime();
            bValue = new Date(bValue || 0).getTime();
        } else {
            aValue = aValue.toString().toLowerCase();
            bValue = bValue.toString().toLowerCase();
        }
        
        let comparison = 0;
        if (aValue > bValue) comparison = 1;
        else if (aValue < bValue) comparison = -1;
        
        return direction === 'asc' ? comparison : -comparison;
    });
    
    // Clear and re-append sorted rows
    tbody.innerHTML = '';
    rows.forEach(row => tbody.appendChild(row));
    
    console.log('✅ Table sorted successfully');
}

function getSortValue(row, column) {
    switch (column) {
        case 'page_title':
            const titleElement = row.querySelector('.text-sm.font-semibold');
            return titleElement ? titleElement.textContent.trim() : '';
            
        case 'page_url':
            const urlElement = row.querySelector('code');
            return urlElement ? urlElement.textContent.trim() : '';
            
        case 'status':
            const statusElement = row.querySelector('.status-badge');
            return statusElement ? statusElement.textContent.trim() : '';
            
        case 'updated_at':
            const dateElement = row.querySelector('td:nth-child(5) .text-xs.text-gray-500');
            return dateElement ? dateElement.textContent.trim() : row.querySelector('td:nth-child(5)').textContent.trim();
            
        default:
            return '';
    }
}

function updateSortIndicators(activeColumn, direction) {
    // Reset all indicators
    document.querySelectorAll('.sort-header').forEach(header => {
        const upCaret = header.querySelector('.fa-caret-up');
        const downCaret = header.querySelector('.fa-caret-down');
        
        if (upCaret) upCaret.className = 'fas fa-caret-up text-xs -mb-1 opacity-50';
        if (downCaret) downCaret.className = 'fas fa-caret-down text-xs opacity-50';
    });
    
    // Highlight active column indicator
    const activeHeader = document.querySelector(`[data-column="${activeColumn}"]`);
    if (activeHeader) {
        const upCaret = activeHeader.querySelector('.fa-caret-up');
        const downCaret = activeHeader.querySelector('.fa-caret-down');
        
        if (direction === 'asc' && upCaret) {
            upCaret.className = 'fas fa-caret-up text-xs -mb-1 opacity-100 text-blue-600';
        } else if (direction === 'desc' && downCaret) {
            downCaret.className = 'fas fa-caret-down text-xs opacity-100 text-blue-600';
        }
    }
}

// Status filtering functionality
function initializeStatusFilter() {
    console.log('🔄 Initializing status filter...');
    
    const statusFilter = document.getElementById('status-filter');
    if (!statusFilter) {
        console.warn('❌ Status filter element not found');
        return;
    }
    
    console.log('✅ Status filter found');
    
    statusFilter.addEventListener('change', function() {
        const selectedStatus = this.value.toLowerCase();
        console.log('🔍 Filtering by status:', selectedStatus || 'All');
        
        applyFilters();
    });
}

function filterTableByStatus(filterStatus) {
    const tbody = document.querySelector('#pages-table tbody');
    if (!tbody) return;
    
    const rows = tbody.querySelectorAll('.page-row');
    let visibleCount = 0;
    let hiddenCount = 0;
    
    console.log('📊 Filtering', rows.length, 'rows by status:', filterStatus || 'All');
    
    rows.forEach(row => {
        const statusElement = row.querySelector('.status-badge');
        if (!statusElement) {
            row.style.display = '';
            visibleCount++;
            return;
        }
        
        const rowStatus = getStatusFromBadge(statusElement);
        
        if (!filterStatus || rowStatus === filterStatus) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
            hiddenCount++;
        }
    });
    
    console.log('✅ Filter applied - Visible:', visibleCount, 'Hidden:', hiddenCount);
    
    // Show/hide empty state if needed
    showEmptyStateIfNeeded(visibleCount);
}

function getStatusFromBadge(statusElement) {
    const text = statusElement.textContent.trim().toLowerCase();
    
    // Map display text to status values
    if (text.includes('active')) return 'active';
    if (text.includes('blocked')) return 'blocked';
    if (text.includes('maintenance')) return 'maintenance';
    if (text.includes('construction')) return 'construction';
    if (text.includes('archived')) return 'archived';
    
    return '';
}

function showEmptyStateIfNeeded(visibleCount) {
    const tbody = document.querySelector('#pages-table tbody');
    let emptyRow = tbody.querySelector('.empty-state-row');
    
    if (visibleCount === 0) {
        // Create empty state if it doesn't exist
        if (!emptyRow) {
            emptyRow = document.createElement('tr');
            emptyRow.className = 'empty-state-row';
            emptyRow.innerHTML = `
                <td colspan="6" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center justify-center space-y-3">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-search text-2xl text-gray-400"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900">No Pages Found</h3>
                        <p class="text-gray-500">No pages match the selected status filter.</p>
                        <button onclick="resetStatusFilter()" class="text-blue-600 hover:text-blue-800 font-medium">
                            <i class="fas fa-undo mr-1"></i>
                            Clear Filter
                        </button>
                    </div>
                </td>
            `;
            tbody.appendChild(emptyRow);
        }
        emptyRow.style.display = '';
    } else {
        // Hide empty state if it exists
        if (emptyRow) {
            emptyRow.style.display = 'none';
        }
    }
}

function resetStatusFilter() {
    const statusFilter = document.getElementById('status-filter');
    if (statusFilter) {
        statusFilter.value = '';
        applyFilters();
    }
}

// Search functionality
function initializeSearchFilter() {
    console.log('🔄 Initializing search filter...');
    
    const searchInput = document.getElementById('search-input');
    if (!searchInput) {
        console.warn('❌ Search input element not found');
        return;
    }
    
    console.log('✅ Search input found');
    
    // Add debounced search to avoid filtering on every keystroke
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            const searchTerm = this.value.toLowerCase().trim();
            console.log('🔍 Searching for:', searchTerm || 'All');
            applyFilters();
        }, 300); // 300ms delay
    });
}

// Combined filtering function
function applyFilters() {
    const searchTerm = document.getElementById('search-input')?.value.toLowerCase().trim() || '';
    const filterStatus = document.getElementById('status-filter')?.value.toLowerCase() || '';
    
    console.log('🔍 Applying filters - Search:', searchTerm || 'All', 'Status:', filterStatus || 'All');
    
    const tbody = document.querySelector('#pages-table tbody');
    if (!tbody) return;
    
    const rows = tbody.querySelectorAll('.page-row');
    let visibleCount = 0;
    let hiddenCount = 0;
    
    rows.forEach(row => {
        const statusElement = row.querySelector('.status-badge');
        const titleElement = row.querySelector('.text-sm.font-semibold');
        const urlElement = row.querySelector('code');
        const routeElement = row.querySelector('.text-xs.text-gray-500.font-mono');
        
        // Get values for filtering
        const rowStatus = statusElement ? getStatusFromBadge(statusElement) : '';
        const title = titleElement ? titleElement.textContent.toLowerCase() : '';
        const url = urlElement ? urlElement.textContent.toLowerCase() : '';
        const route = routeElement ? routeElement.textContent.toLowerCase() : '';
        
        // Check status filter
        const statusMatch = !filterStatus || rowStatus === filterStatus;
        
        // Check search filter
        const searchMatch = !searchTerm || 
            title.includes(searchTerm) || 
            url.includes(searchTerm) || 
            route.includes(searchTerm);
        
        if (statusMatch && searchMatch) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
            hiddenCount++;
        }
    });
    
    console.log('✅ Filters applied - Visible:', visibleCount, 'Hidden:', hiddenCount);
    
    // Show/hide empty state if needed
    showEmptyStateIfNeeded(visibleCount, searchTerm, filterStatus);
}

// Updated empty state function to handle both search and filter
function showEmptyStateIfNeeded(visibleCount, searchTerm, filterStatus) {
    const tbody = document.querySelector('#pages-table tbody');
    let emptyRow = tbody.querySelector('.empty-state-row');
    
    if (visibleCount === 0) {
        // Create empty state if it doesn't exist
        if (!emptyRow) {
            emptyRow = document.createElement('tr');
            emptyRow.className = 'empty-state-row';
            tbody.appendChild(emptyRow);
        }
        
        let emptyMessage = 'No pages found';
        let emptyDescription = 'No pages match your current filters.';
        
        if (searchTerm && filterStatus) {
            emptyMessage = 'No matching pages';
            emptyDescription = `No pages match "${searchTerm}" with status "${filterStatus}".`;
        } else if (searchTerm) {
            emptyMessage = 'No search results';
            emptyDescription = `No pages found for "${searchTerm}".`;
        } else if (filterStatus) {
            emptyMessage = 'No pages found';
            emptyDescription = `No pages with status "${filterStatus}".`;
        }
        
        emptyRow.innerHTML = `
            <td colspan="6" class="px-6 py-12 text-center">
                <div class="flex flex-col items-center justify-center space-y-3">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-search text-2xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">${emptyMessage}</h3>
                    <p class="text-gray-500">${emptyDescription}</p>
                    <button onclick="clearAllFilters()" class="text-blue-600 hover:text-blue-800 font-medium">
                        <i class="fas fa-undo mr-1"></i>
                        Clear All Filters
                    </button>
                </div>
            </td>
        `;
        emptyRow.style.display = '';
    } else {
        // Hide empty state if it exists
        if (emptyRow) {
            emptyRow.style.display = 'none';
        }
    }
}

function clearAllFilters() {
    const searchInput = document.getElementById('search-input');
    const statusFilter = document.getElementById('status-filter');
    
    if (searchInput) searchInput.value = '';
    if (statusFilter) statusFilter.value = '';
    
    applyFilters();
}

// Page load event
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ DOM Ready');
    console.log('🔍 Found delete buttons:', document.querySelectorAll('[data-action="delete"]').length);
    console.log('🔍 Found toggle buttons:', document.querySelectorAll('[data-action="toggle"]').length);
    console.log('🔍 Found edit buttons:', document.querySelectorAll('[data-action="edit"]').length);
    
    // Initialize table sorting
    initializeTableSorting();
    
    // Initialize status filtering
    initializeStatusFilter();
    
    // Initialize search filtering
    initializeSearchFilter();
    
    // Auto-hide success/error messages after 5 seconds
    const successMessage = document.querySelector('.bg-green-100');
    const errorMessage = document.querySelector('.bg-red-100');
    
    if (successMessage) {
        setTimeout(function() {
            successMessage.style.transition = 'opacity 0.5s ease-out';
            successMessage.style.opacity = '0';
            setTimeout(function() {
                successMessage.remove();
            }, 500);
        }, 5000);
    }
    
    if (errorMessage) {
        setTimeout(function() {
            errorMessage.style.transition = 'opacity 0.5s ease-out';
            errorMessage.style.opacity = '0';
            setTimeout(function() {
                errorMessage.remove();
            }, 500);
        }, 8000); // Keep error messages longer
    }
});
</script>
@endsection

@section('scripts')
