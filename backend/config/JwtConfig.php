<?php

require_once __DIR__ . '/AppConfig.php';

class JwtConfig
{
    public const ALGORITHM = 'HS256';
    public const EXPIRATION = 3600;

    public static function secret(): string
    {
        $secret = AppConfig::get('jwt_secret');

        if (strlen($secret) < 32) {
            throw new RuntimeException(
                'JWT secret is not configured',
                500
            );
        }

        return $secret;
    }
}