<?php

require_once __DIR__ . '/../dao/MotivationDao.php';
require_once __DIR__ . '/../config/ApiConfig.php';
require_once __DIR__ . '/../utils/Logger.php';

class MotivationService
{
    private MotivationDao $motivationDao;

    public function __construct()
    {
        $this->motivationDao = new MotivationDao();
    }

    public function get_random_quote()
    {
        $url = ApiConfig::QUOTES_URL;

        Logger::info(
            'EXTERNAL_API_CALL provider=DummyJSON method=GET endpoint=/quotes/random'
        );

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 10,
                'ignore_errors' => true,
                'follow_location' => 0,
                'header' => 'Accept: application/json'
            ]
        ]);

        $http_response_header = [];

        $response = @file_get_contents(
            $url,
            false,
            $context
        );

        $status = 0;

        foreach ($http_response_header as $header) {

            if (
                preg_match(
                    '/^HTTP\/\S+\s+(\d{3})\b/',
                    $header,
                    $matches
                )
            ) {
                $status = (int) $matches[1];
            }
        }

        // CONNECTION FAILURE

        if ($response === false) {

            Logger::error(
                'EXTERNAL_API_FAILURE provider=DummyJSON reason=connection_failed'
            );

            throw new RuntimeException(
                'Motivation service is temporarily unavailable. Please try again later.',
                503
            );
        }

        // HTTP ERROR RESPONSE

        if ($status < 200 || $status >= 300) {

            Logger::error(
                'EXTERNAL_API_FAILURE provider=DummyJSON status=' . $status
            );

            throw new RuntimeException(
                'The motivation API returned an error. Please try again later.',
                502
            );
        }

        $data = json_decode($response, true);

        // INVALID RESPONSE

        if (
            !is_array($data) ||
            !isset($data['quote'], $data['author']) ||
            !is_string($data['quote']) ||
            !is_string($data['author']) ||
            trim($data['quote']) === ''
        ) {

            Logger::error(
                'EXTERNAL_API_FAILURE provider=DummyJSON reason=invalid_response'
            );

            throw new RuntimeException(
                'Invalid response from motivation API.',
                502
            );
        }

        // SUCCESSFUL EXTERNAL API CALL

        Logger::info(
            'EXTERNAL_API_SUCCESS provider=DummyJSON status=' . $status
        );

        return [
            'quote' => $data['quote'],
            'author' => $data['author']
        ];
    }

    public function get_all()
    {
        return $this->motivationDao->get_all();
    }

    public function get_by_id($id)
    {
        $id = $this->validate_id($id);

        $motivation = $this->motivationDao->get_by_id($id);

        if (!$motivation) {
            throw new RuntimeException(
                "Motivation record not found",
                404
            );
        }

        return $motivation;
    }

    public function get_by_user($user_id)
    {
        return $this->motivationDao->get_by_user(
            $this->validate_id($user_id)
        );
    }

    public function add($data)
    {
        $motivation = $this->validate_data($data);

        return $this->write_with_valid_references(
            fn() => $this->motivationDao->add($motivation)
        );
    }

    public function update($data, $id)
    {
        $id = $this->validate_id($id);

        $this->get_by_id($id);

        $motivation = $this->validate_data(
            $data,
            false
        );

        if (empty($motivation)) {
            throw new InvalidArgumentException(
                "No valid fields provided",
                400
            );
        }

        return $this->write_with_valid_references(
            fn() => $this->motivationDao->update(
                $motivation,
                $id,
                'motivation_id'
            )
        );
    }

    public function delete($id)
    {
        $id = $this->validate_id($id);

        $this->get_by_id($id);

        return $this->motivationDao->delete(
            $id,
            'motivation_id'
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
                "Invalid motivation ID",
                400
            );
        }

        return $result;
    }

    private function validate_data($data, $required = true)
    {
        if (!is_array($data)) {
            throw new InvalidArgumentException(
                "Invalid motivation data",
                400
            );
        }

        $allowed = [
            'user_id',
            'quote',
            'date'
        ];

        $motivation = array_intersect_key(
            $data,
            array_flip($allowed)
        );

        if ($required) {
            foreach ($allowed as $field) {
                if (!isset($motivation[$field])) {
                    throw new InvalidArgumentException(
                        "$field is required",
                        400
                    );
                }
            }
        }

        if (array_key_exists('user_id', $motivation)) {
            $motivation['user_id'] = $this->validate_id(
                $motivation['user_id']
            );
        }

        if (array_key_exists('quote', $motivation)) {
            if (
                !is_string($motivation['quote']) ||
                trim($motivation['quote']) === ''
            ) {
                throw new InvalidArgumentException(
                    "Motivation quote is required",
                    400
                );
            }

            $motivation['quote'] = trim($motivation['quote']);

            if (mb_strlen($motivation['quote'], 'UTF-8') > 500) {
                throw new InvalidArgumentException(
                    "Quote cannot exceed 500 characters",
                    400
                );
            }

        }

        if (array_key_exists('date', $motivation)) {
            if (
                !is_string($motivation['date']) ||
                !preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $motivation['date'])
            ) {
                throw new InvalidArgumentException(
                    "Invalid date",
                    400
                );
            }

            $date = DateTimeImmutable::createFromFormat(
                '!Y-m-d',
                $motivation['date']
            );

            if (
                !$date ||
                $date->format('Y-m-d') !== $motivation['date'] ||
                $motivation['date'] < '1000-01-01'
            ) {
                throw new InvalidArgumentException(
                    "Date must be YYYY-MM-DD",
                    400
                );
            }
        }

        return $motivation;
    }
}
