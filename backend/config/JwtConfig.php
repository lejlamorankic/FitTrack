<?php

class JwtConfig
{
    public const ALGORITHM = 'HS256';
    public const EXPIRATION = 3600;

    public static function secret(): string
    {
        $file = __DIR__ . '/config.php';

        if (!is_file($file)) {
            throw new RuntimeException(
                'Configuration file not found',
                500
            );
        }

        $config = require $file;

        $secret = $config['jwt_secret'] ?? null;

        if (
            !is_string($secret) ||
            strlen($secret) < 32
        ) {
            throw new RuntimeException(
                'JWT secret is not configured',
                500
            );
        }

        return $secret;
    }
}