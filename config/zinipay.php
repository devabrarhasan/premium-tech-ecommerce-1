<?php

return [
    'api_key' => env('ZINIPAY_API_KEY', ''),
    'webhook_secret' => env('ZINIPAY_WEBHOOK_SECRET', ''),
    'mode' => env('ZINIPAY_MODE', 'sandbox'),
    'base_url' => env('ZINIPAY_BASE_URL', 'https://api.zinipay.com'),
    'endpoints' => [
        'create_payment' => '/v1/payment/create',
        'verify_payment' => '/v1/payment/verify',
    ],
    'currency' => 'BDT',
];
