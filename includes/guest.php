<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function redirectIfLoggedIn(): void
{
    if (!isLoggedIn()) {
        return;
    }

    $user = currentUser();
    $dashboard = [
        'admin' => '/pengaduan_sekolah/admin/dashboard.php',
        'petugas' => '/pengaduan_sekolah/petugas/dashboard.php',
        'siswa' => '/pengaduan_sekolah/siswa/dashboard.php',
    ];

    header('Location: ' . ($dashboard[$user['role']] ?? '/pengaduan_sekolah/login.php'));
    exit;
}
