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
        'app_url'   => env('ONESIGNAL_APP_URL', 'https://onesignal.com/api/v1/notifications'),
        'user' => [
            'app_id'    => env('ONESIGNAL_ADMIN_APP_ID', '9b2390a7-40bd-4e18-8a52-5bc5c3681f93'),
            'app_key'   => env('ONESIGNAL_ADMIN_APP_KEY', 'NjQwYWNkYzQtMjQ2Yi00YjliLTk3NmQtNjg1Y2YzZTQ3N2Nm')
        ],
        'driver' => [
            'app_id'    => env('ONESIGNAL_DRIVER_APP_ID', '164f6dd1-c409-4f9a-a5cd-fdb1c803dd65'),
            'app_key'   => env('ONESIGNAL_DRIVER_APP_KEY', 'MzRmZjhlYWQtMjFjNy00YWJiLTgxODMtZDJiNzc4YWQ3MmVh')
        ],
        'customer' => [
            'app_id'    => env('ONESIGNAL_CUSTOMER_APP_ID', '8e6d880f-f750-44dd-ba75-3ca7ea33aea4'),
            'app_key'   => env('ONESIGNAL_CUSTOMER_APP_KEY', 'MzZiMTQ4MzYtYjY3OC00NmIyLWFmYzQtMmZkNjg2ZjY1ZDNi')
        ]
    ]
];
