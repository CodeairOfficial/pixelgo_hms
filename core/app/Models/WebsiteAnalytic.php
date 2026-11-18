<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsiteAnalytic extends Model
{
    protected $table = 'website_analytics';

    // B3: the live table is the AGGREGATE shape (one row per owner/hotel/
    // outlet/date/page_url with summed counters), not per-visit rows.
    // WebsiteBuilderController already reads it this way (SUM of
    // unique_visitors); the per-visit columns never existed live.
    protected $fillable = [
        'owner_id', 'hotel_id', 'outlet_id', 'date', 'page_url',
        'page_views', 'unique_visitors', 'bounce_rate',
        'avg_session_duration', 'bookings_initiated', 'bookings_completed',
    ];

    protected $casts = [
        'date' => 'date',
        'page_views' => 'integer',
        'unique_visitors' => 'integer',
        'bounce_rate' => 'decimal:2',
        'avg_session_duration' => 'decimal:2',
        'bookings_initiated' => 'integer',
        'bookings_completed' => 'integer',
    ];

    public function website(): BelongsTo
    {
        // C14: website_analytics has no website_id; it is keyed by hotel.
        return $this->belongsTo(VendorWebsite::class, 'hotel_id', 'hotel_id');
    }
}
