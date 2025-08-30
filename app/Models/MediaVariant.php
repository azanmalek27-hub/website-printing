<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MediaVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'media_id',
        'variant_key',
        'format',
        'width',
        'height',
        'path',
        'size_bytes',
        'quality',
    ];

    protected $casts = [
        'width' => 'integer',
        'height' => 'integer',
        'size_bytes' => 'integer',
        'quality' => 'integer',
    ];

    // Available variant keys
    const VARIANT_KEYS = [
        'thumb' => 256,   // 256px width
        'small' => 640,   // 640px width  
        'medium' => 1280, // 1280px width
        'large' => 1920,  // 1920px width
    ];

    // Supported formats
    const FORMATS = ['jpg', 'webp', 'avif'];

    public function mediaAsset(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'media_id');
    }

    public function getUrl(): string
    {
        return Storage::disk($this->mediaAsset->storage_disk)->url($this->path);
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

    public function getVariantLabel(): string
    {
        $labels = [
            'thumb' => 'Gambar kecil',
            'small' => 'Kecil',
            'medium' => 'Sederhana', 
            'large' => 'Besar',
        ];
        
        return $labels[$this->variant_key] ?? ucfirst($this->variant_key);
    }

    public function getFormatLabel(): string
    {
        return strtoupper($this->format);
    }
}