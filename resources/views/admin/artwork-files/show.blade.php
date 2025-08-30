@extends('layouts.admin')

@section('title', 'Artwork File Details')

@section('content')
<div class="flex-1 space-y-6 p-8 pt-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.artwork-files.index') }}" class="text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
                <i class="fas fa-image mr-3 text-purple-600"></i>
                Artwork File Details
            </h2>
        </div>
        
        <div class="flex space-x-3">
            <a href="{{ route('artwork-files.download', $artworkFile) }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                <i class="fas fa-download mr-2"></i>
                Download File
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- File Preview -->
        <div class="lg:col-span-2">
            <div class="rounded-xl border bg-card text-card-foreground shadow backdrop-blur-sm bg-white/70 dark:bg-gray-800/70">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">File Preview</h3>
                    
                    @if($artworkFile->preview_url && $artworkFile->isImage())
                        <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 text-center">
                            <img src="{{ $artworkFile->preview_url }}" alt="{{ $artworkFile->original_name }}" class="max-w-full h-auto mx-auto rounded-lg shadow-lg">
                        </div>
                    @elseif($artworkFile->isPdf())
                        <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-8 text-center">
                            <i class="fas fa-file-pdf text-6xl text-red-500 mb-4"></i>
                            <p class="text-gray-600 dark:text-gray-400">PDF File Preview</p>
                            <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">Click download to view full PDF</p>
                        </div>
                    @else
                        <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-8 text-center">
                            <i class="fas fa-file text-6xl text-gray-400 mb-4"></i>
                            <p class="text-gray-600 dark:text-gray-400">File preview not available</p>
                            <p class="text-sm text-gray-500 dark:text-gray-500 mt-2">{{ $artworkFile->file_type }} file</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- File Information -->
        <div class="space-y-6">
            <!-- Status & Actions -->
            <div class="rounded-xl border bg-card text-card-foreground shadow backdrop-blur-sm bg-white/70 dark:bg-gray-800/70">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Status & Actions</h3>
                    
                    <div class="space-y-4">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400',
                                'approved' => 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400',
                                'rejected' => 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400',
                                'revision_needed' => 'bg-orange-100 text-orange-800 dark:bg-orange-900/20 dark:text-orange-400'
                            ];
                        @endphp
                        
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Current Status</label>
                            <div class="mt-1">
                                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $statusColors[$artworkFile->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ ucwords(str_replace('_', ' ', $artworkFile->status)) }}
                                </span>
                            </div>
                        </div>

                        @if($artworkFile->is_print_ready)
                            <div>
                                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900/20 dark:text-purple-400">
                                    <i class="fas fa-print mr-1"></i>
                                    Print Ready
                                </span>
                            </div>
                        @endif

                        <button onclick="updateStatus()" class="w-full px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <i class="fas fa-edit mr-2"></i>
                            Update Status
                        </button>
                    </div>
                </div>
            </div>

            <!-- File Details -->
            <div class="rounded-xl border bg-card text-card-foreground shadow backdrop-blur-sm bg-white/70 dark:bg-gray-800/70">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">File Details</h3>
                    
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Original Name</label>
                            <p class="text-sm text-gray-900 dark:text-white break-all">{{ $artworkFile->original_name }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">File Type</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ strtoupper($artworkFile->file_type) }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">File Size</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $artworkFile->file_size_formatted }}</p>
                        </div>

                        @if($artworkFile->dimensions_formatted)
                            <div>
                                <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Dimensions</label>
                                <p class="text-sm text-gray-900 dark:text-white">{{ $artworkFile->dimensions_formatted }}</p>
                            </div>
                        @endif

                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">MIME Type</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $artworkFile->mime_type }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Uploaded</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $artworkFile->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Information -->
            <div class="rounded-xl border bg-card text-card-foreground shadow backdrop-blur-sm bg-white/70 dark:bg-gray-800/70">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Order Information</h3>
                    
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Order Number</label>
                            <p class="text-sm text-gray-900 dark:text-white">
                                <a href="{{ route('admin.orders.show', $artworkFile->orderItem->order) }}" class="text-purple-600 hover:text-purple-800 dark:text-purple-400">
                                    #{{ $artworkFile->orderItem->order->order_number }}
                                </a>
                            </p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Product</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $artworkFile->orderItem->product->name }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Dimensions</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $artworkFile->orderItem->dimensions }}</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Quantity</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $artworkFile->orderItem->quantity }} pcs</p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Customer</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $artworkFile->user->name }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notes Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @if($artworkFile->admin_notes)
            <div class="rounded-xl border bg-card text-card-foreground shadow backdrop-blur-sm bg-white/70 dark:bg-gray-800/70">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                        <i class="fas fa-sticky-note mr-2 text-blue-600"></i>
                        Admin Notes
                    </h3>
                    <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $artworkFile->admin_notes }}</p>
                </div>
            </div>
        @endif

        @if($artworkFile->revision_notes)
            <div class="rounded-xl border bg-card text-card-foreground shadow backdrop-blur-sm bg-white/70 dark:bg-gray-800/70">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                        <i class="fas fa-comment mr-2 text-orange-600"></i>
                        Revision Notes
                    </h3>
                    <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $artworkFile->revision_notes }}</p>
                </div>
            </div>
        @endif
    </div>

    @if($artworkFile->metadata && !empty($artworkFile->metadata))
        <div class="rounded-xl border bg-card text-card-foreground shadow backdrop-blur-sm bg-white/70 dark:bg-gray-800/70">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                    <i class="fas fa-info-circle mr-2 text-green-600"></i>
                    File Metadata
                </h3>
                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                    <pre class="text-sm text-gray-700 dark:text-gray-300 overflow-x-auto">{{ json_encode($artworkFile->metadata, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Status Update Modal -->
<div id="statusModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeStatusModal()"></div>
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="statusForm" onsubmit="submitStatusUpdate(event)">
                @csrf
                @method('PATCH')
                <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white mb-4">Update Artwork Status</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                            <select name="status" id="statusSelect" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="pending" {{ $artworkFile->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ $artworkFile->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ $artworkFile->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="revision_needed" {{ $artworkFile->status === 'revision_needed' ? 'selected' : '' }}>Revision Needed</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Admin Notes</label>
                            <textarea name="admin_notes" id="adminNotes" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Add internal notes...">{{ $artworkFile->admin_notes }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Revision Notes (visible to customer)</label>
                            <textarea name="revision_notes" id="revisionNotes" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Instructions for customer...">{{ $artworkFile->revision_notes }}</textarea>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="is_print_ready" id="printReady" {{ $artworkFile->is_print_ready ? 'checked' : '' }} class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                            <label for="printReady" class="ml-2 block text-sm text-gray-900 dark:text-white">Mark as print ready</label>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-purple-600 text-base font-medium text-white hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Update Status
                    </button>
                    <button type="button" onclick="closeStatusModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm dark:bg-gray-600 dark:text-white dark:border-gray-500 dark:hover:bg-gray-700">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateStatus() {
    document.getElementById('statusModal').classList.remove('hidden');
}

function closeStatusModal() {
    document.getElementById('statusModal').classList.add('hidden');
}

async function submitStatusUpdate(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    
    try {
        const response = await fetch(`/admin/artwork-files/{{ $artworkFile->id }}/status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('[name="_token"]').value,
                'Accept': 'application/json',
            },
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            closeStatusModal();
            location.reload();
        } else {
            alert('Error updating status: ' + (result.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error updating status');
    }
}
</script>
@endsection