<?php

return [
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'merchant_id' => env('MIDTRANS_MERCHANT_ID'),
    'is_production' => env('MIDTRANS_SANDBOX', true) ? false : true,
    'is_sanitized' => true,
    'is_3ds' => true,
    'payment_expiry' => env('MIDTRANS_PAYMENT_EXPIRY', 24),
];
