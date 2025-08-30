<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email', 
        'phone',
        'whatsapp_phone',
        'password',
        'tier',
        'token_balance',
        'active',
        'last_login_at',
        'two_factor_enabled',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'two_factor_backup_codes',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_backup_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'token_balance' => 'decimal:2',
            'active' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'two_factor_confirmed_at' => 'datetime',
            'two_factor_recovery_codes' => 'array',
        ];
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'phone', 'tier', 'token_balance', 'active'])
            ->logOnlyDirty();
    }

    // Relationships
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function artworks()
    {
        return $this->hasMany(Artwork::class, 'uploaded_by');
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }

    public function userNotifications()
    {
        return $this->hasMany(UserNotification::class);
    }

    public function notificationPreferences()
    {
        return $this->hasMany(NotificationPreference::class);
    }

    public function artworkFiles()
    {
        return $this->hasMany(ArtworkFile::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByTier($query, string $tier)
    {
        return $query->where('tier', $tier);
    }

    // Mutators & Accessors
    public function getTierNameAttribute(): string
    {
        return match($this->tier) {
            'normal' => 'Normal',
            'classic' => 'Classic',
            'gold' => 'Gold',
            'premium' => 'Premium',
            default => 'Normal'
        };
    }

    public function getTierDiscountPercentAttribute(): float
    {
        return match($this->tier) {
            'classic' => 5.0,
            'gold' => 10.0,
            'premium' => 15.0,
            default => 0.0
        };
    }

    // Helper methods
    public function canPurchase(float $amount): bool
    {
        return $this->token_balance >= $amount;
    }

    public function deductTokens(float $amount): bool
    {
        if (!$this->canPurchase($amount)) {
            return false;
        }

        $this->decrement('token_balance', $amount);
        return true;
    }

    public function addTokens(float $amount): void
    {
        $this->increment('token_balance', $amount);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isStaff(): bool
    {
        return $this->hasRole(['admin', 'staff']);
    }

    public function isCustomer(): bool
    {
        return $this->hasRole('customer');
    }
}