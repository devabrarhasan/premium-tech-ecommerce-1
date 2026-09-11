<?php

return [
    'name' => env('APP_NAME', 'TechStore'),
    'env' => env('APP_ENV', 'production'),
    'debug' => env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost/premium-tech-ecommerce-1'),
    'timezone' => 'Asia/Dhaka',
    'locale' => 'en',
    'currency' => [
        'code' => 'BDT',
        'symbol' => '৳',
        'rate' => 1.0,
    ],
    // PRD Scope Constraints
    'product_limit' => 50,
    'primary_pages_limit' => 8,
];
