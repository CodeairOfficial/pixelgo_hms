<?php

namespace App\Http\Controllers\Api\Owner\Auth;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\OwnerPasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ForgotPasswordController extends Controller
{
    public function sendResetCodeEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $owner = Owner::where('email', $request->email)->first();
        if (!$owner) {
            return responseError('not_found', ['User with this email not found'], 404);
        }

        $code = verificationCode(6);
        $ownerPasswordReset = new OwnerPasswordReset();
        $ownerPasswordReset->email = $owner->email;
        $ownerPasswordReset->token = $code;
        $ownerPasswordReset->created_at = date("Y-m-d H:i:s");
        $ownerPasswordReset->save();

        $ownerIpInfo = getIpInfo();
        $ownerBrowser = osBrowser();
        
        notify($owner, 'PASS_RESET_CODE', [
            'code' => $code,
            'operating_system' => @$ownerBrowser['os_platform'],
            'browser' => @$ownerBrowser['browser'],
            'ip' => @$ownerIpInfo['ip'],
            'time' => @$ownerIpInfo['time']
        ], ['email'], false);

        return responseSuccess('code_sent', ['Password reset code sent to your email']);
    }

    public function verifyCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'code' => 'required'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $code = str_replace(' ', '', $request->code);
        $reset = OwnerPasswordReset::where('email', $request->email)->where('token', $code)->first();

        if (!$reset) {
            return responseError('invalid_code', ['Invalid verification code'], 400);
        }

        return responseSuccess('code_verified', ['Verification successful']);
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'code' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $code = str_replace(' ', '', $request->code);
        $reset = OwnerPasswordReset::where('email', $request->email)->where('token', $code)->first();

        if (!$reset) {
            return responseError('invalid_code', ['Invalid verification code'], 400);
        }

        $owner = Owner::where('email', $request->email)->first();
        if (!$owner) {
            return responseError('not_found', ['Owner not found'], 404);
        }

        $owner->password = Hash::make($request->password);
        $owner->save();

        $reset->delete();

        $ownerIpInfo = getIpInfo();
        $ownerBrowser = osBrowser();
        notify($owner, 'PASS_RESET_DONE', [
            'operating_system' => @$ownerBrowser['os_platform'],
            'browser' => @$ownerBrowser['browser'],
            'ip' => @$ownerIpInfo['ip'],
            'time' => @$ownerIpInfo['time']
        ], ['email'], false);

        return responseSuccess('password_reset', ['Password reset successfully']);
    }
}
