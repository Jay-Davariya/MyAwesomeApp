<?php

namespace App\Http\Controllers;

use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class TwoFactorLoginController extends Controller
{
    // Session key used to hold the pending user ID during 2FA challenge
    const PENDING_SESSION_KEY = '2fa.pending_user_id';

    public function __construct(
        protected TwoFactorService $twoFactorService
    ) {}

    // =========================================================================
    // SHOW CHALLENGE SCREEN
    // =========================================================================

    /**
     * Show the 2FA verification screen.
     * GET /two-factor/challenge
     */
    public function show(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has(self::PENDING_SESSION_KEY)) {
            return redirect()->route('admin.login');
        }

        return view('auth.two-factor.challenge');
    }

    // =========================================================================
    // VERIFY OTP
    // =========================================================================

    /**
     * Verify the TOTP code and complete login.
     * POST /two-factor/challenge
     *
     * Rate limited: 5 attempts per minute per IP.
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string'],
        ]);

        $throttleKey = '2fa.' . $request->ip();

        // Rate limiting
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'code' => "Too many attempts. Please wait {$seconds} seconds.",
            ]);
        }

        $userId = $request->session()->get(self::PENDING_SESSION_KEY);

        if (! $userId) {
            return redirect()->route('admin.login');
        }

        $user = \App\Models\User::findOrFail($userId);
        $code = $request->input('code');

        // Try TOTP first, then recovery code
        $verified = $this->twoFactorService->verifyOtp($user, $code)
            || $this->twoFactorService->verifyRecoveryCode($user, $code);

        if (! $verified) {
            RateLimiter::hit($throttleKey, 60);

            Log::warning('Failed 2FA attempt.', [
                'user_id' => $user->id,
                'ip'      => $request->ip(),
            ]);

            return back()->withErrors([
                'code' => 'Invalid code. Please try again or use a recovery code.',
            ]);
        }

        // Clear rate limiter and pending session
        RateLimiter::clear($throttleKey);
        $request->session()->forget(self::PENDING_SESSION_KEY);

        // Complete the login
        Auth::login($user);
        $request->session()->regenerate();

        Log::info('2FA challenge passed.', ['user_id' => $user->id]);

        return redirect()->intended(route('admin.dashboard'));
    }
}
