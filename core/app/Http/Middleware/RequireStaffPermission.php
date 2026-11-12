<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;

/**
 * Group 4 (FA-058): enforce Role::hasPermission on the staff API.
 *
 * Each staff route prefix maps to one permission code (the codes already
 * in the permissions table, plus owner.guest.requests.* which Group 4
 * seeds for the guest-service-request endpoints). A staff member whose
 * role does not hold the code is denied with 403. Unmapped prefixes
 * (outlet switching, notifications, SIM verification) are governed by
 * their own checks (the staff_outlets pivot for outlets) and pass here.
 *
 * The check uses the explicit-code path of Role::hasPermission, which is
 * strict deny-by-default: an empty role grants nothing.
 */
class RequireStaffPermission
{
    /** Route prefix (after /api/staff/) => required permission code. */
    protected array $map = [
        'guest-requests' => 'owner.guest.requests.*',
        'pos/kot' => 'owner.restaurant.pos.*',
        'housekeeping' => 'owner.housekeeping.*',
        'operations/laundry' => 'owner.housekeeping.*',
        'maintenance' => 'owner.maintenance.*',
        'restaurant/kitchen' => 'owner.restaurant.kitchen.*',
    ];

    public function handle(Request $request, Closure $next)
    {
        $path = trim($request->path(), '/');
        $prefix = preg_replace('#^api/staff/#', '', $path);

        foreach ($this->map as $routePrefix => $code) {
            if ($prefix === $routePrefix || str_starts_with($prefix, $routePrefix . '/')) {
                if (!Role::hasPermission($code)) {
                    return response()->json([
                        'remark' => 'forbidden',
                        'status' => 'error',
                        'message' => ['error' => ['Your role does not allow this action']],
                    ], 403);
                }
                break;
            }
        }

        return $next($request);
    }
}
