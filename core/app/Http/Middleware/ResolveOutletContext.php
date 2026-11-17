<?php

namespace App\Http\Middleware;

use App\Models\BusinessOutlet;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves the active outlet for the current request and binds it to the
 * session under `active_outlet_id`. The CurrentOwner trait reads that key
 * to scope Eloquent queries to the right outlet.
 *
 * Resolution order (first hit wins):
 *   1. X-Outlet-Id header (canonical — going forward)
 *   2. X-Hotel-Id header (compat shim — resolves to outlet via hotel+module)
 *   3. existing session('active_outlet_id') if owned by current owner
 *   4. helper getCurrentOutletId() fallback chain (hotel context → default → first)
 *
 * Every resolved outlet is validated against the authenticated owner's
 * parent_id. A header pointing at someone else's outlet is rejected.
 *
 * On mutating requests (POST/PUT/PATCH/DELETE) when no outlet can be
 * resolved AND the middleware is in strict mode, returns 400. Read
 * requests degrade silently — the trait will fall back to owner-only or
 * hotel-only scope.
 *
 * Usage:
 *   Route::middleware(['outlet.resolve'])->group(...)         // soft mode
 *   Route::middleware(['outlet.resolve:strict'])->group(...)  // strict — 400 if missing on writes
 */
class ResolveOutletContext
{
    public function handle(Request $request, Closure $next, string $mode = 'soft')
    {
        $owner = authOwner();

        // Not logged in or Super Vendor (parent_id == 0): nothing to scope.
        if (!$owner || $owner->parent_id == 0) {
            return $next($request);
        }

        $ownerId = (int) $owner->parent_id;
        $resolvedOutletId = $this->resolveOutletId($request, $ownerId);

        if ($resolvedOutletId) {
            session()->put('active_outlet_id', $resolvedOutletId);
            $request->attributes->set('active_outlet_id', $resolvedOutletId);

            // Keep active_hotel_id and active_property_id consistent with
            // the resolved outlet so all code paths keep working.
            $outletRow = BusinessOutlet::where('id', $resolvedOutletId)->first(['property_id', 'hotel_id']);
            $propId = $outletRow?->property_id ?: $outletRow?->hotel_id;
            if ($propId) {
                session()->put('active_property_id', (int) $propId);
                session()->put('active_hotel_id', (int) $propId);
                $request->attributes->set('active_property_id', (int) $propId);
            }

            return $next($request);
        }

        // No outlet resolvable. In strict mode, fail mutating requests so
        // the client surfaces a clear error instead of silently writing to
        // owner-only scope (which is the failure mode that triggered this
        // whole rework — events bleeding across outlets of the same vendor).
        if ($mode === 'strict' && in_array(strtoupper($request->method()), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            Log::warning('Outlet context missing on mutating request', [
                'owner_id' => $ownerId,
                'method'   => $request->method(),
                'url'      => $request->fullUrl(),
            ]);

            return response()->json([
                'remark'  => 'outlet_required',
                'status'  => 'error',
                'message' => ['error' => ['Outlet context is required. Send X-Outlet-Id header or pick an outlet first.']],
            ], Response::HTTP_BAD_REQUEST);
        }

        return $next($request);
    }

    /**
     * Walk the resolution chain. Every candidate is verified to belong to
     * $ownerId before being accepted.
     */
    protected function resolveOutletId(Request $request, int $ownerId): int
    {
        // 1. X-Outlet-Id header (canonical)
        if ($request->hasHeader('X-Outlet-Id')) {
            $headerOutletId = (int) $request->header('X-Outlet-Id');
            if ($headerOutletId > 0 && $this->outletBelongsToOwner($headerOutletId, $ownerId)) {
                return $headerOutletId;
            }
        }

        // 2. X-Property-Id header (or X-Hotel-Id compat shim)
        if ($request->hasHeader('X-Property-Id') || $request->hasHeader('X-Hotel-Id')) {
            $propId = (int) ($request->header('X-Property-Id') ?: $request->header('X-Hotel-Id'));
            if ($propId > 0) {
                $outletId = (int) BusinessOutlet::where('owner_id', $ownerId)
                    ->where(function ($q) use ($propId) {
                        $q->where('property_id', $propId)->orWhere('hotel_id', $propId);
                    })
                    ->where('is_active', 1)
                    ->orderByDesc('is_default')
                    ->orderBy('id')
                    ->value('id');
                if ($outletId) {
                    return $outletId;
                }
            }
        }

        // 3. existing session value (validated)
        $sessionOutletId = (int) session()->get('active_outlet_id');
        if ($sessionOutletId > 0 && $this->outletBelongsToOwner($sessionOutletId, $ownerId)) {
            return $sessionOutletId;
        }

        // 4. helper fallback chain (hotel context → default → first)
        $fallback = (int) getCurrentOutletId();
        return $fallback > 0 ? $fallback : 0;
    }

    protected function outletBelongsToOwner(int $outletId, int $ownerId): bool
    {
        return BusinessOutlet::where('id', $outletId)
            ->where('owner_id', $ownerId)
            ->exists();
    }
}
