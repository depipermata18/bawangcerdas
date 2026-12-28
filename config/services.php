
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

    // OPENROUTER AI
    'openrouter' => [
        'api_key' => env('OPENROUTER_API_KEY'),
        'model' => env(
            'OPENROUTER_MODEL',
            'nvidia/nemotron-3.5-lightning:free'
        ),
        'url' => 'https://openrouter.ai/api/v1/chat/completions',
    ],

   

    // BPS API
    'bps' => [
        'api_key' => env('BPS_API_KEY'),
        'domain' => env('BPS_DOMAIN_ID', '3518'),
        'base_url' => env(
            'BPS_ENDPOINT',
            'https://webapi.bps.go.id/v1/api/'
        ),
    ],



];
