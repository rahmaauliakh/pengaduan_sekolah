<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
requireRole('admin');
require_once dirname(__DIR__) . '/config/koneksi.php';

$csrfToken = csrfToken();
$error = '';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null) {
    header('Location: /pengaduan_sekolah/admin/petugas.php?error=' . urlencode('Akun petugas tidak valid.'));
    exit;
}

$statement = $pdo->prepare(
    "SELECT id_petugas, nama, telepon, username
     FROM admin
     WHERE id_petugas = :id AND hak = 'petugas'"
);
$statement->execute(['id' => $id]);
$staff = $statement->fetch();

if ($staff === false) {
    header('Location: /pengaduan_sekolah/admin/petugas.php?error=' . urlencode('Akun petugas tidak ditemukan.'));
    exit;
}

$fields = [
    'nama' => (string) $staff['nama'],
    'telepon' => (string) ($staff['telepon'] ?? ''),
    'username' => (string) $staff['username'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Sesi formulir tidak valid. Silakan coba lagi.';
    } else {
        foreach ($fields as $field => $value) {
            $fields[$field] = trim((string) ($_POST[$field] ?? ''));
        }
        $password = (string) ($_POST['password'] ?? '');

        if ($fields['nama'] === '' || $fields['username'] === '') {
            $error = 'Nama dan username wajib diisi.';
        } elseif (mb_strlen($fields['nama']) > 100 || mb_strlen($fields['username']) > 50) {
            $error = 'Nama atau username terlalu panjang.';
        } elseif ($password !== '' && mb_strlen($password) < 8) {
            $error = 'Password baru minimal 8 karakter.';
        } else {
            try {
                if ($password === '') {
                    $update = $pdo->prepare(
                        'UPDATE admin SET nama = :nama, telepon = :telepon, username = :username
                         WHERE id_petugas = :id AND hak = :hak'
                    );
                    $update->execute([
                        'nama' => $fields['nama'],
                        'telepon' => $fields['telepon'] !== '' ? $fields['telepon'] : null,
                        'username' => $fields['username'],
                        'id' => $id,
                        'hak' => 'petugas',
                    ]);
                } else {
                    $update = $pdo->prepare(
                        'UPDATE admin
                         SET nama = :nama, telepon = :telepon, username = :username, password = :password
                         WHERE id_petugas = :id AND hak = :hak'
                    );
                    $update->execute([
                        'nama' => $fields['nama'],
                        'telepon' => $fields['telepon'] !== '' ? $fields['telepon'] : null,
                        'username' => $fields['username'],
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                        'id' => $id,
                        'hak' => 'petugas',
                    ]);
                }
                header('Location: /pengaduan_sekolah/admin/petugas.php?success=' . urlencode('Akun petugas berhasil diperbarui.'));
                exit;
            } catch (PDOException $exception) {
                if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                    $error = 'Username sudah digunakan akun lain.';
                } else {
                    error_log('Edit petugas gagal: ' . $exception->getMessage());
                    $error = 'Akun petugas belum dapat diperbarui.';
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
    <title>Edit Petugas | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/pengaduan_sekolah/assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-page">
    <main class="auth-shell auth-shell-wide">
        <section class="auth-panel" aria-labelledby="form-title">
            <h1 id="form-title">Edit Petugas</h1>
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <form method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nama" class="form-label">Nama lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" maxlength="100"
                               value="<?= htmlspecialchars($fields['nama'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="telepon" class="form-label">Nomor telepon</label>
                        <input type="tel" class="form-control" id="telepon" name="telepon" maxlength="20"
                               value="<?= htmlspecialchars($fields['telepon'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-12">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" maxlength="50"
                               value="<?= htmlspecialchars($fields['username'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="col-12">
                        <label for="password" class="form-label">Password baru (opsional)</label>
                        <input type="password" class="form-control" id="password" name="password" minlength="8"
                               placeholder="Kosongkan jika tidak ingin mengubah">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-4">Simpan Perubahan</button>
                <a class="btn btn-outline-primary w-100 mt-2" href="/pengaduan_sekolah/admin/petugas.php">Batal</a>
            </form>
        </section>
    </main>
</body>
</html>
