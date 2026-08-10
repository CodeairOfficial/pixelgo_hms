<?php

namespace App\Http\Controllers\Api\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\GuestCompanion;
use App\Models\PaymentLog;
use App\Constants\Status;

class DashboardController extends Controller
{
    public function index()
    {
        
        $guest = Auth::guard('guest')->user();
        $bookings = Booking::where('guest_id', $guest->id)->latest()->take(5)->get();
        $totalBookings = Booking::where('guest_id', $guest->id)->count();
        $activeBookings = Booking::where('guest_id', $guest->id)->where('status', Status::BOOKING_ACTIVE)->count();
        $completedBookings = Booking::where('guest_id', $guest->id)->where('status', Status::BOOKING_CHECKOUT)->count();
        $cancelledBookings = Booking::where('guest_id', $guest->id)->where('status', Status::BOOKING_CANCELED)->count();
        $upcomingBookings = Booking::where('guest_id', $guest->id)->where('status', Status::BOOKING_ACTIVE)->where('check_in', '>', now())->count();
        
        $totalPayments = PaymentLog::whereHas('booking', function($q) use ($guest) {
            $q->where('guest_id', $guest->id);
        })->where('status', 1)->sum('amount');
        
        return responseSuccess('success', ['Data fetched successfully'], ['guest' => $guest, 'bookings' => $bookings, 'totalBookings' => $totalBookings, 'activeBookings' => $activeBookings, 'completedBookings' => $completedBookings, 'cancelledBookings' => $cancelledBookings, 'upcomingBookings' => $upcomingBookings, 'totalPayments' => $totalPayments]);
    }

    public function profile()
    {
        
        $guest = Auth::guard('guest')->user();
        return responseSuccess('success', ['Data fetched successfully'], ['guest' => $guest]);
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:50',
            'state' => 'nullable|string|max:50',
            'country' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $guest = Auth::guard('guest')->user();
        $guest->name = $request->name;
        $guest->mobile = $request->mobile;
        $guest->address = $request->address;
        // Assuming address is a single string or we have other fields. 
        // Guest model has 'address'.
        
        if ($request->hasFile('image')) {
            try {
                $old = $guest->image;
                $guest->image = fileUploader($request->image, getFilePath('userProfile'), getFileSize('userProfile'), $old);
            } catch (\Exception $exp) {
                return responseError('validation_error', ['Couldn\'t upload your image']);
            }
        }
        
        $guest->save();
        return responseSuccess('success', ['Profile updated successfully']);
    }

