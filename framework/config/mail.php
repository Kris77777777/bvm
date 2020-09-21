<?php

// save your email config here:
return array(
	"driver" => env('MAIL_DRIVER', 'smtp'),
	"host" => env('MAIL_HOST', 'smtp.mailgun.org'),
	"port" => env('MAIL_PORT', 465), // YOUR_MAIL_PORT
	"from" => array(
		"address" => "mengenglong333@gmail.com", // FROM_EMAIL_ADDRESS
		"name" => env('MAIL_FROM_NAME', 'BVM'), // FROM_USERNAME
	),
	"username" => env('MAIL_USERNAME', 'mengenglong333@gmail.com'),
	"password" => env('MAIL_PASSWORD', '012637840'),
	"encryption" => env('MAIL_ENCRYPTION', 'ssl'), // E.G.: SSL/TLS/...
);
