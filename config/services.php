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

    /*
    |--------------------------------------------------------------------------
    | Payment Gateway Configuration
    |--------------------------------------------------------------------------
    */
    'default_payment_gateway' => env('DEFAULT_PAYMENT_GATEWAY', 'razorpay'),
    'enabled_payment_gateways' => explode(',', env('ENABLED_PAYMENT_GATEWAYS', 'razorpay,stripe,paypal')),

    'razorpay' => [
        'key_id' => env('RAZORPAY_KEY_ID'),
        'key_secret' => env('RAZORPAY_KEY_SECRET'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
    ],

    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
    ],

    'paypal' => [
        'client_id' => env('PAYPAL_CLIENT_ID'),
        'secret' => env('PAYPAL_SECRET'),
        'mode' => env('PAYPAL_MODE', 'sandbox'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
        'sheets_credentials_path' => env('GOOGLE_SHEETS_CREDENTIALS', 'storage/app/google/service-account.json'),
        'sheets_credentials_json' => env('GOOGLE_SHEETS_CREDENTIALS_JSON'),
        // Mobile app client IDs for id_token audience validation. Supports multiple (iOS + Android).
        'audiences' => array_filter([
            env('GOOGLE_IOS_CLIENT_ID'),
            env('GOOGLE_ANDROID_CLIENT_ID'),
        ]),
    ],

    'google_analytics' => [
        'measurement_id' => env('GA_MEASUREMENT_ID') ?: env('GOOGLE_ANALYTICS_ID'),
        'stream_id' => env('GOOGLE_ANALYTICS_STREAM_ID', '2360896180'),
        'stream_url' => env('GOOGLE_ANALYTICS_STREAM_URL', 'https://zziippee.com'),
        'stream_name' => env('GOOGLE_ANALYTICS_STREAM_NAME', 'zziippee'),
    ],

];
