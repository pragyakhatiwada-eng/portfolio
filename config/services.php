
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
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

    'bookbridge' => [
        'whatsapp_number' => env('BOOKBRIDGE_WHATSAPP_NUMBER'),
    ],

    'esewa' => [
        'product_code' => env('ESEWA_PRODUCT_CODE'),
        'secret_key' => env('ESEWA_SECRET_KEY'),
        'form_url' => env('ESEWA_FORM_URL'),
        'status_url' => env('ESEWA_STATUS_URL'),
    ],

];
