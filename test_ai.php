<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$request = Illuminate\Http\Request::create('/ai/chat', 'POST', ['message' => 'مرحبا']);
$controller = app()->make('App\Http\Controllers\Visitor\AiChatController');
$reflection = new ReflectionClass($controller);
$method = $reflection->getMethod('sendMessage');
$method->setAccessible(true);
$response = $method->invoke($controller, $request);
var_dump($response);
