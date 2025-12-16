<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides a sane default
    | location for this type of information, allowing packages to have a
    | conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Google OAuth Settings
    |--------------------------------------------------------------------------
    |
    | Used for Google Login (OAuth) via Laravel Socialite.
    | Make sure to add the following environment variables inside your .env:
    |
    | GOOGLE_CLIENT_ID=xxxx
    | GOOGLE_CLIENT_SECRET=xxxx
    | GOOGLE_REDIRECT_URI=https://your-app.com/auth/google/callback
    |
    */

    'google' => [
    'client_id'     => env('1019833797444-thtjlll3t36smd6292ibv0nlkr1qhne7.apps.googleusercontent.com'),
    'client_secret' => env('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'),
    'redirect'      => env('http://localhost:8000/auth/google/callback'),
    ],

];
