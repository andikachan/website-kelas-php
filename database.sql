-- =====================================================
-- Website Resmi Kelas - Database Schema
-- Import file ini via phpMyAdmin di cPanel
-- =====================================================

SET FOREIGN_KEY_CHECKS=0;
SET NAMES utf8mb4;

-- =====================================
-- Table: admin_users
-- =====================================
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `role` ENUM('superadmin','admin') NOT NULL DEFAULT 'admin',
  `photo` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `failed_attempts` INT NOT NULL DEFAULT 0,
  `locked_until` DATETIME DEFAULT NULL,
  `last_login` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin (username: admin / password: admin123) dibuat OTOMATIS oleh
-- aplikasi saat pertama kali diakses (lihat includes/db.php -> bootstrapAdmin()).
-- Ini dilakukan agar hash password dibuat oleh PHP versi server Anda sendiri,
-- bukan hash statis yang bisa berbeda antar versi PHP/OpenSSL.

-- =====================================
-- Table: settings (Pengaturan Website - single row key/value)
-- =====================================
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`setting_key`,`setting_value`) VALUES
('nama_website', 'Website Resmi Kelas'),
('nama_kelas', 'XI TJKT 3'),
('tahun_ajaran', '2025/2026'),
('logo', ''),
('favicon', ''),
('meta_title', 'Website Resmi Kelas XI TJKT 3'),
('meta_description', 'Website resmi Kelas XI TJKT 3 - informasi siswa, struktur organisasi, galeri, dan kegiatan kelas.'),
('meta_keyword', 'kelas, sekolah, siswa, XI TJKT 3'),
('og_image', ''),
('twitter_card', 'summary_large_image'),
('google_analytics', ''),
('gsc_verification', ''),
('facebook_pixel', ''),
('footer_text', 'Dibuat dengan bangga oleh Kelas'),
('copyright', '© 2026 Website Resmi Kelas. All rights reserved.'),
('hero_title', 'Selamat Datang di Website Resmi Kelas'),
('hero_subtitle', 'Kebersamaan, Prestasi, dan Kekeluargaan'),
('hero_photo', ''),
('sambutan_ketua', 'Selamat datang di website resmi kelas kami. Semoga website ini dapat menjadi wadah informasi dan dokumentasi perjalanan kelas kami.'),
('visi', 'Menjadi kelas yang unggul dalam prestasi dan berakhlak mulia.'),
('misi', 'Membangun kebersamaan, meningkatkan prestasi akademik, dan menjaga kekeluargaan antar anggota kelas.'),
('motto', 'Bersama Kita Bisa'),
('profil_kelas', 'Kelas ini merupakan salah satu kelas unggulan yang terdiri dari siswa-siswi berprestasi.'),
('guru_wali', 'Nama Guru Wali Kelas, S.Pd.'),
('alamat', 'Jl. Pendidikan No. 1, Kota, Provinsi'),
('no_hp', '081234567890'),
('email', 'kelas@sekolah.sch.id'),
('instagram', 'https://instagram.com/kelaskita'),
('tiktok', 'https://tiktok.com/@kelaskita'),
('maps_embed', '');

-- =====================================
-- Table: siswa
-- =====================================
CREATE TABLE IF NOT EXISTS `siswa` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nis` VARCHAR(30) NOT NULL UNIQUE,
  `nama` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(180) NOT NULL UNIQUE,
  `foto` VARCHAR(255) DEFAULT NULL,
  `jenis_kelamin` ENUM('Laki-laki','Perempuan') NOT NULL,
  `tempat_lahir` VARCHAR(100) DEFAULT NULL,
  `tanggal_lahir` DATE DEFAULT NULL,
  `alamat` TEXT,
  `no_hp` VARCHAR(30) DEFAULT NULL,
  `hobi` VARCHAR(255) DEFAULT NULL,
  `cita_cita` VARCHAR(255) DEFAULT NULL,
  `motto` VARCHAR(255) DEFAULT NULL,
  `instagram` VARCHAR(150) DEFAULT NULL,
  `tiktok` VARCHAR(150) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================
-- Table: struktur (Struktur Kelas)
-- =====================================
CREATE TABLE IF NOT EXISTS `struktur` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(150) NOT NULL,
  `jabatan` VARCHAR(100) NOT NULL,
  `foto` VARCHAR(255) DEFAULT NULL,
  `deskripsi` TEXT,
  `urutan` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================
-- Table: album
-- =====================================
CREATE TABLE IF NOT EXISTS `album` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(180) NOT NULL,
  `slug` VARCHAR(200) NOT NULL UNIQUE,
  `thumbnail` VARCHAR(255) DEFAULT NULL,
  `kategori` VARCHAR(100) DEFAULT NULL,
  `deskripsi` TEXT,
  `tanggal` DATE DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================
-- Table: album_photos
-- =====================================
CREATE TABLE IF NOT EXISTS `album_photos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `album_id` INT UNSIGNED NOT NULL,
  `file` VARCHAR(255) NOT NULL,
  `urutan` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_album` (`album_id`),
  CONSTRAINT `fk_album_photos` FOREIGN KEY (`album_id`) REFERENCES `album`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================
-- Table: kontak_pesan (Pesan Masuk)
-- =====================================
CREATE TABLE IF NOT EXISTS `kontak_pesan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `subjek` VARCHAR(200) DEFAULT NULL,
  `pesan` TEXT NOT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================
-- Table: statistik (Beranda - highlight statistik)
-- =====================================
CREATE TABLE IF NOT EXISTS `statistik` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `label` VARCHAR(100) NOT NULL,
  `nilai` VARCHAR(50) NOT NULL,
  `icon` VARCHAR(50) DEFAULT 'fa-star',
  `urutan` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `statistik` (`label`,`nilai`,`icon`,`urutan`) VALUES
('Jumlah Siswa', '36', 'fa-user-graduate', 1),
('Prestasi', '15', 'fa-trophy', 2),
('Kegiatan', '24', 'fa-calendar-check', 3),
('Album Foto', '40', 'fa-images', 4);

-- =====================================
-- Table: highlight_siswa (Siswa unggulan di beranda)
-- =====================================
CREATE TABLE IF NOT EXISTS `highlight_siswa` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `siswa_id` INT UNSIGNED NOT NULL,
  `keterangan` VARCHAR(255) DEFAULT NULL,
  `urutan` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_highlight_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================
-- Table: activity_log
-- =====================================
CREATE TABLE IF NOT EXISTS `activity_log` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` INT UNSIGNED DEFAULT NULL,
  `username` VARCHAR(50) DEFAULT NULL,
  `action` VARCHAR(255) NOT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================
-- Table: login_attempts (rate limiting / brute force)
-- =====================================
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` VARCHAR(45) NOT NULL,
  `username` VARCHAR(50) DEFAULT NULL,
  `attempted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_ip` (`ip_address`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS=1;
