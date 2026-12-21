<?php

require_once __DIR__ . '/UserService.php';
require_once __DIR__ . '/../dao/UserDao.php';
require_once __DIR__ . '/../config/JwtConfig.php';

use Firebase\JWT\JWT;

class AuthService
{
    private $user_service;
    private $user_dao;

    public function __construct()
    {
        $this->user_service = new UserService();
        $this->user_dao = new UserDao();
    }

    public function register($data)
    {
        $id = $this->user_service->add($data);

        $user = $this->user_service->get_by_id($id);

        return [
            'user' => $user,
            'token' => $this->create_token($user)
        ];
    }

    public function login($data)
    {
        if (
            !is_array($data) ||
            !isset($data['email'], $data['password']) ||
            !is_string($data['email']) ||
            !is_string($data['password'])
        ) {
            throw new InvalidArgumentException(
                'Valid email and password required',
                400
            );
        }

        $email = trim($data['email']);
        $password = $data['password'];

        if (
            mb_strlen($email, 'UTF-8') > 100 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            $password === '' ||
            strlen($password) > 72 ||
            strpos($password, "\0") !== false
        ) {
            throw new InvalidArgumentException(
                'Valid email and password required',
                400
            );
        }

        $user = $this->user_dao->get_by_email($email);

        if (!$user || !password_verify(
            $password,
            $user['password']
        )) {
            throw new RuntimeException(
                'Invalid email or password',
                401
            );
        }

        unset($user['password']);

        return [
            'user' => $user,
            'token' => $this->create_token($user)
        ];
    }

    public function get_profile($user_id)
    {
        return $this->user_service->get_by_id($user_id);
    }

    private function create_token($user)
    {
        $payload = [
            'user' => [
                'user_id' => $user['user_id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ],
            'iat' => time(),
            'exp' => time() + JwtConfig::EXPIRATION
        ];

        return JWT::encode(
            $payload,
            JwtConfig::secret(),
            JwtConfig::ALGORITHM
        );
    }
}