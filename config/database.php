<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Mengembalikan satu koneksi PDO yang dipakai bersama selama request.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        DB_HOST,
        DB_PORT,
        DB_NAME
    );

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ]);

        $pdo->exec("SET time_zone = '+07:00'");
    } catch (PDOException $exception) {
        error_log('Database connection failed: ' . $exception->getMessage());

        if (APP_DEBUG) {
            throw $exception;
        }

        http_response_code(500);
        exit('Koneksi database gagal. Pastikan MySQL berjalan dan database sudah diimpor.');
    }

    return $pdo;
}
