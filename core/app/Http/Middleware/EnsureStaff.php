<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureStaff
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user) {
            abort(401);
        }
        if (empty($user->parent_id)) {
            abort(403);
        }
        if ($user->status != 1) {
            $user->tokens()->delete();
            return response()->json([
                'remark' => 'account_disabled',
                'status' => 'error',
                'message' => ['error' => ['Your account has been deactivated. Please contact your administrator.']],
            ], 403);
        }
        return $next($request);
    }
}

