<?php

namespace App\Http\Controllers\Guest;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\TaxHelper;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\BookingRequestDetail;
use App\Models\Deposit;
use App\Models\Guest;
use App\Models\HotelSetting;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function availability(Request $request)
    {
        $request->validate([
            'booking_type' => 'required|in:daily,hourly,monthly',
            'total_adult' => 'nullable|integer|min:0',
            'total_child' => 'nullable|integer|min:0',
            'rooms' => 'nullable|integer|min:1',
            'checkin_date' => 'required_without:duration_months|date',
            'checkout_date' => 'required_if:booking_type,daily|date|after_or_equal:checkin_date',
            'checkin_time' => 'required_if:booking_type,hourly',
            'checkout_time' => 'required_if:booking_type,hourly',
            'duration_months' => 'required_if:booking_type,monthly|integer|min:1'
        ]);

        $bookingType = $request->booking_type;
        $checkIn = $request->checkin_date ? Carbon::parse($request->checkin_date) : null;
        $checkOut = $request->checkout_date ? Carbon::parse($request->checkout_date) : null;
        $t1 = $request->checkin_time;
        $t2 = $request->checkout_time;
        $months = (int) ($request->duration_months ?? 0);

        // Night range the request occupies. BookedRoom rows are one per
        // night, check-in..check-out-1, so the check-out day is free
        // (a same-day check-in/check-out still occupies that one night).
        // Monthly has no checkout date: the range runs check-in + months.
        $rangeEnd = null;
        if ($checkIn) {
            if ($bookingType === 'monthly') {
                $rangeEnd = $checkIn->copy()->addMonths($months)->subDay();
            } elseif ($checkOut) {
                $rangeEnd = $checkOut->copy()->subDay();
                if ($rangeEnd->lt($checkIn)) {
                    $rangeEnd = $checkIn->copy();
                }
            }
        }

        if ($bookingType === 'daily') {
            $duration = max(1, $checkIn->diffInDays($checkOut));
        } elseif ($bookingType === 'hourly') {
            $start = Carbon::parse($request->checkin_date . ' ' . $t1);
            $end = Carbon::parse($request->checkout_date . ' ' . $t2);
            $duration = max(1, $start->diffInHours($end));
        } else {
            $duration = max(1, $months);
        }

        $roomTypesQuery = RoomType::currentOwner()->active();
        if ($bookingType === 'daily') {
            $roomTypesQuery->dailyEnabled();
        } elseif ($bookingType === 'hourly') {
            $roomTypesQuery->hourlyEnabled();
        } else {
            $roomTypesQuery->monthlyEnabled();
        }
        $roomTypes = $roomTypesQuery->withCount('rooms')->get();

        $results = [];
        foreach ($roomTypes as $roomType) {
            $availableRooms = $this->availableRoomCount($roomType, $bookingType, $checkIn, $checkOut, $rangeEnd);

            if ($bookingType === 'hourly') {
                $price = $roomType->getHourlyPriceForDuration($duration);
            } elseif ($bookingType === 'monthly') {
                $price = $roomType->getMonthlyPriceForDuration($duration);
            } else {
                $price = $roomType->getDailyPriceForDuration($duration);
            }

            $results[] = [
                'id' => $roomType->id,
                'name' => $roomType->name,
                'available_rooms' => $availableRooms,
                'price' => (float) $price,
            ];
        }

        return response()->json([
            'success' => true,
            'booking_type' => $bookingType,
            'duration' => $duration,
            'room_types' => $results
        ]);
    }

    /**
     * Free rooms of one room type over the occupied night range.
     * Extracted from availability() so the pending-booking creator can
     * run the same check (a selection must not exceed real availability).
     * Group 5 inventory hold: rooms in still-pending booking requests
     * over the same nights are not available to a new request.
     */
    public function availableRoomCount(RoomType $roomType, string $bookingType, ?Carbon $checkIn, ?Carbon $checkOut, ?Carbon $rangeEnd): int
    {
        $bookedRooms = BookedRoom::where('room_type_id', $roomType->id)
            ->where(function ($query) use ($bookingType, $checkIn, $rangeEnd) {
                if (($bookingType === 'daily' || $bookingType === 'monthly') && $checkIn && $rangeEnd) {
                    $query->whereBetween('booked_for', [$checkIn, $rangeEnd]);
                }
            })
            ->where(function ($query) use ($bookingType, $checkIn, $checkOut) {
                if ($bookingType === 'hourly') {
                    $query->where('check_in_time', '<=', $checkOut)
                        ->where('check_out_time', '>=', $checkIn);
                }
            })
            ->active()
            ->pluck('room_id')
            ->toArray();

        $availableRooms = Room::where('room_type_id', $roomType->id)
            ->where('status', Status::ENABLE)
            ->whereNotIn('id', $bookedRooms)
            ->count();

        if ($checkIn && $rangeEnd) {
            $availableRooms = max(0, $availableRooms - $this->heldRooms(getOwnerParentId(), $roomType->id, $checkIn, $rangeEnd));
        }

        return (int) $availableRooms;
    }

    /**
     * Rooms held by still-pending booking requests for this owner + room
     * type over [start, end]. A pending request holds its rooms until the
     * owner approves (rooms become real BookedRoom rows) or cancels it.
     */
    private function heldRooms(int $ownerId, int $roomTypeId, Carbon $start, Carbon $end): int
    {
        return (int) BookingRequestDetail::where('room_type_id', $roomTypeId)
            ->whereHas('bookingRequest', function ($q) use ($ownerId, $start, $end) {
                $q->where('status', Status::BOOKING_REQUEST_PENDING)
                    ->where('owner_id', $ownerId)
                    ->whereDate('check_in', '<', $end->toDateString())
                    ->whereDate('check_out', '>', $start->toDateString());
            })
            ->sum('number_of_rooms');
    }

    /**
     * Create (or refresh) the pending web booking for a selection.
     * Group 10 (W33/W39): saveSelection used to store ONLY session
     * data — no Booking row ever existed, so payment had nothing to
     * charge and the summary page fabricated a booking number. The
     * pending booking is the real record: status BOOKING_PENDING (0),
     * priced server-side (undiscounted subtotal + discount + GST,
     * same money model as BookRoomController), booking_number =
     * getTrx(). It holds NO rooms (BookedRoom rows are created only
     * when payment activates it — see activatePendingBooking), so a
     * pending booking can still lose the last room to a faster payer;
     * that race is recorded in the run log, not hidden.
     *
     * @param  array  $input  validated selection (booking_type,
     *   room_type_id, rooms, checkin_date, checkout_date, checkin_time,
     *   checkout_time, duration_months, total_adult, total_child)
     * @param  array  $contact  guest contact (name/email/phone)
     * @param  Booking|null  $existing  pending booking to refresh in
     *   place (same session re-selecting), instead of creating a new one
     */
    public static function createPendingBooking(array $input, array $contact, int $ownerId, ?int $hotelId, ?int $guestId, ?int $userId, ?Booking $existing = null): Booking
    {
        $roomType = RoomType::where('owner_id', $ownerId)->findOrFail($input['room_type_id']);
        $bookingType = $input['booking_type'];
        $rooms = (int) $input['rooms'];
        $checkIn = $input['checkin_date'] ? Carbon::parse($input['checkin_date']) : null;
        $checkOut = $input['checkout_date'] ? Carbon::parse($input['checkout_date']) : null;
        $months = (int) ($input['duration_months'] ?? 0);

        if ($bookingType === 'hourly') {
            $start = Carbon::parse($input['checkin_date'] . ' ' . $input['checkin_time']);
            $end = Carbon::parse($input['checkout_date'] . ' ' . $input['checkout_time']);
            $duration = max(1, $start->diffInHours($end));
            $unitFare = (float) $roomType->hourly_price;
            $unitDiscount = (float) ($roomType->hourly_discount ?? 0);
            $durationHours = $duration;
            $durationDays = 0;
            $durationMonths = 0;
        } elseif ($bookingType === 'monthly') {
            $duration = max(1, $months);
            $unitFare = (float) $roomType->monthly_price;
            $unitDiscount = (float) ($roomType->monthly_discount ?? 0);
            $durationHours = 0;
            $durationDays = 0;
            $durationMonths = $duration;
            $checkOut = $checkIn->copy()->addMonths($duration);
        } else {
            $duration = max(1, $checkIn->diffInDays($checkOut));
            $unitFare = (float) $roomType->daily_price;
            $unitDiscount = (float) ($roomType->discount ?? 0);
            $durationHours = 0;
            $durationDays = $duration;
            $durationMonths = 0;
        }

        // Availability at selection time (same check as availability()).
        $rangeEnd = null;
        if ($checkIn) {
            if ($bookingType === 'monthly') {
                $rangeEnd = $checkIn->copy()->addMonths($duration)->subDay();
            } elseif ($checkOut) {
                $rangeEnd = $checkOut->copy()->subDay();
                if ($rangeEnd->lt($checkIn)) {
                    $rangeEnd = $checkIn->copy();
                }
            }
        }
        $checker = new static;
        if ($checker->availableRoomCount($roomType, $bookingType, $checkIn, $checkOut, $rangeEnd) < $rooms) {
            abort(422, 'Not enough rooms available for the selected dates.');
        }

        // Money model (mirrors BookRoomController): booking_daily_price
        // is the undiscounted subtotal, total_discount is separate, and
        // GST is charged on the discounted fare at the tiered rate for
        // the nightly price (hotel setting tax % as the fallback when
        // tiering is off).
        $subtotal = $unitFare * $duration * $rooms;
        $discount = $unitDiscount * $duration * $rooms;
        $hotelSetting = HotelSetting::where('owner_id', $ownerId)->first();
        $gstRate = TaxHelper::computeRoomGstRate($unitFare, (float) ($hotelSetting->tax_percentage ?? 18));
        $tax = round(max(0, $subtotal - $discount) * $gstRate / 100, 2);

        $booking = $existing ?? new Booking();
        $booking->owner_id = $ownerId;
        $booking->hotel_id = $hotelId;
        $booking->booking_number = $booking->booking_number ?: getTrx();
        $booking->user_id = $userId;
        $booking->guest_id = $guestId;
        $booking->contact_info = array_merge($contact, [
            'web_selection' => [
                'booking_type' => $bookingType,
                'room_type_id' => $roomType->id,
                'room_type_name' => $roomType->name,
                'rooms' => $rooms,
                'checkin_date' => $input['checkin_date'] ?? null,
                'checkout_date' => $input['checkout_date'] ?? null,
                'checkin_time' => $input['checkin_time'] ?? null,
                'checkout_time' => $input['checkout_time'] ?? null,
                'duration_months' => $input['duration_months'] ?? null,
                'duration' => $duration,
                'gst_rate' => $gstRate,
            ],
        ]);
        $booking->total_adult = (int) ($input['total_adult'] ?? 0);
        $booking->total_child = (int) ($input['total_child'] ?? 0);
        // Group 10: bookings has NO total_room column (the room count
        // lives in contact_info.web_selection.rooms, stored above) — the
        // old assignment 500d every checkout insert.
        $booking->total_discount = $discount;
        $booking->tax_charge = $tax;
        $booking->booking_daily_price = $subtotal;
        $booking->paid_amount = $booking->paid_amount ?? 0;
        // Phase 8 (A5): flag the channel so the vendor marketplace
        // inbox picks this booking up.
        $booking->source_channel = 'pixelgo_website';
        $booking->status = Status::BOOKING_PENDING;
        $booking->booking_type = $bookingType;
        $booking->duration_hours = $durationHours;
        $booking->duration_days = $durationDays;
        $booking->duration_months = $durationMonths;
        $booking->check_in = $checkIn ? $checkIn->toDateString() : null;
        $booking->check_out = $checkOut ? $checkOut->toDateString() : null;
        if ($bookingType === 'hourly') {
            $booking->check_in_time = $input['checkin_time'];
            $booking->check_out_time = $input['checkout_time'];
        }
        $booking->save();

        return $booking;
    }

    /**
     * Activate a pending booking after its payment is confirmed.
     * Called from Gateway\BookingPaymentController@verify once the
     * Group 2 confirmPayment() has verified capture and credited
     * paid_amount. Re-checks availability, assigns real rooms (one
     * BookedRoom row per room per night, same shape as
     * BookRoomController), and flips the booking to active. Returns
     * false when the booking is not pending, not fully paid, or no
     * rooms are free anymore — the booking then stays pending (paid)
     * for the vendor to assign or refund; it is NEVER overbooked and
     * NEVER silently activated without rooms.
     */
    public static function activatePendingBooking(Booking $booking): bool
    {
        if ($booking->status !== Status::BOOKING_PENDING) {
            return false;
        }
        if ((float) $booking->due_amount > 0) {
            return false;
        }

        $selection = (array) ($booking->contact_info->web_selection ?? []);
        if (empty($selection['room_type_id'])) {
            return false;
        }

        $roomType = RoomType::find($selection['room_type_id']);
        if (!$roomType) {
            return false;
        }

        $bookingType = $selection['booking_type'] ?? 'daily';
        $checkIn = $booking->check_in ? Carbon::parse($booking->check_in) : null;
        $checkOut = $booking->check_out ? Carbon::parse($booking->check_out) : null;
        $rangeEnd = null;
        if ($checkIn) {
            if ($bookingType === 'monthly') {
                $rangeEnd = $checkIn->copy()->addMonths((int) ($booking->duration_months ?: 1))->subDay();
            } elseif ($checkOut) {
                $rangeEnd = $checkOut->copy()->subDay();
                if ($rangeEnd->lt($checkIn)) {
                    $rangeEnd = $checkIn->copy();
                }
            }
        }

        $checker = new static;
        // Group 10: the room count lives in contact_info.web_selection
        // (bookings has no total_room column).
        $roomsNeeded = (int) (($booking->contact_info->web_selection->rooms ?? null) ?: 1);
        if ($checker->availableRoomCount($roomType, $bookingType, $checkIn, $checkOut, $rangeEnd) < $roomsNeeded) {
            \Log::warning("Group 10: pending booking {$booking->booking_number} paid but no rooms free at activation; left pending for the vendor.");
            return false;
        }

        $nights = [];
        if ($bookingType === 'monthly') {
            $cursor = $checkIn->copy();
            $end = $checkIn->copy()->addMonths((int) ($booking->duration_months ?: 1))->subDay();
            while ($cursor->lte($end)) {
                $nights[] = $cursor->toDateString();
                $cursor->addDay();
            }
        } elseif ($checkIn && $checkOut) {
            $cursor = $checkIn->copy();
            $end = $checkOut->copy()->subDay();
            if ($end->lt($cursor)) {
                $end = $cursor->copy();
            }
            while ($cursor->lte($end)) {
                $nights[] = $cursor->toDateString();
                $cursor->addDay();
            }
        } elseif ($checkIn) {
            $nights[] = $checkIn->toDateString();
        }

        $freeRooms = Room::where('room_type_id', $roomType->id)
            ->where('status', Status::ENABLE)
            ->whereNotIn('id', BookedRoom::where('room_type_id', $roomType->id)
                ->whereIn('booked_for', $nights)
                ->active()
                ->pluck('room_id'))
            ->limit($roomsNeeded)
            ->get();
        if ($freeRooms->count() < $roomsNeeded) {
            \Log::warning("Group 10: pending booking {$booking->booking_number} paid but room assignment raced; left pending for the vendor.");
            return false;
        }

        $farePerNight = $nights ? max(0, ((float) $booking->booking_daily_price - (float) $booking->total_discount) / count($nights) / $roomsNeeded) : 0;
        $rows = [];
        foreach ($freeRooms as $room) {
            foreach ($nights as $night) {
                $rows[] = [
                    'booking_id' => $booking->id,
                    'hotel_id' => $booking->hotel_id,
                    'room_type_id' => $roomType->id,
                    'room_id' => $room->id,
                    'room_number' => $room->room_number,
                    'booked_for' => $night,
                    'fare' => $farePerNight,
                    'discount' => 0,
                    'tax_charge' => 0,
                    'cancellation_fee' => $roomType->cancellation_fee,
                    'status' => Status::ROOM_ACTIVE,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::transaction(function () use ($booking, $rows) {
            BookedRoom::insert($rows);
            $booking->status = Status::BOOKING_ACTIVE;
            $booking->save();
            $booking->createActionHistory('web_booking_activated');
        });

        return true;
    }

    /**
     * The checkout session payload for a pending booking: the shape
     * checkoutData() and the checkout blade read. Built once here so
     * saveSelection() and resumePendingSelection() cannot drift apart.
     */
    public static function sessionPayload(Booking $booking, array $input, RoomType $roomType): array
    {
        return [
            'booking_id' => $booking->id,
            'booking_number' => $booking->booking_number,
            'booking_type' => $input['booking_type'],
            'room_type_id' => $roomType->id,
            'room_type_name' => $roomType->name,
            'rooms' => (int) $input['rooms'],
            'checkin_date' => $input['checkin_date'] ?? null,
            'checkout_date' => $input['checkout_date'] ?? null,
            'checkin_time' => $input['checkin_time'] ?? null,
            'checkout_time' => $input['checkout_time'] ?? null,
            'duration_months' => $input['duration_months'] ?? null,
            'price' => (float) $booking->total_amount,
            'tax_charge' => (float) $booking->tax_charge,
            'total_discount' => (float) $booking->total_discount,
        ];
    }

    /**
     * Finish a selection stashed by saveSelection() once the guest has
     * logged in or registered: create the pending booking under their
     * guest id and put the checkout session payload in place. Returns
     * the booking, or null when nothing was pending (or the selection
     * can no longer be honoured — rooms gone; the guest re-picks).
     * shortcut: a stale selection is dropped silently, the guest is not
     * told why; add a flash notice if guests report losing selections.
     */
    public static function resumePendingSelection(Guest $guest): ?Booking
    {
        $pending = session()->get('guest_pending_selection');
        if (!$pending) {
            return null;
        }
        session()->forget('guest_pending_selection');

        try {
            $roomType = RoomType::where('owner_id', getOwnerParentId())->findOrFail($pending['room_type_id']);
            $booking = static::createPendingBooking(
                $pending,
                [
                    'name' => $guest->name,
                    'email' => $guest->email,
                    'phone' => $guest->mobile,
                ],
                getOwnerParentId(),
                getCurrentHotelId(),
                $guest->id,
                null
            );
            session()->put('guest_booking_selection', static::sessionPayload($booking, $pending, $roomType));

            return $booking;
        } catch (\Throwable $e) {
            \Log::info('Guest pending booking could not be resumed: ' . $e->getMessage());

            return null;
        }
    }

    public function saveSelection(Request $request)
    {
        $request->validate([
            'booking_type' => 'required|in:daily,hourly,monthly',
            'room_type_id' => 'required|exists:room_types,id',
            'rooms' => 'required|integer|min:1',
            'checkin_date' => 'required_without:duration_months|date',
            'checkout_date' => 'required_if:booking_type,daily|date|after_or_equal:checkin_date',
            'checkin_time' => 'required_if:booking_type,hourly',
            'checkout_time' => 'required_if:booking_type,hourly',
            'duration_months' => 'required_if:booking_type,monthly|integer|min:1'
        ]);

        // Anonymous booking is not allowed: bookings.guest_id is NOT
        // NULL, so creating one here 500d. Stash the validated
        // selection and send the guest to log in / register; the
        // booking is created under their id right after login
        // (see resumePendingSelection). The fetch caller on the
        // booking page gets a 401 JSON instead of a redirect, because
        // fetch follows redirects and would hand it the login HTML.
        $guest = auth('guest')->user();
        if (!$guest) {
            $selection = $request->only(['booking_type', 'room_type_id', 'rooms', 'checkin_date', 'checkout_date', 'checkin_time', 'checkout_time', 'duration_months', 'total_adult', 'total_child']);
            session()->put('guest_pending_selection', $selection);

            if ($request->expectsJson() || $request->isJson()) {
                return response()->json([
                    'success' => false,
                    'login_required' => true,
                    'login_url' => route('vendor.guest.login'),
                ], 401);
            }

            return redirect()->route('vendor.guest.login');
        }

        $roomType = RoomType::currentOwner()->findOrFail($request->room_type_id);

        $user = auth('web')->user();
        $contact = [
            'name' => $guest->name ?? $user->fullname ?? 'Guest',
            'email' => $guest->email ?? $user->email ?? null,
            'phone' => $guest->mobile ?? $user->mobile ?? null,
        ];

        // One pending booking per session: re-selecting refreshes it
        // instead of littering a new pending row per click.
        $existing = null;
        $sessionBookingId = session()->get('guest_booking_selection.booking_id');
        if ($sessionBookingId) {
            $existing = Booking::where('id', $sessionBookingId)
                ->where('owner_id', getOwnerParentId())
                ->where('status', Status::BOOKING_PENDING)
                ->first();
        }

        $booking = static::createPendingBooking(
            $request->only(['booking_type', 'room_type_id', 'rooms', 'checkin_date', 'checkout_date', 'checkin_time', 'checkout_time', 'duration_months', 'total_adult', 'total_child']),
            $contact,
            getOwnerParentId(),
            getCurrentHotelId(),
            $guest?->id,
            $user?->id,
            $existing
        );

        session()->put('guest_booking_selection', static::sessionPayload($booking, $request->only(['booking_type', 'room_type_id', 'rooms', 'checkin_date', 'checkout_date', 'checkin_time', 'checkout_time', 'duration_months']), $roomType));

        return response()->json([
            'success' => true,
            'booking_id' => $booking->id,
            'booking_number' => $booking->booking_number,
            'total_amount' => (float) $booking->total_amount,
        ]);
    }

    public function checkoutData()
    {
        $data = session()->get('guest_booking_selection');
        if (!$data) {
            return response()->json(['success' => false], 404);
        }
        // The booking is the source of truth; the session only points
        // at it. If it was cancelled/activated elsewhere, the price
        // shown must come from the row, not stale session data.
        $booking = isset($data['booking_id']) ? Booking::find($data['booking_id']) : null;
        if ($booking) {
            $data['price'] = (float) $booking->total_amount;
            $data['tax_charge'] = (float) $booking->tax_charge;
            $data['total_discount'] = (float) $booking->total_discount;
            $data['booking_status'] = (int) $booking->status;
            $data['booking_number'] = $booking->booking_number;
        }
        return response()->json(['success' => true, 'data' => $data]);
    }

    /**
     * Group 10 (W35): the old md5(id.created_at) hash was a weak,
     * guessable token on a public route — anyone who knew a booking
     * number could fetch its invoice. The invoice now requires the
     * logged-in guest who owns the booking (guest_id match). The
     * {hash} route segment is dropped; see routes/web.php.
     */
    public function downloadInvoice($booking_number)
    {
        $guest = auth('guest')->user();
        if (!$guest) {
            abort(401, 'Please log in to download your invoice.');
        }

        $booking = Booking::where('booking_number', $booking_number)
            ->where('guest_id', $guest->id)
            ->with([
                'activeBookedRooms' => function ($query) {
                    $query->select('id', 'booking_id', 'room_id', 'fare', 'status', 'booked_for');
                },
                'activeBookedRooms.room:id,room_type_id,room_number',
                'activeBookedRooms.room.roomType:id,name',
                'usedExtraService.room',
                'usedExtraService.extraService',
                'user:id,firstname,lastname,username,email,mobile',
                'guest',
                'owner.hotelSetting:id,owner_id,name,hotel_address,image,gstin'
            ])->firstOrFail();

        $moduleSetting = \App\Models\OwnerBusinessSetting::where('owner_id', $booking->owner_id)->where('hotel_id', $booking->hotel_id)->where('module', 'hotel')->first();

        $data = ['booking' => $booking, 'moduleSetting' => $moduleSetting];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('partials.invoice', $data);

        return $pdf->download('Invoice-' . $booking->booking_number . '.pdf');
    }

    /**
     * Create a Razorpay order for a guest booking.
     *
     * Group 1 (FA-076): a gateway failure must fail loudly with an error.
     * The old code returned status true with a fabricated order id and
     * a test key on ANY exception, on a public unauthenticated route. That
     * fallback is deleted. No test-key defaults are used here: if the
     * Razorpay credentials are not configured, the call fails with 502.
     *
     * Group 10 (W34): the order is now BOUND to a real booking. The
     * client-supplied amount is no longer accepted — the amount is the
     * booking's due_amount, and the booking must be the one in the
     * caller's own session (or owned by the logged-in guest), so one
     * guest cannot mint an order against another guest's booking.
     */
    public function createRazorpayOrder(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|integer|exists:bookings,id',
        ]);

        $booking = Booking::findOrFail($request->booking_id);
        $sessionBookingId = session()->get('guest_booking_selection.booking_id');
        $guest = auth('guest')->user();
        $ownsBooking = $sessionBookingId && (int) $sessionBookingId === (int) $booking->id;
        $ownsBooking = $ownsBooking || ($guest && (int) $booking->guest_id === (int) $guest->id);
        if (!$ownsBooking) {
            return response()->json([
                'status' => false,
                'message' => 'This booking does not belong to your session.',
            ], 403);
        }
        if ($booking->status === Status::BOOKING_CANCELED) {
            return response()->json([
                'status' => false,
                'message' => 'This booking is cancelled.',
            ], 422);
        }
        $due = (float) $booking->due_amount;
        if ($due <= 0) {
            return response()->json([
                'status' => false,
                'message' => 'This booking is already paid in full.',
            ], 422);
        }

        $key = config('razorpay.key');
        $secret = config('razorpay.secret');
        if (!$key || !$secret) {
            return response()->json([
                'status' => false,
                'message' => 'Payment gateway is not configured.',
            ], 502);
        }

        try {
            $api = new \Razorpay\Api\Api($key, $secret);
            $vendor = \App\Models\Owner::find($booking->owner_id);
            $verify = app(\App\Services\RazorpayVerifyService::class);
            // Receipt MUST be "booking_{id}_..." and a Deposit MUST be
            // recorded (btc_wallet = order id): the public verify
            // endpoint (Gateway/BookingPaymentController) looks the
            // deposit up by order id and requires that receipt prefix.
            // The old "bk_{booking_number}" receipt matched no verify
            // path, so an order minted here could never be verified and
            // the payment could never settle.
            $splitResult = $verify->createOrderWithSplit([
                'receipt' => 'booking_' . $booking->id . '_' . time(),
                'amount' => intval(round($due * 100)),
                'currency' => 'INR',
                'notes' => [
                    'booking_id' => $booking->id,
                    'booking_number' => $booking->booking_number,
                ],
            ], $vendor, (float) $due, $booking->id, $api, \App\Services\RazorpayVerifyService::outletIdForBooking($booking));

            $order = $splitResult['order'];

            $deposit = new Deposit();
            $deposit->user_id = auth()->id() ?? ($booking->user_id ?? 0);
            $deposit->owner_id = $booking->owner_id;
            $deposit->booking_id = $booking->id;
            $deposit->method_code = 101;
            $deposit->method_currency = 'INR';
            $deposit->amount = $due;
            $deposit->charge = 0;
            $deposit->rate = 1;
            $deposit->final_amount = $due;
            $deposit->btc_wallet = $splitResult['order_id'];
            $deposit->trx = getTrx();
            $deposit->status = Status::PAYMENT_INITIATE;
            $deposit->save();

            return response()->json([
                'status' => true,
                'order_id' => $splitResult['order_id'],
                'amount' => is_array($order) ? ($order['amount'] ?? intval(round($due * 100))) : ($order->amount ?? intval(round($due * 100))),
                'key' => $key,
                'split_attached' => $splitResult['split_attached'],
                'fallback_triggered' => $splitResult['fallback_triggered'],
            ]);
        } catch (\Exception $e) {
            \Log::warning('Razorpay order creation failed: ' . $e->getMessage());
            // Phase 2: surface the blocked-vendor message (offer UPI)
            // instead of a generic failure.
            if ($e instanceof \App\Services\RazorpayVerifyException) {
                return response()->json([
                    'status' => false,
                    'message' => $e->getMessage(),
                ], 502);
            }
            return response()->json([
                'status' => false,
                'message' => 'Payment gateway failed. Please try again.',
            ], 502);
        }
    }
}
