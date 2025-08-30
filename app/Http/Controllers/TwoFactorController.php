<?php

namespace App\Http\Controllers;

use App\Services\TwoFactorAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class TwoFactorController extends Controller
{
    public function __construct(
        private TwoFactorAuthService $twoFactorService
    ) {
        $this->middleware('auth');
    }

    public function show()
    {
        return view('auth.two-factor-challenge');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = Auth::user();
        
        if (!$this->twoFactorService->verify2FA($user, $request->code)) {
            throw ValidationException::withMessages([
                'code' => ['The provided two-factor authentication code is invalid.'],
            ]);
        }

        session(['two_factor_verified' => true]);

        return $request->expectsJson()
            ? response()->json(['message' => 'Two-factor authentication verified successfully.'])
            : redirect()->intended(route('dashboard'));
    }

    public function enable()
    {
        $user = Auth::user();
        
        if ($user->two_factor_enabled) {
            return redirect()->back()->with('error', 'Two-factor authentication is already enabled.');
        }

        $secret = $this->twoFactorService->generateSecretKey();
        $qrCodeUrl = $this->twoFactorService->getQRCodeUrl($user, $secret);

        return view('profile.two-factor-setup', [
            'secret' => $secret,
            'qrCodeUrl' => $qrCodeUrl
        ]);
    }

    public function confirm(Request $request)
    {
        $request->validate([
            'secret' => 'required|string',
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();
        
        if (!$this->twoFactorService->verifyKey($request->secret, $request->code)) {
            throw ValidationException::withMessages([
                'code' => ['The provided two-factor authentication code is invalid.'],
            ]);
        }

        $recoveryCodes = $this->twoFactorService->generateRecoveryCodes();
        $this->twoFactorService->enable2FA($user, $request->secret, $recoveryCodes);

        return redirect()->route('profile.show')->with([
            'status' => 'Two-factor authentication has been enabled.',
            'recovery_codes' => $recoveryCodes
        ]);
    }

    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        $user = Auth::user();
        $this->twoFactorService->disable2FA($user);

        return redirect()->route('profile.show')->with('status', 'Two-factor authentication has been disabled.');
    }

    public function recoveryCodes()
    {
        $user = Auth::user();
        
        if (!$user->two_factor_enabled) {
            return redirect()->route('profile.show')->with('error', 'Two-factor authentication is not enabled.');
        }

        $codes = $this->twoFactorService->getRecoveryCodes($user);

        return view('profile.recovery-codes', ['codes' => $codes]);
    }

    public function generateNewRecoveryCodes(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        $user = Auth::user();
        
        if (!$user->two_factor_enabled) {
            return redirect()->route('profile.show')->with('error', 'Two-factor authentication is not enabled.');
        }

        $codes = $this->twoFactorService->generateBackupCodes($user);

        return redirect()->route('two-factor.recovery-codes')->with([
            'status' => 'New recovery codes have been generated.',
            'recovery_codes' => $codes
        ]);
    }
}