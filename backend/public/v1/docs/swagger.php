<?php

require_once __DIR__ . '/../../../vendor/autoload.php';

use OpenApi\Annotations\Server;
use OpenApi\Generator;

$files = [
    __DIR__ . '/../../../docs/OpenApi.php',
    __DIR__ . '/../../../docs/ExercisePaths.php',
    __DIR__ . '/../../../docs/UserPaths.php',
    __DIR__ . '/../../../docs/WorkoutPaths.php',
    __DIR__ . '/../../../docs/MealPaths.php',
    __DIR__ . '/../../../docs/HydrationPaths.php',
    __DIR__ . '/../../../docs/MotivationPaths.php',
    __DIR__ . '/../../../docs/ProgressPaths.php',
    __DIR__ . '/../../../docs/AuthPaths.php'
];





// Load documentation classes
foreach ($files as $file) {
    require_once $file;
}

// Generate OpenAPI documentation
$openapi = (new Generator())->generate($files);

// Point Swagger to the server that is serving this page
$scheme = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? 'http';
$scheme = $scheme === 'https' ? 'https' : 'http';

$base = str_replace(
    '/public/v1/docs/swagger.php',
    '',
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

$openapi->servers = [
    new Server([
        'url' => $scheme . '://' . $_SERVER['HTTP_HOST'] . $base,
        'description' => 'Current server'
    ])
];

// Return JSON
header('Content-Type: application/json; charset=utf-8');

echo $openapi->toJson();