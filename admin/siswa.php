<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
requireRole('admin');

$title = 'Data Siswa';
require __DIR__ . '/placeholder.php';
