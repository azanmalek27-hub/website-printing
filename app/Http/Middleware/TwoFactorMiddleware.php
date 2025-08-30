<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        if ($user->two_factor_enabled && !session('two_factor_verified')) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Two-factor authentication required.',
                    'two_factor_required' => true
                ], 423);
            }

            return redirect()->route('two-factor.show');
        }

        return $next($request);
    }
}
