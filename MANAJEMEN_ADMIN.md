# Dokumentasi Manajemen Kategori dan Petugas

## File kategori

- `admin/kategori.php`: daftar kategori.
- `admin/kategori_tambah.php`: tambah kategori.
- `admin/kategori_edit.php`: edit nama kategori.
- `admin/kategori_hapus.php`: hapus kategori melalui POST.

## File petugas

- `admin/petugas.php`: daftar akun petugas.
- `admin/petugas_tambah.php`: tambah akun petugas.
- `admin/petugas_edit.php`: edit data dan password petugas.
- `admin/petugas_hapus.php`: hapus petugas melalui POST.

## Validasi kategori

- Nama kosong ditolak.
- Nama maksimal 100 karakter.
- Duplikat ditolak melalui validasi aplikasi dan unique key database.
- Penghapusan diblokir jika kategori masih dipakai `input_aspirasi`.

## Validasi petugas

- Nama, username, password, dan konfirmasi wajib diisi saat membuat akun.
- Username unik.
- Password minimal 8 karakter.
- Password disimpan dengan `password_hash()`.
- Edit password bersifat opsional dan memakai `password_hash()` jika diisi.
- Penghapusan diblokir jika `aspirasi.id_petugas` masih merujuk petugas.

## Keamanan

Semua halaman memakai `requireRole('admin')`. Tambah, edit, dan hapus menggunakan metode POST dengan CSRF token. Query menggunakan PDO prepared statement. Nama dan username ditampilkan melalui `htmlspecialchars()`. Password tidak ditampilkan.

## Hasil pengujian

- Petugas dan siswa dialihkan dari halaman manajemen admin.
- Daftar kategori dan petugas dapat dibuka admin.
- Tambah kategori berhasil dan kategori duplikat ditolak.
- Edit dan hapus kategori tanpa penggunaan berhasil.
- Hapus kategori yang dipakai pengaduan ditolak.
- Tambah petugas berhasil.
- Username duplikat ditolak.
- Password tersimpan sebagai bcrypt dengan panjang 60 karakter.
- Edit nama, telepon, username, dan password berhasil diuji.
- Penghapusan petugas yang masih ditugaskan ditolak.
- Semua file Admin lolos pemeriksaan sintaks.
- Data pengujian, pengaduan uji, dan akun uji telah dibersihkan.
