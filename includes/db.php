<?php

declare(strict_types=1);

function get_db_connection(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $configPath = dirname(__DIR__) . '/config/database.php';
    if (!is_file($configPath)) {
        throw new RuntimeException('Database config not found. Copy config/database.example.php to config/database.php.');
    }

    $config = require $configPath;

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $config['host'],
        $config['port'],
        $config['database'],
        $config['charset']
    );

    $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options'] ?? []);

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS inquiries (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            company VARCHAR(255) NOT NULL DEFAULT "",
            plan VARCHAR(100) NOT NULL,
            meeting_date DATE NOT NULL,
            meeting_time TIME NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS payments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            reference VARCHAR(32) NOT NULL UNIQUE,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            phone VARCHAR(30) NOT NULL DEFAULT "",
            package_key VARCHAR(50) NOT NULL,
            package_name VARCHAR(100) NOT NULL,
            price_label VARCHAR(100) NOT NULL,
            payment_method VARCHAR(100) NOT NULL,
            status VARCHAR(30) NOT NULL DEFAULT "pending",
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    if ($pdo->query("SHOW COLUMNS FROM payments LIKE 'phone'")->fetch() === false) {
        $pdo->exec('ALTER TABLE payments ADD COLUMN phone VARCHAR(30) NOT NULL DEFAULT "" AFTER email');
    }

    return $pdo;
}
