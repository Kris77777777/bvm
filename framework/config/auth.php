<?php

return [

	'defaults' => [
		'guard' => 'web',
		'passwords' => 'users',
	],

	'guards' => [
		'web' => [
			'driver' => 'session',
			'provider' => 'users',
		],

        'customers' => [
            'driver' => 'session',
            'provider' => 'customers',
        ],

        'drivers' => [
            'driver' => 'session',
            'provider' => 'drivers',
        ],

		'api' => [
			'driver' => 'token',
			'provider' => 'users',
		],
	],

	'providers' => [
		'users' => [
			'driver' => 'eloquent',
			'model' => App\Model\User::class,
		],

        'customers' => [
            'driver' => 'eloquent',
            'model' => App\Model\Customer::class,
        ],

        'drivers' => [
            'driver' => 'eloquent',
            'model' => App\Model\Driver::class,
        ],
	],

	'passwords' => [
		'users' => [
			'provider' => 'users',
			'table' => 'password_resets',
			'expire' => 60,
		],
	],

];
