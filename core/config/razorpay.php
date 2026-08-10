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
];
