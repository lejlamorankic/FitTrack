<?php

require_once __DIR__ . '/../config/JwtConfig.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;

class AuthMiddleware
{
    public function before($params)
    {
        $token = $this->read_token();

        if (!$token) {
            throw new RuntimeException(
                'Missing authentication token', 401
            );
        }

        $key = new Key(
            JwtConfig::secret(),
            JwtConfig::ALGORITHM
        );

        try {
            $decoded = JWT::decode($token, $key);

        } catch (ExpiredException $e) {
            throw new RuntimeException(
                'Your session has expired. Please log in again.',
                401
            );

        } catch (Exception $e) {
            throw new RuntimeException(
                'Invalid authentication token', 401
            );
        }

        if (!isset($decoded->user->user_id, $decoded->user->role)) {
            throw new RuntimeException(
                'Invalid authentication token', 401
            );
        }

        Flight::set('user', (array) $decoded->user);
    }

    private function read_token()
    {
        $header = Flight::request()->getHeader('Authorization');

        if (!$header) {
            $header = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        }

        if (preg_match('/^Bearer\s+(\S+)$/i', $header, $matches)) {
            return $matches[1];
        }

        return null;
    }
}