<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
requireRole('siswa');

$title = 'Riwayat Pengaduan';
require __DIR__ . '/placeholder.php';
