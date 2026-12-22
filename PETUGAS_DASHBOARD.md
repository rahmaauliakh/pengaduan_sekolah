# Dokumentasi Dashboard Petugas

## File yang dibuat atau diubah

- `petugas/dashboard.php`: statistik dan pengaduan terbaru milik petugas yang login.
- `petugas/placeholder.php`: tampilan bersama untuk menu tahap berikutnya.
- `petugas/masuk.php`: placeholder Pengaduan Masuk.
- `petugas/diproses.php`: placeholder Pengaduan Diproses.
- `petugas/selesai.php`: placeholder Pengaduan Selesai.
- `petugas/detail.php`: placeholder detail pengaduan.
- `assets/css/style.css`: penyesuaian grid statistik petugas.

## Sumber data

ID petugas diambil dari session:

```php
$petugasId = (int) $user['id'];
```

Nilai tersebut digunakan sebagai parameter PDO pada query ringkasan dan daftar pengaduan. Identitas petugas tidak diterima dari URL atau formulir.

Ringkasan menghitung:

- total pengaduan pada `aspirasi` dengan `id_petugas` yang sama;
- status Menunggu, Proses, dan Selesai;
- pengaduan tanpa status diperlakukan sebagai Menunggu.

Daftar tabel mengambil maksimal sepuluh pengaduan dari `input_aspirasi`, `siswa`, `kategori`, dan `aspirasi`. Urutan berdasarkan tanggal pengaduan terbaru.

## Hak akses

Dashboard memanggil `requireRole('petugas')`. Admin dialihkan ke dashboard admin. Siswa dialihkan ke dashboard siswa. Pengguna belum login diarahkan ke halaman login.

## Hasil pengujian

- PHP petugas lolos pemeriksaan sintaks.
- Login petugas membuka dashboard.
- Nama petugas ditampilkan dari session.
- Kondisi tanpa penugasan menampilkan pesan "Belum ada pengaduan yang ditugaskan".
- Pengaduan sementara milik petugas tampil.
- Pengaduan milik petugas lain tidak tampil.
- Admin dan siswa ditolak dari dashboard petugas.
- Pengguna belum login diarahkan ke login.
- Menu placeholder dapat dibuka oleh petugas.
- Data pengujian sudah dibersihkan.
