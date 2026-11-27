<?php

namespace App\Http\Controllers\VendorWebsite;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Guest\BookingController as GuestBookingController;
use App\Lib\TaxHelper;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\BarItem;
use App\Models\EventVenue;
use App\Models\Hotel;
use App\Models\HotelSetting;
use App\Models\OwnerBusinessSetting;
use App\Models\ResortActivity;
use App\Models\ResortPackage;
use App\Models\Restaurant\RestaurantCategory;
use App\Models\Restaurant\RestaurantItem;
use App\Models\RoomType;
use App\Models\User;
use App\Models\VendorWebsite;
use App\Models\VendorWebsiteModule;
use App\Models\VendorWebsiteSection;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Services\VendorContext;

class VendorWebsiteController extends Controller
{
    protected $vendorContext;

    public function __construct(VendorContext $vendorContext)
    {
        $this->vendorContext = $vendorContext;
    }

    /**
     * Main landing page - shows all business models or redirects to primary
     */
    public function index()
    {
        $website = $this->vendorContext->getWebsite();
        if (!$website) {
            abort(404, 'Website not found');
        }

        $modules = $website->activeModules;
        $activeModule = $this->vendorContext->getActiveModule();

        // Group 10 (S19): theme::index reads $sliders/$features/
        // $testimonials/$rooms, but this method passed none of them —
        // the live vendor homepage 500d on the undefined variables.
        // Same queries as HomeController@index (which is unrouted;
        // this method IS the live homepage).
        $content = $this->homepageContent($website);

        if ($modules->isEmpty()) {
            // Group 10: the blade reads $modules unconditionally — the
            // old early return omitted it and the homepage warned on the
            // undefined variable for every module-less website.
            return view('theme::index', array_merge([
                'pageTitle' => $website->seo_title ?? 'Welcome',
                'website' => $website,
                'modules' => $modules,
            ], $content));
        }

        // If the first segment resolved to a module, show that module's page
        if ($activeModule) {
            return $this->modulePage($activeModule);
        }

        // Show landing page with all modules
        $pageTitle = $website->seo_title ?? 'Welcome to ' . $website->owner->fullname;

        return view('theme::index', array_merge(compact('pageTitle', 'website', 'modules'), $content));
    }

