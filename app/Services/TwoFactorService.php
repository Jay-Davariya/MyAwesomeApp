<?php

namespace App\Services;

use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorService
{
    public function __construct(
        protected Google2FA $google2fa
    ) {}

    // =========================================================================
    // SECRET GENERATION
    // =========================================================================

    /**
     * Generate a new TOTP secret key and store it encrypted on the user.
     * Does NOT confirm 2FA — user must verify an OTP first.
     */
    public function generateSecretKey(User $user): string
    {
        $secret = $this->google2fa->generateSecretKey();

        $user->forceFill([
            'two_factor_secret'       => Crypt::encryptString($secret),
            'two_factor_confirmed_at' => null, // Reset confirmation
        ])->save();

        return $secret;
    }

    /**
     * Get the decrypted raw secret for the given user.
     * Returns null if no secret is set.
     */
    public function getDecryptedSecret(User $user): ?string
    {
        if (! $user->two_factor_secret) {
            return null;
        }

        return Crypt::decryptString($user->two_factor_secret);
    }

    // =========================================================================
    // QR CODE
    // =========================================================================

    /**
     * Generate an SVG QR code for the user to scan with Google Authenticator.
     */
    public function getQrCodeSvg(User $user): string
    {
        $secret = $this->getDecryptedSecret($user);

        if (! $secret) {
            return '';
        }

        $otpauthUrl = $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        return $writer->writeString($otpauthUrl);
    }

    // =========================================================================
    // OTP VALIDATION
    // =========================================================================

    /**
     * Validate a TOTP code against the user's secret.
     * Allows 1 window of clock drift (±30 seconds).
     */
    public function verifyOtp(User $user, string $code): bool
    {
        $secret = $this->getDecryptedSecret($user);

        if (! $secret) {
            return false;
        }

        return (bool) $this->google2fa->verifyKeyNewer(
            $secret,
            $code,
            null,   // No timestamp tracking (stateless)
            1       // Window: 1 = ±30s tolerance
        );
    }

    // =========================================================================
    // CONFIRM 2FA SETUP
    // =========================================================================

    /**
     * Confirm 2FA setup after the user successfully verifies their first OTP.
     * Also generates and stores recovery codes.
     */
    public function confirmSetup(User $user, string $code): bool
    {
        if (! $this->verifyOtp($user, $code)) {
            return false;
        }

        $recoveryCodes = $this->generateRecoveryCodes();

        $user->forceFill([
            'two_factor_confirmed_at'  => now(),
            'two_factor_recovery_codes' => Crypt::encryptString(
                json_encode($recoveryCodes['hashed'])
            ),
        ])->save();

        // Return plain codes to show user ONCE — stored as hashed
        session(['two_factor_recovery_codes_plain' => $recoveryCodes['plain']]);

        return true;
    }

    // =========================================================================
    // RECOVERY CODES
    // =========================================================================

    /**
     * Generate 8 one-time recovery codes.
     * Returns both plain (to show user) and hashed (to store) versions.
     */
    public function generateRecoveryCodes(): array
    {
        $plain  = [];
        $hashed = [];

        for ($i = 0; $i < 8; $i++) {
            $code     = strtoupper(Str::random(5)) . '-' . strtoupper(Str::random(5));
            $plain[]  = $code;
            $hashed[] = Hash::make($code);
        }

        return ['plain' => $plain, 'hashed' => $hashed];
    }

    /**
     * Regenerate recovery codes for a user (e.g. after using them all).
     * Returns the new plain codes to display once.
     */
    public function regenerateRecoveryCodes(User $user): array
    {
        $recoveryCodes = $this->generateRecoveryCodes();

        $user->forceFill([
            'two_factor_recovery_codes' => Crypt::encryptString(
                json_encode($recoveryCodes['hashed'])
            ),
        ])->save();

        return $recoveryCodes['plain'];
    }

    /**
     * Verify a recovery code and consume it (one-time use).
     * Returns true if valid, false otherwise.
     */
    public function verifyRecoveryCode(User $user, string $code): bool
    {
        if (! $user->two_factor_recovery_codes) {
            return false;
        }

        $hashedCodes = json_decode(
            Crypt::decryptString($user->two_factor_recovery_codes),
            true
        );

        foreach ($hashedCodes as $index => $hashedCode) {
            if (Hash::check($code, $hashedCode)) {
                // Consume the code — remove it from the list
                unset($hashedCodes[$index]);

                $user->forceFill([
                    'two_factor_recovery_codes' => Crypt::encryptString(
                        json_encode(array_values($hashedCodes))
                    ),
                ])->save();

                return true;
            }
        }

        return false;
    }

    // =========================================================================
    // DISABLE 2FA
    // =========================================================================

    /**
     * Completely disable 2FA for a user, wiping all 2FA data.
     */
    public function disable(User $user): void
    {
        $user->forceFill([
            'two_factor_secret'         => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at'   => null,
        ])->save();
    }
}
