<?php

// Creates tables and sample data in a new, empty database.
// If the users table already exists, nothing is changed.

if (PHP_SAPI !== 'cli') {
    exit;
}

require_once __DIR__ . '/../config/Database.php';

$pdo = null;

// The database can start more slowly than the application
for ($attempt = 1; $attempt <= 10 && !$pdo; $attempt++) {
    try {
        $pdo = Database::connect();
    } catch (RuntimeException $e) {
        $reason = $e->getPrevious()?->getMessage() ?? $e->getMessage();
        echo "Database not ready ($attempt/10): $reason\n";
        sleep(3);
    }
}

if (!$pdo) {
    echo "Database is not available. Check the DB_* variables.\n";
    exit(1);
}

if ($pdo->query("SHOW TABLES LIKE 'users'")->fetch()) {
    echo "Database already initialized.\n";
    exit(0);
}

$sql = file_get_contents(__DIR__ . '/../../database/fittrack.sql');

// The hosting platform chooses the database name
$sql = preg_replace('/^(CREATE DATABASE|USE) .*;\s*$/m', '', $sql);

$statement = $pdo->query($sql);

while ($statement->nextRowset()) {
}

echo "Database initialized from fittrack.sql.\n";