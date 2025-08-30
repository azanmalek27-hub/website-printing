<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaTag;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;

class MediaTagController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display list of tags
     */
    public function index(): View
    {
        Gate::authorize('viewAny', MediaTag::class);

        $tags = MediaTag::withCount('mediaAssets')
                       ->orderByDesc('usage_count')
                       ->orderBy('name')
                       ->paginate(50);

        return view('admin.media.tags.index', compact('tags'));
    }

    /**
     * Store new tag
     */
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', MediaTag::class);

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:media_tags,name',
            'description' => 'nullable|string|max:500',
            'color' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
        ]);

        try {
            $tag = MediaTag::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'color' => $validated['color'] ?? (new MediaTag())->getRandomColor(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tag berjaya dicipta',
                'data' => $tag,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal cipta tag: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Update tag
     */
    public function update(Request $request, MediaTag $tag): JsonResponse
    {
        Gate::authorize('update', $tag);

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:media_tags,name,' . $tag->id,
            'description' => 'nullable|string|max:500',
            'color' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
        ]);

        try {
            $tag->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Tag berjaya dikemaskini',
                'data' => $tag->fresh(),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal kemaskini tag: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Delete tag
     */
    public function destroy(MediaTag $tag): JsonResponse
    {
        Gate::authorize('delete', $tag);

        try {
            // Check jika tag sedang digunakan
            $usageCount = $tag->mediaAssets()->count();
            
            if ($usageCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Tag sedang digunakan oleh {$usageCount} media. Sila buang penggunaan terlebih dahulu.",
                ], 422);
            }

            $tag->delete();

            return response()->json([
                'success' => true,
                'message' => 'Tag berjaya dipadam',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal padam tag: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Search tags for autocomplete
     */
    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => 'nullable|string|max:100',
            'limit' => 'nullable|integer|min:1|max:50',
        ]);

        $query = MediaTag::query();

        if (!empty($validated['q'])) {
            $query->search($validated['q']);
        }

        $tags = $query->popular($validated['limit'] ?? 20)->get();

        return response()->json([
            'success' => true,
            'data' => $tags->map(function ($tag) {
                return [
                    'id' => $tag->id,
                    'name' => $tag->name,
                    'slug' => $tag->slug,
                    'color' => $tag->color,
                    'usage_count' => $tag->usage_count,
                ];
            }),
        ]);
    }

    /**
     * Batch update usage counts
     */
    public function updateUsageCounts(): JsonResponse
    {
        Gate::authorize('update', MediaTag::class);

        try {
            $tags = MediaTag::all();
            $updatedCount = 0;

            foreach ($tags as $tag) {
                $oldCount = $tag->usage_count;
                $tag->updateUsageCount();
                
                if ($tag->usage_count !== $oldCount) {
                    $updatedCount++;
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Berjaya kemaskini {$updatedCount} tag usage counts",
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal kemaskini usage counts: ' . $e->getMessage(),
            ], 422);
        }
    }
}