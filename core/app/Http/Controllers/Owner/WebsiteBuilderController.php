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
use Illuminate\Support\Str;
use App\Rules\FileTypeValidate;
use App\Models\VendorWebsiteModuleOutlet;
use App\Models\VendorWebsiteModule;
use App\Models\SliderImage;
use App\Models\WebsiteBrand;
use App\Models\WebsiteFaq;
use App\Models\WebsiteSlider;
use App\Models\Testimonial;
use App\Models\HotelFeature;
use App\Models\Hotel;
use App\Models\HotelSetting;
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

    /**
     * The vendor's first hotel: website->hotel_id first, else any hotel
     * the owner owns. (The old code called $this->getHotelIdForOwner(),
     * which was never defined anywhere — those store paths fatalled.)
     */
    private function ownHotelId($owner, $website = null)
    {
        $website = $website ?: VendorWebsite::where('owner_id', $owner->id)->first();
        return $website?->hotel_id ?: Hotel::where('owner_id', $owner->id)->value('id');
    }

    private function ownWebsite($owner)
    {
        return VendorWebsite::where('owner_id', $owner->id)->first();
    }

    /** Canonical CMS model types (wireframe S22). */
    private function modelTypes(): array
    {
        return ['hotel', 'restaurant', 'bar', 'banquet', 'resort'];
    }

    /**
     * Parse a page's stored content back into editor blocks.
     * Stored form is an HTML comment holding base64 JSON + the rendered
     * HTML (see blocksToContent): the public blades render the HTML
     * unchanged, the editor recovers the blocks from the comment.
     * Legacy plain-HTML / JSON-array content degrades to one block.
     */
    private function blocksFromContent(?string $content): array
    {
        $content = $content ?? '';
        if (preg_match('/<!--cms-blocks:([A-Za-z0-9+\/=]+)-->/', $content, $m)) {
            $decoded = json_decode(base64_decode($m[1]), true);
            if (is_array($decoded) && isset($decoded['blocks']) && is_array($decoded['blocks'])) {
                return $decoded['blocks'];
            }
        }
        $trimmed = trim($content);
        if (str_starts_with($trimmed, '[')) {
            $decoded = json_decode($trimmed, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        if ($trimmed === '') {
            return [];
        }
        return [['type' => 'html', 'data' => ['html' => $content]]];
    }

    /**
     * Render blocks to the HTML the public page blades already output.
     * shortcut: blocks live in content as comment+HTML, not a dedicated
     * column — upgrade to a blocks JSON column + a theme::page block
     * renderer if block querying/filtering is ever needed.
     */
    private function blocksToContent(array $blocks): string
    {
        $html = '';
        foreach ($blocks as $block) {
            $type = $block['type'] ?? 'text';
            $data = $block['data'] ?? [];
            if ($type === 'heading') {
                $level = in_array($data['level'] ?? 2, [2, 3], true) ? (int) $data['level'] : 2;
                $html .= '<h' . $level . '>' . e($data['text'] ?? '') . '</h' . $level . ">\n";
            } elseif ($type === 'text') {
                $html .= '<p>' . nl2br(e($data['text'] ?? '')) . "</p>\n";
            } elseif ($type === 'html') {
                $html .= ($data['html'] ?? '') . "\n";
            } elseif ($type === 'image') {
                $html .= '<p><img src="' . e($data['src'] ?? '') . '" alt="' . e($data['alt'] ?? '') . '" class="img-fluid rounded"></p>' . "\n";
            } elseif ($type === 'gallery') {
                $srcs = array_filter(array_map('trim', explode("\n", (string) ($data['srcs'] ?? ''))));
                $html .= '<div class="cms-gallery d-flex flex-wrap gap-2">';
                foreach ($srcs as $src) {
                    $html .= '<img src="' . e($src) . '" alt="" class="img-fluid rounded" style="max-width:220px;">';
                }
                $html .= "</div>\n";
            } elseif ($type === 'button') {
                $html .= '<p><a href="' . e($data['url'] ?? '#') . '" class="btn btn--primary">' . e($data['label'] ?? 'Learn more') . "</a></p>\n";
            }
        }
        $json = base64_encode(json_encode(['blocks' => array_values($blocks)]));
        return '<!--cms-blocks:' . $json . '-->' . "\n" . $html;
    }

    /** Normalise a stored image path to the URL the blades render. */
    private function mediaUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }
        if (str_starts_with($path, 'http') || str_starts_with($path, 'storage/') || str_starts_with($path, 'assets/')) {
            return asset($path);
        }
        return asset('storage/' . $path);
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
            'modules' => $website ? VendorWebsiteModule::where('website_id', $website->id)->count() : 0,
            'testimonials_pending' => Testimonial::where('owner_id', $owner->id)->where('is_approved', false)->count(),
            'sliders' => WebsiteSlider::where('owner_id', $owner->id)->count(),
            'faqs' => WebsiteFaq::where('owner_id', $owner->id)->count(),
            'brands' => WebsiteBrand::where('owner_id', $owner->id)->count(),
            // Group 10 (S2): real visitor count from the analytics
            // table; 0 until visit tracking writes rows (see the API
            // controller for the same note).
            'total_visitors' => (int) \App\Models\WebsiteAnalytic::where('owner_id', $owner->id)
                ->when($website?->hotel_id, fn ($q, $hotelId) => $q->where('hotel_id', $hotelId))
                ->sum('unique_visitors'),
        ];

        // S14: models ON x/5, live URL, recent activity (real rows only).
        $modules = $website ? VendorWebsiteModule::where('website_id', $website->id)->get() : collect();
        $modelsEnabled = $modules->where('is_active', true)->count();
        $modelsTotal = count($this->modelTypes());
        $liveUrl = $website?->getDomainUrl();
        $recentActivity = collect()
            ->merge(WebsitePage::where('owner_id', $owner->id)->latest('updated_at')->take(5)->get()
                ->map(fn ($p) => ['type' => 'Page', 'title' => $p->title, 'date' => $p->updated_at, 'url' => route('owner.website.pages.edit', $p->id)]))
            ->merge(Testimonial::where('owner_id', $owner->id)->latest('updated_at')->take(5)->get()
                ->map(fn ($t) => ['type' => 'Testimonial', 'title' => $t->title ?: $t->guest_name, 'date' => $t->updated_at, 'url' => route('owner.website.testimonials.index')]))
            ->sortByDesc('date')->take(5)->values();

        return view('owner.website.dashboard', compact('pageTitle', 'website', 'settings', 'outlets', 'stats', 'modelsEnabled', 'modelsTotal', 'liveUrl', 'recentActivity'));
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

    // ---- S15: CMS Edit Header (dedicated; settings page stays combined) ----
    // Live vendor header (vendor-sites/partials/header.blade.php) reads:
    // logo_light, logo_height, utility_bar_enabled, utility_phone,
    // utility_address, announcement_text + top-level VendorWebsiteMenu
    // rows (any location). It has NO login button, so there is no
    // "Show Login Button" field here — the header partial would need
    // one first (outside this controller's files).
    public function headerForm()
    {
        $pageTitle = 'Edit Header';
        $owner = authOwner();
        $website = $this->ownWebsite($owner);
        $settings = $this->getWebsiteSetting($owner->id);
        $navMenus = VendorWebsiteMenu::where('owner_id', $owner->id)
            ->whereNull('parent_id')->where('menu_location', 'header_offcanvas')
            ->orderBy('sort_order')->get();
        return view('owner.website.header', compact('pageTitle', 'website', 'settings', 'navMenus'));
    }

    public function updateHeader(Request $request)
    {
        $owner = authOwner();
        $settings = $this->getWebsiteSetting($owner->id);

        $request->validate([
            'logo_height' => 'required|integer|min:30|max:120',
            'utility_phone' => 'nullable|string|max:50',
            'utility_address' => 'nullable|string|max:255',
            'announcement_text' => 'nullable|string|max:255',
            'nav_visible' => 'nullable|array',
            'nav_visible.*' => 'integer|exists:vendor_website_menus,id',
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
            'logo_height' => $request->logo_height,
        ]);

        // Nav visibility: VendorWebsiteMenu.is_active already exists;
        // the live header lists top-level menus (it does not filter
        // is_active yet — that filter belongs in the header partial).
        $visible = $request->input('nav_visible', []);
        VendorWebsiteMenu::where('owner_id', $owner->id)->whereNull('parent_id')
            ->where('menu_location', 'header_offcanvas')->get()
            ->each(fn ($m) => $m->update(['is_active' => in_array($m->id, $visible)]));

        $notify[] = ['success', 'Header updated successfully!'];
        return back()->withNotify($notify);
    }

    // ---- S16: CMS Edit Footer (dedicated) ----
    // Live vendor footer (vendor-sites/partials/footer.blade.php) reads:
    // footer_description, footer_col1/footer_col2 menus, hotel name /
    // seo_title for the copyright line. Social links + contact info are
    // stored here but the footer renders them as "#" / not at all yet —
    // that render change belongs in the footer partial.
    public function footerForm()
    {
        $pageTitle = 'Edit Footer';
        $owner = authOwner();
        $website = $this->ownWebsite($owner);
        $settings = $this->getWebsiteSetting($owner->id);
        $footerMenus = VendorWebsiteMenu::where('owner_id', $owner->id)
            ->whereNull('parent_id')->whereIn('menu_location', ['footer_col1', 'footer_col2'])
            ->orderBy('menu_location')->orderBy('sort_order')->get();
        $social = $settings->social_links ?? [];
        return view('owner.website.footer', compact('pageTitle', 'website', 'settings', 'footerMenus', 'social'));
    }

    public function updateFooter(Request $request)
    {
        $owner = authOwner();
        $settings = $this->getWebsiteSetting($owner->id);

        $request->validate([
            'footer_description' => 'nullable|string|max:2000',
            'utility_phone' => 'nullable|string|max:50',
            'utility_address' => 'nullable|string|max:255',
            'social_instagram' => 'nullable|url|max:255',
            'social_facebook' => 'nullable|url|max:255',
            'social_youtube' => 'nullable|url|max:255',
            'social_x' => 'nullable|url|max:255',
            'footer_visible' => 'nullable|array',
            'footer_visible.*' => 'integer|exists:vendor_website_menus,id',
        ]);

        if ($request->hasFile('logo_dark')) {
            $settings->logo_dark = fileUploader($request->logo_dark, getFilePath('logoIcon'));
        }

        $settings->update([
            'footer_description' => $request->footer_description,
            'utility_phone' => $request->utility_phone,
            'utility_address' => $request->utility_address,
            'social_links' => array_filter([
                'instagram' => $request->social_instagram,
                'facebook' => $request->social_facebook,
                'youtube' => $request->social_youtube,
                'x' => $request->social_x,
            ]),
        ]);

        $visible = $request->input('footer_visible', []);
        VendorWebsiteMenu::where('owner_id', $owner->id)->whereNull('parent_id')
            ->whereIn('menu_location', ['footer_col1', 'footer_col2'])->get()
            ->each(fn ($m) => $m->update(['is_active' => in_array($m->id, $visible)]));

        $notify[] = ['success', 'Footer updated successfully!'];
        return back()->withNotify($notify);
    }

    // ---- S22: CMS Model Toggles ----
    public function modelToggles()
    {
        $pageTitle = 'Model Toggles';
        $owner = authOwner();
        $website = $this->ownWebsite($owner);
        $modules = $website
            ? VendorWebsiteModule::where('website_id', $website->id)->get()->keyBy('module')
            : collect();
        $types = $this->modelTypes();
        $enabledCount = $modules->where('is_active', true)->count();
        return view('owner.website.model-toggles', compact('pageTitle', 'website', 'modules', 'types', 'enabledCount'));
    }

    public function updateModelToggles(Request $request)
    {
        $owner = authOwner();
        $website = $this->ownWebsite($owner);
        if (!$website) {
            $notify[] = ['error', 'Create your website first (Website Setup) before toggling models.'];
            return back()->withNotify($notify);
        }

        foreach ($this->modelTypes() as $idx => $type) {
            $module = VendorWebsiteModule::firstOrCreate(
                ['website_id' => $website->id, 'module' => $type],
                ['is_active' => false, 'sort_order' => $idx, 'section_name' => ucfirst($type), 'section_slug' => $type]
            );
            $module->update(['is_active' => $request->boolean("modules.{$type}")]);
        }

        $notify[] = ['success', 'Models updated successfully!'];
        return back()->withNotify($notify);
    }

    // ---- S23: CMS Booking Settings ----
    // Storage (all pre-existing, no migration): Login Required +
    // Allow Guest Booking on VendorWebsite; check-in / check-out times
    // + cancellation policy on HotelSetting (same columns the owner
    // Hotel Setting screen already writes). Login Required is enforced
    // today only as far as VendorSiteMiddleware goes: with the flag on,
    // the vendor site's default auth guard becomes `guest`.
    // Check-in/out times are read by the public VendorDiscovery API;
    // the hotel-level cancellation policy is stored but the guest
    // booking flow prices/cancels off the per-room-type policy instead.
    public function bookingSettings()
    {
        $pageTitle = 'Booking Settings';
        $owner = authOwner();
        $website = $this->ownWebsite($owner);
        $hotel = $website?->hotel ?: Hotel::where('owner_id', $owner->id)->first();
        $hotelSetting = $hotel
            ? HotelSetting::where('owner_id', $owner->id)->where('hotel_id', $hotel->id)->first()
            : null;
        return view('owner.website.booking-settings', compact('pageTitle', 'website', 'hotel', 'hotelSetting'));
    }

    public function updateBookingSettings(Request $request)
    {
        $owner = authOwner();
        $website = $this->ownWebsite($owner);

        $request->validate([
            'checkin_time' => 'nullable|date_format:H:i',
            'checkout_time' => 'nullable|date_format:H:i',
            'cancellation_policy' => 'nullable|string|max:2000',
        ]);

        if ($website) {
            $website->update([
                'require_guest_login' => $request->boolean('require_guest_login'),
                'allow_guest_booking' => $request->boolean('allow_guest_booking'),
            ]);
        }

        $hotel = $website?->hotel ?: Hotel::where('owner_id', $owner->id)->first();
        if ($hotel) {
            $setting = HotelSetting::where('owner_id', $owner->id)->where('hotel_id', $hotel->id)->first();
            if (!$setting) {
                // HotelSetting has no owner_id/hotel_id in $fillable —
                // assign as properties like HotelController does.
                $setting = new HotelSetting();
                $setting->owner_id = $owner->id;
                $setting->hotel_id = $hotel->id;
                $setting->name = $hotel->name;
            }
            $setting->checkin_time = $request->checkin_time;
            $setting->checkout_time = $request->checkout_time;
            $setting->cancellation_policy = $request->cancellation_policy;
            $setting->save();
        }

        $notify[] = ['success', 'Booking settings updated successfully!'];
        return back()->withNotify($notify);
    }

    // ---- S24: CMS Media Library ----
    // No media table exists: the library lists images already stored
    // for this vendor (slider images, section images, page featured
    // images, outlet logos, module hero images, brand images, hotel
    // image). Uploads land in a "Media Library" slider so they have a
    // real row; "Use as Hero" writes the hero section's primary_image
    // — the image vendor-sites/home.blade.php actually renders.
    public function mediaLibrary(Request $request)
    {
        $pageTitle = 'Media Library';
        $owner = authOwner();
        $website = $this->ownWebsite($owner);

        $images = collect();
        $add = function ($path, $source, $label) use ($images) {
            if (!$path || $images->contains('path', $path)) {
                return;
            }
            $images->push(['path' => $path, 'url' => $this->mediaUrl($path), 'source' => $source, 'label' => $label]);
        };

        WebsiteSlider::where('owner_id', $owner->id)->with('images')->get()
            ->each(fn ($s) => $s->images->each(fn ($i) => $add($i->image, 'Slider', $s->name . ($i->title ? ' — ' . $i->title : ''))));
        VendorWebsiteSection::where('owner_id', $owner->id)->get()
            ->each(function ($s) use ($add) {
                $add($s->primary_image, 'Section', $s->section_key . ' (primary)');
                $add($s->secondary_image, 'Section', $s->section_key . ' (secondary)');
            });
        WebsitePage::where('owner_id', $owner->id)->whereNotNull('featured_image')->get()
            ->each(fn ($p) => $add($p->featured_image, 'Page', $p->title));
        BusinessOutlet::where('owner_id', $owner->id)->whereNotNull('logo')->get()
            ->each(fn ($o) => $add($o->logo, 'Outlet', $o->business_name ?: $o->name));
        if ($website) {
            VendorWebsiteModule::where('website_id', $website->id)->whereNotNull('hero_image')->get()
                ->each(fn ($m) => $add($m->hero_image, 'Module', $m->label . ' (hero)'));
        }
        WebsiteBrand::where('owner_id', $owner->id)->whereNotNull('image')->get()
            ->each(fn ($b) => $add($b->image, 'Brand', $b->name));
        HotelSetting::where('owner_id', $owner->id)->whereNotNull('image')->get()
            ->each(fn ($h) => $add($h->image, 'Hotel', $h->name ?: 'Hotel image'));

        $filter = $request->input('filter', 'all');
        $filtered = $images->when($filter === 'hero', fn ($c) => $c->whereIn('source', ['Section', 'Module']))
            ->when($filter === 'gallery', fn ($c) => $c->where('source', 'Slider'))->values();
        $counts = [
            'total' => $images->count(),
            'hero' => $images->whereIn('source', ['Section', 'Module'])->count(),
            'gallery' => $images->where('source', 'Slider')->count(),
        ];
        $heroSection = VendorWebsiteSection::where('owner_id', $owner->id)->where('section_key', 'hero')->first();

        return view('owner.website.media', compact('pageTitle', 'images', 'filtered', 'filter', 'counts', 'heroSection'));
    }

    public function uploadMedia(Request $request)
    {
        $owner = authOwner();
        $request->validate([
            'image' => 'required|image|max:4096',
            'title' => 'nullable|string|max:255',
        ]);

        $slider = WebsiteSlider::firstOrCreate(
            ['owner_id' => $owner->id, 'name' => 'Media Library'],
            ['hotel_id' => $this->ownHotelId($owner), 'is_active' => true]
        );
        SliderImage::create([
            'slider_id' => $slider->id,
            'image' => $request->file('image')->store('website-media', 'public'),
            'title' => $request->title ?: $request->file('image')->getClientOriginalName(),
            'position' => (SliderImage::where('slider_id', $slider->id)->max('position') ?? -1) + 1,
        ]);

        $notify[] = ['success', 'Image uploaded to the media library!'];
        return back()->withNotify($notify);
    }

    public function useMediaAsHero(Request $request)
    {
        $owner = authOwner();
        $request->validate(['path' => 'required|string|max:500']);
        $path = $request->path;
        if (!str_starts_with($path, 'http') && !str_starts_with($path, 'storage/') && !str_starts_with($path, 'assets/')) {
            $path = 'storage/' . ltrim($path, '/');
        }

        $section = VendorWebsiteSection::firstOrCreate(
            ['owner_id' => $owner->id, 'section_key' => 'hero'],
            ['title' => $this->ownWebsite($owner)?->seo_title ?: 'Welcome', 'is_active' => true, 'sort_order' => 1]
        );
        $section->update(['primary_image' => $path]);

        $notify[] = ['success', 'Hero image updated!'];
        return back()->withNotify($notify);
    }

    // ---- S26: CMS Vendor Profile ----
    // Every field maps to a real column: Owner firstname/lastname/
    // email/mobile; default BusinessOutlet business_name/phone/email/
    // address/city/postal_code/description; VendorWebsite.seo_title as
    // the tagline (the live header renders seo_title as the brand tag);
    // VendorWebsiteSetting social_links + logo_light. No field here
    // invents storage. WhatsApp uses the same mobile number (no
    // separate WhatsApp column exists anywhere).
    public function profileForm()
    {
        $pageTitle = 'Vendor Profile';
        $owner = authOwner();
        $website = $this->ownWebsite($owner);
        $settings = $this->getWebsiteSetting($owner->id);
        $outlet = BusinessOutlet::where('owner_id', $owner->id)->orderByDesc('is_default')->first();
        $hotel = $website?->hotel ?: Hotel::where('owner_id', $owner->id)->first();
        $liveUrl = $website?->getDomainUrl();
        return view('owner.website.profile', compact('pageTitle', 'owner', 'website', 'settings', 'outlet', 'hotel', 'liveUrl'));
    }

    public function updateProfile(Request $request)
    {
        $owner = authOwner();
        $website = $this->ownWebsite($owner);
        $settings = $this->getWebsiteSetting($owner->id);

        $request->validate([
            'firstname' => 'required|string|max:100',
            'lastname' => 'nullable|string|max:100',
            'email' => 'required|email|max:255|unique:owners,email,' . $owner->id,
            'mobile' => 'nullable|string|max:20',
            'tagline' => 'nullable|string|max:255',
            'business_name' => 'nullable|string|max:255',
            'outlet_phone' => 'nullable|string|max:50',
            'outlet_email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:2000',
            'social_instagram' => 'nullable|url|max:255',
            'social_facebook' => 'nullable|url|max:255',
            'social_youtube' => 'nullable|url|max:255',
            'social_x' => 'nullable|url|max:255',
        ]);

        $owner->firstname = $request->firstname;
        $owner->lastname = $request->lastname;
        $owner->email = $request->email;
        $owner->mobile = $request->mobile;
        $owner->save();

        $outlet = BusinessOutlet::where('owner_id', $owner->id)->orderByDesc('is_default')->first();
        if ($outlet) {
            $outlet->business_name = $request->business_name ?: $outlet->business_name;
            $outlet->phone = $request->outlet_phone;
            $outlet->email = $request->outlet_email;
            $outlet->address = $request->address;
            $outlet->city = $request->city;
            $outlet->postal_code = $request->postal_code;
            $outlet->description = $request->description;
            $outlet->save();
        }

        if ($website) {
            $website->update(['seo_title' => $request->tagline]);
        }

        if ($request->hasFile('logo_light')) {
            $settings->logo_light = fileUploader($request->logo_light, getFilePath('logoIcon'));
        }
        $settings->social_links = array_filter([
            'instagram' => $request->social_instagram,
            'facebook' => $request->social_facebook,
            'youtube' => $request->social_youtube,
            'x' => $request->social_x,
        ]);
        $settings->save();

        $notify[] = ['success', 'Vendor profile updated successfully!'];
        return back()->withNotify($notify);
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
        // S18: block editor state — parsed from the stored content
        // (comment JSON, JSON array, or legacy HTML as one html block).
        $blocks = $this->blocksFromContent($page->content);

        return view('owner.website.pages.edit', compact('pageTitle', 'page', 'website', 'blocks'));
    }

    public function updatePage(Request $request, $id)
    {
        $owner = authOwner();
        $page = WebsitePage::where('owner_id', $owner->id)->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|alpha_dash|max:255|unique:website_pages,slug,' . $id,
            'content' => 'required|string',
            'blocks_json' => 'nullable|string',
            'module_type' => 'nullable|string|in:hotel,restaurant,bar,banquet,resort',
            'featured_image' => 'nullable|image|max:2048',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'display_in_menu' => 'boolean',
            'is_published' => 'boolean',
        ]);

        // S18: Save Draft / Publish buttons decide is_published; when
        // the block editor posts blocks_json, the stored content is
        // rebuilt server-side (comment JSON + rendered HTML) so the
        // public blades keep rendering it unchanged.
        $wasPublished = $page->is_published;
        if ($request->has('publish_action')) {
            $validated['is_published'] = $request->input('publish_action') === 'publish';
        }
        if (($validated['is_published'] ?? $page->is_published) && !$wasPublished && !$page->publish_date) {
            $validated['publish_date'] = now();
        }
        if ($request->filled('blocks_json')) {
            $blocks = json_decode($request->input('blocks_json'), true);
            if (is_array($blocks)) {
                $validated['content'] = $this->blocksToContent($blocks);
            }
        }

        if ($request->hasFile('featured_image')) {
            if ($page->featured_image) {
                \Storage::disk('public')->delete($page->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('website-pages', 'public');
        }

        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['title']);
        unset($validated['blocks_json']);
        $page->update($validated);

        $notify[] = ['success', 'Page updated successfully!'];
        return redirect()->route('owner.website.pages.index')->withNotify($notify);
    }

    /**
     * S17: Publish/Unpublish toggle from the pages list. Mirrors the
     * edit form's publish_action rule: publish_date is stamped on the
     * first publish only, never overwritten on re-publish.
     */
    public function publishPage($id)
    {
        $owner = authOwner();
        $page = WebsitePage::where('owner_id', $owner->id)->findOrFail($id);

        $page->is_published = !$page->is_published;
        if ($page->is_published && !$page->publish_date) {
            $page->publish_date = now();
        }
        $page->save();

        $notify[] = ['success', $page->is_published ? 'Page published successfully!' : 'Page unpublished (moved to draft).'];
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
            'hotel_id' => $this->ownHotelId($owner),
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
        $testimonial->hotel_id = $this->ownHotelId($owner) ?: 0;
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
            'hotel_id' => $this->ownHotelId($owner),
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
            'hotel_id' => $this->ownHotelId($owner),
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
            'hotel_id' => $this->ownHotelId($owner),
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
