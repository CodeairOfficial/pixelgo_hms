<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessOutlet;
use App\Models\FranchiseAgreement;
use App\Models\Owner;
use App\Models\RazorpayTransfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Franchise agreements (Phase 4): brand owner <-> franchisee owner <->
 * outlet, with the brand commission share.
 *
 * The franchisee is a top-level Owner (parent_id 0) with its own
 * Razorpay linked account, bank account, KYC and UPI — never a staff
 * sub-account. The brand creates the agreement (approval step of
 * franchisee onboarding; full vendor self-onboarding is A5, still not
 * started) and activates it; the franchisee then links its bank and
 * completes KYC through the existing kycSubmit flow under its own
 * owner id. The brand never submits KYC for the franchisee and never
 * sees franchisee bank details or keys; the franchisee never sees
 * brand keys or another franchisee's data.
 */
class FranchiseAgreementController extends Controller
{
    /** Agreements where I am the brand or the franchisee. */
    public function index()
    {
        $owner = auth()->user();
        $agreements = FranchiseAgreement::with(['brand:id,firstname,lastname,email', 'franchisee:id,firstname,lastname,email', 'outlet:id,name,business_name'])
            ->where(function ($q) use ($owner) {
                $q->where('brand_owner_id', $owner->id)
                    ->orWhere('franchisee_owner_id', $owner->id);
            })
            ->latest()
            ->get()
            ->map(function ($a) use ($owner) {
                $a->my_role = $a->brand_owner_id == $owner->id ? 'brand' : 'franchisee';
                return $a;
            });

        return responseSuccess('franchise_agreements', ['Franchise agreements fetched'], ['agreements' => $agreements]);
    }

    public function show($id)
    {
        $owner = auth()->user();
        $agreement = $this->visibleTo($owner, (int) $id);
        if (!$agreement) {
            return response()->json(['error' => 'Agreement not found'], 404);
        }
        return responseSuccess('franchise_agreement', ['Franchise agreement fetched'], ['agreement' => $agreement]);
    }

    /**
     * Brand creates (approves) an agreement for a franchisee outlet.
     * The franchisee owner and the outlet must already exist; the
     * outlet must be owned by that franchisee.
     */
    public function store(Request $request)
    {
        $request->validate([
            'franchisee_owner_id' => 'required|integer|exists:owners,id',
            'outlet_id' => 'required|integer|exists:business_outlets,id',
            'commission_type' => 'required|string|in:percentage,fixed',
            'commission_value' => 'required|numeric|gt:0',
            'starts_on' => 'nullable|date',
            'ends_on' => 'nullable|date|after_or_equal:starts_on',
        ]);

        $brand = auth()->user();
        $franchisee = Owner::findOrFail($request->franchisee_owner_id);
        $outlet = BusinessOutlet::findOrFail($request->outlet_id);

        if ((int) $franchisee->id === (int) $brand->id) {
            return response()->json(['error' => 'Brand and franchisee must be different owners.'], 422);
        }
        // A franchisee must be a top-level Owner, never a staff sub-account.
        if ((int) ($franchisee->parent_id ?? 0) !== 0) {
            return response()->json(['error' => 'A franchisee must be a top-level owner account, not a staff sub-account.'], 422);
        }
        if ((int) $outlet->owner_id !== (int) $franchisee->id) {
            return response()->json(['error' => 'The outlet must be owned by the franchisee owner.'], 422);
        }
        if (FranchiseAgreement::where('outlet_id', $outlet->id)->where('status', 'active')->exists()) {
            return response()->json(['error' => 'This outlet already has an active franchise agreement.'], 422);
        }

        $agreement = FranchiseAgreement::create([
            'brand_owner_id' => $brand->id,
            'franchisee_owner_id' => $franchisee->id,
            'outlet_id' => $outlet->id,
            'commission_type' => $request->commission_type,
            'commission_value' => $request->commission_value,
            'starts_on' => $request->starts_on,
            'ends_on' => $request->ends_on,
            'status' => 'pending',
        ]);

        return responseSuccess('franchise_agreement_created', ['Franchise agreement created. Activate it once the franchisee bank and KYC are ready.'], ['agreement' => $agreement]);
    }

