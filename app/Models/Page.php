<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Page extends Model
{
    protected $table = 'page_status';

    protected $fillable = [
        'route_name',
        'page_url',
        'page_title',
        'status',
        'is_managed',
        'message',
        'allowed_ips',
        'allowed_roles',
        'blocked_at',
        'blocked_by'
    ];

    protected $casts = [
        'allowed_ips' => 'array',
        'allowed_roles' => 'array',
        'blocked_at' => 'datetime',
        'is_managed' => 'boolean'
    ];

    public function blockedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'blocked_by');
    }

    public function pageActions(): HasMany
    {
        return $this->hasMany(PageAction::class, 'page_id');
    }

    public function latestAction(): HasMany
    {
        return $this->hasMany(PageAction::class, 'page_id')->latest();
    }

    // Status helper methods
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isBlocked(): bool
    {
        return $this->status === 'blocked';
    }

    public function isMaintenance(): bool
    {
        return $this->status === 'maintenance';
    }

    public function isConstruction(): bool
    {
        return $this->status === 'construction';
    }

    public function isArchived(): bool
    {
        return $this->status === 'archived';
    }

    public function isAccessible(?string $ip = null, ?User $user = null): bool
    {
        if ($this->status === 'active') {
            return true;
        }

        // Check allowed IPs
        if ($ip && $this->allowed_ips && in_array($ip, $this->allowed_ips)) {
            return true;
        }

        // Check allowed roles
        if ($user && $this->allowed_roles) {
            $userRoles = $user->roles->pluck('name')->toArray();
            if (array_intersect($userRoles, $this->allowed_roles)) {
                return true;
            }
        }

        return false;
    }

    public function getStatusDisplayAttribute(): string
    {
        return match($this->status) {
            'active' => 'Active',
            'blocked' => 'Blocked',
            'maintenance' => 'Under Maintenance',
            'construction' => 'Under Construction',
            'archived' => 'Archived',
            default => 'Unknown'
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'active' => 'green',
            'blocked' => 'red',
            'maintenance' => 'yellow',
            'construction' => 'orange',
            'archived' => 'gray',
            default => 'gray'
        };
    }

    // Scopes
    public function scopeManaged($query)
    {
        return $query->where('is_managed', true);
    }

    public function scopeUnmanaged($query)
    {
        return $query->where('is_managed', false);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeBlocked($query)
    {
        return $query->whereIn('status', ['blocked', 'maintenance', 'construction', 'archived']);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearchable($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('page_title', 'LIKE', "%{$search}%")
              ->orWhere('route_name', 'LIKE', "%{$search}%")
              ->orWhere('page_url', 'LIKE', "%{$search}%");
        });
    }
}