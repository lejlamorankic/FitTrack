<?php

// GET all workouts
Flight::route('GET /workouts', function () {

    $user = Flight::get('user');

    if ($user['role'] === Roles::ADMIN) {
        $workouts = Flight::workout_service()->get_all();
    } else {
        $workouts = Flight::workout_service()->get_by_user(
            $user['user_id']
        );
    }

    Flight::json($workouts, 200);

})->addMiddleware(new AuthMiddleware());


// GET workouts by user
Flight::route('GET /workouts/user/@user_id:[0-9]+', function ($user_id) {

    $user = Flight::get('user');

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $user_id
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    $workouts = Flight::workout_service()->get_by_user($user_id);

    Flight::json($workouts, 200);

})->addMiddleware(new AuthMiddleware());


// GET workout by ID
Flight::route('GET /workouts/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $workout = Flight::workout_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $workout['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    Flight::json($workout, 200);

})->addMiddleware(new AuthMiddleware());


// POST create workout
Flight::route('POST /workouts', function () {

    $user = Flight::get('user');

    $data = Flight::request()->data->getData();

    if ($user['role'] !== Roles::ADMIN) {
        $data['user_id'] = $user['user_id'];
    }

    $id = Flight::workout_service()->add($data);

    Flight::json([
        'message' => 'Workout created successfully',
        'workout_id' => $id
    ], 201);

})->addMiddleware(new AuthMiddleware());


// PUT update workout
Flight::route('PUT /workouts/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $workout = Flight::workout_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $workout['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    $data = Flight::request()->data->getData();

    unset($data['user_id']);

    Flight::workout_service()->update($data, $id);

    Flight::json([
        'message' => 'Workout updated successfully'
    ], 200);

})->addMiddleware(new AuthMiddleware());


// DELETE workout
Flight::route('DELETE /workouts/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $workout = Flight::workout_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $workout['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    Flight::workout_service()->delete($id);

    Flight::json([
        'message' => 'Workout deleted successfully'
    ], 200);

})->addMiddleware([
    new AuthMiddleware()
]);