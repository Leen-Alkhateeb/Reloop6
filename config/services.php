<?php

return [
    'ai' => [
        'provider' => env('IMAGE_AI_PROVIDER', in_array(env('AI_PROVIDER', 'gemini'), ['gemini', 'huggingface'], true)
            ? env('AI_PROVIDER', 'gemini')
            : 'gemini'),
        'enabled' => env('AI_ENABLED', true),
    ],
    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
        'timeout' => env('GEMINI_TIMEOUT', 60),
    ],
    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'moderation_model' => env('OPENAI_MODERATION_MODEL', 'omni-moderation-latest'),
    ],
    'moderation' => [
        'enabled' => env('MODERATION_ENABLED', true),
        // Order matters; stops at the first layer that flags. Options: local, gemini, openai
        'providers' => env('MODERATION_PROVIDERS', 'local,gemini,openai'),
        'gemini_model' => env('MODERATION_GEMINI_MODEL', 'gemini-2.5-flash-lite'),
        'timeout' => env('MODERATION_TIMEOUT', 4),
    ],
    'huggingface' => [
        'token' => env('HF_TOKEN'),
        'model' => env('HF_MODEL', 'Qwen/Qwen2.5-VL-7B-Instruct'),
        'endpoint' => env('HF_ENDPOINT', 'https://router.huggingface.co/v1/chat/completions'),
        'timeout' => env('HF_TIMEOUT', 60),
    ],
    'payment' => [
        'provider' => env('PAYMENT_PROVIDER'),
        'secret' => env('PAYMENT_SECRET'),
        'public_key' => env('PAYMENT_PUBLIC_KEY'),
    ],
    'admin_email' => env('ADMIN_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
