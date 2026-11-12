<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;

/**
 * Group 6 (FA-022/023): the v1 admin API group used the session `admin`
 * (RedirectIfNotAdmin) middleware, which 302-redirected every Bearer-token
 * caller to /admin — the settings endpoints (and the whole v1 admin API)
 * were unreachable from the apps. Same fix Group 4 applied to the owner
 * API (RequireOwnerApi): require a Sanctum-authenticated Admin instead,
 * and answer 403 JSON to anything else.
 */
class RequireAdminApi
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user || !$user instanceof Admin) {
            return response()->json([
                'remark' => 'forbidden',
                'status' => 'error',
                'message' => ['error' => ['This endpoint is for an admin account only']],
            ], 403);
        }

        return $next($request);
    }
}
