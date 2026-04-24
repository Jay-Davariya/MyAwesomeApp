<?php

namespace App\Http\Controllers\Api\Member;

use App\Http\Controllers\Controller;
use App\Http\Resources\Gym\PlanResource;
use App\Models\Plan;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of active membership plans.
     */
    public function index()
    {
        $plans = Plan::where('is_active', true)->get();
        return $this->successResponse(PlanResource::collection($plans));
    }
}
