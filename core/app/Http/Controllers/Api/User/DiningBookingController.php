<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Bar\BarTable;
use App\Models\BarItem;
use App\Models\BarOrder;
use App\Models\BarOrderItem;
use App\Models\BusinessOutlet;
use App\Models\DiningTableReservation;
use App\Models\Hotel;
use App\Models\OutletSlot;
use Carbon\Carbon;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantOrderItem;
use App\Models\Restaurant\RestaurantTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class DiningBookingController extends Controller
{
    /**
     * POST /api/v1/user/dining/{outletId}/table-reservations
     * Reserve a table for restaurant dining or bar lounge.
     */
    public function bookTable(Request $request, $outletId)
    {
        $outlet = BusinessOutlet::find($outletId);
        if (!$outlet) {
            return responseError('not_found', ['Outlet not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'guests_count' => 'required|integer|min:1|max:50',
            'reservation_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'time_slot' => 'required|string|max:20',
            'guest_name' => 'required|string|max:100',
            'guest_phone' => 'required|string|max:30',
            'guest_email' => 'nullable|email|max:100',
            'table_id' => 'nullable|integer',
            'outlet_slot_id' => 'nullable|integer|exists:outlet_slots,id',
            'special_requests' => 'nullable|string|max:1000',
            'reservation_type' => 'nullable|string|in:restaurant,bar',
            'date_of_birth' => 'nullable|date|before:today',
            'age_confirmed' => 'nullable|boolean',
        ]);
        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth('sanctum')->user();
        $reservationType = $request->input('reservation_type', $outlet->module === 'bar' ? 'bar' : 'restaurant');

        // ── A3: server-side age gate for bars ──────────────────────
        // Self-declaration alone is not accepted: the guest must supply
        // a date of birth AND confirm they meet the minimum age. The
        // venue must still ID-check on arrival (roadmap §7.21 open:
        // self-declaration vs ID check is a legal input, not decided).
        $dob = null;
        if ($reservationType === 'bar') {
            $minAge = (int) config('marketplace.dining.bar_min_age', 21);
            if (!$request->date_of_birth || !$request->boolean('age_confirmed')) {
                return responseError('age_gate', ["Bar reservations require your date of birth and confirmation that you are {$minAge} or older."]);
            }
            $dob = Carbon::parse($request->date_of_birth);
            if ($dob->diffInYears(now()) < $minAge) {
                return responseError('age_gate', ["You must be {$minAge} or older to book a bar table."]);
            }
        }

        // ── A3: slot-conflict check ────────────────────────────────
        // Same table + same date + same slot already taken, or the
        // chosen outlet slot is full for that date. Either way the
        // guest gets the free slots for the day instead of a bare error.
        $conflict = DiningTableReservation::where('outlet_id', $outlet->id)
            ->where('reservation_date', $request->reservation_date)
            ->where('time_slot', $request->time_slot)
            ->whereIn('status', ['pending', 'confirmed', 'seated']);
        if ($request->table_id) {
            $conflict->where('table_id', $request->table_id);
        } else {
            $conflict->where('reservation_type', $reservationType);
        }
        if ($conflict->exists()) {
            return response()->json([
                'remark' => 'slot_conflict',
                'status' => 'error',
                'message' => ['error' => ['That table is already booked for this date and time.']],
                'data' => ['available_slots' => $this->freeSlotsFor($outlet->id, $reservationType, $request->reservation_date)],
            ], 409);
        }

        // Outlet-slot capacity: when the guest picked a named slot, the
        // summed party sizes for that slot on that date must fit the slot.
        $slot = null;
        if ($request->outlet_slot_id) {
            $slot = OutletSlot::where('outlet_id', $outlet->id)
                ->where('id', $request->outlet_slot_id)
                ->active()
                ->first();
            if (!$slot) {
                return responseError('validation_error', ['The selected time slot is not available for this outlet.']);
            }
            if ($slot->seats > 0) {
                $bookedSeats = (int) DiningTableReservation::where('outlet_id', $outlet->id)
                    ->where('outlet_slot_id', $slot->id)
                    ->where('reservation_date', $request->reservation_date)
                    ->whereIn('status', ['pending', 'confirmed', 'seated'])
                    ->sum('guests_count');
                if ($bookedSeats + (int) $request->guests_count > $slot->seats) {
                    return response()->json([
                        'remark' => 'slot_full',
                        'status' => 'error',
                        'message' => ['error' => ['That time slot is full for this date.']],
                        'data' => ['available_slots' => $this->freeSlotsFor($outlet->id, $reservationType, $request->reservation_date)],
                    ], 409);
                }
            }
        }

        // Generate reservation code
        $resCode = 'TR' . date('ymd') . strtoupper(Str::random(4));

        $reservation = DiningTableReservation::create([
            'user_id' => $user?->id,
            'owner_id' => $outlet->owner_id,
            'outlet_id' => $outlet->id,
            'hotel_id' => $outlet->property_id,
            'table_id' => $request->table_id,
            'outlet_slot_id' => $slot?->id,
            'reservation_type' => $reservationType,
            'reservation_number' => $resCode,
            'guest_name' => $request->guest_name,
            'guest_email' => $request->guest_email,
            'guest_phone' => $request->guest_phone,
            'guests_count' => (int) $request->guests_count,
            'reservation_date' => $request->reservation_date,
            'time_slot' => $request->time_slot,
            'special_requests' => $request->special_requests,
            'age_confirmed' => $reservationType === 'bar',
            'date_of_birth' => $dob?->toDateString(),
            'status' => 'confirmed',
        ]);

        return responseSuccess('reservation_confirmed', ['Table reservation confirmed!'], [
            'reservation' => $reservation,
            'outlet' => [
                'id' => $outlet->id,
                'name' => $outlet->name,
                'address' => $outlet->address,
            ],
        ]);
    }

    /**
     * Free outlet slots for a date: slots with remaining seats, plus the
     * plain time labels already taken. Offered to the guest whenever a
     * table booking collides, so a conflict always comes with an
     * alternative instead of a dead end.
     */
    private function freeSlotsFor(int $outletId, string $type, string $date): array
    {
        $slots = OutletSlot::where('outlet_id', $outletId)
            ->where('reservation_type', $type)
            ->active()
            ->orderBy('slot_start')
            ->get();

        $taken = DiningTableReservation::where('outlet_id', $outletId)
            ->where('reservation_date', $date)
            ->whereIn('status', ['pending', 'confirmed', 'seated'])
            ->pluck('time_slot')
            ->unique()
            ->all();

        $free = [];
        foreach ($slots as $slot) {
            $bookedSeats = (int) DiningTableReservation::where('outlet_slot_id', $slot->id)
                ->where('reservation_date', $date)
                ->whereIn('status', ['pending', 'confirmed', 'seated'])
                ->sum('guests_count');
            $remaining = $slot->seats > 0 ? max(0, $slot->seats - $bookedSeats) : null;
            if ($remaining === 0) {
                continue;
            }
            $free[] = [
                'outlet_slot_id' => $slot->id,
                'label' => $slot->label,
                'slot_start' => $slot->slot_start,
                'slot_end' => $slot->slot_end,
                'seats_remaining' => $remaining,
            ];
        }

        // Named slots may not exist yet for an outlet; fall back to the
        // day's taken time labels so the guest can still pick a free time.
        if (empty($free)) {
            return ['taken_time_slots' => array_values($taken)];
        }

        return $free;
    }

    /**
     * A3: charge-to-room folio posting. Validates that the guest has an
     * active booking covering today; returns the booking to post
     * against, or an error response. A charge posted this way appears
     * on the booking folio (GET /api/v1/user/bookings/{id}/folio) and
     * in Booking::total_amount.
     */
    private function resolveChargeToRoom(Request $request, $user): array
    {
        if (!$request->boolean('charge_to_room')) {
            return [null, null];
        }

        if (!$request->booking_id) {
            return [null, responseError('validation_error', ['charge_to_room needs a booking_id.'])];
        }

        $booking = \App\Models\Booking::where('id', $request->booking_id)
            ->where('user_id', $user?->id)
            ->where('status', \App\Constants\Status::BOOKING_ACTIVE)
            ->first();

        if (!$booking) {
            return [null, responseError('validation_error', ['No active booking found for charge-to-room.'])];
        }

        $today = now()->toDateString();
        if ($today < $booking->check_in || $today >= $booking->check_out) {
            return [null, responseError('validation_error', ['Charge-to-room is only available during your stay.'])];
        }

        return [$booking, null];
    }

    /**
     * GET /api/v1/user/dining-reservations
     * Returns all dining table reservations for the signed-in guest.
     */
    public function myReservations(Request $request)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            return responseError('unauthorized', ['Authentication required'], 401);
        }

        $reservations = DiningTableReservation::where('user_id', $user->id)
            ->with(['outlet:id,name,module,city,address'])
            ->orderByDesc('reservation_date')
            ->orderByDesc('id')
            ->get();

        return responseSuccess('my_reservations', ['Reservations retrieved'], [
            'reservations' => $reservations,
        ]);
    }

    /**
     * POST /api/v1/user/dining-reservations/{id}/cancel
     */
    public function cancelReservation(Request $request, $id)
    {
        $user = auth('sanctum')->user();
        $reservation = DiningTableReservation::where('user_id', $user->id)->findOrFail($id);

        if ($reservation->status === 'cancelled') {
            return responseError('invalid_state', ['Reservation is already cancelled.']);
        }

        $reservation->update(['status' => 'cancelled']);
        return responseSuccess('cancelled', ['Reservation cancelled successfully.'], [
            'reservation' => $reservation->fresh(),
        ]);
    }

    /**
     * POST /api/v1/user/restaurants/{outletId}/orders
     * Places a restaurant order (Dine-in, Room Service, or Takeaway)
     * Auto-syncs to the Vendor POS and Kitchen Display System (KDS).
     */
    public function placeRestaurantOrder(Request $request, $outletId)
    {
        $outlet = BusinessOutlet::find($outletId);
        if (!$outlet) {
            return responseError('not_found', ['Outlet not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|integer|exists:restaurant_items,id',
            'items.*.qty' => 'required|integer|min:1',
            'mode' => 'nullable|string|in:dine_in,takeaway,room_service',
            'table_id' => 'nullable|integer',
            'guest_name' => 'required|string|max:100',
            'guest_mobile' => 'required|string|max:30',
            'room_no' => 'nullable|string|max:20',
            'payment_method' => 'nullable|string|max:50',
            'charge_to_room' => 'nullable|boolean',
            'booking_id' => 'nullable|integer',
        ]);
        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth('sanctum')->user();
        $mode = $request->input('mode', 'dine_in');

        [$chargeBooking, $chargeError] = $this->resolveChargeToRoom($request, $user);
        if ($chargeError) {
            return $chargeError;
        }

        return DB::transaction(function () use ($request, $outlet, $user, $mode, $chargeBooking) {
            $itemRows = [];
            $subtotal = 0;

            foreach ($request->items as $line) {
                $item = RestaurantItem::where('is_active', 1)->findOrFail($line['item_id']);
                $qty = (int) $line['qty'];
                $price = (float) $item->price;
                $lineTotal = round($price * $qty, 2);
                $subtotal += $lineTotal;

                $itemRows[] = [
                    'item' => $item,
                    'qty' => $qty,
                    'price' => $price,
                    'line_total' => $lineTotal,
                    'variant_id' => $line['variant_id'] ?? null,
                ];
            }

            // 5% GST on restaurant food
            $cgst = round($subtotal * 0.025, 2);
            $sgst = round($subtotal * 0.025, 2);
            $taxTotal = round($cgst + $sgst, 2);
            $grandTotal = round($subtotal + $taxTotal, 2);

            $order = RestaurantOrder::create([
                'owner_id' => $outlet->owner_id,
                'vendor_id' => $outlet->owner_id,
                'outlet_id' => $outlet->id,
                'hotel_id' => $outlet->property_id,
                'booking_id' => $chargeBooking?->id,
                'charge_to_room' => $chargeBooking ? 1 : 0,
                'mode' => $mode,
                'source_channel' => 'customer_app',
                'table_id' => $request->table_id,
                'status' => 'confirmed',
                'kitchen_status' => 'pending',
                'guest_id' => $user?->id,
                'guest_name' => $request->guest_name,
                'guest_mobile' => $request->guest_mobile,
                'room_no_snapshot' => $request->room_no,
                'subtotal' => $subtotal,
                'cgst_amount' => $cgst,
                'sgst_amount' => $sgst,
                'tax_total' => $taxTotal,
                'grand_total' => $grandTotal,
                'payment_method' => $chargeBooking ? null : $request->input('payment_method', 'pay_at_counter'),
                'in_kitchen_at' => now(),
            ]);

            foreach ($itemRows as $row) {
                RestaurantOrderItem::create([
                    'owner_id' => $outlet->owner_id,
                    'outlet_id' => $outlet->id,
                    'hotel_id' => $outlet->property_id,
                    'order_id' => $order->id,
                    'item_id' => $row['item']->id,
                    'variant_id' => $row['variant_id'],
                    'qty' => $row['qty'],
                    'price' => $row['price'],
                    'total' => $row['line_total'],
                ]);
            }

            return responseSuccess('order_placed', ['Order placed successfully! Sent to kitchen.'], [
                'order_id' => $order->id,
                'mode' => $mode,
                'subtotal' => $subtotal,
                'tax_total' => $taxTotal,
                'grand_total' => $grandTotal,
                'kitchen_status' => 'pending',
                'charge_to_room' => (bool) $chargeBooking,
                'booking_id' => $chargeBooking?->id,
                'booking_number' => $chargeBooking?->booking_number,
            ]);
        });
    }

    /**
     * POST /api/v1/user/bars/{outletId}/orders
     * Places a bar drinks order synced directly to the Bar POS.
     */
    public function placeBarOrder(Request $request, $outletId)
    {
        $outlet = BusinessOutlet::find($outletId);
        if (!$outlet) {
            return responseError('not_found', ['Outlet not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|integer|exists:bar_items,id',
            'items.*.qty' => 'required|integer|min:1',
            'table_id' => 'nullable|integer',
            'guest_name' => 'required|string|max:100',
            'guest_mobile' => 'required|string|max:30',
            'date_of_birth' => 'nullable|date|before:today',
            'age_confirmed' => 'nullable|boolean',
            'charge_to_room' => 'nullable|boolean',
            'booking_id' => 'nullable|integer',
        ]);
        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth('sanctum')->user();

        // ── A3: server-side age gate for alcohol ───────────────────
        // Any alcoholic item in the order requires a date of birth and
        // an explicit age confirmation; the server checks the age, the
        // bar must still ID-check on service.
        $hasAlcohol = false;
        foreach ($request->items as $line) {
            $item = BarItem::find($line['item_id']);
            if ($item && (int) ($item->is_alcohol ?? 0) === 1) {
                $hasAlcohol = true;
                break;
            }
        }
        if ($hasAlcohol) {
            $minAge = (int) config('marketplace.dining.bar_min_age', 21);
            if (!$request->date_of_birth || !$request->boolean('age_confirmed')) {
                return responseError('age_gate', ["Alcohol orders require your date of birth and confirmation that you are {$minAge} or older."]);
            }
            if (Carbon::parse($request->date_of_birth)->diffInYears(now()) < $minAge) {
                return responseError('age_gate', ["You must be {$minAge} or older to order alcohol."]);
            }
        }

        [$chargeBooking, $chargeError] = $this->resolveChargeToRoom($request, $user);
        if ($chargeError) {
            return $chargeError;
        }

        return DB::transaction(function () use ($request, $outlet, $user, $chargeBooking) {
            $subtotal = 0;
            $itemRows = [];

            foreach ($request->items as $line) {
                $item = BarItem::findOrFail($line['item_id']);
                $qty = (int) $line['qty'];
                $price = (float) $item->price;
                $lineTotal = round($price * $qty, 2);
                $subtotal += $lineTotal;

                $itemRows[] = [
                    'item' => $item,
                    'qty' => $qty,
                    'price' => $price,
                    'line_total' => $lineTotal,
                ];
            }

            $order = BarOrder::create([
                'owner_id' => $outlet->owner_id,
                'outlet_id' => $outlet->id,
                'hotel_id' => $outlet->property_id,
                'guest_id' => $user?->id,
                'table_id' => $request->table_id,
                'booking_id' => $chargeBooking?->id,
                'charge_to_room' => $chargeBooking ? 1 : 0,
                'subtotal' => $subtotal,
                'total_amount' => $subtotal,
                'status' => 'confirmed',
                'payment_status' => 'unpaid',
            ]);

            foreach ($itemRows as $row) {
                BarOrderItem::create([
                    'bar_order_id' => $order->id,
                    'bar_item_id' => $row['item']->id,
                    'quantity' => $row['qty'],
                    'unit_price' => $row['price'],
                    'total_price' => $row['line_total'],
                ]);
            }

            return responseSuccess('bar_order_placed', ['Bar order placed successfully!'], [
                'order_id' => $order->id,
                'total_amount' => $subtotal,
                'status' => 'confirmed',
                'charge_to_room' => (bool) $chargeBooking,
                'booking_id' => $chargeBooking?->id,
                'booking_number' => $chargeBooking?->booking_number,
            ]);
        });
    }
}