    public function password()
    {
        
        return responseSuccess('success', ['Data fetched successfully'], []);
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:5|confirmed',
        ]);

        $user = Auth::guard('guest')->user();
        if (!Hash::check($request->current_password, $user->password)) {
            return responseError('validation_error', ['Password do not match !!']);
        }
        $user->password = Hash::make($request->password);
        $user->save();
        return responseSuccess('success', ['Password changed successfully']);
    }

    public function kyc()
    {
        
        $guest = Auth::guard('guest')->user();
        return responseSuccess('success', ['Data fetched successfully'], ['guest' => $guest]);
    }

    public function kycUpdate(Request $request)
    {
        $request->validate([
            'id_proof_type' => 'required|string',
            'id_proof_number' => 'required|string',
            'id_proof_front_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'id_proof_back_image' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $guest = Auth::guard('guest')->user();
        $guest->id_proof_type = $request->id_proof_type;
        $guest->id_proof_number = $request->id_proof_number;

        if ($request->hasFile('id_proof_front_image')) {
            try {
                $guest->id_proof_front_image = fileUploader($request->id_proof_front_image, getFilePath('verify'), getFileSize('verify'));
            } catch (\Exception $exp) {
                return responseError('validation_error', ['Couldn\'t upload front image']);
            }
        }

        if ($request->hasFile('id_proof_back_image')) {
            try {
                $guest->id_proof_back_image = fileUploader($request->id_proof_back_image, getFilePath('verify'), getFileSize('verify'));
            } catch (\Exception $exp) {
                return responseError('validation_error', ['Couldn\'t upload back image']);
            }
        }

        $guest->save();
        return responseSuccess('success', ['KYC data submitted successfully']);
    }

    public function bookings()
    {
        
        $bookings = Booking::where('guest_id', Auth::guard('guest')->id())->with('room', 'hotel')->latest()->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

    public function bookingDetails($id)
    {
        
        $booking = Booking::where('guest_id', Auth::guard('guest')->id())->findOrFail($id);
        return responseSuccess('success', ['Data fetched successfully'], ['booking' => $booking]);
    }

    public function checkIn($id)
    {
        $booking = Booking::where('guest_id', Auth::guard('guest')->id())->findOrFail($id);
        
        if ($booking->status != 1) { // 1 = Active/Confirmed
            return responseError('validation_error', ['Booking is not active']);
        }

        if ($booking->key_status == 1) { // 1 = Key Given
            return responseError('validation_error', ['Already checked in']);
        }
        
        if (now()->format('Y-m-d') < $booking->check_in) {
            return responseError('validation_error', ['Check-in date has not arrived yet']);
        }

        $booking->key_status = 1; // Given
        $booking->save();

        $booking->createActionHistory('check_in', 'Guest checked in via dashboard');

        return responseSuccess('success', ['Checked in successfully']);
    }

    public function checkOut($id)
    {
        $booking = Booking::where('guest_id', Auth::guard('guest')->id())->findOrFail($id);

        if ($booking->status != 1) {
            return responseError('validation_error', ['Booking is not active']);
        }

        // Check if there are due payments? 
        // For now, let's allow checkout, but maybe warn or check due amount.
        // User said "check in and check out from their dashboard directly".
        
        $booking->status = 9; // Checkout
        $booking->checked_out_at = now();
        $booking->save();

        $booking->bookedRooms()->where('status', Status::ROOM_ACTIVE)->update(['status' => Status::ROOM_CHECKOUT]);

        $booking->createActionHistory('checked_out', 'Guest checked out via dashboard');

        return responseSuccess('success', ['Checked out successfully']);
    }

    public function paymentHistory()
    {
        
        $guestId = Auth::guard('guest')->id();
        $payments = \App\Models\PaymentLog::whereHas('booking', function($q) use ($guestId) {
            $q->where('guest_id', $guestId);
        })->latest()->paginate(getPaginate());
        
        return responseSuccess('success', ['Data fetched successfully'], ['payments' => $payments]);
    }

    public function companions()
    {
        
        $companions = GuestCompanion::where('guest_id', Auth::guard('guest')->id())->latest()->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['companions' => $companions]);
    }

    public function companionStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'nullable|string|max:20',
            'relation' => 'nullable|string|max:50',
            'id_proof_type' => 'nullable|string|max:50',
            'id_proof_number' => 'nullable|string|max:50',
        ]);

        $companion = new GuestCompanion();
        $companion->guest_id = Auth::guard('guest')->id();
        $companion->name = $request->name;
        $companion->mobile = $request->mobile;
        $companion->relation = $request->relation;
        $companion->id_proof_type = $request->id_proof_type;
        $companion->id_proof_number = $request->id_proof_number;
        $companion->save();

        return responseSuccess('success', ['Companion added successfully']);
    }

    public function companionUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'nullable|string|max:20',
            'relation' => 'nullable|string|max:50',
            'id_proof_type' => 'nullable|string|max:50',
            'id_proof_number' => 'nullable|string|max:50',
        ]);

        $companion = GuestCompanion::where('guest_id', Auth::guard('guest')->id())->findOrFail($id);
        $companion->name = $request->name;
        $companion->mobile = $request->mobile;
        $companion->relation = $request->relation;
        $companion->id_proof_type = $request->id_proof_type;
        $companion->id_proof_number = $request->id_proof_number;
        $companion->save();

        return responseSuccess('success', ['Companion updated successfully']);
    }

    public function companionDelete($id)
    {
        $companion = GuestCompanion::where('guest_id', Auth::guard('guest')->id())->findOrFail($id);
        $companion->delete();
        return responseSuccess('success', ['Companion deleted successfully']);
    }
}
