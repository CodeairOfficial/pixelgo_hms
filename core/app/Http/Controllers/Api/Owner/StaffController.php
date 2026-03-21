<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        $owner = auth()->user();
        $ownerId = $owner->parent_id > 0 ? $owner->parent_id : $owner->id;

        $staff = Owner::where('parent_id', $ownerId)
            ->with('role')
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());

        return responseSuccess('staff_data', ['Staff fetched successfully'], [
            'staff' => $staff
        ]);
    }

    public function store(Request $request)
    {
        $owner = auth()->user();
        $ownerId = $owner->parent_id > 0 ? $owner->parent_id : $owner->id;

        $request->validate([
            'firstname' => 'required|string|max:40',
            'lastname'  => 'required|string|max:40',
            'email'     => 'required|email|unique:owners,email' . ($request->id ? ',' . $request->id : ''),
            'username'  => 'required|string|max:40|unique:owners,username' . ($request->id ? ',' . $request->id : ''),
            'mobile'    => 'required|string|max:40',
            'role_id'   => 'required|exists:roles,id',
            'password'  => $request->id ? 'nullable|min:6' : 'required|min:6',
        ]);

        $staff = $request->id ? Owner::where('id', $request->id)->where('parent_id', $ownerId)->first() : new Owner();

        if ($request->id && !$staff) {
            return responseError('staff_not_found', ['Staff not found'], 404);
        }

        $staff->parent_id = $ownerId;
        $staff->firstname = $request->firstname;
        $staff->lastname  = $request->lastname;
        $staff->email     = $request->email;
        $staff->username  = $request->username;
        $staff->mobile    = $request->mobile;
        $staff->dial_code = $request->dial_code ?? '';
        $staff->role_id   = $request->role_id;
        $staff->status    = 1;

        if ($request->password) {
            $staff->password = Hash::make($request->password);
        }

        $staff->save();

        return responseSuccess('staff_saved', ['Staff saved successfully'], [
            'staff' => $staff->load('role')
        ]);
    }

    public function toggleStatus($id)
    {
        $owner = auth()->user();
        $ownerId = $owner->parent_id > 0 ? $owner->parent_id : $owner->id;

        $staff = Owner::where('id', $id)->where('parent_id', $ownerId)->first();

        if (!$staff) {
            return responseError('staff_not_found', ['Staff not found'], 404);
        }

        $staff->status = $staff->status == 1 ? 0 : 1;
        $staff->save();

        return responseSuccess('staff_status_updated', ['Staff status updated'], [
            'staff' => $staff->load('role')
        ]);
    }
}
