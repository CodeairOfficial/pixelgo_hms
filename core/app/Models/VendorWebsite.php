<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorWebsite extends Model
{
    use SoftDeletes;

    protected $table = 'vendor_websites';

    protected $fillable = [
        'owner_id', 'hotel_id', 'website_type', 'template_id', 'domain_type', 'subdomain', 'custom_domain',
        'cname_record', 'is_domain_verified', 'logo_image', 'favicon',
        'primary_color', 'secondary_color', 'accent_color', 'background_color',
        'text_color', 'custom_css', 'custom_js', 'seo_title', 'seo_description',
        'seo_keywords', 'og_image', 'mobile_banner', 'is_active', 'allow_guest_booking',
        'require_guest_login', 'enable_testimonials', 'enable_blog',
        'enable_chat', 'google_analytics_id', 'google_tag_manager_id',
        'facebook_pixel_id'
    ];

    protected $casts = [
        'is_domain_verified' => 'boolean',
        'is_active' => 'boolean',
        'allow_guest_booking' => 'boolean',
        'require_guest_login' => 'boolean',
        'enable_testimonials' => 'boolean',
        'enable_blog' => 'boolean',
        'enable_chat' => 'boolean',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    /**
     * Get website modules (business model sections)
     */
    public function modules(): HasMany
    {
        return $this->hasMany(VendorWebsiteModule::class, 'website_id')->orderBy('sort_order');
    }

    /**
     * Get active website modules
     */
    public function activeModules(): HasMany
    {
        return $this->modules()->where('is_active', true);
    }

    /**
     * Get the first/default hotel for backward compatibility
     */
    public function getFirstHotelAttribute()
    {
        if ($this->hotel_id) return $this->hotel;

        $firstModule = $this->activeModules()->whereNotNull('hotel_id')->first();
        return $firstModule?->hotel;
    }

    /**
     * Get all the hotels associated with this website
     */
    public function getHotelsAttribute()
    {
        $hotelIds = $this->activeModules()->whereNotNull('hotel_id')->pluck('hotel_id');
        return Hotel::whereIn('id', $hotelIds)->get();
    }

    public function pages(): HasMany
    {
        return $this->hasMany(WebsitePage::class, 'owner_id', 'owner_id');
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class, 'owner_id', 'owner_id')
            ->where('is_approved', true);
    }

    public function features(): HasMany
    {
        return $this->hasMany(HotelFeature::class, 'owner_id', 'owner_id')
            ->where('is_active', true);
    }

    public function sliders(): HasMany
    {
        return $this->hasMany(WebsiteSlider::class, 'owner_id', 'owner_id');
    }

    /**
     * Website guests on the UNIFIED identity: Guest rows reached via
     * the vendor's hotels. (Was guestAccounts() on the legacy
     * GuestAccount model — no callers; renamed in the 2026-11-13
     * GuestAccount-vs-Guest unification.)
     */
    public function guests(): HasManyThrough
    {
        return $this->hasManyThrough(Guest::class, Hotel::class, 'owner_id', 'hotel_id', 'owner_id', 'id');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(WebsiteFaq::class, 'owner_id', 'owner_id');
    }

    public function customDomain(): HasMany
    {
        // C13: custom_domains is keyed by hotel_id (owner_id was dropped
        // by a later migration); a VendorWebsite is per-hotel.
        return $this->hasMany(CustomDomain::class, 'hotel_id', 'hotel_id');
    }

    public function tenantCustomDomains(): HasMany
    {
        return $this->hasMany(TenantCustomDomain::class, 'vendor_id', 'owner_id');
    }

    public function tenantCustomDomain(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(TenantCustomDomain::class, 'vendor_id', 'owner_id')
            ->whereIn('verification_status', ['verified', 'active']);
    }

    public function analytics(): HasMany
    {
        // C14: website_analytics has no website_id; it is keyed by hotel.
        return $this->hasMany(WebsiteAnalytic::class, 'hotel_id', 'hotel_id');
    }

    public function getDomainUrl(?string $module = null): string
    {
        $baseUrl = '';

        if ($this->domain_type === 'custom' && $this->custom_domain && $this->is_domain_verified) {
            $baseUrl = 'https://' . $this->custom_domain;
        } elseif ($this->domain_type === 'subdomain' && $this->subdomain && $this->is_domain_verified) {
            $baseUrl = 'https://' . $this->subdomain . '.' . config('app.domain', 'pixelgohms.com');
        } else {
            $baseUrl = rtrim(config('app.url'), '/');
        }

        if ($module) {
            return $baseUrl . '/' . $module;
        }

        return $baseUrl;
    }

    public function getDomainAttribute(): string
    {
        return $this->custom_domain ?? ($this->subdomain . '.' . config('app.domain', 'pixelgohms.com'));
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_domain_verified', true);
    }

    /**
     * Get all business model sections this website represents
     */
    public function getActiveModuleTypes(): array
    {
        return $this->activeModules()->pluck('module')->toArray();
    }
}
