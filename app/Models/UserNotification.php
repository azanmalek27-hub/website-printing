<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class UserNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'icon',
        'action_data',
        'is_read',
        'is_important',
        'category',
        'related_id',
        'related_type',
        'expires_at'
    ];

    protected $casts = [
        'action_data' => 'array',
        'is_read' => 'boolean',
        'is_important' => 'boolean',
        'expires_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function related()
    {
        if ($this->related_type && $this->related_id) {
            return $this->morphTo('related', 'related_type', 'related_id');
        }
        return null;
    }

    public function markAsRead(): void
    {
        $this->update(['is_read' => true]);
    }

    public function markAsUnread(): void
    {
        $this->update(['is_read' => false]);
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'success' => 'green',
            'info' => 'blue',
            'warning' => 'yellow',
            'error' => 'red',
            default => 'gray'
        };
    }

    public function getTypeIconAttribute(): string
    {
        if ($this->icon) {
            return $this->icon;
        }

        return match($this->type) {
            'success' => 'fas fa-check-circle',
            'info' => 'fas fa-info-circle',
            'warning' => 'fas fa-exclamation-triangle',
            'error' => 'fas fa-times-circle',
            default => 'fas fa-bell'
        };
    }

    public function getCategoryIconAttribute(): string
    {
        return match($this->category) {
            'order' => 'fas fa-shopping-cart',
            'payment' => 'fas fa-credit-card',
            'artwork' => 'fas fa-images',
            'system' => 'fas fa-cog',
            'account' => 'fas fa-user',
            default => 'fas fa-bell'
        };
    }

    public function getTimeAgoAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    public function scopeImportant($query)
    {
        return $query->where('is_important', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Static helper methods
    public static function createForUser(int $userId, array $data): self
    {
        return self::create(array_merge($data, ['user_id' => $userId]));
    }

    public static function createOrderNotification(int $userId, Order $order, string $title, string $message, string $type = 'info'): self
    {
        return self::createForUser($userId, [
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'category' => 'order',
            'related_id' => $order->id,
            'related_type' => Order::class,
        ]);
    }

    public static function createArtworkNotification(int $userId, ArtworkFile $artworkFile, string $title, string $message, string $type = 'info'): self
    {
        return self::createForUser($userId, [
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'category' => 'artwork',
            'related_id' => $artworkFile->id,
            'related_type' => ArtworkFile::class,
        ]);
    }

    public static function createSystemNotification(int $userId, string $title, string $message, string $type = 'info'): self
    {
        return self::createForUser($userId, [
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'category' => 'system',
        ]);
    }

    public static function markAllAsReadForUser(int $userId): int
    {
        return self::where('user_id', $userId)
                   ->where('is_read', false)
                   ->update(['is_read' => true]);
    }

    public static function deleteExpiredForUser(int $userId): int
    {
        return self::where('user_id', $userId)
                   ->where('expires_at', '<=', now())
                   ->delete();
    }
}