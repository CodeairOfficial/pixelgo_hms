<?php

/*
|--------------------------------------------------------------------------
| Razorpay Configuration
|--------------------------------------------------------------------------
|
| Backend code calls config('razorpay.key') / config('razorpay.secret').
| Without this file present, those calls return null even when the env vars
| are populated (and once `php artisan config:cache` runs, env() calls
| anywhere outside config files also return null). Declaring the values
| here is the canonical Laravel way to expose them everywhere.
|
*/

return [
    'key'    => env('RAZORPAY_KEY'),
    'secret' => env('RAZORPAY_SECRET'),
    'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
    // RazorpayX Payouts (Phase 2b): same API key/secret as the gateway
    // (existing merchants reuse their key for Payout APIs); the X
    // account number is the source account for every payout, and the
    // X webhook secret is distinct from the gateway webhook secret.
    // All env-backed, empty by default — no live values in code.
    'x_account_number' => env('RAZORPAYX_ACCOUNT_NUMBER'),
    'x_webhook_secret' => env('RAZORPAYX_WEBHOOK_SECRET'),
];
