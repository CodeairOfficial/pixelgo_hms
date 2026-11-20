<?php

namespace App\Http\Controllers\Api\Auth;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\SocialLogin;
use App\Models\Owner;
use App\Models\User;
use App\Models\UserLogin;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Laravel\Sanctum\PersonalAccessToken;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */

    protected $username;

    /**
     * Create a new controller instance.
     *
     * @return void
     */


    public function __construct()
    {
        parent::__construct();
    }

    public function login(Request $request)
    {
        $this->username = $this->findUsername();
        $validator = $this->validateLogin($request);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $loginId = $request->{$this->username};

        $user = User::where($this->username, $loginId)->first();
        if ($user && Hash::check($request->password, $user->password)) {
            if ($user->status != Status::USER_ACTIVE) {
                $notify[] = 'Account is not active';
                return responseError('account_inactive', $notify);
            }

            if (!gs('sv') && !$user->sv) {
                $user->sv = Status::VERIFIED;
            }
            if (!gs('ev') && !$user->ev) {
                $user->ev = Status::VERIFIED;
            }
            if (!$user->profile_complete) {
                $user->profile_complete = Status::YES;
                if (empty($user->username)) {
                    $base = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', $user->firstname ?: 'guest'));
                    $user->username = ($base ?: 'guest') . '_' . $user->id;
                }
            }
            $user->save();

            $tokenResult = $user->createToken('auth_token', ['user'])->plainTextToken;
            try {
                $this->authenticated($request, $user);
            } catch (\Throwable $e) {
                Log::warning('User login log failed: ' . $e->getMessage(), ['user_id' => $user->id]);
            }
            $notify[] = 'Login Successful';

            return responseSuccess('login_success', $notify, [
                'user' => $user,
                'user_type' => 'user',
                'access_token' => $tokenResult,
                'token_type' => 'Bearer'
            ]);
        }

        // Owner Login — email only (owners table has no username column on prod schema).
        // Always look up by email regardless of what findUsername() decided, to avoid 500.
        $loginInput = $request->input('username') ?? $request->input('email');
        $owner = Owner::where('email', $loginInput)->first();
        if ($owner && Hash::check($request->password, $owner->password)) {
            if ($owner->status != Status::USER_ACTIVE) {
                $notify[] = 'Account is not active';
                return responseError('account_inactive', $notify);
            }

            $tokenResult = $owner->createToken('owner_token', ['owner'])->plainTextToken;
            $notify[] = 'Login Successful';
            return responseSuccess('login_success', $notify, [
                'user' => $owner,
                'user_type' => 'owner',
                'access_token' => $tokenResult,
                'token_type' => 'Bearer'
            ]);
        }

        $notify[] = 'Unauthorized user';
        return responseError('unauthorized_user', $notify);
    }

    public function findUsername()
    {
        $login = request()->input('username') ?? request()->input('email');

        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        request()->merge([$fieldType => $login]);
        return $fieldType;
    }

    public function username()
    {
        return $this->username;
    }

    protected function validateLogin(Request $request)
    {
        $validationRule = [
            $this->username() => 'required|string',
            'password' => 'required|string',
        ];

        $validate = Validator::make($request->all(), $validationRule);
        return $validate;
    }

    /**
     * Group 8 (FA-092): logout revokes only THIS token. The old code
     * deleted every token the user owned, logging them out of every
     * device at once.
     */
    public function logout()
    {
        $token = auth()->user()->currentAccessToken();
        if ($token) {
            $token->delete();
        }

        $notify[] = 'Logout Successful';
        return responseSuccess('logout_success', $notify);
    }

    public function authenticated(Request $request, $user)
    {
        $ip = getRealIP();
        $exist = UserLogin::where('user_ip', $ip)->first();
        $userLogin = new UserLogin();
        if ($exist) {
            $userLogin->longitude =  $exist->longitude;
            $userLogin->latitude =  $exist->latitude;
            $userLogin->city =  $exist->city;
            $userLogin->country_code = $exist->country_code;
            $userLogin->country =  $exist->country;
        } else {
            $info = json_decode(json_encode(getIpInfo()), true);
            $userLogin->longitude =  @implode(',', $info['long'] ?? []);
            $userLogin->latitude =  @implode(',', $info['lat'] ?? []);
            $userLogin->city =  @implode(',', $info['city'] ?? []);
            $userLogin->country_code = @implode(',', $info['code'] ?? []);
            $userLogin->country =  @implode(',', $info['country'] ?? []);
        }

        $userAgent = osBrowser();
        $userLogin->user_id = $user->id;
        $userLogin->user_ip =  $ip;

        $userLogin->browser = @$userAgent['browser'];
        $userLogin->os = @$userAgent['os_platform'];
        $userLogin->save();
    }

    public function checkToken(Request $request)
    {
        $validationRule = [
            'token' => 'required',
        ];

        $validator = Validator::make($request->all(), $validationRule);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }
        $exists = PersonalAccessToken::where('token', hash('sha256', $request->token))->exists();
        if ($exists) {
            $notify[] = 'Token exists';
            return responseSuccess('token_exists', $notify);
        }
        $notify[] = 'Token doesn\'t exists';
        return responseError('token_not_exists', $notify);
    }

    public function socialLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'provider' => 'required|in:google,facebook,linkedin',
            'token'    => 'required',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $provider    = $request->provider;
        $socialLogin = new SocialLogin($provider, true);
        try {
            $loginResponse = $socialLogin->login();
            $notify[] = 'Login Successful';
            return responseSuccess('login_success', $notify, $loginResponse);
        } catch (\Exception $e) {
            $notify[] = $e->getMessage();
            return responseError('login_error', $notify);
        }
    }
}
