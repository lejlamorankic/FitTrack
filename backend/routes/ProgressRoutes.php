<?php

// GET all progress records
Flight::route('GET /progress', function () {

    $user = Flight::get('user');

    if ($user['role'] === Roles::ADMIN) {
        $progress = Flight::progress_service()->get_all();
    } else {
        $progress = Flight::progress_service()->get_by_user(
            $user['user_id']
        );
    }

    Flight::json($progress, 200);

})->addMiddleware([new AuthMiddleware()]);


// GET progress records by user
Flight::route('GET /progress/user/@user_id:[0-9]+', function ($user_id) {

    $user = Flight::get('user');

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $user_id
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    $progress = Flight::progress_service()->get_by_user($user_id);

    Flight::json($progress, 200);

})->addMiddleware([new AuthMiddleware()]);


// GET progress record by ID
Flight::route('GET /progress/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $progress = Flight::progress_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $progress['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    Flight::json($progress, 200);

})->addMiddleware([new AuthMiddleware()]);


// POST create progress record
Flight::route('POST /progress', function () {

    $user = Flight::get('user');

    $data = Flight::request()->data->getData();

    if ($user['role'] !== Roles::ADMIN) {
        $data['user_id'] = $user['user_id'];
    }

    $id = Flight::progress_service()->add($data);

    Flight::json([
        'message' => 'Progress record created successfully',
        'progress_id' => $id
    ], 201);

})->addMiddleware([new AuthMiddleware()]);


// PUT update progress record
Flight::route('PUT /progress/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $progress = Flight::progress_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $progress['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    $data = Flight::request()->data->getData();

    unset($data['user_id']);

    Flight::progress_service()->update($data, $id);

    Flight::json([
        'message' => 'Progress record updated successfully'
    ], 200);

})->addMiddleware([new AuthMiddleware()]);

// DELETE progress record
Flight::route('DELETE /progress/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $progress = Flight::progress_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $progress['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    Flight::progress_service()->delete($id);

    Flight::json([
        'message' => 'Progress record deleted successfully'
    ], 200);
})->addMiddleware([new AuthMiddleware()]);