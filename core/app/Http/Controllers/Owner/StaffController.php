<?php

namespace App\Http\Controllers\Owner;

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
        $pageTitle = 'All Staff';
        $owner     = authOwner();
        $allStaff  = Owner::where('parent_id', $owner->id)->with(['role', 'hrmDepartment', 'hrmPosition'])->paginate(getPaginate());
        $roles     = Role::currentOwner()->orderBy('name')->get();
        $hotels    = \App\Models\Hotel::where('owner_id', getOwnerParentId())->orderByDesc('is_default')->orderBy('id')->get(['id','name','business_type']);
        $departments = HrmDepartment::currentOwner()->where('status', 1)->orderBy('department_name')->get();
        $positions   = HrmPosition::currentOwner()->orderBy('position_name')->get();
        $ownerModes  = is_array($owner->business_modes) ? $owner->business_modes : json_decode($owner->business_modes, true) ?? [];
        return view('owner.staff.index', compact('pageTitle', 'allStaff', 'roles', 'hotels', 'departments', 'positions', 'ownerModes'));
    }

    public function status($id)
    {
        $parent = authOwner();
        $owner = Owner::where('parent_id', $parent->id)->findOrFail($id);
        $owner->status = $owner->status == Status::ENABLE ? Status::DISABLE : Status::ENABLE;
        $owner->save();

        $notify[] = ['success', 'Status updated successfully'];
        return back()->withNotify($notify);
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
        
        $staff->single_business_mode_locked = $request->has('single_business_mode_locked') ? 1 : 0;
        $staff->business_modes              = $request->business_modes ?? [];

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

        if (isset($validIds)) {
            $staff->outlets()->sync($validIds);
        } else {
            $staff->outlets()->sync([]);
        }

        $notify[] = ['success', $message];
        return back()->withNotify($notify);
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
            'business_modes' => 'required|array',
            'business_modes.*' => 'string',
        ]);
    }

    public function login($id)
    {
        Auth::guard('owner')->loginUsingId($id);
        return to_route('owner.dashboard');
    }
}
