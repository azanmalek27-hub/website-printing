<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IpAccessControl extends Model
{
    use HasFactory;

    protected $fillable = [
        'ip_address',
        'type',
        'scope',
        'reason',
        'active',
        'expires_at',
        'created_by'
    ];

    protected $casts = [
        'active' => 'boolean',
        'expires_at' => 'datetime'
    ];

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    });
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }

    public function scopeWhitelist($query)
    {
        return $query->where('type', 'whitelist');
    }

    public function scopeBlacklist($query)
    {
        return $query->where('type', 'blacklist');
    }

    public function scopeForScope($query, string $scope)
    {
        return $query->where(function ($q) use ($scope) {
            $q->where('scope', $scope)->orWhere('scope', 'all');
        });
    }

    public function scopeForIp($query, string $ipAddress)
    {
        return $query->where('ip_address', $ipAddress);
    }

    public static function isIpWhitelisted(string $ipAddress, string $scope = 'all'): bool
    {
        return self::active()
                   ->whitelist()
                   ->forScope($scope)
                   ->forIp($ipAddress)
                   ->exists();
    }

    public static function isIpBlacklisted(string $ipAddress, string $scope = 'all'): bool
    {
        return self::active()
                   ->blacklist()
                   ->forScope($scope)
                   ->forIp($ipAddress)
                   ->exists();
    }

    public static function addToWhitelist(
        string $ipAddress,
        string $scope = 'all',
        ?string $reason = null,
        ?\DateTime $expiresAt = null,
        ?int $createdBy = null
    ): self {
        return self::create([
            'ip_address' => $ipAddress,
            'type' => 'whitelist',
            'scope' => $scope,
            'reason' => $reason,
            'active' => true,
            'expires_at' => $expiresAt,
            'created_by' => $createdBy ?? auth()->id()
        ]);
    }

    public static function addToBlacklist(
        string $ipAddress,
        string $scope = 'all',
        ?string $reason = null,
        ?\DateTime $expiresAt = null,
        ?int $createdBy = null
    ): self {
        return self::create([
            'ip_address' => $ipAddress,
            'type' => 'blacklist',
            'scope' => $scope,
            'reason' => $reason,
            'active' => true,
            'expires_at' => $expiresAt,
            'created_by' => $createdBy ?? auth()->id()
        ]);
    }

    public static function removeFromList(string $ipAddress, string $type, string $scope = 'all'): void
    {
        self::where('ip_address', $ipAddress)
            ->where('type', $type)
            ->where('scope', $scope)
            ->update(['active' => false]);
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function getTypeNameAttribute(): string
    {
        return match ($this->type) {
            'whitelist' => 'Whitelist',
            'blacklist' => 'Blacklist',
            default => $this->type
        };
    }

    public function getScopeNameAttribute(): string
    {
        return match ($this->scope) {
            'admin' => 'Admin Only',
            'user' => 'User Only',
            'all' => 'All Access',
            default => $this->scope
        };
    }

    public function getStatusAttribute(): string
    {
        if (!$this->active) {
            return 'Inactive';
        }
        
        if ($this->isExpired()) {
            return 'Expired';
        }
        
        return 'Active';
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->getStatusAttribute()) {
            'Active' => 'text-green-600',
            'Inactive' => 'text-gray-600',
            'Expired' => 'text-red-600',
            default => 'text-gray-600'
        };
    }

    public function getTypeClassAttribute(): string
    {
        return match ($this->type) {
            'whitelist' => 'text-green-600 bg-green-100',
            'blacklist' => 'text-red-600 bg-red-100',
            default => 'text-gray-600 bg-gray-100'
        };
    }
}