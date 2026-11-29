<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RegistrationStep
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        // profile_complete is a guest-user registration concept;
        // Owner/Admin tokenables have no such column, and the owner
        // API surface never applies this gate.
        if ($user instanceof \App\Models\User && !$user->profile_complete) {
            // Auto-complete profile for registered/social users so they are never trapped in a loop
            if ($user->provider || !empty($user->email) || !empty($user->firstname)) {
                $user->profile_complete = 1;
                if (empty($user->username)) {
                    $base = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', $user->firstname ?: 'guest'));
                    $user->username = ($base ?: 'guest') . '_' . $user->id;
                }
                $user->save();
                return $next($request);
            }

            if ($request->is('api/*')) {
                $notify[] = 'Please complete your profile to go next';
                return response()->json([
                    'remark'=>'profile_incomplete',
                    'status'=>'error',
                    'message'=>['error'=>$notify],
                ]);
            }else{
                return to_route('user.data');
            }
        }
        return $next($request);
    }
}
