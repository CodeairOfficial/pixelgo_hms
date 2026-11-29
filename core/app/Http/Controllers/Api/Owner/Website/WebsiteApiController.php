<?php

namespace App\Http\Controllers\Api\Owner\Website;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\WebsiteSlider;
use App\Models\WebsiteFaq;
use App\Models\WebsiteBrand;
use App\Models\HotelFeature;
use App\Models\WebsitePage;
use App\Models\VendorWebsite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WebsiteApiController extends Controller
{
    // ─── SETTINGS (single record) ──────────────────────────────────────

    public function getSettings()
    {
        $ownerId = getOwnerParentId();
        $settings = VendorWebsite::where('owner_id', $ownerId)->first();
        return responseSuccess('website_settings', ['Settings fetched'], ['settings' => $settings]);
    }

    public function updateSettings(Request $request)
    {
        $ownerId = getOwnerParentId();
        $settings = VendorWebsite::firstOrCreate(['owner_id' => $ownerId]);
        $data = $request->only([
            'is_active', 'primary_color', 'secondary_color', 'template_id',
            'seo_title', 'seo_description', 'seo_keywords',
            'google_analytics_id', 'facebook_pixel_id',
        ]);
        if ($request->hasFile('mobile_banner')) {
            if ($settings->mobile_banner) {
                \Storage::disk('public')->delete($settings->mobile_banner);
            }
            $data['mobile_banner'] = $request->file('mobile_banner')->store('vendor-websites/banners', 'public');
        } elseif ($request->boolean('remove_mobile_banner')) {
            if ($settings->mobile_banner) {
                \Storage::disk('public')->delete($settings->mobile_banner);
            }
            $data['mobile_banner'] = null;
        }
        if ($request->hasFile('logo_image')) {
            if ($settings->logo_image) {
                \Storage::disk('public')->delete($settings->logo_image);
            }
            $data['logo_image'] = $request->file('logo_image')->store('vendor-websites/logos', 'public');
        }
        if ($request->hasFile('favicon')) {
            if ($settings->favicon) {
                \Storage::disk('public')->delete($settings->favicon);
            }
            $data['favicon'] = $request->file('favicon')->store('vendor-websites/favicons', 'public');
        }
        $settings->update($data);
        return responseSuccess('settings_updated', ['Settings saved successfully'], ['settings' => $settings]);
    }

    // ─── TESTIMONIALS ──────────────────────────────────────────────────

    public function testimonials()
    {
        $data = Testimonial::where('owner_id', getOwnerParentId())->latest()->paginate(getPaginate());
        return responseSuccess('testimonials', ['Testimonials fetched'], ['testimonials' => $data]);
    }

    public function storeTestimonial(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'comment' => 'required|string',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new Testimonial();
        $item->owner_id = getOwnerParentId();
        $item->name = $request->name;
        $item->designation = $request->designation;
        $item->comment = $request->comment;
        $item->rating = $request->rating ?? 5;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('testimonial_created', ['Testimonial created'], ['testimonial' => $item]);
    }

    public function updateTestimonial(Request $request, $id)
    {
        $item = Testimonial::where('owner_id', getOwnerParentId())->find($id);
        if (!$item) return responseError('not_found', ['Testimonial not found'], 404);
        $item->update($request->only(['name', 'designation', 'comment', 'rating', 'status']));
        return responseSuccess('testimonial_updated', ['Testimonial updated'], ['testimonial' => $item]);
    }

    public function destroyTestimonial($id)
    {
        $item = Testimonial::where('owner_id', getOwnerParentId())->find($id);
        if (!$item) return responseError('not_found', ['Testimonial not found'], 404);
        $item->delete();
        return responseSuccess('testimonial_deleted', ['Testimonial deleted']);
    }

    // ─── SLIDERS ───────────────────────────────────────────────────────

    public function sliders()
    {
        $data = WebsiteSlider::where('owner_id', getOwnerParentId())->orderBy('order')->paginate(getPaginate());
        return responseSuccess('sliders', ['Sliders fetched'], ['sliders' => $data]);
    }

    public function storeSlider(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new WebsiteSlider();
        $item->owner_id = getOwnerParentId();
        $item->title = $request->title;
        $item->subtitle = $request->subtitle;
        $item->button_text = $request->button_text;
        $item->button_link = $request->button_link;
        $item->order = $request->order ?? 0;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('slider_created', ['Slider created'], ['slider' => $item]);
    }

    public function updateSlider(Request $request, $id)
    {
        $item = WebsiteSlider::where('owner_id', getOwnerParentId())->find($id);
        if (!$item) return responseError('not_found', ['Slider not found'], 404);
        $item->update($request->only(['title', 'subtitle', 'button_text', 'button_link', 'order', 'status']));
        return responseSuccess('slider_updated', ['Slider updated'], ['slider' => $item]);
    }

    public function destroySlider($id)
    {
        $item = WebsiteSlider::where('owner_id', getOwnerParentId())->find($id);
        if (!$item) return responseError('not_found', ['Slider not found'], 404);
        $item->delete();
        return responseSuccess('slider_deleted', ['Slider deleted']);
    }

    // ─── FAQS ──────────────────────────────────────────────────────────

    public function faqs()
    {
        $data = WebsiteFaq::where('owner_id', getOwnerParentId())->orderBy('order')->paginate(getPaginate());
        return responseSuccess('faqs', ['FAQs fetched'], ['faqs' => $data]);
    }

    public function storeFaq(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question' => 'required|string',
            'answer'   => 'required|string',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new WebsiteFaq();
        $item->owner_id = getOwnerParentId();
        $item->question = $request->question;
        $item->answer = $request->answer;
        $item->order = $request->order ?? 0;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('faq_created', ['FAQ created'], ['faq' => $item]);
    }

    public function updateFaq(Request $request, $id)
    {
        $item = WebsiteFaq::where('owner_id', getOwnerParentId())->find($id);
        if (!$item) return responseError('not_found', ['FAQ not found'], 404);
        $item->update($request->only(['question', 'answer', 'order', 'status']));
        return responseSuccess('faq_updated', ['FAQ updated'], ['faq' => $item]);
    }

    public function destroyFaq($id)
    {
        $item = WebsiteFaq::where('owner_id', getOwnerParentId())->find($id);
        if (!$item) return responseError('not_found', ['FAQ not found'], 404);
        $item->delete();
        return responseSuccess('faq_deleted', ['FAQ deleted']);
    }

    // ─── BRANDS ────────────────────────────────────────────────────────

    public function brands()
    {
        $data = WebsiteBrand::where('owner_id', getOwnerParentId())->latest()->paginate(getPaginate());
        return responseSuccess('brands', ['Brands fetched'], ['brands' => $data]);
    }

    public function storeBrand(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new WebsiteBrand();
        $item->owner_id = getOwnerParentId();
        $item->name = $request->name;
        $item->url = $request->url;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('brand_created', ['Brand created'], ['brand' => $item]);
    }

    public function updateBrand(Request $request, $id)
    {
        $item = WebsiteBrand::where('owner_id', getOwnerParentId())->find($id);
        if (!$item) return responseError('not_found', ['Brand not found'], 404);
        $item->update($request->only(['name', 'url', 'status']));
        return responseSuccess('brand_updated', ['Brand updated'], ['brand' => $item]);
    }

    public function destroyBrand($id)
    {
        $item = WebsiteBrand::where('owner_id', getOwnerParentId())->find($id);
        if (!$item) return responseError('not_found', ['Brand not found'], 404);
        $item->delete();
        return responseSuccess('brand_deleted', ['Brand deleted']);
    }

    // ─── FEATURES ──────────────────────────────────────────────────────

    public function features()
    {
        // S5: Feature is the global catalog (code/name/description/
        // price_amount/unit_label/enabled, no owner_id) — the owner's
        // website features live in hotel_features.
        $data = HotelFeature::where('owner_id', getOwnerParentId())->latest()->paginate(getPaginate());
        return responseSuccess('features', ['Features fetched'], ['features' => $data]);
    }

    public function storeFeature(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        // S5: hotel_features.hotel_id is NOT NULL — resolve the owner's
        // default (first) hotel; map title -> name, status -> is_active.
        $hotel = \App\Models\Hotel::currentOwner()->orderByDesc('is_default')->orderBy('id')->first();
        if (!$hotel) return responseError('validation_error', ['No hotel found for this owner'], 422);

        $item = new HotelFeature();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = $hotel->id;
        $item->name = $request->title;
        $item->description = $request->description;
        $item->icon = $request->icon;
        $item->is_active = $request->status ?? 1;
        $item->save();

        return responseSuccess('feature_created', ['Feature created'], ['feature' => $item]);
    }

    public function updateFeature(Request $request, $id)
    {
        $item = HotelFeature::where('owner_id', getOwnerParentId())->find($id);
        if (!$item) return responseError('not_found', ['Feature not found'], 404);
        $item->update([
            'name' => $request->input('title', $item->name),
            'description' => $request->input('description', $item->description),
            'icon' => $request->input('icon', $item->icon),
            'is_active' => $request->input('status', $item->is_active),
        ]);
        return responseSuccess('feature_updated', ['Feature updated'], ['feature' => $item]);
    }

    public function destroyFeature($id)
    {
        $item = HotelFeature::where('owner_id', getOwnerParentId())->find($id);
        if (!$item) return responseError('not_found', ['Feature not found'], 404);
        $item->delete();
        return responseSuccess('feature_deleted', ['Feature deleted']);
    }

    // ─── PAGES ─────────────────────────────────────────────────────────

    public function pages()
    {
        $data = WebsitePage::where('owner_id', getOwnerParentId())->latest()->paginate(getPaginate());
        return responseSuccess('pages', ['Pages fetched'], ['pages' => $data]);
    }

    public function storePage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new WebsitePage();
        $item->owner_id = getOwnerParentId();
        $item->title = $request->title;
        $item->slug = \Illuminate\Support\Str::slug($request->title);
        $item->content = $request->content;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('page_created', ['Page created'], ['page' => $item]);
    }

    public function updatePage(Request $request, $id)
    {
        $item = WebsitePage::where('owner_id', getOwnerParentId())->find($id);
        if (!$item) return responseError('not_found', ['Page not found'], 404);
        $item->update($request->only(['title', 'content', 'status']));
        return responseSuccess('page_updated', ['Page updated'], ['page' => $item]);
    }

    public function destroyPage($id)
    {
        $item = WebsitePage::where('owner_id', getOwnerParentId())->find($id);
        if (!$item) return responseError('not_found', ['Page not found'], 404);
        $item->delete();
        return responseSuccess('page_deleted', ['Page deleted']);
    }
}
