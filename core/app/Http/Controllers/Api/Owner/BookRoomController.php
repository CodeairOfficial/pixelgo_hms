<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookedRoom;
use App\Models\Guest;
use App\Models\GuestBlacklist;
use App\Models\Owner;
use App\Models\PaymentSystem;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class BookRoomController extends Controller
{
    public function room()
        {
            if (!auth()->user()) {
                return redirect()->route('owner.login');
            }
            session()->forget('booking_info');
            
            $roomTypes = [];
            $paymentSystems = [];
            if ($owner = auth()->user()) {
                $roomTypes = RoomType::currentOwner()->active()->get(['id', 'name']);
                $paymentSystems = PaymentSystem::currentOwner()->active()->get();
            }
            $registered = User::active()->get(['id','firstname','lastname','email','mobile']);
            $registered->each(function($u){
                $u->name = $u->fullname;
            });
            $walkins = Guest::select('id','name','email','mobile')->get();
            $guests = $registered->map(function($u){
                $u->type = 'user';
                return $u;
            })->merge($walkins->map(function($g){
                $g->type = 'guest';
                return $g;
            }));
            $taxCharge = optional(optional(auth()->user())->hotelSetting)->tax_percentage ?? 0;
            $general = gs();
            return responseSuccess('success', ['Data fetched successfully'], ['roomTypes' => $roomTypes, 'paymentSystems' => $paymentSystems, 'guests' => $guests, 'taxCharge' => $taxCharge, 'general' => $general]);
        }

    public function availableRooms(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'room_type' => 'required|exists:room_types,id',
                'checkin_date' => 'required|date_format:m/d/Y|after_or_equal:today',
                'checkout_date' => 'required|date_format:m/d/Y|after_or_equal:checkin_date',
            ]);

            if ($validator->fails()) {
                return responseError('validation_error', $validator->errors()->all());
            }

            $checkIn = Carbon::createFromFormat('m/d/Y', $request->checkin_date)->startOfDay();
            $checkOut = Carbon::createFromFormat('m/d/Y', $request->checkout_date)->subDay()->endOfDay();

            $bookedRoomIds = BookedRoom::where('room_type_id', $request->room_type)
                ->whereBetween('booked_for', [$checkIn->toDateString(), $checkOut->toDateString()])
                ->where('status', Status::ROOM_ACTIVE)
                ->pluck('room_id')
                ->toArray();

            $rooms = Room::currentOwner()
                ->active()
                ->where('room_type_id', $request->room_type)
                ->whereNotIn('id', $bookedRoomIds)
                ->orderBy('room_number')
                ->get(['id', 'room_number']);

            return responseSuccess('success', ['Data fetched successfully'], ['rooms' => $rooms]);
        }

    function searchRoom(Request $request)
        {
            // 1️⃣ Log incoming request
            \Log::info('SearchRoom called with parameters:', $request->all());


            if ($request->has('monthly_start_date') && $request->has('duration_months')) {
                return $this->searchMonthlyBooking($request);
            }

            if ($request->has('booking_type') && $request->booking_type === 'hourly') {
                return $this->handleHourlyBooking($request);
            }
            

            // Reset session if needed
            if ($request->is_reset == 1) {
                session()->forget('booking_info');
                \Log::info('Booking info session reset');
            }

            $bookingInfo = session()->get('booking_info') ?? collect([]);
            \Log::info('Current booking_info session:', $bookingInfo->toArray());

            // 2️⃣ Handle daily booking
            if ($request->has('date')) {

                // Parse date range
                $date = preg_split('/\s*-\s*/', $request->date);
                $request->merge([
                    'checkin_date' => trim($date[0]),
                    'checkout_date' => trim($date[1]),
                ]);
                \Log::info('Parsed check-in/check-out dates:', [
                    'checkin_date' => $request->checkin_date,
                    'checkout_date' => $request->checkout_date
                ]);

                // Validation
                $validator = Validator::make($request->all(), [
                    'room_type' => 'required|exists:room_types,id',
                    'checkin_date' => 'required|date_format:m/d/Y|after_or_equal:today',
                    'checkout_date' => 'required|date_format:m/d/Y|after_or_equal:checkin_date',
                    'rooms' => 'required|integer|gt:0',
                    'is_reset' => 'required|in:0,1',
                    'booking_type' => 'nullable|string'
                ]);
                if ($validator->fails()) {
                    \Log::error('Daily booking validation failed:', $validator->errors()->all());
                    return response()->json([
                        'status' => false,
                        'error' => $validator->errors()->all()
                    ]);
                }

                // Session date check
                $firstInfo = $bookingInfo->first();
                if ($firstInfo) {
                    \Log::info('Existing session firstInfo:', $firstInfo);
                    if ($firstInfo['check_in'] != $request->checkin_date || $firstInfo['check_out'] != $request->checkout_date) {
                        \Log::warning('Check-in/out mismatch with session');
                        // Commented temporarily for debugging
                        // return response()->json([
                        //     'status' => false,
                        //     'error' => 'Check-In and checkout date should be same'
                        // ]);
                    }
                }
            }


            // 4️⃣ Check duplicate room type
            if ($request->is_reset == 0 && $bookingInfo->firstWhere('room_type', $request->room_type) != null) {
                \Log::warning('Room type already exists in session');
                return response()->json([
                    'status' => false,
                    'error' => 'Room Type already exist in the list'
                ]);
            }

            // 5️⃣ Call getRooms
            $response = $this->getRooms($request);
            $responseData = $response->getData();
            \Log::info('getRooms response:', (array)$responseData);

            if (!$responseData->status) {
                \Log::error('getRooms returned error:', (array)$responseData);
                return response()->json([
                    'status' => false,
                    'error' => $responseData->error
                ], $response->getStatusCode());
            }

            // 6️⃣ Store booking info in session
            if ($request->has('date') || $request->has('monthly_start_date')) {
                $data = [
                    'check_in' => $request->checkin_date,
                    'check_out' => $request->checkout_date,
                    'room_type' => $request->room_type,
                    'number_of_rooms' => $request->rooms
                ];
                if ($request->has('duration_months')) {
                    $data['booking_type'] = 'monthly';
                    $data['duration_months'] = $request->duration_months;
                }
            } else {
                $data = [
                    'check_in' => $request->checkin_time,
                    'check_out' => $request->checkout_time,
                    'checkin_date' => $request->checkin_date,
                    'checkout_date' => $request->checkout_date,
                    'room_type' => $request->room_type,
                    'number_of_rooms' => $request->rooms,
                    'booking_type' => 'hourly'
                ];
            }

            $bookingInfo->put($request->room_type, $data);
            session()->put('booking_info', $bookingInfo);
            \Log::info('Updated booking_info session:', $bookingInfo->toArray());

            // 7️⃣ Final response
            return response()->json([
                'status' => true,
                'html' => $responseData->html,
                'check_in' => $request->checkin_date ?? $request->checkin_time,
                'check_out' => $request->checkout_date ?? $request->checkout_time,
            ]);
        }

    private function handleHourlyBooking(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'room_type' => 'required|exists:room_types,id',
                'time' => 'required|string',
                'rooms' => 'required|integer|gt:0',
                'is_reset' => 'required|in:0,1',
                'booking_type' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'error' => $validator->errors()->all()
                ]);
            }

            $time = explode('-', $request->time);

            $request->merge([
                'checkin_datetime'  => trim(@$time[0]),
                'checkout_datetime' => trim(@$time[1]),
            ]);

            $validator = Validator::make($request->all(), [
                'checkin_datetime'  => 'required|date_format:m/d/Y H:i|after_or_equal:now',
                'checkout_datetime' => 'required|date_format:m/d/Y H:i|after:checkin_datetime',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'error' => $validator->errors()->all()
                ]);
            }

            $checkinDateTime = \Carbon\Carbon::createFromFormat('m/d/Y H:i', $request->checkin_datetime);
            $checkoutDateTime = \Carbon\Carbon::createFromFormat('m/d/Y H:i', $request->checkout_datetime);
            
            $request->merge([
                'checkin_date' => $checkinDateTime->format('m/d/Y'),
                'checkout_date' => $checkoutDateTime->format('m/d/Y'),
                'checkin_time' => $checkinDateTime->format('H:i'),
                'checkout_time' => $checkoutDateTime->format('H:i'),
            ]);

            // Get room availability
            $response = $this->getRoomsHourly($request);
            $responseData = $response->getData();

            if (!$responseData->status) {
                return response()->json([
                    'status' => false,
                    'error' => $responseData->error
                ], $response->getStatusCode());
            }

            // Update booking session
            $bookingInfo = session()->get('booking_info') ?? collect([]);
            $firstInfo = $bookingInfo->first();

            if ($firstInfo && (
                $firstInfo['check_in'] != $request->checkin_time || 
                $firstInfo['check_out'] != $request->checkout_time ||
                (isset($firstInfo['checkin_date']) && $firstInfo['checkin_date'] != $request->checkin_date)
            )) {
                return response()->json([
                    'status' => false,
                    'error' => 'Check-In and checkout time should be same for all room types'
                ]);
            }

            if ($request->is_reset == 0 && $bookingInfo->firstWhere('room_type', $request->room_type) != null) {
                return response()->json([
                    'status' => false,
                    'error' => 'Room Type already exists in the list'
                ]);
            }

            $data = [
                'check_in' => $request->checkin_time,
                'check_out' => $request->checkout_time,
                'checkin_date' => $request->checkin_date,
                'checkout_date' => $request->checkout_date,
                'room_type' => $request->room_type,
                'number_of_rooms' => $request->rooms,
                'booking_type' => 'hourly'
            ];

            $bookingInfo->put($request->room_type, $data);
            session()->put('booking_info', $bookingInfo);

            return response()->json([
                'status' => true,
                'html' => $responseData->html,
                'check_in' => $request->checkin_time,
                'check_out' => $request->checkout_time,
            ]);
        }

    private function searchMonthlyBooking(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'room_type' => 'required|exists:room_types,id',
                'monthly_start_date' => 'required|date_format:m/d/Y|after_or_equal:today',
                'duration_months' => 'required|integer|min:1|max:12',
                'rooms' => 'required|integer|gt:0',
                'is_reset' => 'required|in:0,1',
                'booking_type' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'error' => $validator->errors()->all()
                ]);
            }

            $startDate = Carbon::createFromFormat('m/d/Y', $request->monthly_start_date);
            $endDate = $startDate->copy()->addMonths((int) $request->duration_months);

            $request->merge([
                'checkin_date' => $request->monthly_start_date,
                'checkout_date' => $endDate->format('m/d/Y'),
                'booking_type' => 'monthly',
                'duration_months' => $request->duration_months
            ]);

            // After merging, call getMonthlyRooms() to get available rooms
            $response = $this->getMonthlyRooms($request);
            $responseData = $response->getData();

            if (!$responseData->status) {
                return response()->json([
                    'status' => false,
                    'error' => $responseData->error
                ], $response->getStatusCode());
            }

            // Prepare session data for monthly booking
            $bookingInfo = session()->get('booking_info') ?? collect([]);

            $firstInfo = $bookingInfo->first();
            if ($firstInfo && ($firstInfo['check_in'] != $request->checkin_date || $firstInfo['check_out'] != $request->checkout_date)) {
                return response()->json([
                    'status' => false,
                    'error' => 'Check-In and checkout date should be same'
                ]);
            }

            if ($request->is_reset == 0 && $bookingInfo->firstWhere('room_type', $request->room_type) != null) {
                return response()->json([
                    'status' => false,
                    'error' => 'Room Type already exists in the list'
                ]);
            }

            $data = [
                'check_in' => $request->checkin_date,
                'check_out' => $request->checkout_date,
                'room_type' => $request->room_type,
                'number_of_rooms' => $request->rooms,
                'booking_type' => 'monthly'
            ];

            $bookingInfo->put($request->room_type, $data);
            session()->put('booking_info', $bookingInfo);

            return response()->json([
                'status' => true,
                'html' => $responseData->html,
                'check_in' => $request->checkin_date,
                'check_out' => $request->checkout_date,
            ]);
        }