    /** Brand activates a pending agreement. */
    public function activate($id)
    {
        $brand = auth()->user();
        $agreement = FranchiseAgreement::find($id);
        if (!$agreement || (int) $agreement->brand_owner_id !== (int) $brand->id) {
            return response()->json(['error' => 'Agreement not found'], 404);
        }
        if ($agreement->status !== 'pending') {
            return response()->json(['error' => 'Only a pending agreement can be activated.'], 422);
        }
        $franchisee = Owner::find($agreement->franchisee_owner_id);
        $outlet = BusinessOutlet::find($agreement->outlet_id);
        if (!$franchisee || (int) ($franchisee->parent_id ?? 0) !== 0 || !$outlet || (int) $outlet->owner_id !== (int) $franchisee->id) {
            return response()->json(['error' => 'Franchisee or outlet no longer matches this agreement.'], 422);
        }
        $agreement->status = 'active';
        $agreement->save();

        return responseSuccess('franchise_agreement_activated', ['Franchise agreement activated.'], ['agreement' => $agreement]);
    }

    /** Brand terminates an agreement; in-flight bookings keep their snapshot. */
    public function terminate($id)
    {
        $brand = auth()->user();
        $agreement = FranchiseAgreement::find($id);
        if (!$agreement || (int) $agreement->brand_owner_id !== (int) $brand->id) {
            return response()->json(['error' => 'Agreement not found'], 404);
        }
        $agreement->status = 'terminated';
        $agreement->save();

        return responseSuccess('franchise_agreement_terminated', ['Franchise agreement terminated.'], ['agreement' => $agreement]);
    }

    /**
     * Brand read-only reporting: per-outlet revenue and commission owed
     * across franchisee outlets, scoped by agreement. The franchisee
     * sees only its own outlets. No bank details or keys are ever in
     * this response (transfer rows carry none).
     */
    public function report()
    {
        $owner = auth()->user();
        $agreements = FranchiseAgreement::where(function ($q) use ($owner) {
            $q->where('brand_owner_id', $owner->id)
                ->orWhere('franchisee_owner_id', $owner->id);
        })->get();

        $rows = RazorpayTransfer::whereIn('franchise_agreement_id', $agreements->pluck('id'))
            ->select('franchise_agreement_id', 'outlet_id', 'transfer_role',
                DB::raw('COUNT(*) as transfers'),
                DB::raw('SUM(amount) as total_amount'),
                DB::raw("SUM(CASE WHEN status = 'processed' THEN amount ELSE 0 END) as processed_amount"))
            ->groupBy('franchise_agreement_id', 'outlet_id', 'transfer_role')
            ->get();

        return responseSuccess('franchise_report', ['Franchise report fetched'], [
            'agreements' => $agreements->map(function ($a) use ($owner) {
                return [
                    'id' => $a->id, 'outlet_id' => $a->outlet_id,
                    'brand_owner_id' => $a->brand_owner_id,
                    'franchisee_owner_id' => $a->franchisee_owner_id,
                    'commission_type' => $a->commission_type,
                    'commission_value' => $a->commission_value,
                    'status' => $a->status,
                    'my_role' => $a->brand_owner_id == $owner->id ? 'brand' : 'franchisee',
                ];
            }),
            'totals' => $rows,
        ]);
    }

    private function visibleTo($owner, int $id): ?FranchiseAgreement
    {
        return FranchiseAgreement::with(['brand:id,firstname,lastname,email', 'franchisee:id,firstname,lastname,email', 'outlet:id,name,business_name'])
            ->where('id', $id)
            ->where(function ($q) use ($owner) {
                $q->where('brand_owner_id', $owner->id)
                    ->orWhere('franchisee_owner_id', $owner->id);
            })
            ->first();
    }
}
