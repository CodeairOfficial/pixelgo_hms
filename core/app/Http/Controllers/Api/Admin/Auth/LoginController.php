<?php

namespace App\Http\Controllers\Api\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminLogin;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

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

        $credentials = [
            $this->username => $request->{$this->username},
            'password' => $request->password,
        ];

        $admin = Admin::where($this->username, $request->{$this->username})->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) { 
            $notify[] = 'Unauthorized admin';
            return responseError('unauthorized_user', $notify);
        }

        $tokenResult = $admin->createToken('admin_token', ['admin'])->plainTextToken;

        $notify[] = 'Login Successful';

        return responseSuccess('login_success', $notify, [
            'user' => $admin,
            'access_token' => $tokenResult,
            'token_type' => 'Bearer'
        ]);
    }

    public function userInfo()
    {
        $notify[] = 'User Information';
        return responseSuccess('user_info', $notify, [
            'user' => auth()->user()
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        $notify[] = 'Logout Successful';
        return responseSuccess('logout_success', $notify);
    }

    public function findUsername()
    {
        $login = request()->input('username');

        // Check if input is email or username
        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Merge the correct field into request so Auth::attempt can use it  
        request()->merge([$fieldType => $login]);

        return $fieldType;
    }

    public function username()
    {
        return $this->username;
    }

    protected function validateLogin(Request $request)
    {
        $validation_rule = [
            $this->username() => 'required|string',
            'password' => 'required|string',
        ];

        return Validator::make($request->all(), $validation_rule);
    }
}
