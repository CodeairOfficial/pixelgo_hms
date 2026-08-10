<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckStep
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard('owner')->user();

        if (!$user) {
            return $next($request);
        }

        // If setup is complete (e.g. step 5), allow everything
        if ($user->setup_step >= 5) {
            // Prevent access to onboarding routes if already completed? 
            // Maybe redirect to dashboard if they try to go back to onboarding?
            if ($request->routeIs('owner.onboarding.*')) {
                return redirect()->route('owner.dashboard');
            }
            return $next($request);
        }

        // If not complete, enforce step
        // List of onboarding routes
        if ($request->routeIs('owner.onboarding.*') || $request->routeIs('owner.logout')) {
            // Allow them to be in the onboarding loop or logout
            // We could be stricter here and force the specific step route, 
            // but for now let's just allow the group.
            return $next($request);
        }

        // Redirect to the correct step
        if ($user->setup_step == 0) {
            return redirect()->route('owner.onboarding.plan');
        } elseif ($user->setup_step == 1) {
            return redirect()->route('owner.onboarding.payment');
        } elseif ($user->setup_step == 2) {
            return redirect()->route('owner.onboarding.subdomain');
        } elseif ($user->setup_step == 3) {
            return redirect()->route('owner.onboarding.template');
        }

        return $next($request);
    }
}
