<?php

namespace App\Http\Controllers\Reseller\Auth;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public $redirectTo = 'reseller';

    public function __construct()
    {
        $this->middleware('reseller.guest')->except('logout');
    }

    public function showLoginForm()
    {
        $pageTitle = "Reseller Login";
        return view('reseller.auth.login', compact('pageTitle'));
    }

    protected function guard()
    {
        return auth()->guard('reseller');
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        if (
            method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)
        ) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            return $this->sendLoginResponse($request);
        }

        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    public function logout(Request $request)
    {
        $this->guard()->logout();
        $request->session()->invalidate();
        return $this->loggedOut($request) ?: redirect()->route('reseller.login');
    }

    public function authenticated(Request $request, $reseller)
    {
        if ($reseller->status == Status::USER_BAN) {
            $this->guard()->logout();
            $notify[] = ['error', 'Your account has been deactivated.'];
            return to_route('reseller.login')->withNotify($notify);
        }

        return to_route('reseller.dashboard');
    }
}
