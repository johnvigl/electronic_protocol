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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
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
    | praktiki (Πρακτική Άσκηση)
    |--------------------------------------------------------------------------
    |
    | Το praktiki καλεί POST /api/protokollo και
    | GET /api/entries/{etos}/{arithmos} με header X-API-Key.
    |
    */

    'praktiki' => [
        'key' => env('PRAKTIKI_API_KEY'),
        'user_id' => env('PRAKTIKI_USER_ID', 6),
        'fakelos' => env('PRAKTIKI_FAKELOS', 'Φ.1.1.1'),
        'fakelos_apallagi' => env('PRAKTIKI_FAKELOS_APALLAGI', 'Φ.1.1.3'),
        'topos_ekdosis' => env('PRAKTIKI_TOPOS_EKDOSIS', env('SCHOOL_URL', '')),
    ],

];
