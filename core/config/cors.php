<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Mobile apps don't honor CORS — these settings only constrain browser
    | callers (web admin/owner panels, browser-based debuggers, embedded
    | webviews). We allow the production domain + any *.pixelgo.live tenant
    | subdomain, plus standard localhost ports for development.
    |
    | To open this up for additional domains in production, set
    | CORS_ALLOWED_ORIGINS=https://foo.com,https://bar.com in .env.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'ipn/*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_filter(array_merge([
        'https://pixelgo.live',
        'https://www.pixelgo.live',
        'http://localhost',
        'http://localhost:3000',
        'http://localhost:8000',
        'http://127.0.0.1',
        'http://127.0.0.1:8000',
    ], explode(',', env('CORS_ALLOWED_ORIGINS', '')))),

    'allowed_origins_patterns' => [
        '#^https://([a-z0-9-]+\.)?pixelgo\.live$#',
    ],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
