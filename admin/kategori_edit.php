<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
requireRole('admin');
require_once dirname(__DIR__) . '/config/koneksi.php';

$csrfToken = csrfToken();
$error = '';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null) {
    header('Location: /pengaduan_sekolah/admin/kategori.php?error=' . urlencode('Kategori tidak valid.'));
    exit;
}

$statement = $pdo->prepare('SELECT id_kategori, ket_kategori FROM kategori WHERE id_kategori = :id');
$statement->execute(['id' => $id]);
$category = $statement->fetch();

if ($category === false) {
    header('Location: /pengaduan_sekolah/admin/kategori.php?error=' . urlencode('Kategori tidak ditemukan.'));
    exit;
}

$name = (string) $category['ket_kategori'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Sesi formulir tidak valid. Silakan coba lagi.';
    } else {
        $name = trim((string) ($_POST['nama'] ?? ''));
        if ($name === '') {
            $error = 'Nama kategori tidak boleh kosong.';
        } elseif (mb_strlen($name) > 100) {
            $error = 'Nama kategori tidak boleh lebih dari 100 karakter.';
        } else {
            try {
                $update = $pdo->prepare(
                    'UPDATE kategori SET ket_kategori = :nama WHERE id_kategori = :id'
                );
                $update->execute(['nama' => $name, 'id' => $id]);
                header('Location: /pengaduan_sekolah/admin/kategori.php?success=' . urlencode('Kategori berhasil diperbarui.'));
                exit;
            } catch (PDOException $exception) {
                if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                    $error = 'Nama kategori sudah digunakan kategori lain.';
                } else {
                    error_log('Edit kategori gagal: ' . $exception->getMessage());
                    $error = 'Kategori belum dapat diperbarui.';
                }
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Kategori | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/pengaduan_sekolah/assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-panel" aria-labelledby="form-title">
            <h1 id="form-title">Edit Kategori</h1>
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <form method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="mb-4">
                    <label for="nama" class="form-label">Nama kategori</label>
                    <input type="text" class="form-control" id="nama" name="nama" maxlength="100"
                           value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
                <a class="btn btn-outline-primary w-100 mt-2" href="/pengaduan_sekolah/admin/kategori.php">Batal</a>
            </form>
        </section>
    </main>
</body>
</html>
