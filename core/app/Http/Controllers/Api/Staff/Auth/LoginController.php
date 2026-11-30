<?php

namespace App\Http\Controllers\Api\Staff\Auth;

use App\Http\Controllers\Controller;
use App\Models\BusinessOutlet;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'nullable|string',
            'email' => 'nullable|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $loginInput = $request->input('email') ?? $request->input('username');
        if (!$loginInput) {
            return responseError('validation_error', ['Email or username required']);
        }

        // Group 8 (FA-153): staff login accepts email OR username, like
        // the owner login. Email-only locked out every staff account
        // that only has a username on file.
        $staff = Owner::where('email', $loginInput)->orWhere('username', $loginInput)->first();

        if (!$staff || !Hash::check($request->password, $staff->password)) {
            return responseError('unauthorized_user', ['Unauthorized staff']);
        }

        if (empty($staff->parent_id)) {
            return responseError('unauthorized_user', ['Not a staff account']);
        }

        if ($staff->status != 1) {
            return responseError('account_inactive', ['Account is not active']);
        }

        $parent = Owner::select('id', 'parent_id', 'status')->find((int) $staff->parent_id);
        if (!$parent || (int) $parent->parent_id !== 0 || (int) $parent->status !== 1) {
            return responseError('account_inactive', ['Vendor account is inactive or suspended.'], 403);
        }

        $token = $staff->createToken('staff_token', ['staff'])->plainTextToken;

        return responseSuccess('login_success', ['Login Successful'], [
            'user' => $staff,
            'token' => $token,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    /**
     * Group 8 (FA-322): staff bootstrap. The app had no endpoint for
     * this, so it persisted the login response's `user` object locally
     * and guessed the role (staff rows carry no role column - the role
     * comes from the Group 4 RBAC role relation). Returns the identity,
     * role name + permission codes, authorised outlets, active outlet
     * and device-linked state in one call.
     */
    public function me(Request $request)
    {
        $staff = $request->user()->load('role');
        $role = $staff->role;
        $permissions = $role ? $role->permissions()->pluck('code')->all() : [];
        $outlets = BusinessOutlet::whereIn('id', $staff->authorisedOutletIds() ?: [0])->get();

        $name = trim(($staff->firstname ?? '') . ' ' . ($staff->lastname ?? ''));

        return responseSuccess('staff_me', ['Staff profile'], [
            'id' => $staff->id,
            'name' => $name !== '' ? $name : 'Staff Member',
            'firstname' => $staff->firstname,
            'lastname' => $staff->lastname,
            'email' => $staff->email,
            'phone' => $staff->mobile,
            'username' => $staff->username,
            'role' => $role ? $role->name : 'staff',
            'permissions' => $permissions,
            'parent_id' => $staff->parent_id,
            'active_outlet_id' => session('active_outlet_id'),
            'authorized_outlets' => $outlets,
            'device_linked' => !empty($staff->device_fingerprint),
        ]);
    }

    /**
     * Group 4 (FA-147/B08): staff logout. There was no logout
     * method and no route, so staff tokens could never be revoked
     * from the app. Deletes only the current access token.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return responseSuccess('logout_success', ['Logged out successfully']);
    }
}

