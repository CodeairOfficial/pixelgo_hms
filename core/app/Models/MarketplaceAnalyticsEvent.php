<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketplaceAnalyticsEvent extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'properties' => 'array',
    ];

    public const EVENT_SEARCH = 'search';
    public const EVENT_SEARCH_NO_RESULT = 'search_no_result';
    public const EVENT_HOLD_CREATED = 'hold_created';
    public const EVENT_BOOKING_CREATED = 'booking_created';
    public const EVENT_BOOKING_CANCELLED = 'booking_cancelled';
    public const EVENT_BOOKING_MODIFIED = 'booking_modified';
    public const EVENT_PRICE_ALERT_CREATED = 'price_alert_created';
    public const EVENT_HOME_VIEW = 'home_view';
}
