<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
requireRole('admin');
require_once dirname(__DIR__) . '/config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validateCsrfToken($_POST['csrf_token'] ?? null)) {
    header('Location: /pengaduan_sekolah/admin/kategori.php?error=' . urlencode('Permintaan penghapusan tidak valid.'));
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$redirect = '/pengaduan_sekolah/admin/kategori.php';

if ($id === false || $id === null) {
    header('Location: ' . $redirect . '?error=' . urlencode('Kategori tidak valid.'));
    exit;
}

$usage = $pdo->prepare('SELECT COUNT(*) FROM input_aspirasi WHERE id_kategori = :id');
$usage->execute(['id' => $id]);

if ((int) $usage->fetchColumn() > 0) {
    header('Location: ' . $redirect . '?error=' . urlencode('Kategori tidak dapat dihapus karena masih memiliki pengaduan terkait.'));
    exit;
}

try {
    $delete = $pdo->prepare('DELETE FROM kategori WHERE id_kategori = :id');
    $delete->execute(['id' => $id]);
    header('Location: ' . $redirect . '?success=' . urlencode('Kategori berhasil dihapus.'));
} catch (PDOException $exception) {
    error_log('Hapus kategori gagal: ' . $exception->getMessage());
    header('Location: ' . $redirect . '?error=' . urlencode('Kategori belum dapat dihapus.'));
}
exit;
