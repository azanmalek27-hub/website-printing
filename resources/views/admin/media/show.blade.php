@extends('layouts.admin')

@section('title', 'Detail Media - ' . $mediaAsset->title)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center">
            <a href="{{ route('admin.media.index') }}" 
               class="mr-4 text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $mediaAsset->title }}</h1>
                <p class="text-gray-600 mt-1">{{ $mediaAsset->original_filename }}</p>
            </div>
        </div>
        
        <div class="flex space-x-3">
            @can('update', $mediaAsset)
            <a href="{{ route('admin.media.edit', $mediaAsset) }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit
            </a>
            @endcan
            
            @can('replace', $mediaAsset)
            <button onclick="showReplaceModal()" 
                    class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Ganti
            </button>
            @endcan
            
            @can('delete', $mediaAsset)
            <button onclick="confirmDelete()" 
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Padam
            </button>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Preview Panel -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border">
                <!-- Media Preview -->
                <div class="p-6">
                    @if($mediaAsset->isImage())
                        <div class="relative">
                            <img src="{{ $mediaAsset->getOriginalUrl() }}" 
                                 alt="{{ $mediaAsset->alt_text ?? $mediaAsset->title }}"
                                 class="max-w-full h-auto rounded-lg shadow-sm">
                            
                            @if($mediaAsset->focal_x && $mediaAsset->focal_y)
                            <div class="absolute bg-red-500 w-4 h-4 rounded-full border-2 border-white shadow transform -translate-x-1/2 -translate-y-1/2"
                                 style="left: {{ $mediaAsset->focal_x }}%; top: {{ $mediaAsset->focal_y }}%"
                                 title="Focal Point ({{ $mediaAsset->focal_x }}%, {{ $mediaAsset->focal_y }}%)">
                            </div>
                            @endif
                        </div>
                        
                        <!-- Image Info -->
                        <div class="mt-4 grid grid-cols-2 gap-4 text-sm text-gray-600">
                            <div>
                                <span class="font-medium">Dimensi:</span> 
                                {{ $mediaAsset->getDimensionsText() }}
                            </div>
                            <div>
                                <span class="font-medium">Saiz:</span> 
                                {{ $mediaAsset->getSizeFormatted() }}
                            </div>
                            <div>
                                <span class="font-medium">Format:</span> 
                                {{ strtoupper($mediaAsset->ext) }}
                            </div>
                            <div>
                                <span class="font-medium">MIME:</span> 
                                {{ $mediaAsset->mime }}
                            </div>
                        </div>
                    @elseif($mediaAsset->isPdf())
                        <div class="flex items-center justify-center h-64 bg-gray-100 rounded-lg">
                            <div class="text-center">
                                <svg class="mx-auto h-16 w-16 text-red-500 mb-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                                </svg>
                                <p class="text-lg font-medium text-gray-900">PDF Document</p>
                                <p class="text-sm text-gray-500">{{ $mediaAsset->getSizeFormatted() }}</p>
                                
                                <div class="mt-4">
                                    <a href="{{ $mediaAsset->getOriginalUrl() }}" 
                                       target="_blank"
                                       class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Buka PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center justify-center h-64 bg-gray-100 rounded-lg">
                            <div class="text-center">
                                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                                </svg>
                                <p class="text-lg font-medium text-gray-900">{{ ucfirst($mediaAsset->ext) }} File</p>
                                <p class="text-sm text-gray-500">{{ $mediaAsset->getSizeFormatted() }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Variants Section -->
                @if($mediaAsset->isImage() && $mediaAsset->variants->count() > 0)
                <div class="border-t px-6 py-4">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Varian Media</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($mediaAsset->variants->groupBy('variant_key') as $variantKey => $variants)
                            <div class="border border-gray-200 rounded-lg p-3">
                                <h4 class="font-medium text-sm text-gray-900 mb-2">
                                    {{ $variants->first()->getVariantLabel() }}
                                </h4>
                                
                                @foreach($variants as $variant)
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs text-gray-600">{{ $variant->getFormatLabel() }}</span>
                                        <div class="flex items-center space-x-1">
                                            <span class="text-xs text-gray-500">{{ $variant->getSizeFormatted() }}</span>
                                            <a href="{{ $variant->getUrl() }}" 
                                               target="_blank"
                                               class="text-blue-600 hover:text-blue-800">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                                
                                @php $firstVariant = $variants->first() @endphp
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $firstVariant->width }}×{{ $firstVariant->height }}px
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Copy URLs Section -->
                <div class="border-t px-6 py-4 bg-gray-50">
                    <h3 class="text-sm font-medium text-gray-900 mb-3">Salin URL & Kod</h3>
                    
                    <div class="space-y-2">
                        <!-- Original URL -->
                        <div class="flex items-center space-x-2">
                            <span class="text-xs text-gray-600 w-16">Asal:</span>
                            <input type="text" 
                                   value="{{ $mediaAsset->getOriginalUrl() }}" 
                                   readonly
                                   class="flex-1 px-2 py-1 text-xs bg-white border border-gray-300 rounded">
                            <button onclick="copyToClipboard(this)" 
                                    data-text="{{ $mediaAsset->getOriginalUrl() }}"
                                    class="px-2 py-1 text-xs bg-gray-200 hover:bg-gray-300 rounded">
                                Salin
                            </button>
                        </div>
                        
                        @if($mediaAsset->isImage())
                        <!-- Medium WebP URL -->
                        @php $mediumUrl = $mediaAsset->getVariantUrl('medium', 'webp') @endphp
                        @if($mediumUrl)
                        <div class="flex items-center space-x-2">
                            <span class="text-xs text-gray-600 w-16">WebP:</span>
                            <input type="text" 
                                   value="{{ $mediumUrl }}" 
                                   readonly
                                   class="flex-1 px-2 py-1 text-xs bg-white border border-gray-300 rounded">
                            <button onclick="copyToClipboard(this)" 
                                    data-text="{{ $mediumUrl }}"
                                    class="px-2 py-1 text-xs bg-gray-200 hover:bg-gray-300 rounded">
                                Salin
                            </button>
                        </div>
                        @endif
                        
                        <!-- HTML img tag -->
                        <div class="flex items-center space-x-2">
                            <span class="text-xs text-gray-600 w-16">IMG:</span>
                            <input type="text" 
                                   value='<img src="{{ $mediumUrl ?? $mediaAsset->getOriginalUrl() }}" alt="{{ $mediaAsset->alt_text ?? $mediaAsset->title }}" class="responsive-img">' 
                                   readonly
                                   class="flex-1 px-2 py-1 text-xs bg-white border border-gray-300 rounded">
                            <button onclick="copyToClipboard(this)" 
                                    data-text='<img src="{{ $mediumUrl ?? $mediaAsset->getOriginalUrl() }}" alt="{{ $mediaAsset->alt_text ?? $mediaAsset->title }}" class="responsive-img">'
                                    class="px-2 py-1 text-xs bg-gray-200 hover:bg-gray-300 rounded">
                                Salin
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Panel -->
        <div>
            <!-- Basic Info -->
            <div class="bg-white rounded-lg shadow-sm border mb-6">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-medium text-gray-900">Maklumat Media</h3>
                </div>
                
                <div class="px-6 py-4 space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Teks Alt</label>
                        <p class="text-sm text-gray-900 mt-1">
                            {{ $mediaAsset->alt_text ?: 'Tidak ditetapkan' }}
                        </p>
                    </div>
                    
                    @if($mediaAsset->caption)
                    <div>
                        <label class="text-sm font-medium text-gray-700">Caption</label>
                        <p class="text-sm text-gray-900 mt-1">{{ $mediaAsset->caption }}</p>
                    </div>
                    @endif
                    
                    @if($mediaAsset->credit)
                    <div>
                        <label class="text-sm font-medium text-gray-700">Credit</label>
                        <p class="text-sm text-gray-900 mt-1">{{ $mediaAsset->credit }}</p>
                    </div>
                    @endif
                    
                    @if($mediaAsset->licence)
                    <div>
                        <label class="text-sm font-medium text-gray-700">Lesen</label>
                        <p class="text-sm text-gray-900 mt-1">{{ $mediaAsset->licence }}</p>
                    </div>
                    @endif
                    
                    <div>
                        <label class="text-sm font-medium text-gray-700">Dimuat naik oleh</label>
                        <p class="text-sm text-gray-900 mt-1">
                            {{ $mediaAsset->creator->name ?? 'Unknown' }}
                        </p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-700">Tarikh</label>
                        <p class="text-sm text-gray-900 mt-1">
                            {{ $mediaAsset->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                    
                    <div>
                        <label class="text-sm font-medium text-gray-700">Status Virus Scan</label>
                        <div class="mt-1">
                            @if($mediaAsset->virus_scan_status === 'clean')
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Bersih
                                </span>
                            @elseif($mediaAsset->virus_scan_status === 'pending')
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-800">
                                    <svg class="w-3 h-3 mr-1 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Menunggu
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-red-100 text-red-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ ucfirst($mediaAsset->virus_scan_status) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tags -->
            @if($mediaAsset->tags->count() > 0)
            <div class="bg-white rounded-lg shadow-sm border mb-6">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-medium text-gray-900">Tag</h3>
                </div>
                
                <div class="px-6 py-4">
                    <div class="flex flex-wrap gap-2">
                        @foreach($mediaAsset->tags as $tag)
                            <a href="{{ route('admin.media.index', ['tag' => $tag->slug]) }}"
                               class="inline-flex items-center px-3 py-1 rounded-full text-sm text-white hover:opacity-80"
                               style="background-color: {{ $tag->color }}">
                                {{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Usage Info -->
            <div class="bg-white rounded-lg shadow-sm border mb-6">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-medium text-gray-900">Penggunaan Media</h3>
                </div>
                
                <div class="px-6 py-4">
                    @php $usageDetails = $mediaAsset->getUsageDetails() @endphp
                    @if(count($usageDetails) > 0)
                        <div class="space-y-3">
                            @foreach($usageDetails as $typeUsage)
                                <div>
                                    <h4 class="font-medium text-sm text-gray-900 mb-1">
                                        {{ $typeUsage['type'] }} ({{ $typeUsage['count'] }})
                                    </h4>
                                    <div class="space-y-1">
                                        @foreach($typeUsage['items'] as $item)
                                            <div class="flex items-center justify-between text-xs text-gray-600">
                                                <span>{{ $item['title'] }}</span>
                                                <span class="text-gray-400">{{ $item['slot'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500">Media ini belum digunakan di mana-mana.</p>
                    @endif
                </div>
            </div>

            <!-- Version History -->
            @if($mediaAsset->versions->count() > 0)
            <div class="bg-white rounded-lg shadow-sm border">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-medium text-gray-900">Sejarah Versi</h3>
                </div>
                
                <div class="divide-y divide-gray-200">
                    @foreach($mediaAsset->versions->take(5) as $version)
                        <div class="px-6 py-3">
                            <div class="flex items-center justify-between mb-1">
                                <div class="flex items-center">
                                    <span class="text-sm font-medium text-gray-900">
                                        Versi {{ $version->version_number }}
                                    </span>
                                    <span class="ml-2 text-xs text-gray-500">
                                        {{ $version->getActionLabel() }}
                                    </span>
                                </div>
                                
                                @if($version->canRollback() && Gate::allows('rollback', $mediaAsset))
                                    <button onclick="rollbackToVersion({{ $version->version_number }})"
                                            class="text-xs text-blue-600 hover:text-blue-800">
                                        Rollback
                                    </button>
                                @endif
                            </div>
                            
                            <p class="text-xs text-gray-600 mb-1">
                                {{ $version->changedBy->name ?? 'Unknown' }} • 
                                {{ $version->created_at->format('d/m/Y H:i') }}
                            </p>
                            
                            @if($version->reason)
                                <p class="text-xs text-gray-500">{{ $version->reason }}</p>
                            @endif
                            
                            @if($version->changes)
                                <p class="text-xs text-gray-400 mt-1">{{ $version->getChangesSummary() }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Replace Modal -->
<div id="replace-modal" class="fixed inset-0 z-50 hidden">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75" onclick="closeReplaceModal()"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-md w-full p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Ganti Fail Media</h3>
            
            <form id="replace-form" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih fail baru</label>
                    <input type="file" 
                           name="file" 
                           required
                           accept="image/*,.pdf"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Fail lama akan disimpan untuk rollback</p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sebab penggantian</label>
                    <textarea name="reason" 
                              rows="3"
                              placeholder="Terangkan sebab mengganti fail ini..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" 
                            onclick="closeReplaceModal()"
                            class="px-4 py-2 text-gray-600 bg-gray-200 hover:bg-gray-300 rounded-md">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-md">
                        Ganti Fail
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showReplaceModal() {
    document.getElementById('replace-modal').classList.remove('hidden');
}

function closeReplaceModal() {
    document.getElementById('replace-modal').classList.add('hidden');
}

// Handle replace form submission
document.getElementById('replace-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    try {
        const response = await fetch('{{ route("admin.media.replace", $mediaAsset) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Success: ' + result.message);
            window.location.reload();
        } else {
            alert('Error: ' + result.message);
        }
    } catch (error) {
        alert('Error: Gagal mengganti fail. Sila cuba lagi.');
    } finally {
        closeReplaceModal();
    }
});

function copyToClipboard(button) {
    const text = button.getAttribute('data-text');
    navigator.clipboard.writeText(text).then(function() {
        button.textContent = 'Disalin!';
        setTimeout(() => {
            button.textContent = 'Salin';
        }, 2000);
    });
}

async function rollbackToVersion(versionNumber) {
    if (!confirm(`Anda pasti mahu rollback ke versi ${versionNumber}?`)) {
        return;
    }
    
    try {
        const response = await fetch('{{ route("admin.media.rollback", $mediaAsset) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ version_number: versionNumber })
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Success: ' + result.message);
            window.location.reload();
        } else {
            alert('Error: ' + result.message);
        }
    } catch (error) {
        alert('Error: Gagal rollback versi. Sila cuba lagi.');
    }
}

function confirmDelete() {
    const usageCount = {{ $mediaAsset->getUsageCount() }};
    
    let message = 'Anda pasti mahu padam media ini?';
    if (usageCount > 0) {
        message = `Media ini sedang digunakan di ${usageCount} lokasi. Anda pasti mahu padam?`;
    }
    
    if (confirm(message)) {
        deleteMedia();
    }
}

async function deleteMedia() {
    try {
        const response = await fetch('{{ route("admin.media.destroy", $mediaAsset) }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Success: ' + result.message);
            window.location.href = '{{ route("admin.media.index") }}';
        } else {
            alert('Error: ' + result.message);
        }
    } catch (error) {
        alert('Error: Gagal padam media. Sila cuba lagi.');
    }
}
</script>
@endpush
@endsection