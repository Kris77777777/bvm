<?php
// var_dump(config('app.name'));
// exit();
require __DIR__ . '/framework/bootstrap/autoload.php';

$app = require_once __DIR__ . '/framework/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
	$request = Illuminate\Http\Request::capture()
);
// var_dump(\Auth::user());

$response->send();

$kernel->terminate($request, $response);
