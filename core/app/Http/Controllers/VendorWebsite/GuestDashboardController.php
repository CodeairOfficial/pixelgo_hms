<?php

namespace App\Http\Controllers\VendorWebsite;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\BookedRoom;
use App\Models\Testimonial;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class GuestDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:guest');
    }

    public function dashboard(): View
    {
        return $this->index();
    }

    public function index(): View
    {
        $guest = Auth::guard('guest')->user();

        $bookings = $guest->bookings()
            ->with('bookedRooms', 'payments', 'hotel')
            ->latest()
            ->limit(5)
            ->get();

        // Group 10 (FA-407): the old filters used the strings
        // 'checked_out' / 'confirmed' — Booking.status is an INT
        // (9 = checkout, 1 = active), so both counts were always 0.
        // Loyalty points were a hardcoded 0; they now come from the
        // guest's marketplace User record (matched by email, Group 7's
        // loyalty store). A guest with no marketplace account has 0
        // points, honestly, because they have never earned any.
        $marketplaceUser = $guest->email ? User::where('email', $guest->email)->first() : null;

        $stats = [
            'total_bookings' => $guest->bookings()->count(),
            'completed_bookings' => $guest->bookings()->where('status', Status::BOOKING_CHECKOUT)->count(),
            'upcoming_bookings' => $guest->bookings()
                ->where('status', Status::BOOKING_ACTIVE)
                ->where('check_in', '>=', now()->toDateString())
                ->count(),
            'loyalty_points' => (int) ($marketplaceUser->loyalty_points ?? 0),
        ];

        return view('vendor-sites.guest.dashboard', compact('guest', 'bookings', 'stats'));
    }

    public function bookings(): View
    {
        $guest = Auth::guard('guest')->user();

        $bookings = $guest->bookings()
            ->with('bookedRooms', 'payments', 'owner.hotelSetting')
            ->latest()
            ->paginate(10);

        return view('vendor-sites.guest.bookings', compact('bookings'));
    }

    // Group 10: $subdomain first — Laravel passes route params
    // positionally and the domain param precedes {id} (see
    // VendorWebsiteController::roomDetail()).
    public function bookingDetail($subdomain, $id): View
    {
        $guest = Auth::guard('guest')->user();

        $booking = $guest->bookings()
            ->with('bookedRooms.room', 'payments', 'owner', 'usedExtraService')
            ->findOrFail($id);

        return view('vendor-sites.guest.booking-detail', compact('booking'));
    }

    /**
     * S13 guest cancel. Mirrors Api\UserController::cancelBooking for
     * the guest guard: only the guest's own booking, only ACTIVE with
     * a future check-in (refund through Razorpay FIRST — a failed
     * refund leaves the booking untouched) or PENDING (holds no rooms
     * and no payment, so it cancels directly). Checked-out and
     * already-cancelled bookings cannot be cancelled. Rooms roll to
     * cancelled so inventory reopens; vendor management is notified
     * best-effort.
     */
    public function cancelBooking(Request $request, $subdomain, $id)
    {
        $guest = Auth::guard('guest')->user();
        $booking = $guest->bookings()->findOrFail($id);

        if ($booking->status === Status::BOOKING_CANCELED) {
            return back()->with('error', 'This booking is already cancelled.');
        }
        if ($booking->status === Status::BOOKING_CHECKOUT) {
            return back()->with('error', 'This stay has already checked out and cannot be cancelled.');
        }
        if ($booking->status === Status::BOOKING_ACTIVE) {
            if ($booking->check_in && Carbon::parse($booking->check_in)->lessThanOrEqualTo(now())) {
                return back()->with('error', 'This booking has started — please request cancellation at the front desk.');
            }
            try {
                app(\App\Services\RazorpayVerifyService::class)->refundBookingDeposit($booking);
            } catch (\App\Services\RazorpayVerifyException $e) {
                return back()->with('error', 'Refund could not be processed. Your booking has not been cancelled. Please try again.');
            }
        }

        $booking->status = Status::BOOKING_CANCELED;
        $booking->save();

        BookedRoom::where('booking_id', $booking->id)
            ->where('status', Status::ROOM_ACTIVE)
            ->update(['status' => Status::ROOM_CANCELED]);

        $booking->createActionHistory('cancel_booking', 'Cancelled by guest');

        try {
            (new \App\Services\NotificationService())->notifyManagement(
                $booking->owner_id,
                'Guest cancelled a booking',
                'Booking #' . ($booking->booking_number ?? $booking->id) . ' was cancelled by the guest.'
            );
        } catch (\Throwable $e) {
            \Log::warning('Guest booking cancel notify failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Booking cancelled successfully.');
    }

    public function profile(): View
    {
        $guest = Auth::guard('guest')->user();
        return view('vendor-sites.guest.profile', compact('guest'));
    }

    public function updateProfile(Request $request)
    {
        $guest = Auth::guard('guest')->user();

        // Group 10 (FA-407): the old validation asked for
        // firstname/lastname/email/phone/profile_image/bio against a
        // 'guest_accounts' table that does not exist, and updated
        // columns Guest does not have — every submit 500d. Guest has
        // name/mobile/address/image; mirror the main-domain
        // Guest\DashboardController@profileUpdate exactly.
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $guest->name = $request->name;
        $guest->mobile = $request->mobile;
        $guest->address = $request->address;

        if ($request->hasFile('image')) {
            try {
                $old = $guest->image;
                $guest->image = fileUploader($request->image, getFilePath('userProfile'), getFileSize('userProfile'), $old);
            } catch (\Exception $exp) {
                return redirect()->back()->with('error', "Couldn't upload your image");
            }
        }

        $guest->save();

        return redirect()->back()->with('success', 'Profile updated successfully');
    }

    public function reviews(): View
    {
        $guest = Auth::guard('guest')->user();
        $reviews = Testimonial::where('guest_email', $guest->email)->paginate(10);

        return view('vendor-sites.guest.reviews', compact('reviews'));
    }

    public function submitReview(Request $request)
    {
        $guest = Auth::guard('guest')->user();
        $booking = $guest->bookings()->findOrFail($request->booking_id);

        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|numeric|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'review_text' => 'required|string|min:10|max:5000',
        ]);

        // Group 10 (FA-195/205): the old code read $guest->owner_id
        // and $guest->hotel_id (neither exists on Guest) and
        // $guest->full_name (Guest has `name`), and it auto-verified
        // the review (is_verified=true) — bypassing the Group 7
        // moderation queue. The review now takes owner/hotel from the
        // booking, goes in UNVERIFIED + UNAPPROVED, and requires a
        // checked-out stay with no existing review for the booking.
        if ($booking->status !== Status::BOOKING_CHECKOUT) {
            return redirect()->back()->with('error', 'You can only review a stay after checkout.');
        }
        if (Testimonial::where('booking_id', $booking->id)->exists()) {
            return redirect()->back()->with('error', 'You have already reviewed this stay.');
        }

        $testimonial = Testimonial::create([
            'owner_id' => $booking->owner_id,
            'hotel_id' => $booking->hotel_id,
            'booking_id' => $booking->id,
            'guest_name' => $guest->name,
            'guest_email' => $guest->email,
            'rating' => $validated['rating'],
            'title' => $validated['title'],
            'review_text' => $validated['review_text'],
            'is_verified' => false,
            'is_approved' => false,
        ]);

        return redirect()->back()->with('success', 'Review submitted! It will appear after the hotel approves it.');
    }

    public function wishlist(): View
    {
        $guest = Auth::guard('guest')->user();
        // Unified identity (2026-11-13): wishlist() is on Guest
        // (guest_id); the legacy GuestAccount relation is gone.
        $wishlist = $guest->wishlist()->with('roomType')->paginate(10);

        return view('vendor-sites.guest.wishlist', compact('wishlist'));
    }

    public function addWishlist(Request $request)
    {
        $guest = Auth::guard('guest')->user();
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
        ]);
        
        // Check if already in wishlist
        if (!$guest->wishlist()->where('room_type_id', $validated['room_type_id'])->exists()) {
             $guest->wishlist()->create([
                 'hotel_id' => $guest->hotel_id,
                 'room_type_id' => $validated['room_type_id']
             ]);
        }

        return redirect()->back()->with('success', 'Added to wishlist');
    }
}
