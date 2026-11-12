<?php

namespace App\Http\Controllers\Guest;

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
        $pageTitle = 'Dashboard';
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
        
        return view('Template::guest.dashboard', compact('pageTitle', 'guest', 'bookings', 'totalBookings', 'activeBookings', 'completedBookings', 'cancelledBookings', 'upcomingBookings', 'totalPayments'));
    }

    public function profile()
    {
        $pageTitle = 'Profile Setting';
        $guest = Auth::guard('guest')->user();
        return view('Template::guest.profile', compact('pageTitle', 'guest'));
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
                $notify[] = ['error', 'Couldn\'t upload your image'];
                return back()->withNotify($notify);
            }
        }
        
        $guest->save();
        $notify[] = ['success', 'Profile updated successfully'];
        return back()->withNotify($notify);
    }

    public function password()
    {
        $pageTitle = 'Password Setting';
        return view('Template::guest.password', compact('pageTitle'));
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:5|confirmed',
        ]);

        $user = Auth::guard('guest')->user();
        if (!Hash::check($request->current_password, $user->password)) {
            $notify[] = ['error', 'Password do not match !!'];
            return back()->withNotify($notify);
        }
        $user->password = Hash::make($request->password);
        $user->save();
        $notify[] = ['success', 'Password changed successfully'];
        return back()->withNotify($notify);
    }

    public function kyc()
    {
        $pageTitle = 'KYC Verification';
        $guest = Auth::guard('guest')->user();
        return view('Template::guest.kyc', compact('pageTitle', 'guest'));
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

        // Group 10 (K5): a resubmission goes back to the vendor's
        // queue. A rejected guest who re-uploads documents must not
        // keep the old 'rejected' decision, and a verified guest who
        // changes their ID must be re-verified.
        $guest->kyc_status = 'pending';
        $guest->kyc_verified_at = null;
        $guest->kyc_verified_by = null;
        $guest->kyc_rejection_reason = null;

        if ($request->hasFile('id_proof_front_image')) {
            try {
                $guest->id_proof_front_image = fileUploader($request->id_proof_front_image, getFilePath('verify'), getFileSize('verify'));
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload front image'];
                return back()->withNotify($notify);
            }
        }

        if ($request->hasFile('id_proof_back_image')) {
            try {
                $guest->id_proof_back_image = fileUploader($request->id_proof_back_image, getFilePath('verify'), getFileSize('verify'));
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload back image'];
                return back()->withNotify($notify);
            }
        }

        $guest->save();
        $notify[] = ['success', 'KYC data submitted successfully'];
        return back()->withNotify($notify);
    }

    public function bookings()
    {
        $pageTitle = 'Booking History';
        // Group 10 (FA-047): Booking has no 'room' relation — the old
        // with('room','hotel') 500d this page. Rooms live on
        // bookedRooms -> room -> roomType.
        $bookings = Booking::where('guest_id', Auth::guard('guest')->id())->with('bookedRooms.room.roomType', 'hotel')->latest()->paginate(getPaginate());
        return view('Template::guest.bookings', compact('pageTitle', 'bookings'));
    }

    public function bookingDetails($id)
    {
        $pageTitle = 'Booking Details';
        $booking = Booking::where('guest_id', Auth::guard('guest')->id())->findOrFail($id);
        return view('Template::guest.booking_details', compact('pageTitle', 'booking'));
    }

    public function checkIn($id)
    {
        $booking = Booking::where('guest_id', Auth::guard('guest')->id())->findOrFail($id);
        
        if ($booking->status != 1) { // 1 = Active/Confirmed
            $notify[] = ['error', 'Booking is not active'];
            return back()->withNotify($notify);
        }

        if ($booking->key_status == 1) { // 1 = Key Given
            $notify[] = ['error', 'Already checked in'];
            return back()->withNotify($notify);
        }
        
        if (now()->format('Y-m-d') < $booking->check_in) {
            $notify[] = ['error', 'Check-in date has not arrived yet'];
            return back()->withNotify($notify);
        }

        $booking->key_status = 1; // Given
        $booking->save();

        $booking->createActionHistory('check_in', 'Guest checked in via dashboard');

        $notify[] = ['success', 'Checked in successfully'];
        return back()->withNotify($notify);
    }

    public function checkOut($id)
    {
        $booking = Booking::where('guest_id', Auth::guard('guest')->id())->findOrFail($id);

        if ($booking->status != 1) {
            $notify[] = ['error', 'Booking is not active'];
            return back()->withNotify($notify);
        }

        // Group 10 (W24): a guest must not self-check-out while money
        // is still due — the old code checked out with any due amount
        // ("for now, let's allow checkout"), leaving the folio open
        // with no guest left to pay it. Vendor-side checkout is a
        // different endpoint and is unaffected.
        if ((float) $booking->due_amount > 0) {
            $notify[] = ['error', 'Please clear your due amount of Rs ' . number_format($booking->due_amount, 2) . ' before checking out.'];
            return back()->withNotify($notify);
        }

        $booking->status = 9; // Checkout
        $booking->checked_out_at = now();
        $booking->save();

        $booking->bookedRooms()->where('status', Status::ROOM_ACTIVE)->update(['status' => Status::ROOM_CHECKOUT]);

        $booking->createActionHistory('checked_out', 'Guest checked out via dashboard');

        $notify[] = ['success', 'Checked out successfully'];
        return back()->withNotify($notify);
    }

    public function paymentHistory()
    {
        $pageTitle = 'Payment History';
        $guestId = Auth::guard('guest')->id();
        $payments = \App\Models\PaymentLog::whereHas('booking', function($q) use ($guestId) {
            $q->where('guest_id', $guestId);
        })->latest()->paginate(getPaginate());
        
        return view('Template::guest.payments', compact('pageTitle', 'payments'));
    }

    public function companions()
    {
        $pageTitle = 'Manage Companions';
        $companions = GuestCompanion::where('guest_id', Auth::guard('guest')->id())->latest()->paginate(getPaginate());
        return view('Template::guest.companions', compact('pageTitle', 'companions'));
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

        $notify[] = ['success', 'Companion added successfully'];
        return back()->withNotify($notify);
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

        $notify[] = ['success', 'Companion updated successfully'];
        return back()->withNotify($notify);
    }

    public function companionDelete($id)
    {
        $companion = GuestCompanion::where('guest_id', Auth::guard('guest')->id())->findOrFail($id);
        $companion->delete();
        $notify[] = ['success', 'Companion deleted successfully'];
        return back()->withNotify($notify);
    }
}
