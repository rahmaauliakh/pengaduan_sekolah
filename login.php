<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/guest.php';

redirectIfLoggedIn();

require_once __DIR__ . '/config/koneksi.php';

$error = '';
$identifier = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Sesi formulir tidak valid. Silakan coba lagi.';
    } else {
        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($identifier === '' || $password === '') {
            $error = 'Username atau NIS dan password wajib diisi.';
        } else {
            $authenticatedUser = null;

            $adminStatement = $pdo->prepare(
                'SELECT id_petugas, nama, username, password, hak
                 FROM admin
                 WHERE username = :username
                 LIMIT 1'
            );
            $adminStatement->execute(['username' => $identifier]);
            $admin = $adminStatement->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $authenticatedUser = [
                    'id' => (int) $admin['id_petugas'],
                    'name' => $admin['nama'],
                    'role' => $admin['hak'],
                    'nis' => null,
                ];

                if (password_needs_rehash($admin['password'], PASSWORD_DEFAULT)) {
                    $rehash = $pdo->prepare(
                        'UPDATE admin SET password = :password WHERE id_petugas = :id'
                    );
                    $rehash->execute([
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                        'id' => $admin['id_petugas'],
                    ]);
                }
            } else {
                $studentStatement = $pdo->prepare(
                    'SELECT nis, nama, password
                     FROM siswa
                     WHERE nis = :nis
                     LIMIT 1'
                );
                $studentStatement->execute(['nis' => $identifier]);
                $student = $studentStatement->fetch();

                if ($student && password_verify($password, $student['password'])) {
                    $authenticatedUser = [
                        'id' => $student['nis'],
                        'name' => $student['nama'],
                        'role' => 'siswa',
                        'nis' => $student['nis'],
                    ];

                    if (password_needs_rehash($student['password'], PASSWORD_DEFAULT)) {
                        $rehash = $pdo->prepare(
                            'UPDATE siswa SET password = :password WHERE nis = :nis'
                        );
                        $rehash->execute([
                            'password' => password_hash($password, PASSWORD_DEFAULT),
                            'nis' => $student['nis'],
                        ]);
                    }
                }
            }

            if ($authenticatedUser === null) {
                $error = 'Username atau NIS atau password tidak valid.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => $authenticatedUser['id'],
                    'name' => $authenticatedUser['name'],
                    'role' => $authenticatedUser['role'],
                    'nis' => $authenticatedUser['nis'],
                    'login_time' => time(),
                ];

                $dashboard = [
                    'admin' => '/pengaduan_sekolah/admin/dashboard.php',
                    'petugas' => '/pengaduan_sekolah/petugas/dashboard.php',
                    'siswa' => '/pengaduan_sekolah/siswa/dashboard.php',
                ];

                header('Location: ' . $dashboard[$authenticatedUser['role']]);
                exit;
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
    <title>Login | Pengaduan Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/pengaduan_sekolah/assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-panel" aria-labelledby="login-title">
            <h1 id="login-title">Masuk</h1>
            <p class="auth-subtitle">Pengaduan Sarana Sekolah</p>

            <?php if ($registered): ?>
                <div class="alert alert-success" role="status">Registrasi berhasil. Silakan masuk.</div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="post" action="/pengaduan_sekolah/login.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <div class="mb-3">
                    <label for="identifier" class="form-label">Username atau NIS</label>
                    <input type="text" class="form-control" id="identifier" name="identifier"
                           value="<?= htmlspecialchars($identifier, ENT_QUOTES, 'UTF-8') ?>"
                           autocomplete="username" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                           autocomplete="current-password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>

            <p class="auth-link">Belum punya akun siswa? <a href="/pengaduan_sekolah/register.php">Daftar di sini</a></p>
        </section>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
