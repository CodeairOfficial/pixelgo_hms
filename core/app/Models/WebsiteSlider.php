<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WebsiteSlider extends Model
{
    protected $table = 'website_sliders';

    protected $fillable = [
        'owner_id', 'hotel_id', 'name', 'title', 'subtitle', 'description', 'slider_type', 'position', 'is_active',
        'effect', 'transition_time'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(SliderImage::class, 'slider_id')->orderBy('position');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('slider_type', $type);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}