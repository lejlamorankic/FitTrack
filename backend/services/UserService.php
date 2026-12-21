<?php

require_once __DIR__ . '/../dao/UserDao.php';
require_once __DIR__ . '/../utils/Roles.php';

class UserService
{
    private UserDao $userDao;

    public function __construct()
    {
        $this->userDao = new UserDao();
    }

    public function get_all()
    {
        return $this->sanitize_users(
            $this->userDao->get_all()
        );
    }

    public function get_by_id($id)
    {
        $user = $this->userDao->get_by_id(
            $this->validate_id($id)
        );

        if (!$user) {
            throw new RuntimeException("User not found", 404);
        }

        return $this->sanitize_user($user);
    }

    public function add($data)
    {
        $data = $this->validate_user($data);

        if ($this->userDao->get_by_email($data['email'])) {
            throw new InvalidArgumentException(
                "Email already exists", 400
            );
        }

        $user = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            ),
            'role' => Roles::USER
        ];

        return $this->userDao->add($user);
    }

    public function update($data, $id)
    {
        $id = $this->validate_id($id);
        $this->get_by_id($id);

        if (!is_array($data)) {
            throw new InvalidArgumentException(
                "Invalid user data", 400
            );
        }

        $allowed = ['name', 'email'];
        $update = array_intersect_key(
            $data,
            array_flip($allowed)
        );

        if (empty($update)) {
            throw new InvalidArgumentException(
                "No valid fields provided", 400
            );
        }

        if (array_key_exists('name', $update)) {
            $update['name'] = $this->validate_name($update['name']);
        }

        if (array_key_exists('email', $update)) {
            $update['email'] = $this->validate_email($update['email']);

            $existing = $this->userDao->get_by_email(
                $update['email']
            );

            if ($existing && (int)$existing['user_id'] !== $id) {
                throw new InvalidArgumentException(
                    "Email already exists", 400
                );
            }
        }

        return $this->userDao->update(
            $update,
            $id,
            'user_id'
        );
    }

    public function delete($id)
    {
        $id = $this->validate_id($id);
        $this->get_by_id($id);

        return $this->userDao->delete($id, 'user_id');
    }

    private function validate_user($data)
    {
        if (!is_array($data) ||
            !isset($data['name'], $data['email'], $data['password'])) {
            throw new InvalidArgumentException(
                "Name, email and password are required",
                400
            );
        }

        $data['name'] = $this->validate_name($data['name']);
        $data['email'] = $this->validate_email($data['email']);

        if (!is_string($data['password']) ||
            mb_strlen($data['password'], 'UTF-8') < 8 ||
            strlen($data['password']) > 72 ||
            strpos($data['password'], "\0") !== false) {
            throw new InvalidArgumentException(
                "Password must contain at least 8 characters and at most 72 bytes",
                400
            );
        }

        return $data;
    }

    private function validate_name($name): string
    {
        if (!is_string($name) || trim($name) === '') {
            throw new InvalidArgumentException(
                "Name is required", 400
            );
        }

        $name = trim($name);

        if (mb_strlen($name, 'UTF-8') > 100) {
            throw new InvalidArgumentException(
                "Name cannot exceed 100 characters", 400
            );
        }

        return $name;
    }

    private function validate_email($email): string
    {
        if (!is_string($email)) {
            throw new InvalidArgumentException(
                "Invalid email address", 400
            );
        }

        $email = trim($email);

        if (mb_strlen($email, 'UTF-8') > 100 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException(
                "Email must be valid and cannot exceed 100 characters", 400
            );
        }

        return $email;
    }

    private function validate_id($id): int
    {
        $validated = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($validated === false) {
            throw new InvalidArgumentException(
                "Invalid user ID", 400
            );
        }

        return $validated;
    }

    private function sanitize_user($user)
    {
        unset($user['password']);
        return $user;
    }

    private function sanitize_users($users)
    {
        return array_map(
            [$this, 'sanitize_user'],
            $users
        );
    }
}
