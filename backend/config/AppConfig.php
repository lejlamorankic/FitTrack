<?php

/**
 * Application configuration.
 *
 * Local development: values come from config.php (not committed).
 * Production: values come from environment variables set on the
 * hosting platform. An environment variable overrides config.php.
 */
class AppConfig
{
    private const ENV_KEYS = [
        'host' => 'DB_HOST',
        'port' => 'DB_PORT',
        'dbname' => 'DB_NAME',
        'username' => 'DB_USER',
        'password' => 'DB_PASSWORD',
        'jwt_secret' => 'JWT_SECRET'
    ];

    private static ?array $config = null;

    public static function get(string $key): string
    {
        if (self::$config === null) {
            self::$config = self::load();
        }

        if (!isset(self::$config[$key])) {
            throw new RuntimeException(
                "Missing configuration value: $key",
                500
            );
        }

        return (string) self::$config[$key];
    }

    private static function load(): array
    {
        $file = __DIR__ . '/config.php';

        $config = is_file($file) ? require $file : [];

        foreach (self::ENV_KEYS as $key => $variable) {
            $value = getenv($variable);

            if ($value !== false && $value !== '') {
                $config[$key] = $value;
            }
        }

        return $config;
    }
}