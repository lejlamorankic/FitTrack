<?php

// =====================================
// CORS CONFIGURATION
// =====================================

$allowed_origins = [
    'http://localhost:5500',
    'http://127.0.0.1:5500'
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (in_array($origin, $allowed_origins, true)) {
    header("Access-Control-Allow-Origin: $origin");
}

header('Vary: Origin');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, Accept');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

// =====================================
// SERVICES
// =====================================

require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/WorkoutService.php';
require_once __DIR__ . '/services/MealService.php';
require_once __DIR__ . '/services/HydrationService.php';
require_once __DIR__ . '/services/MotivationService.php';
require_once __DIR__ . '/services/ProgressService.php';
require_once __DIR__ . '/services/ExerciseService.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';
require_once __DIR__ . '/utils/Roles.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';
require_once __DIR__ . '/middleware/RequestLogMiddleware.php';
require_once __DIR__ . '/middleware/ErrorMiddleware.php';

// =====================================
// REGISTER SERVICES
// =====================================

Flight::register('user_service', UserService::class);
Flight::register('workout_service', WorkoutService::class);
Flight::register('meal_service', MealService::class);
Flight::register('hydration_service', HydrationService::class);
Flight::register('motivation_service', MotivationService::class);
Flight::register('progress_service', ProgressService::class);
Flight::register('exercise_service', ExerciseService::class);
Flight::register('auth_service', AuthService::class);


// =====================================
// REQUEST LOGGING
// =====================================

$request_logger = new RequestLogMiddleware();

Flight::before('start', function () use ($request_logger) {
    $request_logger->before();
});

// =====================================
// ERROR HANDLING
// =====================================

$error_handler = new ErrorMiddleware();

Flight::map('error', [$error_handler, 'handle']);
Flight::map('notFound', [$error_handler, 'not_found']);

// =====================================
// API ROUTES
// =====================================

require_once __DIR__ . '/routes/UserRoutes.php';
require_once __DIR__ . '/routes/WorkoutRoutes.php';
require_once __DIR__ . '/routes/MealRoutes.php';
require_once __DIR__ . '/routes/HydrationRoutes.php';
require_once __DIR__ . '/routes/MotivationRoutes.php';
require_once __DIR__ . '/routes/ProgressRoutes.php';
require_once __DIR__ . '/routes/ExerciseRoutes.php';
require_once __DIR__ . '/routes/AuthRoutes.php';

// =====================================
// HOME
// =====================================

Flight::route('GET /', function () {

    Flight::json([
        'message' => 'Welcome to FitTrack API'
    ], 200);
});

// =====================================
// OPENAPI JSON
// =====================================

Flight::route('GET /openapi.json', function () {

    $file = __DIR__ . '/openapi.json';

    if (!is_file($file)) {
        Flight::json([
            'error' => 'OpenAPI documentation not found'
        ], 404);
        return;
    }

    $json = file_get_contents($file);
    $data = json_decode($json, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        Flight::json([
            'error' => 'Invalid OpenAPI JSON',
            'details' => json_last_error_msg()
        ], 500);
        return;
    }

    Flight::json($data, 200);
});

// =====================================
// SWAGGER UI
// =====================================


Flight::route('GET /swagger', function () {
    $file = __DIR__ . '/swagger-ui/index.html';

    if (!is_file($file)) {
        Flight::json([
            'error' => 'Swagger UI file not found'
        ], 404);
        return;
    }

    Flight::response()->clearBody();
    Flight::response()->status(200);
    Flight::response()->header(
        'Content-Type',
        'text/html; charset=utf-8'
    );

    Flight::response()->write(file_get_contents($file));
});


// =====================================
// START APPLICATION
// =====================================

Flight::start();
