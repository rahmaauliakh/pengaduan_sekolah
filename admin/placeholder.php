<?php
declare(strict_types=1);

$user = currentUser();
$csrfToken = csrfToken();
$title = isset($title) && is_string($title) ? $title : 'Fitur Tahap Berikutnya';
$idLabel = isset($id) && $id !== false && $id !== null
    ? 'ID pengaduan: ' . (string) $id
    : 'Fitur ini belum tersedia pada tahap dashboard.';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/pengaduan_sekolah/assets/css/style.css" rel="stylesheet">
</head>
<body class="admin-page">
    <div class="admin-layout">
        <aside class="admin-sidebar" aria-label="Navigasi admin">
            <div class="sidebar-brand">
                <span class="brand-mark" aria-hidden="true">PS</span>
                <div>
                    <strong>Pengaduan Sekolah</strong>
                    <span>Panel Admin</span>
                </div>
            </div>

            <nav class="sidebar-nav" aria-label="Menu utama">
                <a href="/pengaduan_sekolah/admin/dashboard.php">Dashboard</a>
                <a href="/pengaduan_sekolah/admin/pengaduan.php">Data Pengaduan</a>
                <a href="/pengaduan_sekolah/admin/siswa.php">Data Siswa</a>
                <a href="/pengaduan_sekolah/admin/petugas.php">Data Petugas</a>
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
                <div>
                    <p class="header-role">Admin</p>
                    <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
                </div>
                <p class="header-user"><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></p>
            </header>

            <section class="empty-state report-section" aria-label="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">
                <strong>Tahap berikutnya</strong>
                <p><?= htmlspecialchars($idLabel, ENT_QUOTES, 'UTF-8') ?></p>
                <a class="detail-link" href="/pengaduan_sekolah/admin/dashboard.php">Kembali ke Dashboard</a>
            </section>
        </main>
    </div>
</body>
</html>
