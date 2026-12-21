-- ============================================
-- Database Schema: SMA Waha Landing Page CMS
-- Created: 2026-05-06
-- ============================================

CREATE DATABASE IF NOT EXISTS `db_sma_waha` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_sma_waha`;

-- ============================================
-- 1. ADMINS
-- ============================================
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `admins` (`username`, `password`, `name`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');
-- Password: password (will be changed via setup)

-- ============================================
-- 2. SETTINGS (key-value)
-- ============================================
CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT,
  `setting_group` VARCHAR(50) DEFAULT 'general',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('school_name', 'SMA Negeri 1 Nusantara', 'general'),
('school_short_name', 'SMA Nusantara', 'general'),
('tagline', 'Membentuk generasi unggul, berkarakter, dan siap menghadapi tantangan masa depan dengan pendidikan berkualitas.', 'general'),
('footer_text', '© 2025 SMA Negeri 1 Nusantara. All rights reserved.', 'general'),
('footer_description', 'Mencetak generasi unggul sejak 1994.', 'general'),
('cta_button_text', 'Daftar Sekarang', 'general'),
('cta_button_url', '', 'general'),
('hero_welcome_prefix', 'Selamat Datang di', 'hero'),
('hero_banner_text', 'Pendaftaran Tahun Ajaran 2025/2026 Dibuka!', 'hero'),
('hero_illustration_title', 'Raih Mimpimu', 'hero'),
('hero_illustration_subtitle', 'Bersama Kami', 'hero'),
('cta_banner_text', 'Kuota Terbatas!', 'cta'),
('cta_title', 'Siap Bergabung dengan <span class="text-yellow-400">Keluarga Besar</span> Kami?', 'cta'),
('cta_description', 'Daftarkan diri Anda sekarang dan jadilah bagian dari generasi penerus bangsa yang unggul dan berkarakter.', 'cta'),
('about_badge', 'TENTANG KAMI', 'about'),
('about_title', 'Lebih dari <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal to-sky">30 Tahun</span> Mencetak Generasi Terbaik', 'about'),
('about_description', 'Sejak berdiri pada tahun 1994, SMA Negeri 1 Nusantara telah menjadi pusat keunggulan pendidikan yang mengintegrasikan kurikulum modern, teknologi mutakhir, dan nilai-nilai karakter bangsa.', 'about'),
('program_badge', 'PROGRAM UNGGULAN', 'sections'),
('program_title', 'Program yang <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal to-sky">Membentuk Masa Depan</span>', 'sections'),
('testimonial_badge', 'TESTIMONI', 'sections'),
('testimonial_title', 'Kata Mereka', 'sections'),
('gallery_badge', 'GALERI', 'sections'),
('gallery_title', 'Momen <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal to-sky">Berharga</span>', 'sections'),
('news_badge', 'Berita & Info', 'sections'),
('news_title', 'Informasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-royal to-sky">Terbaru & Kegiatan</span> Sekolah', 'sections'),
('news_subtitle', 'Ikuti terus perkembangan, prestasi, dan agenda kegiatan seru di sekolah kami.', 'sections'),
('contact_badge', 'KONTAK', 'contact'),
('contact_title', 'Hubungi Kami', 'contact'),
('contact_subtitle', 'Punya pertanyaan atau butuh bantuan? Jangan ragu untuk menghubungi tim kami.', 'contact'),
('contact_address', 'Jl. Pendidikan No. 1, Kota Nusantara', 'contact'),
('contact_phone', '(021) 1234-5678', 'contact'),
('contact_email', 'info@smanusantara.sch.id', 'contact'),
('contact_whatsapp', '0812-3456-7890', 'contact'),
('wa_button_text', 'Hubungi Kami', 'general'),
('google_maps_embed', '', 'contact');

-- ============================================
-- 3. STATS
-- ============================================
CREATE TABLE IF NOT EXISTS `stats` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `stat_key` VARCHAR(50) NOT NULL UNIQUE,
  `stat_value` INT NOT NULL DEFAULT 0,
  `stat_label` VARCHAR(100) NOT NULL,
  `sort_order` INT DEFAULT 0,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `stats` (`stat_key`, `stat_value`, `stat_label`, `sort_order`) VALUES
('students', 1200, 'Siswa Aktif', 1),
('teachers', 85, 'Tenaga Pengajar', 2),
('achievements', 150, 'Prestasi', 3);

-- ============================================
-- 4. MARQUEE ITEMS
-- ============================================
CREATE TABLE IF NOT EXISTS `marquee_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `icon` VARCHAR(50) NOT NULL DEFAULT 'award',
  `icon_color` VARCHAR(30) DEFAULT 'text-amber-500',
  `text` VARCHAR(200) NOT NULL,
  `sort_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `marquee_items` (`icon`, `icon_color`, `text`, `sort_order`) VALUES
('award', 'text-amber-500', 'Akreditasi A', 1),
('globe', 'text-sky', 'Sekolah Adiwiyata', 2),
('star', 'text-amber-500', 'Juara OSN Nasional', 3),
('heart', 'text-red-400', 'Sekolah Ramah Anak', 4),
('laptop', 'text-sky', 'Smart School', 5),
('trophy', 'text-amber-500', 'Top 10 SMA Terbaik', 6);

-- ============================================
-- 5. ABOUT FEATURES (left side)
-- ============================================
CREATE TABLE IF NOT EXISTS `about_features` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `icon` VARCHAR(50) NOT NULL,
  `icon_style` VARCHAR(20) DEFAULT 'gold',
  `title` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `sort_order` INT DEFAULT 0,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `about_features` (`icon`, `icon_style`, `title`, `description`, `sort_order`) VALUES
('target', 'gold', 'Visi Unggul', 'Menjadi sekolah bertaraf internasional', 1),
('sparkles', 'blue', 'Inovatif', 'Kurikulum berbasis teknologi', 2),
('heart-handshake', 'gold', 'Berkarakter', 'Pendidikan berbasis akhlak mulia', 3),
('rocket', 'blue', 'Berprestasi', 'Ratusan piala & penghargaan', 4);

-- ============================================
-- 6. ABOUT CARDS (right side)
-- ============================================
CREATE TABLE IF NOT EXISTS `about_cards` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `icon` VARCHAR(50) NOT NULL,
  `value` VARCHAR(50) NOT NULL,
  `label` VARCHAR(100) NOT NULL,
  `card_style` VARCHAR(20) DEFAULT 'blue',
  `sort_order` INT DEFAULT 0,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `about_cards` (`icon`, `value`, `label`, `card_style`, `sort_order`) VALUES
('book-open', 'A+', 'Akreditasi', 'blue', 1),
('users', '1:15', 'Rasio Guru-Siswa', 'gold', 2),
('wifi', '100%', 'Digital Learning', 'light', 3),
('map-pin', '5 Ha', 'Luas Kampus', 'blue', 4);

-- ============================================
-- 7. PROGRAMS
-- ============================================
CREATE TABLE IF NOT EXISTS `programs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category` ENUM('akademik','ekskul','fasilitas') NOT NULL,
  `icon` VARCHAR(50) DEFAULT NULL,
  `emoji` VARCHAR(10) DEFAULT NULL,
  `icon_bg` VARCHAR(30) DEFAULT 'bg-blue-50',
  `icon_color` VARCHAR(30) DEFAULT 'text-royal',
  `title` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `photo_path` VARCHAR(255) DEFAULT NULL,
  `sort_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `programs` (`category`, `icon`, `emoji`, `icon_bg`, `icon_color`, `title`, `description`, `sort_order`) VALUES
