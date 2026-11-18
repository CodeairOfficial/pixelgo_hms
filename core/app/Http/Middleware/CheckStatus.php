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
            if ($user->status  && $user->ev  && $user->sv) {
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
