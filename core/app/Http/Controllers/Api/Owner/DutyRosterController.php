<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\DutyRoster;
use App\Models\Owner;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DutyRosterController extends Controller
{
    public function index()
    {
        
        $rosters = DutyRoster::currentOwner()->with('staff')->orderBy('start_time', 'desc')->paginate(getPaginate());
        $staffs = Owner::where('parent_id', getOwnerParentId())->where('status', 1)->orderBy('firstname')->get();
        return responseSuccess('success', ['Data fetched successfully'], ['rosters' => $rosters, 'staffs' => $staffs]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:owners,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'shift_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $roster = new DutyRoster();
        $roster->owner_id = getOwnerParentId();
        $roster->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $roster->staff_id = $request->staff_id;
        $roster->start_time = Carbon::parse($request->start_time);
        $roster->end_time = Carbon::parse($request->end_time);
        $roster->shift_name = $request->shift_name;
        $roster->description = $request->description;
        $roster->status = 1;
        $roster->save();

        return responseSuccess('success', ['Duty roster assigned successfully']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'staff_id' => 'required|exists:owners,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'shift_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1',
        ]);

        $roster = DutyRoster::currentOwner()->findOrFail($id);
        $roster->staff_id = $request->staff_id;
        $roster->start_time = Carbon::parse($request->start_time);
        $roster->end_time = Carbon::parse($request->end_time);
        $roster->shift_name = $request->shift_name;
        $roster->description = $request->description;
        $roster->status = $request->status;
        $roster->save();

        return responseSuccess('success', ['Duty roster updated successfully']);
    }

    public function delete($id)
    {
        $roster = DutyRoster::currentOwner()->findOrFail($id);
        $roster->delete();
        return responseSuccess('success', ['Duty roster deleted successfully']);
    }
}
