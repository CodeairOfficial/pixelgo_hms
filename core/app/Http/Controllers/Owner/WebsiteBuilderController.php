<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\VendorWebsite;
use App\Models\VendorWebsiteSetting;
use App\Models\VendorWebsiteSection;
use App\Models\VendorWebsiteMenu;
use App\Models\NewsletterSubscriber;
use App\Models\BusinessOutlet;
use App\Models\WebsitePage;
use Illuminate\Http\Request;

class WebsiteBuilderController extends Controller
{
    private function getWebsiteSetting($ownerId)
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
        $pageTitle = 'Website Builder Dashboard';
        $owner = authOwner();
        $website = VendorWebsite::where('owner_id', $owner->id)->first();
        $settings = $this->getWebsiteSetting($owner->id);
        $outlets = BusinessOutlet::where('owner_id', $owner->id)->get();

        $stats = [
            'pages' => WebsitePage::where('owner_id', $owner->id)->count(),
            'modules' => $outlets->count(),
            'testimonials_pending' => 0,
            'sliders' => 0,
            'faqs' => 0,
            'brands' => 0,
            'total_visitors' => 0,
        ];

        return view('owner.website.dashboard', compact('pageTitle', 'website', 'settings', 'outlets', 'stats'));
    }

    public function settings()
    {
        $pageTitle = 'Website Settings & Branding Customizer';
        $owner = authOwner();
        $website = VendorWebsite::where('owner_id', $owner->id)->first();
        $settings = $this->getWebsiteSetting($owner->id);

        return view('owner.website.settings', compact('pageTitle', 'settings', 'website'));
    }

    public function updateSettings(Request $request)
    {
        $owner = authOwner();
        $settings = $this->getWebsiteSetting($owner->id);

        $request->validate([
            'logo_height' => 'required|integer|min:30|max:120',
            'utility_phone' => 'nullable|string|max:50',
            'utility_address' => 'nullable|string|max:255',
            'currency_code' => 'required|in:INR,USD,EUR,GBP',
            'footer_description' => 'nullable|string',
            'instructions' => 'nullable|array',
        ]);

        if ($request->hasFile('logo_light')) {
            $settings->logo_light = fileUploader($request->logo_light, getFilePath('logoIcon'));
        }
        if ($request->hasFile('logo_dark')) {
            $settings->logo_dark = fileUploader($request->logo_dark, getFilePath('logoIcon'));
        }

        $settings->update([
            'utility_bar_enabled' => $request->has('utility_bar_enabled'),
            'utility_phone' => $request->utility_phone,
            'utility_address' => $request->utility_address,
            'announcement_text' => $request->announcement_text,
            'currency_code' => $request->currency_code,
            'logo_height' => $request->logo_height,
            'footer_description' => $request->footer_description,
            'hotel_stay_instructions' => array_filter($request->input('instructions', [])),
            'mail_driver' => $request->input('mail_driver', 'platform_default'),
            'smtp_host' => $request->smtp_host,
            'smtp_port' => $request->smtp_port,
            'smtp_username' => $request->smtp_username,
            'smtp_password' => $request->smtp_password ? encrypt($request->smtp_password) : $settings->smtp_password,
            'smtp_encryption' => $request->smtp_encryption ?? 'tls',
            'from_address' => $request->from_address,
            'from_name' => $request->from_name,
        ]);

        $notify[] = ['success', 'Website Settings & Branding updated successfully!'];
        return back()->withNotify($notify);
    }

    public function sections()
    {
        $pageTitle = 'Landing Page Sections Customizer';
        $owner = authOwner();
        
        $sections = VendorWebsiteSection::where('owner_id', $owner->id)
            ->orderBy('sort_order', 'asc')
            ->get();

        if ($sections->isEmpty()) {
            $defaultKeys = [
                ['key' => 'hero', 'badge' => 'ROYAL PALACE EXPERIENCE', 'title' => 'Where Legends Live in Luxury', 'subtitle' => 'India\'s premier sea-facing palace residence since 1903.'],
                ['key' => 'offers', 'badge' => 'CURATED PRIVILEGES', 'title' => 'Exclusive Summer Privileges', 'subtitle' => 'Rolls Royce airport transfers, high tea & signature spa treatments.'],
                ['key' => 'legacy', 'badge' => 'ARCHITECTURAL CHRONICLE', 'title' => 'A Century of Royal Heritage', 'subtitle' => 'Discover the rich history behind the iconic Gateway of India landmark.'],
                ['key' => 'rooms', 'badge' => 'PALATIAL SUITES', 'title' => 'Tata Presidential & Royal Suites', 'subtitle' => 'Panoramic ocean views, 24-hr royal butler & Italian marble bath.'],
                ['key' => 'experiences', 'badge' => 'PALACE MOMENTS', 'title' => 'Immersive Royal Experiences', 'subtitle' => 'Ayurvedic spa, private yacht sunset cruises & Morimoto fine dining.'],
                ['key' => 'outlets', 'badge' => 'FINE DINING VENUES', 'title' => 'Wasabi & Bukhara Outlets', 'subtitle' => 'Michelin-starred Japanese dining and North-West frontier cuisine.'],
            ];

            foreach ($defaultKeys as $idx => $def) {
                VendorWebsiteSection::create([
                    'owner_id' => $owner->id,
                    'section_key' => $def['key'],
                    'badge_text' => $def['badge'],
                    'title' => $def['title'],
                    'subtitle' => $def['subtitle'],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }

            $sections = VendorWebsiteSection::where('owner_id', $owner->id)->orderBy('sort_order', 'asc')->get();
        }

        return view('owner.website.sections', compact('pageTitle', 'sections'));
    }

    public function updateSection(Request $request, $id)
    {
        $owner = authOwner();
        $section = VendorWebsiteSection::where('owner_id', $owner->id)->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'badge_text' => 'nullable|string|max:100',
        ]);

        if ($request->hasFile('primary_image')) {
            $section->primary_image = fileUploader($request->primary_image, getFilePath('websiteSection'));
        }

        $section->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'badge_text' => $request->badge_text,
            'body_content' => $request->body_content,
            'is_active' => $request->has('is_active'),
        ]);

        $notify[] = ['success', 'Section content updated dynamically!'];
        return back()->withNotify($notify);
    }

    public function menus()
    {
        $pageTitle = 'Multilevel Menu Builder with FontAwesome Icons';
        $owner = authOwner();
        
        $menus = VendorWebsiteMenu::where('owner_id', $owner->id)
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('owner.website.menus', compact('pageTitle', 'menus'));
    }

    public function storeMenu(Request $request)
    {
        $owner = authOwner();
        
        $request->validate([
            'title' => 'required|string|max:150',
            'target_value' => 'required|string|max:255',
            'icon_class' => 'nullable|string|max:100',
        ]);

        VendorWebsiteMenu::create([
            'owner_id' => $owner->id,
            'parent_id' => $request->parent_id,
            'menu_location' => $request->menu_location ?? 'header_offcanvas',
            'title' => $request->title,
            'link_type' => $request->link_type ?? 'spa_view',
            'target_value' => $request->target_value,
            'icon_class' => $request->icon_class,
            'is_active' => true,
        ]);

        $notify[] = ['success', 'Menu item added to multilevel tree!'];
        return back()->withNotify($notify);
    }

    public function subscribers()
    {
        $pageTitle = 'Privilege Club Newsletter Subscribers';
        $owner = authOwner();
        
        $subscribers = NewsletterSubscriber::where('owner_id', $owner->id)
            ->with('outlet')
            ->latest()
            ->paginate(20);

        return view('owner.website.subscribers', compact('pageTitle', 'subscribers'));
    }

    public function offers()
    {
        $pageTitle = 'Offers & Privileges Setup Manager';
        return view('owner.website.offers', compact('pageTitle'));
    }

    public function experiences()
    {
        $pageTitle = 'Immersive Royal Experiences Setup Manager';
        return view('owner.website.experiences', compact('pageTitle'));
    }

    public function stories()
    {
        $pageTitle = 'Heritage & Chronicles Setup Manager';
        return view('owner.website.stories', compact('pageTitle'));
    }

    public function outlets()
    {
        $pageTitle = 'Sister Outlets & Venues Showcase Manager';
        $owner = authOwner();
        $outlets = BusinessOutlet::where('owner_id', $owner->id)->get();
        return view('owner.website.outlets', compact('pageTitle', 'outlets'));
    }

    public function pagesIndex()
    {
        $pageTitle = 'Page Builder & Legal Governance Pages';
        $owner = authOwner();
        $pages = WebsitePage::where('owner_id', $owner->id)->get();
        return view('owner.website.pages.index', compact('pageTitle', 'pages'));
    }

    public function featuresIndex()
    {
        $pageTitle = 'Features & Amenities Manager';
        $owner = authOwner();
        $features = [];
        return view('owner.website.features.index', compact('pageTitle', 'features'));
    }
}
