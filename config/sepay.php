<?php

return [
    'bank' => env('SEPAY_BANK', 'MBBank'),
    'account_number' => env('SEPAY_ACCOUNT_NUMBER', '0123456789'),
    'account_name' => env('SEPAY_ACCOUNT_NAME', 'CROWN OF ASH STUDIO'),
    'webhook_api_key' => env('SEPAY_WEBHOOK_API_KEY', 'sepay-demo-webhook-key'),
    'order_prefix' => env('SEPAY_ORDER_PREFIX', 'COA'),
    'qr_template' => env('SEPAY_QR_TEMPLATE', 'compact'),
    'allow_simulate' => (bool) env('SEPAY_ALLOW_SIMULATE', env('APP_ENV', 'local') !== 'production'),
];
