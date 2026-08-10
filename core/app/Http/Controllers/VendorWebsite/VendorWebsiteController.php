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

        if ($modules->isEmpty()) {
            return view('theme::index', [
                'pageTitle' => $website->seo_title ?? 'Welcome',
                'website' => $website,
            ]);
        }

        // If the first segment resolved to a module, show that module's page
        if ($activeModule) {
            return $this->modulePage($activeModule);
        }

        // Show landing page with all modules
        $pageTitle = $website->seo_title ?? 'Welcome to ' . $website->owner->fullname;

        return view('theme::index', compact('pageTitle', 'website', 'modules'));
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
            ->orderBy('fare')
            ->get();

        return view('theme::rooms', compact('pageTitle', 'website', 'roomTypes', 'hotel'));
    }

    /**
     * Single room detail
     */
    public function roomDetail($slug)
    {
        $website = $this->vendorContext->getWebsite();
        $hotel = $this->vendorContext->getHotel();

        if (!$hotel) abort(404);

        $roomType = RoomType::where('hotel_id', $hotel->id)
            ->where('slug', $slug)
            ->with(['images', 'amenities', 'bedType'])
            ->firstOrFail();

        $pageTitle = $roomType->name;

        return view('theme::room_detail', compact('pageTitle', 'website', 'roomType', 'hotel'));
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
     */
    public function book($roomId = null)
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
    public function page($slug)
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
