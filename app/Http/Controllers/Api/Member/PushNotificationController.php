<?php

namespace App\Http\Controllers\Api\Member;

use App\Http\Controllers\Controller;
use App\Http\Resources\PushNotificationResource;
use App\Models\PushNotification;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PushNotificationController extends Controller
{
    use ApiResponse;

    /**
     * Get the notification inbox for the authenticated member.
     * Includes general broadcasts sent to all members in their gym.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Fetch notifications: 
        // 1. Sent to 'all' members of this gym
        // 2. OR specifically addressed to this user (if targeted)
        $notifications = PushNotification::where('status', PushNotification::STATUS_SENT)
            ->where(function($query) use ($user) {
                $query->where('target', PushNotification::TARGET_ALL)
                      ->orWhereRaw('FIND_IN_SET(?, target_user_ids)', [$user->id]);
            })
            ->latest('sent_at')
            ->paginate(20);

        return $this->successResponse(PushNotificationResource::collection($notifications));
    }
}
