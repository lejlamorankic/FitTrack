<?php

// GET all users - admin only
Flight::route('GET /users', function () {
    $users = Flight::user_service()->get_all();

    Flight::json($users, 200);

})->addMiddleware([
    new AuthMiddleware(),
    new RoleMiddleware([Roles::ADMIN])
]);


// GET user by ID - admin or owner
Flight::route('GET /users/@id:[0-9]+', function ($id) {

    $current_user = Flight::get('user');

    if (
        $current_user['role'] !== Roles::ADMIN &&
        (int) $current_user['user_id'] !== (int) $id
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    $user = Flight::user_service()->get_by_id($id);

    Flight::json($user, 200);

})->addMiddleware(new AuthMiddleware());


// POST create user - admin only
Flight::route('POST /users', function () {

    $data = Flight::request()->data->getData();

    $id = Flight::user_service()->add($data);

    Flight::json([
        'message' => 'User created successfully',
        'user_id' => $id
    ], 201);

})->addMiddleware([
    new AuthMiddleware(),
    new RoleMiddleware([Roles::ADMIN])
]);


// PUT update user - admin or owner
Flight::route('PUT /users/@id:[0-9]+', function ($id) {

    $current_user = Flight::get('user');

    if (
        $current_user['role'] !== Roles::ADMIN &&
        (int) $current_user['user_id'] !== (int) $id
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    $data = Flight::request()->data->getData();

    Flight::user_service()->update($data, $id);

    Flight::json([
        'message' => 'User updated successfully'
    ], 200);

})->addMiddleware(new AuthMiddleware());


// DELETE user - admin only
Flight::route('DELETE /users/@id:[0-9]+', function ($id) {

    Flight::user_service()->delete($id);

    Flight::json([
        'message' => 'User deleted successfully'
    ], 200);

})->addMiddleware([
    new AuthMiddleware(),
    new RoleMiddleware([Roles::ADMIN])
]);