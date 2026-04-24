<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\DashboardResource;
use App\Models\Member;
use App\Models\Payment;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ApiResponse;

    /**
     * Get dashboard metrics for admin.
     */
    public function index()
    {
        $this->authorize('view dashboard');

        $today = now()->toDateString();
        $gym = auth()->user()->gym;

        $data = [
            'metrics' => [
                'total_members'   => Member::count(),
                'active_members'  => Member::active()->count(),
                'expired_members' => Member::expired()->count(),
                'expiring_today'  => Member::where('end_date', $today)->count(),
                'monthly_revenue' => (float) Payment::whereMonth('paid_at', now()->month)
                    ->whereYear('paid_at', now()->year)
                    ->where('status', 'paid')
                    ->sum('amount'),
            ],
            'gym_subscription' => $gym ? [
                'plan'                 => $gym->plan,
                'subscription_ends_at' => $gym->subscription_ends_at?->format('Y-m-d'),
                'days_left'            => $gym->subscription_ends_at ? now()->diffInDays($gym->subscription_ends_at, false) : 0,
                'needs_renewal'        => $gym->subscription_ends_at ? now()->diffInDays($gym->subscription_ends_at, false) <= 3 : true,
            ] : null,
            'expiring_soon' => Member::with('plan')
                ->whereBetween('end_date', [$today, now()->addDays(3)->toDateString()])
                ->orderBy('end_date')
                ->get()
                ->map(fn($m) => [
                    'id'         => $m->id,
                    'name'       => $m->name,
                    'plan'       => $m->plan->name,
                    'end_date'   => $m->end_date->format('Y-m-d'),
                    'days_left'  => now()->startOfDay()->diffInDays($m->end_date->startOfDay(), false),
                ]),
        ];

        return $this->successResponse(new DashboardResource($data));
    }
}
