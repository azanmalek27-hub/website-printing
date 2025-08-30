<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use App\Models\MediaTag;
use App\Models\MediaCollection;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\File;

class MediaController extends Controller
{
    public function __construct(
        private readonly MediaService $mediaService
    ) {
        $this->middleware('auth');
    }

    /**
     * Display halaman utama media library
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', MediaAsset::class);

        $query = MediaAsset::with(['creator', 'tags', 'variants'])
                          ->active()
                          ->latest();

        // Filter berdasarkan parameter
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('tag')) {
            $query->byTag($request->tag);
        }

        if ($request->filled('type')) {
            $mimeTypes = $this->getMimeTypesByFilter($request->type);
            if ($mimeTypes) {
                $query->byMimeType($mimeTypes);
            }
        }

        if ($request->filled('used')) {
            if ($request->used === 'yes') {
                $query->used();
            } elseif ($request->used === 'no') {
                $query->unused();
            }
        }

        if ($request->filled('min_size')) {
            $minBytes = (int) $request->min_size * 1024 * 1024; // MB to bytes
            $query->bySize($minBytes);
        }

        if ($request->filled('max_size')) {
            $maxBytes = (int) $request->max_size * 1024 * 1024; // MB to bytes
            $query->bySize(null, $maxBytes);
        }

        if ($request->filled('min_width') || $request->filled('min_height')) {
            $query->byDimensions($request->min_width, $request->min_height);
        }

        $mediaAssets = $query->paginate(24)->withQueryString();

        // Load data untuk filters
        $popularTags = MediaTag::popular(20)->get();
        $collections = MediaCollection::active()->latest()->take(10)->get();

        return view('admin.media.index', compact(
            'mediaAssets',
            'popularTags', 
            'collections'
        ));
    }

    /**
     * Show upload page
     */
    public function create(): View
    {
        Gate::authorize('create', MediaAsset::class);

        return view('admin.media.upload');
    }

    /**
     * Handle upload media files
     */
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', MediaAsset::class);

        $validated = $request->validate([
            'files' => 'required|array|max:20',
            'files.*' => [
                'required',
                'file',
                File::types(['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif', 'svg', 'pdf'])
                    ->max(50 * 1024), // 50MB
            ],
            'title' => 'nullable|string|max:255',
            'alt_text' => 'nullable|string|max:500',
            'caption' => 'nullable|string|max:1000',
            'credit' => 'nullable|string|max:255',
            'licence' => 'nullable|string|max:255',
            'source_url' => 'nullable|url|max:500',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'collection_id' => 'nullable|exists:media_collections,id',
        ]);