    /**
     * Homepage content for theme::index, mirroring
     * HomeController@index (unrouted) exactly.
     */
    private function homepageContent(VendorWebsite $website): array
    {
        $sliders = $website->sliders()
            ->where('slider_type', 'homepage')
            ->where('is_active', true)
            ->with('images')
            ->orderBy('position')
            ->get();

        $features = $website->features()
            ->where('is_active', true)
            ->orderBy('position')
            ->limit(6)
            ->get();

        $testimonials = $website->testimonials()
            ->where('featured', true)
            ->orderBy('featured_position')
            ->limit(5)
            ->get();

        $rooms = collect([]);
        if ($website->hotel) {
            $rooms = $website->hotel->roomTypes()
                ->where('status', 1)
                ->limit(3)
                ->get();
        }

        // §20.4 L4: the vendor CMS sections (hero/offers/legacy/rooms/
        // experiences/outlets) and the owner's real properties, so the
        // index hero is vendor content, never platform copy.
        $sections = VendorWebsiteSection::where('owner_id', $website->owner_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $ownerHotels = Hotel::where('owner_id', $website->owner_id)
            ->where('status', 1)
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->get();

        return compact('sliders', 'features', 'testimonials', 'rooms', 'sections', 'ownerHotels');
    }

    /**
     * Show a specific business module page
     */
    public function modulePage(VendorWebsiteModule $module)
    {
        $website = $this->vendorContext->getWebsite();

        $pageTitle = $module->section_name ?? ucfirst($module->module);
        $viewData = [
            'pageTitle' => $pageTitle,
            'website' => $website,
            'module' => $module,
            'outlets' => $module->outlet_list,
            'businessName' => $this->moduleBusinessName($website, $module),
        ];

        // Real menu/venue/activity data for the module's own property —
        // the theme blades previously rendered outlets only.
        if ($module->module === 'restaurant') {
            $viewData['menuCategories'] = RestaurantCategory::where('hotel_id', $module->hotel_id)
                ->where('is_active', true)->orderBy('name')->get();
            // price > 0 excludes seeded rows whose name is a bare price.
            $viewData['menuItems'] = RestaurantItem::where('hotel_id', $module->hotel_id)
                ->where('is_active', true)->where('price', '>', 0)
                ->with('group')->orderBy('category_id')->orderBy('name')->get();
        } elseif ($module->module === 'bar') {
            // Bar items carry no hotel_id in the seed, so scope by owner.
            $viewData['barItems'] = BarItem::where('owner_id', $website->owner_id)
                ->where('status', 1)->orderBy('category')->orderBy('name')->get();
        } elseif ($module->module === 'banquet') {
            $viewData['venues'] = EventVenue::where('hotel_id', $module->hotel_id)
                ->where('status', 1)->orderBy('capacity')->get();
        } elseif ($module->module === 'resort') {
            $viewData['resortActivities'] = ResortActivity::where('hotel_id', $module->hotel_id)
                ->active()->orderBy('name')->get();
            $viewData['resortPackages'] = ResortPackage::where('hotel_id', $module->hotel_id)
                ->active()->orderBy('price')->get();
            $viewData['resortRooms'] = RoomType::where('hotel_id', $module->hotel_id)
                ->where('status', 1)->orderBy('daily_price')->get();
        }

        $viewMap = [
            'hotel' => 'theme::hotel',
            'restaurant' => 'theme::restaurant',
            'bar' => 'theme::bar',
            'banquet' => 'theme::banquet',
            'resort' => 'theme::resort',
        ];

        $view = $viewMap[$module->module] ?? 'theme::index';

        if (!view()->exists($view)) {
            $view = 'theme::index';
        }

        return view($view, $viewData);
    }

    /**
     * §20.3: the business name for a module — the owner's per-module
     * setting first, then the module's property name.
     */
    private function moduleBusinessName($website, $module): ?string
    {
        $name = OwnerBusinessSetting::where('owner_id', $website->owner_id)
            ->where('module', $module->module)
            ->value('business_name');

        return $name ?: ($module->hotel?->name ?? null);
    }

    /**
     * §20.4 L3: the branches (outlets) of the module that owns this
     * property. Rooms and the book form select from exactly these —
     * never from another vendor or another module.
     */
    private function outletsForHotel($website, $hotel)
    {
        if (!$website || !$hotel) {
            return collect();
        }

        $module = $website->activeModules()->where('hotel_id', $hotel->id)->first();

        return $module ? $module->outlet_list : collect();
    }

    /**
     * Hotel / Rooms listing
     */
    public function rooms(Request $request)
    {
        $website = $this->vendorContext->getWebsite();
        $activeModule = $this->vendorContext->getActiveModule();
        $hotel = $this->vendorContext->getHotel();

        if (!$hotel) {
            abort(404, 'No hotel configured');
        }

        $pageTitle = 'Our Rooms';
        $outlets = $this->outletsForHotel($website, $hotel);

        $roomTypes = RoomType::where('hotel_id', $hotel->id)
            ->with('amenities') // rooms blade renders amenity titles (no N+1)
            ->when($request->outlet, fn($q, $v) => $q->where('outlet_id', $v))
            ->when($request->adults, fn($q, $v) => $q->where('total_adult', '>=', $v))
            ->when($request->children, fn($q, $v) => $q->where('total_child', '>=', $v))
            // Group 10 (S19): RoomType has no 'fare' column (only an
            // appended accessor), so orderBy('fare') 500d this page.
            ->orderBy('daily_price')
            // Group 10: every rooms blade iterates $rooms and calls
            // $rooms->links(), so this must be a paginator named $rooms,
            // not the plain collection the old code passed as $roomTypes.
            ->paginate(12);

        return view('theme::rooms', [
            'pageTitle' => $pageTitle,
            'website' => $website,
            'roomTypes' => $roomTypes,
            'rooms' => $roomTypes,
            'hotel' => $hotel,
            'outlets' => $outlets,
            'selectedOutlet' => $request->outlet,
        ]);
    }

    /**
     * Single room detail
     */
    /**
     * Single room detail.
     *
     * Group 10: Laravel passes route params to controller methods
     * POSITIONALLY (array_values), and the domain param ({subdomain} /
     * {domain}) precedes the path params — so $slug used to receive the
     * subdomain value ('g10test') and every detail page 404d. The domain
     * param must stay the first argument.
     */
    public function roomDetail($subdomain, $slug)
    {
        $website = $this->vendorContext->getWebsite();
        $hotel = $this->vendorContext->getHotel();

        if (!$hotel) abort(404);

        // Group 10 (S19): RoomType has no 'slug' column in the old
        // schema (added by the Group 10 migration + auto-set on the
        // model), the eager load named a 'bedType' relation that does
        // not exist, and the theme blade reads $room + $currentHotel
        // while this method passed $roomType + $hotel. All three made
        // /rooms/{slug} 500. The blade only uses the room type's
        // name/description/image/amenities, so the aliases are safe.
        $roomType = RoomType::where('hotel_id', $hotel->id)
            ->where('slug', $slug)
            ->with(['images', 'amenities'])
            ->firstOrFail();

        $pageTitle = $roomType->name;

        return view('theme::room_detail', [
            'pageTitle' => $pageTitle,
            'website' => $website,
            'roomType' => $roomType,
            'room' => $roomType,
            'hotel' => $hotel,
            'currentHotel' => $hotel,
        ]);
    }

    /**
     * About page
     */
    public function about()
    {
        $website = $this->vendorContext->getWebsite();
        $pageTitle = 'About Us';

        return view('theme::about', compact('pageTitle', 'website'));
    }

    /**
     * Contact page
     */
    public function contact()
    {
        $website = $this->vendorContext->getWebsite();
        $pageTitle = 'Contact Us';

        return view('theme::contact', compact('pageTitle', 'website'));
    }

    /**
     * S8 outlet selection: every active outlet of every active module
     * of this website, searchable (?q=), one selectable (?outlet=).
     * Single-property vendors skip this screen entirely.
     * shortcut: selection is carried as a query param to the homepage
     * / rooms list — it is not persisted per guest; store it on the
     * guest profile when outlet-scoped booking lands.
     */
    public function outlets(Request $request)
    {
        $website = $this->vendorContext->getWebsite();
        if (!$website) {
            abort(404, 'Website not found');
        }

        $outlets = collect();
        foreach ($website->activeModules as $module) {
            foreach ($module->outlet_list as $outlet) {
                $outlet->module_label = $module->label;
                $outlet->module_slug = $module->module;
                $outlets->push($outlet);
            }
        }

        if ($outlets->count() <= 1) {
            return redirect()->route('vendor.home');
        }

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $needle = strtolower($search);
            $outlets = $outlets->filter(
                fn ($o) => str_contains(strtolower($o->name ?? ''), $needle)
                    || str_contains(strtolower($o->city ?? ''), $needle)
                    || str_contains(strtolower($o->address ?? ''), $needle)
            )->values();
        }

        return view('vendor-sites.outlets', [
            'pageTitle' => 'Choose a Location',
            'website' => $website,
            'outlets' => $outlets,
            'selectedOutlet' => $request->query('outlet'),
            'search' => $search,
        ]);
    }

