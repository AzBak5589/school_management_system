<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequireTwoFactor
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Skip if not authenticated
        if (!$user) {
            return $next($request);
        }

        // Skip for certain routes (2FA setup, logout, etc.)
        $allowedRoutes = [
            'two-factor.setup',
            'two-factor.verify',
            'two-factor.challenge',
            'two-factor.verify-challenge',
            'logout',
            'two-factor.recovery-codes',
        ];

        if (in_array($request->route()->getName(), $allowedRoutes)) {
            return $next($request);
        }

        // Clear 2FA verification if user doesn't have 2FA enabled (for existing sessions)
        if (!$user->two_factor_enabled && session('2fa_verified')) {
            session()->forget('2fa_verified');
        }

        // If 2FA is not enabled, force setup
        if (!$user->two_factor_enabled) {
            return redirect()->route('two-factor.setup')
                ->with('warning', '2FA is mandatory for all users. Please complete the setup to continue.');
        }

        // If 2FA is enabled but not verified in this session, require challenge
        if ($user->two_factor_enabled && !session('2fa_verified')) {
            return redirect()->route('two-factor.challenge');
        }

        return $next($request);
    }
}
