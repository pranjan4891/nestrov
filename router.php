<?php

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$applicationPrefix = '/nestrov';

if ($requestPath === $applicationPrefix || str_starts_with($requestPath, $applicationPrefix.'/')) {
    $path = substr($requestPath, strlen($applicationPrefix)) ?: '/';
    $query = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_QUERY);
    $_SERVER['REQUEST_URI'] = $path.($query === null ? '' : '?'.$query);
    require __DIR__.'/index.php';
    return;
}

$file = __DIR__.$requestPath;
if (is_file($file)) {
    return false;
}

http_response_code(404);
echo 'Not Found';
