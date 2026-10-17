-- Pilih database cafeku di phpMyAdmin, lalu jalankan file ini.
CREATE TABLE IF NOT EXISTS meja (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomor_meja VARCHAR(20) NOT NULL UNIQUE,
    kapasitas TINYINT UNSIGNED NOT NULL,
    area ENUM('Indoor', 'VIP') NOT NULL DEFAULT 'Indoor',
    status ENUM('Tersedia', 'Digunakan', 'Perawatan') NOT NULL DEFAULT 'Tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_kapasitas_meja CHECK (kapasitas IN (2, 4, 8))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

