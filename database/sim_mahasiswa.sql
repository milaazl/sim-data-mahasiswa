-- ============================================================================
-- SIAKAD Mini — Sistem Informasi Data Mahasiswa
-- Export database MySQL/MariaDB
--
-- Cara impor:
--   1. Buka phpMyAdmin, pilih tab Import, lalu pilih file ini.
--   2. Atau melalui terminal:
--      mysql -u root -p < database/sim_mahasiswa.sql
--
-- Akun demo:
--   Username : admin
--   Password : Admin123!
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

CREATE DATABASE IF NOT EXISTS `sim_mahasiswa`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `sim_mahasiswa`;

DROP TABLE IF EXISTS `students`;
DROP TABLE IF EXISTS `users`;

-- ----------------------------------------------------------------------------
-- Tabel pengguna untuk otentikasi
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `role` VARCHAR(20) NOT NULL DEFAULT 'admin',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `last_login_at` DATETIME NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel data mahasiswa
-- ----------------------------------------------------------------------------
CREATE TABLE `students` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nim` VARCHAR(20) NOT NULL,
    `nama` VARCHAR(100) NOT NULL,
    `jenis_kelamin` ENUM('L', 'P') NOT NULL,
    `tanggal_lahir` DATE NOT NULL,
    `program_studi` ENUM('TI', 'SI', 'MI', 'TK', 'AK') NOT NULL,
    `email` VARCHAR(120) NOT NULL,
    `no_hp` VARCHAR(25) NOT NULL,
    `alamat` VARCHAR(255) NOT NULL,
    `status` ENUM('aktif', 'cuti', 'lulus', 'nonaktif') NOT NULL DEFAULT 'aktif',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_students_nim` (`nim`),
    UNIQUE KEY `uq_students_email` (`email`),
    KEY `idx_students_nama` (`nama`),
    KEY `idx_students_program` (`program_studi`),
    KEY `idx_students_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Akun administrator
-- Password asli: Admin123!
-- Hash dibuat dengan password_hash('Admin123!', PASSWORD_DEFAULT)
-- ----------------------------------------------------------------------------
INSERT INTO `users`
    (`id`, `username`, `password_hash`, `full_name`, `role`, `is_active`, `created_at`)
VALUES
    (1, 'admin', '$2y$10$BbqKY7QkAiVxdtDyLnfIOeaI8lcaceNZD02OOjJxFYzI7kDjQcpLa', 'Administrator SIAKAD', 'admin', 1, '2026-08-01 09:00:00');

-- ----------------------------------------------------------------------------
-- Data contoh mahasiswa
-- ----------------------------------------------------------------------------
INSERT INTO `students`
    (`nim`, `nama`, `jenis_kelamin`, `tanggal_lahir`, `program_studi`, `email`, `no_hp`, `alamat`, `status`, `created_at`, `updated_at`)
VALUES
    ('20231001', 'Andi Pratama', 'L', '2005-04-12', 'TI', 'andi.pratama@student.ac.id', '081234567801', 'Jl. Merdeka No. 12, Bandung', 'aktif', '2026-09-02 09:15:00', '2026-09-02 09:15:00'),
    ('20231002', 'Siti Nurhaliza', 'P', '2005-08-21', 'SI', 'siti.nurhaliza@student.ac.id', '081234567802', 'Jl. Cendana No. 8, Jakarta Selatan', 'aktif', '2026-09-05 10:40:00', '2026-09-05 10:40:00'),
    ('20231003', 'Budi Santoso', 'L', '2004-01-15', 'MI', 'budi.santoso@student.ac.id', '081234567803', 'Jl. Diponegoro No. 45, Semarang', 'aktif', '2026-09-10 13:20:00', '2026-09-10 13:20:00'),
    ('20231004', 'Dewi Lestari', 'P', '2005-11-03', 'TK', 'dewi.lestari@student.ac.id', '081234567804', 'Jl. Melati No. 21, Yogyakarta', 'cuti', '2026-09-14 08:30:00', '2026-09-14 08:30:00'),
    ('20231005', 'Rizky Ramadhan', 'L', '2004-06-30', 'AK', 'rizky.ramadhan@student.ac.id', '081234567805', 'Jl. Ahmad Yani No. 7, Surabaya', 'aktif', '2026-09-18 14:05:00', '2026-09-18 14:05:00'),
    ('20201006', 'Putri Amelia', 'P', '2002-02-14', 'TI', 'putri.amelia@student.ac.id', '081234567806', 'Jl. Gatot Subroto No. 33, Jakarta Pusat', 'lulus', '2026-09-22 11:10:00', '2026-09-22 11:10:00'),
    ('20221007', 'Fajar Nugroho', 'L', '2004-09-09', 'SI', 'fajar.nugroho@student.ac.id', '081234567807', 'Jl. Sudirman No. 18, Bekasi', 'nonaktif', '2026-09-27 16:25:00', '2026-09-27 16:25:00'),
    ('20231008', 'Intan Permata', 'P', '2005-12-01', 'MI', 'intan.permata@student.ac.id', '081234567808', 'Jl. Pahlawan No. 5, Malang', 'aktif', '2026-10-01 09:45:00', '2026-10-01 09:45:00'),
    ('20231009', 'Agus Setiawan', 'L', '2005-05-17', 'TK', 'agus.setiawan@student.ac.id', '081234567809', 'Jl. Kartini No. 27, Solo', 'aktif', '2026-10-08 10:55:00', '2026-10-08 10:55:00'),
    ('20231010', 'Maya Sari', 'P', '2005-07-25', 'AK', 'maya.sari@student.ac.id', '081234567810', 'Jl. Gajah Mada No. 14, Denpasar', 'cuti', '2026-10-13 13:35:00', '2026-10-13 13:35:00'),
    ('20231011', 'Dimas Saputra', 'L', '2005-03-08', 'TI', 'dimas.saputra@student.ac.id', '081234567811', 'Jl. Pemuda No. 99, Medan', 'aktif', '2026-10-19 15:20:00', '2026-10-19 15:20:00');

SET FOREIGN_KEY_CHECKS = 1;
