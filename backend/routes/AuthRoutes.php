<?php

Flight::route('POST /auth/register', function () {
    $data = Flight::request()->data->getData();

    Flight::json(
        Flight::auth_service()->register($data), 201
    );
});

Flight::route('POST /auth/login', function () {
    $data = Flight::request()->data->getData();

    Flight::json(
        Flight::auth_service()->login($data), 200
    );
});

Flight::route('GET /auth/me', function () {
    Flight::json(
        Flight::auth_service()->get_profile(
            Flight::get('user')['user_id']
        )
    );
})->addMiddleware([new AuthMiddleware()]);