    /**
     * S27 search / availability results. Room availability reuses
     * Guest\BookingController::availableRoomCount (real BookedRoom
     * inventory, same check as /booking/availability); module rows
     * come from this website's active flags, never invented data.
     * No dates yet = the search form only; no matching rooms = the
     * No Result state.
     */
    public function search(Request $request)
    {
        $website = $this->vendorContext->getWebsite();
        $hotel = $this->vendorContext->getHotel();
        if (!$hotel) {
            abort(404, 'No hotel configured');
        }

        $checkin = $request->query('checkin');
        $checkout = $request->query('checkout');
        $adults = max(1, (int) ($request->query('adults', 1) ?: 1));
        $outletId = $request->query('outlet') ?: null;

        $results = null;
        $noResult = false;
        $dateError = null;

        if ($checkin && $checkout) {
            $checkIn = Carbon::parse($checkin);
            $checkOut = Carbon::parse($checkout);
            if ($checkOut->lte($checkIn)) {
                $dateError = 'Check-out must be after check-in.';
            } else {
                $rangeEnd = $checkOut->copy()->subDay();
                $checker = new GuestBookingController;
                $roomTypes = RoomType::where('hotel_id', $hotel->id)
                    ->where('status', 1)
                    ->where('total_adult', '>=', $adults)
                    ->when($outletId, fn ($q) => $q->where('outlet_id', $outletId))
                    ->orderBy('daily_price')
                    ->get();

                $rooms = [];
                foreach ($roomTypes as $roomType) {
                    $rooms[] = [
                        'roomType' => $roomType,
                        'available' => $checker->availableRoomCount($roomType, 'daily', $checkIn, $checkOut, $rangeEnd),
                    ];
                }

                $activeModules = $website->activeModules;
                $modules = [];
                foreach (['hotel', 'restaurant', 'bar', 'banquet', 'resort'] as $module) {
                    $found = $activeModules->firstWhere('module', $module);
                    $modules[] = [
                        'module' => $module,
                        'label' => $found?->label ?? ucfirst($module),
                        'active' => (bool) $found,
                    ];
                }

                $results = ['rooms' => $rooms, 'modules' => $modules];
                $noResult = empty($rooms);
            }
        }

        return view('theme::search', [
            'pageTitle' => 'Search Availability',
            'website' => $website,
            'hotel' => $hotel,
            'outlets' => $this->outletsForHotel($website, $hotel),
            'selectedOutlet' => $outletId,
            'checkin' => $checkin,
            'checkout' => $checkout,
            'adults' => $adults,
            'results' => $results,
            'noResult' => $noResult,
            'dateError' => $dateError,
        ]);
    }

