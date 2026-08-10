<?php

namespace App\Http\Controllers\Reseller\Auth;

use App\Http\Controllers\Controller;
use App\Models\Reseller;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    use RegistersUsers;

    public function __construct()
    {
        $this->middleware('reseller.guest');
    }

    public function showRegistrationForm()
    {
        $pageTitle = "Reseller Registration";
        return view('reseller.auth.register', compact('pageTitle'));
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'firstname' => 'required|string|max:40',
            'lastname' => 'required|string|max:40',
            'email' => 'required|string|email|max:40|unique:resellers',
            'mobile' => 'required|string|max:40|unique:resellers',
            'username' => 'required|alpha_num|unique:resellers|min:6',
            'password' => 'required|string|min:6|confirmed',
        ]);
    }

    protected function create(array $data)
    {
        $reseller = new Reseller();
        $reseller->firstname = $data['firstname'];
        $reseller->lastname = $data['lastname'];
        $reseller->email = $data['email'];
        $reseller->mobile = $data['mobile'];
        $reseller->username = $data['username'];
        $reseller->password = Hash::make($data['password']);
        $reseller->referral_code = strtoupper(Str::random(10));
        $reseller->status = 1;
        $reseller->ev = 1; // Assuming auto-verify for now or handled by middleware later
        $reseller->sv = 1;
        $reseller->save();

        return $reseller;
    }

    protected function guard()
    {
        return auth()->guard('reseller');
    }
}
