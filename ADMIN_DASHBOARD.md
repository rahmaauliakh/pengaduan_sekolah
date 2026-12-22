# Dokumentasi Dashboard Admin

## File yang dibuat atau diubah

- `admin/dashboard.php`: statistik asli, tabel pengaduan terbaru, navigasi admin.
- `admin/pengaduan.php`: placeholder Data Pengaduan.
- `admin/siswa.php`: placeholder Data Siswa.
- `admin/petugas.php`: placeholder Data Petugas.
- `admin/kategori.php`: placeholder Kategori Pengaduan.
- `admin/laporan.php`: placeholder Laporan Bulanan.
- `admin/detail.php`: placeholder detail pengaduan.
- `admin/placeholder.php`: tampilan bersama untuk halaman belum dikembangkan.
- `assets/css/style.css`: gaya dashboard, sidebar, tabel, status, dan responsivitas.

## Ringkasan statistik

Dashboard menghitung data dari database:

- total pengaduan dari `input_aspirasi`;
- status Menunggu, Proses, dan Selesai dari relasi `aspirasi`;
- pengaduan tanpa data `aspirasi` dihitung sebagai Menunggu;
- total siswa dari `siswa`;
- total kategori dari `kategori`.

Tabel pengaduan terbaru mengambil maksimal sepuluh baris dari `input_aspirasi`, `siswa`, `kategori`, dan `aspirasi`. Urutan menggunakan tanggal pengaduan terbaru.

## Navigasi

Menu Dashboard membuka halaman utama. Menu lain terhubung ke halaman placeholder yang hanya berfungsi sebagai penanda tahap berikutnya. Detail pengaduan membuka placeholder dengan ID pengaduan sebagai parameter.

## Keamanan

Dashboard memakai `requireRole('admin')`, sehingga pengguna lain dialihkan ke dashboard role miliknya. Tampilan nama, kategori, lokasi, status, dan data pengguna lain menggunakan `htmlspecialchars()`. Koneksi database memakai `config/koneksi.php` dan query dengan PDO.

## Hasil pengujian

- PHP dashboard lolos pemeriksaan sintaks.
- Login admin membuka dashboard dengan status 200.
- Database kosong menampilkan pesan "Belum ada pengaduan".
- Total siswa dan kategori menampilkan data asli.
- Tiga pengaduan sementara berhasil tampil dengan status Menunggu, Proses, dan Selesai.
- Data pengujian berhasil dibersihkan dari database.
- Petugas dan siswa dialihkan ke dashboard masing-masing saat mencoba membuka dashboard admin.
- Pengguna belum login diarahkan ke halaman login.
- Lima menu placeholder dan halaman detail dapat dibuka oleh admin.

## Error yang ditemukan

Pada pengujian awal, query perhitungan status terkena aturan MySQL `only_full_group_by`. Query diperbaiki menjadi conditional aggregation `SUM(CASE WHEN ...)` agar kompatibel dengan mode SQL Laragon.
