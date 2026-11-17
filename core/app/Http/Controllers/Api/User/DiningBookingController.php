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
            'special_requests' => 'nullable|string|max:1000',
            'reservation_type' => 'nullable|string|in:restaurant,bar',
        ]);
        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth('sanctum')->user();
        $reservationType = $request->input('reservation_type', $outlet->module === 'bar' ? 'bar' : 'restaurant');

        // Generate reservation code
        $resCode = 'TR' . date('ymd') . strtoupper(Str::random(4));

        $reservation = DiningTableReservation::create([
            'user_id' => $user?->id,
            'owner_id' => $outlet->owner_id,
            'outlet_id' => $outlet->id,
            'hotel_id' => $outlet->property_id,
            'table_id' => $request->table_id,
            'reservation_type' => $reservationType,
            'reservation_number' => $resCode,
            'guest_name' => $request->guest_name,
            'guest_email' => $request->guest_email,
            'guest_phone' => $request->guest_phone,
            'guests_count' => (int) $request->guests_count,
            'reservation_date' => $request->reservation_date,
            'time_slot' => $request->time_slot,
            'special_requests' => $request->special_requests,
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
        ]);
        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth('sanctum')->user();
        $mode = $request->input('mode', 'dine_in');

        return DB::transaction(function () use ($request, $outlet, $user, $mode) {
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
                'payment_method' => $request->input('payment_method', 'pay_at_counter'),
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
        ]);
        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth('sanctum')->user();

        return DB::transaction(function () use ($request, $outlet, $user) {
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
            ]);
        });
    }
}
