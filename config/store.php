<?php

return [
    'shipping_fee' => (int) env('STORE_SHIPPING_FEE', 80),
    'free_shipping_threshold' => (int) env('STORE_FREE_SHIPPING_THRESHOLD', 3000),
    'currency' => '৳',
];
