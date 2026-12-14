<?php

// GET all hydration records
Flight::route('GET /hydration', function () {

    $user = Flight::get('user');

    if ($user['role'] === Roles::ADMIN) {
        $hydration = Flight::hydration_service()->get_all();
    } else {
        $hydration = Flight::hydration_service()->get_by_user(
            $user['user_id']
        );
    }

    Flight::json($hydration, 200);

})->addMiddleware([new AuthMiddleware()]);


// GET hydration records by user
Flight::route('GET /hydration/user/@user_id:[0-9]+', function ($user_id) {

    $user = Flight::get('user');

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $user_id
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    $hydration = Flight::hydration_service()->get_by_user($user_id);

    Flight::json($hydration, 200);

})->addMiddleware([new AuthMiddleware()]);


// GET hydration record by ID
Flight::route('GET /hydration/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $hydration = Flight::hydration_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $hydration['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    Flight::json($hydration, 200);

})->addMiddleware([new AuthMiddleware()]);


// POST create hydration record
Flight::route('POST /hydration', function () {

    $user = Flight::get('user');

    $data = Flight::request()->data->getData();

    if ($user['role'] !== Roles::ADMIN) {
        $data['user_id'] = $user['user_id'];
    }

    $id = Flight::hydration_service()->add($data);

    Flight::json([
        'message' => 'Hydration record created successfully',
        'hydration_id' => $id
    ], 201);

})->addMiddleware([new AuthMiddleware()]);


// PUT update hydration record
Flight::route('PUT /hydration/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $hydration = Flight::hydration_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $hydration['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    $data = Flight::request()->data->getData();

    unset($data['user_id']);

    Flight::hydration_service()->update($data, $id);

    Flight::json([
        'message' => 'Hydration record updated successfully'
    ], 200);

})->addMiddleware([new AuthMiddleware()]);


// DELETE hydration record
Flight::route('DELETE /hydration/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $hydration = Flight::hydration_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $hydration['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    Flight::hydration_service()->delete($id);

    Flight::json([
        'message' => 'Hydration record deleted successfully'
    ], 200);

})->addMiddleware([new AuthMiddleware()]);