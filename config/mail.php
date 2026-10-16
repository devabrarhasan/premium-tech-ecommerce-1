<?php

return [
    'driver' => env('MAIL_MAILER', 'smtp'),
    'host' => env('MAIL_HOST', 'mail.abrarhasan.dev'),
    'port' => (int) env('MAIL_PORT', 587),
    'username' => env('MAIL_USER', 'contact@abrarhasan.dev'),
    'password' => env('MAIL_PASSWORD', 'Ethen5264'),
    'encryption' => env('MAIL_ENCRYPTION', 'tls'),
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'contact@abrarhasan.dev'),
        'name' => env('MAIL_FROM_NAME', 'ubuyee'),
    ],
    'admin_email' => env('MAIL_ADMIN_ADDRESS', 'contact@abrarhasan.dev'),
];

