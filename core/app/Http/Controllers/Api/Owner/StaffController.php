<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\Role;
use App\Models\HrmDepartment;
use App\Models\HrmPosition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        
        $owner     = auth()->user();
        $allStaff  = Owner::where('parent_id', $owner->id)->with(['role', 'hrmDepartment', 'hrmPosition'])->paginate(getPaginate());
        $roles     = Role::currentOwner()->orderBy('name')->get();
        $hotels    = \App\Models\Hotel::where('owner_id', getOwnerParentId())->orderByDesc('is_default')->orderBy('id')->get(['id','name']);
        $departments = HrmDepartment::currentOwner()->where('status', 1)->orderBy('department_name')->get();
        $positions   = HrmPosition::currentOwner()->orderBy('position_name')->get();
        return responseSuccess('success', ['Data fetched successfully'], ['allStaff' => $allStaff, 'roles' => $roles, 'hotels' => $hotels, 'departments' => $departments, 'positions' => $positions]);
    }

    public function status($id)
    {
        $parent = auth()->user();
        $owner = Owner::where('parent_id', $parent->id)->findOrFail($id);
        $owner->status = $owner->status == Status::ENABLE ? Status::DISABLE : Status::ENABLE;
        $owner->save();

        return responseSuccess('success', ['Status updated successfully']);
    }

    public function save(Request $request, $id = 0)
    {
        $this->validation($request, $id);
        if ($id) {
            $staff   = Owner::findOrFail($id);
            $message = "Staff updated successfully";
        } else {
            $staff   = new Owner();
            $message = "New staff added successfully";
        }

        $staff->parent_id   =  getOwnerParentId();
        $staff->firstname   = $request->firstname;
        $staff->lastname    = $request->lastname;
        $staff->email       = $request->email;
        $staff->role_id     = $request->role_id;
        $staff->hrm_department_id = $request->hrm_department_id;
        $staff->hrm_position_id   = $request->hrm_position_id;
        $staff->password    = $request->password ? Hash::make($request->password) : $staff->password;

        $ownerId = getOwnerParentId();
        $ids = [];
        if ($request->has('allowed_hotel_ids')) {
            $ids = collect($request->allowed_hotel_ids)
                ->map(fn($x) => (int) $x)
                ->filter()
                ->unique()
                ->values();
            
            // Verify these hotels belong to the owner
            $validIds = \App\Models\Hotel::where('owner_id', $ownerId)
                ->whereIn('id', $ids)
                ->pluck('id')
                ->toArray();
            
            $staff->allowed_hotel_ids = json_encode($validIds);
        } else {
             $staff->allowed_hotel_ids = json_encode([]);
        }

        $staff->save();
        return responseSuccess('success', [$message]);
    }

    private function validation($request, $id)
    {
        $request->validate([
            'firstname'   => 'required',
            'lastname'    => 'required',
            'email'       => 'required|unique:owners,email,' . $id,
            'role_id'     => 'required|integer|gt:0',
            'hrm_department_id' => 'nullable|exists:hrm_departments,id',
            'hrm_position_id'   => 'nullable|exists:hrm_positions,id',
            'password'    => !$id ? 'required|min:6' : 'nullable',
        ]);
    }

    public function login($id)
    {
        Auth::guard('owner')->loginUsingId($id);
        return to_route('owner.dashboard');
    }
}
