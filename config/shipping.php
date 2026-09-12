<?php

declare(strict_types=1);

return [
    'inside_dhaka' => (float) env('SHIPPING_INSIDE_DHAKA', 60.00),
    'outside_dhaka' => (float) env('SHIPPING_OUTSIDE_DHAKA', 120.00),
    'free_threshold' => (float) env('SHIPPING_FREE_THRESHOLD', 50000.00),
    'standard_delivery_days' => '2-4 Business Days',
    'express_delivery_days' => '24-48 Hours (Inside Dhaka)',
];
