<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
requireRole('petugas');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$title = 'Detail Pengaduan';
require __DIR__ . '/placeholder.php';
