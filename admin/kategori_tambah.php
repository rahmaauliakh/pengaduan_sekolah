<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
requireRole('admin');
require_once dirname(__DIR__) . '/config/koneksi.php';

$user = currentUser();
$csrfToken = csrfToken();
$name = '';
$error = '';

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
                $statement = $pdo->prepare(
                    'INSERT INTO kategori (ket_kategori) VALUES (:nama)'
                );
                $statement->execute(['nama' => $name]);
                header('Location: /pengaduan_sekolah/admin/kategori.php?success=' . urlencode('Kategori berhasil ditambahkan.'));
                exit;
            } catch (PDOException $exception) {
                if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                    $error = 'Nama kategori sudah digunakan.';
                } else {
                    error_log('Tambah kategori gagal: ' . $exception->getMessage());
                    $error = 'Kategori belum dapat ditambahkan.';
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
    <title>Tambah Kategori | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/pengaduan_sekolah/assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-panel" aria-labelledby="form-title">
            <h1 id="form-title">Tambah Kategori</h1>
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
                <button type="submit" class="btn btn-primary w-100">Simpan Kategori</button>
                <a class="btn btn-outline-primary w-100 mt-2" href="/pengaduan_sekolah/admin/kategori.php">Batal</a>
            </form>
        </section>
    </main>
</body>
</html>
