<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorWebsiteSection extends Model
{
    protected $table = 'vendor_website_sections';

    protected $fillable = [
        'owner_id',
        'outlet_id',
        'page_key',
        'section_key',
        'badge_text',
        'title',
        'subtitle',
        'body_content',
        'primary_image',
        'secondary_image',
        'extra_data',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'extra_data' => 'array',
        'is_active' => 'boolean',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_id');
    }
}
