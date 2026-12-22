<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
requireRole('petugas');

$title = 'Pengaduan Diproses';
require __DIR__ . '/placeholder.php';
