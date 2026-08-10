<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\HrmDepartment;
use App\Models\HrmPosition;

use Illuminate\Http\Request;

class HrmController extends Controller
{
    // --- Departments ---
    public function departmentIndex()
    {
        $pageTitle = 'HRM Departments';
        $departments = HrmDepartment::currentOwner()->orderBy('department_name')->paginate(getPaginate());
        return view('owner.hrm.departments', compact('pageTitle', 'departments'));
    }

    public function departmentStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $department = new HrmDepartment();
        $department->owner_id = getOwnerParentId();
        $department->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $department->department_name = $request->name;
        // $department->description = $request->description; // Column does not exist
        $department->status = 1;
        $department->save();

        $notify[] = ['success', 'Department added successfully'];
        return back()->withNotify($notify);
    }

    public function departmentUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $department = HrmDepartment::currentOwner()->findOrFail($id);
        $department->department_name = $request->name;
        // $department->description = $request->description; // Column does not exist
        $department->save();

        $notify[] = ['success', 'Department updated successfully'];
        return back()->withNotify($notify);
    }

    public function departmentDelete($id)
    {
        $department = HrmDepartment::currentOwner()->findOrFail($id);
        $department->delete();

        $notify[] = ['success', 'Department deleted successfully'];
        return back()->withNotify($notify);
    }

    // --- Positions ---
    public function positionIndex()
    {
        $pageTitle = 'HRM Positions';
        $positions = HrmPosition::currentOwner()->orderBy('position_name')->paginate(getPaginate());
        return view('owner.hrm.positions', compact('pageTitle', 'positions'));
    }

    public function positionStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $position = new HrmPosition();
        $position->owner_id = getOwnerParentId();
        $position->hotel_id = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $position->position_name = $request->title;
        $position->position_details = $request->description;
        $position->status = 1;
        $position->save();

        $notify[] = ['success', 'Position added successfully'];
        return back()->withNotify($notify);
    }

    public function positionUpdate(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $position = HrmPosition::currentOwner()->findOrFail($id);
        $position->position_name = $request->title;
        $position->position_details = $request->description;
        $position->save();

        $notify[] = ['success', 'Position updated successfully'];
        return back()->withNotify($notify);
    }

    public function positionDelete($id)
    {
        $position = HrmPosition::currentOwner()->findOrFail($id);
        $position->delete();

        $notify[] = ['success', 'Position deleted successfully'];
        return back()->withNotify($notify);
    }
}
