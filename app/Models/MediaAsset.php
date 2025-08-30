<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaAsset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'title',
        'original_filename',
        'ext',
        'mime',
        'size_bytes',
        'width',
        'height',
        'checksum_sha256',
        'storage_disk',
        'storage_dir',
        'original_path',
        'alt_text',
        'caption',
        'credit',
        'licence',
        'source_url',
        'focal_x',
        'focal_y',
        'dominant_colors',
        'exif_data',
        'is_active',
        'virus_scan_status',
        'virus_scanned_at',
        'created_by',
    ];

    protected $casts = [
        'dominant_colors' => 'array',
        'exif_data' => 'array',
        'focal_x' => 'decimal:2',
        'focal_y' => 'decimal:2',
        'is_active' => 'boolean',
        'virus_scanned_at' => 'datetime',
        'size_bytes' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = Str::uuid();
            }
        });
    }

    // Relationships
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(MediaVariant::class, 'media_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(MediaTag::class, 'media_asset_tag', 'media_id', 'tag_id')
                    ->withTimestamps();
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(MediaAttachment::class, 'media_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(MediaVersion::class, 'media_id')->orderByDesc('version_number');
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(MediaCollection::class, 'media_collection_asset', 'media_id', 'collection_id')
                    ->withPivot('sort_order')
                    ->withTimestamps();
    }

    // Helper methods
    public function getOriginalUrl(): string
    {
        return Storage::disk($this->storage_disk)->url($this->original_path);
    }

    public function getVariantUrl(string $variantKey, string $format = 'webp'): ?string
    {
        $variant = $this->variants()
                       ->where('variant_key', $variantKey)
                       ->where('format', $format)
                       ->first();

        if ($variant) {
            return Storage::disk($this->storage_disk)->url($variant->path);
        }

        // Fallback to original if variant not found
        if ($this->isImage()) {
            return $this->getOriginalUrl();
        }

        return null;
    }

    public function getResponsiveUrls(): array
    {
        $urls = [];
        $variants = $this->variants()->get();

        foreach ($variants as $variant) {
            if (!isset($urls[$variant->format])) {
                $urls[$variant->format] = [];
            }
            
            $urls[$variant->format][$variant->variant_key] = [
                'url' => Storage::disk($this->storage_disk)->url($variant->path),
                'width' => $variant->width,
                'height' => $variant->height,
            ];
        }

        return $urls;
    }

    public function getSizeFormatted(): string
    {
        $bytes = $this->size_bytes;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getDimensionsText(): string
    {
        if (!$this->width || !$this->height) {
            return 'Tiada dimensi';
        }
        
        return $this->width . ' × ' . $this->height . ' piksel';
    }

    public function getUsageCount(): int
    {
        return $this->attachments()->count();
    }

    public function getUsageDetails(): array
    {
        return $this->attachments()
                   ->with(['attachable'])
                   ->get()
                   ->groupBy('attachable_type')
                   ->map(function ($attachments, $type) {
                       return [
                           'type' => class_basename($type),
                           'count' => $attachments->count(),
                           'items' => $attachments->map(function ($attachment) {
                               $attachable = $attachment->attachable;
                               return [
                                   'id' => $attachable->id,
                                   'title' => $attachable->title ?? $attachable->name ?? 'Tiada tajuk',
                                   'slot' => $attachment->slot,
                               ];
                           }),
                       ];
                   })->toArray();
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime, 'image/');
    }

    public function isVideo(): bool
    {
        return str_starts_with($this->mime, 'video/');
    }

    public function isPdf(): bool
    {
        return $this->mime === 'application/pdf';
    }

    public function isVirusSafe(): bool
    {
        return $this->virus_scan_status === 'clean';
    }

    // Scopes
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeImages(Builder $query): Builder
    {
        return $query->where('mime', 'like', 'image/%');
    }

    public function scopeVideos(Builder $query): Builder
    {
        return $query->where('mime', 'like', 'video/%');
    }

    public function scopeByTag(Builder $query, string $tagSlug): Builder
    {
        return $query->whereHas('tags', function ($q) use ($tagSlug) {
            $q->where('slug', $tagSlug);
        });
    }

    public function scopeUsed(Builder $query): Builder
    {
        return $query->whereHas('attachments');
    }

    public function scopeUnused(Builder $query): Builder
    {
        return $query->whereDoesntHave('attachments');
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('alt_text', 'like', "%{$search}%")
              ->orWhere('caption', 'like', "%{$search}%")
              ->orWhere('original_filename', 'like', "%{$search}%");
        });
    }

    public function scopeByMimeType(Builder $query, array $mimeTypes): Builder
    {
        return $query->whereIn('mime', $mimeTypes);
    }

    public function scopeBySize(Builder $query, int $minBytes = null, int $maxBytes = null): Builder
    {
        if ($minBytes !== null) {
            $query->where('size_bytes', '>=', $minBytes);
        }
        
        if ($maxBytes !== null) {
            $query->where('size_bytes', '<=', $maxBytes);
        }
        
        return $query;
    }

    public function scopeByDimensions(Builder $query, int $minWidth = null, int $minHeight = null): Builder
    {
        if ($minWidth !== null) {
            $query->where('width', '>=', $minWidth);
        }
        
        if ($minHeight !== null) {
            $query->where('height', '>=', $minHeight);
        }
        
        return $query;
    }

    // Route model binding menggunakan UUID
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}