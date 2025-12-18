<?php

return [

    'default' => env('BROADCAST_DRIVER', 'null'),

    'connections' => [

    'pusher' => [
    'driver' => 'pusher',
    'key' => env('PUSHER_APP_KEY'),
    'secret' => env('PUSHER_APP_SECRET'),
    'app_id' => env('PUSHER_APP_ID'),
    'options' => [
        'cluster' => env('PUSHER_APP_CLUSTER'),
        'useTLS' => true,
        'host' => 'api-' . env('PUSHER_APP_CLUSTER') . '.pusher.com',
        'port' => 443,                   // أضف هذا
        'scheme' => 'https',             // أضف هذا
    ],
],

        'ably' => [
            'driver' => 'ably',
            'key' => env('ABLY_KEY'),
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => 'default',
        ],

        'log' => [
            'driver' => 'log',
        ],

        'null' => [
            'driver' => 'null',
        ],
'curl_options' => [
    CURLOPT_SSL_VERIFYPEER => false,
],

    ],

];
