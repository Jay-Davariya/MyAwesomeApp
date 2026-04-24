<?php

namespace App\Http\Controllers\Api\Admin\Gym;

use App\Http\Controllers\Controller;
use App\Http\Resources\Gym\AttendanceResource;
use App\Models\Attendance;
use App\Models\Member;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AttendanceController extends Controller
{
    use ApiResponse;
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->authorizeResource(Attendance::class);
    }
    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        $attendances = Attendance::with('member')
            ->whereDate('date', $date)
            ->latest()
            ->get();
        
        return $this->successResponse(AttendanceResource::collection($attendances));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'status'    => ['required', 'in:present,absent'],
            'date'      => ['required', 'date'],
        ]);
        
        $member = Member::withoutGlobalScopes()->findOrFail($validated['member_id']);

        $attendance = Attendance::updateOrCreate(
            ['member_id' => $validated['member_id'], 'date' => $validated['date']],
            ['status' => $validated['status'], 'gym_id' => $member->gym_id]
        );

        return $this->successResponse(new AttendanceResource($attendance), __('Attendance recorded successfully.'));
    }

    public function show(Attendance $attendance)
    {
        return $this->successResponse(new AttendanceResource($attendance->load('member')));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:present,absent'],
        ]);

        $attendance->update($validated);

        return $this->successResponse(new AttendanceResource($attendance->load('member')), __('Attendance details updated.'));
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return $this->successResponse(null, __('Attendance record purged.'), Response::HTTP_NO_CONTENT);
    }
}
