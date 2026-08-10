<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'openweather' => [
        'key' => env('OPENWEATHER_API_KEY'),
    ],

    // Sprint 7.1 — E-invoice IRP (ClearTax scaffold). Leave blank to fall
    // back to NullEInvoiceProvider on deployments without a contract.
    'cleartax' => [
        'token'    => env('CLEARTAX_TOKEN'),
        'gstin'    => env('CLEARTAX_GSTIN'),
        'base_url' => env('CLEARTAX_BASE_URL'),
    ],

    // Sprint 8.1 — OTA channel manager (SiteMinder scaffold). Leave blank
    // to fall back to NullChannelManagerProvider.
    'siteminder' => [
        'client_id'     => env('SITEMINDER_CLIENT_ID'),
        'client_secret' => env('SITEMINDER_CLIENT_SECRET'),
        'property_id'   => env('SITEMINDER_PROPERTY_ID'),
        'base_url'      => env('SITEMINDER_BASE_URL'),
        'auth_url'      => env('SITEMINDER_AUTH_URL'),
    ],

];
