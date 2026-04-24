<?php

namespace App\Http\Controllers\Api\Member;

use App\Http\Controllers\Controller;
use App\Http\Resources\Gym\AttendanceResource;
use App\Http\Resources\Gym\MemberResource;
use App\Http\Resources\Gym\PaymentResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MemberController extends Controller
{
    use ApiResponse;
    /**
     * Display the authenticated member's profile.
     */
    public function profile(Request $request)
    {
        $user = $request->user();
        $member = $user->member;

        if (!$member) {
            return $this->errorResponse(__('No gym membership profile linked to this user account.'), Response::HTTP_NOT_FOUND);
        }

        return $this->successResponse(new MemberResource($member->load('plan')));
    }

    /**
     * Display the authenticated member's payment history.
     */
    public function payments(Request $request)
    {
        $user = $request->user();
        $member = $user->member;

        if (!$member) {
            return $this->errorResponse(__('Membership not found.'), Response::HTTP_NOT_FOUND);
        }

        $payments = $member->payments()->latest()->get();
        return $this->successResponse(PaymentResource::collection($payments));
    }

    /**
     * Display the authenticated member's attendance history.
     */
    public function attendances(Request $request)
    {
        $user = $request->user();
        $member = $user->member;

        if (!$member) {
            return $this->errorResponse(__('Membership not found.'), Response::HTTP_NOT_FOUND);
        }

        $attendances = $member->attendances()->latest('date')->get();
        return $this->successResponse(AttendanceResource::collection($attendances));
    }
}
