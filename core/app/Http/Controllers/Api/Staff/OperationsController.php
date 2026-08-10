<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Models\BusinessOutlet;
use App\Models\ManageBookingRequest;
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
    public function verifySim(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sim_hash' => 'required|string',
            'device_fingerprint' => 'required|string',
            'phone_number' => 'required|string',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth()->user();
        
        // Save or verify device fingerprint & SIM hash
        $user->sim_hash = $request->sim_hash;
        $user->device_fingerprint = $request->device_fingerprint;
        $user->save();

        return responseSuccess('sim_verified', ['SIM and Device Linked Successfully'], [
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
        
        // Retrieve all outlets under the parent owner
        $parentOwnerId = $user->parent_id ?? $user->id;
        $outlets = BusinessOutlet::where('owner_id', $parentOwnerId)->get();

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
        $outlet = BusinessOutlet::where('id', $request->outlet_id)->first();

        if (!$outlet) {
            return responseError('outlet_not_found', ['Invalid Outlet ID']);
        }

        // Store active outlet context
        session(['active_outlet_id' => $outlet->id]);

        return responseSuccess('outlet_switched', ['Switched active outlet successfully'], [
            'active_outlet' => $outlet
        ]);
    }

    /**
     * Guest Request Operational Lifecycle: Submitted -> Assigned -> Accepted -> In-Progress -> Completed
     */
    public function getGuestRequests(Request $request)
    {
        $requests = ManageBookingRequest::orderBy('id', 'desc')->paginate(15);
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

        $bookingReq = ManageBookingRequest::find($id);
        if (!$bookingReq) {
            return responseError('not_found', ['Request not found']);
        }

        $bookingReq->status = $request->status;
        if ($request->notes) {
            $bookingReq->staff_notes = $request->notes;
        }
        $bookingReq->assigned_staff_id = auth()->id();
        $bookingReq->save();

        $statusText = match((int)$request->status) {
            1 => 'Accepted',
            2 => 'In-Progress',
            3 => 'Completed',
            4 => 'Cancelled',
            default => 'Updated'
        };

        return responseSuccess('status_updated', ["Request updated to {$statusText}"], [
            'request' => $bookingReq,
            'status_label' => $statusText
        ]);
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