    /**
     * Booking page
     *
     * Group 10: $subdomain first - Laravel passes route params
     * positionally and the domain param precedes {room_id?} (see
     * roomDetail()).
     *
     * S12: this is the real booking entry, not a stub. With a room it
     * shows the room, a 1-night price breakup (nightly fare, discount,
     * GST at the tiered rate — the exact total is priced server-side
     * when the selection is saved), the logged-in guest's details
     * prefilled, and the booking form that posts to the real
     * Guest\BookingController::saveSelection flow (anonymous guests
     * get their selection stashed, log in, and resume at checkout).
     * A selection already in the session shows its real pending
     * booking + a Continue to Checkout link. Without a room it stays
     * the room search form.
     */
    public function book($subdomain, $roomId = null)
    {
        $website = $this->vendorContext->getWebsite();
        $hotel = $this->vendorContext->getHotel();
        $pageTitle = 'Book Now';

        $roomType = null;
        if ($roomId) {
            $roomType = RoomType::where('hotel_id', $hotel?->id)->findOrFail($roomId);
        }

        $outlets = $this->outletsForHotel($website, $hotel);
        $guest = Auth::guard('guest')->user();

        $pendingBooking = null;
        $selection = session('guest_booking_selection');
        if ($roomType && $selection && (int) ($selection['room_type_id'] ?? 0) === $roomType->id) {
            $pendingBooking = Booking::where('id', $selection['booking_id'] ?? 0)
                ->where('status', Status::BOOKING_PENDING)
                ->first();
        }

        $nightly = 0.0;
        $discount = 0.0;
        $gstRate = 0.0;
        if ($roomType) {
            $nightly = (float) $roomType->daily_price;
            $discount = (float) ($roomType->discount ?? 0);
            $hotelSetting = HotelSetting::where('owner_id', $website->owner_id)->first();
            $gstRate = TaxHelper::computeRoomGstRate($nightly, (float) ($hotelSetting->tax_percentage ?? 18));
        }

        return view('theme::book', [
            'pageTitle' => $pageTitle,
            'website' => $website,
            'roomType' => $roomType,
            'hotel' => $hotel,
            'outlets' => $outlets,
            'selectedOutlet' => request('outlet'),
            'guest' => $guest,
            'pendingBooking' => $pendingBooking,
            'selection' => $selection,
            'nightly' => $nightly,
            'discount' => $discount,
            'gstRate' => $gstRate,
        ]);
    }

