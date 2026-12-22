<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/guest.php';

redirectIfLoggedIn();
require_once __DIR__ . '/config/koneksi.php';

$fields = [
    'nis' => '',
    'nama' => '',
    'telepon' => '',
    'tgl_lahir' => '',
    'kelas' => '',
];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Sesi formulir tidak valid. Silakan coba lagi.';
    } else {
        foreach ($fields as $field => $value) {
            $fields[$field] = trim((string) ($_POST[$field] ?? ''));
        }

        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

        if (
            $fields['nis'] === '' ||
            $fields['nama'] === '' ||
            $fields['kelas'] === '' ||
            $password === '' ||
            $passwordConfirmation === ''
        ) {
            $error = 'NIS, nama, kelas, password, dan konfirmasi password wajib diisi.';
        } elseif (!preg_match('/^\d{4,10}$/', $fields['nis'])) {
            $error = 'NIS harus berupa 4 sampai 10 angka.';
        } elseif (mb_strlen($fields['nama']) > 100) {
            $error = 'Nama tidak boleh lebih dari 100 karakter.';
        } elseif (mb_strlen($fields['kelas']) > 10) {
            $error = 'Kelas tidak boleh lebih dari 10 karakter.';
        } elseif (mb_strlen($password) < 8) {
            $error = 'Password minimal 8 karakter.';
        } elseif (!hash_equals($password, $passwordConfirmation)) {
            $error = 'Password dan konfirmasi password tidak sama.';
        } else {
            try {
                $statement = $pdo->prepare(
                    'INSERT INTO siswa
                        (nis, nama, telepon, tgl_lahir, kelas, password)
                     VALUES
                        (:nis, :nama, :telepon, :tgl_lahir, :kelas, :password)'
                );
                $statement->execute([
                    'nis' => $fields['nis'],
                    'nama' => $fields['nama'],
                    'telepon' => $fields['telepon'] !== '' ? $fields['telepon'] : null,
                    'tgl_lahir' => $fields['tgl_lahir'] !== '' ? $fields['tgl_lahir'] : null,
                    'kelas' => $fields['kelas'],
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                ]);

                header('Location: /pengaduan_sekolah/login.php?registered=1');
                exit;
            } catch (PDOException $exception) {
                if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                    $error = 'NIS sudah terdaftar.';
                } else {
                    error_log('Registrasi siswa gagal: ' . $exception->getMessage());
                    $error = 'Registrasi belum dapat diproses. Silakan coba lagi.';
                }
            }
        }
    }
}

$csrfToken = csrfToken();
$registered = ($_GET['registered'] ?? '') === '1';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Siswa | Pengaduan Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/pengaduan_sekolah/assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-page">
    <main class="auth-shell auth-shell-wide">
        <section class="auth-panel" aria-labelledby="register-title">
            <h1 id="register-title">Registrasi siswa</h1>
            <p class="auth-subtitle">Isi data identitas dengan benar.</p>

            <?php if ($registered): ?>
                <div class="alert alert-success" role="status">Registrasi berhasil. Silakan masuk.</div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="post" action="/pengaduan_sekolah/register.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nis" class="form-label">NIS</label>
                        <input type="text" class="form-control" id="nis" name="nis" inputmode="numeric"
                               value="<?= htmlspecialchars($fields['nis'], ENT_QUOTES, 'UTF-8') ?>"
                               autocomplete="off" maxlength="10" required>
                    </div>
                    <div class="col-md-6">
                        <label for="nama" class="form-label">Nama lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama"
                               value="<?= htmlspecialchars($fields['nama'], ENT_QUOTES, 'UTF-8') ?>"
                               autocomplete="name" maxlength="100" required>
                    </div>
                    <div class="col-md-6">
                        <label for="telepon" class="form-label">Nomor telepon</label>
                        <input type="tel" class="form-control" id="telepon" name="telepon"
                               value="<?= htmlspecialchars($fields['telepon'], ENT_QUOTES, 'UTF-8') ?>"
                               autocomplete="tel" maxlength="20">
                    </div>
                    <div class="col-md-6">
                        <label for="tgl_lahir" class="form-label">Tanggal lahir</label>
                        <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir"
                               value="<?= htmlspecialchars($fields['tgl_lahir'], ENT_QUOTES, 'UTF-8') ?>"
                               autocomplete="bday">
                    </div>
                    <div class="col-12">
                        <label for="kelas" class="form-label">Kelas</label>
                        <input type="text" class="form-control" id="kelas" name="kelas"
                               value="<?= htmlspecialchars($fields['kelas'], ENT_QUOTES, 'UTF-8') ?>"
                               maxlength="10" required>
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                               autocomplete="new-password" minlength="8" required>
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Konfirmasi password</label>
                        <input type="password" class="form-control" id="password_confirmation"
                               name="password_confirmation" autocomplete="new-password" minlength="8" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-4">Daftar sebagai siswa</button>
            </form>

            <p class="auth-link">Sudah punya akun? <a href="/pengaduan_sekolah/login.php">Masuk</a></p>
        </section>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
