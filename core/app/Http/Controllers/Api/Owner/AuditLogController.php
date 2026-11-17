<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

/**
 * B4: audit_logs read endpoint.
 *
 * Vendor-scoped (owner_id = main owner id). Readable by the main owner and
 * by staff holding audit.view (Auditor / Accounts templates) through the
 * staff API; the route carries check.permission:audit.view.
 */
class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $vendorId = getOwnerParentId();

        $query = AuditLog::where('owner_id', $vendorId)->orderByDesc('id');

        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }
        if ($request->filled('actor_id')) {
            $query->where('actor_id', (int) $request->input('actor_id'));
        }
        if ($request->filled('outlet_id')) {
            $query->where('outlet_id', (int) $request->input('outlet_id'));
        }
        if ($request->filled('property_id')) {
            $query->where('property_id', (int) $request->input('property_id'));
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->input('to'));
        }
        if ($request->filled('q')) {
            $q = '%' . $request->input('q') . '%';
            $query->where(function ($w) use ($q) {
                $w->where('actor_name', 'like', $q)->orWhere('action', 'like', $q);
            });
        }

        $logs = $query->paginate(getPaginate());

        return responseSuccess('audit_logs', ['Audit logs fetched'], ['logs' => $logs]);
    }

    public function show($id)
    {
        $vendorId = getOwnerParentId();

        $log = AuditLog::where('owner_id', $vendorId)->findOrFail($id);

        return responseSuccess('audit_log', ['Audit log fetched'], ['log' => $log]);
    }
}
