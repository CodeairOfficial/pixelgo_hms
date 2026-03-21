<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\VendorWebsite;
use App\Models\Template;
use App\Models\WebsitePage;
use App\Models\HotelFeature;
use App\Models\Testimonial;
use App\Models\WebsiteSlider;
use App\Models\WebsiteFaq;
use App\Models\WebsiteBrand;
use App\Models\SliderImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebsiteBuilderController extends Controller
{
    public function index()
    {
        $pageTitle = 'Website Dashboard';
        $owner = authOwner();
        $hotel = getCurrentHotel();
        
        $website = VendorWebsite::where('owner_id', $owner->id)
            ->where('hotel_id', $hotel->id)
            ->first();

        if (!$website) {
            return view('owner.website.setup', compact('pageTitle'));
        }

        $stats = [
            'pages' => $website->pages()->count(),
            'testimonials_pending' => Testimonial::where('owner_id', $owner->id)
                ->where('hotel_id', $hotel->id)
                ->where('is_approved', false)
                ->count(),
            'features' => $website->features()->count(),
            'sliders' => WebsiteSlider::where('owner_id', $owner->id)->where('hotel_id', $hotel->id)->count(),
            'faqs' => WebsiteFaq::where('owner_id', $owner->id)->where('hotel_id', $hotel->id)->count(),
            'brands' => WebsiteBrand::where('owner_id', $owner->id)->where('hotel_id', $hotel->id)->count(),
            'total_visitors' => 0, // From analytics
        ];

        return view('owner.website.dashboard', compact('pageTitle', 'website', 'stats'));
    }

    public function settingsForm()
    {
        $pageTitle = 'Website Settings';
        $owner = authOwner();
        $hotel = getCurrentHotel();
        
        $website = VendorWebsite::firstOrCreate(
            ['owner_id' => $owner->id, 'hotel_id' => $hotel->id],
            ['is_active' => true]
        );

        $templates = Template::where('is_active', true)->get();

        return view('owner.website.settings', compact('pageTitle', 'website', 'templates'));
    }

    public function updateSettings(Request $request)
    {
        $owner = authOwner();
        $hotel = getCurrentHotel();
        
        $website = VendorWebsite::firstOrCreate(
            ['owner_id' => $owner->id, 'hotel_id' => $hotel->id]
        );

        $validated = $request->validate([
            'template_id' => 'required|exists:templates,id',
            'logo_image' => 'nullable|image|max:2048',
            'favicon' => 'nullable|image|max:512',
            'primary_color' => 'nullable|string|regex:/#[0-9a-f]{6}/i',
            'secondary_color' => 'nullable|string|regex:/#[0-9a-f]{6}/i',
            'custom_css' => 'nullable|string|max:5000',
            'custom_js' => 'nullable|string|max:5000',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:255',
            'google_analytics_id' => 'nullable|string',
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

        $website->update($validated);

        return redirect()->back()->with('success', 'Website settings updated successfully');
    }

    // Page Management
    public function pagesIndex()
    {
        $pageTitle = 'Website Pages';
        $owner = authOwner();
        $hotel = getCurrentHotel();
        
        $pages = WebsitePage::where('owner_id', $owner->id)
            ->where('hotel_id', $hotel->id)
            ->paginate(20);

        return view('owner.website.pages.index', compact('pageTitle', 'pages'));
    }

    public function createPageForm()
    {
        $pageTitle = 'Create New Page';
        return view('owner.website.pages.create', compact('pageTitle'));
    }

    public function storePage(Request $request)
    {
        $owner = authOwner();
        $hotel = getCurrentHotel();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:website_pages,slug',
            'content' => 'nullable|string',
            'template_type' => 'in:standard,testimonials,gallery,faq,blog',
            'featured_image' => 'nullable|image|max:2048',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'display_in_menu' => 'boolean',
        ]);

        if (!isset($validated['slug']) || !$validated['slug']) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('pages', 'public');
        }

        $validated['owner_id'] = $owner->id;
        $validated['hotel_id'] = $hotel->id;
        $validated['is_published'] = false;

        WebsitePage::create($validated);

        return redirect()->route('owner.website.pages.index')->with('success', 'Page created successfully');
    }

    public function editPageForm($id)
    {
        $pageTitle = 'Edit Page';
        $page = WebsitePage::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotel()->id)
            ->findOrFail($id);

        return view('owner.website.pages.edit', compact('pageTitle', 'page'));
    }

    public function updatePage(Request $request, $id)
    {
        $page = WebsitePage::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotel()->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:website_pages,slug,' . $id,
            'content' => 'nullable|string',
            'template_type' => 'in:standard,testimonials,gallery,faq,blog',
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
            $validated['featured_image'] = $request->file('featured_image')->store('pages', 'public');
        }

        if ($validated['is_published'] && !$page->is_published) {
            $validated['publish_date'] = now();
        }

        $page->update($validated);

        return redirect()->route('owner.website.pages.index')->with('success', 'Page updated successfully');
    }

    public function deletePage($id)
    {
        $page = WebsitePage::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);

        if ($page->featured_image) {
            \Storage::disk('public')->delete($page->featured_image);
        }

        $page->delete();

        return redirect()->route('owner.website.pages.index')->with('success', 'Page deleted successfully');
    }

    // Features
    public function featuresIndex()
    {
        $pageTitle = 'Hotel Features';
        $features = HotelFeature::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->orderBy('position')
            ->get();
        return view('owner.website.features.index', compact('pageTitle', 'features'));
    }

    public function storeFeature(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'position' => 'integer',
        ]);

        $feature = new HotelFeature();
        $feature->owner_id = authOwner()->id;
        $feature->hotel_id = getCurrentHotelId();
        $feature->name = $request->name;
        $feature->icon = $request->icon;
        $feature->description = $request->description;
        $feature->position = $request->position ?? 0;
        $feature->is_active = $request->has('is_active');
        $feature->save();

        return back()->with('success', 'Feature added successfully');
    }

    public function updateFeature(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'position' => 'integer',
        ]);

        $feature = HotelFeature::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);

        $feature->name = $request->name;
        $feature->icon = $request->icon;
        $feature->description = $request->description;
        $feature->position = $request->position;
        $feature->is_active = $request->has('is_active');
        $feature->save();

        return back()->with('success', 'Feature updated successfully');
    }

    public function deleteFeature($id)
    {
        $feature = HotelFeature::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);
        $feature->delete();
        return back()->with('success', 'Feature deleted successfully');
    }

    // Testimonials
    public function testimonialsIndex()
    {
        $pageTitle = 'Testimonials';
        $testimonials = Testimonial::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->latest()
            ->paginate(20);
        return view('owner.website.testimonials.index', compact('pageTitle', 'testimonials'));
    }

    public function storeTestimonial(Request $request)
    {
        $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'nullable|email|max:255',
            'title' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string',
            'is_approved' => 'nullable'
        ]);

        $testimonial = new Testimonial();
        $testimonial->owner_id = authOwner()->id;
        $testimonial->hotel_id = getCurrentHotelId();
        $testimonial->guest_name = $request->guest_name;
        $testimonial->guest_email = $request->guest_email;
        $testimonial->title = $request->title;
        $testimonial->rating = $request->rating;
        $testimonial->review_text = $request->review_text;
        $testimonial->is_approved = $request->has('is_approved');
        $testimonial->save();

        return back()->with('success', 'Testimonial added successfully');
    }

    public function updateTestimonial(Request $request, $id)
    {
        $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'nullable|email|max:255',
            'title' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string',
            'is_approved' => 'nullable'
        ]);

        $testimonial = Testimonial::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);

        $testimonial->guest_name = $request->guest_name;
        $testimonial->guest_email = $request->guest_email;
        $testimonial->title = $request->title;
        $testimonial->rating = $request->rating;
        $testimonial->review_text = $request->review_text;
        $testimonial->is_approved = $request->has('is_approved');
        $testimonial->save();

        return back()->with('success', 'Testimonial updated successfully');
    }

    public function approveTestimonial($id)
    {
        $testimonial = Testimonial::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);
        
        $testimonial->is_approved = !$testimonial->is_approved;
        $testimonial->save();

        $status = $testimonial->is_approved ? 'approved' : 'unapproved';
        return back()->with('success', "Testimonial $status successfully");
    }

    public function deleteTestimonial($id)
    {
        $testimonial = Testimonial::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);
        $testimonial->delete();
        return back()->with('success', 'Testimonial deleted successfully');
    }

    // Sliders
    public function slidersIndex()
    {
        $pageTitle = 'Website Sliders';
        $sliders = WebsiteSlider::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->with('images')
            ->get();
        return view('owner.website.sliders.index', compact('pageTitle', 'sliders'));
    }

    public function storeSlider(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'slider_type' => 'required|string|max:50',
            'is_active' => 'nullable',
            'effect' => 'nullable|string|max:50',
            'transition_time' => 'nullable|integer|min:100',
        ]);

        $slider = new WebsiteSlider();
        $slider->owner_id = authOwner()->id;
        $slider->hotel_id = getCurrentHotelId();
        $slider->name = $request->name;
        $slider->title = $request->title;
        $slider->subtitle = $request->subtitle;
        $slider->description = $request->description;
        $slider->slider_type = $request->slider_type;
        $slider->is_active = $request->has('is_active');
        $slider->effect = $request->effect ?? 'slide';
        $slider->transition_time = $request->transition_time ?? 5000;
        $slider->save();

        return back()->with('success', 'Slider created successfully');
    }

    public function updateSlider(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'slider_type' => 'required|string|max:50',
            'is_active' => 'nullable',
            'effect' => 'nullable|string|max:50',
            'transition_time' => 'nullable|integer|min:100',
        ]);

        $slider = WebsiteSlider::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);

        $slider->name = $request->name;
        $slider->title = $request->title;
        $slider->subtitle = $request->subtitle;
        $slider->description = $request->description;
        $slider->slider_type = $request->slider_type;
        $slider->is_active = $request->has('is_active');
        $slider->effect = $request->effect ?? 'slide';
        $slider->transition_time = $request->transition_time ?? 5000;
        $slider->save();

        return back()->with('success', 'Slider updated successfully');
    }

    public function deleteSlider($id)
    {
        $slider = WebsiteSlider::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);
        
        // Delete associated images from storage
        foreach ($slider->images as $image) {
            if ($image->image) {
                \Storage::disk('public')->delete($image->image);
            }
        }
        
        $slider->delete();
        return back()->with('success', 'Slider deleted successfully');
    }

    public function storeSliderImage(Request $request, $sliderId)
    {
        $request->validate([
            'image' => 'nullable|image|max:2048',
            'video' => 'nullable|mimes:mp4,mov,ogg,qt|max:20000',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cta_button_text' => 'nullable|string|max:50',
            'cta_button_url' => 'nullable|string|max:255',
            'position' => 'integer',
        ]);

        $slider = WebsiteSlider::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($sliderId);

        $image = new SliderImage();
        $image->slider_id = $slider->id;
        if ($request->hasFile('image')) {
            $image->image = $request->file('image')->store('sliders', 'public');
        }
        if ($request->hasFile('video')) {
            $image->video = $request->file('video')->store('sliders/videos', 'public');
        }
        $image->title = $request->title;
        $image->description = $request->description;
        $image->cta_button_text = $request->cta_button_text;
        $image->cta_button_url = $request->cta_button_url;
        $image->position = $request->position ?? 0;
        $image->save();

        return back()->with('success', 'Slide added successfully');
    }

    public function updateSliderImage(Request $request, $id)
    {
        $request->validate([
            'image' => 'nullable|image|max:2048',
            'video' => 'nullable|mimes:mp4,mov,ogg,qt|max:20000',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cta_button_text' => 'nullable|string|max:50',
            'cta_button_url' => 'nullable|string|max:255',
            'position' => 'integer',
        ]);

        $image = SliderImage::findOrFail($id);
        $slider = WebsiteSlider::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($image->slider_id);

        if ($request->hasFile('image')) {
            if ($image->image) {
                \Storage::disk('public')->delete($image->image);
            }
            $image->image = $request->file('image')->store('sliders', 'public');
        }
        if ($request->hasFile('video')) {
            if ($image->video) {
                \Storage::disk('public')->delete($image->video);
            }
            $image->video = $request->file('video')->store('sliders/videos', 'public');
        }
        $image->title = $request->title;
        $image->description = $request->description;
        $image->cta_button_text = $request->cta_button_text;
        $image->cta_button_url = $request->cta_button_url;
        $image->position = $request->position ?? 0;
        $image->save();

        return back()->with('success', 'Slide updated successfully');
    }

    public function deleteSliderImage($id)
    {
        $image = SliderImage::findOrFail($id);
        $slider = WebsiteSlider::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($image->slider_id);

        if ($image->image) {
            \Storage::disk('public')->delete($image->image);
        }
        if ($image->video) {
            \Storage::disk('public')->delete($image->video);
        }
        $image->delete();

        return back()->with('success', 'Slide deleted successfully');
    }

    // FAQs
    public function faqIndex()
    {
        $pageTitle = 'Website FAQs';
        $faqs = WebsiteFaq::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->orderBy('position')
            ->get();
        return view('owner.website.faqs.index', compact('pageTitle', 'faqs'));
    }

    public function storeFaq(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'position' => 'integer',
            'is_active' => 'nullable',
        ]);

        $faq = new WebsiteFaq();
        $faq->owner_id = authOwner()->id;
        $faq->hotel_id = getCurrentHotelId();
        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->position = $request->position ?? 0;
        $faq->is_active = $request->has('is_active');
        $faq->save();

        return back()->with('success', 'FAQ added successfully');
    }

    public function updateFaq(Request $request, $id)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'position' => 'integer',
            'is_active' => 'nullable',
        ]);

        $faq = WebsiteFaq::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);

        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->position = $request->position;
        $faq->is_active = $request->has('is_active');
        $faq->save();

        return back()->with('success', 'FAQ updated successfully');
    }

    public function deleteFaq($id)
    {
        $faq = WebsiteFaq::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);
        $faq->delete();
        return back()->with('success', 'FAQ deleted successfully');
    }

    // Brands
    public function brandsIndex()
    {
        $pageTitle = 'Brand Collaborations';
        $brands = WebsiteBrand::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->orderBy('position')
            ->get();
        return view('owner.website.brands.index', compact('pageTitle', 'brands'));
    }

    public function storeBrand(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|max:2048',
            'position' => 'integer',
            'is_active' => 'nullable',
        ]);

        $brand = new WebsiteBrand();
        $brand->owner_id = authOwner()->id;
        $brand->hotel_id = getCurrentHotelId();
        $brand->name = $request->name;
        if ($request->hasFile('image')) {
            $brand->image = $request->file('image')->store('brands', 'public');
        }
        $brand->position = $request->position ?? 0;
        $brand->is_active = $request->has('is_active');
        $brand->save();

        return back()->with('success', 'Brand added successfully');
    }

    public function updateBrand(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'position' => 'integer',
            'is_active' => 'nullable',
        ]);

        $brand = WebsiteBrand::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);

        $brand->name = $request->name;
        if ($request->hasFile('image')) {
            if ($brand->image) {
                \Storage::disk('public')->delete($brand->image);
            }
            $brand->image = $request->file('image')->store('brands', 'public');
        }
        $brand->position = $request->position;
        $brand->is_active = $request->has('is_active');
        $brand->save();

        return back()->with('success', 'Brand updated successfully');
    }

    public function deleteBrand($id)
    {
        $brand = WebsiteBrand::where('owner_id', authOwner()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);
        
        if ($brand->image) {
            \Storage::disk('public')->delete($brand->image);
        }
        
        $brand->delete();
        return back()->with('success', 'Brand deleted successfully');
    }
}
