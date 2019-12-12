<?php

return array(

	'appNameIOS' => array(
		'environment' => 'development',
		'certificate' => '/path/to/certificate.pem',
		'passPhrase' => 'password',
		'service' => 'apns',
	),
	'appNameAndroid' => array(
		'environment' => 'development',
		// 'apiKey' => 'AIzaSyAcHjF-MpeFu_ER-B7ouTDl0wGrGK1E744',
		'apiKey' => env('server_key'),
		'service' => 'gcm',
	),

);