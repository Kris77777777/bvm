<?php

// save your email config here:
return array(
	"driver" => env('MAIL_DRIVER', 'smtp'),
	"host" => env('MAIL_HOST', 'smtp.gmail.com'),
	"port" => env('MAIL_PORT', 465),
	"from" => array(
		"address" => env("MAIL_FROM_ADDRESS", "noreply.codingate@gmail.com"),
		"name" => env('MAIL_FROM_NAME', 'BVM'),
	),
	"username" => env('MAIL_USERNAME', 'noreply.codingate@gmail.com'),
	"password" => env('MAIL_PASSWORD', 'gbejauqyqnxgzhfr'),
	"encryption" => env('MAIL_ENCRYPTION', 'ssl'),
);
