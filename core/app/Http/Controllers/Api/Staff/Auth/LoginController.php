<?php

namespace App\Http\Controllers\Api\Staff\Auth;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $username;

    public function __construct()
    {
        parent::__construct();
        $this->username = $this->findUsername();
    }

    public function login(Request $request)
    {
        $validator = $this->validateLogin($request);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $staff = Owner::where($this->username, $request->{$this->username})->first();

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
}