public function book(Request $request)
{
    // 🔹 Hardcode Indian timezone
    date_default_timezone_set('Asia/Kolkata');
    $indianTimezone = new \Carbon\CarbonTimeZone('Asia/Kolkata');

    if (!auth()->user()) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
    \Log::info('BookRoomController@book called', $request->all());

    $paymentSystems = [];
    if (auth()->user()) {
        $paymentSystems = PaymentSystem::currentOwner()->active()->pluck('id')->toArray();
    }

    $validator = Validator::make($request->all(), [
        'guest_type'      => 'required|in:1,2',
        'name'            => 'nullable|required_if:guest_type,1',
        'email'           => 'nullable|email|required_if:guest_type,1',
        'mobile'          => 'nullable|required_if:guest_type,1|regex:/^([0-9]*)$/',
        'address'         => 'nullable|required_if:guest_type,1|string',
        'room'            => 'required|array',
        'paid_amount'     => 'nullable|numeric|gte:0',
        'total_adult'     => 'required|integer|gt:0',
        'total_child'     => 'nullable|integer|gte:0',
        'payment_system_id'  => 'nullable|in:' . implode(',', $paymentSystems),
        'booking_type'    => 'nullable|in:daily,hourly,monthly',
        'duration_months' => 'nullable|required_if:booking_type,monthly|integer|min:1|max:12',
        'checkin_time'    => 'nullable|required_if:booking_type,hourly',
        'checkout_time'   => 'nullable|required_if:booking_type,hourly',
        
        // ID Proof Optional
        'id_proof_type'   => 'nullable|in:passport,driving_license,national_id,voter_id,other',
        'id_proof_number' => 'nullable|string|min:3|max:50',
        'id_proof_front'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'id_proof_back'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ], [
        // Custom error messages
        'id_proof_front.image' => 'Front ID proof must be a valid image file.',
        'id_proof_back.image' => 'Back ID proof must be a valid image file.',
        'id_proof_front.max' => 'Front ID proof image size must not exceed 2MB.',
        'id_proof_back.max' => 'Back ID proof image size must not exceed 2MB.',
        'name.required_if' => 'Name is required for walk-in guests.',
        'email.required_if' => 'Email is required for walk-in guests.',
        'mobile.required_if' => 'Mobile number is required for walk-in guests.',
        'address.required_if' => 'Address is required for walk-in guests.',
    ]);

    if ($validator->fails()) {
        \Log::error('BookRoomController@book validation failed', $validator->errors()->all());
        return response()->json(['error' => $validator->errors()->all()]);
    }

    // Custom validation for booking type compatibility with room types
    $bookingType = $request->booking_type ?? 'daily';
    $roomValidationErrors = $this->validateBookingTypeWithRooms($request->room, $bookingType);
    
    if (!empty($roomValidationErrors)) {
        return response()->json(['error' => $roomValidationErrors]);
    }

    $bookingNumber = getTrx();
    $guestId = 0;

    if ($request->guest_type == 2) {
        if ($request->filled('guest_id')) {
            $existingGuest = Guest::find($request->guest_id);
            if (!$existingGuest) {
                return response()->json(['error' => 'Selected guest not found']);
            }
            $guestId = $existingGuest->id;
            $user = null;
            $contactInfo = [
                'name' => $existingGuest->name,
                'phone' => $existingGuest->mobile
            ];
        } else {
            if (!$request->email) {
                return response()->json(['error' => 'Email field is required for registered guest']);
            }
            $user = User::where('email', $request->email)->first();
            if (!$user) {
                return response()->json(['error' => 'No registered guest found with this email']);
            }
            $contactInfo = [
                'name' => $user->fullname,
                'phone' => $user->mobile
            ];
        }
    } else {
        $validator = Validator::make($request->all(), [
            'name'      => 'required',
            'mobile'    => 'required|regex:/^([0-9]*)$/',
            'address'   => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->all()]);
        }

        $guestId = $this->insertGuestInfo($request, $bookingNumber);

        $contactInfo = [
            'name' => $request->name,
            'phone' => $request->mobile
        ];
    }

    $owner = auth()->user();
    $parentOwner = $owner ? $owner->load('hotelSetting') : null;

    // Phase 10 G3 (competitor row 1144): a blocked guest cannot be
    // booked. The contact is resolved above for every guest path
    // (walk-in request fields, existing guest record, registered user).
    $blockMobile = $contactInfo['phone'] ?? $request->mobile;
    $blockEmail = $request->email ?? ($existingGuest->email ?? ($user->email ?? null));
    if ($entry = GuestBlacklist::blockedFor($owner->id, $blockMobile, $blockEmail)) {
        return response()->json(['error' => ['This guest is blocked: ' . $entry->reason]], 422);
    }

    if ($owner && $owner->parent_id) {
        $parentOwner = Owner::where('id', $owner->parent_id)->with('hotelSetting')->first();
    }

    $bookedRoomData = [];
    $totalFare      = 0;
    $totalDiscount  = 0;
    $totalTax       = 0;
    $totalCgst      = 0;
    $totalSgst      = 0;
    $tax            = optional($parentOwner->hotelSetting)->tax_percentage ?? 0;

    $totalAdultCapacity = 0;
    $totalChildCapacity = 0;

    // Determine booking type
    $bookingType = $request->booking_type ?? 'daily';
    $isHourly = $bookingType === 'hourly';
    $isMonthly = $bookingType === 'monthly';
    
                // Variables for booking level duration tracking
    $durationHours = 0;
    $durationDays = 0;
    $durationMonths = 0;
    $checkInTime = null;
    $checkOutTime = null;

    foreach ($request->room as $roomString) {
        $data      = [];
        $parts     = explode('-', $roomString);
        $roomId    = $parts[0];
        $bookedFor = $parts[1];
        
                    // For hourly bookings, extract time information from room string
        $roomCheckinTime = null;
        $roomCheckoutTime = null;
        
        if ($isHourly) {
            if (count($parts) >= 4) {
                $roomCheckinTime = $parts[2];
                $roomCheckoutTime = $parts[3];
            } elseif ($request->has('checkin_time') && $request->has('checkout_time')) {
                $roomCheckinTime = $request->checkin_time;
                $roomCheckoutTime = $request->checkout_time;
            }
            
            // Store for booking level
            if (!$checkInTime) {
                $checkInTime = $roomCheckinTime;
                $checkOutTime = $roomCheckoutTime;
            }
        }

        $isBooked = BookedRoom::where('room_id', $roomId)->where('booked_for', $bookedFor)->exists();

        if ($isBooked) {
            return response()->json(['error' => 'Room has been booked']);
        }

        $room = Room::with('roomType')->find($roomId);
        $fare = 0;
        $discount = 0;
        $duration = 1;

if ($isMonthly) {
    $duration = $request->duration_months ?? 1;
    $durationMonths = $duration;

    $unitFare = getAmount($room->roomType->monthly_price);
    $discount = getAmount($room->roomType->monthly_discount ?? 0);

    $fare = ($unitFare - $discount) * $duration;

} elseif ($isHourly) {
    if ($roomCheckinTime && $roomCheckoutTime) {
        $checkinCarbon = Carbon::createFromFormat('H:i', $roomCheckinTime, $indianTimezone);
        $checkoutCarbon = Carbon::createFromFormat('H:i', $roomCheckoutTime, $indianTimezone);
        $duration = ceil(max(1, $checkinCarbon->diffInHours($checkoutCarbon)));
        $durationHours = ceil($duration);
    } else {
        $duration = 1;
        $durationHours = 1;
    }

    $unitFare = getAmount($room->roomType->hourly_price);
    $discount = getAmount($room->roomType->hourly_discount ?? 0);

    $fare = ($unitFare - $discount) * $duration;

} else {
    // Daily booking
    if ($request->has('checkin_date') && $request->has('checkout_date')) {
        $checkIn = Carbon::parse($request->checkin_date, $indianTimezone);
        $checkOut = Carbon::parse($request->checkout_date, $indianTimezone);
        $duration = max(1, $checkIn->diffInDays($checkOut));
        $durationDays = $duration;
    } else {
        $duration = 1;
        $durationDays = 1;
    }

    $unitFare = getAmount($room->roomType->daily_price);
    $discount = getAmount($room->roomType->discount ?? 0);

    $fare = ($unitFare - $discount) * $duration;
}

        // === Tax and totals ===
        $singleRoomTax = $fare * $tax / 100;
        // Intra-state B2C stay: 50/50 CGST/SGST (web BookRoom twin does
        // the same; this API twin recorded tax with a 0/0 split).
        $splits = \App\Lib\TaxHelper::computeGstSplit($fare, $tax, 'intra');
        $singleRoomCgst = $splits['cgst'];
        $singleRoomSgst = $splits['sgst'];

        $totalFare      += $unitFare * $duration;
        $totalDiscount  += $discount * $duration;
        $totalTax       += $singleRoomTax;
        $totalCgst      += $singleRoomCgst;
        $totalSgst      += $singleRoomSgst;

        $totalAdultCapacity += $room->roomType->total_adult;
        $totalChildCapacity += $room->roomType->total_child;

        $data['booking_id']       = 0;
        $data['room_type_id']     = $room->room_type_id;
        $data['room_id']          = $room->id;
        $data['room_number']      = $room->room_number;
        $data['booked_for']       = Carbon::parse($bookedFor, $indianTimezone)->format('Y-m-d');
        $data['fare']             = $fare;
        $data['discount']         = $discount;
        $data['tax_charge']       = $singleRoomTax;
        $data['cgst_amount']      = $singleRoomCgst;
        $data['sgst_amount']      = $singleRoomSgst;
        $data['igst_amount']      = 0;
        $data['cancellation_fee'] = $room->roomType->cancellation_fee;
        $data['status']           = Status::ROOM_ACTIVE;
        $data['created_at']       = Carbon::now($indianTimezone);
        $data['updated_at']       = Carbon::now($indianTimezone);
        
        $bookedRoomData[] = $data;
    }

    // Calculate FINAL total amount (this is what should be paid)
    $totalAmount = ceil($totalFare - $totalDiscount + $totalTax);

    if ($request->paid_amount && ($request->paid_amount - $totalAmount) > 1) {
    return response()->json(['error' => 'Paying amount cannot be greater than total amount']);
    }

    $requestedAdults = (int) ($request->total_adult ?? 0);
    $requestedChildren = (int) ($request->total_child ?? 0);

    if ($requestedAdults > $totalAdultCapacity || $requestedChildren > $totalChildCapacity) {
        return response()->json(['error' => 'The total number of adults and children exceeds the capacity limit']);
    }

                // Create booking record
    $booking                 = new Booking();
    $booking->owner_id       = $parentOwner->id;
    $booking->hotel_id       = getCurrentHotelId();
    $booking->booking_number = $bookingNumber;
    $booking->user_id        = @$user->id ?? 0;
    $booking->guest_id       = $guestId;
    $booking->contact_info   = $contactInfo;
    $booking->total_adult    = $request->total_adult ?? 0;
    $booking->total_child    = $request->total_child ?? 0;
    $booking->total_discount = $totalDiscount;
    $booking->tax_charge     = $totalTax;
    $booking->cgst_amount    = $totalCgst;
    $booking->sgst_amount    = $totalSgst;
    $booking->igst_amount    = 0;
                $booking->booking_daily_price = $totalFare; // Subtotal before tax/discount
    $booking->paid_amount    = $request->paid_amount ?? 0;
    $booking->status         = Status::BOOKING_ACTIVE;

    $booking->booking_type = $bookingType;
    $booking->duration_hours = $durationHours;
    $booking->duration_days = $durationDays;
    $booking->duration_months = $durationMonths;

                // Set check-in and check-out times for hourly bookings
    if ($isHourly && $checkInTime && $checkOutTime) {
        $booking->check_in_time = Carbon::createFromFormat('H:i', $checkInTime, $indianTimezone)->format('H:i');
        $booking->check_out_time = Carbon::createFromFormat('H:i', $checkOutTime, $indianTimezone)->format('H:i');
    }

    try {
        $booking->save();
    } catch (\Illuminate\Database\QueryException $qe) {
        if (str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
            $nextId = (int) DB::table('bookings')->max('id') + 1;
            $booking->id = $nextId > 0 ? $nextId : 1;
            $booking->save();
        } else {
            throw $qe;
        }
    }

    session()->forget('booking_info');

    $booking->createActionHistory('book_room');

                // Insert booked rooms
    foreach ($bookedRoomData as $key => $bookedRoom) {
        $bookedRoomData[$key]['booking_id'] = $booking->id;
        $bookedRoomData[$key]['hotel_id'] = getCurrentHotelId();
    }

    try {
        BookedRoom::insert($bookedRoomData);
    } catch (\Illuminate\Database\QueryException $qe) {
        if (str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
            $baseId = (int) DB::table('booked_rooms')->max('id');
            foreach ($bookedRoomData as $k => $row) {
                $bookedRoomData[$k]['id'] = ++$baseId;
                DB::table('booked_rooms')->insert($bookedRoomData[$k]);
            }
        } else {
            throw $qe;
        }
    }

                // Set check-in and check-out dates
    if (!$isHourly) {
        $checkIn  = BookedRoom::where('booking_id', $booking->id)->min('booked_for');
        $checkout = BookedRoom::where('booking_id', $booking->id)->max('booked_for');
        $booking->check_in = Carbon::parse($checkIn, $indianTimezone)->toDateString();
        if ($isMonthly) {
            $booking->check_out = Carbon::parse($checkIn, $indianTimezone)->addMonths((int)$durationMonths)->toDateString();
        } else {
            $booking->check_out = Carbon::parse($checkout, $indianTimezone)->addDay()->toDateString();
        }
    } else {
        $bookedRoom = BookedRoom::where('booking_id', $booking->id)->first();
        $booking->check_in = Carbon::parse($bookedRoom->booked_for, $indianTimezone)->toDateString();
        $booking->check_out = Carbon::parse($bookedRoom->booked_for, $indianTimezone)->toDateString();
    }

    $booking->save();

    // Send WhatsApp Notification
    try {
        $waService = new WhatsAppService();
        $msg = "Dear " . ($contactInfo['name'] ?? 'Guest') . ", your booking #{$booking->booking_number} at " . ($parentOwner->hotelSetting->name ?? 'our hotel') . " is confirmed. Check-in: {$booking->check_in}. Thank you!";
        $waService->sendTextMessage($contactInfo['phone'], $msg);
    } catch (\Exception $e) {
        \Log::error("Failed to send WhatsApp notification: " . $e->getMessage());
    }

    return response()->json([
        'success' => 'Room booked successfully',
        'booking_id' => $booking->id,
        'booking_number' => $booking->booking_number,
        'total_amount' => $totalAmount,
        'payment_method' => $request->payment_system ?? null,
    ]);
}

   private function insertGuestInfo($request, $bookingNumber)
{
    $guest = new Guest();
    $nextIdCandidate = (int) (\Illuminate\Support\Facades\DB::table('guests')->max('id') ?? 0) + 1;
    if ($nextIdCandidate > 0) {
        $guest->id = $nextIdCandidate;
    }
    $guest->name = $request->name;
    $guest->email = $request->email;
    $guest->mobile = $request->mobile;
    $guest->address = $request->address;

    if ($request->filled('id_proof_type')) {
        $guest->id_proof_type = $request->id_proof_type;
    }

    if ($request->filled('id_proof_number')) {
        $guest->id_proof_number = $request->id_proof_number;
    }

    $hotelId = getCurrentHotelId();
    
    // Hotel-specific folder structure
    $folder = "assets/images/guest_identity/{$bookingNumber}";

    if ($request->hasFile('id_proof_front')) {
        $frontFilename = $this->uploadOptimizedIdProof($request->file('id_proof_front'), $folder, 'front', $hotelId);
        $guest->id_proof_front_image = "core/public/assets/images/{$hotelId}/guest_identity/{$bookingNumber}/" . basename($frontFilename);
    }

    if ($request->hasFile('id_proof_back')) {
        $backFilename = $this->uploadOptimizedIdProof($request->file('id_proof_back'), $folder, 'back', $hotelId);
        $guest->id_proof_back_image = "core/public/assets/images/{$hotelId}/guest_identity/{$bookingNumber}/" . basename($backFilename);
    }

    if ($request->filled('id_proof_type') || $request->hasFile('id_proof_front') || $request->hasFile('id_proof_back')) {
        $guest->id_proof_scanned_at = now();
    }

    try {
        $guest->save();
    } catch (\Throwable $e) {
        try {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE `guests` MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT');
            $guest->save();
        } catch (\Throwable $e2) {
            $nextId = (int) (\Illuminate\Support\Facades\DB::table('guests')->max('id') ?? 0) + 1;
            $guest->id = $nextId;
            $guest->save();
        }
    }

    return $guest->id;
}


    /**
     * Upload optimized ID proof image with hotel-specific path
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folder
     * @param string $type
     * @param int $hotelId
     * @return string
     */
    private function uploadOptimizedIdProof($file, $folder, $type, $hotelId)
    {
        try {
            $fileManager = new \App\Services\OptimizedFileManager($file);
            
            // Set hotel ID for hotel-specific path structure
            $fileManager->setHotelId($hotelId);
            
            // Set optimization options for ID proof images
            $fileManager->setOptimizationOptions([
                'quality' => 85,
                'max_size' => 2097152, // 2MB
                'preserve_metadata' => true,
                'auto_format' => true
            ]);

            // Set the upload path and filename
            $fileManager->path = public_path($folder);
            $fileManager->filename = $type . '.' . $file->getClientOriginalExtension();

            // Upload the optimized image
            $filename = $fileManager->upload();
            
            // Return the relative path for database storage
            return $folder . '/' . $filename;
            
        } catch (\Exception $e) {
            Log::error('ID proof upload failed: ' . $e->getMessage());
            
            // Fallback to original upload method
            $fullPath = public_path($folder);
            if (!file_exists($fullPath)) {
                mkdir($fullPath, 0755, true);
            }
            
            $filename = $type . '.' . $file->getClientOriginalExtension();
            $file->move($fullPath, $filename);
            
            return $folder . '/' . $filename;
        }
    }


    public function updateRoomSessionData(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'room_type' => 'required|exists:room_types,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'error' => $validator->errors()->all()
                ]);
            }

            $bookingInfo = session()->get('booking_info');
            $bookingInfo->forget($request->room_type);
            session()->put('booking_info', $bookingInfo);

            return response()->json([
                'status' => true,
                'message' => 'Booking session data updated successfully'
            ]);
        }

    public function getMonthlyRooms(Request $request)
        {
            \Log::info('getMonthlyRooms called with parameters:', $request->all());

            // ✅ Validate input
            $validator = Validator::make($request->all(), [
                'room_type' => 'required|exists:room_types,id',
                'checkin_date' => 'required|date_format:m/d/Y|after_or_equal:today',
                'checkout_date' => 'required|date_format:m/d/Y|after:checkin_date',
                'duration_months' => 'required|integer|min:1|max:12',
                'rooms' => 'required|integer|gt:0',
            ]);

            if ($validator->fails()) {
                \Log::error('Monthly room validation failed:', $validator->errors()->all());
                return response()->json([
                    'status' => false,
                    'error' => $validator->errors()->all()
                ]);
            }

            // ✅ Compute date range for monthly booking
            $checkIn = Carbon::createFromFormat('m/d/Y', $request->checkin_date)->startOfDay();
            $checkOut = Carbon::createFromFormat('m/d/Y', $request->checkout_date)->endOfDay();

            \Log::info('Monthly booking period:', [
                'checkIn' => $checkIn,
                'checkOut' => $checkOut,
                'duration_months' => $request->duration_months
            ]);

            // ✅ Fetch room type and rooms
            $roomType = RoomType::with('rooms')->find($request->room_type);
            if (!$roomType) {
                \Log::error("RoomType not found for ID {$request->room_type}");
                return response()->json(['status' => false, 'error' => 'Room type not found']);
            }

            // ✅ Fetch already booked rooms overlapping with selected months
            $bookedRooms = BookedRoom::where('room_type_id', $roomType->id)
                ->where(function ($query) use ($checkIn, $checkOut) {
                    $query->whereBetween('booked_for', [$checkIn, $checkOut])
                        ->orWhere(function ($q) use ($checkIn, $checkOut) {
                            $q->where('check_in_time', '<=', $checkOut)
                            ->where('check_out_time', '>=', $checkIn);
                        });
                })
                ->where('status', Status::ROOM_ACTIVE)
                ->pluck('room_id')
                ->toArray();

            \Log::info('Booked room IDs found:', ['bookedRooms' => $bookedRooms]);

            // ✅ Fetch available rooms for this period
            $availableRooms = Room::where('room_type_id', $roomType->id)
                ->where('status', Status::ENABLE)
                ->whereNotIn('id', $bookedRooms)
                ->get();

            \Log::info('Available rooms found:', [
                'requested' => $request->rooms,
                'available_count' => $availableRooms->count(),
                'room_ids' => $availableRooms->pluck('id')->toArray()
            ]);

            if ($availableRooms->count() < $request->rooms) {
                return response()->json([
                    'status' => false,
                    'error' => 'Requested number of rooms not available for the selected months'
                ]);
            }

            // ✅ Log pricing for monthly
            foreach ($availableRooms as $room) {
                $unitFare = $roomType->monthly_price;
                \Log::info('Monthly Room Pricing:', [
                    'room_number' => $room->room_number,
                    'monthly_price' => $unitFare,
                    'duration_months' => $request->duration_months,
                    'total_estimated_fare' => $unitFare * $request->duration_months
                ]);
            }

            // ✅ If only availability is requested
            if ($request->get_available) {
                return response()->json([
                    'status' => true,
                    'available_rooms' => $availableRooms->count()
                ]);
            }

            // ✅ Render HTML partial
            $rooms = $availableRooms;
            $numberOfRooms = $request->rooms;

            return response()->json([
                'status' => true,
                'html' => view('partials.rooms', compact('checkIn', 'checkOut', 'rooms', 'numberOfRooms', 'roomType'))->render(),
            ]);
        }


    public function getRooms(Request $request)
        {
            \Log::info('getRooms called with parameters:', $request->all());

            // Dates are required: without them createFromFormat() throws
            // (was a 500 on a bare call). Invalid/missing input is a 422.
            $validator = Validator::make($request->all(), [
                'checkin_date' => 'required|date_format:m/d/Y',
                'checkout_date' => 'required|date_format:m/d/Y|after_or_equal:checkin_date',
                'room_type' => 'required|integer|exists:room_types,id',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'error' => $validator->errors()->all()
                ], 422);
            }

            $checkIn = Carbon::createFromFormat('m/d/Y', $request->checkin_date)->startOfDay();
            $checkOut = Carbon::createFromFormat('m/d/Y', $request->checkout_date)->endOfDay();
            \Log::info('Computed checkIn and checkOut:', [
                'checkIn' => $checkIn,
                'checkOut' => $checkOut
            ]);

            $roomType = RoomType::with('rooms')->find($request->room_type);
            if (!$roomType) {
                \Log::error("RoomType not found for ID {$request->room_type}");
                return response()->json(['status' => false, 'error' => 'Room type not found']);
            }
            \Log::info('Fetched roomType', $roomType->toArray());

            // 🔍 Fetch all booked rooms for this type and date range
            $bookedRooms = BookedRoom::where('room_type_id', $roomType->id)
                ->where(function ($q) use ($checkIn, $checkOut) {
                    $q->whereBetween('booked_for', [$checkIn, $checkOut])
                    ->orWhere(function ($query) use ($checkIn, $checkOut) {
                        $query->where('check_in_time', '<=', $checkOut)
                                ->where('check_out_time', '>=', $checkIn);
                    });
                })
                ->whereIn('status', [1]) // only active bookings
                ->pluck('room_id')
                ->toArray();

            \Log::info('Booked room_ids found:', ['bookedRooms' => $bookedRooms]);

            // 🔎 Fetch available rooms by excluding booked ones
            $availableRooms = Room::where('room_type_id', $roomType->id)
                ->where('status', 1)
                ->whereNotIn('id', $bookedRooms)
                ->get();

            \Log::info('Rooms fetched', [
                'requested' => $request->rooms,
                'available_count' => $availableRooms->count(),
                'room_ids' => $availableRooms->pluck('id')->toArray()
            ]);

            // ✅ Pricing and booking type logic
            $bookingType = $request->booking_type ?? 'daily';
            $isHourly = $bookingType === 'hourly';
            $isMonthly = $bookingType === 'monthly';
            \Log::info('Booking Type Debug', [
                'booking_type' => $bookingType,
                'is_hourly' => $isHourly,
                'is_monthly' => $isMonthly,
                'checkin_date' => $request->checkin_date,
                'checkout_date' => $request->checkout_date,
                'checkin_time' => $request->checkin_time ?? null,
                'checkout_time' => $request->checkout_time ?? null,
                'duration_months' => $request->duration_months ?? null,
            ]);

            foreach ($availableRooms as $room) {
                $unitFare = $roomType->daily_price;
                if ($isHourly) $unitFare = $roomType->hourly_price;
                if ($isMonthly) $unitFare = $roomType->monthly_price;

                \Log::info('Room Pricing Debug', [
                    'room_number' => $room->room_number,
                    'room_type_id' => $room->room_type_id,
                    'unit_fare' => (float) $unitFare,
                    'daily_price' => $roomType->daily_price,
                    'fare' => $roomType->fare,
                    'hourly_price' => $roomType->hourly_price,
                    'monthly_price' => $roomType->monthly_price,
                    'booking_type' => $bookingType,
                ]);
            }


            if ($request->get_available) {
                return response()->json([
                    'status' => true,
                    'available_rooms' => $availableRooms->count()
                ]);
            }
            $rooms = $availableRooms;
            $numberOfRooms = $request->rooms;
            return response()->json([
                    "status" => true,
                    'html' => view('partials.rooms', compact('checkIn', 'checkOut', 'rooms', 'numberOfRooms', 'roomType'))->render()
                ]);
        }

    public function getRoomsHourly(Request $request)
        {
            \Log::info('getRoomsHourly called with parameters:', $request->all());

            // ✅ Step 1: Validate request
            $validator = Validator::make($request->all(), [
                'room_type' => 'required|exists:room_types,id',
                'checkin_date' => 'required|date_format:m/d/Y',
                'checkout_date' => 'required|date_format:m/d/Y',
                'checkin_time' => 'required|date_format:H:i',
                'checkout_time' => 'required|date_format:H:i',
                'rooms' => 'required|integer|gt:0',
            ]);

            if ($validator->fails()) {
                \Log::error('getRoomsHourly validation failed', $validator->errors()->all());
                return response()->json([
                    'status' => false,
                    'error' => $validator->errors()->all()
                ]);
            }

            // ✅ Step 2: Parse datetimes
            $checkIn  = Carbon::createFromFormat('m/d/Y H:i', $request->checkin_date . ' ' . $request->checkin_time);
            $checkOut = Carbon::createFromFormat('m/d/Y H:i', $request->checkout_date . ' ' . $request->checkout_time);

            \Log::info('Computed checkIn and checkOut:', [
                'checkIn' => $checkIn,
                'checkOut' => $checkOut
            ]);

            // ✅ Step 3: Fetch RoomType
            $roomType = RoomType::with('rooms')->find($request->room_type);
            if (!$roomType) {
                \Log::error("RoomType not found for ID {$request->room_type}");
                return response()->json(['status' => false, 'error' => 'Room type not found']);
            }

            // ✅ Step 4: Get all booked rooms in the overlapping datetime range
            $bookedRooms = BookedRoom::where('room_type_id', $roomType->id)
                ->where(function ($q) use ($checkIn, $checkOut) {
                    $q->whereBetween('booked_for', [$checkIn->toDateString(), $checkOut->toDateString()])
                    ->orWhere(function ($query) use ($checkIn, $checkOut) {
                        $query->where('check_in_time', '<=', $checkOut)
                                ->where('check_out_time', '>=', $checkIn);
                    });
                })
                ->where('status', 1)
                ->pluck('room_id')
                ->toArray();

            \Log::info('Booked room_ids found:', ['bookedRooms' => $bookedRooms]);

            // ✅ Step 5: Get available rooms
            $availableRooms = Room::where('room_type_id', $roomType->id)
                ->where('status', 1)
                ->whereNotIn('id', $bookedRooms)
                ->get();

            \Log::info('Available rooms fetched', [
                'requested' => $request->rooms,
                'available_count' => $availableRooms->count(),
                'room_ids' => $availableRooms->pluck('id')->toArray()
            ]);

            // ✅ Step 6: Room pricing (specific for hourly)
            foreach ($availableRooms as $room) {
                \Log::info('Hourly Room Pricing Debug', [
                    'room_number' => $room->room_number,
                    'hourly_price' => $roomType->hourly_price,
                ]);
            }

            // ✅ Step 7: If only count needed
            if ($request->get_available) {
                return response()->json([
                    'status' => true,
                    'available_rooms' => $availableRooms->count()
                ]);
            }

            // ✅ Step 8: Render HTML view for frontend
            $rooms = $availableRooms;
            $numberOfRooms = $request->rooms;

            return response()->json([
                'status' => true,
                'html' => view('partials.rooms', compact('checkIn', 'checkOut', 'rooms', 'numberOfRooms', 'roomType'))->render()
            ]);
        }

    /**
     * Validate booking type compatibility with selected room types
     */
    private function validateBookingTypeWithRooms($rooms, $bookingType)
    {
        $errors = [];
        
        foreach ($rooms as $roomString) {
            $parts = explode('-', $roomString);
            $roomId = $parts[0];
            
            $room = Room::with('roomType')->find($roomId);
            
            if (!$room) {
                $errors[] = "Room with ID {$roomId} not found.";
                continue;
            }
            
            $roomType = $room->roomType;
            
            // Check if the booking type is supported by the room type
            switch ($bookingType) {
                case 'hourly':
                    if (!$roomType->hourly_price || $roomType->hourly_price <= 0) {
                        $errors[] = "Room {$room->room_number} ({$roomType->name}) does not support hourly booking.";
                    }
                    break;
                    
                case 'monthly':
                    if (!$roomType->monthly_price || $roomType->monthly_price <= 0) {
                        $errors[] = "Room {$room->room_number} ({$roomType->name}) does not support monthly booking.";
                    }
                    break;
                    
                case 'daily':
                default:
                    if (!$roomType->daily_price || $roomType->daily_price <= 0) {
                        $errors[] = "Room {$room->room_number} ({$roomType->name}) does not support daily booking.";
                    }
                    break;
            }
        }
        
        return $errors;
    }

}
