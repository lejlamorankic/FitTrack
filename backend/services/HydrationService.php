<?php

require_once __DIR__ . '/../dao/HydrationDao.php';

class HydrationService
{
    private HydrationDao $hydrationDao;

    public function __construct()
    {
        $this->hydrationDao = new HydrationDao();
    }

    public function get_all()
    {
        return $this->hydrationDao->get_all();
    }

    public function get_by_id($id)
    {
        $id = $this->validate_id($id);

        $hydration = $this->hydrationDao->get_by_id(
            $id,
            'hydration_id'
        );

        if (!$hydration) {
            throw new RuntimeException(
                "Hydration record not found", 404
            );
        }

        return $hydration;
    }

    public function get_by_user($user_id)
    {
        return $this->hydrationDao->get_by_user(
            $this->validate_id($user_id)
        );
    }

    public function add($data)
    {
        $hydration = $this->validate_data($data);

        return $this->write_with_valid_references(
            fn() => $this->hydrationDao->add($hydration)
        );
    }

    public function update($data, $id)
    {
        $id = $this->validate_id($id);
        $this->get_by_id($id);

        $hydration = $this->validate_data(
            $data,
            false
        );

        if (empty($hydration)) {
            throw new InvalidArgumentException(
                "No valid fields provided", 400
            );
        }

        return $this->write_with_valid_references(
            fn() => $this->hydrationDao->update(
                $hydration,
                $id,
                'hydration_id'
            )
        );
    }

    public function delete($id)
    {
        $id = $this->validate_id($id);
        $this->get_by_id($id);

        return $this->hydrationDao->delete(
            $id,
            'hydration_id'
        );
    }

    private function write_with_valid_references(callable $operation)
    {
        try {
            return $operation();
        } catch (PDOException $e) {
            if (
                (string) $e->getCode() === '23000' &&
                (int) ($e->errorInfo[1] ?? 0) === 1452
            ) {
                throw new InvalidArgumentException(
                    "Referenced user does not exist",
                    400,
                    $e
                );
            }

            throw $e;
        }
    }

    private function validate_id($id): int
    {
        $result = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 2147483647]]
        );

        if ($result === false || (!is_int($id) && !is_string($id))) {
            throw new InvalidArgumentException(
                "Invalid ID", 400
            );
        }

        return $result;
    }

    private function validate_data($data, $required = true)
    {
        if (!is_array($data)) {
            throw new InvalidArgumentException(
                "Invalid hydration data", 400
            );
        }

        $allowed = [
            'user_id',
            'amount_ml',
            'date'
        ];

        $hydration = array_intersect_key(
            $data,
            array_flip($allowed)
        );

        if ($required) {
            foreach ($allowed as $field) {
                if (!isset($hydration[$field])) {
                    throw new InvalidArgumentException(
                        "$field is required", 400
                    );
                }
            }
        }

        if (array_key_exists('user_id', $hydration)) {
            $hydration['user_id'] = $this->validate_id(
                $hydration['user_id']
            );
        }

        if (array_key_exists('amount_ml', $hydration)) {
            $value = $hydration['amount_ml'];

            $amount = filter_var(
                $value,
                FILTER_VALIDATE_INT,
                ['options' => [
                    'min_range' => 1,
                    'max_range' => 2147483647
                ]]
            );

            if (
                (!is_int($value) && !is_string($value)) ||
                $amount === false
            ) {
                throw new InvalidArgumentException(
                    "Water amount must be a positive whole number within the database range",
                    400
                );
            }

            $hydration['amount_ml'] = $amount;
        }

        if (array_key_exists('date', $hydration)) {
            if (
                !is_string($hydration['date']) ||
                !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $hydration['date'])
            ) {
                throw new InvalidArgumentException(
                    "Invalid date", 400
                );
            }

            $date = DateTimeImmutable::createFromFormat(
                '!Y-m-d',
                $hydration['date']
            );

            if (!$date ||
                $date->format('Y-m-d') !== $hydration['date'] ||
                $hydration['date'] < '1000-01-01') {
                throw new InvalidArgumentException(
                    "Date must be YYYY-MM-DD", 400
                );
            }
        }

        return $hydration;
    }
}
