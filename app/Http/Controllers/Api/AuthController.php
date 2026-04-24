<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\OtpRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Requests\Api\ResetPasswordRequest;
use App\Models\User;
use App\Http\Resources\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    use ApiResponse;
    // =========================================================================
    // REGISTER
    // =========================================================================

    /**
     * Register a new user and return a JWT token.
     * The user must verify their email via OTP before full access.
     *
     * POST /api/v1/{locale}/auth/register
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Generate and send OTP
        $otp = $user->generateOtp();
        $this->sendOtpMail($user->email, $otp);

        $token = JWTAuth::fromUser($user);

        return $this->tokenResponse($token, $user, 201, 
            __('Registration successful. Please verify your email with the OTP sent.')
        );
    }

    // =========================================================================
    // LOGIN
    // =========================================================================

    /**
     * Authenticate user and return a JWT token.
     *
     * POST /api/v1/{locale}/auth/login
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');

        if (! $token = auth('api')->attempt($credentials)) {
            return $this->errorResponse(__('Invalid credentials. Please check your email and password.'), 401);
        }

        $user = auth('api')->user();

        return $this->tokenResponse($token, $user, 200, __('Login successful.'));
    }

    // =========================================================================
    // LOGOUT
    // =========================================================================

    /**
     * Invalidate the current JWT token (logout).
     *
     * POST /api/v1/{locale}/auth/logout
     */
    public function logout(): JsonResponse
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
        } catch (\Exception $e) {
            // Token already invalid — still return success
        }

        return $this->successResponse(null, __('Logged out successfully.'));
    }

    // =========================================================================
    // REFRESH TOKEN
    // =========================================================================

    /**
     * Refresh the JWT token and return a new one.
     *
     * POST /api/v1/{locale}/auth/refresh
     */
    public function refresh(): JsonResponse
    {
        try {
            $newToken = JWTAuth::refresh(JWTAuth::getToken());
            $user     = JWTAuth::setToken($newToken)->toUser();

            return $this->tokenResponse($newToken, $user, 200, __('Token refreshed successfully.'));
        } catch (\Exception $e) {
            return $this->errorResponse(__('Token refresh failed. Please login again.'), 401);
        }
    }

    // =========================================================================
    // AUTHENTICATED USER
    // =========================================================================

    /**
     * Return the currently authenticated user's profile.
     *
     * GET /api/v1/{locale}/auth/me
     */
    public function me(): JsonResponse
    {
        return $this->successResponse(new UserResource(JWTAuth::user()));
    }

    // =========================================================================
    // OTP — REQUEST
    // =========================================================================

    /**
     * Request a new OTP for the given email.
     * Used for email verification or re-sending OTP.
     *
     * POST /api/v1/{locale}/auth/request-otp
     */
    public function requestOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email,deleted_at,NULL'],
        ]);

        $user = User::where('email', $request->email)->firstOrFail();
        $otp  = $user->generateOtp();

        $this->sendOtpMail($user->email, $otp);

        return $this->successResponse(
            app()->isLocal() ? ['otp' => $otp] : null,
            __('OTP sent to your email address.')
        );
    }

    // =========================================================================
    // OTP — CONFIRM
    // =========================================================================

    /**
     * Confirm the OTP and mark the user as verified.
     *
     * POST /api/v1/{locale}/auth/confirm-otp
     */
    public function confirmOtp(OtpRequest $request): JsonResponse
    {
        $user = User::where('email', $request->email)->firstOrFail();

        if (! $user->isValidOtp($request->otp)) {
            return $this->errorResponse(__('Invalid or expired OTP. Please request a new one.'), 422);
        }

        $user->clearOtp();

        return $this->successResponse(null, __('OTP verified successfully.'));
    }

    // =========================================================================
    // FORGOT PASSWORD — SEND OTP
    // =========================================================================

    /**
     * Send a password reset OTP to the given email.
     *
     * POST /api/v1/{locale}/auth/forgot-password
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email,deleted_at,NULL'],
        ]);

        $user = User::where('email', $request->email)->firstOrFail();
        $otp  = $user->generateOtp();

        $this->sendOtpMail($user->email, $otp, 'password_reset');

        return $this->successResponse(
            app()->isLocal() ? ['otp' => $otp] : null,
            __('Password reset OTP sent to your email.')
        );
    }

    // =========================================================================
    // FORGOT PASSWORD — VERIFY OTP
    // =========================================================================

    /**
     * Verify the password reset OTP (without resetting yet).
     *
     * POST /api/v1/{locale}/auth/verify-reset-otp
     */
    public function verifyResetOtp(OtpRequest $request): JsonResponse
    {
        $user = User::where('email', $request->email)->firstOrFail();

        if (! $user->isValidOtp($request->otp)) {
            return $this->errorResponse(__('Invalid or expired OTP.'), 422);
        }

        return $this->successResponse(null, __('OTP verified. You may now reset your password.'));
    }

    // =========================================================================
    // FORGOT PASSWORD — RESET
    // =========================================================================

    /**
     * Reset the user's password after OTP verification.
     *
     * POST /api/v1/{locale}/auth/reset-password
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $user = User::where('email', $request->email)->firstOrFail();

        if (! $user->isValidOtp($request->otp)) {
            return $this->errorResponse(__('Invalid or expired OTP.'), 422);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        $user->clearOtp();

        return $this->successResponse(null, __('Password reset successfully. Please login with your new password.'));
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    /**
     * Build a standardized JWT token response.
     */
    private function tokenResponse(string $token, User $user, int $status = 200, string $message = ''): JsonResponse
    {
        return $this->successResponse([
            'token_type' => 'Bearer',
            'token'      => $token,
            'expires_in' => JWTAuth::factory()->getTTL() * 60,
            'user'       => new UserResource($user),
        ], $message, $status);
    }

    /**
     * Send OTP via email.
     * In production, replace with a proper Mailable class.
     */
    private function sendOtpMail(string $email, string $otp, string $type = 'verification'): void
    {
        $subject = $type === 'password_reset'
            ? 'Password Reset OTP — ' . config('app.name')
            : 'Email Verification OTP — ' . config('app.name');

        Mail::raw(
            "Your OTP code is: {$otp}\n\nThis code expires in 10 minutes.",
            fn ($message) => $message->to($email)->subject($subject)
        );
    }
}
