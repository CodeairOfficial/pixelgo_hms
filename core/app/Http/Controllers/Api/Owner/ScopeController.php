<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessOutlet;
use App\Models\Hotel;
use Illuminate\Http\Request;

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
            return responseError('unauthenticated', ['User is not authenticated.']);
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

        return responseSuccess('scope_data', ['Scope hierarchy retrieved successfully'], [
            'current_scope' => [
                'property_id'   => $activePropertyId,
                'property_name' => $activePropertyName,
                'outlet_id'     => $activeOutlet?->id ?? 0,
                'outlet_name'   => $activeOutlet?->name ?? null,
                'module'        => $activeOutlet?->module ?? 'hotel',
            ],
            'properties'         => $propertiesTree,
            'standalone_outlets' => $standaloneOutlets,
            'user' => [
                'id'          => $owner->id,
                'name'        => $name !== '' ? $name : ($owner->username ?? 'Vendor User'),
                'email'       => $owner->email,
                'role'        => $roleName,
                'is_owner'    => $isOwner,
                'permissions' => $permissions,
            ],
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
        ]);

        $vendorId = getOwnerParentId();
        $isOwner = ($owner->parent_id == 0);
        $targetOutletId = (int) $request->input('outlet_id');
        $targetPropertyId = (int) $request->input('property_id');
        $targetModule = $request->input('module');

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

        $propName = $targetPropertyId > 0 ? Hotel::where('id', $targetPropertyId)->value('name') : null;
        $role = $owner->role;
        $permissions = $isOwner ? ['*'] : ($role ? $role->permissions()->pluck('code')->all() : []);

        return responseSuccess('scope_switched', ['Scope switched successfully.'], [
            'current_scope' => [
                'property_id'   => $targetPropertyId,
                'property_name' => $propName,
                'outlet_id'     => $targetOutletId,
                'outlet_name'   => $selectedOutlet?->name ?? null,
                'module'        => $targetModule ?: ($selectedOutlet?->module ?? 'hotel'),
            ],
            'permissions' => $permissions,
        ]);
    }
}
