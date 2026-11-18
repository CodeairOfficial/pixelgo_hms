<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookedRoom;
use App\Models\BookingActionHistory;
use App\Models\RoomType;
use App\Models\Room;
use App\Constants\Status;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function todaysBooked()
    {
        

        $rooms = BookedRoom::whereHas('booking', function ($query) {
            $query->currentOwner();
        })->active()
            ->with([
                'room:id,room_number,room_type_id',
                'room.roomType:id,name',
                'booking:id,user_id,guest_id,booking_number',
                'booking.guest',
                'booking.user:id,firstname,lastname',
                'extraServices.extraService:id,name'
            ])
            ->where('booked_for', now()->toDateString())
            ->get();

        $disabledRoomTypeIDs = RoomType::currentOwner()->inactive()->pluck('id')->toArray();
        $bookedRooms         = $rooms->pluck('room_id')->toArray();
        $emptyRooms          = Room::currentOwner()->active()->whereNotIn('id', $bookedRooms)->whereNotIn('room_type_id', $disabledRoomTypeIDs)->with('roomType:id,name')->select('id', 'room_type_id', 'room_number')->get();

        return responseSuccess('success', ['Data fetched successfully'], ['rooms' => $rooms, 'emptyRooms' => $emptyRooms]);
    }

    public function todayCheckInBooking()
    {
        
        $bookings = $this->bookingData('todayCheckIn');
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

    public function todayCheckoutBooking()
    {
        
        $bookings = $this->bookingData('todayCheckout');
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

    public function activeBookings()
    {
        
        $bookings = $this->bookingData('active');
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

    public function checkedOutBookingList()
    {
        
        $bookings = $this->bookingData('checkedOut');
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

    public function canceledBookingList()
    {
        
        $bookings = $this->bookingData('canceled');

        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

    public function refundableBooking()
    {
        
        $bookings = $this->bookingData('refundable');
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

    public function delayedCheckout()
    {
        
        $bookings = $this->bookingData('delayedCheckOut');
        // Group 10 (VB-AK-10): the delayed-checkouts screen reads
        // res['alertText']; the sibling delayedCheckouts() returns it
        // but this endpoint did not, so the screen showed no alert.
        $alertText = 'The checkout periods for these bookings have passed, but the guests have not checked out yet.';
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings, 'alertText' => $alertText]);
    }

    public function allBookingList()
    {
        
        $bookings = $this->bookingData('ALL');
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

    public function delayedCheckouts()
    {
        
        $bookings     = Booking::currentOwner()->delayedCheckout()->with('user', 'guest')->get();
        
        $alertText    = 'The checkout periods for these bookings have passed, but the guests have not checked out yet.';
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings, 'alertText' => $alertText]);
    }

    public function pendingCheckIn()
    {
        
        $bookings          = Booking::currentOwner()->active()->keyNotGiven()->whereDate('check_in', '<=', now())->with('user', 'guest')->withCount('activeBookedRooms as total_room')->get();
        
        $alertText         = 'The check-in periods for these bookings have passed, but the guests have not arrived yet.';
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings, 'alertText' => $alertText]);
    }

    public function upcomingCheckIn()
    {
        
        $bookings          = Booking::currentOwner()->active()->whereDate('check_in', '>', now())->whereDate('check_in', '<=', now()->addDays((int)hotelSetting('upcoming_checkin_days')))->with('user', 'guest')->withCount('activeBookedRooms as total_room')->orderBy('check_in')->get()->groupBy('check_in');
        

        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

    public function upcomingCheckout()
    {
        
        $bookings        = Booking::currentOwner()->active()->whereDate('check_out', '>', now())->whereDate('check_out', '<=', now()->addDays((int)hotelSetting('upcoming_checkout_days')))->with('user', 'guest')->withCount('activeBookedRooms as total_room')->orderBy('check_out')->get()->groupBy('check_out');
        

        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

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
        ])->findOrFail($id);

        
        return responseSuccess('success', ['Data fetched successfully'], ['booking' => $booking]);
    }

    public function bookedRooms($id)
    {
        $booking = Booking::currentOwner()->findOrFail($id);
        
        $bookedRooms = BookedRoom::where('booking_id', $id)->with('booking.user', 'room.roomType')->orderBy('booked_for')->get()->groupBy('booked_for');
        return responseSuccess('success', ['Data fetched successfully'], ['bookedRooms' => $bookedRooms, 'booking' => $booking]);
    }

    protected function bookingData($scope)
    {
        $query = Booking::currentOwner();

        if ($scope != "ALL") {
            $query = $query->$scope();
        }

        $request = request();
        if ($request->search) {
            $search = $request->search;
            $query = $query->where(function ($bookings) use ($search) {
                $bookings->where('booking_number', $search)
                    ->orWhere(function ($bookings) use ($search) {
                        $bookings->whereHas('user', function ($user) use ($search) {
                            $user->where('username', 'like', "%$search%")
                                ->orWhere('email', 'like', "%$search%");
                        })->orWhere(function ($bookings) use ($search) {
                            $bookings->whereHas('guest', function ($guest) use ($search) {
                                $guest->where('name', 'like', "%$search%")->orWhere('email', 'like', "%$search%");
                            });
                        });
                    });
            });
        }

        // Group 9 (FA-265): the app sends a date RANGE as check_in
        // (start) + check_out (end), but the old code treated both as
        // exact dates — a booking only appeared if it checked in
        // exactly on the range start AND checked out exactly on the
        // range end. When both are present, filter check_in to the
        // range. A lone check_in / check_out keeps its exact-day
        // meaning for callers that filter one day.
        if ($request->check_in && $request->check_out) {
            $query = $query->whereDate('check_in', '>=', $request->check_in)
                ->whereDate('check_in', '<=', $request->check_out);
        } else {
            if ($request->check_in) {
                $query = $query->whereDate('check_in', $request->check_in);
            }

            if ($request->check_out) {
                $query = $query->whereDate('check_out', $request->check_out);
            }
        }

        if ($request->check_in_time) {
            $query = $query->whereTime('check_in', $request->check_in_time);
        }

        if ($request->check_out_time) {
            $query = $query->whereTime('check_out', $request->check_out_time);
        }

        if ($request->late_checkout) {
            if ($request->late_checkout == 'yes') {
                $query = $query->where('late_checkout_type', '!=', null);
            } elseif ($request->late_checkout == 'no') {
                $query = $query->where('late_checkout_type', null);
            }
        }

        if ($request->waiver_applied) {
            if ($request->waiver_applied == 'yes') {
                $query = $query->where('waived_off_amount', '>', 0);
            } elseif ($request->waiver_applied == 'no') {
                $query = $query->where(function($q) {
                    $q->where('waived_off_amount', 0)->orWhereNull('waived_off_amount');
                });
            }
        }

        return $query->with('bookedRooms.room', 'user', 'activeBookedRooms', 'activeBookedRooms.room:id,room_number', 'guest', 'restaurantOrders', 'barOrders', 'eventBookings', 'resortBookings')
            ->latest()
            ->orderBy('check_in', 'asc')
            ->paginate(getPaginate());
    }

    public function extendBooking($id)
    {
        $booking = Booking::currentOwner()->with([
            'bookedRooms.room.roomType',
            'user',
            'guest'
        ])->findOrFail($id);

        // Check if room extension is allowed based on time limit
        $roomExtensionLimit = gs()->room_extension_hours_limit ?? 3; // Default to 3 hours if not set
        $checkoutTime = \Carbon\Carbon::parse($booking->check_out);
        $currentTime = \Carbon\Carbon::now();
        $hoursAfterCheckout = $currentTime->diffInHours($checkoutTime, false);
        
        if ($hoursAfterCheckout > $roomExtensionLimit) {
            return responseError('validation_error', ['Room extension is not allowed after ' . $roomExtensionLimit . ' hours from checkout time.']);
        }

        
        return responseSuccess('success', ['Data fetched successfully'], ['booking' => $booking]);
    }

    public function extendBookingStore($id)
    {
        $booking = Booking::currentOwner()->with(['bookedRooms.room.roomType'])->findOrFail($id);
        
        $request = request();
        
        // Validate extension type first
        $request->validate([
            'extension_type' => 'required|in:hourly,daily,monthly',
            'notes' => 'nullable|string|max:500'
        ]);
        
        $extensionType = $request->extension_type;
        
        // Check if room extension is allowed based on time limit
        $roomExtensionLimit = gs()->room_extension_hours_limit ?? 3; // Default to 3 hours if not set
        $checkoutTime = \Carbon\Carbon::parse($booking->check_out);
        $currentTime = \Carbon\Carbon::now();
        $hoursAfterCheckout = $currentTime->diffInHours($checkoutTime, false);
        
        if ($hoursAfterCheckout > $roomExtensionLimit) {
            return responseError('validation_error', ['Room extension is not allowed after ' . $roomExtensionLimit . ' hours from checkout time.']);
        }
        
        // Validation based on extension type - matching current booking form field names
        if ($extensionType == 'hourly') {
            $request->validate([
                'extension_hours' => 'required|integer|min:1|max:24',
                'new_check_out_datetime' => 'required|date|after:' . $booking->check_out
            ]);
        } elseif ($extensionType == 'monthly') {
            $request->validate([
                'extension_months' => 'required|integer|min:1|max:12',
                'new_check_out_monthly' => 'required|date|after:' . $booking->check_out
            ]);
        } else {
            $request->validate([
                'new_check_out' => 'required|date|after:' . $booking->check_out,
                'new_check_out_time' => 'nullable|date_format:H:i'
            ]);
        }

        $totalExtensionAmount = 0;
        $currentCheckOut = $booking->check_out;
        
        // Calculate extension amount and new checkout based on extension type
        if ($extensionType == 'hourly') {
            $newCheckOut = $request->new_check_out_datetime;
            $extensionHours = $request->extension_hours;
            
            // Calculate extension amount for all rooms
            foreach ($booking->bookedRooms as $bookedRoom) {
                $roomType = $bookedRoom->room->roomType;
                if ($roomType && $roomType->hourly_price) {
                    $hourlyRate = $roomType->hourly_price;
                } else {
                    // Fallback to calculating from current booking
                    $totalHours = $booking->check_out->diffInHours($booking->check_in) ?: 1;
                    $hourlyRate = $bookedRoom->fare / $totalHours;
                }
                $totalExtensionAmount += $hourlyRate * $extensionHours;
            }
            
            // Update duration_hours if it exists
            if ($booking->duration_hours) {
                $booking->duration_hours += $extensionHours;
            }
        } elseif ($extensionType == 'monthly') {
            $newCheckOut = $request->new_check_out_monthly;
            $extensionMonths = $request->extension_months;
            
            // Calculate extension amount for all rooms
            foreach ($booking->bookedRooms as $bookedRoom) {
                $roomType = $bookedRoom->room->roomType;
                if ($roomType && $roomType->monthly_price) {
                    $monthlyRate = $roomType->monthly_price;
                } else {
                    // Fallback to calculating from current booking
                    $totalMonths = $booking->duration_months ?: 1;
                    $monthlyRate = $bookedRoom->fare / $totalMonths;
                }
                $totalExtensionAmount += $monthlyRate * $extensionMonths;
            }
            
            // Update duration_months
            if ($booking->duration_months) {
                $booking->duration_months += $extensionMonths;
            }
        } else {
            // Daily extension
            $newCheckOut = $request->new_check_out;
            if ($request->new_check_out_time) {
                $newCheckOut .= ' ' . $request->new_check_out_time;
            } else {
                $newCheckOut .= ' ' . (hotelSetting()?->checkout_time ?: '11:00:00');
            }
            
            // Calculate extension days
            $currentCheckOutDate = \Carbon\Carbon::parse($currentCheckOut)->startOfDay();
            $newCheckOutDate = \Carbon\Carbon::parse($newCheckOut)->startOfDay();
            $extensionDays = $newCheckOutDate->diffInDays($currentCheckOutDate);
            
            // Calculate extension amount for all rooms
            foreach ($booking->bookedRooms as $bookedRoom) {
                $roomType = $bookedRoom->room->roomType;
                if ($roomType && $roomType->daily_price) {
                    $dailyRate = $roomType->daily_price;
                } else {
                    // Fallback to calculating from current booking
                    $dailyRate = $bookedRoom->fare / $booking->stayingDays();
                }
                $totalExtensionAmount += $dailyRate * $extensionDays;
            }
        }

        // Update booking
        $booking->check_out = $newCheckOut;
        $booking->booking_daily_price += $totalExtensionAmount;
        
        // Calculate and update tax charge for extension
        $taxCharge = gs('tax_charge') ?? 0;
        // NOTE (2026-11-13): do NOT write $booking->total_amount here. It is a
        // read-only computed accessor (Booking::totalAmount) summing
        // booking_daily_price + tax_charge + ...; those fields already carry
        // the extension amounts. Writing it made save() emit
        // UPDATE ... SET total_amount -> 1054 (no such column).
        if ($taxCharge > 0) {
            $extensionTaxAmount = ($totalExtensionAmount * $taxCharge) / 100;
            $booking->tax_charge += $extensionTaxAmount;
        }
        
        $booking->save();

        // Update booked rooms based on extension type
        if ($extensionType == 'hourly') {
            // For hourly bookings, we don't need to create new booked room entries
            // Just update the existing ones if needed
        } elseif ($extensionType == 'monthly') {
            // For monthly bookings, create entries for additional days in the extended months
            $extensionMonths = $request->extension_months;
            $startDate = \Carbon\Carbon::parse($currentCheckOut)->addDay();
            $endDate = \Carbon\Carbon::parse($newCheckOut);
            
            foreach ($booking->bookedRooms as $bookedRoom) {
                $currentDate = $startDate->copy();
                while ($currentDate->lt($endDate)) {
                    $newBookedRoom = new BookedRoom();
                    $newBookedRoom->booking_id = $booking->id;
                    $newBookedRoom->room_id = $bookedRoom->room_id;
                    $newBookedRoom->booked_for = $currentDate->format('Y-m-d');
                    
                    // Use room type pricing
                    $roomType = $bookedRoom->room->roomType;
                    if ($roomType && $roomType->monthly_price) {
                        $dailyRate = $roomType->monthly_price / 30; // Approximate daily rate from monthly
                    } else {
                        $dailyRate = $bookedRoom->fare;
                    }
                    
                    $newBookedRoom->fare = $dailyRate;
                    $newBookedRoom->tax_charge = ($dailyRate * ($taxCharge ?? 0)) / 100;
                    $newBookedRoom->cancellation_fee = $bookedRoom->cancellation_fee;
                    $newBookedRoom->save();
                    
                    $currentDate->addDay();
                }
            }
        } else {
            // Daily booking extension
            $currentCheckOutDate = \Carbon\Carbon::parse($currentCheckOut)->startOfDay();
            $newCheckOutDate = \Carbon\Carbon::parse($newCheckOut)->startOfDay();
            $extensionDays = $newCheckOutDate->diffInDays($currentCheckOutDate);
            
            foreach ($booking->bookedRooms as $bookedRoom) {
                // Create new booked room entries for extension days
                for ($i = 1; $i <= $extensionDays; $i++) {
                    $newBookedRoom = new BookedRoom();
                    $newBookedRoom->booking_id = $booking->id;
                    $newBookedRoom->room_id = $bookedRoom->room_id;
                    $newBookedRoom->booked_for = $currentCheckOutDate->copy()->addDays($i)->format('Y-m-d');
                    
                    // Use room type pricing
                    $roomType = $bookedRoom->room->roomType;
                    if ($roomType && $roomType->daily_price) {
                        $dailyRate = $roomType->daily_price;
                    } else {
                        $dailyRate = $bookedRoom->fare;
                    }
                    
                    $newBookedRoom->fare = $dailyRate;
                    $newBookedRoom->tax_charge = ($dailyRate * ($taxCharge ?? 0)) / 100;
                    $newBookedRoom->cancellation_fee = $bookedRoom->cancellation_fee;
                    $newBookedRoom->save();
                }
            }
        }

        // Log the extension action
        $actionHistory = new BookingActionHistory();
        $actionHistory->booking_id = $booking->id;
        
        if ($extensionType == 'hourly') {
            $actionHistory->remark = 'Booking extended by ' . $request->extension_hours . ' hours. New checkout: ' . $newCheckOut;
            $actionHistory->details = json_encode([
                'extension_hours' => $request->extension_hours,
                'extension_amount' => $totalExtensionAmount,
                'old_checkout' => $currentCheckOut,
                'new_checkout' => $newCheckOut,
                'extension_type' => 'hourly'
            ]);
        } elseif ($extensionType == 'monthly') {
            $actionHistory->remark = 'Booking extended by ' . $request->extension_months . ' months. New checkout: ' . $newCheckOut;
            $actionHistory->details = json_encode([
                'extension_months' => $request->extension_months,
                'extension_amount' => $totalExtensionAmount,
                'old_checkout' => $currentCheckOut,
                'new_checkout' => $newCheckOut,
                'extension_type' => 'monthly'
            ]);
        } else {
            $currentCheckOutDate = \Carbon\Carbon::parse($currentCheckOut)->startOfDay();
            $newCheckOutDate = \Carbon\Carbon::parse($newCheckOut)->startOfDay();
            $extensionDays = $newCheckOutDate->diffInDays($currentCheckOutDate);
            
            $actionHistory->remark = 'Booking extended by ' . $extensionDays . ' days. New checkout: ' . $newCheckOut;
            $actionHistory->details = json_encode([
                'extension_days' => $extensionDays,
                'extension_amount' => $totalExtensionAmount,
                'old_checkout' => $currentCheckOut,
                'new_checkout' => $newCheckOut,
                'extension_type' => 'daily'
            ]);
        }
        
        if ($request->notes) {
            $actionHistory->remark .= '. Notes: ' . $request->notes;
        }
        
        $actionHistory->save();

        return responseSuccess('success', ['Booking extended successfully']);
        return redirect()->route('owner.booking.details', $booking->id)->withNotify($notify);
    }

    public function checkGracePeriod($id)
    {
        $booking = Booking::currentOwner()->findOrFail($id);
        
        $response = [
            'is_within_grace' => $booking->isWithinGracePeriod(),
            'grace_period_minutes' => $booking->getGracePeriodMinutes(),
            'late_checkout_minutes' => $booking->getLateCheckoutMinutes(),
            'late_checkout_charge' => $booking->calculateLateCheckoutCharge()
        ];
        
        return response()->json($response);
    }

    public function processLateCheckout($id)
    {
        $booking = Booking::currentOwner()->findOrFail($id);
        
        if ($booking->status != Status::BOOKING_ACTIVE) {
            return responseError('validation_error', ['Booking is not active']);
        }
        
        if ($booking->isWithinGracePeriod()) {
            $notify[] = ['info', 'Booking is still within grace period'];
            return responseSuccess('success', ['Action completed']);
        }
        
        $lateMinutes = $booking->getLateCheckoutMinutes();
        $lateCharge = $booking->calculateLateCheckoutCharge();
        
        if ($lateCharge > 0) {
            // Determine checkout type based on hours exceeded
            $lateHours = ceil($lateMinutes / 60);
            $hourlyLimit = hotelSetting()->late_checkout_hourly_limit ?? 4;
            
            $checkoutType = $lateHours <= $hourlyLimit ? 'hourly' : 'daily';
            
            // Update booking with late checkout charge
            $booking->late_checkout_type = $checkoutType;
            // S5: persist the charge itself — ReportController sums
            // this column, and it was always 0 before.
            $booking->late_checkout_charge = $lateCharge;
            $booking->extra_charge += $lateCharge;
            $booking->save();
            
            // Log the late checkout action
            $details = [
                'late_minutes' => $lateMinutes,
                'late_hours' => $lateHours,
                'checkout_type' => $checkoutType,
                'charge_amount' => $lateCharge,
                'hourly_limit' => $hourlyLimit
            ];
            
            $booking->createActionHistory('late_checkout', 
                "Late checkout charge of " . showAmount($lateCharge) . " applied ({$checkoutType} rate)");
            
            return responseSuccess('success', ["Late checkout charge of " . showAmount($lateCharge) . " applied"]);
        } else {
            $notify[] = ['info', 'No late checkout charge applicable'];
        }
        
        return responseSuccess('success', ['Action completed']);
    }

    public function applyWaiver($id)
    {
        $request = request();
        $request->validate([
            'waiver_amount' => 'required|numeric|min:0',
            'waiver_reason' => 'nullable|string|max:500'
        ]);
        
        $booking = Booking::currentOwner()->findOrFail($id);
        $waiverAmount = $request->waiver_amount;
        $reason = $request->waiver_reason ?? 'Loyalty waiver applied';
        
        // Calculate current receivable amount (total - paid - current waiver)
        $currentReceivableAmount = $booking->total_amount - $booking->paid_amount;
        
        // Validate waiver amount doesn't exceed receivable amount
        if ($waiverAmount > $currentReceivableAmount) {
            return responseError('validation_error', ['Waiver amount cannot exceed receivable amount of ' . showAmount($currentReceivableAmount)]);
        }
        
        // Apply waiver
        $booking->applyWaiver($waiverAmount, $reason);
        
        return responseSuccess('success', ['Waiver of ' . showAmount($waiverAmount) . ' applied successfully']);
    }

    public function lateCheckoutBookings()
    {
        
        $bookings = Booking::currentOwner()
            ->whereNotNull('late_checkout_type')
            ->with('user', 'guest', 'lateCheckoutHistory')
            ->latest()
            ->paginate(getPaginate());
            
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

    public function waiverAppliedBookings()
    {
        
        $bookings = Booking::currentOwner()
            ->where('waived_off_amount', '>', 0)
            ->with('user', 'guest', 'waiverAppliedHistory')
            ->latest()
            ->paginate(getPaginate());
            
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

    public function addLoyaltyNote(Request $request, $id)
    {
        $request->validate([
            'loyalty_notes' => 'nullable|string|max:1000'
        ]);

        $booking = Booking::currentOwner()->findOrFail($id);
        $booking->loyalty_notes = $request->loyalty_notes;
        $booking->save();

        // Create action history
        $booking->createActionHistory('loyalty_notes_updated', substr('Loyalty notes updated: ' . ($request->loyalty_notes ?: 'Notes cleared'), 0, 40));

        return responseSuccess('success', ['Loyalty notes updated successfully']);
    }

    public function index() { return response()->json(['status' => 'success', 'data' => []]); }
    public function show($id) { return response()->json(['status' => 'success', 'data' => ['id' => $id]]); }
    public function manage($id) { return response()->json(['status' => 'success', 'message' => 'Booking managed']); }
    // Group 3 (FA-060): this used to answer success without cancelling
    // anything. Delegate to the real owner cancel, which refunds through
    // Razorpay before cancelling.
    public function cancel($id) { return app(\App\Http\Controllers\Api\Owner\CancelBookingController::class)->cancelFullBooking($id); }

}