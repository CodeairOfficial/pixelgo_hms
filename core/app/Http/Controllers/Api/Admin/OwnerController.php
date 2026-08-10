<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OwnerController extends Controller
{
    /**
     * Display a listing of owners
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 15);
        $search = $request->input('search');
        
        $owners = Owner::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('mobile', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate($perPage);
        
        return responseSuccess('success', 'Owners fetched successfully', [
            'owners' => $owners,
            'pagination' => [
                'total' => $owners->total(),
                'per_page' => $owners->perPage(),
                'current_page' => $owners->currentPage(),
                'last_page' => $owners->lastPage()
            ]
        ]);
    }

    /**
     * Display specific owner
     */
    public function show($id)
    {
        $owner = Owner::with(['hotels', 'plan', 'transactions'])->findOrFail($id);
        
        return responseSuccess('success', 'Owner details fetched successfully', [
            'owner' => $owner
        ]);
    }

    /**
     * Store a newly created owner
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|unique:owners|min:3|max:40',
            'email' => 'required|email|unique:owners',
            'mobile' => 'required|unique:owners',
            'password' => 'required|min:6|confirmed',
            'firstname' => 'required|string|max:40',
            'lastname' => 'required|string|max:40',
            'plan_id' => 'nullable|exists:plans,id',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $owner = new Owner();
        $owner->username = $request->username;
        $owner->email = $request->email;
        $owner->mobile = $request->mobile;
        $owner->password = bcrypt($request->password);
        $owner->firstname = $request->firstname;
        $owner->lastname = $request->lastname;
        $owner->plan_id = $request->plan_id;
        $owner->status = $request->status ?? 1;
        $owner->email_verified_at = now();
        $owner->save();

        return responseSuccess('success', 'Owner created successfully', [
            'owner' => $owner
        ]);
    }

    /**
     * Update the specified owner
     */
    public function update(Request $request, $id)
    {
        $owner = Owner::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'username' => 'required|min:3|max:40|unique:owners,username,' . $owner->id,
            'email' => 'required|email|unique:owners,email,' . $owner->id,
            'mobile' => 'required|unique:owners,mobile,' . $owner->id,
            'firstname' => 'required|string|max:40',
            'lastname' => 'required|string|max:40',
            'plan_id' => 'nullable|exists:plans,id',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $owner->username = $request->username;
        $owner->email = $request->email;
        $owner->mobile = $request->mobile;
        $owner->firstname = $request->firstname;
        $owner->lastname = $request->lastname;
        $owner->plan_id = $request->plan_id;
        
        if ($request->has('password') && $request->password) {
            $owner->password = bcrypt($request->password);
        }
        
        $owner->save();

        return responseSuccess('success', 'Owner updated successfully', [
            'owner' => $owner
        ]);
    }

    /**
     * Remove the specified owner
     */
    public function destroy($id)
    {
        $owner = Owner::findOrFail($id);
        
        // Check if owner has any hotels or transactions
        if ($owner->hotels()->count() > 0 || $owner->transactions()->count() > 0) {
            return responseError('cannot_delete', 'Cannot delete owner with existing hotels or transactions');
        }
        
        $owner->delete();

        return responseSuccess('success', 'Owner deleted successfully');
    }

    /**
     * Update owner status
     */
    public function updateStatus(Request $request, $id)
    {
        $owner = Owner::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:0,1'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $owner->status = $request->status;
        $owner->save();

        return responseSuccess('success', 'Owner status updated successfully', [
            'owner' => $owner
        ]);
    }

    /**
     * Verify owner
     */
    public function verify(Request $request, $id)
    {
        $owner = Owner::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'verification_status' => 'required|in:pending,verified,rejected',
            'verification_remark' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->first());
        }

        $owner->verification_status = $request->verification_status;
        $owner->verification_remark = $request->verification_remark;
        
        if ($request->verification_status == 'verified') {
            $owner->verified_at = now();
        }
        
        $owner->save();

        return responseSuccess('success', 'Owner verification status updated successfully', [
            'owner' => $owner
        ]);
    }
}