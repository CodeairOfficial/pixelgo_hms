<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\HrmDepartment;
use App\Models\HrmPosition;

use Illuminate\Http\Request;

class HrmController extends Controller
{
    // --- Departments ---
    public function departmentIndex()
    {
        
        $departments = HrmDepartment::currentOwner()->orderBy('department_name')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['departments' => $departments]);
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

        return responseSuccess('success', ['Department added successfully']);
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

        return responseSuccess('success', ['Department updated successfully']);
    }

    public function departmentDelete($id)
    {
        $department = HrmDepartment::currentOwner()->findOrFail($id);
        $department->delete();

        return responseSuccess('success', ['Department deleted successfully']);
    }

    // --- Positions ---
    public function positionIndex()
    {
        
        $positions = HrmPosition::currentOwner()->orderBy('position_name')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['positions' => $positions]);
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

        return responseSuccess('success', ['Position added successfully']);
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

        return responseSuccess('success', ['Position updated successfully']);
    }

    public function positionDelete($id)
    {
        $position = HrmPosition::currentOwner()->findOrFail($id);
        $position->delete();

        return responseSuccess('success', ['Position deleted successfully']);
    }
}
