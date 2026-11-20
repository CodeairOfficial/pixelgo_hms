<?php

namespace App\Http\Controllers\Api\Owner;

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
        
        $owner = auth()->user();
        $hotel = getCurrentHotel();
        
        $website = VendorWebsite::where('owner_id', $owner->id)
            ->where('hotel_id', $hotel->id)
            ->first();

        if (!$website) {
            return responseSuccess('success', ['Data fetched successfully'], []);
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
            // Group 10 (S2): the real visitor count from the analytics
            // table (SUM of unique_visitors). It is 0 today because
            // nothing in the codebase writes visit rows yet — but the
            // number is now real, not a hardcoded 0, so it moves the
            // moment visit tracking lands.
            'total_visitors' => (int) \App\Models\WebsiteAnalytic::where('owner_id', $owner->id)
                ->where('hotel_id', $hotel->id)
                ->sum('unique_visitors'),
        ];

        return responseSuccess('success', ['Data fetched successfully'], ['website' => $website, 'stats' => $stats]);
    }

    public function settingsForm()
    {
        
        $owner = auth()->user();
        $hotel = getCurrentHotel();
        
        $website = VendorWebsite::firstOrCreate(
            ['owner_id' => $owner->id, 'hotel_id' => $hotel->id],
            ['is_active' => true]
        );

        $templates = Template::where('is_active', true)->get();

        return responseSuccess('success', ['Data fetched successfully'], ['website' => $website, 'templates' => $templates]);
    }

    public function updateSettings(Request $request)
    {
        $owner = auth()->user();
        $hotel = getCurrentHotel();
        
        $website = VendorWebsite::firstOrCreate(
            ['owner_id' => $owner->id, 'hotel_id' => $hotel->id]
        );

        $validated = $request->validate([
            'template_id' => 'required|exists:templates,id',
            'logo_image' => 'nullable|image|max:2048',
            'favicon' => 'nullable|image|max:512',
            'mobile_banner' => 'nullable|image|max:4096',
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

        if ($request->hasFile('mobile_banner')) {
            if ($website->mobile_banner) {
                \Storage::disk('public')->delete($website->mobile_banner);
            }
            $validated['mobile_banner'] = $request->file('mobile_banner')->store('vendor-websites/banners', 'public');
        } elseif ($request->boolean('remove_mobile_banner')) {
            if ($website->mobile_banner) {
                \Storage::disk('public')->delete($website->mobile_banner);
            }
            $validated['mobile_banner'] = null;
        }

        $website->update($validated);

        return responseSuccess('success', ['Website settings updated successfully'], ['website' => $website]);
    }

    // Page Management
    public function pagesIndex()
    {
        
        $owner = auth()->user();
        $hotel = getCurrentHotel();
        
        $pages = WebsitePage::where('owner_id', $owner->id)
            ->where('hotel_id', $hotel->id)
            ->paginate(20);

        return responseSuccess('success', ['Data fetched successfully'], ['pages' => $pages]);
    }

    public function createPageForm()
    {
        
        return responseSuccess('success', ['Data fetched successfully'], []);
    }

    public function storePage(Request $request)
    {
        $owner = auth()->user();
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
            // Group 10 (S11): the app can publish on create. The old
            // code forced every new page to unpublished and ignored the
            // flag — updatePage already accepted it, so create and
            // update now agree.
            'is_published' => 'boolean',
        ]);

        if (!isset($validated['slug']) || !$validated['slug']) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('pages', 'public');
        }

        $validated['owner_id'] = $owner->id;
        $validated['hotel_id'] = $hotel->id;
        $validated['is_published'] = $validated['is_published'] ?? false;
        if ($validated['is_published']) {
            $validated['publish_date'] = now();
        }

        WebsitePage::create($validated);

        return responseSuccess('success', ['Page created successfully']);
    }

    public function editPageForm($id)
    {
        
        $page = WebsitePage::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotel()->id)
            ->findOrFail($id);

        return responseSuccess('success', ['Data fetched successfully'], ['page' => $page]);
    }

    public function updatePage(Request $request, $id)
    {
        $page = WebsitePage::where('owner_id', auth()->user()->id)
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

        return responseSuccess('success', ['Page updated successfully']);
    }

    public function deletePage($id)
    {
        $page = WebsitePage::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);

        if ($page->featured_image) {
            \Storage::disk('public')->delete($page->featured_image);
        }

        $page->delete();

        return responseSuccess('success', ['Page deleted successfully']);
    }

    // Features
    public function featuresIndex()
    {
        
        $features = HotelFeature::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->orderBy('position')
            ->get();
        return responseSuccess('success', ['Data fetched successfully'], ['features' => $features]);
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
        $feature->owner_id = auth()->user()->id;
        $feature->hotel_id = getCurrentHotelId();
        $feature->name = $request->name;
        $feature->icon = $request->icon;
        $feature->description = $request->description;
        $feature->position = $request->position ?? 0;
        $feature->is_active = $request->has('is_active');
        $feature->save();

        return responseSuccess('success', ['Action completed']);
    }

    public function updateFeature(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'position' => 'integer',
        ]);

        $feature = HotelFeature::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);

        $feature->name = $request->name;
        $feature->icon = $request->icon;
        $feature->description = $request->description;
        $feature->position = $request->position;
        $feature->is_active = $request->has('is_active');
        $feature->save();

        return responseSuccess('success', ['Action completed']);
    }

    public function deleteFeature($id)
    {
        $feature = HotelFeature::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);
        $feature->delete();
        return responseSuccess('success', ['Action completed']);
    }

    // Testimonials
    public function testimonialsIndex()
    {
        
        $testimonials = Testimonial::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->latest()
            ->paginate(20);
        return responseSuccess('success', ['Data fetched successfully'], ['testimonials' => $testimonials]);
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
        $testimonial->owner_id = auth()->user()->id;
        $testimonial->hotel_id = getCurrentHotelId();
        $testimonial->guest_name = $request->guest_name;
        $testimonial->guest_email = $request->guest_email;
        $testimonial->title = $request->title;
        $testimonial->rating = $request->rating;
        $testimonial->review_text = $request->review_text;
        $testimonial->is_approved = $request->has('is_approved');
        $testimonial->save();

        return responseSuccess('success', ['Action completed']);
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

        $testimonial = Testimonial::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);

        $testimonial->guest_name = $request->guest_name;
        $testimonial->guest_email = $request->guest_email;
        $testimonial->title = $request->title;
        $testimonial->rating = $request->rating;
        $testimonial->review_text = $request->review_text;
        $testimonial->is_approved = $request->has('is_approved');
        $testimonial->save();

        return responseSuccess('success', ['Action completed']);
    }

    public function approveTestimonial($id)
    {
        $testimonial = Testimonial::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);
        
        $testimonial->is_approved = !$testimonial->is_approved;
        $testimonial->save();

        $status = $testimonial->is_approved ? 'approved' : 'unapproved';
        return responseSuccess('success', ['Action completed']);
    }

    public function deleteTestimonial($id)
    {
        $testimonial = Testimonial::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);
        $testimonial->delete();
        return responseSuccess('success', ['Action completed']);
    }

    // Sliders
    public function slidersIndex()
    {
        
        $sliders = WebsiteSlider::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->with('images')
            ->get();
        return responseSuccess('success', ['Data fetched successfully'], ['sliders' => $sliders]);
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
        $slider->owner_id = auth()->user()->id;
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

        return responseSuccess('success', ['Action completed']);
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

        $slider = WebsiteSlider::where('owner_id', auth()->user()->id)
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

        return responseSuccess('success', ['Action completed']);
    }

    public function deleteSlider($id)
    {
        $slider = WebsiteSlider::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);
        
        // Delete associated images from storage
        foreach ($slider->images as $image) {
            if ($image->image) {
                \Storage::disk('public')->delete($image->image);
            }
        }
        
        $slider->delete();
        return responseSuccess('success', ['Action completed']);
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

        $slider = WebsiteSlider::where('owner_id', auth()->user()->id)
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

        return responseSuccess('success', ['Action completed']);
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
        $slider = WebsiteSlider::where('owner_id', auth()->user()->id)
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

        return responseSuccess('success', ['Action completed']);
    }

    public function deleteSliderImage($id)
    {
        $image = SliderImage::findOrFail($id);
        $slider = WebsiteSlider::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($image->slider_id);

        if ($image->image) {
            \Storage::disk('public')->delete($image->image);
        }
        if ($image->video) {
            \Storage::disk('public')->delete($image->video);
        }
        $image->delete();

        return responseSuccess('success', ['Action completed']);
    }

    // FAQs
    public function faqIndex()
    {
        
        $faqs = WebsiteFaq::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->orderBy('position')
            ->get();
        return responseSuccess('success', ['Data fetched successfully'], ['faqs' => $faqs]);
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
        $faq->owner_id = auth()->user()->id;
        $faq->hotel_id = getCurrentHotelId();
        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->position = $request->position ?? 0;
        $faq->is_active = $request->has('is_active');
        $faq->save();

        return responseSuccess('success', ['Action completed']);
    }

    public function updateFaq(Request $request, $id)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'position' => 'integer',
            'is_active' => 'nullable',
        ]);

        $faq = WebsiteFaq::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);

        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->position = $request->position;
        $faq->is_active = $request->has('is_active');
        $faq->save();

        return responseSuccess('success', ['Action completed']);
    }

    public function deleteFaq($id)
    {
        $faq = WebsiteFaq::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);
        $faq->delete();
        return responseSuccess('success', ['Action completed']);
    }

    // Brands
    public function brandsIndex()
    {
        
        $brands = WebsiteBrand::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->orderBy('position')
            ->get();
        return responseSuccess('success', ['Data fetched successfully'], ['brands' => $brands]);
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
        $brand->owner_id = auth()->user()->id;
        $brand->hotel_id = getCurrentHotelId();
        $brand->name = $request->name;
        if ($request->hasFile('image')) {
            $brand->image = $request->file('image')->store('brands', 'public');
        }
        $brand->position = $request->position ?? 0;
        $brand->is_active = $request->has('is_active');
        $brand->save();

        return responseSuccess('success', ['Action completed']);
    }

    public function updateBrand(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'position' => 'integer',
            'is_active' => 'nullable',
        ]);

        $brand = WebsiteBrand::where('owner_id', auth()->user()->id)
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

        return responseSuccess('success', ['Action completed']);
    }

    public function deleteBrand($id)
    {
        $brand = WebsiteBrand::where('owner_id', auth()->user()->id)
            ->where('hotel_id', getCurrentHotelId())
            ->findOrFail($id);
        
        if ($brand->image) {
            \Storage::disk('public')->delete($brand->image);
        }
        
        $brand->delete();
        return responseSuccess('success', ['Action completed']);
    }
}
