-- ============================================================
-- Sistem Keamanan File AES-128-CTR
-- PT Adhikari Eka Nusantara
-- ============================================================

CREATE DATABASE IF NOT EXISTS aes128_security
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE aes128_security;

-- ------------------------------------------------------------
-- Tabel Users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('Admin', 'Peneliti') NOT NULL DEFAULT 'Peneliti',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel Files
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS files (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_file   VARCHAR(255) NOT NULL,
    nama_asli   VARCHAR(255) NOT NULL,
    ukuran      BIGINT UNSIGNED NOT NULL DEFAULT 0,
    tipe_file   VARCHAR(100) NOT NULL,
    lokasi_file VARCHAR(500) NOT NULL,
    status      ENUM('uploaded', 'encrypted', 'decrypted') NOT NULL DEFAULT 'uploaded',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel Encryption Logs
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS encryption_logs (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    file_id          INT UNSIGNED NOT NULL,
    user_id          INT UNSIGNED NOT NULL,
    aes_key          VARCHAR(64)  NOT NULL,
    iv               VARCHAR(64)  NOT NULL,
    encrypted_path   VARCHAR(500) DEFAULT NULL,
    original_size    BIGINT UNSIGNED DEFAULT 0,
    encrypted_size   BIGINT UNSIGNED DEFAULT 0,
    encryption_time  DECIMAL(10,4) DEFAULT NULL,
    decryption_time  DECIMAL(10,4) DEFAULT NULL,
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (file_id) REFERENCES files(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel Activity Logs
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS activity_logs (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    aktivitas   ENUM('Upload File', 'Enkripsi File', 'Dekripsi File', 'Download File', 'Manajemen User') NOT NULL,
    keterangan  TEXT,
    ip_address  VARCHAR(45) DEFAULT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Tabel Pengujian (Testing Module)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pengujian_logs (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id          INT UNSIGNED NOT NULL,
    nama_file        VARCHAR(255) NOT NULL,
    ukuran           BIGINT UNSIGNED NOT NULL DEFAULT 0,
    encryption_time  DECIMAL(10,4) NOT NULL DEFAULT 0,
    decryption_time  DECIMAL(10,4) NOT NULL DEFAULT 0,
    status           ENUM('Berhasil', 'Gagal') NOT NULL DEFAULT 'Berhasil',
    created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Akun Default (password di-set oleh install.php → admin123 / peneliti123)
-- ------------------------------------------------------------
INSERT INTO users (nama, username, password, role) VALUES
('Administrator Sistem', 'admin',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin'),
('Peneliti Skripsi',     'peneliti', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Peneliti');
