<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Member;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Attendance::class);

        $date = $request->get('date', now()->toDateString());
        $attendances = Attendance::with('member')->where('date', $date)->get();
        $members = Member::active()->get();

        return view('admin.attendances.index', compact('attendances', 'members', 'date'));
    }

    /**
     * Mark attendance for a member for today.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Attendance::class);

        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'status'    => ['required', 'in:present,absent'],
            'date'      => ['required', 'date'],
        ]);

        Attendance::updateOrCreate(
            ['member_id' => $validated['member_id'], 'date' => $validated['date']],
            ['status' => $validated['status']]
        );

        return redirect()->back()->with('success', 'Attendance marked successfully.');
    }
}
