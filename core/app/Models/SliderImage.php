<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SliderImage extends Model
{
    protected $table = 'slider_images';

    protected $fillable = [
        'slider_id', 'image', 'video', 'title', 'description', 'cta_button_text',
        'cta_button_url', 'position', 'alt_text'
    ];

    public function slider(): BelongsTo
    {
        return $this->belongsTo(WebsiteSlider::class, 'slider_id');
    }

    public function getImageUrlAttribute(): string
    {
        return asset('storage/' . $this->image);
    }
}