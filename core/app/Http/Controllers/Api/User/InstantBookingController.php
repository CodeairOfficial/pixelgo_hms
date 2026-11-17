<?php

namespace App\Http\Controllers\Api\User;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookedRoom;
use App\Models\BookingHold;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InstantBookingController extends Controller
{
    /**
     * POST /api/v1/user/bookings/hold
     * Places a 10-minute temporary inventory hold on selected rooms.
     */
    public function hold(Request $request)
    {
        $request->validate([
            'room_type_id' => 'required|integer|exists:room_types,id',
            'check_in'     => 'required|date|after_or_equal:today',
            'check_out'    => 'required|date|after:check_in',
            'rooms'        => 'nullable|integer|min:1|max:10',
            'booking_type' => 'nullable|string|in:daily,hourly,monthly',
        ]);

        $rooms = (int) ($request->rooms ?? 1);
        $bookingType = $request->booking_type ?? 'daily';
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $rangeEnd = $checkOut->copy()->subDay();
        if ($rangeEnd->lt($checkIn)) {
            $rangeEnd = $checkIn->copy();
        }

        $roomType = RoomType::findOrFail($request->room_type_id);
        $hotel = Hotel::find($roomType->hotel_id);

        // Calculate available physical rooms
        $totalPhysical = Room::where('room_type_id', $roomType->id)->active()->count();

        // Occupied rooms in BookedRoom
        $bookedCount = BookedRoom::where('room_type_id', $roomType->id)
            ->whereBetween('booked_for', [$checkIn, $rangeEnd])
            ->active()
            ->distinct()
            ->count('room_id');

        // Other active holds
        $heldCount = (int) BookingHold::where('room_type_id', $roomType->id)
            ->where('status', BookingHold::STATUS_ACTIVE)
            ->where('expires_at', '>', now())
            ->where(function ($q) use ($checkIn, $rangeEnd) {
                $q->whereBetween('check_in', [$checkIn, $rangeEnd])
                  ->orWhereBetween('check_out', [$checkIn, $rangeEnd])
                  ->orWhere(function ($sub) use ($checkIn, $rangeEnd) {
                      $sub->where('check_in', '<=', $checkIn)->where('check_out', '>=', $rangeEnd);
                  });
            })
            ->sum('rooms');

        $available = max(0, $totalPhysical - $bookedCount - $heldCount);

        if ($available < $rooms) {
            return response()->json([
                'remark' => 'insufficient_inventory',
                'status' => 'error',
                'message' => ['error' => ["Only {$available} room(s) available for the selected dates."]],
                'data' => [
                    'available_rooms' => $available,
                    'requested_rooms' => $rooms,
                ],
            ], 422);
        }

        // Create 10-minute hold
        $hold = new BookingHold();
        $hold->user_id = auth()->id() ?: ($request->user('sanctum')?->id);
        $hold->room_type_id = $roomType->id;
        $hold->hotel_id = $hotel?->id ?? $roomType->hotel_id;
        $hold->outlet_id = $roomType->outlet_id ?? $hotel?->outlet_id;
        $hold->check_in = $checkIn->toDateString();
        $hold->check_out = $checkOut->toDateString();
        $hold->booking_type = $bookingType;
        $hold->rooms = $rooms;
        $hold->hold_token = 'hld_' . Str::random(32);
        $hold->expires_at = now()->addMinutes(10);
        $hold->status = BookingHold::STATUS_ACTIVE;
        $hold->save();

        // Calculate price breakup
        $nights = max(1, $checkIn->diffInDays($checkOut));
        $dailyRate = (float) ($roomType->daily_price ?: $roomType->base_price ?: 0);
        $baseTotal = round($dailyRate * $nights * $rooms, 2);
        $taxRate = ($dailyRate < 7500) ? 12 : 18;
        $taxAmount = round($baseTotal * $taxRate / 100, 2);
        $cgst = round($taxAmount / 2, 2);
        $sgst = round($taxAmount - $cgst, 2);
        $totalAmount = $baseTotal + $taxAmount;

        return response()->json([
            'remark' => 'hold_created',
            'status' => 'success',
            'message' => ['Rooms held for 10 minutes'],
            'data' => [
                'hold_token' => $hold->hold_token,
                'expires_at' => $hold->expires_at->toIso8601String(),
                'ttl_seconds' => 600,
                'room_type' => [
                    'id' => $roomType->id,
                    'name' => $roomType->name,
                    'daily_price' => $dailyRate,
                ],
                'rooms' => $rooms,
                'nights' => $nights,
                'price_breakup' => [
                    'base_amount' => $baseTotal,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $taxAmount,
                    'cgst' => $cgst,
                    'sgst' => $sgst,
                    'total_amount' => $totalAmount,
                ],
            ],
        ]);
    }

    /**
     * POST /api/v1/user/bookings
     * Rebuilt Instant Booking with DB Transaction & Row Locks.
     */
    public function book(Request $request)
    {
        $request->validate([
            'hold_token'             => 'required|string',
            'contact_info'           => 'required|array',
            'contact_info.name'      => 'required|string',
            'contact_info.email'     => 'required|email',
            'contact_info.mobile'    => 'required|string',
            'customer_gstin'         => 'nullable|string',
            'place_of_supply'        => 'nullable|string',
            'payment_method'         => 'nullable|string|in:razorpay,pay_at_hotel,cash',
        ]);

        $hold = BookingHold::where('hold_token', $request->hold_token)
            ->where('status', BookingHold::STATUS_ACTIVE)
            ->first();

        if (!$hold || $hold->isExpired()) {
            return response()->json([
                'remark' => 'hold_expired',
                'status' => 'error',
                'message' => ['error' => ['Your room hold has expired. Please select dates and hold again.']],
            ], 422);
        }

        return DB::transaction(function () use ($request, $hold) {
            // Lock hold row
            $lockedHold = BookingHold::where('id', $hold->id)->lockForUpdate()->first();
            if ($lockedHold->status != BookingHold::STATUS_ACTIVE) {
                return response()->json([
                    'remark' => 'hold_already_used',
                    'status' => 'error',
                    'message' => ['error' => ['This room hold has already been consumed.']],
                ], 422);
            }

            $roomType = RoomType::where('id', $lockedHold->room_type_id)->lockForUpdate()->first();
            $hotel = Hotel::find($roomType->hotel_id);

            $checkIn = Carbon::parse($lockedHold->check_in);
            $checkOut = Carbon::parse($lockedHold->check_out);
            $rangeEnd = $checkOut->copy()->subDay();
            if ($rangeEnd->lt($checkIn)) {
                $rangeEnd = $checkIn->copy();
            }

            // Find physical rooms not booked during the dates
            $occupiedRoomIds = BookedRoom::where('room_type_id', $roomType->id)
                ->whereBetween('booked_for', [$checkIn, $rangeEnd])
                ->active()
                ->pluck('room_id')
                ->unique()
                ->all();

            $freeRooms = Room::where('room_type_id', $roomType->id)
                ->active()
                ->whereNotIn('id', $occupiedRoomIds ?: [0])
                ->lockForUpdate()
                ->get();

            if ($freeRooms->count() < $lockedHold->rooms) {
                return response()->json([
                    'remark' => 'inventory_exhausted',
                    'status' => 'error',
                    'message' => ['error' => ['Selected rooms are no longer available. Please select another room type.']],
                ], 422);
            }

            $allocatedRooms = $freeRooms->take($lockedHold->rooms);
            $nights = max(1, $checkIn->diffInDays($checkOut));
            $dailyRate = (float) ($roomType->daily_price ?: $roomType->base_price ?: 0);
            $baseAmount = round($dailyRate * $nights * $lockedHold->rooms, 2);
            $taxRate = ($dailyRate < 7500) ? 12 : 18;
            $taxAmount = round($baseAmount * $taxRate / 100, 2);
            $cgst = round($taxAmount / 2, 2);
            $sgst = round($taxAmount - $cgst, 2);
            $totalAmount = $baseAmount + $taxAmount;

            $bookingNumber = 'PB' . date('ymd') . strtoupper(Str::random(4));

            $priceBreakup = [
                'base_amount'  => $baseAmount,
                'nights'       => $nights,
                'rooms'        => $lockedHold->rooms,
                'daily_rate'   => $dailyRate,
                'tax_rate'     => $taxRate,
                'tax_amount'   => $taxAmount,
                'cgst'         => $cgst,
                'sgst'         => $sgst,
                'total_amount' => $totalAmount,
            ];

            $cancellationPolicy = [
                'policy' => $roomType->cancellation_policy ?? 'Free cancellation up to 24 hours before check-in',
                'fee'    => (float) ($roomType->cancellation_fee ?? 0),
            ];

            // Create Booking
            $booking = new Booking();
            $booking->owner_id                    = $hotel?->owner_id ?? $roomType->owner_id;
            $booking->hotel_id                    = $hotel?->id ?? $roomType->hotel_id;
            $booking->outlet_id                   = $lockedHold->outlet_id ?? $hotel?->outlet_id ?? $roomType->outlet_id;
            $booking->user_id                     = auth()->id() ?: ($lockedHold->user_id ?: 0);
            $booking->booking_number              = $bookingNumber;
            $booking->booking_type                = $lockedHold->booking_type ?: 'daily';
            $booking->duration_days               = $nights;
            $booking->check_in                    = $lockedHold->check_in;
            $booking->check_out                   = $lockedHold->check_out;
            $booking->contact_info                = (object) $request->contact_info;
            $booking->customer_gstin              = $request->customer_gstin;
            $booking->place_of_supply             = $request->place_of_supply;
            $booking->total_adult                 = $roomType->total_adult * $lockedHold->rooms;
            $booking->total_child                 = $roomType->total_child * $lockedHold->rooms;
            $booking->booking_daily_price         = $dailyRate;
            $booking->tax_charge                  = $taxAmount;
            $booking->cgst_amount                 = $cgst;
            $booking->sgst_amount                 = $sgst;
            $booking->paid_amount                 = 0;
            $booking->status                      = Status::BOOKING_ACTIVE; // 1
            $booking->hold_token                  = $lockedHold->hold_token;
            $booking->price_breakup               = $priceBreakup;
            $booking->cancellation_policy_snapshot= $cancellationPolicy;
            $booking->save();

            // Populate BookedRoom rows per room per night
            $curr = $checkIn->copy();
            while ($curr->lte($rangeEnd)) {
                $nightDate = $curr->toDateString();
                foreach ($allocatedRooms as $room) {
                    $br = new BookedRoom();
                    $br->booking_id   = $booking->id;
                    $br->room_type_id = $roomType->id;
                    $br->hotel_id     = $booking->hotel_id;
                    $br->outlet_id    = $booking->outlet_id;
                    $br->room_id      = $room->id;
                    $br->room_number  = $room->room_number;
                    $br->booked_for   = $nightDate;
                    $br->fare         = $dailyRate;
                    $br->tax_charge   = round($taxAmount / ($nights * $lockedHold->rooms), 2);
                    $br->status       = 1;
                    $br->save();
                }
                $curr->addDay();
            }

            // Consume hold
            $lockedHold->status = BookingHold::STATUS_CONSUMED;
            $lockedHold->save();

            return response()->json([
                'remark' => 'booking_created',
                'status' => 'success',
                'message' => ['Booking created successfully!'],
                'data' => [
                    'booking_id'      => $booking->id,
                    'booking_number'  => $booking->booking_number,
                    'hotel_name'      => $hotel?->name ?? 'PixelGo Property',
                    'room_type_name'  => $roomType->name,
                    'rooms_count'     => $lockedHold->rooms,
                    'check_in'        => $booking->check_in,
                    'check_out'       => $booking->check_out,
                    'nights'          => $nights,
                    'total_amount'    => $totalAmount,
                    'price_breakup'   => $priceBreakup,
                    'payment_method'  => $request->payment_method ?? 'pay_at_hotel',
                    'contact_info'    => $request->contact_info,
                    'status'          => 'confirmed',
                ],
            ]);
        });
    }
}
