-- Database Pengaduan Sarana Sekolah
-- PHP Native + MySQL + Laragon

CREATE DATABASE IF NOT EXISTS db_pengaduan_sekolah
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_pengaduan_sekolah;

CREATE TABLE IF NOT EXISTS admin (
    id_petugas INT NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    telepon VARCHAR(20) NULL,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    hak ENUM('admin', 'petugas') NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_petugas),
    UNIQUE KEY uq_admin_username (username)
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS siswa (
    nis VARCHAR(10) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    telepon VARCHAR(20) NULL,
    tgl_lahir DATE NULL,
    kelas VARCHAR(10) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (nis)
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS kategori (
    id_kategori INT NOT NULL AUTO_INCREMENT,
    ket_kategori VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_kategori),
    UNIQUE KEY uq_kategori_nama (ket_kategori)
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS input_aspirasi (
    id_pelaporan INT NOT NULL AUTO_INCREMENT,
    nis VARCHAR(10) NOT NULL,
    id_kategori INT NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    ket TEXT NOT NULL,
    tanggal_pengaduan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_pelaporan),
    KEY idx_input_nis (nis),
    KEY idx_input_kategori (id_kategori),
    KEY idx_input_tanggal (tanggal_pengaduan),
    CONSTRAINT fk_input_siswa
        FOREIGN KEY (nis) REFERENCES siswa (nis)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_input_kategori
        FOREIGN KEY (id_kategori) REFERENCES kategori (id_kategori)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS aspirasi (
    id_aspirasi INT NOT NULL AUTO_INCREMENT,
    id_pelaporan INT NOT NULL,
    id_petugas INT NULL,
    status ENUM('Menunggu', 'Proses', 'Selesai') NOT NULL DEFAULT 'Menunggu',
    feedback TEXT NULL,
    tanggal_update DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_aspirasi),
    UNIQUE KEY uq_aspirasi_pelaporan (id_pelaporan),
    KEY idx_aspirasi_status (status),
    KEY idx_aspirasi_petugas (id_petugas),
    CONSTRAINT fk_aspirasi_pelaporan
        FOREIGN KEY (id_pelaporan) REFERENCES input_aspirasi (id_pelaporan)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_aspirasi_petugas
        FOREIGN KEY (id_petugas) REFERENCES admin (id_petugas)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pesan (
    id_pesan INT NOT NULL AUTO_INCREMENT,
    id_pelaporan INT NOT NULL,
    tipe_pengirim ENUM('siswa', 'admin', 'petugas') NOT NULL,
    id_siswa VARCHAR(10) NULL,
    id_admin INT NULL,
    isi_pesan TEXT NOT NULL,
    waktu_kirim DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status_baca TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (id_pesan),
    KEY idx_pesan_pelaporan (id_pelaporan),
    KEY idx_pesan_waktu (waktu_kirim),
    KEY idx_pesan_status_baca (status_baca),
    KEY idx_pesan_siswa (id_siswa),
    KEY idx_pesan_admin (id_admin),
    CONSTRAINT fk_pesan_pelaporan
        FOREIGN KEY (id_pelaporan) REFERENCES input_aspirasi (id_pelaporan)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_pesan_siswa
        FOREIGN KEY (id_siswa) REFERENCES siswa (nis)
        ON UPDATE CASCADE
        ON DELETE SET NULL,
    CONSTRAINT fk_pesan_admin
        FOREIGN KEY (id_admin) REFERENCES admin (id_petugas)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

INSERT IGNORE INTO kategori (ket_kategori) VALUES
    ('Ruang Kelas'),
    ('Meja dan Kursi'),
    ('Papan Tulis'),
    ('Lampu dan Listrik'),
    ('Kipas Angin'),
    ('Toilet'),
    ('Perpustakaan'),
    ('Laboratorium'),
    ('Komputer'),
    ('Fasilitas Lainnya');
