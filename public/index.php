<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Set generous execution time for heavy OCR requests
if (function_exists('ini_set')) {
    @ini_set('max_execution_time', '180');
}
if (function_exists('set_time_limit')) {
    @set_time_limit(180);
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
