<?php

require_once __DIR__ . '/AppConfig.php';

class Database
{
    public static function connect()
    {
        $host = AppConfig::get('host');
        $port = AppConfig::get('port');
        $dbname = AppConfig::get('dbname');
        $username = AppConfig::get('username');
        $password = AppConfig::get('password');

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

        try {
            $pdo = new PDO($dsn, $username, $password);

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $pdo->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            return $pdo;

        } catch (PDOException $e) {
            throw new RuntimeException(
                "Database connection failed.",
                0,
                $e
            );
        }
    }
}