<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\Gym\GymResource;
use App\Models\Gym;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class GymController extends Controller
{
    use ApiResponse;

    /**
     * Get public gym information and branding.
     * Useful for the mobile app to customize the login screen.
     */
    public function info(Request $request)
    {
        // For a single-gym SaaS instance, we just get the first gym.
        // For multi-tenant, this would take a 'gym_slug' from the request.
        $gym = Gym::first(); 

        if (!$gym) {
            return $this->errorResponse(__('Gym not found.'), 404);
        }

        return $this->successResponse(new GymResource($gym));
    }
}
