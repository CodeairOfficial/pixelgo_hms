<?php

/*
|--------------------------------------------------------------------------
| PixelGo Marketplace configuration
|--------------------------------------------------------------------------
|
| Admin-editable defaults for the guest marketplace (A1/A2/A3/A4/A6).
| Every value here is a product default, not a user decision: where the
| roadmap states a recommended default it is used below and noted; where
| no default exists the value is config-driven so an admin can change it
| without a code deploy. Env overrides exist for the values an operator
| is most likely to tune.
|
| Open decisions (see roadmap §7, not decided here):
|  - loyalty point cash value (1 point = Rs 1 below);
|  - bar minimum age (21 below; Indian states set 18/21/25 by law);
|  - kids pricing factor (0.0 = free below, roadmap default).
*/

return [

    'loyalty' => [
        // Roadmap §7.22 recommended default: 1 point per Rs 100 on
        // completed stays, burn capped at 10% of the booking total,
        // points expire after 12 months.
        'earn_per_rupees' => (int) env('MARKETPLACE_LOYALTY_EARN_PER_RUPEES', 100),
        'burn_cap_percent' => (float) env('MARKETPLACE_LOYALTY_BURN_CAP_PERCENT', 10),
        'point_value_rs' => (float) env('MARKETPLACE_LOYALTY_POINT_VALUE_RS', 1),
        'expiry_months' => (int) env('MARKETPLACE_LOYALTY_EXPIRY_MONTHS', 12),
    ],

    'resort' => [
        // Roadmap §7.20: code currently assumes kids are free. Keep free
        // as the default, as a config value (0.0 = free, 0.5 = half price,
        // 1.0 = full price per kid).
        'kids_price_factor' => (float) env('MARKETPLACE_RESORT_KIDS_PRICE_FACTOR', 0),
        // Default per-package guest capacity when a package has none set.
        'default_capacity' => (int) env('MARKETPLACE_RESORT_DEFAULT_CAPACITY', 10),
    ],

    'dining' => [
        // Server-side bar age gate. No user decision exists yet (roadmap
        // §7.21: self-declaration vs ID check at venue is a legal input);
        // 21 is the config default and the venue must still ID-check.
        'bar_min_age' => (int) env('MARKETPLACE_BAR_MIN_AGE', 21),
        // Cleanup buffer (minutes) held between banquet events.
        'banquet_buffer_minutes' => (int) env('MARKETPLACE_BANQUET_BUFFER_MINUTES', 60),
    ],

    'booking' => [
        // Idempotency-Key replay window for booking/hold endpoints.
        'idempotency_ttl_hours' => (int) env('MARKETPLACE_IDEMPOTENCY_TTL_HOURS', 24),
        // Inventory hold length (minutes). Matches InstantBookingController.
        'hold_minutes' => (int) env('MARKETPLACE_HOLD_MINUTES', 10),
        // Cancellation defaults (roadmap §7.15 proposal, not yet confirmed
        // by the user): 24h hotels, 48h banquets, no free cancellation for
        // restaurant/bar tables within 2h of the slot.
        'hotel_free_cancel_hours' => (int) env('MARKETPLACE_HOTEL_FREE_CANCEL_HOURS', 24),
        'banquet_free_cancel_hours' => (int) env('MARKETPLACE_BANQUET_FREE_CANCEL_HOURS', 48),
        'table_free_cancel_hours' => (int) env('MARKETPLACE_TABLE_FREE_CANCEL_HOURS', 2),
    ],

    'analytics' => [
        // How long raw marketplace funnel events are kept.
        'event_retention_days' => (int) env('MARKETPLACE_ANALYTICS_RETENTION_DAYS', 90),
    ],
];
