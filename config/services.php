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
    'ai_chat' => [
        'timeout' => (int) env('AI_TIMEOUT', 15),
        'order' => array_values(array_filter(array_map(
            'trim',
            explode(',', (string) env('AI_PROVIDER_ORDER', 'groq,openrouter'))
        ))),
        'providers' => [
            'groq' => [
                'api_key' => env('GROQ_API_KEY'),
                'base_url' => rtrim((string) env('GROQ_BASE_URL', 'https://api.groq.com/openai/v1'), '/'),
                'models' => array_values(array_filter(array_map(
                    'trim',
                    explode(',', (string) env('GROQ_MODELS', 'openai/gpt-oss-20b,llama-3.1-8b-instant'))
                ))),
            ],
            'openrouter' => [
                'api_key' => env('OPENROUTER_API_KEY'),
                'base_url' => rtrim((string) env('OPENROUTER_BASE_URL', 'https://openrouter.ai/api/v1'), '/'),
                'models' => array_values(array_filter(array_map(
                    'trim',
                    explode(',', (string) env('OPENROUTER_MODELS', 'meta-llama/llama-3.3-70b-instruct:free'))
                ))),
            ],
        ],
    ],
    'vietqr' => [
        'account_number' => env('VIETQR_ACCOUNT_NUMBER'),
        'account_name' => env('VIETQR_ACCOUNT_NAME'),
    ],
    'sepay' => [
        'webhook_api_key' => env('SEPAY_WEBHOOK_API_KEY'),
    ],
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
    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-2.5-flash'),
    ],
    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
