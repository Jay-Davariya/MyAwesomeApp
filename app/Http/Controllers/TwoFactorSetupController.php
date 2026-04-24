<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnableTwoFactorRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class TwoFactorSetupController extends Controller
{
    public function __construct(
        protected TwoFactorService $twoFactorService
    ) {}

    // =========================================================================
    // SHOW SETUP PAGE
    // =========================================================================

    /**
     * Show the 2FA setup page with QR code.
     * GET /two-factor/setup
     */
    public function show(Request $request): View
    {
        $user   = $request->user();
        $secret = null;
        $qrCode = null;

        // If 2FA is not yet confirmed, generate/show the setup
        if (! $user->hasTwoFactorEnabled()) {
            // Generate a new secret if one doesn't exist yet
            if (! $user->two_factor_secret) {
                $secret = $this->twoFactorService->generateSecretKey($user);
            } else {
                $secret = $this->twoFactorService->getDecryptedSecret($user);
            }

            $qrCode = $this->twoFactorService->getQrCodeSvg($user);
        }

        return view('auth.two-factor.setup', compact('user', 'secret', 'qrCode'));
    }

    // =========================================================================
    // ENABLE (password confirmation step)
    // =========================================================================

    /**
     * Confirm password and generate a new 2FA secret.
     * POST /two-factor/enable
     */
    public function enable(EnableTwoFactorRequest $request): RedirectResponse
    {
        $user   = $request->user();
        $secret = $this->twoFactorService->generateSecretKey($user);

        Log::info('2FA setup initiated.', ['user_id' => $user->id]);

        return redirect()->route('two-factor.setup')
            ->with('status', '2FA setup initiated. Scan the QR code and enter your code to confirm.');
    }

    // =========================================================================
    // CONFIRM (verify first OTP to activate)
    // =========================================================================

    /**
     * Confirm 2FA setup by verifying the first OTP.
     * POST /two-factor/confirm
     */
    public function confirm(VerifyOtpRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasTwoFactorEnabled()) {
            return redirect()->route('two-factor.setup')
                ->with('error', '2FA is already enabled.');
        }

        if (! $this->twoFactorService->confirmSetup($user, $request->code)) {
            return back()->withErrors(['code' => 'Invalid code. Please try again.']);
        }

        Log::info('2FA enabled successfully.', ['user_id' => $user->id]);

        return redirect()->route('two-factor.recovery-codes')
            ->with('success', '2FA has been enabled. Save your recovery codes now.');
    }

    // =========================================================================
    // RECOVERY CODES
    // =========================================================================

    /**
     * Show recovery codes (view-once after setup).
     * GET /two-factor/recovery-codes
     */
    public function showRecoveryCodes(Request $request): View|RedirectResponse
    {
        $codes = session()->pull('two_factor_recovery_codes_plain');

        if (! $codes && ! $request->user()->hasTwoFactorEnabled()) {
            return redirect()->route('two-factor.setup');
        }

        return view('auth.two-factor.recovery-codes', compact('codes'));
    }

    /**
     * Regenerate recovery codes.
     * POST /two-factor/recovery-codes/regenerate
     */
    public function regenerateRecoveryCodes(Request $request): RedirectResponse
    {
        $user  = $request->user();
        $codes = $this->twoFactorService->regenerateRecoveryCodes($user);

        session(['two_factor_recovery_codes_plain' => $codes]);

        return redirect()->route('two-factor.recovery-codes')
            ->with('success', 'Recovery codes regenerated. Save them now — they won\'t be shown again.');
    }

    // =========================================================================
    // DISABLE
    // =========================================================================

    /**
     * Disable 2FA after password confirmation.
     * POST /two-factor/disable
     */
    public function disable(EnableTwoFactorRequest $request): RedirectResponse
    {
        $user = $request->user();

        $this->twoFactorService->disable($user);

        Log::warning('2FA disabled.', ['user_id' => $user->id]);

        return redirect()->route('two-factor.setup')
            ->with('success', '2FA has been disabled.');
    }
}
