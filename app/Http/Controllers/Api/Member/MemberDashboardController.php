<?php

namespace App\Http\Controllers\Api\Member;

use App\Http\Controllers\Controller;
use App\Http\Resources\Gym\MemberResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MemberDashboardController extends Controller
{
    use ApiResponse;

    /**
     * Get aggregated dashboard summary for the member mobile app.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $member = $user->member;

        if (!$member) {
            return $this->errorResponse(__('Membership profile not found.'), Response::HTTP_NOT_FOUND);
        }

        // Load relations for the resource
        $member->load('plan');

        return $this->successResponse([
            'member'      => new MemberResource($member),
            'summary'     => [
                'days_left'     => $member->end_date ? now()->startOfDay()->diffInDays($member->end_date->startOfDay(), false) : 0,
                'is_active'     => ! $member->isExpired(),
                'attendance_count' => $member->attendances()->count(),
                'last_attendance'  => $member->attendances()->latest('date')->first()?->date?->toDateString(),
            ],
            'gym'         => $member->gym ? [
                'name' => $member->gym->name,
                'logo' => asset('images/branded-logo.png'),
            ] : null,
        ]);
    }
}
