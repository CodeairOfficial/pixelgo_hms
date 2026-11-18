<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessOutlet;
use App\Models\Hotel;
use App\Models\Restaurant\RestaurantOrder;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ScopeController extends Controller
{
    /**
     * GET /api/owner/scope
     * Single source of truth for the vendor/staff scope hierarchy,
     * current active scope, and user permissions.
     */
    public function getScope(Request $request)
    {
        $owner = authOwner();
        if (!$owner) {
            // A valid token of the wrong role (e.g. admin/guest) is
            // authenticated but not authorised for this owner-only
            // endpoint: 403, not 200. The no-token case is already 401
            // via the auth middleware; responseError() always returns
            // HTTP 200, so the envelope is built explicitly here.
            return response()->json([
                'remark' => 'unauthenticated',
                'status' => 'error',
                'message' => ['error' => ['User is not authenticated.']],
            ], 403);
        }

        $vendorId = getOwnerParentId();
        $isOwner = ($owner->parent_id == 0);
        $role = $owner->role;
        $roleName = $isOwner ? 'Owner' : ($role?->name ?? 'Staff');
        $permissions = $isOwner ? ['*'] : ($role ? $role->permissions()->pluck('code')->all() : []);
        $authorizedOutletIds = $owner->authorisedOutletIds();

        // Load all vendor properties (Hotels)
        $hotelsQuery = Hotel::where('owner_id', $vendorId)->where('status', 1)->orderByDesc('is_default')->orderBy('name');
        $hotels = $hotelsQuery->get();

        // Load all active outlets for this vendor
        $outletsQuery = BusinessOutlet::where('owner_id', $vendorId)->where('is_active', 1);
        if (!$isOwner) {
            $outletsQuery->whereIn('id', $authorizedOutletIds ?: [0]);
        }
        $allOutlets = $outletsQuery->orderByDesc('is_default')->orderBy('name')->get();

        // Group outlets by property
        $propertiesTree = [];
        $assignedOutletIds = [];

        foreach ($hotels as $hotel) {
            $hotelOutlets = $allOutlets->filter(function ($outlet) use ($hotel) {
                return ($outlet->property_id == $hotel->id) || ($outlet->hotel_id == $hotel->id);
            })->values();

            // Section 3.3 rule: If staff has no authorised outlets for this property, hide property
            if (!$isOwner && $hotelOutlets->isEmpty()) {
                continue;
            }

            foreach ($hotelOutlets as $o) {
                $assignedOutletIds[] = $o->id;
            }

            $propertiesTree[] = [
                'id'            => $hotel->id,
                'name'          => $hotel->name,
                'slug'          => $hotel->slug,
                'business_type' => $hotel->business_type ?? 'hotel',
                'is_default'    => (bool) $hotel->is_default,
                'branches_count'=> $hotelOutlets->count(),
                'branches'      => $hotelOutlets->map(function ($o) {
                    return [
                        'id'         => $o->id,
                        'name'       => $o->name,
                        'slug'       => $o->slug,
                        'module'     => $o->module,
                        'is_default' => (bool) $o->is_default,
                        'is_active'  => (bool) $o->is_active,
                        'city'       => $o->city,
                        'address'    => $o->address,
                    ];
                })->all(),
            ];
        }

        // Standalone outlets (outlets without a property link)
        $standaloneOutlets = $allOutlets->filter(function ($o) use ($assignedOutletIds) {
            return !in_array($o->id, $assignedOutletIds);
        })->values()->map(function ($o) {
            return [
                'id'         => $o->id,
                'name'       => $o->name,
                'slug'       => $o->slug,
                'module'     => $o->module,
                'is_default' => (bool) $o->is_default,
                'is_active'  => (bool) $o->is_active,
                'city'       => $o->city,
                'address'    => $o->address,
            ];
        })->all();

        // Resolve current active scope
        $activeOutletId = (int) ($request->header('X-Outlet-Id') ?: session()->get('active_outlet_id'));
        $activeOutlet = null;

        if ($activeOutletId > 0) {
            $activeOutlet = $allOutlets->firstWhere('id', $activeOutletId);
        }

        if (!$activeOutlet && $allOutlets->isNotEmpty()) {
            $activeOutlet = $allOutlets->firstWhere('is_default', 1) ?: $allOutlets->first();
            $activeOutletId = $activeOutlet?->id ?? 0;
        }

        $activePropertyId = 0;
        $activePropertyName = null;

        if ($activeOutlet) {
            $activePropertyId = (int) ($activeOutlet->property_id ?: $activeOutlet->hotel_id);
        }

        if (!$activePropertyId) {
            $reqProp = (int) ($request->header('X-Property-Id') ?: session()->get('active_property_id'));
            if ($reqProp > 0) {
                $activePropertyId = $reqProp;
            } elseif (!empty($propertiesTree)) {
                $activePropertyId = $propertiesTree[0]['id'];
            }
        }

        if ($activePropertyId > 0) {
            $foundProp = collect($propertiesTree)->firstWhere('id', $activePropertyId);
            $activePropertyName = $foundProp['name'] ?? Hotel::where('id', $activePropertyId)->value('name');
        }

        $name = trim(($owner->firstname ?? '') . ' ' . ($owner->lastname ?? ''));

        // B3: "All branches" scope is owner + Property Manager only, never
        // branch managers (or any other staff role).
        $allBranchesAvailable = $isOwner || (($role?->name ?? '') === 'Property Manager');

        // B4: login-as state for the banner. The current token id maps to
        // the impersonator in cache (see LoginAsController, 30-min expiry).
        $loginAs = null;
        try {
            $tokenId = $owner->currentAccessToken()?->id;
            if ($tokenId) {
                $loginAs = Cache::get('login_as:' . $tokenId);
            }
        } catch (\Throwable $e) {
        }

        $scopeMode = session()->get('active_scope_mode', 'single');

        return responseSuccess('scope_data', ['Scope hierarchy retrieved successfully'], [
            'current_scope' => [
                'property_id'   => $activePropertyId,
                'property_name' => $activePropertyName,
                'outlet_id'     => $scopeMode === 'all' ? 0 : ($activeOutlet?->id ?? 0),
                'outlet_name'   => $scopeMode === 'all' ? null : ($activeOutlet?->name ?? null),
                'module'        => $activeOutlet?->module ?? 'hotel',
                'scope_mode'    => $scopeMode,
            ],
            'properties'         => $propertiesTree,
            'standalone_outlets' => $standaloneOutlets,
            'all_branches_available' => $allBranchesAvailable,
            'user' => [
                'id'          => $owner->id,
                'name'        => $name !== '' ? $name : ($owner->username ?? 'Vendor User'),
                'email'       => $owner->email,
                'role'        => $roleName,
                'is_owner'    => $isOwner,
                'permissions' => $permissions,
            ],
            'login_as' => $loginAs ? [
                'active' => true,
                'by_owner_id' => $loginAs['by_owner_id'] ?? null,
                'by_owner_name' => $loginAs['by_owner_name'] ?? null,
                'expires_at' => $loginAs['expires_at'] ?? null,
            ] : ['active' => false],
        ]);
    }

    /**
     * POST /api/owner/scope/switch
     * Validates authorization and sets active scope in session.
     */
    public function switchScope(Request $request)
    {
        $owner = authOwner();
        if (!$owner) {
            return responseError('unauthenticated', ['User is not authenticated.']);
        }

        $request->validate([
            'property_id' => 'nullable|integer',
            'outlet_id'   => 'nullable|integer',
            'module'      => 'nullable|string',
            // B3: 'all' = aggregated cross-property scope (owner +
            // Property Manager only). 'single' is the default.
            'scope_mode'  => 'nullable|in:single,all',
            // B1: the caller-declared open POS order. The server verifies
            // it is genuinely open for this vendor before blocking.
            'open_pos_order_id' => 'nullable|integer',
            // B1: when true, the open order is saved as a draft (status
            // 'hold') and the switch proceeds.
            'save_draft'  => 'nullable|boolean',
        ]);

        $vendorId = getOwnerParentId();
        $isOwner = ($owner->parent_id == 0);
        $targetOutletId = (int) $request->input('outlet_id');
        $targetPropertyId = (int) $request->input('property_id');
        $targetModule = $request->input('module');
        $scopeMode = $request->input('scope_mode', 'single');
        $openPosOrderId = (int) $request->input('open_pos_order_id');
        $saveDraft = (bool) $request->input('save_draft', false);

        // B3: "All branches" scope — owner and Property Manager only.
        if ($scopeMode === 'all') {
            $isPropertyManager = (($owner->role?->name ?? '') === 'Property Manager');
            if (!$isOwner && !$isPropertyManager) {
                return response()->json([
                    'remark' => 'forbidden',
                    'status' => 'error',
                    'message' => ['error' => ['The All branches scope is available to the owner and property manager only.']],
                ], 403);
            }
            if ($targetPropertyId <= 0) {
                return responseError('invalid_property', ['property_id is required for the All branches scope.']);
            }
            $property = Hotel::where('owner_id', $vendorId)->where('id', $targetPropertyId)->first();
            if (!$property) {
                return responseError('invalid_property', ['Property not found or does not belong to vendor.']);
            }

            session()->put('active_property_id', $targetPropertyId);
            session()->put('active_hotel_id', $targetPropertyId);
            session()->put('active_scope_mode', 'all');
            session()->forget('active_outlet_id');

            AuditLogger::log('scope_switched', [
                'property_id' => $targetPropertyId,
                'scope_mode' => 'all',
                'details' => ['property_name' => $property->name],
            ]);

            return responseSuccess('scope_switched', ['Scope switched successfully.'], [
                'current_scope' => [
                    'property_id'   => $targetPropertyId,
                    'property_name' => $property->name,
                    'outlet_id'     => 0,
                    'outlet_name'   => null,
                    'module'        => $property->business_type ?? 'hotel',
                    'scope_mode'    => 'all',
                ],
                'permissions' => $isOwner ? ['*'] : ($owner->role ? $owner->role->permissions()->pluck('code')->all() : []),
            ]);
        }

        // B1: block the switch while the caller's POS order is open,
        // unless they asked to save it as a draft (status 'hold').
        if ($openPosOrderId > 0 && Schema::hasTable('restaurant_orders')) {
            $openOrder = RestaurantOrder::where('vendor_id', $vendorId)
                ->where('id', $openPosOrderId)
                ->whereIn('status', ['open', 'in_kitchen', 'served', 'billed'])
                ->first();
            if ($openOrder) {
                if ($saveDraft) {
                    $openOrder->status = 'hold';
                    if (Schema::hasColumn('restaurant_orders', 'hold_at')) {
                        $openOrder->hold_at = now();
                    }
                    $openOrder->save();

                    AuditLogger::log('pos_order_drafted', [
                        'entity_type' => 'restaurant_order',
                        'entity_id' => $openOrder->id,
                        'details' => ['previous_status' => 'open', 'reason' => 'scope_switch'],
                    ]);
                } else {
                    return response()->json([
                        'remark' => 'pos_order_open',
                        'status' => 'error',
                        'message' => ['error' => ['POS_ORDER_OPEN: Order #' . $openOrder->id . ' is still open (' . $openOrder->status . '). Save it as a draft to switch scope.']],
                        'data' => ['open_pos_order' => [
                            'id' => $openOrder->id,
                            'status' => $openOrder->status,
                            'grand_total' => $openOrder->grand_total,
                            'table_id' => $openOrder->table_id,
                        ]],
                    ], 409);
                }
            }
        }

        $selectedOutlet = null;

        if ($targetOutletId > 0) {
            $selectedOutlet = BusinessOutlet::where('owner_id', $vendorId)->where('id', $targetOutletId)->first();
            if (!$selectedOutlet) {
                return responseError('invalid_outlet', ['Outlet not found or does not belong to vendor.']);
            }

            if (!$isOwner) {
                $allowed = $owner->authorisedOutletIds();
                if (!in_array($selectedOutlet->id, $allowed)) {
                    return responseError('forbidden', ['You do not have access to this branch/outlet.']);
                }
            }

            $targetPropertyId = (int) ($selectedOutlet->property_id ?: $selectedOutlet->hotel_id);
            $targetModule = $selectedOutlet->module;
        } elseif ($targetPropertyId > 0) {
            $property = Hotel::where('owner_id', $vendorId)->where('id', $targetPropertyId)->first();
            if (!$property) {
                return responseError('invalid_property', ['Property not found or does not belong to vendor.']);
            }

            // Find default or first outlet for this property
            $propOutletsQuery = BusinessOutlet::where('owner_id', $vendorId)
                ->where(function ($q) use ($targetPropertyId) {
                    $q->where('property_id', $targetPropertyId)->orWhere('hotel_id', $targetPropertyId);
                })
                ->where('is_active', 1);

            if (!$isOwner) {
                $allowed = $owner->authorisedOutletIds();
                $propOutletsQuery->whereIn('id', $allowed ?: [0]);
            }

            if ($targetModule) {
                $propOutletsQuery->where('module', $targetModule);
            }

            $selectedOutlet = $propOutletsQuery->orderByDesc('is_default')->first();
            if ($selectedOutlet) {
                $targetOutletId = $selectedOutlet->id;
                $targetModule = $selectedOutlet->module;
            }
        }

        // Persist to session
        if ($targetOutletId > 0) {
            session()->put('active_outlet_id', $targetOutletId);
        }
        if ($targetPropertyId > 0) {
            session()->put('active_property_id', $targetPropertyId);
            session()->put('active_hotel_id', $targetPropertyId);
        }
        session()->put('active_scope_mode', 'single');

        $propName = $targetPropertyId > 0 ? Hotel::where('id', $targetPropertyId)->value('name') : null;
        $role = $owner->role;
        $permissions = $isOwner ? ['*'] : ($role ? $role->permissions()->pluck('code')->all() : []);

        AuditLogger::log('scope_switched', [
            'property_id' => $targetPropertyId ?: null,
            'outlet_id' => $targetOutletId ?: null,
            'scope_mode' => 'single',
            'details' => ['property_name' => $propName, 'outlet_name' => $selectedOutlet?->name],
        ]);

        return responseSuccess('scope_switched', ['Scope switched successfully.'], [
            'current_scope' => [
                'property_id'   => $targetPropertyId,
                'property_name' => $propName,
                'outlet_id'     => $targetOutletId,
                'outlet_name'   => $selectedOutlet?->name ?? null,
                'module'        => $targetModule ?: ($selectedOutlet?->module ?? 'hotel'),
                'scope_mode'    => 'single',
            ],
            'permissions' => $permissions,
        ]);
    }

    /**
     * B3: GET /api/owner/scope/aggregated-dashboard
     *
     * Cross-property numbers for the "All branches" scope. Owner and
     * Property Manager only. Every figure is guarded by Schema checks so
     * the endpoint degrades to zeros instead of 500ing on a database
     * that predates a column.
     */
    public function aggregatedDashboard(Request $request)
    {
        $owner = authOwner();
        if (!$owner) {
            // Same wrong-role case as getScope(): 403, same envelope.
            return response()->json([
                'remark' => 'unauthenticated',
                'status' => 'error',
                'message' => ['error' => ['User is not authenticated.']],
            ], 403);
        }

        $vendorId = getOwnerParentId();
        $isOwner = ($owner->parent_id == 0);
        $isPropertyManager = (($owner->role?->name ?? '') === 'Property Manager');
        if (!$isOwner && !$isPropertyManager) {
            return response()->json([
                'remark' => 'forbidden',
                'status' => 'error',
                'message' => ['error' => ['The aggregated dashboard is available to the owner and property manager only.']],
            ], 403);
        }

        $propertyId = (int) $request->input('property_id');
        $hotelsQuery = Hotel::where('owner_id', $vendorId)->where('status', 1);
        if ($propertyId > 0) {
            $hotelsQuery->where('id', $propertyId);
        }
        $hotels = $hotelsQuery->orderBy('name')->get();

        $properties = [];
        $totals = ['outlets' => 0, 'open_pos_orders' => 0, 'open_pos_total' => 0.0, 'paid_today' => 0.0];

        foreach ($hotels as $hotel) {
            $outlets = BusinessOutlet::where('owner_id', $vendorId)
                ->where(function ($q) use ($hotel) {
                    $q->where('property_id', $hotel->id)->orWhere('hotel_id', $hotel->id);
                })
                ->where('is_active', 1)
                ->get();
            $outletIds = $outlets->pluck('id')->all();

            $openCount = 0;
            $openTotal = 0.0;
            $paidToday = 0.0;
            if (Schema::hasTable('restaurant_orders') && !empty($outletIds) && Schema::hasColumn('restaurant_orders', 'outlet_id')) {
                $openCount = (int) RestaurantOrder::where('vendor_id', $vendorId)
                    ->whereIn('outlet_id', $outletIds)
                    ->whereIn('status', ['open', 'in_kitchen', 'served', 'billed'])
                    ->count();
                $openTotal = (float) RestaurantOrder::where('vendor_id', $vendorId)
                    ->whereIn('outlet_id', $outletIds)
                    ->whereIn('status', ['open', 'in_kitchen', 'served', 'billed'])
                    ->sum('grand_total');
                $paidToday = (float) RestaurantOrder::where('vendor_id', $vendorId)
                    ->whereIn('outlet_id', $outletIds)
                    ->where('status', 'paid')
                    ->whereDate('created_at', today())
                    ->sum('grand_total');
            }

            $totals['outlets'] += $outlets->count();
            $totals['open_pos_orders'] += $openCount;
            $totals['open_pos_total'] += $openTotal;
            $totals['paid_today'] += $paidToday;

            $properties[] = [
                'id' => $hotel->id,
                'name' => $hotel->name,
                'business_type' => $hotel->business_type ?? 'hotel',
                'outlets_count' => $outlets->count(),
                'outlets' => $outlets->map(fn ($o) => ['id' => $o->id, 'name' => $o->name, 'module' => $o->module])->all(),
                'open_pos_orders' => $openCount,
                'open_pos_total' => round($openTotal, 2),
                'paid_today' => round($paidToday, 2),
            ];
        }

        return responseSuccess('aggregated_dashboard', ['Aggregated dashboard fetched'], [
            'scope_mode' => 'all',
            'properties' => $properties,
            'totals' => [
                'properties' => count($properties),
                'outlets' => $totals['outlets'],
                'open_pos_orders' => $totals['open_pos_orders'],
                'open_pos_total' => round($totals['open_pos_total'], 2),
                'paid_today' => round($totals['paid_today'], 2),
            ],
        ]);
    }
}
