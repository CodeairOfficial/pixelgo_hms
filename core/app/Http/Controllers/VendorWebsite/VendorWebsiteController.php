<?php

namespace App\Http\Controllers\VendorWebsite;

use App\Http\Controllers\Controller;
use App\Models\VendorWebsite;
use App\Models\VendorWebsiteModule;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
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

        return compact('sliders', 'features', 'testimonials', 'rooms');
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
        ];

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

        $roomTypes = RoomType::where('hotel_id', $hotel->id)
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
     * Booking page
     *
     * Group 10: $subdomain first - Laravel passes route params
     * positionally and the domain param precedes {room_id?} (see
     * roomDetail()).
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

        return view('theme::book', compact('pageTitle', 'website', 'roomType', 'hotel'));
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

        $page = \App\Models\WebsitePage::where('owner_id', $website->owner_id)
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $pageTitle = $page->seo_title ?: $page->title;

        return view('theme::page', compact('pageTitle', 'website', 'page'));
    }
}
