<?php

namespace App\Http\Middleware;

use App\Models\BusinessOutlet;
use App\Models\Owner;
use App\Services\Authorization\TenantAuthorizationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves the active outlet for the current owner or staff request and binds
 * it to session('active_outlet_id') and request attributes.
 *
 * Security guarantees:
 *   - Rejects inactive/banned owner or staff accounts (and staff whose parent is inactive).
 *   - Enforces tenant ownership for both primary owners (parent_id == 0) and staff (parent_id > 0).
 *   - Enforces assigned outlet restrictions for staff accounts.
 *   - Returns 403 immediately if an explicit X-Outlet-Id or X-Hotel-Id header
 *     points to an unauthorized or cross-tenant outlet.
 */
class ResolveOutletContext
{
    public function __construct(private readonly TenantAuthorizationService $authz)
    {
    }

    public function handle(Request $request, Closure $next, string $mode = 'soft')
    {
        $actor = authOwner();

        if (!$actor) {
            return $next($request);
        }

        if (!$this->authz->isActiveAccount($actor)) {
            return response()->json([
                'remark'  => 'account_inactive',
                'status'  => 'error',
                'message' => ['error' => ['Your account is inactive or employment access has been revoked.']],
            ], Response::HTTP_FORBIDDEN);
        }

        $ownerId = $this->authz->resolveOwnerId($actor);

        // Explicitly reject unauthorized X-Outlet-Id header instead of silently falling back.
        if ($request->hasHeader('X-Outlet-Id')) {
            $headerOutletId = (int) $request->header('X-Outlet-Id');
            if ($headerOutletId <= 0 || !$this->authz->canAccessOutlet($actor, $headerOutletId)) {
                Log::warning('Unauthorized X-Outlet-Id access attempt', [
                    'actor_id'  => $actor->id,
                    'owner_id'  => $ownerId,
                    'outlet_id' => $request->header('X-Outlet-Id'),
                ]);
                return response()->json([
                    'remark'  => 'unauthorized_outlet',
                    'status'  => 'error',
                    'message' => ['error' => ['You do not have permission to manage this outlet.']],
                ], Response::HTTP_FORBIDDEN);
            }
            return $this->bindAndProceed($request, $next, $headerOutletId);
        }

        // Explicitly reject unauthorized X-Hotel-Id header.
        if ($request->hasHeader('X-Hotel-Id')) {
            $hotelId = (int) $request->header('X-Hotel-Id');
            $outletId = $hotelId > 0 ? (int) BusinessOutlet::where('owner_id', $ownerId)
                ->where('hotel_id', $hotelId)
                ->where('is_active', 1)
                ->orderByDesc('is_default')
                ->orderBy('id')
                ->value('id') : 0;

            if ($outletId <= 0 || !$this->authz->canAccessOutlet($actor, $outletId)) {
                Log::warning('Unauthorized X-Hotel-Id access attempt', [
                    'actor_id' => $actor->id,
                    'owner_id' => $ownerId,
                    'hotel_id' => $request->header('X-Hotel-Id'),
                ]);
                return response()->json([
                    'remark'  => 'unauthorized_outlet',
                    'status'  => 'error',
                    'message' => ['error' => ['You do not have permission to manage this outlet.']],
                ], Response::HTTP_FORBIDDEN);
            }
            return $this->bindAndProceed($request, $next, $outletId);
        }

        $resolvedOutletId = $this->resolveFallbackOutletId($actor, $ownerId);

        if ($resolvedOutletId > 0) {
            return $this->bindAndProceed($request, $next, $resolvedOutletId);
        }

        // Staff with no assigned outlets cannot operate on outlet-scoped resources.
        if (!$this->authz->isPrimaryOwner($actor)) {
            $assigned = $this->authz->getAssignedOutletIdsForStaff($actor);
            if ($assigned !== null && count($assigned) === 0) {
                return response()->json([
                    'remark'  => 'no_outlet_assigned',
                    'status'  => 'error',
                    'message' => ['error' => ['No active outlet is assigned to your staff account.']],
                ], Response::HTTP_FORBIDDEN);
            }
        }

        if ($mode === 'strict' && in_array(strtoupper($request->method()), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            Log::warning('Outlet context missing on mutating request', [
                'actor_id' => $actor->id,
                'owner_id' => $ownerId,
                'method'   => $request->method(),
            ]);

            return response()->json([
                'remark'  => 'outlet_required',
                'status'  => 'error',
                'message' => ['error' => ['Outlet context is required. Send X-Outlet-Id header or pick an outlet first.']],
            ], Response::HTTP_BAD_REQUEST);
        }

        return $next($request);
    }

    protected function bindAndProceed(Request $request, Closure $next, int $outletId)
    {
        session()->put('active_outlet_id', $outletId);
        $request->attributes->set('active_outlet_id', $outletId);

        $hotelId = BusinessOutlet::where('id', $outletId)->value('hotel_id');
        if ($hotelId) {
            session()->put('active_hotel_id', (int) $hotelId);
        }

        return $next($request);
    }

    protected function resolveFallbackOutletId(Owner $actor, int $ownerId): int
    {
        $sessionOutletId = (int) session()->get('active_outlet_id');
        if ($sessionOutletId > 0 && $this->authz->canAccessOutlet($actor, $sessionOutletId)) {
            return $sessionOutletId;
        }

        if (!$this->authz->isPrimaryOwner($actor)) {
            $assigned = $this->authz->getAssignedOutletIdsForStaff($actor);
            if (!empty($assigned)) {
                return (int) $assigned[0];
            }
            return 0;
        }

        $fallback = (int) getCurrentOutletId();
        return ($fallback > 0 && $this->authz->canAccessOutlet($actor, $fallback)) ? $fallback : 0;
    }
}
