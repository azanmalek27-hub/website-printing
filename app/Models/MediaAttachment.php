<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Builder;

class MediaAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'media_id',
        'attachable_type',
        'attachable_id', 
        'slot',
        'sort_order',
        'meta',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'meta' => 'array',
    ];

    // Common slots untuk berbagai entiti
    const SLOTS = [
        // Product slots
        'cover' => 'Gambar Utama',
        'gallery' => 'Galeri',
        'variant' => 'Variasi',
        
        // Homepage/Banner slots
        'hero' => 'Hero Banner',
        'banner' => 'Banner',
        'carousel' => 'Carousel',
        
        // Blog/Content slots
        'thumbnail' => 'Gambar Kecil',
        'featured' => 'Gambar Utama',
        'inline' => 'Dalam Kandungan',
        
        // General slots
        'icon' => 'Ikon',
        'logo' => 'Logo',
        'background' => 'Latar Belakang',
    ];

    public function mediaAsset(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'media_id');
    }

    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getSlotLabel(): string
    {
        return self::SLOTS[$this->slot] ?? ucfirst($this->slot);
    }

    public function getAttachableTitle(): string
    {
        $attachable = $this->attachable;
        
        if (!$attachable) {
            return 'Entiti tidak wujud';
        }

        // Try common title/name attributes
        return $attachable->title ?? 
               $attachable->name ?? 
               $attachable->subject ?? 
               class_basename($attachable) . ' #' . $attachable->id;
    }

    public function getAttachableType(): string
    {
        $typeMap = [
            'App\Models\Product' => 'Produk',
            'App\Models\BlogPost' => 'Blog',
            'App\Models\Page' => 'Halaman',
            'App\Models\Banner' => 'Banner',
            'App\Models\Category' => 'Kategori',
        ];

        return $typeMap[$this->attachable_type] ?? class_basename($this->attachable_type);
    }

    public function scopeBySlot(Builder $query, string $slot): Builder
    {
        return $query->where('slot', $slot);
    }

    public function scopeByAttachable(Builder $query, string $type, int $id): Builder
    {
        return $query->where('attachable_type', $type)
                    ->where('attachable_id', $id);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('created_at');
    }
}