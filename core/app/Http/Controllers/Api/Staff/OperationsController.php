<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Models\BusinessOutlet;
use App\Models\GuestServiceRequest;
use App\Models\Owner;
use App\Models\Order;
use App\Models\Restaurant\RestaurantCategory;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
     *
     * Group 9: the staff POS data for the KOT screen — tables, the active
     * menu and categories, same shape as the owner POS index, scoped to
     * the staff member's vendor. open_order_total is the sum of live
     * (open / in_kitchen) orders on each table, so the screen can show a
     * real occupied/vacant state and running value instead of the old
     * hardcoded tables.
     */
    public function posData()
    {
        $categories = RestaurantCategory::currentOwner()->orderBy('name')->get();
        $foodItems = RestaurantItem::currentOwner()->with(['group', 'variants'])->where('is_active', true)->orderBy('name')->get();
        $tables = RestaurantTable::forCurrentVendor()
            ->where('is_active', true)
            ->orderByRaw("CASE WHEN name REGEXP '.*[0-9]$' THEN CAST(SUBSTRING_INDEX(name, ' ', -1) AS UNSIGNED) ELSE 999999 END")
            ->orderBy('name')
            ->get();
        $openTotals = RestaurantOrder::forCurrentVendor()
            ->whereIn('status', ['open', 'in_kitchen'])
            ->whereNotNull('table_id')
            ->selectRaw('table_id, SUM(grand_total) as total')
            ->groupBy('table_id')
            ->pluck('total', 'table_id');
        $tables->each(function ($table) use ($openTotals) {
            $table->open_order_total = (float) ($openTotals[$table->id] ?? 0);
        });

        return responseSuccess('success', ['Data fetched successfully'], [
            'categories' => $categories,
            'foodItems' => $foodItems,
            'tables' => $tables,
        ]);
    }

    /**
     * Group 9: the old body built an `App\Models\Kot` that does not exist,
     * so every call 500d and the staff POS could never fire a KOT. There
     * is no Kot table to resurrect — a KOT is now a real RestaurantOrder
     * in `in_kitchen` status (same shape the owner POS creates), so the
     * ticket appears on the KDS the moment it is fired. The KOT number
     * is the order id, and the response carries it so the screen shows
     * the real number instead of the old fake "Kitchen Received" toast.
     */
    public function fireKot(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'table_id' => 'required|integer|exists:restaurant_tables,id',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|integer|exists:restaurant_items,id',
            'items.*.qty' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        try {
            DB::beginTransaction();

            $order = new RestaurantOrder();
            $order->vendor_id = getOwnerParentId();
            if (Schema::hasColumn($order->getTable(), 'owner_id')) {
                $order->owner_id = getOwnerParentId();
            }
            if (Schema::hasColumn($order->getTable(), 'outlet_id')) {
                $order->outlet_id = getCurrentOutletId() ?: null;
            }
            if (Schema::hasColumn($order->getTable(), 'hotel_id')) {
                $order->hotel_id = getCurrentHotelId();
            }
            $order->mode = 'dine_in';
            $order->table_id = $request->table_id;
            $order->charge_to_room = false;
            $order->status = 'in_kitchen';
            $order->kitchen_status = 'received';
            $order->in_kitchen_at = now();
            $order->subtotal = 0;
            $order->tax_total = 0;
            $order->discount_total = 0;
            $order->grand_total = 0;
            $order->paid_amount = 0;
            // Same id=0 PRIMARY KEY safety net as the owner PosController:
            // legacy DBs lost AUTO_INCREMENT, so a bare save can collide
            // on id 0. The 2026_06_06 migration fixes the schema; this
            // stays as a fallback.
            try {
                $order->save();
            } catch (\Illuminate\Database\QueryException $qe) {
                if (!str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
                    throw $qe;
                }
                DB::transaction(function () use ($order) {
                    $nextId = (int) DB::table('restaurant_orders')->lockForUpdate()->max('id') + 1;
                    $order->id = $nextId > 0 ? $nextId : 1;
                    $order->save();
                });
            }

            $totalAmount = 0;
            foreach ($request->items as $line) {
                $item = RestaurantItem::currentOwner()->find($line['item_id']);
                if (!$item) {
                    continue;
                }
                $lineTotal = (float) $item->price * (int) $line['qty'];
                try {
                    $order->items()->create([
                        'item_id' => $item->id,
                        'qty' => (int) $line['qty'],
                        'price' => $item->price,
                        'total' => $lineTotal,
                    ]);
                } catch (\Illuminate\Database\QueryException $qe) {
                    if (!str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
                        throw $qe;
                    }
                    DB::transaction(function () use ($order, $item, $line, $lineTotal) {
                        $nextLineId = (int) DB::table('restaurant_order_items')->lockForUpdate()->max('id') + 1;
                        DB::table('restaurant_order_items')->insert([
                            'id' => $nextLineId > 0 ? $nextLineId : 1,
                            'order_id' => $order->id,
                            'item_id' => $item->id,
                            'variant_id' => null,
                            'qty' => (int) $line['qty'],
                            'price' => $item->price,
                            'total' => $lineTotal,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    });
                }
                $totalAmount += $lineTotal;
            }
            if ($totalAmount <= 0) {
                DB::rollBack();
                return responseError('validation_error', ['No valid menu items in this KOT.']);
            }

            $parentOwner = \App\Models\Owner::where('id', getOwnerParentId())->with('hotelSetting')->first();
            $gstRate = \App\Lib\TaxHelper::computeFnbGstRate($parentOwner ? $parentOwner->hotelSetting : null, 5.0);
            $taxAmount = ($totalAmount * $gstRate) / 100;
            $splits = \App\Lib\TaxHelper::computeGstSplit($totalAmount, $gstRate, 'intra');

            $order->subtotal = $totalAmount;
            $order->tax_total = $taxAmount;
            $order->cgst_amount = $splits['cgst'];
            $order->sgst_amount = $splits['sgst'];
            $order->igst_amount = 0;
            $order->grand_total = $totalAmount + $taxAmount;
            $order->hsn_code = '996331';
            $order->save();

            $table = RestaurantTable::find($request->table_id);
            if ($table) {
                $table->is_occupied = true;
                $table->save();
            }

            DB::commit();

            return responseSuccess('kot_fired', ['KOT Fired to Kitchen KDS Successfully'], [
                'order_id' => $order->id,
                'kot_number' => 'KOT-' . $order->id,
                'status' => 'Kitchen Received',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return responseError('validation_error', [$e->getMessage()]);
        }
    }
}
