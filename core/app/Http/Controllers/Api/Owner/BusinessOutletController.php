<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessOutlet;
use App\Models\FranchiseAgreement;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BusinessOutletController extends Controller
{
    public function index(Request $request)
    {
        $ownerId = getOwnerParentId();
        $query = BusinessOutlet::where('owner_id', $ownerId);

        // Group 4 (FA-094): a staff member sees only their authorised
        // outlets (staff_outlets pivot), never the whole vendor list.
        $owner = authOwner();
        if ($owner && $owner->parent_id > 0) {
            $query->whereIn('id', $owner->authorisedOutletIds() ?: [0]);
        }

        if ($module = $request->query('module')) {
            $query->where('module', $module);
        }

        $outlets = $query->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->get();

        return responseSuccess('success', ['Data fetched successfully'], [
            'outlets' => $outlets,
        ]);
    }

    public function show($id)
    {
        $outlet = BusinessOutlet::where('owner_id', getOwnerParentId())->findOrFail($id);
        return responseSuccess('success', ['Data fetched successfully'], ['outlet' => $outlet]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        $ownerId = getOwnerParentId();
        $data['owner_id'] = $ownerId;
        $data['slug'] = $this->uniqueSlug($ownerId, $data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->boolean('is_default')) {
            BusinessOutlet::where('owner_id', $ownerId)
                ->where('module', $data['module'])
                ->update(['is_default' => false]);
            $data['is_default'] = true;
        } else {
            $existsDefault = BusinessOutlet::where('owner_id', $ownerId)
                ->where('module', $data['module'])
                ->where('is_default', true)
                ->exists();
            $data['is_default'] = !$existsDefault;
        }

        $outlet = BusinessOutlet::create($data);

        return responseSuccess('success', ['Outlet has been created.'], ['outlet' => $outlet]);
    }

    public function update(Request $request, $id)
    {
        $ownerId = getOwnerParentId();
        $outlet = BusinessOutlet::where('owner_id', $ownerId)->findOrFail($id);

        $data = $this->validatedData($request, $id);

        if (isset($data['name']) && $data['name'] !== $outlet->name) {
            $data['slug'] = $this->uniqueSlug($ownerId, $data['name'], $id);
        }

        if ($request->has('is_default') && $request->boolean('is_default') && !$outlet->is_default) {
            BusinessOutlet::where('owner_id', $ownerId)
                ->where('module', $outlet->module)
                ->where('id', '!=', $id)
                ->update(['is_default' => false]);
            $data['is_default'] = true;
        }

        $outlet->update($data);

        return responseSuccess('success', ['Outlet has been updated.'], ['outlet' => $outlet->fresh()]);
    }

    public function destroy($id)
    {
        $ownerId = getOwnerParentId();
        $outlet = BusinessOutlet::where('owner_id', $ownerId)->findOrFail($id);

        if ($outlet->is_default) {
            return responseError('cannot_delete_default', ['Cannot delete default outlet. Set another outlet as default first.']);
        }

        $outlet->delete();

        return responseSuccess('success', ['Outlet has been deleted.']);
    }

    public function toggleStatus($id)
    {
        $outlet = BusinessOutlet::where('owner_id', getOwnerParentId())->findOrFail($id);
        $outlet->is_active = !$outlet->is_active;
        $outlet->save();

        return responseSuccess('success', ['Status has been updated.'], ['outlet' => $outlet]);
    }

    /**
     * Per-outlet payment setup: link this outlet to its own payment
     * owner (a top-level owner with its own Razorpay linked account,
     * bank, KYC and UPI), or clear the link with null to go back to
     * the vendor default. The payment owner must be a top-level
     * owner account, never a staff sub-account. An outlet with an
     * active franchise agreement is controlled by that agreement,
     * so the link cannot be set while one is active.
     */
    public function setPaymentOwner(Request $request, $id)
    {
        $outlet = BusinessOutlet::where('owner_id', getOwnerParentId())->findOrFail($id);

        $request->validate([
            'payment_owner_id' => 'nullable|integer|exists:owners,id',
        ]);

        $paymentOwnerId = $request->input('payment_owner_id');
        if ($paymentOwnerId !== null) {
            $paymentOwner = Owner::findOrFail((int) $paymentOwnerId);
            if ((int) ($paymentOwner->parent_id ?? 0) !== 0) {
                return response()->json(['error' => 'A payment owner must be a top-level owner account, not a staff sub-account.'], 422);
            }
            if (FranchiseAgreement::activeForOutlet((int) $outlet->id)) {
                return response()->json(['error' => 'This outlet already has an active franchise agreement. The agreement controls payments for this outlet.'], 422);
            }
        }

        $outlet->payment_owner_id = $paymentOwnerId !== null ? (int) $paymentOwnerId : null;
        $outlet->save();

        return responseSuccess('success', ['Per-outlet payment setup updated.'], ['outlet' => $outlet->fresh()]);
    }

    private function validatedData(Request $request, $id = null): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'module' => 'required|string|in:hotel,restaurant,bar,banquet,resort',
            'business_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'gst_number' => 'nullable|string|max:50',
            'pan_number' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'currency' => 'nullable|string|max:10',
            'timezone' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
            'description' => 'nullable|string|max:1000',
            'hotel_id' => 'nullable|integer|exists:hotels,id',
        ];

        return $request->validate($rules);
    }

    private function uniqueSlug(int $ownerId, string $name, $excludeId = null): string
    {
        $base = Str::slug($name) ?: 'outlet';
        $slug = $base;
        $i = 1;

        while (BusinessOutlet::where('owner_id', $ownerId)
            ->where('slug', $slug)
            ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
            ->exists()
        ) {
            $slug = $base . '-' . (++$i);
        }

        return $slug;
    }
}
