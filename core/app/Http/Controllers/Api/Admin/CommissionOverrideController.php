<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AuditLog;
use App\Models\CommissionOverride;
use App\Models\Owner;
use Illuminate\Http\Request;

/**
 * Phase 8 (A5): platform-admin control of per-vendor / per-outlet
 * commission overrides. Admin only: a vendor token (Owner model)
 * gets 403. Setting an override deactivates the previous active row
 * for the same vendor / outlet, and every change writes an audit_logs
 * row (action commission_override.set / .deactivate) with the old
 * and new rate, so the money decision is traceable.
 *
 * The vendor's effective rate is visible read-only through the
 * earnings endpoint; the vendor never sets its own rate.
 */
class CommissionOverrideController extends Controller
{
    private function admin(Request $request): ?Admin
    {
        $user = $request->user();
        return $user instanceof Admin ? $user : null;
    }

    public function index(Request $request)
    {
        if (!$this->admin($request)) {
            return responseError('forbidden', ['Admin access required.'], 403);
        }
        $overrides = CommissionOverride::with(['owner:id,firstname,lastname,email', 'outlet:id,name'])
            ->when($request->filled('owner_id'), fn ($q) => $q->where('owner_id', (int) $request->input('owner_id')))
            ->when($request->filled('is_active'), fn ($q) => $q->where('is_active', (bool) (int) $request->input('is_active')))
            ->orderByDesc('id')
            ->paginate(getPaginate());
        return responseSuccess('commission_overrides', ['Commission overrides fetched'], ['overrides' => $overrides]);
    }

    public function store(Request $request)
    {
        $admin = $this->admin($request);
        if (!$admin) {
            return responseError('forbidden', ['Admin access required.'], 403);
        }
        $request->validate([
            'owner_id' => 'required|integer|exists:owners,id',
            'outlet_id' => 'nullable|integer|exists:business_outlets,id',
            'commission_type' => 'required|in:percentage,fixed',
            'commission_value' => 'required|numeric|min:0',
            'effective_from' => 'nullable|date',
            'reason' => 'nullable|string|max:255',
        ]);
        $owner = Owner::findOrFail((int) $request->input('owner_id'));
        if ((int) ($owner->parent_id ?? 0) !== 0) {
            return responseError('validation_error', ['Overrides apply to top-level vendors only, not staff sub-accounts.'], 422);
        }
        if ($request->input('commission_type') === 'percentage' && (float) $request->input('commission_value') > 100) {
            return responseError('validation_error', ['Percentage commission cannot exceed 100.'], 422);
        }
        if ($request->filled('outlet_id')) {
            $outletOwner = \App\Models\BusinessOutlet::where('id', (int) $request->input('outlet_id'))->value('owner_id');
            if ((int) $outletOwner !== $owner->id) {
                return responseError('validation_error', ['Outlet does not belong to this vendor.'], 422);
            }
        }

        $previous = CommissionOverride::activeFor($owner->id, $request->filled('outlet_id') ? (int) $request->input('outlet_id') : null);
        if ($previous) {
            $previous->is_active = false;
            $previous->save();
        }

        $override = CommissionOverride::create([
            'owner_id' => $owner->id,
            'outlet_id' => $request->filled('outlet_id') ? (int) $request->input('outlet_id') : null,
            'commission_type' => $request->input('commission_type'),
            'commission_value' => (float) $request->input('commission_value'),
            'effective_from' => $request->input('effective_from'),
            'is_active' => true,
            'created_by_admin_id' => $admin->id,
            'reason' => $request->input('reason'),
        ]);

        AuditLog::create([
            'owner_id' => $owner->id,
            'actor_name' => $admin->email ?? ('admin#' . $admin->id),
            'actor_role' => 'admin',
            'action' => 'commission_override.set',
            'entity_type' => 'commission_override',
            'entity_id' => $override->id,
            'outlet_id' => $override->outlet_id,
            'details' => [
                'previous' => $previous ? ['type' => $previous->commission_type, 'value' => (float) $previous->commission_value] : null,
                'new' => ['type' => $override->commission_type, 'value' => (float) $override->commission_value],
                'reason' => $override->reason,
            ],
            'ip_address' => $request->ip(),
        ]);

        return responseSuccess('commission_override_set', ['Commission override set.'], ['override' => $override]);
    }

    public function deactivate(Request $request, $id)
    {
        $admin = $this->admin($request);
        if (!$admin) {
            return responseError('forbidden', ['Admin access required.'], 403);
        }
        $override = CommissionOverride::findOrFail($id);
        $override->is_active = false;
        $override->save();

        AuditLog::create([
            'owner_id' => $override->owner_id,
            'actor_name' => $admin->email ?? ('admin#' . $admin->id),
            'actor_role' => 'admin',
            'action' => 'commission_override.deactivate',
            'entity_type' => 'commission_override',
            'entity_id' => $override->id,
            'outlet_id' => $override->outlet_id,
            'details' => ['type' => $override->commission_type, 'value' => (float) $override->commission_value],
            'ip_address' => $request->ip(),
        ]);

        return responseSuccess('commission_override_deactivated', ['Commission override deactivated. The global rate applies again.']);
    }
}
