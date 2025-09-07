<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Artwork extends Model
{
    protected $fillable = [
        'order_item_id',
        'original_name',
        'disk',
        'path',
        'size_bytes',
        'mime_type',
        'checksum',
        'version',
        'uploaded_by',
        'status',
        'rejection_reason'
    ];

    protected $casts = [
        'metadata' => 'array'
    ];

    public function getUrl()
    {
        return Storage::url($this->path);
    }

    public function getThumbnailUrl()
    {
        if ($this->thumbnail_path) {
            return Storage::url($this->thumbnail_path);
        }
        return $this->getUrl();
    }

    public function getSizeFormatted()
    {
        $size = $this->size_bytes;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }
        
        return round($size, 2) . ' ' . $units[$i];
    }

    public function getSizeMb()
    {
        return round($this->size_bytes / 1024 / 1024, 2);
    }
}
