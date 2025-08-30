<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserSession;
use App\Services\SecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminLoginController extends Controller
{
    public function __construct(
        private SecurityService $securityService
    ) {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Show the admin login form.
     */
    public function showLoginForm()
    {
        return view('auth.admin-login');
    }

    /**
     * Handle admin login attempt.
     */
    public function login(Request $request)
    {
        // Check IP access first
        if (!$this->securityService->checkIPAccess($request->ip(), 'admin')) {
            $this->securityService->recordLoginAttempt($request->email ?? '', 'admin_login', false, 'IP blocked');
            throw ValidationException::withMessages([
                'email' => ['Access denied from this IP address.'],
            ]);
        }

        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = $request->email;
        $user = User::where('email', $email)->first();

        // Check if account is locked
        if ($user && $this->securityService->isAccountLocked($user)) {
            $this->securityService->recordLoginAttempt($email, 'admin_login', false, 'Account locked');
            throw ValidationException::withMessages([
                'email' => ['Account is temporarily locked. Please try again later.'],
            ]);
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Check if user has admin or super-admin role
            if (!$user->hasRole(['admin', 'super-admin'])) {
                Auth::logout();
                $this->securityService->recordLoginAttempt($email, 'admin_login', false, 'Insufficient privileges');
                throw ValidationException::withMessages([
                    'email' => ['You do not have admin privileges.'],
                ]);
            }

            // Record successful login
            $this->securityService->recordLoginAttempt($email, 'admin_login', true);
            $this->securityService->handleSuccessfulLogin($user, 'admin_login', $request);

            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        // Record failed login attempt
        $this->securityService->recordLoginAttempt($email, 'admin_login', false, 'Invalid credentials');

        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }

    /**
     * Handle admin logout.
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        
        if ($user) {
            // End user session tracking
            UserSession::endSession(session()->getId());
            
            // Update user's last activity
            $user->update(['last_login_at' => now()]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}