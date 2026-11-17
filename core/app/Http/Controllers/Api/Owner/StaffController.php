<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\Role;
use App\Models\HrmDepartment;
use App\Models\HrmPosition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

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

        // Immediate Token Revocation: On staff deactivation, immediately revoke active Sanctum tokens
        if ($owner->status == Status::DISABLE) {
            $owner->tokens()->delete();
        }

        return responseSuccess('success', ['Status updated successfully']);
    }

    public function save(Request $request, $id = 0)
    {
        $this->validation($request, $id);
        if ($id) {
            // Group 4 (FA-010/FA-024): load scoped by parent_id. The old
            // unscoped findOrFail let one owner overwrite another vendor's
            // staff row, including its parent_id and password.
            $staff   = Owner::where('parent_id', getOwnerParentId())->findOrFail($id);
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

        // Group 4: mirror the hotel assignment into the staff_outlets
        // pivot, the source of truth for staff outlet authorisation. The
        // pivot is unique per (staff, hotel) with one optional outlet_id,
        // so existing rows (including outlet-level assignment) are left
        // untouched; hotels no longer allowed lose their rows.
        $allowedHotels = json_decode($staff->allowed_hotel_ids ?: '[]', true) ?: [];
        $allowedHotels = array_values(array_unique(array_map('intval', $allowedHotels)));
        DB::table('staff_outlets')->where('staff_id', $staff->id)
            ->whereNotIn('hotel_id', $allowedHotels ?: [0])->delete();
        $existingHotels = DB::table('staff_outlets')->where('staff_id', $staff->id)
            ->pluck('hotel_id')->all();
        foreach ($allowedHotels as $hotelId) {
            if (!in_array($hotelId, $existingHotels)) {
                DB::table('staff_outlets')->insert([
                    'staff_id' => $staff->id, 'hotel_id' => $hotelId, 'outlet_id' => null,
                ]);
            }
        }

        return responseSuccess('success', [$message]);
    }

    private function validation($request, $id)
    {
        $ownerId = getOwnerParentId();
        $request->validate([
            'firstname'   => 'required',
            'lastname'    => 'required',
            'email'       => 'required|unique:owners,email,' . $id,
            // Group 4: the role, department and position must belong to
            // this vendor. Without this, one owner could attach another
            // vendor's role to their staff row.
            'role_id'     => ['required', 'integer', 'gt:0', Rule::exists('roles', 'id')->where('owner_id', $ownerId)],
            'hrm_department_id' => ['nullable', Rule::exists('hrm_departments', 'id')->where('owner_id', $ownerId)],
            'hrm_position_id'   => ['nullable', Rule::exists('hrm_positions', 'id')->where('owner_id', $ownerId)],
            'password'    => !$id ? 'required|min:6' : 'nullable',
        ]);
    }
}
