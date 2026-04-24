<?php

namespace App\Http\Controllers\Api\Admin\Gym;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMemberRequest;
use App\Http\Requests\Admin\UpdateMemberRequest;
use App\Http\Resources\Gym\MemberResource;
use App\Models\Member;
use App\Models\Plan;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MemberController extends Controller
{
    use ApiResponse;
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->authorizeResource(Member::class);
    }
    public function index(Request $request)
    {
        $query = Member::with('plan')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Status Filters
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'expired') {
                $query->expired();
            } elseif ($request->status === 'expiring_soon') {
                $query->whereBetween('end_date', [now()->toDateString(), now()->addDays(7)->toDateString()]);
            }
        }

        return $this->successResponse(MemberResource::collection($query->paginate(15)));
    }

    public function store(StoreMemberRequest $request)
    {
        $data = $request->validated();
        
        // Smart Logic: Calculate end_date
        $plan = Plan::findOrFail($data['plan_id']);
        $data['end_date'] = Carbon::parse($data['start_date'])
            ->addDays($plan->duration_days)
            ->toDateString();

        $member = Member::create($data);

        return $this->successResponse(new MemberResource($member->load('plan')), __('Member created successfully.'), 201);
    }

    public function show($locale, Member $member)
    {
        return $this->successResponse(new MemberResource($member->load(['plan', 'user'])));
    }

    public function update(UpdateMemberRequest $request, $locale, Member $member)
    {
        $data = $request->validated();

        $plan = Plan::findOrFail($data['plan_id']);
        $data['end_date'] = Carbon::parse($data['start_date'])
            ->addDays($plan->duration_days)
            ->toDateString();

        $member->update($data);

        return $this->successResponse(new MemberResource($member->load('plan')), __('Member updated successfully.'));
    }

    public function destroy($locale, Member $member)
    {
        $member->delete();
        return $this->successResponse(null, __('Member removed successfully.'), Response::HTTP_NO_CONTENT);
    }
}
