<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
requireRole('admin');
require_once dirname(__DIR__) . '/config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validateCsrfToken($_POST['csrf_token'] ?? null)) {
    header('Location: /pengaduan_sekolah/admin/petugas.php?error=' . urlencode('Permintaan penghapusan tidak valid.'));
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$redirect = '/pengaduan_sekolah/admin/petugas.php';

if ($id === false || $id === null) {
    header('Location: ' . $redirect . '?error=' . urlencode('Akun petugas tidak valid.'));
    exit;
}

$usage = $pdo->prepare(
    'SELECT COUNT(*) FROM aspirasi WHERE id_petugas = :id'
);
$usage->execute(['id' => $id]);

if ((int) $usage->fetchColumn() > 0) {
    header('Location: ' . $redirect . '?error=' . urlencode('Petugas tidak dapat dihapus karena masih memiliki pengaduan yang ditugaskan.'));
    exit;
}

try {
    $delete = $pdo->prepare(
        "DELETE FROM admin WHERE id_petugas = :id AND hak = 'petugas'"
    );
    $delete->execute(['id' => $id]);
    header('Location: ' . $redirect . '?success=' . urlencode('Akun petugas berhasil dihapus.'));
} catch (PDOException $exception) {
    error_log('Hapus petugas gagal: ' . $exception->getMessage());
    header('Location: ' . $redirect . '?error=' . urlencode('Akun petugas belum dapat dihapus.'));
}
exit;
