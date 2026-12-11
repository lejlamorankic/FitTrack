<?php

// GET all meals
Flight::route('GET /meals', function () {

    $user = Flight::get('user');

    if ($user['role'] === Roles::ADMIN) {
        $meals = Flight::meal_service()->get_all();
    } else {
        $meals = Flight::meal_service()->get_by_user(
            $user['user_id']
        );
    }

    Flight::json($meals, 200);

})->addMiddleware(new AuthMiddleware());


// GET meals by user
Flight::route('GET /meals/user/@user_id:[0-9]+', function ($user_id) {

    $user = Flight::get('user');

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $user_id
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    $meals = Flight::meal_service()->get_by_user($user_id);

    Flight::json($meals, 200);

})->addMiddleware(new AuthMiddleware());


// GET meal by ID
Flight::route('GET /meals/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $meal = Flight::meal_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $meal['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    Flight::json($meal, 200);

})->addMiddleware(new AuthMiddleware());


// POST create meal
Flight::route('POST /meals', function () {

    $user = Flight::get('user');

    $data = Flight::request()->data->getData();

    if ($user['role'] !== Roles::ADMIN) {
        $data['user_id'] = $user['user_id'];
    }

    $id = Flight::meal_service()->add($data);

    Flight::json([
        'message' => 'Meal created successfully',
        'meal_id' => $id
    ], 201);

})->addMiddleware(new AuthMiddleware());


// PUT update meal
Flight::route('PUT /meals/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $meal = Flight::meal_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $meal['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    $data = Flight::request()->data->getData();

    unset($data['user_id']);

    Flight::meal_service()->update($data, $id);

    Flight::json([
        'message' => 'Meal updated successfully'
    ], 200);

})->addMiddleware(new AuthMiddleware());


// DELETE meal
Flight::route('DELETE /meals/@id:[0-9]+', function ($id) {

    $user = Flight::get('user');

    $meal = Flight::meal_service()->get_by_id($id);

    if (
        $user['role'] !== Roles::ADMIN &&
        (int) $user['user_id'] !== (int) $meal['user_id']
    ) {
        throw new RuntimeException('Access denied', 403);
    }

    Flight::meal_service()->delete($id);

    Flight::json([
        'message' => 'Meal deleted successfully'
    ], 200);

})->addMiddleware(new AuthMiddleware());