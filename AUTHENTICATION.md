# Dokumentasi Sistem Autentikasi

## File yang dibuat

- `login.php`: login admin, petugas, dan siswa.
- `register.php`: registrasi akun siswa.
- `logout.php`: penghancuran sesi dan logout aman.
- `includes/session.php`: sesi, cookie, dan CSRF.
- `includes/auth.php`: pemeriksaan login dan role.
- `includes/guest.php`: pengalihan pengguna yang sudah login.
- `setup-admin.php`: setup akun admin pertama dari localhost.
- `admin/dashboard.php`: dashboard sementara admin.
- `petugas/dashboard.php`: dashboard sementara petugas.
- `siswa/dashboard.php`: dashboard sementara siswa.
- `assets/css/style.css`: gaya responsif dan interaksi keyboard.

## Cara membuat admin pertama

Admin pertama dibuat menggunakan `setup-admin.php` dari localhost. Form hanya tersedia ketika:

- permintaan berasal dari `127.0.0.1` atau `::1`;
- belum ada akun dengan role `admin`.

Setelah akun admin berhasil disimpan dengan password `password_hash()`, file setup akan dihapus otomatis. Admin berikutnya akan dikelola pada tahap pengembangan akun berikutnya.

## Cara registrasi siswa

Siswa membuka `register.php`, mengisi NIS, nama, kelas, password, dan konfirmasi password. Telepon dan tanggal lahir bersifat opsional pada implementasi ini.

NIS harus unik dan terdiri atas 4 sampai 10 angka. Password minimal 8 karakter dan disimpan melalui `password_hash()`.

## Cara login

Pilih username untuk admin atau petugas. Pilih NIS untuk siswa.

1. Sistem mencari username pada tabel `admin`.
2. Jika tidak ditemukan, sistem mencari NIS pada tabel `siswa`.
3. Password diuji dengan `password_verify()`.
4. Role diambil dari database, bukan dari input pengguna.
5. Session diregenerasi setelah autentikasi berhasil.

Hasil pengalihan:

- admin ke `admin/dashboard.php`;
- petugas ke `petugas/dashboard.php`;
- siswa ke `siswa/dashboard.php`.

## Session dan keamanan

Session menyimpan:

- ID pengguna;
- nama pengguna;
- role;
- NIS siswa jika role siswa;
- waktu login.

Cookie menggunakan HttpOnly, SameSite Lax, dan Secure otomatis ketika HTTPS aktif. Logout menghapus session dan cookie session.

Semua form login, registrasi, setup, dan logout menggunakan CSRF token. Query dinamis menggunakan PDO prepared statements. Output nama dan identitas menggunakan `htmlspecialchars()`.

## Middleware

`includes/auth.php` menyediakan:

- `requireLogin()`;
- `requireRole($role)`;
- `isLoggedIn()`;
- `currentUser()`.

Halaman dashboard memanggil `requireRole()` agar pengguna dengan role lain dialihkan ke dashboard miliknya.

## Hasil pengujian

- Admin, petugas, dan siswa berhasil login.
- Password salah ditolak.
- CSRF token salah ditolak.
- Registrasi siswa berhasil.
- NIS duplikat ditolak.
- Password akun tersimpan sebagai hash bcrypt dengan panjang 60 karakter.
- Siswa tidak dapat membuka dashboard admin.
- Petugas tidak dapat membuka dashboard siswa.
- Pengguna tanpa login diarahkan ke login.
- Logout menghapus session dan akses dashboard.
- Semua file PHP lolos pemeriksaan sintaks.
- File `setup-admin.php` dinonaktifkan setelah admin pertama berhasil dibuat.

## Akun pengujian

Akun pengujian dibuat dengan password yang di-hash dan boleh digunakan untuk validasi Tahap 4. Akun pengujian sebaiknya dihapus atau diganti sebelum dipindahkan ke lingkungan UKK produksi.

| Role | Identifier |
|---|---|
| Admin | username `admin_uji` |
| Petugas | username `petugas_uji` |
| Siswa | NIS `9999999999` |
| Siswa registrasi | NIS `8888888888` |
