<?php

class Roles
{
    public const ADMIN = 'ADMIN';
    public const USER = 'USER';

    public static function all()
    {
        return [
            self::ADMIN,
            self::USER
        ];
    }
}