<?php

return [
    
    /*
    |--------------------------------------------------------------------------
    | Default Payment Gateway
    |--------------------------------------------------------------------------
    |
    | This option controls the default payment gateway that will be used
    | for processing payments. You may set this to any gateway defined
    | in the "gateways" array below.
    |
    */
    
    'default' => env('PAYMENT_DEFAULT_GATEWAY', 'fpx'),
    
    /*
    |--------------------------------------------------------------------------
    | Payment Gateways
    |--------------------------------------------------------------------------
    |
    | Here you may configure the payment gateways for your application.
    | Each gateway can have different settings and credentials.
    |
    */
    
    'gateways' => [
        
        'fpx' => [
            'merchant_id' => env('FPX_MERCHANT_ID', ''),
            'secret_key' => env('FPX_SECRET_KEY', ''),
            'endpoint' => env('FPX_ENDPOINT', 'https://www.fpx.com.my/fpxonline/fpxui'),
            'sandbox' => env('FPX_SANDBOX', true),
            'currency' => 'MYR',
            'timeout' => 1800, // 30 minutes
        ],
        
        'stripe' => [
            'public_key' => env('STRIPE_PUBLIC_KEY', ''),
            'secret_key' => env('STRIPE_SECRET_KEY', ''),
            'webhook_secret' => env('STRIPE_WEBHOOK_SECRET', ''),
            'currency' => 'MYR',
            'sandbox' => env('STRIPE_SANDBOX', true),
        ],
        
        'ipay88' => [
            'merchant_code' => env('IPAY88_MERCHANT_CODE', ''),
            'merchant_key' => env('IPAY88_MERCHANT_KEY', ''),
            'endpoint' => env('IPAY88_ENDPOINT', 'https://payment.ipay88.com.my/epayment/entry.asp'),
            'sandbox' => env('IPAY88_SANDBOX', true),
            'currency' => 'MYR',
        ],
        
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Malaysian Tax Settings
    |--------------------------------------------------------------------------
    |
    | Configure Malaysian tax settings including SST rate and GST settings
    |
    */
    
    'tax' => [
        'sst_rate' => 6.0, // 6% SST for Malaysia
        'gst_rate' => 0.0, // GST replaced by SST
        'include_tax_in_price' => false,
        'tax_number' => env('COMPANY_GST_NUMBER', ''),
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Currency Settings
    |--------------------------------------------------------------------------
    |
    | Configure currency formatting and conversion settings
    |
    */
    
    'currency' => [
        'default' => 'MYR',
        'symbol' => 'RM',
        'decimal_places' => 2,
        'thousands_separator' => ',',
        'decimal_separator' => '.',
        'minimum_amount' => 1.00,
        'maximum_amount' => 999999.99,
        'rounding' => 'nearest_5sen', // Malaysian rounding rule
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Payment Limits
    |--------------------------------------------------------------------------
    |
    | Configure payment amount limits and restrictions
    |
    */
    
    'limits' => [
        'fpx' => [
            'min_amount' => 1.00,
            'max_amount' => 30000.00,
            'daily_limit' => 100000.00,
        ],
        'card' => [
            'min_amount' => 1.00,
            'max_amount' => 50000.00,
            'daily_limit' => 200000.00,
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Webhook Settings
    |--------------------------------------------------------------------------
    |
    | Configure webhook settings for payment gateway callbacks
    |
    */
    
    'webhooks' => [
        'verify_signature' => true,
        'timeout' => 30,
        'retry_failed' => true,
        'max_retries' => 3,
        'allowed_ips' => [
            // Add payment gateway IPs here
            '127.0.0.1',
            '::1',
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Receipt & Invoice Settings
    |--------------------------------------------------------------------------
    |
    | Configure automatic receipt and invoice generation
    |
    */
    
    'receipts' => [
        'auto_generate' => true,
        'email_to_customer' => true,
        'include_company_logo' => true,
        'include_terms' => true,
        'template' => 'receipts.default',
    ],
    
    'invoices' => [
        'auto_generate' => true,
        'prefix' => 'INV',
        'number_length' => 6,
        'email_to_customer' => true,
        'due_days' => 30,
        'template' => 'invoices.default',
    ],
    
];