<?php

namespace App\Http\Controllers\VendorWebsite;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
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

        $stats = [
            'total_bookings' => $guest->bookings()->count(),
            'completed_bookings' => $guest->bookings()->where('status', 'checked_out')->count(),
            'upcoming_bookings' => $guest->bookings()
                ->where('status', 'confirmed')
                ->where('check_in', '>=', now()->toDateString())
                ->count(),
            'loyalty_points' => 0,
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

    public function bookingDetail($id): View
    {
        $guest = Auth::guard('guest')->user();

        $booking = $guest->bookings()
            ->with('bookedRooms.room', 'payments', 'owner', 'usedExtraService')
            ->findOrFail($id);

        return view('vendor-sites.guest.booking-detail', compact('booking'));
    }

    public function profile(): View
    {
        $guest = Auth::guard('guest')->user();
        return view('vendor-sites.guest.profile', compact('guest'));
    }

    public function updateProfile(Request $request)
    {
        $guest = Auth::guard('guest')->user();

        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'nullable|string|max:255',
            'email' => 'required|email|unique:guest_accounts,email,' . $guest->id,
            'phone' => 'nullable|string|max:20',
            'profile_image' => 'nullable|image|max:2048',
            'bio' => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('profile_image')) {
            if ($guest->profile_image) {
                Storage::disk('public')->delete($guest->profile_image);
            }
            $validated['profile_image'] = $request->file('profile_image')->store('guests/profiles', 'public');
        }

        $guest->update($validated);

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

        $testimonial = Testimonial::create([
            'owner_id' => $guest->owner_id,
            'hotel_id' => $guest->hotel_id,
            'booking_id' => $booking->id,
            'guest_name' => $guest->full_name,
            'guest_email' => $guest->email,
            'rating' => $validated['rating'],
            'title' => $validated['title'],
            'review_text' => $validated['review_text'],
            'is_verified' => true,
        ]);

        return redirect()->back()->with('success', 'Review submitted! Thank you for your feedback.');
    }

    public function wishlist(): View
    {
        $guest = Auth::guard('guest')->user();
        // Assuming relationship 'wishlist' exists on GuestAccount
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
                 'owner_id' => $guest->owner_id,
                 'hotel_id' => $guest->hotel_id,
                 'room_type_id' => $validated['room_type_id']
             ]);
        }

        return redirect()->back()->with('success', 'Added to wishlist');
    }
}
