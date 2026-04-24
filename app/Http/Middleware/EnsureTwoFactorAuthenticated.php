<?php

namespace App\Http\Middleware;

use App\Http\Controllers\TwoFactorLoginController;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * Applied AFTER 'auth' middleware on protected routes.
     * If the user has 2FA enabled but the session still has a pending
     * 2FA key (meaning they bypassed the challenge), block them.
     *
     * Normal flow:
     *   1. User logs in with password → 2FA pending session set → Auth::logout()
     *   2. User hits /two-factor/challenge → verifies OTP → Auth::login()
     *   3. Pending session key is cleared → user accesses protected routes normally
     *
     * This middleware guards against edge cases where the pending key
     * lingers in the session while the user is somehow authenticated.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Not authenticated — let auth middleware handle it
        if (! $user) {
            return $next($request);
        }

        // If there's a pending 2FA session key, the user hasn't completed
        // the challenge yet — redirect them to the challenge screen
        if ($request->session()->has(TwoFactorLoginController::PENDING_SESSION_KEY)) {
            return redirect()->route('two-factor.challenge');
        }

        return $next($request);
    }
}
