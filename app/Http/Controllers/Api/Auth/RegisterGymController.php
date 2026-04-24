<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\Gym;
use App\Models\User;
use App\Http\Resources\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class RegisterGymController extends Controller
{
    use ApiResponse;
    /**
     * Register a new gym and owner via API.
     * returns a JWT token for the new owner.
     */
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'gym_name'   => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone'      => ['required', 'string', 'max:20'],
            'password'   => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        return DB::transaction(function () use ($request) {
            // 1. Create Gym
            $gym = Gym::create([
                'name'                 => $request->gym_name,
                'owner_name'           => $request->owner_name,
                'email'                => $request->email,
                'phone'                => $request->phone,
                'subscription_ends_at' => now()->addDays(14),
                'plan'                 => 'trial',
            ]);

            // 2. Create Owner User
            $user = User::create([
                'gym_id'   => $gym->id,
                'name'     => $request->owner_name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // 3. Assign Admin Role
            $user->assignRole('admin');

            $token = JWTAuth::fromUser($user);

            return $this->successResponse([
                'token_type' => 'Bearer',
                'token'      => $token,
                'expires_in' => JWTAuth::factory()->getTTL() * 60,
                'user'       => new UserResource($user->load('gym')),
            ], __('Gym registered successfully. Welcome to your trial!'), Response::HTTP_CREATED);
        });
    }
}
