<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
requireRole('admin');
require_once dirname(__DIR__) . '/config/koneksi.php';

$user = currentUser();
$csrfToken = csrfToken();

$success = (string) ($_GET['success'] ?? '');
$error = (string) ($_GET['error'] ?? '');

$staffStatement = $pdo->prepare(
    'SELECT id_petugas, nama, telepon, username
     FROM admin
     WHERE hak = :hak
     ORDER BY nama'
);
$staffStatement->execute(['hak' => 'petugas']);
$staffMembers = $staffStatement->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Petugas | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/pengaduan_sekolah/assets/css/style.css" rel="stylesheet">
</head>
<body class="admin-page">
    <div class="admin-layout">
        <aside class="admin-sidebar" aria-label="Navigasi admin">
            <div class="sidebar-brand">
                <span class="brand-mark" aria-hidden="true">PS</span>
                <div><strong>Pengaduan Sekolah</strong><span>Panel Admin</span></div>
            </div>
            <nav class="sidebar-nav" aria-label="Menu utama">
                <a href="/pengaduan_sekolah/admin/dashboard.php">Dashboard</a>
                <a href="/pengaduan_sekolah/admin/pengaduan.php">Data Pengaduan</a>
                <a href="/pengaduan_sekolah/admin/siswa.php">Data Siswa</a>
                <a class="active" href="/pengaduan_sekolah/admin/petugas.php" aria-current="page">Data Petugas</a>
                <a href="/pengaduan_sekolah/admin/kategori.php">Kategori Pengaduan</a>
                <a href="/pengaduan_sekolah/admin/laporan.php">Laporan Bulanan</a>
            </nav>
            <form method="post" action="/pengaduan_sekolah/logout.php" class="sidebar-logout">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="sidebar-link">Logout</button>
            </form>
        </aside>

        <main class="admin-main">
            <header class="admin-header">
                <div><p class="header-role">Admin</p><h1>Data Petugas</h1></div>
                <p class="header-user"><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></p>
            </header>

            <?php if ($success !== ''): ?>
                <div class="alert alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <div class="management-actions">
                <a class="btn btn-primary" href="/pengaduan_sekolah/admin/petugas_tambah.php">Tambah Petugas</a>
            </div>

            <section class="report-section" aria-label="Daftar petugas">
                <?php if ($staffMembers === []): ?>
                    <div class="empty-state"><strong>Belum ada akun petugas</strong></div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table report-table mb-0">
                            <thead><tr><th>No</th><th>Nama</th><th>Username</th><th>Telepon</th><th>Aksi</th></tr></thead>
                            <tbody>
                            <?php foreach ($staffMembers as $index => $staff): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($staff['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($staff['username'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($staff['telepon'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="action-group">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="/pengaduan_sekolah/admin/petugas_edit.php?id=<?= (int) $staff['id_petugas'] ?>">Edit</a>
                                        <form method="post" action="/pengaduan_sekolah/admin/petugas_hapus.php"
                                              onsubmit="return confirm('Hapus akun petugas ini?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="id" value="<?= (int) $staff['id_petugas'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>
