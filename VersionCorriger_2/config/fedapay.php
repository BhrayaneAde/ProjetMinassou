<?php

return [
    /*
    |--------------------------------------------------------------------------
    | FedaPay Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for FedaPay payment gateway
    |
    */

    'public_key' => env('FEDAPAY_PUBLIC_KEY'),
    'secret_key' => env('FEDAPAY_SECRET_KEY'),
    'sandbox' => env('FEDAPAY_SANDBOX', true),
    'webhook_secret' => env('FEDAPAY_WEBHOOK_SECRET'),
    
    /*
    |--------------------------------------------------------------------------
    | API Settings
    |--------------------------------------------------------------------------
    */
    
    'api_base' => env('FEDAPAY_SANDBOX', true) 
        ? 'https://sandbox-api.fedapay.com' 
        : 'https://api.fedapay.com',
    
    'api_version' => 'v1',
    
    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    */
    
    'currency' => 'XOF', // Franc CFA
    
    /*
    |--------------------------------------------------------------------------
    | Callback URLs
    |--------------------------------------------------------------------------
    */
    
    'callback_url' => env('APP_URL') . '/api/fedapay/webhook',
    'cancel_url' => env('APP_URL') . '/payment/cancel',
    'return_url' => env('APP_URL') . '/payment/success',
];
