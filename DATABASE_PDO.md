# Dokumentasi Koneksi PDO

## File

- `config/koneksi.php`: membuat satu objek PDO yang dapat dipakai seluruh halaman melalui `require_once`.
- `config/database.local.php`: menyimpan kredensial lokal Laragon. File ini harus dipertahankan di luar repository atau diabaikan oleh Git.
- `test_koneksi.php`: pengujian sementara yang dihapus setelah validasi.

## Penggunaan

Untuk memanggil koneksi dari halaman akar:

```php
require_once __DIR__ . '/config/koneksi.php';
```

Untuk halaman dalam folder `admin`, `petugas`, atau `siswa`:

```php
require_once dirname(__DIR__) . '/config/koneksi.php';
```

Gunakan query parameter untuk data dinamis:

```php
$statement = $pdo->prepare(
    'SELECT * FROM siswa WHERE nis = :nis'
);
$statement->execute(['nis' => $nis]);
$siswa = $statement->fetch();
```

## Pengaturan PDO

Koneksi menggunakan:

- Host dan port dari konfigurasi lokal.
- DSN charset `utf8mb4`.
- `PDO::ERRMODE_EXCEPTION`.
- `PDO::FETCH_ASSOC`.
- `PDO::ATTR_EMULATE_PREPARES = false`.

Detail kesalahan SQL dicatat dengan `error_log` dan tidak ditampilkan kepada pengguna browser.

## Keamanan

`config/database.local.php` berisi username dan password lokal, sehingga tidak boleh digunakan sebagai kredensial produksi dan harus dibatasi aksesnya. Gunakan variabel lingkungan atau konfigurasi hosting yang aman saat aplikasi dipindahkan ke server lain.
