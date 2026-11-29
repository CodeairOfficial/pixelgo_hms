<?php

namespace App\Http\Controllers\Api;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\BookingRequest;
use App\Models\BookingRequestDetail;
use App\Models\Owner;
use App\Models\OwnerNotification;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookingRequestController extends Controller
{
    public function history()
    {
        $bookingRequests = BookingRequest::initial()->where('user_id', auth()->id())->with('owner', 'owner.hotelSetting:id,owner_id,name,image', 'bookingRequestDetails', 'bookingRequestDetails.roomType:id,name')->get();

        $notify[] = 'Booking request history';

        return responseSuccess('booking_request_history', $notify, [
            'booking_requests' => $bookingRequests
        ]);
    }

    public function delete($id)
    {
        // Group 4 (FA-010/FA-024): scope by the authenticated user. The old
        // unscoped lookup let any authenticated user delete any other
        // user's pending booking request. A foreign id now 404s exactly
        // like a missing one (no existence leak).
        $bookingRequest = BookingRequest::initial()->where('id', $id)->where('user_id', auth()->id())->first();

        if (!$bookingRequest) {
            $notify[] = 'Booking request not found';
            return responseError('validation_error', $notify);
        }

        BookingRequestDetail::where('booking_request_id', $bookingRequest->id)->delete();
        $bookingRequest->delete();

        $notify[] = 'Booking request canceled successfully';
        return responseSuccess('booking_request_history', $notify);
    }

    public function sendRequest(Request $request)
    {
        $validator = $this->validation($request);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $duplicatedValueTypes = array_filter(array_count_values(array_column($request->room_types, 'type_id')), function ($value) {
            return $value > 1;
        });

        if (count($duplicatedValueTypes)) {
            $notify[] = 'Duplicate room type found';
            return responseError('validation_error', $notify);
        }

        $requestList   = [];
        $totalAmount   = 0;

        $user        = auth()->user();
        $owner       = Owner::with('hotelSetting')->find($request->owner_id);

        // Simplification round 1: ID check is deferred to check-in by
        // default. Only a hotel that turned on "Require ID Check Before
        // Booking" blocks the request until the guest's ID check is
        // approved (status 'approve'). Every other hotel proceeds.
        if ($owner?->hotelSetting?->kyc_required_for_booking) {
            // kyc_data is cast to object on the model but may arrive as
            // an array when freshly set; read both shapes.
            $kyc = $user->kyc_data;
            $kycStatus = is_array($kyc) ? ($kyc['status'] ?? null) : ($kyc->status ?? null);
            if ($kycStatus !== 'approve') {
                $notify[] = 'This hotel needs your ID checked before booking. Please complete the ID check first.';
                return responseError('validation_error', $notify);
            }
        }

        $checkIn     = Carbon::parse($request->check_in);
        $checkout    = Carbon::parse($request->checkout);
        $stayingDays = diffInDays($checkIn, $checkout);

        // BookedRoom rows are one per night, check-in..check-out-1, so the
        // check-out day is free (a same-day check-in/check-out still
        // occupies that one night).
        $rangeEnd = $checkout->copy()->subDay();
        if ($rangeEnd->lt($checkIn)) {
            $rangeEnd = $checkIn->copy();
        }

        // Group 9: corporate pricing only applies when the guest
        // books under a real contract — this owner's, active, and
        // covering the whole stay. Anything else is ignored, never
        // an error, so a bad corporate_id cannot break a booking.
        $corporateId = null;
        if ($request->filled('corporate_id')) {
            $corporateId = \App\Models\CorporateRate::where('id', $request->corporate_id)
                ->where('owner_id', $owner->id)
                ->where('is_active', true)
                ->whereDate('contract_start_date', '<=', $checkIn->toDateString())
                ->whereDate('contract_end_date', '>=', $checkout->toDateString())
                ->value('id');
        }

        $totalAdultCapacity = 0;
        $totalChildCapacity = 0;

        foreach ($request->room_types as $requestedType) {
            $roomType = RoomType::active()
                ->whereHas('owner', function ($owner) {
                    $owner->active()->whereDate('expire_at', '>=', now());
                })
                ->withCount(['rooms as total_rooms' => function ($q) {
                    $q->active();
                }])
                ->addSelect(['booked_rooms' => function ($subQuery) use ($checkIn, $rangeEnd) {
                    $subQuery->selectRaw('COUNT(DISTINCT room_id)')
                        ->from('booked_rooms')
                        ->join('rooms', 'booked_rooms.room_id', 'rooms.id')
                        ->where('rooms.status', Status::ENABLE)
                        ->where('booked_rooms.status', Status::ROOM_ACTIVE)
                        ->whereBetween('booked_for', [$checkIn, $rangeEnd])
                        ->whereColumn('booked_rooms.room_type_id', 'room_types.id');
                }])
                ->selectRaw('(SELECT total_rooms - booked_rooms) as available_rooms')
                ->having('available_rooms', '>=', $requestedType['total_room'])
                ->where('owner_id', $owner->id)
                ->where('id', $requestedType['type_id'])->first();

            if (!$roomType) {
                $notify[] = 'The requested room quantity exceeds the available rooms';
                return response()->json([
                    'remark' => 'validation_error',
                    'status' => 'error',
                    'message' => ['error' => $notify],
                ]);
            }

            // Group 5 inventory hold: rooms in still-pending booking
            // requests over the same nights are not available to a new
            // request. The hold lifts when the owner approves (the rooms
            // become real BookedRoom rows) or cancels the request.
            $heldRooms = (int) BookingRequestDetail::where('room_type_id', $roomType->id)
                ->whereHas('bookingRequest', function ($q) use ($owner, $checkIn, $rangeEnd) {
                    $q->where('status', Status::BOOKING_REQUEST_PENDING)
                        ->where('owner_id', $owner->id)
                        ->whereDate('check_in', '<', $rangeEnd->toDateString())
                        ->whereDate('check_out', '>', $checkIn->toDateString());
                })
                ->sum('number_of_rooms');
            if ($roomType->available_rooms - $heldRooms < $requestedType['total_room']) {
                $notify[] = 'The requested room quantity exceeds the available rooms';
                return response()->json([
                    'remark' => 'validation_error',
                    'status' => 'error',
                    'message' => ['error' => $notify],
                ]);
            }


            $totalRoom = $requestedType['total_room'];

            $totalAdultCapacity += $roomType->total_adult * $totalRoom;
            $totalChildCapacity += $roomType->total_child * $totalRoom;

            //discount calc
            $discount  = $roomType->discount * $totalRoom * $stayingDays;

            // ── Sprint 5.1 wiring (F1) — per-night PricingResolver ─────────
            // Walk each night of the stay; resolve the rate via the
            // polymorphic engine (Seasonal/Demand/Discount/Corporate +
            // Muhurat multiplier). The resolver itself respects the legacy
            // flat tax_percentage when no rules match — so vendors with
            // zero rules configured get identical totals to before.
            //
            // Plus the GST tier helper layered on top — when the vendor flips
            // gst_calculation_mode='gst_tiered', the per-night tax % switches
            // to 12 (<₹7,500) or 18 (≥₹7,500).
            $resolver       = app(\App\Services\PricingResolver::class);
            $flatPct        = (float) ($owner->hotelSetting->tax_percentage ?? 0);
            $totalFare      = 0.0;
            $totalTax       = 0.0;
            $daysInAdvance  = max(0, (int) now()->diffInDays($checkIn, false));

            // Reservation context for the resolver — used by demand /
            // length-of-stay / advance-booking rules. corporate_id is
            // the validated contract above (null when none applies).
            $context = [
                'booking_type'     => 'daily',
                'minimum_rooms'    => $totalRoom,
                'minimum_nights'   => $stayingDays,
                'days_in_advance'  => $daysInAdvance,
                'corporate_id'     => $corporateId,
            ];

            $nightlyFares = [];
            $nightlyTaxes = [];
            foreach (\Carbon\CarbonPeriod::create($checkIn, $checkout->copy()->subDay()) as $night) {
                // Group 9 (FA-336): per-night occupancy for this room
                // type — distinct rooms with a BookedRoom row that
                // night over all active rooms of the type. The demand
                // rules' occupancy bands finally have a number to match.
                $bookedTonight = \App\Models\BookedRoom::query()
                    ->join('rooms', 'booked_rooms.room_id', '=', 'rooms.id')
                    ->where('rooms.status', Status::ENABLE)
                    ->where('booked_rooms.status', Status::ROOM_ACTIVE)
                    ->whereDate('booked_rooms.booked_for', $night->toDateString())
                    ->where('booked_rooms.room_type_id', $roomType->id)
                    ->distinct('booked_rooms.room_id')
                    ->count('booked_rooms.room_id');
                $context['occupancy_pct'] = $roomType->total_rooms > 0
                    ? round($bookedTonight / $roomType->total_rooms * 100, 1)
                    : 0;
                $result = $resolver->resolveRate(
                    // Group 5: the base rate is the DISCOUNTED nightly rate.
                    // The old code read $roomType->discounted_fare, an
                    // attribute that does not exist, so the resolver priced
                    // every night at zero. The discount is applied here,
                    // in the base rate; the $discount stored on the detail
                    // row is the "you saved" figure (see
                    // BookingRequest::bookingFare()).
                    baseRate: (float) $roomType->discounted_daily_price,
                    pricableType: 'room_type',
                    pricableId: (int) $roomType->id,
                    ownerId: (int) $owner->id,
                    forDate: $night,
                    context: $context
                );
                $nightlyFare = $result->finalRate;
                $effectivePct = \App\Lib\TaxHelper::computeRoomGstRate($nightlyFare, $flatPct);
                $nightlyTax  = $nightlyFare * $effectivePct / 100;

                $nightlyFares[$night->toDateString()] = $nightlyFare;
                $nightlyTaxes[$night->toDateString()] = $nightlyTax;

                $totalFare += $nightlyFare * $totalRoom;
                $totalTax  += $nightlyTax  * $totalRoom;
            }

            $subTotal  = $totalFare + $totalTax;
            $totalAmount += $subTotal;

            // Per-night breakdown intentionally NOT stored on the row —
            // booking_request_details has a fixed column set. The aggregate
            // tax_charge / total_amount are correct; pricing_logs (if
            // wired) is the audit trail.
            unset($nightlyFares, $nightlyTaxes);

            $requestList[] = [
                'booking_request_id' => 0,
                'room_type_id'       => $roomType->id,
                'number_of_rooms'    => $totalRoom,
                'unit_fare'          => $roomType->fare,
                'tax_charge'         => $totalTax,
                'discount'           => $discount,
                'total_amount'       => $subTotal,
                'created_at'         => now(),
                'updated_at'         => now()
            ];
        }

        if ($totalAdultCapacity < $request->total_adult || $totalChildCapacity < $request->total_child) {

            $notify[] = 'The total number of adults or children exceeds the capacity limit';

            return responseError('validation_error', $notify);
        }

        $contactInfo = [
            'name' => $request->contact_name,
            'phone' => $request->contact_number
        ];

        $bookingRequest               = new BookingRequest();
        $bookingRequest->owner_id     = $owner->id;
        $bookingRequest->user_id      = $user->id;
        $bookingRequest->total_adult  = $request->total_adult;
        $bookingRequest->total_child  = $request->total_child;
        $bookingRequest->check_in     = $checkIn->format('Y-m-d');
        $bookingRequest->check_out    = $checkout->format('Y-m-d');
        $bookingRequest->total_amount = $totalAmount;
        $bookingRequest->contact_info = $contactInfo;
        $bookingRequest->save();

        $requestId = $bookingRequest->id;
        array_walk($requestList, function (&$item) use ($requestId) {
            $item['booking_request_id'] = $requestId;
        });

        BookingRequestDetail::insert($requestList);

        $ownerNotification = new OwnerNotification();
        $ownerNotification->owner_id = $owner->id;
        $ownerNotification->user_id  = $user->id;
        $ownerNotification->title = 'Booking request send by ' . $user->fullname;
        $ownerNotification->click_url = urlPath('owner.request.booking.approve', $bookingRequest->id);
        $ownerNotification->save();

        try {
            $notificationService = new \App\Services\NotificationService();
            $notificationService->notifyManagement(
                $owner->id,
                'New Booking Request Received',
                "A new booking request has been submitted by {$user->fullname} for room(s) checkout: " . showDateTime($bookingRequest->check_out, 'd M, Y')
            );
        } catch (\Exception $e) {
            \Log::error("Booking Request Push Notification Error: " . $e->getMessage());
        }

        $notify[] = 'Booking request send successfully';
        return responseSuccess('booking_request', $notify);
    }

    private function validation($request)
    {
        $activeOwnerIDs = Owner::active()->whereHas('hotelSetting')->whereHas('roomTypes', function ($query) {
            $query->where('status', Status::ROOM_TYPE_ACTIVE)->whereDate('owners.expire_at', '>=', now());
        })->pluck('id')->toArray();

        $roomTypeIDs = RoomType::active()->where('owner_id', $request->owner_id)->pluck('id')->toArray();

        $rules = [
            'check_in'                => 'required|date_format:Y-m-d|after_or_equal:today',
            'checkout'                => 'required|date_format:Y-m-d|after_or_equal:check_in',
            'owner_id'                => 'required|in:' . implode(',', $activeOwnerIDs),
            'room_types'              => 'required|array',
            'room_types.*.type_id'    => 'required|in:' . implode(',', $roomTypeIDs),
            'room_types.*.total_room' => 'required|integer|gt:0',
            'total_adult'             => 'required|integer|gt:0',
            'total_child'             => 'required|integer|gte:0',
            'contact_name'            => 'required|string',
            'contact_number'          => 'required',
            'corporate_id'            => 'nullable|integer|exists:corporate_rates,id',
        ];

        $messages = [
            'owner_id.required'                  => 'The owner field is required',
            'owner_id.in'                        => 'Invalid owner selected',
            'owner_id.gt'                        => 'The owner field must be greater than zero',
            'room_types.*.type_id.required'      => 'The room is required',
            'room_types.*.type_id.in'            => 'Room selection is invalid',
            'room_types.*.type_id.gt'            => 'Room must be greater than zero',
            'room_types.*.total_room.required'   => 'A number of rooms is required',
            'room_types.*.total_room.integer'    => 'The number of rooms selected is invalid',
            'room_types.*.total_room.gt'         => 'The number of rooms should be greater than zero',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        return $validator;
    }
}
