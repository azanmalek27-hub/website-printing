<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Crypt;

class TwoFactorAuthService
{
    public function generateSecretKey(): string
    {
        // Generate a 32-character base32 secret
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < 32; $i++) {
            $secret .= $chars[random_int(0, 31)];
        }
        return $secret;
    }

    public function getQRCodeUrl(User $user, string $secret): string
    {
        $appName = config('app.name', 'Laravel App');
        $email = $user->email;
        
        // Create Google Authenticator compatible URI
        $uri = "otpauth://totp/{$appName}:{$email}?secret={$secret}&issuer={$appName}";
        
        // Generate QR code URL using Google Charts API
        return "https://chart.googleapis.com/chart?chs=200x200&chld=M|0&cht=qr&chl=" . urlencode($uri);
    }

    public function verifyKey(string $secret, string $oneTimePassword): bool
    {
        // Simple TOTP implementation
        $timeSlice = floor(time() / 30);
        
        // Check current time slice and previous one (for clock drift)
        for ($i = -1; $i <= 1; $i++) {
            if ($this->generateTOTP($secret, $timeSlice + $i) === $oneTimePassword) {
                return true;
            }
        }
        
        return false;
    }

    private function generateTOTP(string $secret, int $timeSlice): string
    {
        // Convert base32 secret to binary
        $secretBinary = $this->base32Decode($secret);
        
        // Pack time slice as 64-bit big-endian
        $time = pack('N*', 0, $timeSlice);
        
        // HMAC-SHA1
        $hash = hash_hmac('sha1', $time, $secretBinary, true);
        
        // Dynamic truncation
        $offset = ord(substr($hash, -1)) & 0x0F;
        $truncated = unpack('N', substr($hash, $offset, 4))[1] & 0x7FFFFFFF;
        
        // Generate 6-digit code
        return str_pad($truncated % 1000000, 6, '0', STR_PAD_LEFT);
    }

    private function base32Decode(string $encoded): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $decoded = '';
        $buffer = 0;
        $bitsLeft = 0;
        
        for ($i = 0; $i < strlen($encoded); $i++) {
            $val = strpos($alphabet, $encoded[$i]);
            if ($val === false) continue;
            
            $buffer = ($buffer << 5) | $val;
            $bitsLeft += 5;
            
            if ($bitsLeft >= 8) {
                $decoded .= chr(($buffer >> ($bitsLeft - 8)) & 0xFF);
                $bitsLeft -= 8;
            }
        }
        
        return $decoded;
    }

    public function enable2FA(User $user, string $secret, array $recoveryCodes): void
    {
        $user->update([
            'two_factor_enabled' => true,
            'two_factor_secret' => Crypt::encrypt($secret),
            'two_factor_recovery_codes' => Crypt::encrypt(json_encode($recoveryCodes)),
            'two_factor_confirmed_at' => now(),
        ]);
    }

    public function disable2FA(User $user): void
    {
        $user->update([
            'two_factor_enabled' => false,
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
            'two_factor_backup_codes' => null,
        ]);
    }

    public function generateRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8));
        }
        return $codes;
    }

    public function useRecoveryCode(User $user, string $code): bool
    {
        if (!$user->two_factor_recovery_codes) {
            return false;
        }

        $recoveryCodes = json_decode(Crypt::decrypt($user->two_factor_recovery_codes), true);
        
        if (($key = array_search($code, $recoveryCodes)) !== false) {
            unset($recoveryCodes[$key]);
            
            $user->update([
                'two_factor_recovery_codes' => Crypt::encrypt(json_encode(array_values($recoveryCodes)))
            ]);
            
            return true;
        }

        return false;
    }

    public function getRecoveryCodes(User $user): array
    {
        if (!$user->two_factor_recovery_codes) {
            return [];
        }

        return json_decode(Crypt::decrypt($user->two_factor_recovery_codes), true);
    }

    public function verify2FA(User $user, string $code): bool
    {
        if (!$user->two_factor_enabled || !$user->two_factor_secret) {
            return false;
        }

        $secret = Crypt::decrypt($user->two_factor_secret);
        
        // First try to verify as a TOTP code
        if ($this->verifyKey($secret, $code)) {
            return true;
        }

        // If TOTP fails, try recovery code
        return $this->useRecoveryCode($user, strtoupper($code));
    }

    public function generateBackupCodes(User $user): array
    {
        $codes = $this->generateRecoveryCodes();
        
        $user->update([
            'two_factor_backup_codes' => Crypt::encrypt(json_encode($codes))
        ]);

        return $codes;
    }
}