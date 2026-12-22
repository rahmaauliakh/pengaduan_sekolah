<?php
declare(strict_types=1);

/**
 * Membaca kredensial dari konfigurasi lokal Laragon.
 * File database.local.php tidak boleh dipublikasikan ke repository.
 */
$databaseConfig = require __DIR__ . '/database.local.php';

$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
    $databaseConfig['host'],
    $databaseConfig['port'],
    $databaseConfig['database']
);

try {
    $pdo = new PDO(
        $dsn,
        $databaseConfig['username'],
        $databaseConfig['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('Koneksi database gagal: ' . $exception->getMessage());

    throw new RuntimeException(
        'Koneksi database tidak dapat dibentuk.',
        0,
        $exception
    );
}
