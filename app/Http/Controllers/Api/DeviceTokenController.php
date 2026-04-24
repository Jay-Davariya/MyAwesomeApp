<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeviceToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

use App\Traits\ApiResponse;

class DeviceTokenController extends Controller
{
    use ApiResponse;
    /**
     * POST /api/v1/{locale}/device-tokens
     *
     * Register or update a device FCM token for the authenticated user.
     * Uses upsert to avoid duplicates — if the token already exists for
     * this user, it refreshes the metadata and marks it active.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'fcm_token'   => ['required', 'string', 'min:10'],
            'device_type' => ['required', Rule::in([
                DeviceToken::DEVICE_IOS,
                DeviceToken::DEVICE_ANDROID,
                DeviceToken::DEVICE_WEB,
            ])],
            'device_name' => ['nullable', 'string', 'max:100'],
            'app_version' => ['nullable', 'string', 'max:20'],
        ]);

        $user = JWTAuth::user();

        // Upsert: update if token exists, create if not
        $deviceToken = DeviceToken::updateOrCreate(
            ['fcm_token' => $request->fcm_token],
            [
                'user_id'      => $user->id,
                'device_type'  => $request->device_type,
                'device_name'  => $request->device_name,
                'app_version'  => $request->app_version,
                'is_active'    => true,
                'last_used_at' => now(),
            ]
        );

        return $this->successResponse([
            'id'          => $deviceToken->id,
            'deviceType'  => $deviceToken->device_type,
            'isActive'    => $deviceToken->is_active,
            'lastUsedAt'  => $deviceToken->last_used_at?->toIso8601String(),
        ], __('Device token registered successfully.'), 201);
    }

    /**
     * DELETE /api/v1/{locale}/device-tokens
     *
     * Deactivate (unregister) a device token — called on logout.
     */
    public function destroy(Request $request): JsonResponse
    {
        $request->validate([
            'fcm_token' => ['required', 'string'],
        ]);

        $user = JWTAuth::user();

        DeviceToken::where('user_id', $user->id)
            ->where('fcm_token', $request->fcm_token)
            ->update(['is_active' => false]);

        return $this->successResponse(null, __('Device token unregistered successfully.'));
    }
}
