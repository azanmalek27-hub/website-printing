<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MediaVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'media_id',
        'version_number',
        'action',
        'original_path',
        'metadata_snapshot',
        'changes',
        'reason',
        'changed_by',
    ];

    protected $casts = [
        'version_number' => 'integer',
        'metadata_snapshot' => 'array',
        'changes' => 'array',
    ];

    // Available actions
    const ACTIONS = [
        'created' => 'Dicipta',
        'replaced' => 'Diganti',
        'metadata_updated' => 'Metadata dikemaskini',
        'restored' => 'Dipulihkan',
    ];

    public function mediaAsset(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'media_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function getPreviousVersionUrl(): ?string
    {
        if (!$this->original_path) {
            return null;
        }

        return Storage::disk($this->mediaAsset->storage_disk)->url($this->original_path);
    }

    public function getActionLabel(): string
    {
        return self::ACTIONS[$this->action] ?? ucfirst($this->action);
    }

    public function getChangesSummary(): string
    {
        if (!$this->changes) {
            return 'Tiada perubahan dicatat';
        }

        $changes = $this->changes;
        $summary = [];

        foreach ($changes as $field => $change) {
            if (isset($change['old']) && isset($change['new'])) {
                $summary[] = ucfirst($field) . ' ditukar dari "' . $change['old'] . '" kepada "' . $change['new'] . '"';
            } else {
                $summary[] = ucfirst($field) . ' diubah';
            }
        }

        return implode(', ', $summary);
    }

    public function canRollback(): bool
    {
        return $this->action === 'replaced' && 
               $this->original_path && 
               Storage::disk($this->mediaAsset->storage_disk)->exists($this->original_path);
    }
}