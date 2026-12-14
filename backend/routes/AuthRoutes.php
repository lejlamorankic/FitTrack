<?php

require_once __DIR__ . '/../utils/Logger.php';

// REGISTER

Flight::route('POST /auth/register', function () {

    $data = Flight::request()->data->getData();

    $result = Flight::auth_service()->register($data);

    Flight::set('user', $result['user']);

    Logger::info(sprintf(
        'REGISTER_SUCCESS user=%s role=%s',
        $result['user']['user_id'],
        $result['user']['role']
    ));

    Flight::json($result, 201);
});


// LOGIN

Flight::route('POST /auth/login', function () {

    $data = Flight::request()->data->getData();

    try {

        $result = Flight::auth_service()->login($data);

    } catch (InvalidArgumentException $e) {

        Logger::error(
            'LOGIN_FAILED status=400 reason=invalid_input'
        );

        throw $e;
    }

    Flight::set('user', $result['user']);

    Logger::info(sprintf(
        'LOGIN_SUCCESS user=%s role=%s',
        $result['user']['user_id'],
        $result['user']['role']
    ));

    Flight::json($result, 200);
});


// GET AUTHENTICATED USER

Flight::route('GET /auth/me', function () {

    Flight::json(
        Flight::auth_service()->get_profile(
            Flight::get('user')['user_id']
        )
    );

})->addMiddleware([new AuthMiddleware()]);