<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | This application serves an Inertia SPA — all page requests are same-origin
    | and do not require CORS. This config applies only to the /api/* prefix for
    | any future cross-origin consumers (mobile app, third-party integrations).
    |
    | Allowed origins:
    |   - https://zziippee.com           production
    |   - https://*.zziippee.com         production subdomains
    |   - https://*.laravel.cloud        UAT (zziippee.laravel.cloud)
    |   - http://localhost:*             local dev
    |   - http://127.0.0.1:*            local dev
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    'allowed_origins' => [],

    'allowed_origins_patterns' => [
        '#^https://zziippee\.com$#',
        '#^https://[a-z0-9-]+\.zziippee\.com$#',
        '#^https://[a-z0-9-]+\.laravel\.cloud$#',
        '#^http://(localhost|127\.0\.0\.1)(:\d+)?$#',
    ],

    'allowed_headers' => ['Content-Type', 'X-Requested-With', 'Authorization', 'X-XSRF-TOKEN'],

    'exposed_headers' => [],

    'max_age' => 3600,

    'supports_credentials' => true,

];
