<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\HrmLeave;
use App\Models\HrmLeaveType;
use App\Models\Owner;
use Illuminate\Http\Request;

class HrmLeaveController extends Controller
{
    // Leave Types Management
    public function typeIndex()
    {
        $pageTitle = 'Leave Types';
        $leaveTypes = HrmLeaveType::currentOwner()->paginate(getPaginate());
        return view('owner.hrm.leave.types', compact('pageTitle', 'leaveTypes'));
    }

    public function typeStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'days' => 'required|integer|min:0',
            'status' => 'required|in:0,1'
        ]);

        $leaveType = new HrmLeaveType();
        $leaveType->owner_id = getOwnerParentId();
        $leaveType->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $leaveType->name = $request->name;
        $leaveType->days = $request->days;
        $leaveType->status = $request->status;
        $leaveType->save();

        $notify[] = ['success', 'Leave Type added successfully'];
        return back()->withNotify($notify);
    }

    public function typeUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'days' => 'required|integer|min:0',
            'status' => 'required|in:0,1'
        ]);

        $leaveType = HrmLeaveType::currentOwner()->findOrFail($id);
        $leaveType->name = $request->name;
        $leaveType->days = $request->days;
        $leaveType->status = $request->status;
        $leaveType->save();

        $notify[] = ['success', 'Leave Type updated successfully'];
        return back()->withNotify($notify);
    }

    public function typeDelete($id)
    {
        $leaveType = HrmLeaveType::currentOwner()->findOrFail($id);
        $leaveType->delete();
        $notify[] = ['success', 'Leave Type deleted successfully'];
        return back()->withNotify($notify);
    }

    // Leave Requests Management
    public function index()
    {
        $pageTitle = 'Leave Management';
        $leaves = HrmLeave::currentOwner()->with(['staff', 'leaveType'])->orderByDesc('created_at')->paginate(getPaginate());
        $staffs = Owner::where('parent_id', getOwnerParentId())->where('status', 1)->orderBy('firstname')->get();
        $leaveTypes = HrmLeaveType::currentOwner()->where('status', 1)->get();
        return view('owner.hrm.leave.index', compact('pageTitle', 'leaves', 'staffs', 'leaveTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:owners,id',
            'leave_type_id' => 'required|exists:hrm_leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'status' => 'required|in:0,1,2',
            'admin_remark' => 'nullable|string'
        ]);

        $leave = new HrmLeave();
        $leave->owner_id = getOwnerParentId();
        $leave->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $leave->staff_id = $request->staff_id;
        $leave->leave_type_id = $request->leave_type_id;
        $leave->start_date = $request->start_date;
        $leave->end_date = $request->end_date;
        $leave->reason = $request->reason;
        $leave->status = $request->status;
        $leave->admin_remark = $request->admin_remark;
        $leave->save();

        $notify[] = ['success', 'Leave request added successfully'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:0,1,2',
            'admin_remark' => 'nullable|string'
        ]);

        $leave = HrmLeave::currentOwner()->findOrFail($id);
        $leave->status = $request->status;
        $leave->admin_remark = $request->admin_remark;
        $leave->save();

        $notify[] = ['success', 'Leave request updated successfully'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $leave = HrmLeave::currentOwner()->findOrFail($id);
        $leave->delete();
        $notify[] = ['success', 'Leave request deleted successfully'];
        return back()->withNotify($notify);
    }
}
