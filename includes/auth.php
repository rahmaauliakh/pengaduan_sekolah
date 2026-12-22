<?php
declare(strict_types=1);

require_once __DIR__ . '/session.php';

function isLoggedIn(): bool
{
    return isset(
        $_SESSION['user'],
        $_SESSION['user']['id'],
        $_SESSION['user']['name'],
        $_SESSION['user']['role']
    );
}

function currentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    return $_SESSION['user'];
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: /pengaduan_sekolah/login.php');
        exit;
    }
}

function requireRole(string $role): void
{
    requireLogin();

    $user = currentUser();
    if ($user['role'] === $role) {
        return;
    }

    $dashboard = [
        'admin' => '/pengaduan_sekolah/admin/dashboard.php',
        'petugas' => '/pengaduan_sekolah/petugas/dashboard.php',
        'siswa' => '/pengaduan_sekolah/siswa/dashboard.php',
    ];

    header('Location: ' . ($dashboard[$user['role']] ?? '/pengaduan_sekolah/login.php'));
    exit;
}
