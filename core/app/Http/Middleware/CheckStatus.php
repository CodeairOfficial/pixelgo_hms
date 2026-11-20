<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class CheckStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::guard('reseller')->check()) {
            $reseller = auth()->guard('reseller')->user();
            if ($reseller->status == 1) {
                return $next($request);
            } else {
                Auth::guard('reseller')->logout();
                return to_route('reseller.login')->withErrors(['error' => 'Your account has been deactivated.']);
            }
        }

        if (Auth::check()) {
            $user = auth()->user();
            // Owner/Admin API tokens are not user-registration
            // subjects: they have no ev/sv verification flow (all 23
            // owners have ev=0, sv=0 yet are active accounts), and the
            // owner API surface never applies this gate. The ev/sv
            // gate below is for guest users only.
            if ($user && !$user instanceof \App\Models\User) {
                return $next($request);
            }
            // Google OAuth users are inherently verified by identity provider
            if ($user->provider) {
                if (!$user->ev || !$user->sv || !$user->profile_complete) {
                    $user->ev = 1;
                    $user->sv = 1;
                    $user->profile_complete = 1;
                    $user->save();
                }
            }
            // Auto-align ev/sv if verification is disabled in system general settings
            if (!gs('sv') && !$user->sv) {
                $user->sv = 1;
                $user->save();
            }
            if (!gs('ev') && !$user->ev) {
                $user->ev = 1;
                $user->save();
            }
            $evRequired = gs('ev') ? (bool) $user->ev : true;
            $svRequired = gs('sv') ? (bool) $user->sv : true;
            if ($user->status && $evRequired && $svRequired) {
                return $next($request);
            } else {
                if ($request->is('api/*')) {
                    $notify[] = 'You need to verify your account first. Please logout and re-login';
                    return response()->json([
                        'remark' => 'unverified',
                        'status' => 'error',
                        'message' => ['error' => $notify],
                        'data' => [
                            'user' => $user
                        ],
                    ]);
                } else {
                    return to_route('user.authorization');
                }
            }
        }
        abort(403);
    }
}