('akademik', 'flask-conical', NULL, 'bg-blue-50', 'text-royal', 'MIPA Unggulan', 'Program intensif Matematika & IPA dengan laboratorium modern dan pembinaan olimpiade.', 1),
('akademik', 'languages', NULL, 'bg-yellow-50', 'text-amber-600', 'Bilingual Class', 'Kelas dwibahasa dengan native speaker dan sertifikasi TOEFL/IELTS.', 2),
('akademik', 'code', NULL, 'bg-blue-50', 'text-royal', 'IT & Coding', 'Kurikulum pemrograman, AI, dan robotika terintegrasi dengan project-based learning.', 3),
('ekskul', NULL, '⚽', 'bg-green-50', '', 'Olahraga', 'Futsal, basket, voli, badminton, dan atletik dengan pelatih bersertifikat.', 1),
('ekskul', NULL, '🎨', 'bg-purple-50', '', 'Seni & Budaya', 'Teater, seni rupa, tari tradisional, dan paduan suara tingkat nasional.', 2),
('ekskul', NULL, '🤖', 'bg-red-50', '', 'Robotika & STEM', 'Klub robotika peraih medali emas kompetisi robotik Asia Pasifik.', 3),
('fasilitas', 'monitor', NULL, 'bg-blue-50', 'text-royal', 'Smart Classroom', 'Ruang kelas digital dengan interactive board, proyektor, dan WiFi kecepatan tinggi.', 1),
('fasilitas', 'book-open', NULL, 'bg-yellow-50', 'text-amber-600', 'Perpustakaan Digital', 'Koleksi 20,000+ buku fisik dan akses e-library internasional.', 2),
('fasilitas', 'trees', NULL, 'bg-green-50', 'text-green-600', 'Green Campus', 'Taman hijau, greenhouse, dan area belajar outdoor yang asri dan nyaman.', 3);

