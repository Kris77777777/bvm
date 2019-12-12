<?php

return [

	'default' => 'local',

	'cloud' => 's3',

	'disks' => [

		'local' => [
			'driver' => 'local',
			'root' => storage_path('app'),
		],

		'public' => [
			'driver' => 'local',
			'root' => storage_path('app/public'),
			'url' => env('APP_URL') . '/storage',
			'visibility' => 'public',
		],

		'views' => [
			'driver' => 'local',
			'root' => base_path('resources/lang'),
		],

		'public_uploads' => [
			'driver' => 'local',
			'root' => 'public/uploads',
		],

		's3' => [
			'driver' => 's3',
			'key' => env('AWS_KEY'),
			'secret' => env('AWS_SECRET'),
			'region' => env('AWS_REGION'),
			'bucket' => env('AWS_BUCKET'),
		],

	],

];
