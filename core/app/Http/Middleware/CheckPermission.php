<?php

namespace App\Http\Middleware;

use App\Models\Owner;
use App\Models\Role;
use Closure;
use Illuminate\Http\Request;

/**
 * Phase 2: Role-Based Access Control (RBAC) API Enforcement Middleware.
 * 
 * Enforces permission checks across owner and staff API routes.
 * Super owners (parent_id == 0) bypass all checks.
 * Staff members (parent_id > 0) must hold an active role with matching permission codes.
 */
class CheckPermission
{
    public function handle(Request $request, Closure $next, ...$permissions)
    {
        $user = authOwner() ?: $request->user();

        if (!$user) {
            return response()->json([
                'remark' => 'unauthenticated',
                'status' => 'error',
                'message' => ['error' => ['Unauthenticated.']],
            ], 401);
        }

        // Active account check: disabled accounts are rejected and tokens revoked
        if ($user instanceof Owner && $user->status != 1) {
            $user->tokens()->delete();
            return response()->json([
                'remark' => 'account_disabled',
                'status' => 'error',
                'message' => ['error' => ['Your account has been deactivated. Please contact your administrator.']],
            ], 403);
        }

        // Super owner (parent_id == 0) has unrestricted access to everything
        if ($user instanceof Owner && $user->parent_id == 0) {
            return $next($request);
        }

        // If no specific permissions required on route, allow through
        if (empty($permissions)) {
            return $next($request);
        }

        // Staff check: user must have a role
        if (!($user instanceof Owner) || !$user->role_id || !$user->role) {
            return response()->json([
                'remark' => 'permission_denied',
                'status' => 'error',
                'message' => ['error' => ['Your account does not have a role assigned.']],
            ], 403);
        }

        // Check if role has any of the required permissions
        $hasPermission = false;
        foreach ($permissions as $perm) {
            if (Role::hasPermission($perm)) {
                $hasPermission = true;
                break;
            }
        }

        if (!$hasPermission) {
            return response()->json([
                'remark' => 'permission_denied',
                'status' => 'error',
                'message' => ['error' => ['You do not have permission to perform this action.']],
                'required_permissions' => $permissions,
            ], 403);
        }

        return $next($request);
    }
}
