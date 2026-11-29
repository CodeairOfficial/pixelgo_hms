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
use App\Services\CouponService;
use App\Services\IdempotencyService;
use App\Services\LoyaltyService;
use App\Services\MarketplaceAnalyticsService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InstantBookingController extends Controller
{
    /**
     * POST /api/v1/user/bookings/hold
     * Places a 10-minute temporary inventory hold on selected rooms.
     * Idempotent: repeat the request with the same Idempotency-Key
     * header and the stored response is replayed, no second hold.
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

        $idem = app(IdempotencyService::class);
        $key = IdempotencyService::headerKey($request->header('Idempotency-Key'));
        $hash = IdempotencyService::requestHash($request->only(['room_type_id', 'check_in', 'check_out', 'rooms', 'booking_type']));
        if ($replay = $idem->replay($key, 'bookings.hold', $hash)) {
            return $replay;
        }

        $response = $this->createHoldFor(
            (int) $request->room_type_id,
            Carbon::parse($request->check_in),
            Carbon::parse($request->check_out),
            (int) ($request->rooms ?? 1),
            $request->booking_type ?? 'daily',
            auth()->id() ?: ($request->user('sanctum')?->id)
        );

        $idem->store($key, 'bookings.hold', auth()->id(), $hash, $response);

        return $response;
    }

    /**
     * Shared hold creation used by hold() and rebook(): availability
     * check against booked rooms + active holds, then a 10-minute hold.
     */
    private function createHoldFor(int $roomTypeId, Carbon $checkIn, Carbon $checkOut, int $rooms, string $bookingType, $userId)
    {
        $rangeEnd = $checkOut->copy()->subDay();
        if ($rangeEnd->lt($checkIn)) {
            $rangeEnd = $checkIn->copy();
        }

        $roomType = RoomType::findOrFail($roomTypeId);
        $hotel = Hotel::find($roomType->hotel_id);

        $totalPhysical = Room::where('room_type_id', $roomType->id)->active()->count();

        $bookedCount = BookedRoom::where('room_type_id', $roomType->id)
            ->whereBetween('booked_for', [$checkIn, $rangeEnd])
            ->active()
            ->distinct()
            ->count('room_id');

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

        $hold = new BookingHold();
        $hold->user_id = $userId;
        $hold->room_type_id = $roomType->id;
        $hold->hotel_id = $hotel?->id ?? $roomType->hotel_id;
        $hold->outlet_id = $roomType->outlet_id ?? $hotel?->outlet_id;
        $hold->check_in = $checkIn->toDateString();
        $hold->check_out = $checkOut->toDateString();
        $hold->booking_type = $bookingType;
        $hold->rooms = $rooms;
        $hold->hold_token = 'hld_' . Str::random(32);
        $hold->expires_at = now()->addMinutes((int) config('marketplace.booking.hold_minutes', 10));
        $hold->status = BookingHold::STATUS_ACTIVE;
        $hold->save();

        $nights = max(1, $checkIn->diffInDays($checkOut));
        $dailyRate = (float) ($roomType->daily_price ?: $roomType->base_price ?: 0);
        $baseTotal = round($dailyRate * $nights * $rooms, 2);
        $taxRate = ($dailyRate < 7500) ? 12 : 18;
        $taxAmount = round($baseTotal * $taxRate / 100, 2);
        $cgst = round($taxAmount / 2, 2);
        $sgst = round($taxAmount - $cgst, 2);
        $totalAmount = $baseTotal + $taxAmount;

        app(MarketplaceAnalyticsService::class)->record(
            \App\Models\MarketplaceAnalyticsEvent::EVENT_HOLD_CREATED,
            $userId ? (int) $userId : null,
            ['room_type_id' => $roomType->id, 'hotel_id' => $hold->hotel_id, 'rooms' => $rooms, 'nights' => $nights]
        );

        return response()->json([
            'remark' => 'hold_created',
            'status' => 'success',
            'message' => ['Rooms held for 10 minutes'],
            'data' => [
                'hold_token' => $hold->hold_token,
                'expires_at' => $hold->expires_at->toIso8601String(),
                'ttl_seconds' => (int) config('marketplace.booking.hold_minutes', 10) * 60,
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
     * POST /api/v1/user/bookings/coupon/apply
     * A1: coupon apply endpoint. Validates the code against the order
     * amount and returns the discount without consuming the coupon —
     * redemption is recorded only when the booking is created.
     */
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
            'amount' => 'required|numeric|min:0',
            'owner_id' => 'required|integer|exists:owners,id',
            'outlet_id' => 'nullable|integer',
        ]);

        $result = app(CouponService::class)->applyCoupon(
            $request->code,
            (float) $request->amount,
            (int) $request->owner_id,
            $request->outlet_id ? (int) $request->outlet_id : null
        );

        if (!$result['success']) {
            return response()->json([
                'remark' => 'coupon_invalid',
                'status' => 'error',
                'message' => ['error' => [$result['message']]],
            ], 422);
        }

        return response()->json([
            'remark' => 'coupon_applied',
            'status' => 'success',
            'message' => ['Coupon applied'],
            'data' => [
                'code' => $result['code'],
                'discount' => $result['discount'],
                'final_amount' => $result['final_amount'],
            ],
        ]);
    }

    /**
     * POST /api/v1/user/bookings/loyalty-quote
     * A1/A4: how many points the guest may burn on this total (balance
     * AND the 10% burn cap) and what they are worth.
     */
    public function loyaltyQuote(Request $request)
    {
        $request->validate(['amount' => 'required|numeric|min:0']);

        $user = auth('sanctum')->user() ?: auth()->user();
        if (!$user) {
            return response()->json([
                'remark' => 'unauthorized',
                'status' => 'error',
                'message' => ['error' => ['Sign in to use loyalty points.']],
            ], 401);
        }

        return response()->json([
            'remark' => 'loyalty_quote',
            'status' => 'success',
            'message' => ['Loyalty burn quote'],
            'data' => LoyaltyService::quoteBurn($user, (float) $request->amount),
        ]);
    }

    /**
     * POST /api/v1/user/bookings
     * Rebuilt Instant Booking with DB Transaction & Row Locks.
     * Accepts optional coupon_code and loyalty_points_to_burn; both are
     * validated inside the transaction and applied to the booking total.
     * Idempotent via the Idempotency-Key header.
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
            'coupon_code'            => 'nullable|string|max:50',
            'loyalty_points_to_burn' => 'nullable|integer|min:0',
            'extra_services'         => 'nullable|array',
            'extra_services.*'       => 'integer|exists:extra_services,id',
        ]);

        $idem = app(IdempotencyService::class);
        $key = IdempotencyService::headerKey($request->header('Idempotency-Key'));
        $hash = IdempotencyService::requestHash($request->only([
            'hold_token', 'contact_info', 'customer_gstin', 'place_of_supply',
            'payment_method', 'coupon_code', 'loyalty_points_to_burn',
        ]));
        if ($replay = $idem->replay($key, 'bookings.book', $hash)) {
            return $replay;
        }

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

        $response = DB::transaction(function () use ($request, $hold, $key) {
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

            // Extra / Premium Services calculation
            $selectedExtraServiceIds = $request->extra_services ?: [];
            $extraServices = collect();
            $totalServiceCost = 0.0;
            if (!empty($selectedExtraServiceIds)) {
                $ownerId = $hotel?->owner_id ?? $roomType->owner_id;
                $extraServices = \App\Models\ExtraService::whereIn('id', $selectedExtraServiceIds)
                    ->where('owner_id', $ownerId)
                    ->where('status', 1)
                    ->get();
                foreach ($extraServices as $svc) {
                    $totalServiceCost += (float) $svc->cost;
                }
            }
            $totalAmount = $baseAmount + $taxAmount + $totalServiceCost;

            // ── A1: coupon + loyalty burn, validated before anything is written ──
            $couponDiscount = 0.0;
            $couponCode = $request->coupon_code ? strtoupper(trim($request->coupon_code)) : null;
            $coupon = null;
            if ($couponCode) {
                $ownerId = $hotel?->owner_id ?? $roomType->owner_id;
                $applied = app(CouponService::class)->applyCoupon(
                    $couponCode, $totalAmount, (int) $ownerId,
                    $lockedHold->outlet_id ? (int) $lockedHold->outlet_id : null
                );
                if (!$applied['success']) {
                    return response()->json([
                        'remark' => 'coupon_invalid',
                        'status' => 'error',
                        'message' => ['error' => [$applied['message']]],
                    ], 422);
                }
                $coupon = $applied['coupon'];
                $couponDiscount = (float) $applied['discount'];
            }

            $loyaltyDiscount = 0.0;
            $pointsToBurn = (int) ($request->loyalty_points_to_burn ?? 0);
            $user = auth('sanctum')->user() ?: auth()->user();
            if ($pointsToBurn > 0) {
                if (!$user) {
                    return response()->json([
                        'remark' => 'unauthorized',
                        'status' => 'error',
                        'message' => ['error' => ['Sign in to burn loyalty points.']],
                    ], 401);
                }
                try {
                    $loyaltyDiscount = app(LoyaltyService::class)->burnAtCheckout(
                        $user->fresh(), $pointsToBurn, $totalAmount - $couponDiscount,
                        'Loyalty burn at checkout (hold ' . $lockedHold->hold_token . ')',
                        $hotel?->owner_id ?? $roomType->owner_id,
                        $hotel?->id ?? $roomType->hotel_id,
                        $lockedHold->outlet_id
                    );
                } catch (\InvalidArgumentException $e) {
                    return response()->json([
                        'remark' => 'loyalty_burn_rejected',
                        'status' => 'error',
                        'message' => ['error' => [$e->getMessage()]],
                    ], 422);
                }
            }

            $totalDiscount = round($couponDiscount + $loyaltyDiscount, 2);
            $finalTotal = round(max(0, $totalAmount - $totalDiscount), 2);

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
                'service_cost' => $totalServiceCost,
                'extra_services' => $extraServices->map(function ($svc) {
                    return [
                        'id'   => $svc->id,
                        'name' => $svc->name,
                        'cost' => (float) $svc->cost,
                    ];
                })->values()->all(),
                'total_amount' => $totalAmount,
                'coupon_code'  => $couponCode,
                'coupon_discount' => $couponDiscount,
                'loyalty_points_burned' => $pointsToBurn,
                'loyalty_discount' => $loyaltyDiscount,
                'final_total'  => $finalTotal,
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
            $booking->service_cost                = $totalServiceCost;
            $booking->total_discount              = $totalDiscount;
            $booking->coupon_code                 = $couponCode;
            $booking->coupon_discount             = $couponDiscount;
            $booking->loyalty_points_burned       = $pointsToBurn;
            $booking->loyalty_discount            = $loyaltyDiscount;
            $booking->idempotency_key             = $key;
            $booking->paid_amount                 = 0;
            // Phase 8 (A5): flag the channel so the vendor marketplace
            // inbox picks this booking up.
            $booking->source_channel              = 'pixelgo_marketplace';
            $booking->status                      = Status::BOOKING_ACTIVE; // 1
            $booking->hold_token                  = $lockedHold->hold_token;
            $booking->price_breakup               = $priceBreakup;
            $booking->cancellation_policy_snapshot= $cancellationPolicy;
            $booking->save();

            // Record the coupon redemption now that the booking exists.
            if ($coupon) {
                app(CouponService::class)->recordRedemption(
                    (int) $coupon->id,
                    (int) $booking->owner_id,
                    $booking->outlet_id ? (int) $booking->outlet_id : null,
                    'booking',
                    (int) $booking->id,
                    $totalAmount,
                    $couponDiscount
                );
            }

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

            // Record used extra/premium services
            foreach ($extraServices as $svc) {
                $usedSvc = new \App\Models\UsedExtraService();
                $usedSvc->owner_id = $booking->owner_id;
                $usedSvc->action_by = $booking->owner_id;
                $usedSvc->booking_id = $booking->id;
                $usedSvc->extra_service_id = $svc->id;
                $usedSvc->room_id = $allocatedRooms->first()?->id ?? 0;
                $usedSvc->booked_room_id = 0;
                $usedSvc->qty = 1;
                $usedSvc->unit_price = $svc->cost;
                $usedSvc->total_amount = $svc->cost;
                $usedSvc->service_date = $checkIn->toDateString();
                $usedSvc->save();
            }

            app(MarketplaceAnalyticsService::class)->record(
                \App\Models\MarketplaceAnalyticsEvent::EVENT_BOOKING_CREATED,
                $booking->user_id ? (int) $booking->user_id : null,
                ['booking_id' => $booking->id, 'hotel_id' => $booking->hotel_id, 'total' => $finalTotal, 'coupon' => $couponCode]
            );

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
                    'total_amount'    => $finalTotal,
                    'price_breakup'   => $priceBreakup,
                    'payment_method'  => $request->payment_method ?? 'pay_at_hotel',
                    'contact_info'    => $request->contact_info,
                    'status'          => 'confirmed',
                    // Deep link for the dedicated confirmation screen (A1/A6).
                    'deep_link'       => 'pixelgo://booking/' . $booking->booking_number,
                    'confirmation_url' => '/guest/booking/' . $booking->booking_number,
                ],
            ]);
        });

        $idem->store($key, 'bookings.book', auth()->id(), $hash, $response);

        return $response;
    }

    /**
     * PATCH /api/v1/user/bookings/{id}/modify
     * A1: modify a booking (dates and/or room count) before check-in.
     * Old BookedRoom rows are cancelled, new rooms are allocated under
     * row locks, and the price is recomputed. When the new total is below
     * what was already paid, the difference is reported as
     * credit_balance — no automatic refund is issued here (refunds are
     * the payment-gateway flow; the front desk settles the credit).
     */
    public function modify(Request $request, $id)
    {
        $request->validate([
            'check_in' => 'nullable|date|after_or_equal:today',
            'check_out' => 'nullable|date|after:check_in',
            'rooms' => 'nullable|integer|min:1|max:10',
        ]);

        $booking = Booking::where('user_id', auth()->id())
            ->where('status', Status::BOOKING_ACTIVE)
            ->find($id);

        if (!$booking) {
            return response()->json([
                'remark' => 'not_found',
                'status' => 'error',
                'message' => ['error' => ['Booking not found or not modifiable.']],
            ], 404);
        }

        if ($booking->check_in && Carbon::parse($booking->check_in)->lessThanOrEqualTo(now())) {
            return response()->json([
                'remark' => 'invalid_state',
                'status' => 'error',
                'message' => ['error' => ['This booking has started — please ask the front desk to change it.']],
            ], 422);
        }

        $newCheckIn = $request->check_in ? Carbon::parse($request->check_in) : Carbon::parse($booking->check_in);
        $newCheckOut = $request->check_out ? Carbon::parse($request->check_out) : Carbon::parse($booking->check_out);
        if ($newCheckOut->lte($newCheckIn)) {
            return response()->json([
                'remark' => 'validation_error',
                'status' => 'error',
                'message' => ['error' => ['Check-out must be after check-in.']],
            ], 422);
        }

        $firstRoom = BookedRoom::where('booking_id', $booking->id)->orderBy('id')->first();
        if (!$firstRoom) {
            return response()->json([
                'remark' => 'invalid_state',
                'status' => 'error',
                'message' => ['error' => ['This booking has no rooms attached and cannot be modified here.']],
            ], 422);
        }

        $roomType = RoomType::findOrFail($firstRoom->room_type_id);
        $newRooms = (int) ($request->rooms ?? BookedRoom::where('booking_id', $booking->id)->active()->distinct()->pluck('room_id')->count() ?: 1);
        $rangeEnd = $newCheckOut->copy()->subDay();
        if ($rangeEnd->lt($newCheckIn)) {
            $rangeEnd = $newCheckIn->copy();
        }

        $response = DB::transaction(function () use ($booking, $roomType, $newCheckIn, $newCheckOut, $rangeEnd, $newRooms) {
            // Rooms occupied by OTHER bookings on the new dates.
            $occupiedRoomIds = BookedRoom::where('room_type_id', $roomType->id)
                ->where('booking_id', '!=', $booking->id)
                ->whereBetween('booked_for', [$newCheckIn, $rangeEnd])
                ->active()
                ->pluck('room_id')
                ->unique()
                ->all();

            $freeRooms = Room::where('room_type_id', $roomType->id)
                ->active()
                ->whereNotIn('id', $occupiedRoomIds ?: [0])
                ->lockForUpdate()
                ->get();

            if ($freeRooms->count() < $newRooms) {
                return response()->json([
                    'remark' => 'insufficient_inventory',
                    'status' => 'error',
                    'message' => ['error' => ["Only {$freeRooms->count()} room(s) available for the new dates."]],
                    'data' => ['available_rooms' => $freeRooms->count(), 'requested_rooms' => $newRooms],
                ], 422);
            }

            $allocatedRooms = $freeRooms->take($newRooms);
            $nights = max(1, $newCheckIn->diffInDays($newCheckOut));
            $dailyRate = (float) ($roomType->daily_price ?: $roomType->base_price ?: 0);
            $baseAmount = round($dailyRate * $nights * $newRooms, 2);
            $taxRate = ($dailyRate < 7500) ? 12 : 18;
            $taxAmount = round($baseAmount * $taxRate / 100, 2);
            $cgst = round($taxAmount / 2, 2);
            $sgst = round($taxAmount - $cgst, 2);
            $totalAmount = $baseAmount + $taxAmount;

            // Release the old allocation, then allocate the new one.
            BookedRoom::where('booking_id', $booking->id)
                ->where('status', Status::ROOM_ACTIVE)
                ->update(['status' => Status::ROOM_CANCELED]);

            $curr = $newCheckIn->copy();
            while ($curr->lte($rangeEnd)) {
                $nightDate = $curr->toDateString();
                foreach ($allocatedRooms as $room) {
                    $br = new BookedRoom();
                    $br->booking_id = $booking->id;
                    $br->room_type_id = $roomType->id;
                    $br->hotel_id = $booking->hotel_id;
                    $br->outlet_id = $booking->outlet_id;
                    $br->room_id = $room->id;
                    $br->room_number = $room->room_number;
                    $br->booked_for = $nightDate;
                    $br->fare = $dailyRate;
                    $br->tax_charge = round($taxAmount / ($nights * $newRooms), 2);
                    $br->status = 1;
                    $br->save();
                }
                $curr->addDay();
            }

            $oldTotal = (float) ($booking->price_breakup['final_total'] ?? $booking->price_breakup['total_amount'] ?? 0);
            $paid = (float) $booking->paid_amount;
            // Discounts from the original booking carry over unchanged.
            $totalDiscount = (float) (($booking->coupon_discount ?? 0) + ($booking->loyalty_discount ?? 0));
            $finalTotal = round(max(0, $totalAmount - $totalDiscount), 2);

            $booking->check_in = $newCheckIn->toDateString();
            $booking->check_out = $newCheckOut->toDateString();
            $booking->duration_days = $nights;
            $booking->total_adult = $roomType->total_adult * $newRooms;
            $booking->total_child = $roomType->total_child * $newRooms;
            $booking->booking_daily_price = $dailyRate;
            $booking->tax_charge = $taxAmount;
            $booking->cgst_amount = $cgst;
            $booking->sgst_amount = $sgst;
            $booking->price_breakup = array_merge($booking->price_breakup ?? [], [
                'base_amount' => $baseAmount,
                'nights' => $nights,
                'rooms' => $newRooms,
                'daily_rate' => $dailyRate,
                'tax_rate' => $taxRate,
                'tax_amount' => $taxAmount,
                'cgst' => $cgst,
                'sgst' => $sgst,
                'total_amount' => $totalAmount,
                'final_total' => $finalTotal,
            ]);
            $booking->save();

            $booking->createActionHistory('booking_modified',
                "Modified to {$newCheckIn->toDateString()} – {$newCheckOut->toDateString()}, {$newRooms} room(s). Old total Rs {$oldTotal}, new total Rs {$finalTotal}.");

            app(MarketplaceAnalyticsService::class)->record(
                \App\Models\MarketplaceAnalyticsEvent::EVENT_BOOKING_MODIFIED,
                (int) $booking->user_id,
                ['booking_id' => $booking->id, 'old_total' => $oldTotal, 'new_total' => $finalTotal]
            );

            return response()->json([
                'remark' => 'booking_modified',
                'status' => 'success',
                'message' => ['Booking modified successfully.'],
                'data' => [
                    'booking_id' => $booking->id,
                    'booking_number' => $booking->booking_number,
                    'check_in' => $booking->check_in,
                    'check_out' => $booking->check_out,
                    'nights' => $nights,
                    'rooms_count' => $newRooms,
                    'old_total' => $oldTotal,
                    'total_amount' => $finalTotal,
                    'credit_balance' => round(max(0, $paid - $finalTotal), 2),
                    'amount_due' => round(max(0, $finalTotal - $paid), 2),
                ],
            ]);
        });

        return $response;
    }

    /**
     * POST /api/v1/user/bookings/{id}/rebook
     * A4: one-tap rebook from a completed (checked-out) booking. Creates
     * a fresh 10-minute hold for the same room type on the requested
     * dates; the guest then confirms and pays through the normal flow.
     */
    public function rebook(Request $request, $id)
    {
        $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'rooms' => 'nullable|integer|min:1|max:10',
        ]);

        $booking = Booking::where('user_id', auth()->id())
            ->where('status', Status::BOOKING_CHECKOUT)
            ->find($id);

        if (!$booking) {
            return response()->json([
                'remark' => 'not_found',
                'status' => 'error',
                'message' => ['error' => ['Only a completed booking can be rebooked.']],
            ], 404);
        }

        $firstRoom = BookedRoom::where('booking_id', $booking->id)->orderBy('id')->first();
        if (!$firstRoom) {
            return response()->json([
                'remark' => 'invalid_state',
                'status' => 'error',
                'message' => ['error' => ['The original booking has no room type to rebook.']],
            ], 422);
        }

        $rooms = (int) ($request->rooms ?? BookedRoom::where('booking_id', $booking->id)->distinct()->pluck('room_id')->count() ?: 1);

        $response = $this->createHoldFor(
            (int) $firstRoom->room_type_id,
            Carbon::parse($request->check_in),
            Carbon::parse($request->check_out),
            $rooms,
            $booking->booking_type ?: 'daily',
            auth()->id()
        );

        if ($response->getStatusCode() === 200) {
            $data = $response->getData(true);
            $data['data']['source_booking_number'] = $booking->booking_number;
            $data['data']['source_booking_id'] = $booking->id;
            $data['remark'] = 'rebook_hold_created';
            return response()->json($data, 200);
        }

        return $response;
    }
}
