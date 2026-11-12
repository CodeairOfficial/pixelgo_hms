<?php

namespace App\Http\Controllers\Api\Staff\Auth;

use App\Http\Controllers\Controller;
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

        $staff = Owner::where('email', $loginInput)->first();

        if (!$staff || !Hash::check($request->password, $staff->password)) {
            return responseError('unauthorized_user', ['Unauthorized staff']);
        }

        if (empty($staff->parent_id)) {
            return responseError('unauthorized_user', ['Not a staff account']);
        }

        if ($staff->status != 1) {
            return responseError('account_inactive', ['Account is not active']);
        }

        $token = $staff->createToken('staff_token', ['staff'])->plainTextToken;

        return responseSuccess('login_success', ['Login Successful'], [
            'user' => $staff,
            'token' => $token,
            'token_type' => 'Bearer',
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

