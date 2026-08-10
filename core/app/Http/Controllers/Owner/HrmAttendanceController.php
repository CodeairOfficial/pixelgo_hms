<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\HrmAttendance;
use App\Models\Owner;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HrmAttendanceController extends Controller
{
    public function index()
    {
        $pageTitle = 'Attendance Management';
        $attendances = HrmAttendance::currentOwner()->with('staff')->orderByDesc('date')->paginate(getPaginate());
        $staffs = Owner::where('parent_id', getOwnerParentId())->where('status', 1)->orderBy('firstname')->get();
        return view('owner.hrm.attendance.index', compact('pageTitle', 'attendances', 'staffs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:owners,id',
            'date' => 'required|date',
            'clock_in' => 'nullable|date_format:H:i',
            'clock_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,late,absent,on_leave',
            'note' => 'nullable|string'
        ]);

        $attendance = new HrmAttendance();
        $attendance->owner_id = getOwnerParentId();
        $attendance->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $attendance->staff_id = $request->staff_id;
        $attendance->date = $request->date;
        $attendance->clock_in = $request->clock_in ? $request->date . ' ' . $request->clock_in : null;
        $attendance->clock_out = $request->clock_out ? $request->date . ' ' . $request->clock_out : null;
        $attendance->status = $request->status;
        $attendance->note = $request->note;
        $attendance->save();

        $notify[] = ['success', 'Attendance added successfully'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'clock_in' => 'nullable|date_format:H:i',
            'clock_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,late,absent,on_leave',
            'note' => 'nullable|string'
        ]);

        $attendance = HrmAttendance::currentOwner()->findOrFail($id);
        
        $date = $attendance->date;
        $attendance->clock_in = $request->clock_in ? $date . ' ' . $request->clock_in : null;
        $attendance->clock_out = $request->clock_out ? $date . ' ' . $request->clock_out : null;
        $attendance->status = $request->status;
        $attendance->note = $request->note;
        $attendance->save();

        $notify[] = ['success', 'Attendance updated successfully'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $attendance = HrmAttendance::currentOwner()->findOrFail($id);
        $attendance->delete();
        $notify[] = ['success', 'Attendance deleted successfully'];
        return back()->withNotify($notify);
    }
}
