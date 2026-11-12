<?php

namespace App\Http\Controllers\Api\User\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordReset;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ForgotPasswordController extends Controller
{
    /**
     * Group 4: reset codes expire after 15 minutes (tightened from 1
     * hour), are bound to the requested email, are stored hashed, and die
     * on use. The code is never returned in a response.
     */
    public const RESET_CODE_TTL_MINUTES = 15;

    /**
     * Send reset code email
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendResetCodeEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found with this email'
            ], 404);
        }

        // Delete existing reset codes
        PasswordReset::where('email', $user->email)->delete();

        // Generate verification code
        $code = (string) verificationCode(6);

        $passwordReset = new PasswordReset();
        $passwordReset->email = $user->email;
        // Stored hashed: a database read alone must not yield a usable code.
        $passwordReset->token = Hash::make($code);
        $passwordReset->created_at = Carbon::now();
        $passwordReset->save();

        // Send notification (simplified for now)
        // In real implementation, you would send email with code
        $notify[] = 'Verification code sent to email';

        return response()->json([
            'success' => true,
            'message' => 'Reset code sent successfully',
            'data' => [
                'email' => $user->email,
                // Group 4: the code is NEVER returned in the response. The
                // old response leaked it, so anyone could reset any
                // account's password without access to its mailbox.
            ]
        ]);
    }

    /**
     * Verify reset code
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|size:6',
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $reset = $this->findValidCode($request->email, (string) $request->code);

        if (!$reset) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid verification code'
            ], 400);
        }

        // Check if code is expired (15 minutes)
        if ($this->codeExpired($reset)) {
            return response()->json([
                'success' => false,
                'message' => 'Verification code has expired'
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Code verified successfully',
            'data' => [
                'email' => $request->email,
                'token' => $request->code
            ]
        ]);
    }

    /**
     * Reset password
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function reset(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:6|confirmed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $reset = $this->findValidCode($request->email, (string) $request->token);

        if (!$reset) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid reset token'
            ], 400);
        }

        // Check if token is expired (15 minutes)
        if ($this->codeExpired($reset)) {
            return response()->json([
                'success' => false,
                'message' => 'Reset token has expired'
            ], 400);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        // Update password
        $user->password = bcrypt($request->password);
        $user->save();

        // Delete used reset token
        PasswordReset::where('email', $request->email)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully'
        ]);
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

    /**
     * Find field type (email or username)
     *
     * @return string
     */
    private function findFieldType()
    {
        $input = request()->input('value');
        
        if (filter_var($input, FILTER_VALIDATE_EMAIL)) {
            return 'email';
        }
        
        return 'username';
    }
}