<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with metrics.
     */
    public function index()
    {
        $today = now()->toDateString();
        
        // Basic Counts
        $totalMembers = Member::count();
        $activeMembers = Member::active()->count();
        $expiredMembers = Member::expired()->count();

        // Financial Metrics
        $monthlyRevenue = Payment::whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->where('status', 'paid')
            ->sum('amount');

        // Membership Expiry Logic
        $expiringIn3Days = Member::with('plan')
            ->whereBetween('end_date', [$today, now()->addDays(3)->toDateString()])
            ->orderBy('end_date')
            ->get();

        $expiringToday = Member::with('plan')
            ->whereDate('end_date', $today)
            ->get();

        return view('admin.dashboard', compact(
            'totalMembers',
            'activeMembers',
            'expiredMembers',
            'monthlyRevenue',
            'expiringIn3Days',
            'expiringToday'
        ));
    }
}
