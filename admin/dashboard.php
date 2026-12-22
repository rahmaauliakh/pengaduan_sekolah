<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
requireRole('admin');
require_once dirname(__DIR__) . '/config/koneksi.php';

$user = currentUser();
$csrfToken = csrfToken();

$totalPengaduan = (int) $pdo->query(
    'SELECT COUNT(*) FROM input_aspirasi'
)->fetchColumn();

$studentCount = (int) $pdo->query(
    'SELECT COUNT(*) FROM siswa'
)->fetchColumn();

$categoryCount = (int) $pdo->query(
    'SELECT COUNT(*) FROM kategori'
)->fetchColumn();

$statusCounts = [
    'Menunggu' => 0,
    'Proses' => 0,
    'Selesai' => 0,
];

$statusStatement = $pdo->query(
    "SELECT
        SUM(CASE WHEN COALESCE(a.status, 'Menunggu') = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu,
        SUM(CASE WHEN a.status = 'Proses' THEN 1 ELSE 0 END) AS proses,
        SUM(CASE WHEN a.status = 'Selesai' THEN 1 ELSE 0 END) AS selesai
     FROM input_aspirasi i
     LEFT JOIN aspirasi a ON a.id_pelaporan = i.id_pelaporan"
);
$statusRow = $statusStatement->fetch();

$statusCounts['Menunggu'] = (int) ($statusRow['menunggu'] ?? 0);
$statusCounts['Proses'] = (int) ($statusRow['proses'] ?? 0);
$statusCounts['Selesai'] = (int) ($statusRow['selesai'] ?? 0);

$recentStatement = $pdo->prepare(
    'SELECT
        i.id_pelaporan,
        i.tanggal_pengaduan,
        i.lokasi,
        s.nama AS nama_siswa,
        k.ket_kategori,
        COALESCE(a.status, :menunggu) AS status
     FROM input_aspirasi i
     INNER JOIN siswa s ON s.nis = i.nis
     INNER JOIN kategori k ON k.id_kategori = i.id_kategori
     LEFT JOIN aspirasi a ON a.id_pelaporan = i.id_pelaporan
     ORDER BY i.tanggal_pengaduan DESC, i.id_pelaporan DESC
     LIMIT 10'
);
$recentStatement->bindValue('menunggu', 'Menunggu', PDO::PARAM_STR);
$recentStatement->execute();
$recentReports = $recentStatement->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin | Pengaduan Sekolah</title>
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
                <a class="active" href="/pengaduan_sekolah/admin/dashboard.php" aria-current="page">Dashboard</a>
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
                    <h1 id="dashboard-title">Ringkasan Pengaduan</h1>
                </div>
                <p class="header-user"><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></p>
            </header>

            <section class="stat-grid" aria-label="Ringkasan pengaduan">
                <article class="stat-card stat-total">
                    <span>Total Pengaduan</span>
                    <strong><?= $totalPengaduan ?></strong>
                </article>
                <article class="stat-card stat-waiting">
                    <span>Menunggu</span>
                    <strong><?= $statusCounts['Menunggu'] ?></strong>
                </article>
                <article class="stat-card stat-processing">
                    <span>Proses</span>
                    <strong><?= $statusCounts['Proses'] ?></strong>
                </article>
                <article class="stat-card stat-complete">
                    <span>Selesai</span>
                    <strong><?= $statusCounts['Selesai'] ?></strong>
                </article>
                <article class="stat-card stat-student">
                    <span>Total Siswa</span>
                    <strong><?= $studentCount ?></strong>
                </article>
                <article class="stat-card stat-category">
                    <span>Total Kategori</span>
                    <strong><?= $categoryCount ?></strong>
                </article>
            </section>

            <section class="report-section" aria-labelledby="recent-title">
                <div class="section-heading">
                    <h2 id="recent-title">Pengaduan Terbaru</h2>
                </div>

                <?php if ($recentReports === []): ?>
                    <div class="empty-state" role="status">
                        <strong>Belum ada pengaduan</strong>
                        <p>Pengaduan yang dikirim siswa akan tampil di sini.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table report-table mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Nama Siswa</th>
                                    <th scope="col">Kategori</th>
                                    <th scope="col">Lokasi</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentReports as $index => $report): ?>
                                    <?php
                                    $statusClass = match ($report['status']) {
                                        'Proses' => 'status-processing',
                                        'Selesai' => 'status-complete',
                                        default => 'status-waiting',
                                    };
                                    $date = date_create($report['tanggal_pengaduan']);
                                    $displayDate = $date
                                        ? $date->format('d/m/Y H:i')
                                        : htmlspecialchars($report['tanggal_pengaduan'], ENT_QUOTES, 'UTF-8');
                                    ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= htmlspecialchars($displayDate, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($report['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($report['ket_kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($report['lokasi'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <span class="status-badge <?= $statusClass ?>">
                                                <?= htmlspecialchars($report['status'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a class="detail-link"
                                               href="/pengaduan_sekolah/admin/detail.php?id=<?= (int) $report['id_pelaporan'] ?>">
                                                Detail
                                            </a>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
