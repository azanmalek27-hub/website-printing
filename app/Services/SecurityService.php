<?php

namespace App\Services;

use App\Models\LoginAttempt;
use App\Models\SecurityEvent;
use App\Models\IpAccessControl;
use App\Models\SecuritySetting;
use App\Models\UserSession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SecurityService
{
    public function __construct(
        private NotificationService $notificationService
    ) {}

    public function recordLoginAttempt(
        string $email,
        string $type = 'login',
        bool $successful = false,
        ?string $failureReason = null,
        ?Request $request = null
    ): LoginAttempt {
        $request = $request ?? request();
        
        $attempt = LoginAttempt::recordAttempt(
            $request->ip(),
            $email,
            $request->userAgent(),
            $type,
            $successful,
            $failureReason
        );

        if (!$successful) {
            $this->handleFailedLogin($email, $type, $request);
        }

        return $attempt;
    }

    public function handleFailedLogin(string $email, string $type, Request $request): void
    {
        $ipAddress = $request->ip();
        $maxAttempts = SecuritySetting::getMaxLoginAttempts();
        
        $user = User::where('email', $email)->first();
        
        if ($user) {
            $user->increment('failed_login_attempts');
            
            if ($user->failed_login_attempts >= $maxAttempts) {
                $this->lockAccount($user);
            }
        }

        $failedAttemptsIp = LoginAttempt::getFailedAttemptsForIp($ipAddress, 15);
        $failedAttemptsEmail = LoginAttempt::getFailedAttemptsForEmail($email, 15);

        if ($failedAttemptsIp >= $maxAttempts) {
            $this->handleSuspiciousIP($ipAddress, $type);
        }

        if (SecuritySetting::isBruteForceDetectionEnabled()) {
            $this->detectBruteForceAttack($ipAddress, $email);
        }

        SecurityEvent::logEvent(
            'login_failure',
            "Failed login attempt for {$email} from {$ipAddress}",
            'medium',
            $user?->id,
            $ipAddress,
            $request->userAgent(),
            [
                'email' => $email,
                'type' => $type,
                'failed_attempts_ip' => $failedAttemptsIp,
                'failed_attempts_email' => $failedAttemptsEmail
            ]
        );
    }

    public function handleSuccessfulLogin(User $user, string $type, Request $request): void
    {
        $user->update([
            'failed_login_attempts' => 0,
            'locked_until' => null
        ]);

        UserSession::trackSession(
            $user->id,
            session()->getId(),
            $request->ip(),
            $request->userAgent()
        );

        SecurityEvent::logEvent(
            'successful_login',
            "Successful {$type} login for {$user->email}",
            'info',
            $user->id,
            $request->ip(),
            $request->userAgent(),
            ['type' => $type]
        );
    }

    public function lockAccount(User $user): void
    {
        $lockoutDuration = SecuritySetting::getAccountLockoutDuration();
        $lockedUntil = now()->addMinutes($lockoutDuration);
        
        $user->update(['locked_until' => $lockedUntil]);

        SecurityEvent::logEvent(
            'account_locked',
            "Account locked for user {$user->email} due to excessive failed login attempts",
            'high',
            $user->id,
            request()->ip(),
            request()->userAgent(),
            ['locked_until' => $lockedUntil->toISOString()]
        );

        $this->notificationService->sendNotification(
            $user,
            'Account Locked',
            "Your account has been locked due to multiple failed login attempts. It will be unlocked automatically at {$lockedUntil->format('M d, Y H:i')}.",
            'warning',
            'security'
        );
    }

    public function isAccountLocked(User $user): bool
    {
        return $user->locked_until && $user->locked_until->isFuture();
    }

    public function unlockAccount(User $user): void
    {
        $user->update([
            'locked_until' => null,
            'failed_login_attempts' => 0
        ]);

        SecurityEvent::logEvent(
            'account_unlocked',
            "Account unlocked for user {$user->email}",
            'info',
            $user->id
        );
    }

    public function handleSuspiciousIP(string $ipAddress, string $scope = 'all'): void
    {
        if (IpAccessControl::isIpBlacklisted($ipAddress, $scope)) {
            return; // Already blacklisted
        }

        IpAccessControl::addToBlacklist(
            $ipAddress,
            $scope,
            'Automatic blacklist due to suspicious activity',
            now()->addHours(24)
        );

        SecurityEvent::logEvent(
            'ip_blocked',
            "IP address {$ipAddress} automatically blocked due to suspicious activity",
            'high',
            null,
            $ipAddress,
            null,
            ['scope' => $scope, 'duration' => '24 hours']
        );
    }

    public function detectBruteForceAttack(string $ipAddress, string $email): void
    {
        $threshold = SecuritySetting::getBruteForceThreshold();
        $timeframe = SecuritySetting::getBruteForceTimeframe();
        
        $recentFailures = LoginAttempt::forIp($ipAddress)
                                    ->failed()
                                    ->recent($timeframe)
                                    ->count();

        if ($recentFailures >= $threshold) {
            $this->handleBruteForceAttack($ipAddress, $email, $recentFailures);
        }
    }

    private function handleBruteForceAttack(string $ipAddress, string $email, int $attemptCount): void
    {
        IpAccessControl::addToBlacklist(
            $ipAddress,
            'all',
            "Brute force attack detected: {$attemptCount} failed attempts",
            now()->addHours(24)
        );

        SecurityEvent::logEvent(
            'brute_force_attempt',
            "Brute force attack detected from {$ipAddress} targeting {$email}",
            'critical',
            null,
            $ipAddress,
            null,
            [
                'target_email' => $email,
                'attempt_count' => $attemptCount,
                'blocked_duration' => '24 hours'
            ]
        );
    }

    public function checkIPAccess(string $ipAddress, string $scope = 'all'): bool
    {
        if (SecuritySetting::get('ip_blacklist_enabled', true) && 
            IpAccessControl::isIpBlacklisted($ipAddress, $scope)) {
            return false;
        }

        if (SecuritySetting::get('ip_whitelist_enabled', false) && 
            !IpAccessControl::isIpWhitelisted($ipAddress, $scope)) {
            return false;
        }

        return true;
    }

    public function validatePasswordStrength(string $password): array
    {
        $errors = [];
        
        $minLength = SecuritySetting::get('password_min_length', 8);
        if (strlen($password) < $minLength) {
            $errors[] = "Password must be at least {$minLength} characters long";
        }

        if (SecuritySetting::get('password_require_uppercase', true) && 
            !preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter';
        }

        if (SecuritySetting::get('password_require_lowercase', true) && 
            !preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain at least one lowercase letter';
        }

        if (SecuritySetting::get('password_require_numbers', true) && 
            !preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one number';
        }

        if (SecuritySetting::get('password_require_symbols', false) && 
            !preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = 'Password must contain at least one symbol';
        }

        return $errors;
    }

    public function changePassword(User $user, string $newPassword): bool
    {
        $validationErrors = $this->validatePasswordStrength($newPassword);
        if (!empty($validationErrors)) {
            throw new \InvalidArgumentException(implode('. ', $validationErrors));
        }

        if (PasswordHistory::isPasswordUsedBefore($user->id, $newPassword)) {
            $historyCount = SecuritySetting::get('password_history_count', 5);
            throw new \InvalidArgumentException("Password cannot be one of your last {$historyCount} passwords");
        }

        PasswordHistory::addPasswordHistory($user->id, $newPassword);
        
        $user->update([
            'password' => Hash::make($newPassword),
            'password_changed_at' => now()
        ]);

        SecurityEvent::logEvent(
            'password_change',
            "Password changed for user {$user->email}",
            'info',
            $user->id
        );

        $this->notificationService->sendNotification(
            $user,
            'Password Changed',
            'Your password has been successfully changed.',
            'success',
            'security'
        );

        return true;
    }

    public function requiresTwoFactor(User $user): bool
    {
        if (SecuritySetting::isTwoFactorRequired()) {
            return true;
        }

        if (SecuritySetting::isTwoFactorAdminRequired() && $user->hasRole(['admin', 'super-admin'])) {
            return true;
        }

        return false;
    }

    public function cleanupExpiredSessions(): int
    {
        return UserSession::cleanupInactiveSessions();
    }

    public function getSecurityStats(): array
    {
        return [
            'total_login_attempts' => LoginAttempt::count(),
            'failed_login_attempts' => LoginAttempt::failed()->count(),
            'successful_login_attempts' => LoginAttempt::successful()->count(),
            'blocked_ips' => IpAccessControl::blacklist()->active()->count(),
            'whitelisted_ips' => IpAccessControl::whitelist()->active()->count(),
            'locked_accounts' => User::whereNotNull('locked_until')
                                   ->where('locked_until', '>', now())
                                   ->count(),
            'active_sessions' => UserSession::active()->count(),
            'unresolved_security_events' => SecurityEvent::unresolved()->count(),
            'critical_security_events' => SecurityEvent::critical()->unresolved()->count(),
            'users_with_2fa' => TwoFactorAuth::enabled()->count()
        ];
    }

    public function getRecentSecurityEvents(int $limit = 50): \Illuminate\Database\Eloquent\Collection
    {
        return SecurityEvent::with('user')
                           ->orderBy('occurred_at', 'desc')
                           ->limit($limit)
                           ->get();
    }

    public function getRecentLoginAttempts(int $limit = 50): \Illuminate\Database\Eloquent\Collection
    {
        return LoginAttempt::orderBy('attempted_at', 'desc')
                          ->limit($limit)
                          ->get();
    }

    public function initializeSecuritySettings(): void
    {
        SecuritySetting::initializeDefaultSettings();
    }
}