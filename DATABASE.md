# Database Pengaduan Sarana Sekolah

## Ringkasan

Database bernama `db_pengaduan_sekolah` menggunakan MySQL InnoDB, UTF-8 MB4, dan collation `utf8mb4_unicode_ci`. Password akun tidak disimpan oleh file SQL; password akan dibuat melalui `password_hash()` PHP pada tahap implementasi autentikasi.

## Tabel

| Tabel | Fungsi |
|---|---|
| `admin` | Akun administrator dan petugas dengan pembeda kolom `hak` |
| `siswa` | Akun siswa yang identitas utamanya adalah NIS |
| `kategori` | Master kategori fasilitas yang dilaporkan |
| `input_aspirasi` | Pengaduan utama yang dikirim siswa |
| `aspirasi` | Status, petugas penanganan, dan feedback satu pengaduan |
| `pesan` | Riwayat komunikasi siswa dengan admin atau petugas |

## Relasi

- `siswa.nis` ke `input_aspirasi.nis`, kardinalitas 1:N.
- `kategori.id_kategori` ke `input_aspirasi.id_kategori`, kardinalitas 1:N.
- `input_aspirasi.id_pelaporan` ke `aspirasi.id_pelaporan`, kardinalitas 1:1.
- `admin.id_petugas` ke `aspirasi.id_petugas`, kardinalitas 1:N.
- `input_aspirasi.id_pelaporan` ke `pesan.id_pelaporan`, kardinalitas 1:N.
- `siswa.nis` ke `pesan.id_siswa`, kardinalitas 1:N.
- `admin.id_petugas` ke `pesan.id_admin`, kardinalitas 1:N.

## ERD

```mermaid
erDiagram
    SISWA ||--o{ INPUT_ASPIRASI : "mengirim"
    KATEGORI ||--o{ INPUT_ASPIRASI : "mengelompokkan"
    INPUT_ASPIRASI ||--|| ASPIRASI : "memiliki proses"
    ADMIN |o--o{ ASPIRASI : "menangani"
    INPUT_ASPIRASI ||--o{ PESAN : "memiliki"
    SISWA o|--o{ PESAN : "mengirim"
    ADMIN o|--o{ PESAN : "membalas"

    SISWA {
        varchar nis PK
        varchar nama
        varchar telepon
        date tgl_lahir
        varchar kelas
        varchar password
        timestamp created_at
    }

    ADMIN {
        int id_petugas PK
        varchar nama
        varchar telepon
        varchar username UK
        varchar password
        enum hak
        timestamp created_at
    }

    KATEGORI {
        int id_kategori PK
        varchar ket_kategori UK
    }

    INPUT_ASPIRASI {
        int id_pelaporan PK
        varchar nis FK
        int id_kategori FK
        varchar lokasi
        text ket
        datetime tanggal_pengaduan
    }

    ASPIRASI {
        int id_aspirasi PK
        int id_pelaporan FK "UNIQUE"
        int id_petugas FK "NULL"
        enum status
        text feedback
        datetime tanggal_update
    }

    PESAN {
        int id_pesan PK
        int id_pelaporan FK
        enum tipe_pengirim
        varchar id_siswa FK "NULL"
        int id_admin FK "NULL"
        text isi_pesan
        datetime waktu_kirim
        tinyint status_baca
    }
```

## Kebijakan Penghapusan

- Penghapusan siswa diblokir jika masih memiliki pengaduan.
- Penghapusan kategori diblokir jika masih dipakai pengaduan.
- Penghapusan pengaduan diblokir jika masih memiliki proses atau pesan.
- Penghapusan petugas mengosongkan `aspirasi.id_petugas` agar riwayat tetap ada.
- Penghapusan akun pengirim mengosongkan identitas pada pesan karena pesan tetap tersimpan.
- Perubahan NIS atau ID referensi diperbolehkan melalui `ON UPDATE CASCADE`.

Identitas pengirim pada tabel `pesan` divalidasi oleh PHP pada tahap implementasi autentikasi:

- `tipe_pengirim = 'siswa'`: isi `id_siswa`, kosongkan `id_admin`.
- `tipe_pengirim = 'admin'` atau `'petugas'`: isi `id_admin`, kosongkan `id_siswa`.

## Primary Key

| Tabel | Primary key |
|---|---|
| `admin` | `id_petugas` |
| `siswa` | `nis` |
| `kategori` | `id_kategori` |
| `input_aspirasi` | `id_pelaporan` |
| `aspirasi` | `id_aspirasi` |
| `pesan` | `id_pesan` |

## Foreign Key

