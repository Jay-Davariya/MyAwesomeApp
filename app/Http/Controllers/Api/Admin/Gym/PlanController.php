<?php

namespace App\Http\Controllers\Api\Admin\Gym;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePlanRequest;
use App\Http\Requests\Admin\UpdatePlanRequest;
use App\Http\Resources\Gym\PlanResource;
use App\Models\Plan;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PlanController extends Controller
{
    use ApiResponse;
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->authorizeResource(Plan::class);
    }
    public function index()
    {
        $plans = Plan::latest()->paginate(15);
        return $this->successResponse(PlanResource::collection($plans));
    }

    public function store(StorePlanRequest $request)
    {
        $plan = Plan::create($request->validated());
        return $this->successResponse(new PlanResource($plan), __('Plan created successfully.'), 201);
    }

    public function show($locale, Plan $plan)
    {
        return $this->successResponse(new PlanResource($plan));
    }

    public function update(UpdatePlanRequest $request, $locale, Plan $plan)
    {
        $plan->update($request->validated());
        return $this->successResponse(new PlanResource($plan), __('Plan updated successfully.'));
    }

    public function destroy($locale, Plan $plan)
    {
        $plan->delete();
        return $this->successResponse(null, __('Plan deleted successfully.'), Response::HTTP_NO_CONTENT);
    }
}
