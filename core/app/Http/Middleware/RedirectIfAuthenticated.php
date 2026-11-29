<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle($request, Closure $next, $guard = null)
    {

        if (Auth::guard($guard)->check()) {
            // 'user.home' was never a defined route, so every authed revisit
            // of a login page 500'd (RouteNotFoundException). Redirect by URL:
            // guests to their dashboard, everyone else to site home.
            return redirect($guard === 'guest' ? '/guest/dashboard' : '/');
        }

        return $next($request);

    }
}
