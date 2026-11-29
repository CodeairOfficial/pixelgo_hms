<?php

namespace App\Http\Controllers\Api;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthorizationController extends Controller
{
    // Admins have no user email/mobile verification flow (the admins
    // table has no ver_code, ev or sv columns), so a staff token
    // reaching this user-verification controller would 500 on save().
    // Refuse it with a clean error instead of adding dead columns
    // to a staff table for a flow admins never use.
    protected function rejectAdminAccount($user)
    {
        if ($user instanceof \App\Models\Admin) {
            return responseError('validation_error', ['This endpoint is not available for admin accounts']);
        }
        return null;
    }

    protected function checkCodeValidity($user,$addMin = 2){
        if (!$user->ver_code_send_at){
            return false;
        }
        if ($user->ver_code_send_at->addMinutes($addMin) < Carbon::now()) {
            return false;
        }
        return true;
    }

    public function authorization()
    {
        $user = auth()->user();
        if ($response = $this->rejectAdminAccount($user)) {
            return $response;
        }
        if ($user->provider) {
            $user->ev = Status::VERIFIED;
            $user->sv = Status::VERIFIED;
            $user->profile_complete = Status::YES;
            $user->save();
            $notify[] = 'You are already verified';
            return responseSuccess('already_verified', $notify, ['user' => $user]);
        }
        if (!$user->status) {
            $type = 'ban';
        }elseif(gs('ev') && !$user->ev) {
            $type = 'email';
            $notifyTemplate = 'EVER_CODE';
        }elseif (gs('sv') && !$user->sv) {
            $type = 'sms';
            $notifyTemplate = 'SVER_CODE';
        }else{
            if (!gs('ev') && !$user->ev) {
                $user->ev = Status::VERIFIED;
            }
            if (!gs('sv') && !$user->sv) {
                $user->sv = Status::VERIFIED;
            }
            $user->save();
            $notify[] = 'You are already verified';
            return responseSuccess('already_verified', $notify, ['user' => $user]);
        }

        if (!$this->checkCodeValidity($user) && ($type != 'ban')) {
            $user->ver_code = verificationCode(6);
            $user->ver_code_send_at = Carbon::now();
            $user->save();
            $verifyUrl = route('user.verify.email.link', ['code' => $user->ver_code, 'email' => $user->email]);
            notify($user, $notifyTemplate, [
                'code' => $user->ver_code,
                'link' => $verifyUrl,
            ],[$type]);
        }

        $notify[] = 'Verify your account';
        return responseSuccess('code_sent', $notify, ['ver_code_send_at' => $user->ver_code_send_at]);

    }


    public function sendVerifyCode($type)
    {
        $user = auth()->user();
        if ($response = $this->rejectAdminAccount($user)) {
            return $response;
        }

        if ($this->checkCodeValidity($user)) {
            $targetTime = $user->ver_code_send_at->addMinutes(2)->timestamp;
            $delay = $targetTime - time();

            $notify[] = 'Please try after ' . $delay . ' seconds';
            return responseError('validation_error', $notify);
        }

        $user->ver_code = verificationCode(6);
        $user->ver_code_send_at = Carbon::now();
        $user->save();

        if ($type == 'email') {
            $type = 'email';
            $notifyTemplate = 'EVER_CODE';
        } else {
            $type = 'sms';
            $notifyTemplate = 'SVER_CODE';
        }

        $verifyUrl = route('user.verify.email.link', ['code' => $user->ver_code, 'email' => $user->email]);
        notify($user, $notifyTemplate, [
            'code' => $user->ver_code,
            'link' => $verifyUrl,
        ],[$type]);

        $notify[] = 'Verification code sent successfully';
        return responseSuccess('code_sent', $notify);
    }

    public function emailVerification(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required',
        ]);

        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $user = auth()->user();
        if ($response = $this->rejectAdminAccount($user)) {
            return $response;
        }

        if ($user->ver_code == $request->code) {
            $user->ev = Status::VERIFIED;
            $user->ver_code = null;
            $user->ver_code_send_at = null;
            $user->save();
            $notify[] = 'Email verified successfully';
            return responseSuccess('email_verified', $notify, [ 'user' => $user ]);
        }

        $notify[] = 'Verification code doesn\'t match';
        return responseError('validation_error', $notify);
    }

    public function mobileVerification(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required',
        ]);

        if ($validator->fails()) return responseError('validation_error', $validator->errors());


        $user = auth()->user();
        if ($response = $this->rejectAdminAccount($user)) {
            return $response;
        }
        if ($user->ver_code == $request->code) {
            $user->sv = Status::VERIFIED;
            $user->ver_code = null;
            $user->ver_code_send_at = null;
            $user->save();
            $notify[] = 'Mobile verified successfully';
            return responseSuccess('mobile_verified', $notify, [ 'user' => $user ]);
        }
        $notify[] = 'Verification code doesn\'t match';
        return responseError('validation_error', $notify);
    }
}
