<?php

/*
|--------------------------------------------------------------------------
| PixelGo competitor-gap settings (C1-C14)
|--------------------------------------------------------------------------
| Config-driven defaults for the competitor stream. NOTHING here invents a
| user decision: where the roadmap says the user must decide (C3 price,
| C10 sell-or-state, C13 build-or-remove), the default is an explicit
| placeholder / "not sold" state and the decision is reported as open.
| Admin-editable values live here so a setting change never needs a deploy.
*/

return [

    // C2 night audit: tax rates are read from settings, never hardcoded.
    // Defaults below are the Indian GST slabs most hotels use; an owner
    // overrides them per property from the tax settings screen.
    'tax' => [
        'room_rate' => (float) env('PIXELGO_ROOM_TAX_RATE', 12.0),
        'restaurant_rate' => (float) env('PIXELGO_RESTAURANT_TAX_RATE', 5.0),
    ],

    // C3 transparent pricing. The price itself is a USER decision and is
    // NOT set here: flat_rate_inr is null on purpose, which the public
    // pricing page renders as "Price to be announced — contact us".
    // Do not publish a rupee figure until the user sets one.
    'pricing' => [
        'flat_rate_inr' => env('PIXELGO_FLAT_RATE_INR', null),
        'per_room_minimum' => false, // no per-room minimum for small hotels
        'pause_during_closure' => true,
        'refund_rules' => 'Subscription pauses while the property is closed and resumes on reopening. '
            . 'Prepaid amounts for paused months are credited, not forfeited. '
            . 'Cancellation refunds the unused full months; the current month is non-refundable once started.',
    ],

    // C6 human support SLA (config-driven; no phone number is hardcoded
    // anywhere — the WhatsApp line is read from settings per hotel).
    'support' => [
        'response_hours_standard' => 4,
        'response_hours_urgent' => 1,
        'night_cover_start' => '18:00',
        'night_cover_end' => '08:00',
        'whatsapp_number' => env('PIXELGO_SUPPORT_WHATSAPP', null),
    ],

    // C9 Form C: FRRO reporting deadlines from guest check-in.
    'form_c' => [
        'deadline_12h' => true,
        'deadline_24h' => true,
    ],

    // C12: blocked-room auto-release and outstanding-payment reminders.
    'blocked_rooms' => [
        // A hold past this many minutes without a confirmed booking releases.
        'hold_ttl_minutes' => (int) env('PIXELGO_HOLD_TTL_MINUTES', 30),
        'cutoff_time' => '18:00', // rooms blocked past this time auto-release
    ],
    'reminders' => [
        'outstanding_daily_hour' => 9, // 09:00 local, once a day
        'min_outstanding_inr' => 1,
    ],

    // C5 iCal stopgap: availability only. Feeds refresh on this cadence;
    // the 2-6 hour lag and double-booking risk are stated on the sync
    // screen and in docs/channex-ota-coverage-note-2026-11-17.md.
    'ical' => [
        'sync_interval_minutes' => 120,
        'max_lag_hours' => 6,
    ],

    // C10 Google Hotel Ads / meta-search: NOT SOLD until the user flips it.
    // The public statement page reads this flag; selling it later means
    // setting sold=true AND publishing the fee up front (see C10 note).
    'meta_search' => [
        'sold' => false,
        'fee_stated_up_front' => true,
    ],

    // C13 light general ledger: cash-box types used for expense categories.
    'ledger' => [
        'cash_box_types' => ['cash', 'bank', 'upi', 'card', 'wallet'],
        'default_currency' => 'INR',
    ],

    // C4 group bookings.
    'group_booking' => [
        'min_rooms' => 2,
        'allow_split_dates' => true,
        // A quotation stays open this many days before it expires.
        'quotation_valid_days' => 14,
    ],

    // C1 offline outbox conflict rules.
    'offline' => [
        // check-in / check-out are state-machine guarded server-side:
        // a replayed check-out of an already checked-out booking is a
        // 409 conflict, never a duplicate charge. Housekeeping and room
        // status use last-write-wins by server timestamp.
        'max_retries' => 5,
    ],
];
