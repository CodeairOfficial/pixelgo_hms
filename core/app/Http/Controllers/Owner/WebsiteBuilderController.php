<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\VendorWebsite;
use App\Models\VendorWebsiteModule;
use App\Models\VendorWebsiteModuleOutlet;
use App\Models\Template;
use App\Models\WebsitePage;
use App\Models\HotelFeature;
use App\Models\Testimonial;
use App\Models\WebsiteSlider;
use App\Models\WebsiteFaq;
use App\Models\WebsiteBrand;
use App\Models\SliderImage;
use App\Models\BusinessOutlet;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebsiteBuilderController extends Controller
{
    private $businessModules = ['hotel', 'restaurant', 'bar', 'banquet', 'resort'];

    public function index()
    {
        $pageTitle = 'Website Dashboard';
        $owner = authOwner();

        $website = VendorWebsite::where('owner_id', $owner->id)
            ->with(['activeModules.outlets.outlet'])
            ->first();

        if (!$website) {
            return redirect()->route('owner.website.setup');
        }

        $stats = $this->getWebsiteStats($owner, $website);

        return view('owner.website.dashboard', compact('pageTitle', 'website', 'stats'));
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

    public function settingsForm()
    {
        $pageTitle = 'Website Settings';
        $owner = authOwner();

        $website = VendorWebsite::firstOrCreate(
            ['owner_id' => $owner->id],
            ['is_active' => false]
        );

        $website->load(['activeModules.outlets.outlet', 'template']);
        $templates = Template::where('is_active', true)->get();

        $ownerBusinessModes = $owner->business_modes ?? [];
        $outletsByModule = [];
        foreach ($ownerBusinessModes as $mode) {
            $outletsByModule[$mode] = BusinessOutlet::where('owner_id', $owner->id)
                ->where('module', $mode)
                ->where('is_active', true)
                ->get();
        }

        return view('owner.website.settings', compact(
            'pageTitle', 'website', 'templates', 'ownerBusinessModes', 'outletsByModule'
        ));
    }

    public function updateSettings(Request $request)
    {
        $owner = authOwner();

        $website = VendorWebsite::where('owner_id', $owner->id)->firstOrFail();

        $validated = $request->validate([
            'template_id' => 'required|exists:templates,id',
            'is_active' => 'boolean',
            'allow_guest_booking' => 'boolean',
            'require_guest_login' => 'boolean',
            'enable_testimonials' => 'boolean',
            'enable_blog' => 'boolean',
            'enable_chat' => 'boolean',
            'logo_image' => 'nullable|image|max:2048',
            'favicon' => 'nullable|image|max:512',
            'primary_color' => 'nullable|string|regex:/#[0-9a-f]{6}/i',
            'secondary_color' => 'nullable|string|regex:/#[0-9a-f]{6}/i',
            'accent_color' => 'nullable|string|regex:/#[0-9a-f]{6}/i',
            'background_color' => 'nullable|string|regex:/#[0-9a-f]{6}/i',
            'text_color' => 'nullable|string|regex:/#[0-9a-f]{6}/i',
            'custom_css' => 'nullable|string|max:50000',
            'custom_js' => 'nullable|string|max:50000',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:500',
            'google_analytics_id' => 'nullable|string',
            'google_tag_manager_id' => 'nullable|string',
            'facebook_pixel_id' => 'nullable|string',
        ]);

        if ($request->hasFile('logo_image')) {
            if ($website->logo_image) {
                \Storage::disk('public')->delete($website->logo_image);
            }
            $validated['logo_image'] = $request->file('logo_image')->store('vendor-websites/logos', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($website->favicon) {
                \Storage::disk('public')->delete($website->favicon);
            }
            $validated['favicon'] = $request->file('favicon')->store('vendor-websites/favicons', 'public');
        }

        if ($request->hasFile('og_image')) {
            if ($website->og_image) {
                \Storage::disk('public')->delete($website->og_image);
            }
            $validated['og_image'] = $request->file('og_image')->store('vendor-websites/og', 'public');
        }

        $website->update($validated);

        $notify[] = ['success', 'Website settings updated successfully!'];
        return back()->withNotify($notify);
    }

    // ── Module Management ──────────────────────────────────────────────

    public function moduleUpdate(Request $request, $moduleId)
    {
        $module = VendorWebsiteModule::findOrFail($moduleId);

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
        $module = VendorWebsiteModule::findOrFail($moduleId);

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
            VendorWebsiteModule::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['status' => 'success']);
    }

    // ── Pages ──────────────────────────────────────────────────────────

    public function pagesIndex(Request $request)
    {
        $pageTitle = 'Website Pages';
        $owner = authOwner();

        $pages = WebsitePage::where('owner_id', $owner->id)
            ->when($request->module, fn($q, $m) => $q->where('module_type', $m))
            ->orderByDesc('created_at')
            ->paginate(20);

        $website = VendorWebsite::where('owner_id', $owner->id)->with('activeModules')->first();

        return view('owner.website.pages.index', compact('pageTitle', 'pages', 'website'));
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

    // ── Features ────────────────────────────────────────────────────

    public function featuresIndex()
    {
        $pageTitle = 'Features';
        $owner = authOwner();
        $features = HotelFeature::where('owner_id', $owner->id)->orderBy('position')->get();
        return view('owner.website.features.index', compact('pageTitle', 'features'));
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

    // ── Testimonials ────────────────────────────────────────────────────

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

    // ── Sliders ─────────────────────────────────────────────────────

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

    // ── FAQs ────────────────────────────────────────────────────────────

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

    // ── Brands ──────────────────────────────────────────────────────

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

    // ── Helpers ─────────────────────────────────────────────────────────

    private function getWebsiteStats($owner, $website)
    {
        return [
            'pages' => $website->pages()->count(),
            'testimonials_pending' => Testimonial::where('owner_id', $owner->id)->where('is_approved', false)->count(),
            'features' => HotelFeature::where('owner_id', $owner->id)->where('is_active', true)->count(),
            'sliders' => WebsiteSlider::where('owner_id', $owner->id)->count(),
            'faqs' => WebsiteFaq::where('owner_id', $owner->id)->count(),
            'brands' => WebsiteBrand::where('owner_id', $owner->id)->count(),
            'modules' => $website->activeModules()->count(),
            'total_visitors' => \Illuminate\Support\Facades\Schema::hasColumn('website_analytics', 'visitor_ip')
                ? \App\Models\WebsiteAnalytic::where('website_id', $website->id)->distinct('visitor_ip')->count()
                : (int) \App\Models\WebsiteAnalytic::where('hotel_id', $website->hotel_id ?? 0)->sum('unique_visitors'),
        ];
    }

    private function getHotelIdForOwner($owner)
    {
        $hotel = $owner->hotels()->first();
        return $hotel ? $hotel->id : null;
    }
}
