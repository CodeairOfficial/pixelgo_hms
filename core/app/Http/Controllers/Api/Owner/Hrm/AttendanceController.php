<?php

namespace App\Http\Controllers\Api\Owner\Hrm;

use App\Http\Controllers\Controller;
use App\Models\HrmAttendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $history = HrmAttendance::where('staff_id', $user->id)
            ->latest()
            ->paginate(getPaginate());

        return responseSuccess('attendance_fetched', ['Attendance fetched'], [
            'attendance' => $history
        ]);
    }

    public function clockIn(Request $request)
    {
        $user = auth()->user();
        $today = Carbon::now()->format('Y-m-d');

        $exists = HrmAttendance::where('staff_id', $user->id)
            ->where('date', $today)
            ->exists();

        if ($exists) {
            return responseError('already_clocked_in', ['You have already clocked in today']);
        }

        $attendance = new HrmAttendance();
        $attendance->staff_id = $user->id;
        $attendance->date = $today;
        $attendance->clock_in = Carbon::now()->format('H:i:s');
        $attendance->status = 1; // Present
        $attendance->vendor_id = getOwnerParentId(); // If column exists
        $attendance->save();

        return responseSuccess('clocked_in', ['Clocked in successfully'], [
            'attendance' => $attendance
        ]);
    }

    public function clockOut(Request $request)
    {
        $user = auth()->user();
        $today = Carbon::now()->format('Y-m-d');

        $attendance = HrmAttendance::where('staff_id', $user->id)
            ->where('date', $today)
            ->first();

        if (!$attendance) {
            return responseError('not_clocked_in', ['You have not clocked in today']);
        }

        if ($attendance->clock_out) {
            return responseError('already_clocked_out', ['You have already clocked out today']);
        }

        $attendance->clock_out = Carbon::now()->format('H:i:s');
        $attendance->save();

        return responseSuccess('clocked_out', ['Clocked out successfully'], [
            'attendance' => $attendance
        ]);
    }
}
