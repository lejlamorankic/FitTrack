<?php

require_once __DIR__ . '/../utils/Roles.php';

class RoleMiddleware
{
    private $allowed_roles;

    public function __construct($allowed_roles)
    {
        $this->allowed_roles = $allowed_roles;
    }

    public function before($params)
    {
        $user = Flight::get('user');

        if (!in_array(
            $user['role'] ?? null,
            $this->allowed_roles,
            true
        )) {
            throw new RuntimeException(
                'You do not have permission to do this.',
                403
            );
        }
    }
}