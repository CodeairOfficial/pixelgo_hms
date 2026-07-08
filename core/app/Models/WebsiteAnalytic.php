<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsiteAnalytic extends Model
{
    protected $table = 'website_analytics';

    protected $fillable = [
        'website_id', 'module_type', 'page_url', 'visitor_ip',
        'user_agent', 'referrer', 'country', 'device_type', 'visited_at'
    ];

    protected $casts = [
        'visited_at' => 'datetime',
    ];

    public $timestamps = false;

    public function website(): BelongsTo
    {
        return $this->belongsTo(VendorWebsite::class, 'website_id');
    }
}
