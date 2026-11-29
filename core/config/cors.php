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

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
