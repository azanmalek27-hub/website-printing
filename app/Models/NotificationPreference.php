<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'channel',
        'event_type',
        'enabled',
        'settings'
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'settings' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function getSetting(string $key, mixed $default = null): mixed
    {
        return data_get($this->settings, $key, $default);
    }

    public function setSetting(string $key, mixed $value): void
    {
        $settings = $this->settings ?? [];
        data_set($settings, $key, $value);
        $this->update(['settings' => $settings]);
    }

    // Scopes
    public function scopeEnabled($query)
    {
        return $query->where('enabled', true);
    }

    public function scopeDisabled($query)
    {
        return $query->where('enabled', false);
    }

    public function scopeByChannel($query, string $channel)
    {
        return $query->where('channel', $channel);
    }

    public function scopeByEventType($query, string $eventType)
    {
        return $query->where('event_type', $eventType);
    }

    // Static methods
    public static function isEnabledForUser(int $userId, string $channel, string $eventType): bool
    {
        $preference = self::where('user_id', $userId)
                         ->where('channel', $channel)
                         ->where('event_type', $eventType)
                         ->first();

        return $preference ? $preference->enabled : true; // Default to enabled
    }

    public static function setPreferenceForUser(int $userId, string $channel, string $eventType, bool $enabled, array $settings = []): self
    {
        return self::updateOrCreate(
            [
                'user_id' => $userId,
                'channel' => $channel,
                'event_type' => $eventType
            ],
            [
                'enabled' => $enabled,
                'settings' => $settings
            ]
        );
    }

    public static function getDefaultPreferences(): array
    {
        return [
            // In-app notifications (always enabled)
            ['channel' => 'in_app', 'event_type' => 'order_created', 'enabled' => true],
            ['channel' => 'in_app', 'event_type' => 'order_status_updated', 'enabled' => true],
            ['channel' => 'in_app', 'event_type' => 'artwork_uploaded', 'enabled' => true],
            ['channel' => 'in_app', 'event_type' => 'artwork_approved', 'enabled' => true],
            ['channel' => 'in_app', 'event_type' => 'artwork_rejected', 'enabled' => true],
            ['channel' => 'in_app', 'event_type' => 'payment_received', 'enabled' => true],
            ['channel' => 'in_app', 'event_type' => 'order_completed', 'enabled' => true],
            
            // Email notifications
            ['channel' => 'email', 'event_type' => 'order_created', 'enabled' => true],
            ['channel' => 'email', 'event_type' => 'order_status_updated', 'enabled' => true],
            ['channel' => 'email', 'event_type' => 'artwork_approved', 'enabled' => true],
            ['channel' => 'email', 'event_type' => 'artwork_rejected', 'enabled' => true],
            ['channel' => 'email', 'event_type' => 'payment_received', 'enabled' => false],
            ['channel' => 'email', 'event_type' => 'order_completed', 'enabled' => true],
            
            // SMS notifications (disabled by default)
            ['channel' => 'sms', 'event_type' => 'order_created', 'enabled' => false],
            ['channel' => 'sms', 'event_type' => 'order_status_updated', 'enabled' => false],
            ['channel' => 'sms', 'event_type' => 'artwork_approved', 'enabled' => false],
            ['channel' => 'sms', 'event_type' => 'order_completed', 'enabled' => false],
        ];
    }

    public static function createDefaultPreferencesForUser(int $userId): void
    {
        $defaults = self::getDefaultPreferences();
        
        foreach ($defaults as $preference) {
            self::firstOrCreate(
                [
                    'user_id' => $userId,
                    'channel' => $preference['channel'],
                    'event_type' => $preference['event_type']
                ],
                [
                    'enabled' => $preference['enabled'],
                    'settings' => []
                ]
            );
        }
    }
}