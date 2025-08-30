@extends('layouts.admin')

@section('title', 'Artwork Files Management')

@section('content')
<div class="flex-1 space-y-4 p-8 pt-6">
    <div class="flex items-center justify-between space-y-2">
        <h2 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
            <i class="fas fa-images mr-3 text-purple-600"></i>
            Artwork Files Management
        </h2>
    </div>

    <!-- Statistics Cards -->
    <div class="grid gap-4 md:grid-cols-4">
        <div class="rounded-xl border bg-card text-card-foreground shadow backdrop-blur-sm bg-white/70 dark:bg-gray-800/70">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium text-gray-600 dark:text-gray-300">Total Files</h3>
                <i class="fas fa-file-image text-2xl text-blue-600"></i>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $artworkFiles->total() }}</div>
            </div>
        </div>

        <div class="rounded-xl border bg-card text-card-foreground shadow backdrop-blur-sm bg-white/70 dark:bg-gray-800/70">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium text-gray-600 dark:text-gray-300">Pending Review</h3>
                <i class="fas fa-clock text-2xl text-yellow-600"></i>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $artworkFiles->where('status', 'pending')->count() }}
                </div>
            </div>
        </div>

        <div class="rounded-xl border bg-card text-card-foreground shadow backdrop-blur-sm bg-white/70 dark:bg-gray-800/70">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium text-gray-600 dark:text-gray-300">Approved</h3>
                <i class="fas fa-check-circle text-2xl text-green-600"></i>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $artworkFiles->where('status', 'approved')->count() }}
                </div>
            </div>
        </div>

        <div class="rounded-xl border bg-card text-card-foreground shadow backdrop-blur-sm bg-white/70 dark:bg-gray-800/70">
            <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium text-gray-600 dark:text-gray-300">Print Ready</h3>
                <i class="fas fa-print text-2xl text-purple-600"></i>
            </div>
            <div class="p-6 pt-0">
                <div class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $artworkFiles->where('is_print_ready', true)->count() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="rounded-xl border bg-card text-card-foreground shadow backdrop-blur-sm bg-white/70 dark:bg-gray-800/70">
        <div class="p-6">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Filter by Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="revision_needed" {{ request('status') === 'revision_needed' ? 'selected' : '' }}>Revision Needed</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2">
                        <i class="fas fa-filter mr-2"></i>
                        Apply Filters
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Files Table -->
    <div class="rounded-xl border bg-card text-card-foreground shadow backdrop-blur-sm bg-white/70 dark:bg-gray-800/70">
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700">
                            <th class="text-left py-3 px-4 font-semibold text-gray-900 dark:text-white">Preview</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-900 dark:text-white">File Info</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-900 dark:text-white">Order Details</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-900 dark:text-white">Status</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-900 dark:text-white">Uploaded By</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-900 dark:text-white">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($artworkFiles as $file)
                            <tr class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="py-4 px-4">
                                    @if($file->thumbnail_url)
                                        <img src="{{ $file->thumbnail_url }}" alt="Preview" class="w-16 h-16 object-cover rounded-lg shadow-sm">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 dark:bg-gray-600 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-file text-gray-400 dark:text-gray-300 text-2xl"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    <div class="space-y-1">
                                        <div class="font-medium text-gray-900 dark:text-white">{{ $file->original_name }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $file->file_type }} • {{ $file->file_size_formatted }}</div>
                                        @if($file->dimensions_formatted)
                                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $file->dimensions_formatted }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="space-y-1">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                                            Order #{{ $file->orderItem->order->order_number }}
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $file->orderItem->product->name }}
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $file->orderItem->dimensions }}
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex flex-col space-y-2">
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400',
                                                'approved' => 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400',
                                                'rejected' => 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400',
                                                'revision_needed' => 'bg-orange-100 text-orange-800 dark:bg-orange-900/20 dark:text-orange-400'
                                            ];
                                        @endphp
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$file->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ ucwords(str_replace('_', ' ', $file->status)) }}
                                        </span>
                                        @if($file->is_print_ready)
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900/20 dark:text-purple-400">
                                                <i class="fas fa-print mr-1"></i>
                                                Print Ready
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="space-y-1">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $file->user->name }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $file->created_at->format('M d, Y') }}</div>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex space-x-2">
                                        <button onclick="viewFile({{ $file->id }})" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="updateStatus({{ $file->id }})" class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300" title="Update Status">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="{{ route('artwork-files.download', $file) }}" class="text-purple-600 hover:text-purple-800 dark:text-purple-400 dark:hover:text-purple-300" title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 px-4 text-center">
                                    <div class="text-gray-500 dark:text-gray-400">
                                        <i class="fas fa-images text-4xl mb-4"></i>
                                        <p class="text-lg">No artwork files found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($artworkFiles->hasPages())
                <div class="mt-6">
                    {{ $artworkFiles->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div id="statusModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeStatusModal()"></div>
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="statusForm" onsubmit="submitStatusUpdate(event)">
                @csrf
                <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white mb-4">Update Artwork Status</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                            <select name="status" id="statusSelect" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                                <option value="revision_needed">Revision Needed</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Admin Notes</label>
                            <textarea name="admin_notes" id="adminNotes" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Add internal notes..."></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Revision Notes (visible to customer)</label>
                            <textarea name="revision_notes" id="revisionNotes" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Instructions for customer..."></textarea>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="is_print_ready" id="printReady" class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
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
let currentFileId = null;

function viewFile(fileId) {
    window.open(`/admin/artwork-files/${fileId}`, '_blank');
}

function updateStatus(fileId) {
    currentFileId = fileId;
    document.getElementById('statusModal').classList.remove('hidden');
}

function closeStatusModal() {
    document.getElementById('statusModal').classList.add('hidden');
    document.getElementById('statusForm').reset();
    currentFileId = null;
}

async function submitStatusUpdate(event) {
    event.preventDefault();
    
    if (!currentFileId) return;
    
    const form = event.target;
    const formData = new FormData(form);
    
    try {
        const response = await fetch(`/admin/artwork-files/${currentFileId}/status`, {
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