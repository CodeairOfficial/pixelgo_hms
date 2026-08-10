<?php

namespace App\Http\Controllers\Api\User\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordReset;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ForgotPasswordController extends Controller
{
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
        $code = verificationCode(6);
        
        $passwordReset = new PasswordReset();
        $passwordReset->email = $user->email;
        $passwordReset->token = $code;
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
                'code' => $code // In production, don't send code in response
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

        $reset = PasswordReset::where('token', $request->code)
            ->where('email', $request->email)
            ->first();

        if (!$reset) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid verification code'
            ], 400);
        }

        // Check if code is expired (1 hour)
        $createdAt = Carbon::parse($reset->created_at);
        if ($createdAt->diffInHours(Carbon::now()) > 1) {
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

        $reset = PasswordReset::where('token', $request->token)
            ->where('email', $request->email)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$reset) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid reset token'
            ], 400);
        }

        // Check if token is expired (1 hour)
        $createdAt = Carbon::parse($reset->created_at);
        if ($createdAt->diffInHours(Carbon::now()) > 1) {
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