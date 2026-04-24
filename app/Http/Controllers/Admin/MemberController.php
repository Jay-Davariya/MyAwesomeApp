<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMemberRequest;
use App\Http\Requests\Admin\UpdateMemberRequest;
use App\Models\Member;
use App\Models\Plan;
use App\Notifications\GenericNotification;
use App\Services\MemberOnboardingService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function __construct(
        protected MemberOnboardingService $onboardingService
    ) {
        $this->authorizeResource(Member::class, 'member');
    }

    public function index(Request $request)
    {
        $query = Member::with('plan')->latest();

        // 1. Search Logic
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // 2. Status Filters
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'expired') {
                $query->expired();
            } elseif ($request->status === 'expiring_soon') {
                $query->whereBetween('end_date', [now()->toDateString(), now()->addDays(7)->toDateString()]);
            }
        }

        // 3. Export to CSV
        if ($request->has('export')) {
            return $this->exportToCsv($query->get());
        }

        $members = $query->paginate(15)->withQueryString();
        return view('admin.members.index', compact('members'));
    }

    /**
     * High-speed CSV Export using StreamedResponse.
     */
    private function exportToCsv($members)
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="members_export_' . now()->format('Ymd') . '.csv"',
        ];

        $callback = function() use ($members) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Name', 'Phone', 'Email', 'Plan', 'Start Date', 'End Date', 'Status']);

            foreach ($members as $m) {
                fputcsv($file, [
                    $m->name,
                    $m->phone,
                    $m->email,
                    $m->plan->name ?? 'N/A',
                    $m->start_date->format('Y-m-d'),
                    $m->end_date->format('Y-m-d'),
                    ucfirst($m->status)
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function create()
    {
        $plans = Plan::where('is_active', true)->get();
        return view('admin.members.create_update', compact('plans'));
    }

    public function store(StoreMemberRequest $request)
    {
        $data = $request->validated();
        
        // Smart Logic: Calculate end_date based on plan duration
        $plan = Plan::findOrFail($data['plan_id']);
        $data['end_date'] = Carbon::parse($data['start_date'])
            ->addDays($plan->duration_days)
            ->toDateString();

        Member::create($data);

        return redirect()->route('admin.members.index')
            ->with('success', 'Member registered successfully. Expiry set to ' . $data['end_date']);
    }

    public function edit(Member $member)
    {
        $plans = Plan::all();
        return view('admin.members.create_update', compact('member', 'plans'));
    }

    public function update(UpdateMemberRequest $request, Member $member)
    {
        $data = $request->validated();

        // Smart Logic: Recalculate end_date if start_date or plan changed
        $plan = Plan::findOrFail($data['plan_id']);
        $data['end_date'] = Carbon::parse($data['start_date'])
            ->addDays($plan->duration_days)
            ->toDateString();

        $member->update($data);

        return redirect()->route('admin.members.index')
            ->with('success', 'Member details updated. Expiry updated to ' . $data['end_date']);
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('admin.members.index')->with('success', 'Member removed.');
    }

    /**
     * Activate app access for a member.
     */
    public function enableAppAccess(Member $member)
    {
        if ($member->hasAppAccess()) {
            return back()->with('error', 'Member already has app access.');
        }

        $password = $this->onboardingService->onboard($member);

        if ($password) {
            // Send welcome notification
            $user = $member->user;
            $user->notify(new GenericNotification(
                'Welcome to ' . config('app.name'),
                "Your account has been activated. You can now login to the mobile app.\n\n" .
                "Email: {$user->email}\n" .
                "Password: {$password}\n\n" .
                "Please change your password after logging in."
            ));

            return back()->with('success', 'App access enabled and credentials emailed to ' . $member->email);
        }

        return back()->with('error', 'Failed to enable app access.');
    }
}
