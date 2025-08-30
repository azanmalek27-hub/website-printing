<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageAction extends Model
{
    protected $fillable = [
        'page_id',
        'action',
        'performed_by',
        'notes',
        'previous_data',
        'new_data'
    ];

    protected $casts = [
        'previous_data' => 'array',
        'new_data' => 'array'
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'page_id');
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function getActionDisplayAttribute(): string
    {
        return match($this->action) {
            'activate' => 'Activated',
            'block' => 'Blocked',
            'maintenance' => 'Set to Maintenance',
            'construction' => 'Set to Construction',
            'archive' => 'Archived',
            'deactivate' => 'Deactivated',
            default => ucfirst($this->action)
        };
    }

    public function getActionColorAttribute(): string
    {
        return match($this->action) {
            'activate' => 'green',
            'block' => 'red',
            'maintenance' => 'yellow',
            'construction' => 'orange',
            'archive', 'deactivate' => 'gray',
            default => 'blue'
        };
    }
}