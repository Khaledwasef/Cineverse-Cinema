<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::create('/ai-chat', 'POST', ['message' => 'عايز احجز تذكرة لفيلم Inception']);
$response = $kernel->handle($request);
echo $response->getContent();
