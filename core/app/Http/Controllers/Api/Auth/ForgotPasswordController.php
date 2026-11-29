<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordReset;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;

class ForgotPasswordController extends Controller
{
    /**
     * Group 4 (FA-067/FA-151/FA-220): reset codes expire after 15 minutes,
     * are bound to the requested email, are stored hashed, and die on use.
     */
    public const RESET_CODE_TTL_MINUTES = 15;

    public function sendResetCodeEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'value'=>'required'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $fieldType = $this->findFieldType();
        $user = User::where($fieldType, $request->value)->first();

        if (!$user) {
            $notify[] = 'The account could not be found';
            return responseError('validation_error', $notify);
        }

        PasswordReset::where('email', $user->email)->delete();
        $code = (string) verificationCode(6);
        $password = new PasswordReset();
        $password->email = $user->email;
        // Stored hashed (FA-151): a database read alone must not yield a
        // usable code. Verification uses Hash::check, never a plaintext
        // lookup.
        $password->token = Hash::make($code);
        $password->created_at = Carbon::now();
        $password->save();

        $userIpInfo = getIpInfo();
        $userBrowserInfo = osBrowser();
        notify($user, 'PASS_RESET_CODE', [
            'code' => $code,
            'operating_system' => @$userBrowserInfo['os_platform'],
            'browser' => @$userBrowserInfo['browser'],
            'ip' => @$userIpInfo['ip'],
            'time' => @$userIpInfo['time']
        ],['email']);

        $email = $user->email;
        $response[] = 'Verification code sent to mail';

        return responseSuccess('code_sent', $response, [
            'email'=>$email
        ]);
    }

    public function verifyCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required',
            'email' => 'required'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }
        $code =  $request->code;

        $reset = $this->findValidCode($request->email, (string) $code);
        if (!$reset) {
            $notify[] = 'Verification code doesn\'t match';
            return responseError('validation_error', $notify);
        }

        if ($this->codeExpired($reset)) {
            $notify[] = 'Verification code has expired';
            return responseError('validation_error', $notify);
        }

        $notify[] = 'You can change your password';

        return responseSuccess('verified', $notify);
    }

    public function reset(Request $request)
    {

        $validator = Validator::make($request->all(), $this->rules());

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }


        // Group 4 (FA-067): the code is bound to the request email. The
        // old token-only lookup let a code issued for one account reset
        // any account it was presented against.
        $reset = $this->findValidCode($request->email, (string) $request->token);
        if (!$reset) {
            $response[] = 'Invalid verification code';
            return responseError('validation_error', $response);
        }

        if ($this->codeExpired($reset)) {
            $response[] = 'Verification code has expired';
            return responseError('validation_error', $response);
        }

        $user = User::where('email', $reset->email)->first();
        if (!$user) {
            $response[] = 'Invalid verification code';
            return responseError('validation_error', $response);
        }
        $user->password = bcrypt($request->password);
        $user->save();

        // Single-use: the code dies with the reset. A second use of the
        // same code finds no row and fails. (Query delete, not
        // $reset->delete(): password_resets has no id column, so an
        // Eloquent delete on the model 500s with "Unknown column 'id'".)
        PasswordReset::where('email', $reset->email)->delete();



        $userIpInfo = getIpInfo();
        $userBrowser = osBrowser();
        notify($user, 'PASS_RESET_DONE', [
            'operating_system' => @$userBrowser['os_platform'],
            'browser' => @$userBrowser['browser'],
            'ip' => @$userIpInfo['ip'],
            'time' => @$userIpInfo['time']
        ],['email']);


        $response[] = 'Password changed successfully';
        return responseSuccess('password_changed', $response);
    }

    /**
     * Find the reset row for this email whose hashed token matches the
     * submitted code. Rows are email-bound: a code issued for another
     * email never matches here.
     */
    protected function findValidCode(string $email, string $code): ?PasswordReset
    {
        $rows = PasswordReset::where('email', $email)->orderByDesc('created_at')->get();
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

    protected function codeExpired(PasswordReset $row): bool
    {
        return Carbon::parse($row->created_at)->diffInMinutes(Carbon::now()) > self::RESET_CODE_TTL_MINUTES;
    }

    protected function rules()
    {
        $passwordValidation = Password::min((int) (gs('security_password_min_length') ?: 6));
        if (gs('secure_password')) {
            $passwordValidation = $passwordValidation->mixedCase()->numbers()->symbols()->uncompromised();
        }
        return [
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required','confirmed',$passwordValidation],
        ];
    }

    private function findFieldType()
    {
        $input = request()->input('value');

        $fieldType = filter_var($input, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        request()->merge([$fieldType => $input]);
        return $fieldType;
    }
}
