<?php

namespace App\Http\Controllers\Api\Owner\Auth;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\OwnerLogin;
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

        $owner = Owner::where($this->username, $request->{$this->username})->first();

        if (!$owner || !Hash::check($request->password, $owner->password)) { 
            $notify[] = 'Unauthorized owner';
            return responseError('unauthorized_user', $notify);
        }

        // Auth::guard('owner')->attempt() uses sessions which might fail in stateless API contexts 
        // without proper guard configuration, so we manually check and log them in via Sanctum.
        
        // Check if owner is active
        if ($owner->status != 1) { // Assuming 1 is active, check constants later
             $notify[] = 'Account is not active';
             return responseError('account_inactive', $notify);
        }

        $tokenResult = $owner->createToken('owner_token', ['owner'])->plainTextToken;
        $this->saveLoginLog($request, $owner);
        
        $notify[] = 'Login Successful';

        return responseSuccess('login_success', $notify, [
            'user' => $owner,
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

    public function updateProfile(Request $request)
    {
        $owner = auth()->user();
        
        $validator = Validator::make($request->all(), [
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'mobile' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $owner->firstname = $request->firstname;
        $owner->lastname = $request->lastname;
        $owner->mobile = $request->mobile;
        
        // Handle Image Upload if needed later
        // if ($request->hasFile('image')) { ... }

        $owner->save();

        $notify[] = 'Profile updated successfully';
        return responseSuccess('profile_updated', $notify, [
            'user' => $owner
        ]);
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $owner = auth()->user();
        if (!Hash::check($request->current_password, $owner->password)) {
            $notify[] = 'Current password does not match';
            return responseError('password_mismatch', $notify);
        }

        $owner->password = Hash::make($request->password);
        $owner->save();

        $notify[] = 'Password changed successfully';
        return responseSuccess('password_changed', $notify);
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

    protected function saveLoginLog($request, $owner)
    {
        $ip = getRealIP();
        $exist = OwnerLogin::where('owner_ip', $ip)->first();
        $ownerLogin = new OwnerLogin();
        if ($exist) {
            $ownerLogin->longitude = $exist->longitude;
            $ownerLogin->latitude = $exist->latitude;
            $ownerLogin->city = $exist->city;
            $ownerLogin->country_code = $exist->country_code;
            $ownerLogin->country = $exist->country;
        } else {
            $info = json_decode(json_encode(getIpInfo()), true);
            $ownerLogin->longitude = @implode(',', $info['long']);
            $ownerLogin->latitude = @implode(',', $info['lat']);
            $ownerLogin->city = @implode(',', $info['city']);
            $ownerLogin->country_code = @implode(',', $info['code']);
            $ownerLogin->country = @implode(',', $info['country']);
        }

        $userAgent = osBrowser();
        $ownerLogin->owner_id = $owner->id;
        $ownerLogin->owner_ip =  $ip;

        $ownerLogin->browser = @$userAgent['browser'];
        $ownerLogin->os = @$userAgent['os_platform'];
        $ownerLogin->save();
    }
}
