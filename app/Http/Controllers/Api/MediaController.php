<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use App\Models\MediaAttachment;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\File;

class MediaController extends Controller
{
    public function __construct(
        private readonly MediaService $mediaService
    ) {
        $this->middleware('auth:sanctum');
    }

    /**
     * List media dengan filter dan pagination
     */
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', MediaAsset::class);

        $validated = $request->validate([
            'query' => 'nullable|string|max:255',
            'tag' => 'nullable|string|max:100',
            'type' => 'nullable|in:all,images,videos,documents,svg',
            'used' => 'nullable|in:yes,no,all',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $query = MediaAsset::with(['variants', 'tags'])
                          ->active()
                          ->latest();

        // Apply filters sama seperti web controller
        if (!empty($validated['query'])) {
            $query->search($validated['query']);
        }

        if (!empty($validated['tag'])) {
            $query->byTag($validated['tag']);
        }

        if (!empty($validated['type']) && $validated['type'] !== 'all') {
            $mimeTypes = $this->getMimeTypesByFilter($validated['type']);
            if ($mimeTypes) {
                $query->byMimeType($mimeTypes);
            }
        }

        if (!empty($validated['used'])) {
            if ($validated['used'] === 'yes') {
                $query->used();
            } elseif ($validated['used'] === 'no') {
                $query->unused();
            }
        }

        $perPage = $validated['per_page'] ?? 20;
        $mediaAssets = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $mediaAssets->items(),
            'meta' => [
                'current_page' => $mediaAssets->currentPage(),
                'last_page' => $mediaAssets->lastPage(),
                'per_page' => $mediaAssets->perPage(),
                'total' => $mediaAssets->total(),
                'from' => $mediaAssets->firstItem(),
                'to' => $mediaAssets->lastItem(),
            ],
            'links' => [
                'first' => $mediaAssets->url(1),
                'last' => $mediaAssets->url($mediaAssets->lastPage()),
                'prev' => $mediaAssets->previousPageUrl(),
                'next' => $mediaAssets->nextPageUrl(),
            ],
        ]);
    }

    /**
     * Upload single media file
     */
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', MediaAsset::class);

        $validated = $request->validate([
            'file' => [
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
            'focal_x' => 'nullable|numeric|between:0,100',
            'focal_y' => 'nullable|numeric|between:0,100',
        ]);

        try {
            $metadata = collect($validated)
                       ->except(['file', 'title'])
                       ->filter()
                       ->toArray();

            $mediaAsset = $this->mediaService->storeMedia(
                $validated['file'],
                $validated['title'] ?? null,
                $metadata,
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Media berjaya dimuat naik',
                'data' => $mediaAsset->load(['variants', 'tags']),
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat naik: ' . $e->getMessage(),
                'errors' => ['file' => [$e->getMessage()]],
            ], 422);
        }
    }

    /**
     * Get media details
     */
    public function show(MediaAsset $mediaAsset): JsonResponse
    {
        Gate::authorize('view', $mediaAsset);

        $mediaAsset->load(['creator', 'variants', 'tags', 'attachments.attachable']);

        return response()->json([
            'success' => true,
            'data' => $mediaAsset,
        ]);
    }

    /**
     * Attach media to entity
     */
    public function attach(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'media_ids' => 'required|array|max:50',
            'media_ids.*' => 'exists:media_assets,id',
            'attachable_type' => 'required|string|max:255',
            'attachable_id' => 'required|integer',
            'slot' => 'required|string|max:50',
            'sort_orders' => 'nullable|array',
            'sort_orders.*' => 'integer|min:0',
            'meta' => 'nullable|array',
        ]);

        try {
            // Validate attachable entity exists dan user ada permission
            $attachableClass = $validated['attachable_type'];
            
            if (!class_exists($attachableClass)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid attachable type',
                ], 422);
            }

            $entity = $attachableClass::find($validated['attachable_id']);
            
            if (!$entity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Entity tidak dijumpai',
                ], 404);
            }

            // Check permission untuk edit entity (implement based on your authorization)
            // Gate::authorize('update', $entity);

            $attachments = [];
            
            foreach ($validated['media_ids'] as $index => $mediaId) {
                $mediaAsset = MediaAsset::find($mediaId);
                
                if (!$mediaAsset) {
                    continue;
                }

                Gate::authorize('view', $mediaAsset);

                $sortOrder = $validated['sort_orders'][$index] ?? $index;
                
                $attachment = $this->mediaService->attachToEntity(
                    $mediaAsset,
                    $entity,
                    $validated['slot'],
                    $sortOrder,
                    $validated['meta'] ?? []
                );

                $attachments[] = $attachment->load('mediaAsset');
            }

            return response()->json([
                'success' => true,
                'message' => count($attachments) . ' media berjaya di-attach',
                'data' => $attachments,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal attach media: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Detach media from entity
     */
    public function detach(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'media_id' => 'required|exists:media_assets,id',
            'attachable_type' => 'required|string|max:255',
            'attachable_id' => 'required|integer',
            'slot' => 'nullable|string|max:50',
        ]);

        try {
            $attachableClass = $validated['attachable_type'];
            $entity = $attachableClass::find($validated['attachable_id']);
            
            if (!$entity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Entity tidak dijumpai',
                ], 404);
            }

            // Gate::authorize('update', $entity);

            $mediaAsset = MediaAsset::find($validated['media_id']);
            Gate::authorize('view', $mediaAsset);

            $detachedCount = $this->mediaService->detachFromEntity(
                $mediaAsset,
                $entity,
                $validated['slot'] ?? null
            );

            return response()->json([
                'success' => true,
                'message' => $detachedCount > 0 
                    ? 'Media berjaya didetach' 
                    : 'Media tidak dijumpai dalam entity',
                'detached_count' => $detachedCount,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal detach media: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get signed URL untuk download original file
     */
    public function download(MediaAsset $mediaAsset): JsonResponse
    {
        Gate::authorize('view', $mediaAsset);

        try {
            // Generate signed URL dengan tempoh expire
            $signedUrl = $mediaAsset->getOriginalUrl();
            
            // TODO: Implement signed URL dengan expiry jika menggunakan S3
            // $signedUrl = Storage::disk($mediaAsset->storage_disk)
            //                    ->temporaryUrl($mediaAsset->original_path, now()->addMinutes(15));

            return response()->json([
                'success' => true,
                'download_url' => $signedUrl,
                'expires_at' => now()->addMinutes(15)->toISOString(),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate download URL: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get usage statistics untuk media
     */
    public function usage(MediaAsset $mediaAsset): JsonResponse
    {
        Gate::authorize('view', $mediaAsset);

        $usageDetails = $mediaAsset->getUsageDetails();
        $totalUsage = $mediaAsset->getUsageCount();

        return response()->json([
            'success' => true,
            'data' => [
                'total_usage' => $totalUsage,
                'usage_by_type' => $usageDetails,
                'is_unused' => $totalUsage === 0,
            ],
        ]);
    }

    /**
     * Helper method untuk filter MIME types
     */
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