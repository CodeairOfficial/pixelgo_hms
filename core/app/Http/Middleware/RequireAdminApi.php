<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;

/**
 * A9 fix (2026-11-27): the legacy and v1 admin API groups were guarded
 * only by `auth:sanctum`, so any valid Sanctum token (owner, guest, user,
 * staff, reseller) could read admin endpoints such as
 * /api/admin/dashboard and /api/admin/hotels/all.
 *
 * This middleware requires the bearer token to belong to an Admin model
 * AND to carry the `admin` ability (the ability the admin login issues:
 * Admin\Auth\LoginController creates tokens with ['admin']).
 *
 * The type check is the decisive one: a token created without explicit
 * abilities gets Sanctum's wildcard ['*'], so tokenCan('admin') alone
 * would pass for a plain user token. The ability check is defence in
 * depth for admin tokens issued for a narrower purpose.
 *
 * A request authenticated without a token (session) still passes when
 * the user is an Admin; session admins reach the API only through
 * auth:sanctum in any case.
 */
class RequireAdminApi
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || !$user instanceof Admin) {
            return response()->json([
                'remark' => 'forbidden',
                'status' => 'error',
                'message' => ['error' => ['This endpoint is for administrators only']],
            ], 403);
        }

        $token = $user->currentAccessToken();

        if ($token !== null && !$token->can('admin')) {
            return response()->json([
                'remark' => 'forbidden',
                'status' => 'error',
                'message' => ['error' => ['This token does not have admin access']],
            ], 403);
        }

        return $next($request);
    }
}
