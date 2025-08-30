<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ArtworkFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_item_id',
        'user_id',
        'original_name',
        'file_path',
        'file_type',
        'mime_type',
        'file_size',
        'dimensions',
        'status',
        'admin_notes',
        'revision_notes',
        'is_print_ready',
        'thumbnail_path',
        'preview_path',
        'metadata'
    ];

    protected $casts = [
        'dimensions' => 'array',
        'metadata' => 'array',
        'is_print_ready' => 'boolean',
        'file_size' => 'integer'
    ];

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->hasOneThrough(Order::class, OrderItem::class, 'id', 'id', 'order_item_id', 'order_id');
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            $bytes = $bytes . ' bytes';
        } else {
            $bytes = '1 byte';
        }
        return $bytes;
    }

    public function getDimensionsFormattedAttribute(): ?string
    {
        if (!$this->dimensions) {
            return null;
        }

        $width = $this->dimensions['width'] ?? null;
        $height = $this->dimensions['height'] ?? null;
        $dpi = $this->dimensions['dpi'] ?? null;

        if ($width && $height) {
            $result = "{$width} × {$height} px";
            if ($dpi) {
                $result .= " ({$dpi} DPI)";
            }
            return $result;
        }

        return null;
    }

    public function getFileUrlAttribute(): string
    {
        return Storage::url($this->file_path);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail_path ? Storage::url($this->thumbnail_path) : null;
    }

    public function getPreviewUrlAttribute(): ?string
    {
        return $this->preview_path ? Storage::url($this->preview_path) : null;
    }

    public function isImage(): bool
    {
        return strpos($this->mime_type, 'image/') === 0;
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function needsRevision(): bool
    {
        return $this->status === 'revision_needed';
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopePrintReady($query)
    {
        return $query->where('is_print_ready', true);
    }

    public function scopeImages($query)
    {
        return $query->where('mime_type', 'like', 'image/%');
    }

    public function scopePdfs($query)
    {
        return $query->where('mime_type', 'application/pdf');
    }
}