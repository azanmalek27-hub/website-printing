<?php

namespace App\Models\Traits;

use App\Models\MediaAttachment;
use App\Models\MediaAsset;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Collection;

trait HasMediaAttachments
{
    /**
     * Polimorfik relationship ke media attachments
     */
    public function mediaAttachments(): MorphMany
    {
        return $this->morphMany(MediaAttachment::class, 'attachable')
                   ->with('mediaAsset');
    }

    /**
     * Dapatkan media untuk slot tertentu
     */
    public function getMediaBySlot(string $slot): Collection
    {
        return $this->mediaAttachments()
                   ->where('slot', $slot)
                   ->ordered()
                   ->get()
                   ->pluck('mediaAsset')
                   ->filter();
    }

    /**
     * Dapatkan media utama (cover/featured) untuk entiti
     */
    public function getMainMedia(): ?MediaAsset
    {
        $mainSlots = ['cover', 'featured', 'thumbnail', 'hero'];
        
        foreach ($mainSlots as $slot) {
            $media = $this->getMediaBySlot($slot)->first();
            if ($media) {
                return $media;
            }
        }

        // Jika tiada main slot, ambil yang pertama sahaja
        return $this->mediaAttachments()->first()?->mediaAsset;
    }

    /**
     * Attach media ke entiti untuk slot tertentu
     */
    public function attachMedia(
        MediaAsset|int $media, 
        string $slot, 
        int $sortOrder = 0, 
        array $meta = []
    ): MediaAttachment {
        $mediaId = $media instanceof MediaAsset ? $media->id : $media;

        return $this->mediaAttachments()->create([
            'media_id' => $mediaId,
            'slot' => $slot,
            'sort_order' => $sortOrder,
            'meta' => $meta,
        ]);
    }

    /**
     * Detach media dari entiti
     */
    public function detachMedia(MediaAsset|int $media, string $slot = null): int
    {
        $mediaId = $media instanceof MediaAsset ? $media->id : $media;
        
        $query = $this->mediaAttachments()->where('media_id', $mediaId);
        
        if ($slot) {
            $query->where('slot', $slot);
        }

        return $query->delete();
    }

    /**
     * Sync media untuk slot tertentu (ganti semua media dalam slot)
     */
    public function syncMediaForSlot(string $slot, array $mediaIds): void
    {
        // Buang semua media lama untuk slot ini
        $this->mediaAttachments()->where('slot', $slot)->delete();

        // Tambah media baru
        foreach ($mediaIds as $index => $mediaId) {
            $this->attachMedia($mediaId, $slot, $index);
        }
    }

    /**
     * Semak sama ada entiti ini mempunyai media
     */
    public function hasMedia(string $slot = null): bool
    {
        $query = $this->mediaAttachments();
        
        if ($slot) {
            $query->where('slot', $slot);
        }

        return $query->exists();
    }

    /**
     * Dapatkan URL gambar utama dengan fallback
     */
    public function getMainImageUrl(string $variant = 'medium', string $format = 'webp'): ?string
    {
        $mainMedia = $this->getMainMedia();
        
        if (!$mainMedia) {
            return null;
        }

        return $mainMedia->getVariantUrl($variant, $format) ?? $mainMedia->getOriginalUrl();
    }

    /**
     * Dapatkan semua media yang digunakan oleh entiti ini
     */
    public function getAllMedia(): Collection
    {
        return $this->mediaAttachments()
                   ->with('mediaAsset.variants')
                   ->get()
                   ->pluck('mediaAsset')
                   ->filter();
    }

    /**
     * Dapatkan ringkasan penggunaan media untuk entiti ini
     */
    public function getMediaSummary(): array
    {
        $attachments = $this->mediaAttachments()
                           ->with('mediaAsset')
                           ->get()
                           ->groupBy('slot');

        return $attachments->map(function ($slotAttachments, $slot) {
            return [
                'slot' => $slot,
                'slot_label' => MediaAttachment::SLOTS[$slot] ?? ucfirst($slot),
                'count' => $slotAttachments->count(),
                'media' => $slotAttachments->map(function ($attachment) {
                    return [
                        'id' => $attachment->mediaAsset->id,
                        'uuid' => $attachment->mediaAsset->uuid,
                        'title' => $attachment->mediaAsset->title,
                        'thumbnail_url' => $attachment->mediaAsset->getVariantUrl('thumb'),
                    ];
                }),
            ];
        })->toArray();
    }

    /**
     * Boot trait - setup event listeners
     */
    public static function bootHasMediaAttachments(): void
    {
        // Bersihkan media attachments apabila model dipadam
        static::deleting(function ($model) {
            if (method_exists($model, 'isForceDeleting') && !$model->isForceDeleting()) {
                // Soft delete - biarkan attachments kekal untuk restore
                return;
            }
            
            // Hard delete - buang semua attachments
            $model->mediaAttachments()->delete();
        });
    }
}