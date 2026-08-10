<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebsitePage extends Model
{
    use SoftDeletes;

    protected $table = 'website_pages';

    protected $fillable = [
        'owner_id', 'hotel_id', 'title', 'slug', 'content', 'template_type',
        'seo_title', 'seo_description', 'seo_keywords', 'featured_image',
        'display_in_menu', 'menu_position', 'is_published', 'publish_date',
        'views_count', 'module_type'
    ];

    protected $casts = [
        'display_in_menu' => 'boolean',
        'is_published' => 'boolean',
        'publish_date' => 'datetime',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->whereNotNull('publish_date')
            ->where('publish_date', '<=', now());
    }

    public function scopeInMenu($query)
    {
        return $query->where('display_in_menu', true)
            ->orderBy('menu_position');
    }

    public function incrementViewCount(): void
    {
        $this->increment('views_count');
    }

    public function getUrlAttribute(): string
    {
        return '/page/' . $this->slug;
    }
}