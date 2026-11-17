<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

/*
 * A3: charge-to-room folio. Booking::total_amount already sums every
 * charge_to_room line (restaurant, bar, banquet, resort), so the folio
 * is a read of those lines plus the room total — the single bill the
 * guest settles at checkout.
 */
class MarketplaceController extends Controller
{
    /**
     * GET /api/v1/user/bookings/{id}/folio
     * Every charge posted to the room for this booking, with the
     * outstanding balance. Only the booking's own guest may read it.
     */
    public function folio(Request $request, $id)
    {
        $booking = Booking::where('user_id', auth()->id())
            ->with(['restaurantOrders', 'barOrders', 'eventBookings', 'resortBookings'])
            ->find($id);

        if (!$booking) {
            return responseError('not_found', ['Booking not found.'], 404);
        }

        $lines = [];

        foreach ($booking->restaurantOrders->where('charge_to_room', 1) as $order) {
            $lines[] = [
                'type' => 'restaurant',
                'id' => $order->id,
                'label' => 'Restaurant order #' . $order->id,
                'amount' => (float) ($order->grand_total ?? 0),
                'paid' => (float) ($order->paid_amount ?? 0),
                'date' => $order->created_at?->toDateString(),
            ];
        }

        foreach ($booking->barOrders->where('charge_to_room', 1) as $order) {
            $lines[] = [
                'type' => 'bar',
                'id' => $order->id,
                'label' => 'Bar order #' . $order->id,
                'amount' => (float) ($order->total_amount ?? 0),
                'paid' => (float) ($order->paid_amount ?? 0),
                'date' => $order->created_at?->toDateString(),
            ];
        }

        foreach ($booking->eventBookings->where('charge_to_room', 1) as $event) {
            $lines[] = [
                'type' => 'banquet',
                'id' => $event->id,
                'label' => 'Banquet: ' . ($event->event_name ?? ('#' . $event->id)),
                'amount' => (float) ($event->total_amount ?? 0),
                'paid' => (float) ($event->paid_amount ?? 0),
                'date' => $event->event_date,
            ];
        }

        foreach ($booking->resortBookings->where('charge_to_room', 1) as $resort) {
            $lines[] = [
                'type' => 'resort',
                'id' => $resort->id,
                'label' => 'Resort booking #' . $resort->id,
                'amount' => (float) ($resort->total_amount ?? 0),
                'paid' => (float) ($resort->paid_amount ?? 0),
                'date' => $resort->date?->toDateString(),
            ];
        }

        $folioTotal = collect($lines)->sum(fn ($l) => $l['amount'] - $l['paid']);

        return responseSuccess('folio', ['Folio retrieved.'], [
            'booking_id' => $booking->id,
            'booking_number' => $booking->booking_number,
            'room_total' => (float) ($booking->booking_daily_price + $booking->tax_charge + $booking->service_cost + $booking->extra_charge - $booking->total_discount),
            'folio_lines' => $lines,
            'folio_total' => round($folioTotal, 2),
            'paid_amount' => (float) $booking->paid_amount,
            'total_amount' => (float) $booking->total_amount,
            'due_amount' => (float) $booking->due_amount,
        ]);
    }
}