-- ============================================
-- 8. TESTIMONIALS
-- ============================================
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `initials` VARCHAR(5) NOT NULL,
  `photo_path` VARCHAR(255) DEFAULT NULL,
  `role` VARCHAR(100) NOT NULL,
  `message` TEXT NOT NULL,
  `rating` INT DEFAULT 5,
  `card_style` VARCHAR(20) DEFAULT 'blue',
  `sort_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `testimonials` (`name`, `initials`, `role`, `message`, `card_style`, `sort_order`) VALUES
('Sarah Amelia', 'SA', 'Alumni 2024 — UI', '"Guru-guru di sini benar-benar membantu saya meraih impian masuk UI. Bimbingan olimpiade sangat luar biasa!"', 'blue', 1),
('Rizky Hakim', 'RH', 'Alumni 2023 — ITB', '"Program robotika di sini membuka jalan saya ke jurusan Teknik Informatika. Fasilitas labnya sangat lengkap!"', 'light', 2),
('Dewi Nuraini', 'DN', 'Orang Tua Siswa', '"Anak saya berkembang pesat di sini. Lingkungan sekolah sangat positif dan mendukung."', 'gold', 3);

-- ============================================
-- 9. GALLERY ITEMS
-- ============================================
CREATE TABLE IF NOT EXISTS `gallery_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `icon` VARCHAR(50) NOT NULL,
  `title` VARCHAR(100) NOT NULL,
  `subtitle` VARCHAR(200) NOT NULL,
  `cover_photo` VARCHAR(255) DEFAULT NULL,
  `gradient_from` VARCHAR(30) DEFAULT 'from-royal',
  `gradient_to` VARCHAR(30) DEFAULT 'to-blue-600',
  `text_color` VARCHAR(30) DEFAULT 'text-white',
  `icon_color` VARCHAR(30) DEFAULT 'text-yellow-400',
  `subtitle_color` VARCHAR(30) DEFAULT 'text-blue-200',
  `sort_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 8. Gallery Photos
CREATE TABLE IF NOT EXISTS `gallery_photos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `gallery_id` INT NOT NULL,
  `photo_path` VARCHAR(255) NOT NULL,
  `caption` VARCHAR(255) DEFAULT NULL,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`gallery_id`) REFERENCES `gallery_items`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO `gallery_items` (`icon`, `title`, `subtitle`, `gradient_from`, `gradient_to`, `text_color`, `icon_color`, `subtitle_color`, `sort_order`) VALUES
('graduation-cap', 'Wisuda 2024', 'Kelulusan 100%', 'from-royal', 'to-blue-600', 'text-white', 'text-yellow-400', 'text-blue-200', 1),
('trophy', 'Olimpiade Sains', 'Medali Emas Nasional', 'from-yellow-400', 'to-amber-500', 'text-royal', 'text-royal', 'text-royal/60', 2),
('music', 'Festival Seni', 'Pentas Tahunan', 'from-sky', 'to-blue-400', 'text-white', 'text-yellow-300', 'text-blue-100', 3),
('tent', 'Camping & Outbound', 'Leadership Training', 'from-gray-800', 'to-gray-900', 'text-white', 'text-yellow-400', 'text-gray-400', 4);

-- ============================================
-- 10. CONTACT INFO
-- ============================================
CREATE TABLE IF NOT EXISTS `contact_info` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `icon` VARCHAR(50) NOT NULL,
  `icon_style` VARCHAR(20) DEFAULT 'blue',
  `label` VARCHAR(50) NOT NULL,
  `value` VARCHAR(255) NOT NULL,
  `sort_order` INT DEFAULT 0,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `contact_info` (`icon`, `icon_style`, `label`, `value`, `sort_order`) VALUES
('map-pin', 'blue', 'Alamat', 'Jl. Pendidikan No. 1, Kota Nusantara', 1),
('phone', 'gold', 'Telepon', '(021) 1234-5678', 2),
('mail', 'blue', 'Email', 'info@smanusantara.sch.id', 3);

-- ============================================
-- 11. SOCIAL LINKS
-- ============================================
CREATE TABLE IF NOT EXISTS `social_links` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `platform` VARCHAR(50) NOT NULL,
  `icon` VARCHAR(50) NOT NULL,
  `url` VARCHAR(255) DEFAULT '#',
  `sort_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `social_links` (`platform`, `icon`, `url`, `sort_order`) VALUES
('Instagram', 'instagram', '#', 1),
('Facebook', 'facebook', '#', 2),
('YouTube', 'youtube', '#', 3);

-- ============================================
-- 12. CONTACT MESSAGES
-- ============================================
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `wa` VARCHAR(50) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- 13. NEWS (Berita & Kegiatan)
-- ============================================
CREATE TABLE IF NOT EXISTS `news` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(150) NOT NULL UNIQUE,
  `title` VARCHAR(150) NOT NULL,
  `category` VARCHAR(50) NOT NULL DEFAULT 'Berita',
  `thumbnail` VARCHAR(255) DEFAULT NULL,
  `content` TEXT NOT NULL,
  `views` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- 14. NEWS PHOTOS (Galeri per Berita)
-- ============================================
CREATE TABLE IF NOT EXISTS `news_photos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `news_id` INT NOT NULL,
  `photo_path` VARCHAR(255) NOT NULL,
  `caption` VARCHAR(255) DEFAULT NULL,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`news_id`) REFERENCES `news`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;
