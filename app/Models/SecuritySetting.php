<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecuritySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'description',
        'type',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByKey($query, string $key)
    {
        return $query->where('key', $key);
    }

    public static function get(string $key, $default = null)
    {
        $setting = self::active()->byKey($key)->first();
        
        if (!$setting) {
            return $default;
        }

        return match ($setting->type) {
            'integer' => (int) $setting->value,
            'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode($setting->value, true),
            default => $setting->value
        };
    }

    public static function set(string $key, $value, ?string $description = null, string $type = 'string'): self
    {
        $encodedValue = match ($type) {
            'json' => json_encode($value),
            'boolean' => $value ? '1' : '0',
            default => (string) $value
        };

        return self::updateOrCreate(
            ['key' => $key],
            [
                'value' => $encodedValue,
                'description' => $description,
                'type' => $type,
                'is_active' => true
            ]
        );
    }

    public static function initializeDefaultSettings(): void
    {
        $defaults = [
            'max_login_attempts' => [
                'value' => 5,
                'description' => 'Maximum failed login attempts before account lockout',
                'type' => 'integer'
            ],
            'account_lockout_duration' => [
                'value' => 15,
                'description' => 'Account lockout duration in minutes',
                'type' => 'integer'
            ],
            'session_timeout' => [
                'value' => 30,
                'description' => 'Session timeout in minutes',
                'type' => 'integer'
            ],
            'password_min_length' => [
                'value' => 8,
                'description' => 'Minimum password length',
                'type' => 'integer'
            ],
            'password_require_uppercase' => [
                'value' => true,
                'description' => 'Require uppercase letters in password',
                'type' => 'boolean'
            ],
            'password_require_lowercase' => [
                'value' => true,
                'description' => 'Require lowercase letters in password',
                'type' => 'boolean'
            ],
            'password_require_numbers' => [
                'value' => true,
                'description' => 'Require numbers in password',
                'type' => 'boolean'
            ],
            'password_require_symbols' => [
                'value' => false,
                'description' => 'Require symbols in password',
                'type' => 'boolean'
            ],
            'password_history_count' => [
                'value' => 5,
                'description' => 'Number of previous passwords to remember',
                'type' => 'integer'
            ],
            'password_expiry_days' => [
                'value' => 90,
                'description' => 'Password expiry in days (0 for no expiry)',
                'type' => 'integer'
            ],
            'two_factor_required' => [
                'value' => false,
                'description' => 'Require two-factor authentication for all users',
                'type' => 'boolean'
            ],
            'two_factor_admin_required' => [
                'value' => true,
                'description' => 'Require two-factor authentication for admin users',
                'type' => 'boolean'
            ],
            'ip_whitelist_enabled' => [
                'value' => false,
                'description' => 'Enable IP whitelist filtering',
                'type' => 'boolean'
            ],
            'ip_blacklist_enabled' => [
                'value' => true,
                'description' => 'Enable IP blacklist filtering',
                'type' => 'boolean'
            ],
            'brute_force_detection' => [
                'value' => true,
                'description' => 'Enable brute force attack detection',
                'type' => 'boolean'
            ],
            'brute_force_threshold' => [
                'value' => 10,
                'description' => 'Failed attempts threshold for brute force detection',
                'type' => 'integer'
            ],
            'brute_force_timeframe' => [
                'value' => 5,
                'description' => 'Timeframe in minutes for brute force detection',
                'type' => 'integer'
            ],
            'security_headers_enabled' => [
                'value' => true,
                'description' => 'Enable security headers (HSTS, CSP, etc.)',
                'type' => 'boolean'
            ],
            'maintenance_mode' => [
                'value' => false,
                'description' => 'Enable maintenance mode',
                'type' => 'boolean'
            ],
            'allowed_file_types' => [
                'value' => ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'],
                'description' => 'Allowed file types for uploads',
                'type' => 'json'
            ],
            'max_file_size_mb' => [
                'value' => 10,
                'description' => 'Maximum file size in MB',
                'type' => 'integer'
            ]
        ];

        foreach ($defaults as $key => $config) {
            if (!self::where('key', $key)->exists()) {
                self::set($key, $config['value'], $config['description'], $config['type']);
            }
        }
    }

    public function getTypedValueAttribute()
    {
        return match ($this->type) {
            'integer' => (int) $this->value,
            'boolean' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            'json' => json_decode($this->value, true),
            default => $this->value
        };
    }

    public function getDisplayValueAttribute(): string
    {
        return match ($this->type) {
            'boolean' => $this->typed_value ? 'Yes' : 'No',
            'json' => is_array($this->typed_value) ? implode(', ', $this->typed_value) : json_encode($this->typed_value),
            default => (string) $this->typed_value
        };
    }

    public function getTypeNameAttribute(): string
    {
        return match ($this->type) {
            'string' => 'Text',
            'integer' => 'Number',
            'boolean' => 'Yes/No',
            'json' => 'JSON',
            default => ucfirst($this->type)
        };
    }

    public static function getMaxLoginAttempts(): int
    {
        return self::get('max_login_attempts', 5);
    }

    public static function getAccountLockoutDuration(): int
    {
        return self::get('account_lockout_duration', 15);
    }

    public static function getSessionTimeout(): int
    {
        return self::get('session_timeout', 30);
    }

    public static function isTwoFactorRequired(): bool
    {
        return self::get('two_factor_required', false);
    }

    public static function isTwoFactorAdminRequired(): bool
    {
        return self::get('two_factor_admin_required', true);
    }

    public static function isBruteForceDetectionEnabled(): bool
    {
        return self::get('brute_force_detection', true);
    }

    public static function getBruteForceThreshold(): int
    {
        return self::get('brute_force_threshold', 10);
    }

    public static function getBruteForceTimeframe(): int
    {
        return self::get('brute_force_timeframe', 5);
    }
}