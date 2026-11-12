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
use App\Rules\FileTypeValidate;
use App\Models\VendorWebsiteModuleOutlet;
use App\Models\VendorWebsiteModule;
use App\Models\SliderImage;
use App\Models\WebsiteBrand;
use App\Models\WebsiteFaq;
use App\Models\WebsiteSlider;
use App\Models\Testimonial;
use App\Models\HotelFeature;
use App\Models\Template;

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
                // §20.4 L5: seed ONLY the generic instruction. The old
                // defaults named another hotel's restaurants (Shamiana,
                // Bukhara, Aer) and were written into every new vendor's
                // own settings row (firstOrCreate).
                'hotel_stay_instructions' => [
                    "Original Govt photo ID / Passport & Visa is mandatory for check-in.",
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
            // Group 10 (S2): real visitor count from the analytics
            // table; 0 until visit tracking writes rows (see the API
            // controller for the same note).
            'total_visitors' => (int) \App\Models\WebsiteAnalytic::where('owner_id', $owner->id)
                ->when($website?->hotel_id, fn ($q, $hotelId) => $q->where('hotel_id', $hotelId))
                ->sum('unique_visitors'),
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


    public function setupForm()
    {
        $pageTitle = 'Setup Your Website';
        $owner = authOwner();

        $website = VendorWebsite::where('owner_id', $owner->id)->first();
        if ($website) {
            return redirect()->route('owner.website.dashboard');
        }

        $businessModes = $owner->business_modes ?? [];
        $templates = Template::where('is_active', true)->get();

        $outletsByModule = [];
        foreach ($businessModes as $mode) {
            $outletsByModule[$mode] = BusinessOutlet::where('owner_id', $owner->id)
                ->where('module', $mode)
                ->where('is_active', true)
                ->get();
        }

        return view('owner.website.setup', compact('pageTitle', 'businessModes', 'templates', 'outletsByModule'));
    }

    public function storeSetup(Request $request)
    {
        $owner = authOwner();
        $businessModes = $owner->business_modes ?? [];

        $rules = [
            'subdomain' => 'required|alpha_dash|unique:vendor_websites,subdomain|min:3|max:30',
            'template_id' => 'required|exists:templates,id',
            'website_name' => 'required|string|max:255',
        ];

        foreach ($businessModes as $mode) {
            $rules["modules.{$mode}.enabled"] = 'sometimes|boolean';
            $rules["modules.{$mode}.outlets"] = 'sometimes|array';
            $rules["modules.{$mode}.outlets.*"] = 'exists:business_outlets,id';
        }

        $request->validate($rules);

        // Create Website
        $website = VendorWebsite::create([
            'owner_id' => $owner->id,
            'website_type' => 'unified',
            'template_id' => $request->template_id,
            'domain_type' => 'subdomain',
            'subdomain' => $request->subdomain,
            'is_active' => true,
            'seo_title' => $request->website_name,
        ]);

        // Create modules for each enabled business model
        $sortOrder = 0;
        foreach ($businessModes as $mode) {
            $moduleConfig = $request->input("modules.{$mode}", []);
            $isEnabled = $moduleConfig['enabled'] ?? true;

            if (!$isEnabled) continue;

            $module = VendorWebsiteModule::create([
                'website_id' => $website->id,
                'module' => $mode,
                'is_active' => $isEnabled,
                'sort_order' => $sortOrder++,
                'section_name' => ucfirst($mode),
                'section_slug' => $mode,
            ]);

            // Link outlets
            $outletIds = $moduleConfig['outlets'] ?? [];
            $outletSortOrder = 0;
            foreach ($outletIds as $outletId) {
                VendorWebsiteModuleOutlet::create([
                    'website_module_id' => $module->id,
                    'outlet_id' => $outletId,
                    'is_primary' => ($outletSortOrder === 0),
                    'sort_order' => $outletSortOrder++,
                ]);
            }
        }

        // Link tenant custom domain if exists
        $tenantDomain = \App\Models\TenantCustomDomain::where('vendor_id', $owner->id)->first();
        if ($tenantDomain) {
            $tenantDomain->update(['vendor_id' => $owner->id]);
        }

        $notify[] = ['success', 'Website created successfully! Configure it below.'];
        return redirect()->route('owner.website.settings')->withNotify($notify);
    }

    /**
     * §20.4 L5 (IDOR fix): a website module may only be edited through
     * the authenticated owner's own website. The old findOrFail($id)
     * let any logged-in owner edit any vendor's module by id.
     */
    private function ownModule(int $moduleId)
    {
        return VendorWebsiteModule::whereHas('website', function ($q) {
            $q->where('owner_id', authOwner()->id);
        })->findOrFail($moduleId);
    }

    public function moduleUpdate(Request $request, $moduleId)
    {
        $module = $this->ownModule((int) $moduleId);

        $validated = $request->validate([
            'is_active' => 'boolean',
            'section_name' => 'nullable|string|max:255',
            'section_slug' => 'nullable|alpha_dash|max:50',
            'section_description' => 'nullable|string|max:1000',
            'hero_image' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('hero_image')) {
            if ($module->hero_image) {
                \Storage::disk('public')->delete($module->hero_image);
            }
            $validated['hero_image'] = $request->file('hero_image')->store('vendor-websites/hero', 'public');
        }

        $module->update($validated);

        $notify[] = ['success', 'Module section updated successfully!'];
        return back()->withNotify($notify);
    }

    public function moduleOutletSync(Request $request, $moduleId)
    {
        $module = $this->ownModule((int) $moduleId);

        $request->validate([
            'outlets' => 'required|array',
            'outlets.*' => 'exists:business_outlets,id',
        ]);

        $module->outlets()->delete();

        $sortOrder = 0;
        foreach ($request->outlets as $index => $outletId) {
            VendorWebsiteModuleOutlet::create([
                'website_module_id' => $module->id,
                'outlet_id' => $outletId,
                'is_primary' => ($index === 0),
                'sort_order' => $sortOrder++,
            ]);
        }

        $notify[] = ['success', 'Module outlets updated successfully!'];
        return back()->withNotify($notify);
    }

    public function moduleReorder(Request $request)
    {
        $request->validate([
            'modules' => 'required|array',
            'modules.*.id' => 'required|exists:vendor_website_modules,id',
            'modules.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->modules as $item) {
            // §20.4 L5: same owner scoping as moduleUpdate — a reorder
            // must not touch another vendor's modules.
            VendorWebsiteModule::whereHas('website', function ($q) {
                $q->where('owner_id', authOwner()->id);
            })->where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['status' => 'success']);
    }

    public function createPageForm()
    {
        $pageTitle = 'Create Page';
        $owner = authOwner();
        $website = VendorWebsite::where('owner_id', $owner->id)->with('activeModules')->first();

        return view('owner.website.pages.create', compact('pageTitle', 'website'));
    }

    public function storePage(Request $request)
    {
        $owner = authOwner();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|alpha_dash|max:255|unique:website_pages,slug',
            'content' => 'required|string',
            'module_type' => 'nullable|string|in:hotel,restaurant,bar,banquet,resort',
            'featured_image' => 'nullable|image|max:2048',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'display_in_menu' => 'boolean',
            'is_published' => 'boolean',
        ]);

        $website = VendorWebsite::where('owner_id', $owner->id)->first();

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('website-pages', 'public');
        }

        WebsitePage::create([
            'owner_id' => $owner->id,
            'hotel_id' => $website?->hotel_id,
            'title' => $validated['title'],
            'slug' => $validated['slug'] ?: Str::slug($validated['title']),
            'content' => $validated['content'],
            'module_type' => $validated['module_type'] ?? null,
            'featured_image' => $validated['featured_image'] ?? null,
            'seo_title' => $validated['seo_title'] ?? null,
            'seo_description' => $validated['seo_description'] ?? null,
            'display_in_menu' => $validated['display_in_menu'] ?? false,
            'is_published' => $validated['is_published'] ?? true,
        ]);

        $notify[] = ['success', 'Page created successfully!'];
        return redirect()->route('owner.website.pages.index')->withNotify($notify);
    }

    public function editPageForm($id)
    {
        $pageTitle = 'Edit Page';
        $owner = authOwner();
        $page = WebsitePage::where('owner_id', $owner->id)->findOrFail($id);
        $website = VendorWebsite::where('owner_id', $owner->id)->with('activeModules')->first();

        return view('owner.website.pages.edit', compact('pageTitle', 'page', 'website'));
    }

    public function updatePage(Request $request, $id)
    {
        $owner = authOwner();
        $page = WebsitePage::where('owner_id', $owner->id)->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|alpha_dash|max:255|unique:website_pages,slug,' . $id,
            'content' => 'required|string',
            'module_type' => 'nullable|string|in:hotel,restaurant,bar,banquet,resort',
            'featured_image' => 'nullable|image|max:2048',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'display_in_menu' => 'boolean',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('featured_image')) {
            if ($page->featured_image) {
                \Storage::disk('public')->delete($page->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('website-pages', 'public');
        }

        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['title']);
        $page->update($validated);

        $notify[] = ['success', 'Page updated successfully!'];
        return redirect()->route('owner.website.pages.index')->withNotify($notify);
    }

    public function deletePage($id)
    {
        $owner = authOwner();
        $page = WebsitePage::where('owner_id', $owner->id)->findOrFail($id);

        if ($page->featured_image) {
            \Storage::disk('public')->delete($page->featured_image);
        }

        $page->delete();

        $notify[] = ['success', 'Page deleted successfully!'];
        return back()->withNotify($notify);
    }

    public function storeFeature(Request $request)
    {
        $owner = authOwner();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'position' => 'nullable|integer',
            'module_type' => 'nullable|string|in:hotel,restaurant,bar,banquet,resort',
        ]);

        HotelFeature::create([
            'owner_id' => $owner->id,
            'hotel_id' => $this->getHotelIdForOwner($owner),
            'name' => $validated['name'],
            'icon' => $validated['icon'] ?? 'las la-check',
            'description' => $validated['description'] ?? '',
            'position' => $validated['position'] ?? 0,
            'is_active' => true,
        ]);

        $notify[] = ['success', 'Feature added successfully!'];
        return back()->withNotify($notify);
    }

    public function updateFeature(Request $request, $id)
    {
        $owner = authOwner();
        $feature = HotelFeature::where('owner_id', $owner->id)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'position' => 'nullable|integer',
        ]);

        $feature->update($validated);

        $notify[] = ['success', 'Feature updated successfully!'];
        return back()->withNotify($notify);
    }

    public function deleteFeature($id)
    {
        $owner = authOwner();
        HotelFeature::where('owner_id', $owner->id)->where('id', $id)->delete();

        $notify[] = ['success', 'Feature deleted successfully!'];
        return back()->withNotify($notify);
    }

    public function testimonialsIndex()
    {
        $pageTitle = 'Testimonials';
        $owner = authOwner();
        $testimonials = Testimonial::where('owner_id', $owner->id)->orderByDesc('created_at')->paginate(20);
        return view('owner.website.testimonials.index', compact('pageTitle', 'testimonials'));
    }

    public function storeTestimonial(Request $request)
    {
        $owner = authOwner();
        $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'nullable|email|max:255',
            'title' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string',
        ]);

        $testimonial = new Testimonial();
        $testimonial->owner_id = $owner->id;
        $testimonial->hotel_id = $this->getHotelIdForOwner($owner) ?: 0;
        $testimonial->outlet_id = getCurrentOutletId() ?: 0;
        $testimonial->guest_name = $request->guest_name;
        $testimonial->guest_email = $request->guest_email;
        $testimonial->title = $request->title;
        $testimonial->rating = $request->rating;
        $testimonial->review_text = $request->review_text;
        $testimonial->is_approved = $request->has('is_approved') ? true : false;
        $testimonial->save();

        $notify[] = ['success', 'Testimonial created successfully!'];
        return back()->withNotify($notify);
    }

    public function updateTestimonial(Request $request, $id)
    {
        $owner = authOwner();
        $testimonial = Testimonial::where('owner_id', $owner->id)->findOrFail($id);
        
        $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'nullable|email|max:255',
            'title' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string',
        ]);

        $testimonial->guest_name = $request->guest_name;
        $testimonial->guest_email = $request->guest_email;
        $testimonial->title = $request->title;
        $testimonial->rating = $request->rating;
        $testimonial->review_text = $request->review_text;
        $testimonial->is_approved = $request->has('is_approved') ? true : false;
        $testimonial->save();

        $notify[] = ['success', 'Testimonial updated successfully!'];
        return back()->withNotify($notify);
    }

    public function approveTestimonial($id)
    {
        $owner = authOwner();
        $testimonial = Testimonial::where('owner_id', $owner->id)->findOrFail($id);
        $testimonial->update(['is_approved' => true]);

        $notify[] = ['success', 'Testimonial approved!'];
        return back()->withNotify($notify);
    }

    public function deleteTestimonial($id)
    {
        $owner = authOwner();
        Testimonial::where('owner_id', $owner->id)->where('id', $id)->delete();

        $notify[] = ['success', 'Testimonial deleted!'];
        return back()->withNotify($notify);
    }

    public function slidersIndex()
    {
        $pageTitle = 'Sliders';
        $owner = authOwner();
        $sliders = WebsiteSlider::where('owner_id', $owner->id)->with('images')->get();
        return view('owner.website.sliders.index', compact('pageTitle', 'sliders'));
    }

    public function storeSlider(Request $request)
    {
        $owner = authOwner();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'module_type' => 'nullable|string|in:hotel,restaurant,bar,banquet,resort',
        ]);

        WebsiteSlider::create([
            'owner_id' => $owner->id,
            'hotel_id' => $this->getHotelIdForOwner($owner),
            'name' => $validated['name'],
            'title' => $validated['title'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        $notify[] = ['success', 'Slider created! Now add images to it.'];
        return back()->withNotify($notify);
    }

    public function updateSlider(Request $request, $id)
    {
        $owner = authOwner();
        $slider = WebsiteSlider::where('owner_id', $owner->id)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $slider->update($validated);

        $notify[] = ['success', 'Slider updated successfully!'];
        return back()->withNotify($notify);
    }

    public function deleteSlider($id)
    {
        $owner = authOwner();
        $slider = WebsiteSlider::where('owner_id', $owner->id)->with('images')->findOrFail($id);

        foreach ($slider->images as $image) {
            if ($image->image) {
                \Storage::disk('public')->delete($image->image);
            }
        }

        $slider->delete();

        $notify[] = ['success', 'Slider deleted!'];
        return back()->withNotify($notify);
    }

    public function storeSliderImage(Request $request, $sliderId)
    {
        $owner = authOwner();
        $slider = WebsiteSlider::where('owner_id', $owner->id)->findOrFail($sliderId);

        $request->validate([
            'image' => 'nullable|image|max:4096',
            'video' => 'nullable|string|max:500',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'cta_button_text' => 'nullable|string|max:100',
            'cta_button_url' => 'nullable|url|max:500',
        ]);

        $data = [
            'slider_id' => $sliderId,
            'position' => SliderImage::where('slider_id', $sliderId)->max('position') + 1 ?? 0,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('sliders', 'public');
        }

        $data['video'] = $request->video;
        $data['title'] = $request->title;
        $data['description'] = $request->description;
        $data['cta_button_text'] = $request->cta_button_text;
        $data['cta_button_url'] = $request->cta_button_url;

        SliderImage::create($data);

        $notify[] = ['success', 'Image added to slider!'];
        return back()->withNotify($notify);
    }

    public function deleteSliderImage($id)
    {
        $image = SliderImage::findOrFail($id);

        if ($image->image) {
            \Storage::disk('public')->delete($image->image);
        }

        $image->delete();

        $notify[] = ['success', 'Image removed from slider!'];
        return back()->withNotify($notify);
    }

    public function faqIndex()
    {
        $pageTitle = 'FAQs';
        $owner = authOwner();
        $faqs = WebsiteFaq::where('owner_id', $owner->id)->orderBy('position')->get();
        return view('owner.website.faqs.index', compact('pageTitle', 'faqs'));
    }

    public function storeFaq(Request $request)
    {
        $owner = authOwner();

        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string|max:5000',
            'position' => 'nullable|integer',
            'module_type' => 'nullable|string|in:hotel,restaurant,bar,banquet,resort',
        ]);

        WebsiteFaq::create([
            'owner_id' => $owner->id,
            'hotel_id' => $this->getHotelIdForOwner($owner),
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'position' => $validated['position'] ?? 0,
            'is_active' => true,
        ]);

        $notify[] = ['success', 'FAQ added successfully!'];
        return back()->withNotify($notify);
    }

    public function updateFaq(Request $request, $id)
    {
        $owner = authOwner();
        $faq = WebsiteFaq::where('owner_id', $owner->id)->findOrFail($id);

        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string|max:5000',
            'position' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $faq->update($validated);

        $notify[] = ['success', 'FAQ updated successfully!'];
        return back()->withNotify($notify);
    }

    public function deleteFaq($id)
    {
        $owner = authOwner();
        WebsiteFaq::where('owner_id', $owner->id)->where('id', $id)->delete();

        $notify[] = ['success', 'FAQ deleted!'];
        return back()->withNotify($notify);
    }

    public function brandsIndex()
    {
        $pageTitle = 'Brands';
        $owner = authOwner();
        $brands = WebsiteBrand::where('owner_id', $owner->id)->orderBy('position')->get();
        return view('owner.website.brands.index', compact('pageTitle', 'brands'));
    }

    public function storeBrand(Request $request)
    {
        $owner = authOwner();

        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|max:2048',
            'position' => 'nullable|integer',
        ]);

        WebsiteBrand::create([
            'owner_id' => $owner->id,
            'hotel_id' => $this->getHotelIdForOwner($owner),
            'name' => $request->name,
            'image' => $request->file('image')->store('website-brands', 'public'),
            'position' => $request->position ?? 0,
            'is_active' => true,
        ]);

        $notify[] = ['success', 'Brand added successfully!'];
        return back()->withNotify($notify);
    }

    public function updateBrand(Request $request, $id)
    {
        $owner = authOwner();
        $brand = WebsiteBrand::where('owner_id', $owner->id)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'position' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            if ($brand->image) {
                \Storage::disk('public')->delete($brand->image);
            }
            $validated['image'] = $request->file('image')->store('website-brands', 'public');
        }

        $brand->update($validated);

        $notify[] = ['success', 'Brand updated successfully!'];
        return back()->withNotify($notify);
    }

    public function deleteBrand($id)
    {
        $owner = authOwner();
        $brand = WebsiteBrand::where('owner_id', $owner->id)->findOrFail($id);

        if ($brand->image) {
            \Storage::disk('public')->delete($brand->image);
        }

        $brand->delete();

        $notify[] = ['success', 'Brand deleted!'];
        return back()->withNotify($notify);
    }
}