| Tabel | Foreign key | Tabel referensi |
|---|---|---|
| `input_aspirasi` | `nis` | `siswa.nis` |
| `input_aspirasi` | `id_kategori` | `kategori.id_kategori` |
| `aspirasi` | `id_pelaporan` | `input_aspirasi.id_pelaporan` |
| `aspirasi` | `id_petugas` | `admin.id_petugas` |
| `pesan` | `id_pelaporan` | `input_aspirasi.id_pelaporan` |
| `pesan` | `id_siswa` | `siswa.nis` |
| `pesan` | `id_admin` | `admin.id_petugas` |

## Query Pemeriksaan

```sql
-- Informasi database
SELECT SCHEMA_NAME, DEFAULT_CHARACTER_SET_NAME, DEFAULT_COLLATION_NAME
FROM information_schema.SCHEMATA
WHERE SCHEMA_NAME = 'db_pengaduan_sekolah';

-- Daftar tabel
SHOW TABLES FROM db_pengaduan_sekolah;

-- Jumlah tabel
SELECT COUNT(*) AS jumlah_tabel
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'db_pengaduan_sekolah'
  AND TABLE_TYPE = 'BASE TABLE';

-- Kategori awal
SELECT id_kategori, ket_kategori
FROM db_pengaduan_sekolah.kategori
ORDER BY id_kategori;

-- Daftar primary key
SELECT TABLE_NAME, COLUMN_NAME, CONSTRAINT_NAME
FROM information_schema.TABLE_CONSTRAINTS tc
JOIN information_schema.KEY_COLUMN_USAGE kcu
  USING (CONSTRAINT_SCHEMA, TABLE_NAME, CONSTRAINT_NAME)
WHERE tc.TABLE_SCHEMA = 'db_pengaduan_sekolah'
  AND tc.CONSTRAINT_TYPE = 'PRIMARY KEY'
ORDER BY TABLE_NAME;

-- Daftar foreign key
SELECT TABLE_NAME, CONSTRAINT_NAME, COLUMN_NAME,
       REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'db_pengaduan_sekolah'
  AND REFERENCED_TABLE_NAME IS NOT NULL
ORDER BY TABLE_NAME, CONSTRAINT_NAME;

-- Daftar indeks
SELECT TABLE_NAME, INDEX_NAME, COLUMN_NAME, NON_UNIQUE
FROM information_schema.STATISTICS
WHERE TABLE_SCHEMA = 'db_pengaduan_sekolah'
ORDER BY TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX;
```

## Query Laporan Bulanan

```sql
WITH RECURSIVE bulan AS (
    SELECT DATE_FORMAT(CURRENT_DATE(), '%Y-%m-01') AS periode

    UNION ALL

    SELECT DATE_SUB(periode, INTERVAL 1 MONTH)
    FROM bulan
    WHERE periode > DATE_SUB(
        DATE_FORMAT(CURRENT_DATE(), '%Y-%m-01'),
        INTERVAL 11 MONTH
    )
)
SELECT
    DATE_FORMAT(b.periode, '%Y-%m') AS Bulan,
    COUNT(i.id_pelaporan) AS 'Total Pengaduan',
    SUM(CASE WHEN a.status = 'Proses' THEN 1 ELSE 0 END) AS 'Jumlah Proses',
    SUM(CASE WHEN a.status = 'Selesai' THEN 1 ELSE 0 END) AS 'Jumlah Selesai'
FROM bulan b
LEFT JOIN db_pengaduan_sekolah.input_aspirasi i
    ON DATE_FORMAT(i.tanggal_pengaduan, '%Y-%m') =
       DATE_FORMAT(b.periode, '%Y-%m')
LEFT JOIN db_pengaduan_sekolah.aspirasi a
    ON a.id_pelaporan = i.id_pelaporan
GROUP BY b.periode
ORDER BY b.periode DESC;
```

## Hasil Pengujian

- Database `db_pengaduan_sekolah` berhasil dibuat dengan charset `utf8mb4` dan collation `utf8mb4_unicode_ci`.
- Enam tabel berhasil dibuat.
- Sepuluh kategori awal berhasil dimasukkan.
- Semua primary key dan tujuh foreign key terdaftar.
- Indeks tanggal, NIS, kategori, status, petugas, pesan, waktu, dan status baca tersedia.
- Pengujian transaksi berhasil menghubungkan siswa, pengaduan, penanganan, dan pesan.
- Data pengujian dibatalkan oleh `ROLLBACK` sehingga tidak tersisa.
- Query laporan dua belas bulan menampilkan bulan tanpa pengaduan dengan nilai nol.
- Ekspor database berhasil dibuat melalui `mysqldump` dan dapat digunakan sebagai arsip SQL.
