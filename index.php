<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/guest.php';

$roleDashboard = [
    'admin' => '/pengaduan_sekolah/admin/dashboard.php',
    'petugas' => '/pengaduan_sekolah/petugas/dashboard.php',
    'siswa' => '/pengaduan_sekolah/siswa/dashboard.php',
];

if (isLoggedIn()) {
    $user = currentUser();
    header('Location: ' . ($roleDashboard[$user['role']] ?? '/pengaduan_sekolah/login.php'));
    exit;
}

header('Location: /pengaduan_sekolah/login.php');
exit;
