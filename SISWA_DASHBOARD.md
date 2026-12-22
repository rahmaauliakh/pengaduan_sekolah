# Dokumentasi Dashboard Siswa

## File yang dibuat atau diubah

- `siswa/dashboard.php`: profil, statistik, dua aksi utama, dan lima pengaduan terbaru.
- `siswa/placeholder.php`: tampilan bersama untuk fitur tahap berikutnya.
- `siswa/pengaduan.php`: placeholder Buat Pengaduan.
- `siswa/riwayat.php`: placeholder Riwayat Pengaduan.
- `siswa/detail.php`: placeholder Detail Pengaduan.
- `assets/css/style.css`: grid profil, aksi siswa, dan tampilan responsif.

## Sumber data

NIS diambil dari session:

```php
$nis = (string) $user['nis'];
```

NIS digunakan pada seluruh query profil, ringkasan, dan daftar pengaduan. NIS tidak diambil dari URL atau formulir.

Ringkasan menghitung:

- total pengaduan milik siswa;
- status Menunggu, Proses, dan Selesai;
- pengaduan tanpa data aspirasi sebagai Menunggu.

Tabel mengambil maksimal lima pengaduan dari `input_aspirasi`, `kategori`, dan `aspirasi`, dengan urutan tanggal terbaru.

## Hak akses

Dashboard memanggil `requireRole('siswa')`. Admin dialihkan ke dashboard admin. Petugas dialihkan ke dashboard petugas. Pengguna belum login dialihkan ke login.

## Hasil pengujian

- PHP siswa lolos pemeriksaan sintaks.
- Login siswa menampilkan nama, NIS, dan kelas dari database.
- Kondisi tanpa pengaduan menampilkan pesan belum pernah membuat pengaduan.
- Dua siswa diuji dengan pengaduan terpisah.
- Masing-masing siswa hanya melihat pengaduannya sendiri.
- Admin dan petugas ditolak dari dashboard siswa.
- Pengguna belum login diarahkan ke login.
- Menu Buat Pengaduan, Riwayat Pengaduan, dan Detail membuka placeholder.
- Data pengujian berhasil dibersihkan.
