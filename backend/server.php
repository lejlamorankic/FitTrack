<?php

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Swagger UI
if ($path === '/public/v1/docs') {

    // The trailing slash is needed for the relative swagger.php URL
    header('Location: /public/v1/docs/');

    return true;
}

if ($path === '/public/v1/docs/') {

    header('Content-Type: text/html; charset=utf-8');

    readfile(__DIR__ . '/public/v1/docs/index.html');

    return true;
}

// Swagger JSON
if ($path === '/public/v1/docs/swagger.php') {

    require __DIR__ . '/public/v1/docs/swagger.php';

    return true;
}

// All other requests go to FlightPHP
require __DIR__ . '/index.php';

return true;