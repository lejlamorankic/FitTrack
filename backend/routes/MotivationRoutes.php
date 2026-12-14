<?php

// GET random motivational quote from external API
Flight::route('GET /motivation/random', function () {

    $quote = Flight::motivation_service()->get_random_quote();

    Flight::json($quote, 200);

})->addMiddleware([new AuthMiddleware()]);


// GET all motivation records
Flight::route('GET /motivation', function () {

    $user = Flight::get('user');

    if ($user['role'] === Roles::ADMIN) {
        $motivation = Flight::motivation_service()->get_all();
    } else {
        $motivation = Flight::motivation_service()->get_by_user(
            $user['user_id']
        );
    }

    Flight::json($motivation, 200);

})->addMiddleware([new AuthMiddleware()]);


// GET motivation records by user
Flight::route('GET /motivation/user/@user_id:[0-9]+', function ($user_id) {

    $user = Flight::get('user');

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $user_id
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    $motivation = Flight::motivation_service()->get_by_user($user_id);

    Flight::json($motivation, 200);

})->addMiddleware([new AuthMiddleware()]);


// GET motivation record by ID
Flight::route('GET /motivation/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $motivation = Flight::motivation_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $motivation['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    Flight::json($motivation, 200);

})->addMiddleware([new AuthMiddleware()]);


// POST create motivation record
Flight::route('POST /motivation', function () {

    $user = Flight::get('user');

    $data = Flight::request()->data->getData();

    if ($user['role'] !== Roles::ADMIN) {
        $data['user_id'] = $user['user_id'];
    }

    $id = Flight::motivation_service()->add($data);

    Flight::json([
        'message' => 'Motivation record created successfully',
        'motivation_id' => $id
    ], 201);

})->addMiddleware([new AuthMiddleware()]);


// PUT update motivation record
Flight::route('PUT /motivation/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $motivation = Flight::motivation_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $motivation['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    $data = Flight::request()->data->getData();

    unset($data['user_id']);

    Flight::motivation_service()->update($data, $id);

    Flight::json([
        'message' => 'Motivation record updated successfully'
    ], 200);

})->addMiddleware([new AuthMiddleware()]);


// DELETE motivation record
Flight::route('DELETE /motivation/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $motivation = Flight::motivation_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $motivation['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    Flight::motivation_service()->delete($id);

    Flight::json([
        'message' => 'Motivation record deleted successfully'
    ], 200);

})->addMiddleware([new AuthMiddleware()]);