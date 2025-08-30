<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TwoFactorAuth extends Model
{
    use HasFactory;

    protected $table = 'two_factor_auth';

    protected $fillable = [
        'user_id',
        'enabled',
        'secret',
        'recovery_codes',
        'enabled_at',
        'last_used_at'
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'recovery_codes' => 'array',
        'enabled_at' => 'datetime',
        'last_used_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeEnabled($query)
    {
        return $query->where('enabled', true);
    }

    public function scopeDisabled($query)
    {
        return $query->where('enabled', false);
    }

    public static function generateSecret(): string
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < 32; $i++) {
            $secret .= $characters[random_int(0, 31)];
        }
        return $secret;
    }

    public static function generateRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(bin2hex(random_bytes(5)));
        }
        return $codes;
    }

    public function enable(): void
    {
        $this->update([
            'enabled' => true,
            'enabled_at' => now()
        ]);
    }

    public function disable(): void
    {
        $this->update([
            'enabled' => false,
            'secret' => null,
            'recovery_codes' => null,
            'enabled_at' => null
        ]);
    }

    public function regenerateRecoveryCodes(): void
    {
        $this->update([
            'recovery_codes' => self::generateRecoveryCodes()
        ]);
    }

    public function useRecoveryCode(string $code): bool
    {
        $codes = $this->recovery_codes ?? [];
        $codeIndex = array_search(strtoupper($code), $codes);
        
        if ($codeIndex !== false) {
            unset($codes[$codeIndex]);
            $this->update(['recovery_codes' => array_values($codes)]);
            $this->recordUsage();
            return true;
        }
        
        return false;
    }

    public function recordUsage(): void
    {
        $this->update(['last_used_at' => now()]);
    }

    public function verifyCode(string $code): bool
    {
        if (!$this->enabled || !$this->secret) {
            return false;
        }

        $timeSlice = floor(time() / 30);
        
        for ($i = -2; $i <= 2; $i++) {
            $calculatedCode = $this->generateTotpCode($timeSlice + $i);
            if (hash_equals($calculatedCode, $code)) {
                $this->recordUsage();
                return true;
            }
        }

        return false;
    }

    private function generateTotpCode(int $timeSlice): string
    {
        $key = base32_decode($this->secret);
        $time = pack('N*', 0) . pack('N*', $timeSlice);
        $hash = hash_hmac('sha1', $time, $key, true);
        $offset = ord($hash[19]) & 0xF;
        $code = (
            ((ord($hash[$offset + 0]) & 0x7F) << 24) |
            ((ord($hash[$offset + 1]) & 0xFF) << 16) |
            ((ord($hash[$offset + 2]) & 0xFF) << 8) |
            (ord($hash[$offset + 3]) & 0xFF)
        ) % 1000000;
        
        return str_pad($code, 6, '0', STR_PAD_LEFT);
    }

    public function getQrCodeUrl(): string
    {
        $appName = config('app.name', 'Laravel');
        $email = $this->user->email;
        $secret = $this->secret;
        
        $qrCodeUrl = "otpauth://totp/{$appName}:{$email}?secret={$secret}&issuer={$appName}";
        
        return "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qrCodeUrl);
    }

    public function getRemainingRecoveryCodesCount(): int
    {
        return count($this->recovery_codes ?? []);
    }

    public function getStatusAttribute(): string
    {
        return $this->enabled ? 'Enabled' : 'Disabled';
    }

    public function getStatusClassAttribute(): string
    {
        return $this->enabled ? 'text-green-600' : 'text-gray-600';
    }
}

if (!function_exists('base32_decode')) {
    function base32_decode(string $input): string
    {
        $input = strtoupper($input);
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $output = '';
        
        $input = str_replace('=', '', $input);
        $inputLength = strlen($input);
        
        for ($i = 0; $i < $inputLength; $i += 8) {
            $chunk = substr($input, $i, 8);
            $chunkLength = strlen($chunk);
            
            $binaryString = '';
            for ($j = 0; $j < $chunkLength; $j++) {
                $char = $chunk[$j];
                $index = strpos($alphabet, $char);
                if ($index !== false) {
                    $binaryString .= str_pad(decbin($index), 5, '0', STR_PAD_LEFT);
                }
            }
            
            for ($j = 0; $j < floor(strlen($binaryString) / 8); $j++) {
                $byte = substr($binaryString, $j * 8, 8);
                if (strlen($byte) === 8) {
                    $output .= chr(bindec($byte));
                }
            }
        }
        
        return $output;
    }
}