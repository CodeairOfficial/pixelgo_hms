<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Models\BusinessOutlet;
use App\Models\Kot;
use App\Models\ManageBookingRequest;
use App\Models\Owner;
use App\Models\Restaurant\MenuItem;
use App\Models\Restaurant\RestaurantTable;
use App\Services\Authorization\TenantAuthorizationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class OperationsController extends Controller
{
    public function __construct(private readonly TenantAuthorizationService $authz)
    {
    }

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
        if (!$user instanceof Owner || !$this->authz->isActiveAccount($user)) {
            return responseError('unauthorized', ['Account is inactive.'], 403);
        }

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
     * Get authorized outlets for staff & current active context
     */
    public function getOutlets(Request $request)
    {
        /** @var Owner $user */
        $user = auth()->user();
        $parentOwnerId = $this->authz->resolveOwnerId($user);

        $query = BusinessOutlet::where('owner_id', $parentOwnerId)->where('is_active', 1);
        $assignedIds = $this->authz->getAssignedOutletIdsForStaff($user);
        if ($assignedIds !== null) {
            if (empty($assignedIds)) {
                return responseSuccess('outlets_fetched', ['Outlets Retrieved'], [
                    'current_outlet_id' => null,
                    'outlets' => [],
                ]);
            }
            $query->whereIn('id', $assignedIds);
        }

        $outlets = $query->get();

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

        /** @var Owner $user */
        $user = auth()->user();
        $outletId = (int) $request->outlet_id;

        if (!$this->authz->canAccessOutlet($user, $outletId)) {
            return responseError('unauthorized_outlet', ['You do not have permission to access this outlet.'], 403);
        }

        $outlet = BusinessOutlet::where('id', $outletId)
            ->where('owner_id', $this->authz->resolveOwnerId($user))
            ->first();

        if (!$outlet) {
            return responseError('outlet_not_found', ['Invalid Outlet ID'], 404);
        }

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
        /** @var Owner $user */
        $user = auth()->user();
        $ownerId = $this->authz->resolveOwnerId($user);
        $outletId = (int) (session('active_outlet_id') ?: getCurrentOutletId());

        $query = ManageBookingRequest::query();
        if (Schema::hasColumn('manage_booking_requests', 'owner_id')) {
            $query->where('owner_id', $ownerId);
        } elseif (Schema::hasColumn('manage_booking_requests', 'booking_id')) {
            $query->whereHas('booking', fn ($q) => $q->where('owner_id', $ownerId));
        }

        if ($outletId > 0 && Schema::hasColumn('manage_booking_requests', 'outlet_id')) {
            $query->where('outlet_id', $outletId);
        }

        $requests = $query->orderBy('id', 'desc')->paginate(15);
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

        /** @var Owner $user */
        $user = auth()->user();
        $outletId = (int) (session('active_outlet_id') ?: getCurrentOutletId());

        $bookingReq = ManageBookingRequest::find($id);
        if (!$bookingReq) {
            return responseError('not_found', ['Request not found'], 404);
        }

        if (!$this->authz->canAccessResource($user, $bookingReq, $outletId ?: null)) {
            return responseError('forbidden', ['You do not have permission to update this request.'], 403);
        }

        $bookingReq->status = $request->status;
        if ($request->notes) {
            $bookingReq->staff_notes = $request->notes;
        }
        $bookingReq->assigned_staff_id = $user->id;
        $bookingReq->save();

        $statusText = match ((int) $request->status) {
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
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        /** @var Owner $user */
        $user = auth()->user();
        $ownerId = $this->authz->resolveOwnerId($user);
        $outletId = (int) (session('active_outlet_id') ?: getCurrentOutletId());

        $table = RestaurantTable::find($request->table_id);
        if (!$table || !$this->authz->canAccessResource($user, $table, $outletId ?: null)) {
            return responseError('unauthorized_table', ['Selected table does not belong to your outlet.'], 403);
        }

        $itemIds = collect($request->items)->pluck('item_id')->unique()->values()->all();
        $validItemsQuery = MenuItem::whereIn('id', $itemIds);
        if (Schema::hasColumn('menu_items', 'owner_id')) {
            $validItemsQuery->where('owner_id', $ownerId);
        } elseif (Schema::hasColumn('menu_items', 'vendor_id')) {
            $validItemsQuery->where('vendor_id', $ownerId);
        }
        if ($outletId > 0 && Schema::hasColumn('menu_items', 'outlet_id')) {
            $validItemsQuery->where('outlet_id', $outletId);
        }
        if ($validItemsQuery->count() !== count($itemIds)) {
            return responseError('unauthorized_items', ['One or more menu items do not belong to your outlet.'], 403);
        }

        $kot = new Kot();
        if (Schema::hasColumn('kots', 'owner_id')) {
            $kot->owner_id = $ownerId;
        }
        if (Schema::hasColumn('kots', 'outlet_id') && $outletId > 0) {
            $kot->outlet_id = $outletId;
        }
        $kot->kot_number = 'KOT-' . time();
        $kot->table_id = $table->id;
        $kot->waiter_id = $user->id;
        $kot->items = json_encode($request->items);
        $kot->status = 1; // 1: Received in Kitchen
        $kot->notes = $request->notes ?? '';
        $kot->save();

        return responseSuccess('kot_fired', ['KOT Fired to Kitchen KDS Successfully'], [
            'kot' => $kot,
            'kot_number' => $kot->kot_number,
            'status' => 'Kitchen Received'
        ]);
    }
}
