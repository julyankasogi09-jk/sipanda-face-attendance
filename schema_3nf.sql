-- ============================================================================
-- SKEMA DATABASE TERNORMALISASI (1NF - 3NF)
-- Sistem Absensi Siswa Berbasis Scan Wajah (Webcam + InsightFace)
-- Instansi: SMK Negeri 1 Trimurjo, Lampung Tengah
-- ============================================================================

CREATE DATABASE IF NOT EXISTS smkn1_trimurjo_absensi
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE smkn1_trimurjo_absensi;

-- 1. Tabel roles (Master Peran Pengguna)
CREATE TABLE roles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_role VARCHAR(30) NOT NULL UNIQUE, -- 'admin', 'wali_kelas'
    deskripsi VARCHAR(100) NULL
) ENGINE=InnoDB;

-- 2. Tabel users (Akun Autentikasi Admin & Wali Kelas)
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id BIGINT UNSIGNED NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 3. Tabel kelas (Master Kelas — tanpa tabel jurusan terpisah)
CREATE TABLE kelas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(50) NOT NULL UNIQUE, -- contoh: 'X TKJ 1', 'XI AKL 2'
    tingkat ENUM('X', 'XI', 'XII') NOT NULL,
    wali_kelas_id BIGINT UNSIGNED NULL,
    keterangan VARCHAR(150) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_kelas_wali FOREIGN KEY (wali_kelas_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. Tabel siswa (Biodata Siswa SMK Negeri 1 Trimurjo)
CREATE TABLE siswa (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kelas_id BIGINT UNSIGNED NOT NULL,
    nisn VARCHAR(20) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    no_hp_ortu VARCHAR(20) NULL,
    alamat TEXT NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_siswa_kelas FOREIGN KEY (kelas_id) REFERENCES kelas(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 5. Tabel face_profiles (Menyimpan Vektor Embedding Wajah InsightFace 512-dim)
CREATE TABLE face_profiles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED NOT NULL,
    embedding LONGTEXT NOT NULL, -- JSON array 512 float dari InsightFace
    foto_referensi VARCHAR(255) NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_face_siswa FOREIGN KEY (siswa_id) REFERENCES siswa(id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Tabel status_kehadiran (Referensi Status Kehadiran)
CREATE TABLE status_kehadiran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_status CHAR(1) NOT NULL UNIQUE, -- 'H', 'I', 'S', 'A'
    nama_status VARCHAR(30) NOT NULL UNIQUE -- 'Hadir', 'Izin', 'Sakit', 'Tidak Hadir'
) ENGINE=InnoDB;

-- 7. Tabel jam_absensi (Konfigurasi Rentang Jam Masuk & Jam Pulang)
CREATE TABLE jam_absensi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_pengaturan VARCHAR(50) NOT NULL UNIQUE, -- contoh: 'Jadwal Reguler'
    jam_masuk_mulai TIME NOT NULL,
    jam_masuk_selesai TIME NOT NULL,
    jam_pulang_mulai TIME NOT NULL,
    jam_pulang_selesai TIME NOT NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 8. Tabel absensi (Transaksi Kehadiran Harian Siswa)
CREATE TABLE absensi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED NOT NULL,
    status_id BIGINT UNSIGNED NOT NULL,
    tanggal DATE NOT NULL,
    jam_masuk TIME NULL,
    jam_pulang TIME NULL,
    confidence_score DECIMAL(5,4) NULL, -- Skor kemiripan InsightFace (0.0000 - 1.0000)
    keterangan VARCHAR(255) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_absensi_siswa_tanggal UNIQUE (siswa_id, tanggal),
    CONSTRAINT fk_absensi_siswa FOREIGN KEY (siswa_id) REFERENCES siswa(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_absensi_status FOREIGN KEY (status_id) REFERENCES status_kehadiran(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 9. Tabel pengajuan_izin (Pencatatan & Verifikasi Izin / Sakit Siswa)
CREATE TABLE pengajuan_izin (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id BIGINT UNSIGNED NOT NULL,
    status_id BIGINT UNSIGNED NOT NULL, -- khusus 'I' (Izin) atau 'S' (Sakit)
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    alasan TEXT NOT NULL,
    lampiran_surat VARCHAR(255) NULL,
    status_persetujuan ENUM('pending', 'disetujui', 'ditolak') NOT NULL DEFAULT 'pending',
    diverifikasi_oleh BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_izin_siswa FOREIGN KEY (siswa_id) REFERENCES siswa(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_izin_status FOREIGN KEY (status_id) REFERENCES status_kehadiran(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_izin_verifikator FOREIGN KEY (diverifikasi_oleh) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================================
-- DATA AWAL (SEEDER REFERENSI)
-- ============================================================================
INSERT INTO roles (nama_role, deskripsi) VALUES
('admin', 'Administrator / Tata Usaha Sekolah'),
('wali_kelas', 'Guru Wali Kelas');

INSERT INTO status_kehadiran (kode_status, nama_status) VALUES
('H', 'Hadir'),
('I', 'Izin'),
('S', 'Sakit'),
('A', 'Tidak Hadir');

INSERT INTO jam_absensi (nama_pengaturan, jam_masuk_mulai, jam_masuk_selesai, jam_pulang_mulai, jam_pulang_selesai, is_active) VALUES
('Jadwal Reguler', '06:00:00', '08:00:00', '13:00:00', '16:30:00', TRUE);
