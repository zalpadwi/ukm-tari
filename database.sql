-- =============================================
-- UKM Tari — Database Setup
-- Jalankan script ini di MySQL/phpMyAdmin
-- =============================================

CREATE DATABASE IF NOT EXISTS ukm_tari CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ukm_tari;

CREATE TABLE IF NOT EXISTS users (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    username       VARCHAR(50)  NOT NULL UNIQUE,
    email          VARCHAR(100) NOT NULL UNIQUE,
    password       VARCHAR(255) NOT NULL,
    role           ENUM('admin', 'mahasiswa') NOT NULL DEFAULT 'mahasiswa',
    jurusan        VARCHAR(100) DEFAULT NULL,
    fakultas       VARCHAR(100) DEFAULT NULL,
    alamat         TEXT         DEFAULT NULL,
    jenis_kelamin  ENUM('Laki-laki', 'Perempuan') DEFAULT NULL,
    status         ENUM('pending', 'diterima', 'ditolak') DEFAULT 'pending',
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Akun admin default
-- Password: admin123 (ganti setelah setup!)
INSERT INTO users (username, email, password, role, status)
VALUES (
    'admin',
    'admin@ukm-tari.ac.id',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    'admin',
    'diterima'
) ON DUPLICATE KEY UPDATE id = id;

-- Untuk mengganti password admin, jalankan:
-- UPDATE users SET password = PASSWORD_HASH_BARU WHERE username = 'admin';
-- Generate hash PHP: echo password_hash('password_baru', PASSWORD_BCRYPT);