        try {
            $globalMetadata = collect($validated)
                            ->only(['alt_text', 'caption', 'credit', 'licence', 'source_url'])
                            ->filter()
                            ->toArray();

            if (count($validated['files']) === 1) {
                // Single upload
                $mediaAsset = $this->mediaService->storeMedia(
                    $validated['files'][0],
                    $validated['title'] ?? null,
                    $globalMetadata,
                    auth()->id()
                );

                $this->processTags($mediaAsset, $validated['tags'] ?? []);
                $this->processCollection($mediaAsset, $validated['collection_id'] ?? null);

                return response()->json([
                    'success' => true,
                    'message' => 'Fail berjaya dimuat naik',
                    'media' => [
                        'id' => $mediaAsset->id,
                        'uuid' => $mediaAsset->uuid,
                        'title' => $mediaAsset->title,
                        'thumbnail_url' => $mediaAsset->getVariantUrl('thumb'),
                    ],
                ]);
            } else {
                // Bulk upload
                $mediaAssets = $this->mediaService->storeBulkMedia(
                    $validated['files'],
                    $globalMetadata,
                    auth()->id()
                );

                // Apply tags dan collection ke semua media
                foreach ($mediaAssets as $mediaAsset) {
                    $this->processTags($mediaAsset, $validated['tags'] ?? []);
                    $this->processCollection($mediaAsset, $validated['collection_id'] ?? null);
                }

                return response()->json([
                    'success' => true,
                    'message' => count($mediaAssets) . ' fail berjaya dimuat naik',
                    'media' => $mediaAssets->map(fn($m) => [
                        'id' => $m->id,
                        'uuid' => $m->uuid,
                        'title' => $m->title,
                        'thumbnail_url' => $m->getVariantUrl('thumb'),
                    ])->toArray(),
                ]);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat naik: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Show media details
     */
    public function show(MediaAsset $mediaAsset)
    {
        Gate::authorize('view', $mediaAsset);

        $mediaAsset->load(['creator', 'tags', 'variants', 'attachments.attachable', 'versions.changedBy']);

        // If it's an AJAX request, return modal content only
        if (request()->ajax()) {
            return view('admin.media.modal-content', compact('mediaAsset'));
        }

        return view('admin.media.show', compact('mediaAsset'));
    }

    /**
     * Show edit page
     */
    public function edit(MediaAsset $mediaAsset): View
    {
        Gate::authorize('update', $mediaAsset);

        $mediaAsset->load(['tags', 'collections']);
        $availableTags = MediaTag::orderBy('name')->get();
        $collections = MediaCollection::active()->orderBy('name')->get();

        return view('admin.media.edit', compact('mediaAsset', 'availableTags', 'collections'));
    }

    /**
     * Update media metadata
     */
    public function update(Request $request, MediaAsset $mediaAsset): JsonResponse
    {
        Gate::authorize('update', $mediaAsset);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:500',
            'caption' => 'nullable|string|max:1000',
            'credit' => 'nullable|string|max:255',
            'licence' => 'nullable|string|max:255',
            'source_url' => 'nullable|url|max:500',
            'focal_x' => 'nullable|numeric|between:0,100',
            'focal_y' => 'nullable|numeric|between:0,100',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
        ]);

        try {
            $oldData = $mediaAsset->only(['title', 'alt_text', 'caption', 'credit', 'licence', 'source_url']);
            
            $mediaAsset->update(collect($validated)
                              ->except(['tags'])
                              ->toArray());

            // Update tags
            $this->processTags($mediaAsset, $validated['tags'] ?? []);

            // Log changes jika ada perubahan metadata penting
            $changes = collect($validated)
                      ->except(['tags'])
                      ->filter(fn($value, $key) => $oldData[$key] !== $value)
                      ->toArray();

            if (!empty($changes)) {
                $mediaAsset->versions()->create([
                    'version_number' => $mediaAsset->versions()->max('version_number') + 1,
                    'action' => 'metadata_updated',
                    'changes' => $changes,
                    'reason' => 'Kemaskini metadata',
                    'changed_by' => auth()->id(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Metadata berjaya dikemaskini',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal kemaskini: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Replace media file
     */
    public function replace(Request $request, MediaAsset $mediaAsset): JsonResponse
    {
        Gate::authorize('update', $mediaAsset);

        $validated = $request->validate([
            'file' => [
                'required',
                'file',
                File::types(['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif', 'svg', 'pdf'])
                    ->max(50 * 1024), // 50MB
            ],
            'reason' => 'nullable|string|max:255',
        ]);

        try {
            $updatedMedia = $this->mediaService->replaceMedia(
                $mediaAsset,
                $validated['file'],
                $validated['reason'] ?? 'Fail diganti'
            );

            return response()->json([
                'success' => true,
                'message' => 'Fail berjaya diganti',
                'media' => [
                    'id' => $updatedMedia->id,
                    'uuid' => $updatedMedia->uuid,
                    'title' => $updatedMedia->title,
                    'thumbnail_url' => $updatedMedia->getVariantUrl('thumb'),
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal ganti fail: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Rollback to previous version
     */
    public function rollback(Request $request, MediaAsset $mediaAsset): JsonResponse
    {
        Gate::authorize('update', $mediaAsset);

        $validated = $request->validate([
            'version_number' => 'required|integer|min:1',
        ]);

        try {
            $rolledBack = $this->mediaService->rollbackToVersion(
                $mediaAsset,
                $validated['version_number']
            );

            return response()->json([
                'success' => true,
                'message' => 'Berjaya rollback ke versi ' . $validated['version_number'],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal rollback: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Delete media (soft delete)
     */
    public function destroy(Request $request, MediaAsset $mediaAsset): JsonResponse
    {
        Gate::authorize('delete', $mediaAsset);

        $force = $request->boolean('force') && Gate::allows('forceDelete', $mediaAsset);

        try {
            $this->mediaService->deleteMedia($mediaAsset, $force);

            return response()->json([
                'success' => true,
                'message' => 'Media berjaya dipadam',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal padam media: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Bulk delete selected media
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'media_ids' => 'required|array|min:1',
            'media_ids.*' => 'integer|exists:media_assets,id',
            'force' => 'boolean',
        ]);

        try {
            $mediaAssets = MediaAsset::whereIn('id', $validated['media_ids'])->get();
            $deleted = 0;
            $errors = [];

            foreach ($mediaAssets as $mediaAsset) {
                if (Gate::denies('delete', $mediaAsset)) {
                    $errors[] = "Tidak ada kebenaran untuk padam '{$mediaAsset->title}'";
                    continue;
                }

                $force = $validated['force'] && Gate::allows('forceDelete', $mediaAsset);
                
                try {
                    $this->mediaService->deleteMedia($mediaAsset, $force);
                    $deleted++;
                } catch (\Exception $e) {
                    $errors[] = "Gagal padam '{$mediaAsset->title}': " . $e->getMessage();
                }
            }

            $message = $deleted > 0 ? "{$deleted} media berjaya dipadam" : "Tiada media dipadam";
            if (!empty($errors)) {
                $message .= ". Ralat: " . implode(", ", $errors);
            }

            return response()->json([
                'success' => $deleted > 0,
                'message' => $message,
                'deleted_count' => $deleted,
                'errors' => $errors,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal padam media: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get media picker data (for modal)
     */
    public function picker(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', MediaAsset::class);

        $query = MediaAsset::with(['variants', 'tags'])
                          ->active()
                          ->latest();

        // Apply filters
        if ($request->filled('query')) {
            $query->search($request->query);
        }

        if ($request->filled('tag')) {
            $query->byTag($request->tag);
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $mimeTypes = $this->getMimeTypesByFilter($request->type);
            if ($mimeTypes) {
                $query->byMimeType($mimeTypes);
            }
        }

        if ($request->filled('used')) {
            if ($request->used === 'yes') {
                $query->used();
            } elseif ($request->used === 'no') {
                $query->unused();
            }
        }

        $mediaAssets = $query->paginate(20);

        return response()->json([
            'data' => $mediaAssets->items(),
            'pagination' => [
                'current_page' => $mediaAssets->currentPage(),
                'last_page' => $mediaAssets->lastPage(),
                'per_page' => $mediaAssets->perPage(),
                'total' => $mediaAssets->total(),
            ],
        ]);
    }

    /**
     * Helper methods
     */
    private function processTags(MediaAsset $mediaAsset, array $tagNames): void
    {
        if (empty($tagNames)) {
            $mediaAsset->tags()->detach();
            return;
        }

        $tagIds = [];
        
        foreach ($tagNames as $tagName) {
            $tag = MediaTag::firstOrCreate(
                ['name' => trim($tagName)],
                ['color' => (new MediaTag())->getRandomColor()]
            );
            $tagIds[] = $tag->id;
        }

        $mediaAsset->tags()->sync($tagIds);

        // Update usage count untuk semua tags
        foreach ($tagIds as $tagId) {
            $tag = MediaTag::find($tagId);
            $tag?->updateUsageCount();
        }
    }

    private function processCollection(MediaAsset $mediaAsset, ?int $collectionId): void
    {
        if (!$collectionId) {
            return;
        }

        $collection = MediaCollection::find($collectionId);
        
        if ($collection && !$mediaAsset->collections->contains($collection)) {
            $mediaAsset->collections()->attach($collection);
        }
    }

    private function getMimeTypesByFilter(string $filter): ?array
    {
        return match($filter) {
            'images' => ['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/gif'],
            'videos' => ['video/mp4', 'video/webm', 'video/ogg'],
            'documents' => ['application/pdf'],
            'svg' => ['image/svg+xml'],
            default => null,
        };
    }
}