    /**
     * §20.4 L2: guest booking-request form for the non-room models
     * (restaurant / bar / banquet). Hotel + resort keep the rooms flow
     * and are redirected there — this route is not for them.
     */
    public function moduleBook($subdomain, $module)
    {
        $website = $this->vendorContext->getWebsite();

        // Simplification round 1: booking without an account is the
        // default. Only a hotel that turned on "Require ID Check Before
        // Booking" still sends the guest to log in first; redirect()
        // ->guest() keeps the booking URL as the intended destination.
        if (!Auth::guard('guest')->check() && $this->hotelRequiresIdBeforeBooking($website)) {
            return redirect()->guest(route('vendor.guest.login'));
        }

        $activeModule = $this->resolveBookableModule($website, $module);

        return view('theme::module_book', $this->moduleBookViewData($website, $activeModule));
    }

    /**
     * §20.4 L2: stores the request as a real BookingRequest row
     * (owner_id, module hotel, requested date, party size, contact_info
     * JSON with module/outlet/time/contact, status pending). The owner
     * already manages these in the panel (ManageBookingRequestController:
     * list / approve / cancel). No new table, no migration.
     * shortcut: no payment and no availability check — the owner
     * confirms manually, and the confirmation page says so.
     */
    public function storeModuleBooking(Request $request, $subdomain, $module)
    {
        $website = $this->vendorContext->getWebsite();

        // Simplification round 1: no account needed to book. Only a
        // hotel that turned on "Require ID Check Before Booking" still
        // requires a logged-in guest with an approved ID check.
        if (!Auth::guard('guest')->check() && $this->hotelRequiresIdBeforeBooking($website)) {
            return redirect()->guest(route('vendor.guest.login'));
        }

        $activeModule = $this->resolveBookableModule($website, $module);
        $outletIds = $activeModule->outlet_list->pluck('id')->all();

        $validated = $request->validate([
            'outlet_id' => ['required', 'integer', Rule::in($outletIds)],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'string', 'max:10'],
            'party_size' => ['required', 'integer', 'min:1', 'max:200'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $outlet = \App\Models\BusinessOutlet::findOrFail($validated['outlet_id']);

        // No-account booking: the request still needs a user row, because
        // owner approval builds the Booking from $bookingRequest->user.
        // Reuse the guest's own record when they booked before; otherwise
        // create a passwordless guest record from the name, phone and
        // email they just gave. It has a random password nobody knows,
        // so it can never be logged into until the guest claims it
        // through the normal forgot-password flow.
        $guestId = Auth::guard('guest')->id();
        if (!$guestId) {
            $guestId = $this->resolveGuestCheckoutUser(
                $validated['name'],
                $validated['phone'],
                $validated['email']
            )->id;
        }

        $bookingRequest = new BookingRequest();
        $bookingRequest->owner_id = $website->owner_id;
        $bookingRequest->booking_id = 0;
        $bookingRequest->user_id = $guestId;
        $bookingRequest->total_adult = (int) $validated['party_size'];
        $bookingRequest->total_child = 0;
        $bookingRequest->check_in = $validated['date'];
        $bookingRequest->check_out = $validated['date'];
        $bookingRequest->total_amount = 0;
        $bookingRequest->contact_info = json_encode([
            'module' => $module,
            'module_label' => $activeModule->label,
            'outlet_id' => $outlet->id,
            // Guest-facing name is the branch name. display_name prefers
            // the legal business_name, which is identical for every
            // branch of a vendor (see §21.4).
            'outlet_name' => $outlet->name,
            'time' => $validated['time'],
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'notes' => $validated['notes'] ?? null,
            'source' => 'guest-website',
            'guest_checkout' => true,
            'kyc_deferred_to_checkin' => true,
        ]);
        $bookingRequest->status = Status::BOOKING_REQUEST_PENDING;
        $bookingRequest->save();

        return view(
            'theme::module_book',
            array_merge(
                $this->moduleBookViewData($website, $activeModule),
                ['bookingRequest' => $bookingRequest, 'pageTitle' => 'Request received']
            )
        );
    }

    /**
     * Simplification round 1: the per-hotel strict switch. True only
     * when the owner turned on "Require ID Check Before Booking" for
     * this hotel. Default (off) means guests book and pay first and
     * the ID check happens at check-in.
     */
    private function hotelRequiresIdBeforeBooking($website): bool
    {
        $setting = HotelSetting::where('owner_id', $website->owner_id)->first();

        return (bool) ($setting->kyc_required_for_booking ?? false);
    }

    /**
     * Find the guest's own user record by email or phone, or create a
     * passwordless guest record from the booking form details. The
     * record exists so owner approval (which builds the Booking from
     * the request's user) keeps working for no-account bookings.
     */
    private function resolveGuestCheckoutUser(string $name, string $phone, string $email): User
    {
        $user = User::where('email', strtolower($email))->first()
            ?? User::where('mobile', $phone)->first();
        if ($user) {
            return $user;
        }

        $parts = preg_split('/\s+/', trim($name), 2);
        $base = 'guest_' . preg_replace('/\D/', '', $phone);
        $username = $base;
        $suffix = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base . '_' . $suffix++;
        }

        $user = new User();
        $user->firstname = $parts[0] !== '' ? $parts[0] : 'Guest';
        $user->lastname = $parts[1] ?? '';
        $user->username = $username;
        $user->email = strtolower($email);
        $user->mobile = $phone;
        $user->password = Hash::make(Str::random(32));
        $user->status = Status::USER_ACTIVE;
        $user->save();

        return $user;
    }

    /**
     * Only an ACTIVE restaurant/bar/banquet module of THIS website can
     * be booked here. Anything else (hotel, resort, inactive, another
     * vendor's module) 404s — never falls through to another module.
     */
    private function resolveBookableModule($website, string $module)
    {
        if (!in_array($module, ['restaurant', 'bar', 'banquet'], true)) {
            abort(404);
        }

        $activeModule = $website->activeModules()->byModule($module)->first();

        if (!$activeModule) {
            abort(404);
        }

        return $activeModule;
    }

    private function moduleBookViewData($website, $module): array
    {
        return [
            'pageTitle' => 'Book — ' . $module->label,
            'website' => $website,
            'module' => $module,
            'outlets' => $module->outlet_list,
            'selectedOutlet' => request('outlet'),
            'businessName' => $this->moduleBusinessName($website, $module),
        ];
    }

    /**
     * Guest login page
     */
    public function guestLogin()
    {
        $website = $this->vendorContext->getWebsite();
        $pageTitle = 'Guest Login';

        return view('vendor-sites.guest.login', compact('pageTitle', 'website'));
    }

    /**
     * Guest registration page
     */
    public function guestRegister()
    {
        $website = $this->vendorContext->getWebsite();
        $pageTitle = 'Guest Register';

        return view('vendor-sites.guest.register', compact('pageTitle', 'website'));
    }

    /**
     * CMS page
     */
    // Group 10: $subdomain first — Laravel passes route params
    // positionally and the domain param precedes {slug} (see roomDetail()).
    public function page($subdomain, $slug)
    {
        $website = $this->vendorContext->getWebsite();

        // No vendor website resolves for this host (e.g. the bare main
        // domain): a CMS page cannot exist here — 404, never a 500 on
        // a null $website->owner_id.
        if (!$website) {
            abort(404);
        }

        $page = \App\Models\WebsitePage::where('owner_id', $website->owner_id)
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $pageTitle = $page->seo_title ?: $page->title;

        return view('theme::page', compact('pageTitle', 'website', 'page'));
    }
}
