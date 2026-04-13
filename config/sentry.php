<?php

/**
    * Sentry Configuration (Preparation for Installation)
    *
    * To install Sentry:
    * 1. Run: composer require sentry/sentry-laravel
    * 2. Run: php artisan vendor:publish --provider="Sentry\Laravel\ServiceProvider"
    * 3. Configure DSN in .env: SENTRY_LARAVEL_DSN=https://your-dsn@sentry.io/your-project-id
    *
    * This file is a template for when Sentry is installed.
    */

return [

    /*
    |--------------------------------------------------------------------------
    | DSN
    |--------------------------------------------------------------------------
    |
    | The Sentry DSN (Data Source Name) configures the client to send events
    | to your Sentry project. Configure in .env as: SENTRY_LARAVEL_DSN=...
    |
    */

    'dsn' => env('SENTRY_LARAVEL_DSN'),

    /*
    |--------------------------------------------------------------------------
    | Release
    |--------------------------------------------------------------------------
    |
    | The release identifier for your application. This helps you group issues
    | by release in Sentry.
    |
    */

    'release' => env('SENTRY_RELEASE'),

    /*
    |--------------------------------------------------------------------------
    | Environment
    |--------------------------------------------------------------------------
    |
    | The environment will be sent to Sentry along with the error. This can
    | be any string, but is commonly set to the current Laravel environment.
    |
    */

    'environment' => env('APP_ENV'),

    /*
    |--------------------------------------------------------------------------
    | Sample Rate
    |--------------------------------------------------------------------------
    |
    | Configure the sample rate to control the percentage of events to send.
    | Values range from 0.0 (no events) to 1.0 (all events).
    |
    */

    'sample_rate' => env('SENTRY_SAMPLE_RATE', 1.0),

    /*
    |--------------------------------------------------------------------------
    | Tracing
    |--------------------------------------------------------------------------
    |
    | Enable Laravel's tracing features to capture database queries, HTTP
    | requests, and other operations as spans in Sentry.
    |
    */

    'tracing' => [
        'enabled' => env('SENTRY_TRACING_ENABLED', false),
        'sample_rate' => env('SENTRY_TRACING_SAMPLE_RATE', 0.1),
    ],

    /*
    |--------------------------------------------------------------------------
    | Exceptions
    |--------------------------------------------------------------------------
    |
    | Configure which exceptions should be reported to Sentry.
    |
    */

    'throw' => env('SENTRY_THROW_EXCEPTION', false),

];
