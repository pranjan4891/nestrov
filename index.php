<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/vendor/autoload.php';

// When this app is served from a subfolder like /nestrov, strip that folder
// from the request URI so Laravel routes still match "/", "/about", etc.
$scriptDir = trim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$baseDirs = array_filter(array_unique([$scriptDir, basename(__DIR__)]));

foreach ($baseDirs as $baseDir) {
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($requestUri, PHP_URL_PATH) ?: '/';
    $basePath = '/'.$baseDir;

    if ($path === $basePath || str_starts_with($path, $basePath.'/')) {
        $newPath = substr($path, strlen($basePath)) ?: '/';
        $_SERVER['REQUEST_URI'] = $newPath.(parse_url($requestUri, PHP_URL_QUERY) ? '?'.parse_url($requestUri, PHP_URL_QUERY) : '');
        $_SERVER['SCRIPT_NAME'] = $basePath.'/index.php';
        $_SERVER['PHP_SELF'] = $basePath.'/index.php';
        break;
    }
}

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/bootstrap/app.php';

$app->handleRequest(Request::capture());
