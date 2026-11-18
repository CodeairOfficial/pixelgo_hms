<?php

namespace App\Http\Controllers\VendorWebsite;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Guest\BookingController as GuestBookingController;
use App\Lib\TaxHelper;
use App\Models\RoomType;
use App\Models\BusinessOutlet;
use App\Models\VendorWebsiteSection;
use App\Models\VendorWebsiteSetting;
use App\Models\VendorWebsite;
use App\Models\HotelSetting;
use App\Models\Coupon;
use App\Models\Booking;
use App\Models\GuestFrroCompliance;
use App\Models\WebsitePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicWebsiteController extends Controller
{
    /**
     * Group 10 (W42): the owner comes ONLY from the tenant resolved
     * by GuestDomainMiddleware (session tenant_owner_id). The old
     * `?? 1` default silently served the demo owner's (Taj) content
     * on the main domain and cross-leaked it into every other vendor's
     * site. With no tenant there is no vendor site — every action
     * below 404s instead of inventing one.
     */
    private function getOwnerId(): ?int
    {
        $id = session()->get('tenant_owner_id');
        return $id ? (int) $id : null;
    }

    private function requireOwnerId(): int
    {
        $ownerId = $this->getOwnerId();
        if (!$ownerId) {
            abort(404);
        }
        return $ownerId;
    }

    /**
     * Group 10 (W42): the old getSettings() firstOrCreate()d a row
     * seeded with Taj copy (Shamiana breakfast, Bukhara, Aer Lounge)
     * for EVERY owner that had no settings yet — fabricated content
     * written into the vendor's own settings table. Now it returns the
     * existing row, or a transient object with ONLY generic defaults
     * (currency, credit line, the govt-ID instruction). Nothing is
     * written, nothing is named after another hotel.
     */
    private function getSettings($ownerId)
    {
        $settings = VendorWebsiteSetting::where('owner_id', $ownerId)->first();
        if ($settings) {
            return $settings;
        }

        $transient = new VendorWebsiteSetting();
        $transient->owner_id = $ownerId;
        $transient->business_model = 'hotel';
        $transient->utility_bar_enabled = true;
        $transient->currency_code = 'INR';
        $transient->logo_height = 54;
        $transient->mandatory_credit = 'Designed & Engineered by PixelGo HMS OS';
        $transient->mandatory_credit_url = config('app.brand_url');
        $transient->hotel_stay_instructions = [
            'Original Govt photo ID / Passport & Visa is mandatory for check-in.',
        ];
        return $transient;
    }

    public function index()
    {
        $ownerId = $this->requireOwnerId();
        // Group 10 (W42): no RoomType::all() fallback. An owner with
        // no room types has an empty list — honest, not another
        // vendor's rooms.
        $roomTypes = RoomType::where('owner_id', $ownerId)->get();
        $sections = VendorWebsiteSection::where('owner_id', $ownerId)->get();
        $settings = $this->getSettings($ownerId);

        return view('vendor-sites.home', compact('roomTypes', 'sections', 'settings'));
    }

    public function roomDetails($id)
    {
        $ownerId = $this->requireOwnerId();
        // Group 10 (W41): scoped findOrFail. The old chain fell back
        // to ANY room type, then the first room type in the whole
        // database — a cross-owner leak and a fabricated page.
        $roomType = RoomType::where('owner_id', $ownerId)->findOrFail($id);
        $settings = $this->getSettings($ownerId);

        return view('vendor-sites.room_details', compact('roomType', 'settings'));
    }

    public function offers()
    {
        $ownerId = $this->requireOwnerId();
        $coupons = Coupon::where('owner_id', $ownerId)->where('is_active', true)->get();
        $offerSection = VendorWebsiteSection::where('owner_id', $ownerId)->where('section_key', 'offers')->first();

        return view('vendor-sites.offers', compact('coupons', 'offerSection'));
    }

    public function stories()
    {
        $ownerId = $this->requireOwnerId();
        $stories = VendorWebsiteSection::where('owner_id', $ownerId)->where('section_key', 'legacy')->get();

        return view('vendor-sites.stories', compact('stories'));
    }

    public function outlets()
    {
        $ownerId = $this->requireOwnerId();
        $outlets = BusinessOutlet::where('owner_id', $ownerId)->where('is_active', true)->get();

        return view('vendor-sites.outlets', compact('outlets'));
    }

    public function experiences()
    {
        $ownerId = $this->requireOwnerId();
        $experiences = VendorWebsiteSection::where('owner_id', $ownerId)->where('section_key', 'experiences')->get();

        return view('vendor-sites.experiences', compact('experiences'));
    }

    public function bookingKyc(Request $request)
    {
        $ownerId = $this->requireOwnerId();
        // Group 10 (W38): a real room type is required. The old
        // `?? 1` + RoomType::first() priced and sold a room the guest
        // never chose, from whichever owner owned id 1.
        $request->validate(['room_type_id' => 'required|integer|exists:room_types,id']);
        $roomType = RoomType::where('owner_id', $ownerId)->findOrFail($request->room_type_id);
        $settings = $this->getSettings($ownerId);

        return view('vendor-sites.booking_kyc', compact('roomType', 'settings'));
    }

    /**
     * Group 5: the real per-night price. RoomType has no `rate` column
     * (the old code read $roomType?->rate ?? 45000, so every room showed
     * a made-up Rs 45,000). The rate is daily_price, falling back to
     * base_price; 0 means no price is set, never a made-up number.
     */
    private function roomNightlyRate(?RoomType $roomType): float
    {
        if (!$roomType) {
            return 0.0;
        }
        return (float) ($roomType->daily_price ?? $roomType->base_price ?? 0);
    }

    /** GST for one night at this owner's hotel setting (18% in practice). */
    private function gstFor(int $ownerId, float $basePrice): array
    {
        $hotelSetting = HotelSetting::where('owner_id', $ownerId)->first();
        $gstRate = TaxHelper::computeRoomGstRate($basePrice, (float) ($hotelSetting->tax_percentage ?? 18));
        $gstAmount = $basePrice * $gstRate / 100;
        return [$gstRate, $gstAmount, $basePrice + $gstAmount];
    }

    public function bookingCheckout(Request $request)
    {
        $ownerId = $this->requireOwnerId();

        // Booking without login is NOT allowed (owner rule). The old
        // code passed guest_id=null into createPendingBooking, but the
        // live bookings.guest_id column is NOT NULL, so every checkout
        // POST died with a 500. Require the guest login first and pass
        // the real guest id, exactly like the main-domain guest flow.
        if (!Auth::guard('guest')->check()) {
            return redirect()->guest(route('vendor.guest.login'));
        }
        $guestId = Auth::guard('guest')->id();

        // Group 10 (W39): the KYC form now carries the stay (room,
        // dates, rooms) — the old form sent identity data only, so
        // this method could only price one night and create nothing.
        // The stay is validated and a real PENDING booking is created
        // (same creator as the main-domain guest flow); the checkout
        // blade pays for THAT booking through the real
        // BookingPaymentController flow.
        $request->validate([
            'room_type_id' => 'required|integer|exists:room_types,id',
            'checkin_date' => 'required|date',
            'checkout_date' => 'required|date|after_or_equal:checkin_date',
            'rooms' => 'required|integer|min:1|max:10',
            'guest_name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'nationality_type' => 'nullable|in:DOMESTIC,INTERNATIONAL',
        ]);

        $booking = GuestBookingController::createPendingBooking(
            [
                'booking_type' => 'daily',
                'room_type_id' => $request->room_type_id,
                'rooms' => (int) $request->rooms,
                'checkin_date' => $request->checkin_date,
                'checkout_date' => $request->checkout_date,
            ],
            [
                'name' => $request->guest_name,
                'email' => $request->email,
                'phone' => $request->mobile,
                'nationality_type' => $request->nationality_type ?? 'DOMESTIC',
            ],
            $ownerId,
            getCurrentHotelId(),
            $guestId,
            null
        );

        // FRRO Form C record for the compliance flow (the summary page
        // and the owner panel read it from here). Only the fields the
        // guest actually submitted are stored; nothing is invented.
        GuestFrroCompliance::create([
            'booking_id' => $booking->id,
            'nationality_type' => $request->nationality_type ?? 'DOMESTIC',
            'full_name' => $request->guest_name,
            'mobile_phone' => $request->mobile,
            'email_address' => $request->email,
            'passport_number' => $request->passport_number,
            'passport_expiry_date' => $request->passport_expiry_date ?: null,
            'country_of_citizenship' => $request->country_of_citizenship,
            'visa_number' => $request->visa_number,
            'port_of_entry_in_india' => $request->port_of_entry_in_india,
            'date_of_arrival_in_india' => $request->date_of_arrival_in_india ?: null,
            'address_in_home_country' => $request->address_in_home_country,
            'status' => 'pending',
        ]);

        session()->put('guest_booking_selection', [
            'booking_id' => $booking->id,
            'booking_number' => $booking->booking_number,
        ]);

        $roomType = RoomType::where('owner_id', $ownerId)->findOrFail($request->room_type_id);
        $guestData = $request->only(['guest_name', 'mobile', 'email', 'nationality_type']);
        $guestData['total_amount'] = (float) $booking->total_amount;
        $settings = $this->getSettings($ownerId);
        $basePrice = (float) $booking->booking_daily_price;
        $gstRate = (float) ($booking->contact_info->web_selection->gst_rate ?? 0);
        $gstAmount = (float) $booking->tax_charge;
        $totalAmount = (float) $booking->total_amount;

        return view('vendor-sites.booking_checkout', compact('guestData', 'settings', 'roomType', 'basePrice', 'gstRate', 'gstAmount', 'totalAmount', 'booking'));
    }

    public function bookingSummary(Request $request)
    {
        $ownerId = $this->requireOwnerId();

        // Group 10 (W40): the summary shows a REAL booking or 404s.
        // The old code priced one night, accepted a Razorpay payment
        // id (or the fabricated 'BK-TAJ-8812') as the booking ref, and
        // printed "Booking Confirmed!" + "is verified" unconditionally.
        $bookingNumber = $request->query('ref') ?? $request->input('booking_number');
        if (!$bookingNumber) {
            abort(404);
        }
        $booking = Booking::where('owner_id', $ownerId)
            ->where('booking_number', $bookingNumber)
            ->firstOrFail();

        // The numbers come from the booking row, never a fresh
        // one-night calc.
        $roomType = RoomType::where('owner_id', $ownerId)->find($booking->contact_info->web_selection->room_type_id ?? null);
        $basePrice = (float) $booking->booking_daily_price;
        $gstRate = (float) ($booking->contact_info->web_selection->gst_rate ?? 0);
        $gstAmount = (float) $booking->tax_charge;
        $totalAmount = (float) $booking->total_amount;
        $isConfirmed = (float) $booking->due_amount <= 0 && $booking->status === \App\Constants\Status::BOOKING_ACTIVE;

        $frro = GuestFrroCompliance::where('booking_id', $booking->id)->first();
        $vendorWebsite = VendorWebsite::where('owner_id', $ownerId)->with('hotel')->first();
        $settings = $this->getSettings($ownerId);

        return view('vendor-sites.booking_summary', compact('settings', 'roomType', 'basePrice', 'gstRate', 'gstAmount', 'totalAmount', 'bookingNumber', 'booking', 'frro', 'vendorWebsite', 'isConfirmed'));
    }

    public function page($slug)
    {
        $ownerId = $this->requireOwnerId();
        // Group 10 (W43/S18): a missing slug 404s, and only PUBLISHED
        // pages are served. The old code fabricated a "Governance &
        // Terms" page object for any slug, so every mistyped URL
        // rendered fake policy copy.
        $page = WebsitePage::where('owner_id', $ownerId)
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // The blade renders $pageTitle / $pageContent, not $page — the
        // old code passed a fabricated $page object and the blade fell
        // back to hardcoded Taj copy for every slug. Pass the real
        // page's title and content.
        return view('vendor-sites.pages', [
            'page' => $page,
            'pageTitle' => $page->title,
            'pageContent' => $page->content,
        ]);
    }
}
