<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Third Party Services & OAuth Authentication
    |--------------------------------------------------------------------------
    |
    | Configuration for Google and Facebook OAuth 2.0 social sign-in/up providers.
    |
    */

    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID', ''),
        'client_secret' => env('GOOGLE_CLIENT_SECRET', ''),
        'redirect_uri'  => env('GOOGLE_REDIRECT_URI', rtrim((string) env('APP_URL', 'http://localhost/premium-tech-ecommerce-1'), '/') . '/auth/google/callback'),
        'enabled'       => (bool) env('GOOGLE_AUTH_ENABLED', true),
    ],

    'facebook' => [
        'client_id'     => env('FACEBOOK_CLIENT_ID', ''),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET', ''),
        'redirect_uri'  => env('FACEBOOK_REDIRECT_URI', rtrim((string) env('APP_URL', 'http://localhost/premium-tech-ecommerce-1'), '/') . '/auth/facebook/callback'),
        'enabled'       => (bool) env('FACEBOOK_AUTH_ENABLED', true),
    ],
];
