<?php

namespace App\Http\Controllers\User;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\User;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    /**
     * One-click direct email verification link from notification email
     * Route: /verify-email/{code}/{email}
     */
    public function verifyByLink(Request $request, $code, $email)
    {
        $code = trim($code);
        $email = strtolower(trim($email));

        $user = User::where('email', $email)->first();
        $isOwner = false;

        if (!$user) {
            $user = Owner::where('email', $email)->first();
            $isOwner = true;
        }

        if (!$user) {
            $pageTitle = 'Verification Failed';
            $status = 'not_found';
            $message = 'No account found matching this email address.';
            return view('templates.basic.email_verified', compact('pageTitle', 'status', 'message'));
        }

        // Already verified
        if ($user->ev == Status::VERIFIED) {
            $pageTitle = 'Email Already Verified';
            $status = 'already_verified';
            $message = 'Your email address is already verified. You can log in and use your PixelGo account.';
            return view('templates.basic.email_verified', compact('pageTitle', 'status', 'message', 'user', 'isOwner'));
        }

        // Verify with code
        if (!empty($user->ver_code) && $user->ver_code == $code) {
            $user->ev = Status::VERIFIED;
            $user->ver_code = null;
            $user->ver_code_send_at = null;
            $user->save();

            $pageTitle = 'Email Verified Successfully';
            $status = 'success';
            $message = 'Your email address has been verified successfully! You can now access all PixelGo features.';
            return view('templates.basic.email_verified', compact('pageTitle', 'status', 'message', 'user', 'isOwner'));
        }

        // Code mismatch or expired
        $pageTitle = 'Invalid Verification Link';
        $status = 'invalid';
        $message = 'This email verification link is invalid or has expired. Please open the PixelGo application to request a new verification link.';
        return view('templates.basic.email_verified', compact('pageTitle', 'status', 'message', 'user', 'isOwner'));
    }
}
