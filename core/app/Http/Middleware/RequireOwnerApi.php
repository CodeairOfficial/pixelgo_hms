<?php

namespace App\Http\Middleware;

use App\Models\Owner;
use Closure;
use Illuminate\Http\Request;

/**
 * Group 4 (FA-057): the legacy owner API groups are main-owner only.
 *
 * Before this, the api_owner.php group was only `auth:sanctum` +
 * `outlet.resolve`, so any staff token could call every legacy owner
 * endpoint (dashboards, bookings, staff management, withdrawals...).
 * A staff tokenable (parent_id > 0) is now denied with 403; only a main
 * owner (parent_id == 0) passes.
 *
 * This also replaces the session `owner` (RedirectIfNotOwner) middleware
 * on the v1 owner group, which 302-redirected bearer-token users to
 * /vendor and broke the v1 owner API for legitimate owners too.
 */
class RequireOwnerApi
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user || !$user instanceof Owner) {
            return response()->json([
                'remark' => 'forbidden',
                'status' => 'error',
                'message' => ['error' => ['This endpoint is for owners only']],
            ], 403);
        }

        if ($user->status != 1) {
            $user->tokens()->delete();
            return response()->json([
                'remark' => 'account_disabled',
                'status' => 'error',
                'message' => ['error' => ['Your account has been deactivated.']],
            ], 403);
        }

        // Changelogs, scope, and night audit can be accessed by all owner staff accounts
        if ($user->parent_id != 0 && !$request->is('*/changelog*') && !$request->is('*/night-audit*')) {
            return response()->json([
                'remark' => 'forbidden',
                'status' => 'error',
                'message' => ['error' => ['This endpoint is for the main owner account only']],
            ], 403);
        }

        return $next($request);
    }
}
