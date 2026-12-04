<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'camprent_payment' => [
        'bank_name' => env('CAMPRENT_BANK_NAME'),
        'bank_account_name' => env('CAMPRENT_BANK_ACCOUNT_NAME'),
        'bank_account_number' => env('CAMPRENT_BANK_ACCOUNT_NUMBER'),
        'qris_image_path' => env('CAMPRENT_QRIS_IMAGE_PATH'),
        'bank_accounts' => json_decode((string) env('CAMPRENT_BANK_ACCOUNTS', '{}'), true) ?: (
            env('CAMPRENT_BANK_ACCOUNT_NUMBER')
                ? [
                    (env('CAMPRENT_BANK_NAME') ?: 'Bank Tujuan') => [
                        'account_name' => env('CAMPRENT_BANK_ACCOUNT_NAME', ''),
                        'account_number' => env('CAMPRENT_BANK_ACCOUNT_NUMBER'),
                    ],
                ]
                : []
        ),
    ],

    'supabase_storage' => [
        'url' => env('SUPABASE_URL'),
        'key' => env('SUPABASE_KEY'),
        'bucket' => env('SUPABASE_BUCKET', 'bukti-bayar'),
    ],

];
