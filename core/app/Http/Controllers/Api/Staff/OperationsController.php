<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Models\BusinessOutlet;
use App\Models\GuestServiceRequest;
use App\Models\Owner;
use App\Models\Order;
use App\Models\Kot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OperationsController extends Controller
{
    /**
     * SIM / Device linking & verification for Staff
     */
    /**
     * Group 8 (FA-107): device linking, replacing the fake verify-sim.
     * The old endpoint accepted any sim_hash + fingerprint and saved
     * them unconditionally — and both columns do not even exist, so
     * every call 500d. Per the R&D decision (roadmap §5 #11) the SIM
     * hash is dropped; only the DEVICE FINGERPRINT is kept. This is a
     * real check, not an accept-anything: the phone must match the
     * staff record, the first link binds this device, and a later call
     * from a different fingerprint is rejected (403) until a manager
     * clears the binding. No sim_hash is stored anywhere.
     */
    public function verifyDevice(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'device_fingerprint' => 'required|string|max:255',
            'phone_number' => 'required|string',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth()->user();

        if ((string) $request->phone_number !== (string) $user->mobile) {
            return responseError('phone_mismatch', ['Phone number does not match this staff account']);
        }

        if (!empty($user->device_fingerprint) && $user->device_fingerprint !== $request->device_fingerprint) {
            return response()->json([
                'remark' => 'forbidden',
                'status' => 'error',
                'message' => ['error' => ['This account is already linked to another device. Ask your manager to clear the binding.']],
            ], 403);
        }

        $user->device_fingerprint = $request->device_fingerprint;
        $user->save();

        return responseSuccess('device_verified', ['Device Linked Successfully'], [
            'staff_id' => $user->id,
            'is_linked' => true,
            'linked_phone' => $request->phone_number
        ]);
    }

    /**
     * Get authorized outlets for floating staff & switch context
     */
    public function getOutlets(Request $request)
    {
        $user = auth()->user();

        // Group 4: only the staff member's authorised outlets (the
        // staff_outlets pivot), never every outlet of the vendor.
        $outlets = BusinessOutlet::whereIn('id', $user->authorisedOutletIds() ?: [0])->get();

        return responseSuccess('outlets_fetched', ['Outlets Retrieved'], [
            'current_outlet_id' => session('active_outlet_id', $user->outlet_id),
            'outlets' => $outlets
        ]);
    }

    public function switchOutlet(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'outlet_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth()->user();

        // Group 4: the outlet must belong to the vendor AND be authorised
        // for this staff member (staff_outlets pivot). The old lookup
        // accepted ANY outlet id of ANY owner. An unauthorised switch is
        // a 403, not a silent success.
        $outlet = BusinessOutlet::where('id', $request->outlet_id)
            ->where('owner_id', $user->parent_id ?: $user->id)
            ->first();

        if (!$outlet) {
            return responseError('outlet_not_found', ['Invalid Outlet ID']);
        }

        if (!in_array($outlet->id, $user->authorisedOutletIds())) {
            return response()->json([
                'remark' => 'forbidden',
                'status' => 'error',
                'message' => ['error' => ['You are not assigned to this outlet']],
            ], 403);
        }

        // Store active outlet context
        session(['active_outlet_id' => $outlet->id]);

        return responseSuccess('outlet_switched', ['Switched active outlet successfully'], [
            'active_outlet' => $outlet
        ]);
    }

    /**
     * Guest Request Operational Lifecycle: Submitted -> Assigned -> Accepted -> In-Progress -> Completed
     *
     * Group 4: rewired from the non-existent ManageBookingRequest model
     * (every call 500d) to the real GuestServiceRequest model, WITH
     * owner/outlet scoping in the same change. A staff member sees and
     * touches only requests at hotels of their authorised outlets.
     * Status mapping (API ints -> stored strings): 1 Accepted (assigned),
     * 2 In-Progress, 3 Completed, 4 Cancelled.
     */
    public function getGuestRequests(Request $request)
    {
        $user = auth()->user();
        $requests = $this->scopedGuestRequests($user)->orderBy('id', 'desc')->paginate(15);
        return responseSuccess('requests_fetched', ['Guest Requests Fetched'], $requests);
    }

    public function updateGuestRequestStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:1,2,3,4', // 1: Accepted, 2: In-Progress, 3: Completed, 4: Cancelled
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        // Scoped lookup: a request outside the staff member's outlets
        // 404s exactly like a missing one (no existence leak).
        $guestReq = $this->scopedGuestRequests(auth()->user())->where('id', $id)->first();
        if (!$guestReq) {
            return responseError('not_found', ['Request not found']);
        }

        $statusMap = [
            1 => 'assigned',
            2 => 'in_progress',
            3 => 'completed',
            4 => 'cancelled',
        ];
        $statusText = match((int) $request->status) {
            1 => 'Accepted',
            2 => 'In-Progress',
            3 => 'Completed',
            4 => 'Cancelled',
            default => 'Updated'
        };

        $guestReq->status = $statusMap[(int) $request->status];
        // shortcut: there is no staff_notes column on
        // guest_service_requests, so the notes param is accepted for
        // forward compatibility but not stored. Adding the column is a
        // one-column migration for a later group; silently overwriting
        // the guest's `notes` with staff text would corrupt the request.
        $guestReq->assigned_staff_id = auth()->id();
        if ($guestReq->status === 'completed') {
            $guestReq->completed_at = now();
        }
        $guestReq->save();

        return responseSuccess('status_updated', ["Request updated to {$statusText}"], [
            'request' => $guestReq,
            'status_label' => $statusText
        ]);
    }

    /**
     * Guest service requests visible to this staff member: the vendor's
     * requests, limited to hotels of their authorised outlets. A staff
     * member with no authorised outlets sees nothing.
     */
    protected function scopedGuestRequests(Owner $user)
    {
        $vendorId = $user->parent_id ?: $user->id;
        $hotelIds = BusinessOutlet::whereIn('id', $user->authorisedOutletIds() ?: [0])
            ->pluck('hotel_id')->all();

        return GuestServiceRequest::where('owner_id', $vendorId)
            ->whereIn('hotel_id', $hotelIds ?: [0]);
    }

    /**
     * POS Table & KOT Firing
     */
    public function fireKot(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'table_id' => 'required|integer',
            'items' => 'required|array',
            'items.*.item_id' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $kot = new Kot();
        $kot->kot_number = 'KOT-' . time();
        $kot->table_id = $request->table_id;
        $kot->waiter_id = auth()->id();
        $kot->items = json_encode($request->items);
        $kot->status = 1; // 1: Received in Kitchen
        $kot->notes = $request->notes ?? '';
        $kot->save();

        return responseSuccess('kot_fired', ['KOT Fired to Kitchen KDS Successfully'], [
            'kot' => $kot,
            'kot_number' => $kot->kot_number,
            'status' => 'Kitchen Received 🔔'
        ]);
    }
}
