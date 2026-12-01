<?php

//this file reads the local config file, sues it's settings and creates the PDO connection to moviezzz database.

//Login, Registration, REviews and other pages will use this connection to access the database.

declare (strict_types=1);

$configPath = __DIR__ . '/config.local.php'; //local file PATH

if (!is_file($configPath)) {
    throw new RuntimeException(
        'Missing app/config.local.php. Copy config.example.php first.'
    );
}

$config = require $configPath;

$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
    $config['host'],
    $config['port'],
    $config['database']
);

$pdo = new PDO(
    $dsn,
    $config['username'],
    $config['password'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);

return $pdo;