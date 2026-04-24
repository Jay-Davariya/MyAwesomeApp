<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Handle an incoming admin authentication request.
     * Rate limited to 5 attempts per minute per IP+email combo.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $throttleKey = Str::lower($request->input('email')) . '|' . $request->ip();

        // Rate limiting: max 5 attempts per minute
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => __('Too many login attempts. Please try again in :seconds seconds.', [
                        'seconds' => $seconds,
                    ]),
                ]);
        }

        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => __('These credentials do not match our records.'),
                ]);
        }

        RateLimiter::clear($throttleKey);

        $request->session()->regenerate();

        // Check if 2FA is enabled — if so, redirect to challenge instead of logging in
        $user = Auth::user();
        if ($user->hasTwoFactorEnabled()) {
            Auth::logout(); // Don't persist the session yet
            $request->session()->put(\App\Http\Controllers\TwoFactorLoginController::PENDING_SESSION_KEY, $user->id);
            return redirect()->route('two-factor.challenge');
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Destroy an authenticated admin session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
