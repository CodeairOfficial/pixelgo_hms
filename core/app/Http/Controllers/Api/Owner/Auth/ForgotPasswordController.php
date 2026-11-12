<?php

namespace App\Http\Controllers\Api\Owner\Auth;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\OwnerPasswordReset;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ForgotPasswordController extends Controller
{
    /**
     * Group 4 (FA-146/FA-147/FA-148): reset codes are single-use, bound to
     * the requested email, expire after 15 minutes, and are stored hashed.
     * Only one active code exists per email: sending a new code deletes
     * any prior ones (including web-panel codes for the same email).
     */
    public const RESET_CODE_TTL_MINUTES = 15;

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

        $code = (string) verificationCode(6);

        // One active code per email: a new send invalidates any prior code.
        OwnerPasswordReset::where('email', $owner->email)->delete();

        $ownerPasswordReset = new OwnerPasswordReset();
        $ownerPasswordReset->email = $owner->email;
        // Stored hashed (FA-146): a database read alone must not yield a
        // usable code. Verification uses Hash::check, never a plaintext
        // lookup, so hashed rows are invisible to the web panel's
        // plaintext lookup and vice versa.
        $ownerPasswordReset->token = Hash::make($code);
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

        $code = str_replace(' ', '', (string) $request->code);
        $reset = $this->findValidCode($request->email, $code);

        if (!$reset) {
            return responseError('invalid_code', ['Invalid verification code'], 400);
        }

        if ($this->codeExpired($reset)) {
            return responseError('invalid_code', ['Verification code has expired'], 400);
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

        $code = str_replace(' ', '', (string) $request->code);
        $reset = $this->findValidCode($request->email, $code);

        if (!$reset) {
            return responseError('invalid_code', ['Invalid verification code'], 400);
        }

        if ($this->codeExpired($reset)) {
            return responseError('invalid_code', ['Verification code has expired'], 400);
        }

        $owner = Owner::where('email', $request->email)->first();
        if (!$owner) {
            return responseError('not_found', ['Owner not found'], 404);
        }

        $owner->password = Hash::make($request->password);
        $owner->save();

        // Single-use: the code dies with the reset. A second use of the
        // same code finds no row and fails.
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

    /**
     * Find the reset row for this email whose hashed token matches the
     * submitted code. Rows are email-bound: a code issued for another
     * email never matches here.
     */
    protected function findValidCode(string $email, string $code): ?OwnerPasswordReset
    {
        $rows = OwnerPasswordReset::where('email', $email)->orderByDesc('created_at')->get();
        foreach ($rows as $row) {
            // Legacy rows hold plaintext or truncated (pre-Group 4,
            // varchar(40)) tokens, which Hash::check rejects with a
            // RuntimeException. Skip them instead of 500ing: they can
            // never match a hashed lookup.
            try {
                if (Hash::check($code, $row->token)) {
                    return $row;
                }
            } catch (\RuntimeException $e) {
                continue;
            }
        }
        return null;
    }

    protected function codeExpired(OwnerPasswordReset $row): bool
    {
        return Carbon::parse($row->created_at)->diffInMinutes(Carbon::now()) > self::RESET_CODE_TTL_MINUTES;
    }
}
