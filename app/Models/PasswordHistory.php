<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Hash;

class PasswordHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'password_hash'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeRecent($query, int $count = 5)
    {
        return $query->orderBy('created_at', 'desc')->limit($count);
    }

    public static function addPasswordHistory(int $userId, string $password): void
    {
        self::create([
            'user_id' => $userId,
            'password_hash' => Hash::make($password)
        ]);

        self::cleanupOldPasswords($userId);
    }

    public static function isPasswordUsedBefore(int $userId, string $password): bool
    {
        $historyCount = SecuritySetting::get('password_history_count', 5);
        
        $recentPasswords = self::forUser($userId)
                              ->recent($historyCount)
                              ->get();

        foreach ($recentPasswords as $passwordRecord) {
            if (Hash::check($password, $passwordRecord->password_hash)) {
                return true;
            }
        }

        return false;
    }

    private static function cleanupOldPasswords(int $userId): void
    {
        $historyCount = SecuritySetting::get('password_history_count', 5);
        
        $oldPasswords = self::forUser($userId)
                           ->orderBy('created_at', 'desc')
                           ->skip($historyCount)
                           ->get();

        foreach ($oldPasswords as $oldPassword) {
            $oldPassword->delete();
        }
    }

    public static function clearUserHistory(int $userId): void
    {
        self::where('user_id', $userId)->delete();
    }

    public static function getPasswordAge(int $userId): ?int
    {
        $latestPassword = self::forUser($userId)
                             ->orderBy('created_at', 'desc')
                             ->first();

        if (!$latestPassword) {
            return null;
        }

        return $latestPassword->created_at->diffInDays(now());
    }

    public static function isPasswordExpired(int $userId): bool
    {
        $expiryDays = SecuritySetting::get('password_expiry_days', 90);
        
        if ($expiryDays <= 0) {
            return false; // Password expiry disabled
        }

        $passwordAge = self::getPasswordAge($userId);
        
        if ($passwordAge === null) {
            return false; // No password history, assume not expired
        }

        return $passwordAge >= $expiryDays;
    }

    public static function getDaysUntilExpiry(int $userId): ?int
    {
        $expiryDays = SecuritySetting::get('password_expiry_days', 90);
        
        if ($expiryDays <= 0) {
            return null; // Password expiry disabled
        }

        $passwordAge = self::getPasswordAge($userId);
        
        if ($passwordAge === null) {
            return $expiryDays; // No password history, assume full period remaining
        }

        $daysRemaining = $expiryDays - $passwordAge;
        
        return max(0, $daysRemaining);
    }

    public function getAgeInDaysAttribute(): int
    {
        return $this->created_at->diffInDays(now());
    }

    public function getCreatedHumanAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }
}