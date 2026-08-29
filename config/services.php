<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    'waha' => [
        'base_url' => env('WAHA_BASE_URL', 'http://127.0.0.1:3000'),
        'api_key' => env('WAHA_API_KEY'),
    ],

    'duitku' => [
        'merchant_code' => env('DUITKU_MERCHANT_CODE', ''),
        'api_key' => env('DUITKU_API_KEY', ''),
        'is_production' => (bool) env('DUITKU_IS_PRODUCTION', false),
        'expiry_period' => env('DUITKU_EXPIRY_PERIOD') ? (int) env('DUITKU_EXPIRY_PERIOD') : null,
        'sandbox_base_url' => 'https://sandbox.duitku.com/webapi',
        'passport_base_url' => 'https://passport.duitku.com/webapi',
        'sandbox_pop_url' => 'https://app-sandbox.duitku.com/lib/js/duitku.js',
        'passport_pop_url' => 'https://app-prod.duitku.com/lib/js/duitku.js',
    ],

];
