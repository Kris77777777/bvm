<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Broadcaster
    |--------------------------------------------------------------------------
    |
    | This option controls the default broadcaster that will be used by the
    | framework when an event needs to be broadcast. You may set this to
    | any of the connections defined in the "connections" array below.
    |
    | Supported: "pusher", "redis", "log", "null"
    |
    */

    'default' => env('BROADCAST_DRIVER', 'null'),

    /*
    |--------------------------------------------------------------------------
    | Broadcast Connections
    |--------------------------------------------------------------------------
    |
    | Here you may define all of the broadcast connections that will be used
    | to broadcast events to other systems or over websockets. Samples of
    | each available type of connection are provided inside this array.
    |
    */

    'connections' => [

        'pusher' => [
            'driver' => 'pusher',
            'key' => env('PUSHER_APP_KEY'),
            'secret' => env('PUSHER_APP_SECRET'),
            'app_id' => env('PUSHER_APP_ID'),
            'options' => [
                //
            ],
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

    ],

    'onesignal' => [
        'app_url'   => 'https://onesignal.com/api/v1/notifications',
        'app_id'    => env('ONE_SIGNAL_APP_ID', '164f6dd1-c409-4f9a-a5cd-fdb1c803dd65'),
        'app_key'   => env('ONE_SIGNAL_APP_KEY', 'MzRmZjhlYWQtMjFjNy00YWJiLTgxODMtZDJiNzc4YWQ3MmVh')
    ],

    'onesignal_customer' => [
        'app_url'   => 'https://onesignal.com/api/v1/notifications',
        'app_id'    => env('ONE_SIGNAL_CUSTOMER_APP_ID', '8e6d880f-f750-44dd-ba75-3ca7ea33aea4'),
        'app_key'   => env('ONE_SIGNAL_CUSTOMER_APP_KEY', 'MzZiMTQ4MzYtYjY3OC00NmIyLWFmYzQtMmZkNjg2ZjY1ZDNi')
    ]
];
