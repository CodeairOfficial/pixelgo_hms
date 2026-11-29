<?php

namespace App\Http\Controllers\Api\User;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Restaurant\RestaurantCategory;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Guest in-stay ordering API (Sanctum-authenticated user).
 *
 * The user's "active booking" is the latest active (status=1) booking that
 * belongs to them. Menu and orders are scoped to that booking's owner_id
 * (the hotel that's hosting them).
 *
 * Endpoints:
 *   GET  /api/v1/user/in-stay/menu      → categories + items for active stay
 *   POST /api/v1/user/in-stay/orders    → submit cart, charge-to-room
 *   GET  /api/v1/user/in-stay/orders    → list this user's in-stay orders
 */
class InStayController extends Controller
{
    public function menu(Request $request)
    {
        $booking = $this->activeBookingFor($request->user());
        if (!$booking) {
            return responseError('no_active_booking', ['No active booking found for in-stay ordering']);
        }
        $ownerId = (int) $booking->owner_id;

        $categories = RestaurantCategory::where('owner_id', $ownerId)
            ->orderBy('name')
            ->get(['id', 'name']);

        $items = RestaurantItem::where('owner_id', $ownerId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'price', 'category_id']);

        return responseSuccess('in_stay_menu', ['Menu retrieved'], [
            'booking' => [
                'id'              => $booking->id,
                'booking_number'  => $booking->booking_number,
                'check_in'        => $booking->check_in,
                'check_out'       => $booking->check_out,
            ],
            'categories' => $categories,
            'items'      => $items,
        ]);
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'items'                => 'required|array|min:1',
            'items.*.item_id'      => 'required|integer|exists:restaurant_items,id',
            'items.*.qty'          => 'required|integer|min:1',
        ]);

        $booking = $this->activeBookingFor($request->user());
        if (!$booking) {
            return responseError('no_active_booking', ['No active booking found for in-stay ordering']);
        }
        $ownerId = (int) $booking->owner_id;

        $cartLines = [];
        $total = 0.0;
        foreach ($request->input('items') as $line) {
            $item = RestaurantItem::where('owner_id', $ownerId)->find($line['item_id']);
            if (!$item) {
                return responseError('item_not_in_menu', ['Item ' . $line['item_id'] . ' not in this hotel\'s menu']);
            }
            $qty = (int) $line['qty'];
            $lineTotal = (float) $item->price * $qty;
            $cartLines[] = [
                'item_id' => $item->id,
                'qty'     => $qty,
                'price'   => (float) $item->price,
                'total'   => $lineTotal,
            ];
            $total += $lineTotal;
        }

        try {
            $orderId = DB::transaction(function () use ($ownerId, $booking, $cartLines, $total) {
                $order = new RestaurantOrder();
                if (Schema::hasColumn($order->getTable(), 'owner_id')) {
                    $order->owner_id = $ownerId;
                }
                if (Schema::hasColumn($order->getTable(), 'vendor_id')) {
                    $order->vendor_id = $ownerId;
                }
                if (Schema::hasColumn($order->getTable(), 'booking_id')) {
                    $order->booking_id = $booking->id;
                }
                $order->mode           = 'in_stay';
                $order->charge_to_room = true;
                $order->payment_method = 'room';
                // Group 9 (FA-101): a guest order goes straight to
                // the kitchen like a POS order. 'open' never matched
                // KitchenController::index, so guest orders never
                // appeared on the KDS.
                $order->status         = 'in_kitchen';
                $order->kitchen_status = 'received';
                $order->in_kitchen_at  = now();
                $order->subtotal       = $total;
                $order->grand_total    = $total;
                $order->paid_amount    = 0;
                $order->save();

                foreach ($cartLines as $line) {
                    $order->items()->create($line);
                }

                if (Schema::hasTable('booking_restaurant_charges')) {
                    DB::table('booking_restaurant_charges')->insert([
                        'vendor_id'  => $ownerId,
                        'booking_id' => $booking->id,
                        'order_id'   => $order->id,
                        'amount'     => $total,
                        'description'=> 'In-stay guest order (room charge)',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                return $order->id;
            });

            return responseSuccess('in_stay_order_created', ['Order submitted, charged to room'], [
                'order_id'   => $orderId,
                'total'      => $total,
                'booking_id' => $booking->id,
            ]);
        } catch (\Throwable $e) {
            return responseError('order_failed', ['Could not place order: ' . $e->getMessage()]);
        }
    }

    public function orders(Request $request)
    {
        $booking = $this->activeBookingFor($request->user());
        if (!$booking) {
            return responseError('no_active_booking', ['No active booking']);
        }

        $orders = RestaurantOrder::where('booking_id', $booking->id)
            ->orderByDesc('id')
            ->get(['id', 'grand_total', 'paid_amount', 'status', 'created_at']);

        return responseSuccess('in_stay_orders', ['Orders retrieved'], [
            'orders' => $orders,
        ]);
    }

    /**
     * Latest active booking for this user. Returns null if none.
     */
    protected function activeBookingFor($user): ?Booking
    {
        if (!$user) return null;
        return Booking::where('user_id', $user->id)
            ->where('status', Status::BOOKING_ACTIVE)
            ->orderByDesc('id')
            ->first();
    }
}
