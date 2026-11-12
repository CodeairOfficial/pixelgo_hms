<?php

namespace App\Http\Controllers\VendorWebsite;

use App\Http\Controllers\Controller;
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

class PublicWebsiteController extends Controller
{
    private function getOwnerId()
    {
        return session()->get('tenant_owner_id') ?? 1;
    }

    private function getSettings($ownerId)
    {
        return VendorWebsiteSetting::firstOrCreate(
            ['owner_id' => $ownerId],
            [
                'business_model' => 'hotel',
                'utility_bar_enabled' => true,
                'currency_code' => 'INR',
                'logo_height' => 54,
                'mandatory_credit' => 'Designed & Engineered by PixelGo HMS OS',
                'mandatory_credit_url' => 'https://pixelgo.live',
                'hotel_stay_instructions' => [
                    "Original Govt photo ID / Passport & Visa is mandatory for check-in.",
                    "Complimentary royal buffet breakfast served 07:00 AM - 10:30 AM at Shamiana.",
                    "Smart elegant dress code applies at Bukhara Fine Dining and Aer Lounge."
                ]
            ]
        );
    }

    public function index()
    {
        $ownerId = $this->getOwnerId();
        $roomTypes = RoomType::where('owner_id', $ownerId)->get();
        if ($roomTypes->isEmpty()) {
            $roomTypes = RoomType::all();
        }
        $sections = VendorWebsiteSection::where('owner_id', $ownerId)->get();
        $settings = $this->getSettings($ownerId);

        return view('vendor-sites.home', compact('roomTypes', 'sections', 'settings'));
    }

    public function roomDetails($id)
    {
        $ownerId = $this->getOwnerId();
        $roomType = RoomType::where('owner_id', $ownerId)->find($id)
                    ?? RoomType::find($id)
                    ?? RoomType::first();
        $settings = $this->getSettings($ownerId);

        return view('vendor-sites.room_details', compact('roomType', 'settings'));
    }

    public function offers()
    {
        $ownerId = $this->getOwnerId();
        $coupons = Coupon::where('owner_id', $ownerId)->where('is_active', true)->get();
        $offerSection = VendorWebsiteSection::where('owner_id', $ownerId)->where('section_key', 'offers')->first();

        return view('vendor-sites.offers', compact('coupons', 'offerSection'));
    }

    public function stories()
    {
        $ownerId = $this->getOwnerId();
        $stories = VendorWebsiteSection::where('owner_id', $ownerId)->where('section_key', 'legacy')->get();

        return view('vendor-sites.stories', compact('stories'));
    }

    public function outlets()
    {
        $ownerId = $this->getOwnerId();
        $outlets = BusinessOutlet::where('owner_id', $ownerId)->where('is_active', true)->get();

        return view('vendor-sites.outlets', compact('outlets'));
    }

    public function experiences()
    {
        $ownerId = $this->getOwnerId();
        $experiences = VendorWebsiteSection::where('owner_id', $ownerId)->where('section_key', 'experiences')->get();

        return view('vendor-sites.experiences', compact('experiences'));
    }

    public function bookingKyc(Request $request)
    {
        $ownerId = $this->getOwnerId();
        $roomTypeId = $request->room_type_id ?? 1;
        $roomType = RoomType::where('owner_id', $ownerId)->find($roomTypeId) ?? RoomType::first();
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
        $ownerId = $this->getOwnerId();
        $guestData = $request->all();
        $roomTypeId = $request->room_type_id ?? 1;
        $roomType = RoomType::where('owner_id', $ownerId)->find($roomTypeId) ?? RoomType::first();

        $basePrice = $this->roomNightlyRate($roomType);
        [$gstRate, $gstAmount, $totalAmount] = $this->gstFor($ownerId, $basePrice);

        $guestData['total_amount'] = $totalAmount;
        $settings = $this->getSettings($ownerId);

        return view('vendor-sites.booking_checkout', compact('guestData', 'settings', 'roomType', 'basePrice', 'gstRate', 'gstAmount', 'totalAmount'));
    }

    public function bookingSummary(Request $request)
    {
        $ownerId = $this->getOwnerId();
        $bookingData = $request->all();
        $roomType = RoomType::where('owner_id', $ownerId)->find($request->room_type_id ?? 1) ?? RoomType::first();

        $basePrice = $this->roomNightlyRate($roomType);
        [$gstRate, $gstAmount, $totalAmount] = $this->gstFor($ownerId, $basePrice);

        // Group 5: the summary blade uses $bookingNumber, $booking, $frro
        // and $vendorWebsite, but this controller passed none of them, so
        // the page 500'd. Look the booking up by its ?ref= number.
        $bookingNumber = $request->query('ref') ?? $request->input('booking_number');
        $booking = null;
        if ($bookingNumber) {
            $booking = Booking::where('owner_id', $ownerId)
                ->where('booking_number', $bookingNumber)
                ->first();
        }
        if (!$bookingNumber && $booking) {
            $bookingNumber = $booking->booking_number;
        }
        $frro = $booking ? GuestFrroCompliance::where('booking_id', $booking->id)->first() : null;
        $vendorWebsite = VendorWebsite::where('owner_id', $ownerId)->with('hotel')->first();

        $bookingData['total_amount'] = $totalAmount;
        $settings = $this->getSettings($ownerId);

        return view('vendor-sites.booking_summary', compact('bookingData', 'settings', 'roomType', 'basePrice', 'gstRate', 'gstAmount', 'totalAmount', 'bookingNumber', 'booking', 'frro', 'vendorWebsite'));
    }

    public function page($slug)
    {
        $ownerId = $this->getOwnerId();
        $page = WebsitePage::where('owner_id', $ownerId)->where('slug', $slug)->first();
        if (!$page) {
            $page = (object) [
                'name' => ucfirst(str_replace('-', ' ', $slug)),
                'title' => ucfirst(str_replace('-', ' ', $slug)) . ' - Governance & Terms',
                'content' => '<p>Welcome to our official policy and governance statement. We adhere strictly to national hospitality standards, guest safety protocols, and transparent reservation guidelines.</p>'
            ];
        }

        return view('vendor-sites.pages', compact('page'));
    }
}
