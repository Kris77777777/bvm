<?php

return [

	'mailgun' => [
		'domain' => env('MAILGUN_DOMAIN'),
		'secret' => env('MAILGUN_SECRET'),
	],

	'ses' => [
		'key' => env('SES_KEY'),
		'secret' => env('SES_SECRET'),
		'region' => 'us-east-1',
	],

	'sparkpost' => [
		'secret' => env('SPARKPOST_SECRET'),
	],

	'stripe' => [
		'model' => App\Model\User::class,
		'key' => env('STRIPE_KEY'),
		'secret' => env('STRIPE_SECRET'),
	],

	'firebase' => [

		'database_url' => env('db_url'),
		'secret' => env('db_secret'),
		// 'database_url' => "https://fleet-2c1c6.firebaseio.com/",
		// 'secret' => "6X7cMAsS2deHrvAC6V35MNGThfYx1J8vldUXSSjL",

	],

];