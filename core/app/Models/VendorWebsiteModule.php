<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendorWebsiteModule extends Model
{
    protected $table = 'vendor_website_modules';

    protected $fillable = [
        'website_id', 'module', 'hotel_id', 'is_active', 'sort_order',
        'section_name', 'section_slug', 'section_description',
        'hero_image', 'settings'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'settings' => 'array',
        'sort_order' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($module) {
            if (empty($module->section_slug)) {
                $module->section_slug = $module->module;
            }
            if (empty($module->section_name)) {
                $module->section_name = ucfirst($module->module);
            }
        });
    }

    public function website(): BelongsTo
    {
        return $this->belongsTo(VendorWebsite::class, 'website_id');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function outlets(): HasMany
    {
        return $this->hasMany(VendorWebsiteModuleOutlet::class, 'website_module_id')->orderBy('sort_order');
    }

    public function activeOutlets()
    {
        return $this->outlets()
            ->whereHas('outlet', fn($q) => $q->where('is_active', true));
    }

    public function getOutletListAttribute()
    {
        return $this->activeOutlets()->with('outlet')->get()->pluck('outlet');
    }

    /**
     * Get the display label for this module
     */
    public function getLabelAttribute(): string
    {
        $labels = [
            'hotel' => 'Hotel',
            'restaurant' => 'Restaurant',
            'bar' => 'Bar',
            'banquet' => 'Banquet Hall',
            'resort' => 'Resort',
        ];

        return $this->section_name ?: ($labels[$this->module] ?? ucfirst($this->module));
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByModule($query, string $module)
    {
        return $query->where('module', $module);
    }
}
