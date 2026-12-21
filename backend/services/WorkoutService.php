<?php

require_once __DIR__ . '/../dao/WorkoutDao.php';

class WorkoutService
{
    private WorkoutDao $workoutDao;

    public function __construct()
    {
        $this->workoutDao = new WorkoutDao();
    }

    public function get_all()
    {
        return $this->workoutDao->get_all();
    }

    public function get_by_id($id)
    {
        $id = $this->validate_id($id);

        $workout = $this->workoutDao->get_by_id($id);

        if (!$workout) {
            throw new RuntimeException("Workout not found", 404);
        }

        return $workout;
    }

    public function get_by_user($user_id)
    {
        return $this->workoutDao->get_by_user(
            $this->validate_id($user_id)
        );
    }

    public function add($data)
    {
        $workout = $this->validate_data($data);

        return $this->write_with_valid_references(
            fn() => $this->workoutDao->add($workout)
        );
    }

    public function update($data, $id)
    {
        $id = $this->validate_id($id);
        $this->get_by_id($id);

        $workout = $this->validate_data($data, false);

        if (empty($workout)) {
            throw new InvalidArgumentException(
                "No valid fields provided", 400
            );
        }

        return $this->write_with_valid_references(
            fn() => $this->workoutDao->update(
                $workout,
                $id,
                'workout_id'
            )
        );
    }

    public function delete($id)
    {
        $id = $this->validate_id($id);
        $this->get_by_id($id);

        return $this->workoutDao->delete(
            $id,
            'workout_id'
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
                    "Referenced user or exercise does not exist",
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
                "Invalid workout data", 400
            );
        }

        $allowed = [
            'user_id',
            'name',
            'duration',
            'calories',
            'date',
            'exercise_id'
        ];

        $workout = array_intersect_key(
            $data,
            array_flip($allowed)
        );

        if ($required) {
            foreach (['user_id', 'name', 'duration', 'calories', 'date'] as $field) {
                if (!isset($workout[$field])) {
                    throw new InvalidArgumentException(
                        "$field is required", 400
                    );
                }
            }
        }

        if (array_key_exists('user_id', $workout)) {
            $workout['user_id'] = $this->validate_id(
                $workout['user_id']
            );
        }

        if (array_key_exists('exercise_id', $workout) &&
            $workout['exercise_id'] !== null) {
            $workout['exercise_id'] = $this->validate_id(
                $workout['exercise_id']
            );
        }

        if (array_key_exists('name', $workout)) {
            if (!is_string($workout['name']) ||
                trim($workout['name']) === '') {
                throw new InvalidArgumentException(
                    "Workout name is required", 400
                );
            }

            $workout['name'] = trim($workout['name']);

            if (mb_strlen($workout['name'], 'UTF-8') > 100) {
                throw new InvalidArgumentException(
                    "Workout name cannot exceed 100 characters", 400
                );
            }
        }

        foreach (['duration', 'calories'] as $field) {
            if (array_key_exists($field, $workout)) {
                $minimum = $field === 'duration' ? 1 : 0;
                $value = $workout[$field];

                $number = filter_var(
                    $value,
                    FILTER_VALIDATE_INT,
                    ['options' => [
                        'min_range' => $minimum,
                        'max_range' => 2147483647
                    ]]
                );

                if (
                    (!is_int($value) && !is_string($value)) ||
                    $number === false
                ) {
                    throw new InvalidArgumentException(
                        "$field must be a whole number between $minimum and 2147483647",
                        400
                    );
                }

                $workout[$field] = $number;
            }
        }

        if (array_key_exists('date', $workout)) {
            if (
                !is_string($workout['date']) ||
                !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $workout['date'])
            ) {
                throw new InvalidArgumentException(
                    "Invalid date", 400
                );
            }

            $date = DateTimeImmutable::createFromFormat(
                '!Y-m-d',
                $workout['date']
            );

            if (!$date ||
                $date->format('Y-m-d') !== $workout['date'] ||
                $workout['date'] < '1000-01-01') {
                throw new InvalidArgumentException(
                    "Date must be YYYY-MM-DD", 400
                );
            }
        }

        return $workout;
    }
}
