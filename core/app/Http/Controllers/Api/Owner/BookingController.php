<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Constants\Status;
use App\Models\Booking;
use App\Models\BookedRoom;
use App\Models\Guest;
use App\Models\Owner;
use App\Models\PaymentSystem;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    /**
     * List bookings (paginated)
     */
    public function index(Request $request)
    {
        $query = Booking::currentOwner();

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_number', $search)
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('username', 'like', "%$search%")
                            ->orWhere('email', 'like', "%$search%");
                    })
                    ->orWhereHas('guest', function ($g) use ($search) {
                        $g->where('name', 'like', "%$search%")
                            ->orWhere('email', 'like', "%$search%");
                    });
            });
        }

        $bookings = $query->with('bookedRooms.room', 'user', 'guest')
            ->latest()
            ->paginate(20);

        return responseSuccess('bookings_data', ['Bookings fetched successfully'], [
            'data' => $bookings->items(),
            'meta' => [
                'current_page' => $bookings->currentPage(),
                'last_page' => $bookings->lastPage(),
                'total' => $bookings->total(),
            ]
        ]);
    }

    /**
     * Store a new booking (mirrors BookRoomController@book)
     */
    public function store(Request $request)
    {
        if (!authOwner()) {
            return responseError('unauthorized', ['Unauthorized'], 401);
        }

        $owner = authOwner();
        $parentOwner = $owner ? $owner->load('hotelSetting') : null;
        if ($owner && $owner->parent_id) {
            $parentOwner = \App\Models\Owner::where('id', $owner->parent_id)->with('hotelSetting')->first();
        }
        
        $timezone = optional($parentOwner->hotelSetting)->timezone ?? 'UTC';
        date_default_timezone_set($timezone);
        $hotelTimezone = new \Carbon\CarbonTimeZone($timezone);

        Log::info('API BookingController@store called', $request->all());

        $paymentSystems = PaymentSystem::currentOwner()->active()->pluck('id')->toArray();

        $validator = Validator::make($request->all(), [
            'guest_type'        => 'required|in:1,2',
            'name'              => 'nullable|required_if:guest_type,1',
            'email'             => 'nullable|email|required_if:guest_type,1',
            'mobile'            => 'nullable|required_if:guest_type,1|regex:/^([0-9]*)$/',
            'address'           => 'nullable|required_if:guest_type,1|string',
            'room_ids'          => 'required|array|min:1',
            'room_ids.*'        => 'required|integer|exists:rooms,id',
            'paid_amount'       => 'nullable|numeric|gte:0',
            'total_adult'       => 'required|integer|gt:0',
            'total_child'       => 'nullable|integer|gte:0',
            'payment_system_id' => 'nullable|in:' . implode(',', $paymentSystems),
            'booking_type'      => 'nullable|in:daily,hourly,monthly',
            'check_in'          => 'required|date',
            'check_out'         => 'required|date|after_or_equal:check_in',
            'id_proof_type'     => 'nullable|in:passport,driving_license,national_id,voter_id,other',
            'id_proof_number'   => 'nullable|string|min:3|max:50',
            'id_proof_front'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'id_proof_back'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all(), 422);
        }

        $bookingType = $request->booking_type ?? 'daily';
        $isHourly = $bookingType === 'hourly';
        $isMonthly = $bookingType === 'monthly';
        $bookingNumber = getTrx();
        $guestId = 0;
        $user = null;
        $contactInfo = [];

        // Handle guest
        if ($request->guest_type == 2) {
            if ($request->filled('guest_id')) {
                $existingGuest = Guest::find($request->guest_id);
                if (!$existingGuest) {
                    return responseError('not_found', ['Selected guest not found'], 404);
                }
                $guestId = $existingGuest->id;
                $contactInfo = ['name' => $existingGuest->name, 'phone' => $existingGuest->mobile];
            } else {
                if (!$request->email) {
                    return responseError('validation_error', ['Email required for registered guest'], 422);
                }
                $user = User::where('email', $request->email)->first();
                if (!$user) {
                    return responseError('not_found', ['No registered guest found with this email'], 404);
                }
                $contactInfo = ['name' => $user->fullname, 'phone' => $user->mobile];
            }
        } else {
            // Walk-in guest
            $guest = new Guest();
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
            $folder = "assets/images/guest_identity/{$bookingNumber}";

            if ($request->hasFile('id_proof_front')) {
                $file = $request->file('id_proof_front');
                $fullPath = public_path($folder);
                if (!file_exists($fullPath)) mkdir($fullPath, 0755, true);
                $filename = 'front.' . $file->getClientOriginalExtension();
                $file->move($fullPath, $filename);
                $guest->id_proof_front_image = $folder . '/' . $filename;
            }

            if ($request->hasFile('id_proof_back')) {
                $file = $request->file('id_proof_back');
                $fullPath = public_path($folder);
                if (!file_exists($fullPath)) mkdir($fullPath, 0755, true);
                $filename = 'back.' . $file->getClientOriginalExtension();
                $file->move($fullPath, $filename);
                $guest->id_proof_back_image = $folder . '/' . $filename;
            }

            if ($request->filled('id_proof_type') || $request->hasFile('id_proof_front') || $request->hasFile('id_proof_back')) {
                $guest->id_proof_scanned_at = now();
            }

            try {
                $guest->save();
            } catch (\Throwable $e) {
                $nextId = (int)(DB::table('guests')->max('id') ?? 0) + 1;
                $guest->id = $nextId;
                $guest->save();
            }

            $guestId = $guest->id;
            $contactInfo = ['name' => $request->name, 'phone' => $request->mobile];
        }

        $checkIn = Carbon::parse($request->check_in, $hotelTimezone);
        $checkOut = Carbon::parse($request->check_out, $hotelTimezone);

        $bookedRoomData = [];
        $totalFare = 0;
        $totalDiscount = 0;
        $totalTax = 0;
        $tax = optional($parentOwner->hotelSetting)->tax_percentage ?? 0;
        $totalAdultCapacity = 0;
        $totalChildCapacity = 0;
        $durationHours = 0;
        $durationDays = 0;
        $durationMonths = 0;

        // Calculate duration
        if ($isMonthly) {
            $durationMonths = $request->duration_months ?? max(1, $checkIn->diffInMonths($checkOut));
        } elseif ($isHourly) {
            $durationHours = max(1, $checkIn->diffInHours($checkOut));
        } else {
            $durationDays = max(1, $checkIn->diffInDays($checkOut));
        }

        // Generate date range for daily/monthly bookings
        $dateRange = [];
        if (!$isHourly) {
            $current = $checkIn->copy();
            while ($current->lt($checkOut)) {
                $dateRange[] = $current->format('Y-m-d');
                $current->addDay();
            }
            if (empty($dateRange)) {
                $dateRange[] = $checkIn->format('Y-m-d');
            }
        } else {
            $dateRange[] = $checkIn->format('Y-m-d');
        }

        foreach ($request->room_ids as $roomId) {
            $room = Room::with('roomType')->find($roomId);
            if (!$room) {
                return responseError('not_found', ["Room ID $roomId not found"], 404);
            }

            $roomType = $room->roomType;
            $totalAdultCapacity += $roomType->total_adult;
            $totalChildCapacity += $roomType->total_child;

            foreach ($dateRange as $bookedFor) {
                // Check if already booked
                $isBooked = BookedRoom::where('room_id', $roomId)->where('booked_for', $bookedFor)->exists();
                if ($isBooked) {
                    return responseError('conflict', ["Room {$room->room_number} is already booked for $bookedFor"], 409);
                }

                // Calculate fare
                $unitFare = 0;
                $discount = 0;
                $duration = 1;

                if ($isMonthly) {
                    $unitFare = getAmount($roomType->monthly_price);
                    $discount = getAmount($roomType->monthly_discount ?? 0);
                    $fare = ($unitFare - $discount) * ($durationMonths ?: 1);
                } elseif ($isHourly) {
                    $unitFare = getAmount($roomType->hourly_price);
                    $discount = getAmount($roomType->hourly_discount ?? 0);
                    $fare = ($unitFare - $discount) * ($durationHours ?: 1);
                } else {
                    $unitFare = getAmount($roomType->daily_price);
                    $discount = getAmount($roomType->discount ?? 0);
                    $fare = $unitFare - $discount;
                }

                $singleRoomTax = $fare * $tax / 100;

                $totalFare += $unitFare * ($isMonthly ? $durationMonths : ($isHourly ? $durationHours : 1));
                $totalDiscount += $discount * ($isMonthly ? $durationMonths : ($isHourly ? $durationHours : 1));
                $totalTax += $singleRoomTax;

                $bookedRoomData[] = [
                    'booking_id'       => 0,
                    'hotel_id'         => getCurrentHotelId(),
                    'room_type_id'     => $room->room_type_id,
                    'room_id'          => $room->id,
                    'room_number'      => $room->room_number,
                    'booked_for'       => $bookedFor,
                    'fare'             => $fare,
                    'discount'         => $discount,
                    'tax_charge'       => $singleRoomTax,
                    'cancellation_fee' => $roomType->cancellation_fee,
                    'status'           => Status::ROOM_ACTIVE,
                    'created_at'       => Carbon::now($hotelTimezone),
                    'updated_at'       => Carbon::now($hotelTimezone),
                ];
            }
        }

        $totalAmount = ceil($totalFare - $totalDiscount + $totalTax);

        if ($request->paid_amount && ($request->paid_amount - $totalAmount) > 1) {
            return responseError('validation_error', ['Paid amount cannot exceed total'], 422);
        }

        // Create booking
        $booking = new Booking();
        $booking->owner_id = $parentOwner->id;
        $booking->hotel_id = getCurrentHotelId();
        $booking->booking_number = $bookingNumber;
        $booking->user_id = $user->id ?? 0;
        $booking->guest_id = $guestId;
        $booking->contact_info = $contactInfo;
        $booking->total_adult = $request->total_adult ?? 0;
        $booking->total_child = $request->total_child ?? 0;
        $booking->total_discount = $totalDiscount;
        $booking->tax_charge = $totalTax;
        $booking->booking_daily_price = $totalFare;
        $booking->paid_amount = $request->paid_amount ?? 0;
        $booking->status = Status::BOOKING_ACTIVE;
        $booking->booking_type = $bookingType;
        $booking->duration_hours = $durationHours;
        $booking->duration_days = $durationDays;
        $booking->duration_months = $durationMonths;
        $booking->check_in = $checkIn->toDateString();
        $booking->check_out = $checkOut->toDateString();

        try {
            $booking->save();
        } catch (\Illuminate\Database\QueryException $qe) {
            if (str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
                $nextId = (int)DB::table('bookings')->max('id') + 1;
                $booking->id = $nextId > 0 ? $nextId : 1;
                $booking->save();
            } else {
                throw $qe;
            }
        }

        $booking->createActionHistory('book_room');

        // Insert booked rooms
        foreach ($bookedRoomData as $key => $row) {
            $bookedRoomData[$key]['booking_id'] = $booking->id;
        }

        try {
            BookedRoom::insert($bookedRoomData);
        } catch (\Illuminate\Database\QueryException $qe) {
            if (str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
                $baseId = (int)DB::table('booked_rooms')->max('id');
                foreach ($bookedRoomData as $row) {
                    $row['id'] = ++$baseId;
                    DB::table('booked_rooms')->insert($row);
                }
            } else {
                throw $qe;
            }
        }

        return responseSuccess('room_booked', ['Room booked successfully'], [
            'booking_id' => $booking->id,
            'booking_number' => $booking->booking_number,
            'total_amount' => $totalAmount,
        ]);
    }

    /**
     * Search available rooms (for the Book Room flow)
     */
    public function searchRooms(Request $request)
    {
        Log::info('API searchRooms called', $request->all());

        $validator = Validator::make($request->all(), [
            'booking_type'  => 'nullable|in:daily,hourly,monthly',
            'room_type_id'  => 'required|exists:room_types,id',
            'check_in'      => 'required|date',
            'check_out'     => 'required|date|after_or_equal:check_in',
            'rooms_count'   => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all(), 422);
        }

        $bookingType = $request->booking_type ?? 'daily';
        $roomTypeId = $request->room_type_id;
        $checkIn = Carbon::parse($request->check_in)->startOfDay();
        $checkOut = Carbon::parse($request->check_out)->endOfDay();
        $roomsCount = $request->rooms_count ?? 1;

        $roomType = RoomType::currentOwner()->active()->find($roomTypeId);
        if (!$roomType) {
            return responseError('not_found', ['Room type not found or inactive'], 404);
        }

        // Find booked room IDs in the date range
        $bookedRoomIds = BookedRoom::where('room_type_id', $roomType->id)
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->whereBetween('booked_for', [$checkIn->toDateString(), $checkOut->toDateString()])
                    ->orWhere(function ($query) use ($checkIn, $checkOut) {
                        $query->where('check_in_time', '<=', $checkOut)
                            ->where('check_out_time', '>=', $checkIn);
                    });
            })
            ->where('status', Status::ROOM_ACTIVE)
            ->pluck('room_id')
            ->toArray();

        // Get available rooms
        $availableRooms = Room::where('room_type_id', $roomType->id)
            ->where('status', Status::ENABLE)
            ->whereNotIn('id', $bookedRoomIds)
            ->get(['id', 'room_number', 'room_type_id']);

        // Calculate pricing
        $unitFare = 0;
        $discount = 0;
        $duration = 1;

        if ($bookingType === 'monthly') {
            $unitFare = (float)$roomType->monthly_price;
            $discount = (float)($roomType->monthly_discount ?? 0);
            $duration = max(1, $checkIn->diffInMonths($checkOut));
        } elseif ($bookingType === 'hourly') {
            $unitFare = (float)$roomType->hourly_price;
            $discount = (float)($roomType->hourly_discount ?? 0);
            $duration = max(1, $checkIn->diffInHours($checkOut));
        } else {
            $unitFare = (float)$roomType->daily_price;
            $discount = (float)($roomType->discount ?? 0);
            $duration = max(1, $checkIn->startOfDay()->diffInDays($checkOut->startOfDay()));
        }

        $tax = optional(optional(authOwner())->hotelSetting)->tax_percentage ?? 0;

        return responseSuccess('rooms_available', ['Available rooms fetched successfully'], [
            'data' => $availableRooms->map(function ($room) use ($roomType) {
                return [
                    'id' => $room->id,
                    'room_number' => $room->room_number,
                    'room_type_id' => $room->room_type_id,
                    'room_type_name' => $roomType->name,
                ];
            }),
            'pricing' => [
                'unit_fare' => $unitFare,
                'discount' => $discount,
                'days' => $duration,
                'tax_percentage' => $tax,
                'fare_after_discount' => $unitFare - $discount,
                'total_per_room' => ($unitFare - $discount) * $duration,
            ],
            'meta' => [
                'available_count' => $availableRooms->count(),
                'requested_count' => $roomsCount,
                'room_type' => [
                    'id' => $roomType->id,
                    'name' => $roomType->name,
                    'daily_price' => $roomType->daily_price,
                    'hourly_price' => $roomType->hourly_price,
                    'monthly_price' => $roomType->monthly_price,
                    'total_adult' => $roomType->total_adult,
                    'total_child' => $roomType->total_child,
                ],
            ]
        ]);
    }

    /**
     * Get active bookings
     */
    public function active(Request $request)
    {
        $bookings = Booking::currentOwner()
            ->active()
            ->with('bookedRooms.room', 'user', 'guest')
            ->latest()
            ->paginate(20);

        return responseSuccess('active_bookings', ['Active bookings fetched successfully'], [
            'data' => $bookings->items(),
            'meta' => [
                'current_page' => $bookings->currentPage(),
                'last_page' => $bookings->lastPage(),
                'total' => $bookings->total(),
            ]
        ]);
    }

    /**
     * Get booking details
     */
    public function bookingDetails($id)
    {
        $booking = Booking::currentOwner()->with([
            'bookedRooms',
            'activeBookedRooms:id,booking_id,room_id',
            'activeBookedRooms.room:id,room_number',
            'bookedRooms.room:id,room_type_id,room_number',
            'bookedRooms.room.roomType:id,name',
            'usedExtraService.room',
            'usedExtraService.extraService',
            'payments',
            'guest'
        ])->find($id);

        if (!$booking) {
            return responseError('not_found', ['Booking not found'], 404);
        }

        return responseSuccess('booking_details', ['Booking details fetched successfully'], [
            'booking' => $booking
        ]);
    }
}
