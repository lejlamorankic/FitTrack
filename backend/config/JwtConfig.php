<?php

class JwtConfig
{
    public static function secret(): string
    {
        $secret = getenv('JWT_SECRET');

        if (!$secret || strlen($secret) < 32) {
            throw new RuntimeException(
                'JWT secret is not configured',
                500
            );
        }

        return $secret;
    }

    public const ALGORITHM = 'HS256';
    public const EXPIRATION = 3600;
}