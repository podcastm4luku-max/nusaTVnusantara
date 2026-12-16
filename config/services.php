<?php

return [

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

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'video_ai' => [
        'provider' => env('VIDEO_AI_PROVIDER', 'auto'),
    ],

    'aiport' => [
        'key' => env('AIPORT_API_KEY', ''),
        'model' => env('AIPORT_VIDEO_MODEL', 'minimax-h3-enhanced-img2video'),
        'resolution' => env('AIPORT_VIDEO_RESOLUTION', '720p'),
        'base_url' => env('AIPORT_BASE_URL', 'https://aiport.id'),
    ],

    'fal' => [
        'key' => env('FAL_KEY', ''),
        'presenter_model' => env('FAL_PRESENTER_MODEL', 'fal-ai/kling-video/ai-avatar/v2/standard'),
        'video_model' => env('FAL_VIDEO_MODEL', 'fal-ai/kling-video/v1.6/standard/image-to-video'),
    ],

];
