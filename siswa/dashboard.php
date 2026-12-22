<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';
requireRole('siswa');
require_once dirname(__DIR__) . '/config/koneksi.php';

$user = currentUser();
$csrfToken = csrfToken();
$nis = (string) $user['nis'];

$profileStatement = $pdo->prepare(
    'SELECT nis, nama, kelas
     FROM siswa
     WHERE nis = :nis
     LIMIT 1'
);
$profileStatement->execute(['nis' => $nis]);
$student = $profileStatement->fetch();

if ($student === false) {
    $_SESSION = [];
    session_destroy();
    header('Location: /pengaduan_sekolah/login.php');
    exit;
}

$summaryStatement = $pdo->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN COALESCE(a.status, 'Menunggu') = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu,
        SUM(CASE WHEN a.status = 'Proses' THEN 1 ELSE 0 END) AS proses,
        SUM(CASE WHEN a.status = 'Selesai' THEN 1 ELSE 0 END) AS selesai
     FROM input_aspirasi i
     LEFT JOIN aspirasi a ON a.id_pelaporan = i.id_pelaporan
     WHERE i.nis = :nis"
);
$summaryStatement->execute(['nis' => $nis]);
$summary = $summaryStatement->fetch();

$statusCounts = [
    'total' => (int) ($summary['total'] ?? 0),
    'Menunggu' => (int) ($summary['menunggu'] ?? 0),
    'Proses' => (int) ($summary['proses'] ?? 0),
    'Selesai' => (int) ($summary['selesai'] ?? 0),
];

$recentStatement = $pdo->prepare(
    'SELECT
        i.id_pelaporan,
        i.tanggal_pengaduan,
        i.lokasi,
        k.ket_kategori,
        COALESCE(a.status, :menunggu) AS status
     FROM input_aspirasi i
     INNER JOIN kategori k ON k.id_kategori = i.id_kategori
     LEFT JOIN aspirasi a ON a.id_pelaporan = i.id_pelaporan
     WHERE i.nis = :nis
     ORDER BY i.tanggal_pengaduan DESC, i.id_pelaporan DESC
     LIMIT 5'
);
$recentStatement->bindValue('nis', $nis, PDO::PARAM_STR);
$recentStatement->bindValue('menunggu', 'Menunggu', PDO::PARAM_STR);
$recentStatement->execute();
$recentReports = $recentStatement->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Siswa | Pengaduan Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/pengaduan_sekolah/assets/css/style.css" rel="stylesheet">
</head>
<body class="admin-page">
    <div class="admin-layout">
        <aside class="admin-sidebar" aria-label="Navigasi siswa">
            <div class="sidebar-brand">
                <span class="brand-mark" aria-hidden="true">PS</span>
                <div>
                    <strong>Pengaduan Sekolah</strong>
                    <span>Panel Siswa</span>
                </div>
            </div>

            <nav class="sidebar-nav" aria-label="Menu utama">
                <a class="active" href="/pengaduan_sekolah/siswa/dashboard.php" aria-current="page">Dashboard</a>
                <a href="/pengaduan_sekolah/siswa/pengaduan.php">Buat Pengaduan</a>
                <a href="/pengaduan_sekolah/siswa/riwayat.php">Riwayat Pengaduan</a>
            </nav>

            <form method="post" action="/pengaduan_sekolah/logout.php" class="sidebar-logout">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="sidebar-link">Logout</button>
            </form>
        </aside>

        <main class="admin-main">
            <header class="admin-header">
                <div>
                    <p class="header-role">Siswa</p>
                    <h1 id="dashboard-title">Selamat Datang, <?= htmlspecialchars($student['nama'], ENT_QUOTES, 'UTF-8') ?></h1>
                </div>
                <div class="student-profile" aria-label="Informasi siswa">
                    <strong>NIS <?= htmlspecialchars($student['nis'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span>Kelas <?= htmlspecialchars($student['kelas'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </header>

            <div class="student-actions" aria-label="Aksi pengaduan">
                <a class="btn btn-primary" href="/pengaduan_sekolah/siswa/pengaduan.php">Buat Pengaduan</a>
                <a class="btn btn-outline-primary" href="/pengaduan_sekolah/siswa/riwayat.php">Riwayat Pengaduan</a>
            </div>

            <section class="stat-grid siswa-stat-grid" aria-label="Ringkasan pengaduan siswa">
                <article class="stat-card stat-total">
                    <span>Total Pengaduan</span>
                    <strong><?= $statusCounts['total'] ?></strong>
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
            </section>

            <section class="report-section" aria-labelledby="recent-title">
                <div class="section-heading">
                    <h2 id="recent-title">Pengaduan Terbaru</h2>
                </div>

                <?php if ($recentReports === []): ?>
                    <div class="empty-state" role="status">
                        <strong>Belum pernah membuat pengaduan</strong>
                        <p>Gunakan tombol Buat Pengaduan untuk menyampaikan laporan fasilitas sekolah.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table report-table mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Tanggal</th>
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
                                        <td><?= htmlspecialchars($report['ket_kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($report['lokasi'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <span class="status-badge <?= $statusClass ?>">
                                                <?= htmlspecialchars($report['status'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a class="detail-link"
                                               href="/pengaduan_sekolah/siswa/detail.php?id=<?= (int) $report['id_pelaporan'] ?>">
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
