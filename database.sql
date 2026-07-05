-- ============================================================
-- Undangan Pernikahan - Database Schema
-- Import file ini melalui phpMyAdmin (XAMPP) sebelum menjalankan web.
-- ============================================================

CREATE DATABASE IF NOT EXISTS wedding_invitation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wedding_invitation;

-- ---------------------------------------------------------
-- Tabel admin
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Catatan: akun admin default (username: admin | password: admin123)
-- akan otomatis dibuat oleh aplikasi (halaman login) saat pertama kali
-- diakses jika tabel admin_users masih kosong. Ini memastikan hash
-- password dibuat oleh PHP di server Anda sendiri (lebih aman & akurat).

-- ---------------------------------------------------------
-- Tabel settings (key-value) -> semua konten dinamis
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value LONGTEXT,
    setting_type VARCHAR(20) DEFAULT 'text',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO settings (setting_key, setting_value, setting_type) VALUES
('groom_name', 'Muhammad Rizky', 'text'),
('groom_nickname', 'Rizky', 'text'),
('groom_parents', 'Putra dari Bapak Ahmad Yusuf & Ibu Siti Aminah', 'text'),
('bride_name', 'Sarah Aulia', 'text'),
('bride_nickname', 'Sarah', 'text'),
('bride_parents', 'Putri dari Bapak Hendra Wijaya & Ibu Rina Kartika', 'text'),
('groom_photo', '', 'image'),
('bride_photo', '', 'image'),
('cover_photo', '', 'image'),
('hero_greeting', 'Undangan Pernikahan', 'text'),
('opening_quote', 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan hidup dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya, dan dijadikan-Nya di antaramu rasa kasih dan sayang. Sesungguhnya pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berpikir.', 'textarea'),
('opening_quote_source', 'QS. Ar-Rum: 21', 'text'),
('love_story', 'Kami dipertemukan dalam sebuah cerita sederhana yang perlahan tumbuh menjadi kisah yang ingin kami lanjutkan seumur hidup. Dengan penuh syukur, kami mengundang Bapak/Ibu/Saudara/i untuk turut mendoakan dan merayakan hari bahagia kami.', 'textarea'),
('akad_date', '2026-09-12', 'date'),
('akad_time', '08:00 - 10:00 WIB', 'text'),
('akad_venue', 'Kediaman Mempelai Wanita', 'text'),
('akad_address', 'Jl. Melati No. 10, Pekanbaru, Riau', 'textarea'),
('resepsi_date', '2026-09-12', 'date'),
('resepsi_time', '11:00 - 14:00 WIB', 'text'),
('resepsi_venue', 'Gedung Serbaguna Anggrek', 'text'),
('resepsi_address', 'Jl. Sudirman No. 88, Pekanbaru, Riau', 'textarea'),
('maps_link', 'https://maps.google.com', 'text'),
('background_music', '', 'audio'),
('theme_primary_color', '#1f3b2c', 'color'),
('theme_gold_color', '#c8a13a', 'color'),
('theme_bg_color', '#f7f3e8', 'color'),
('theme_layout', 'modern', 'select'),
('gift_bank_name', 'Bank Central Asia (BCA)', 'text'),
('gift_account_number', '1234567890', 'text'),
('gift_account_name', 'Sarah Aulia', 'text'),
('gift_barcode', '', 'image'),
('gift_address', 'Jl. Melati No. 10, Pekanbaru, Riau 28131', 'textarea'),
('closing_message', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.', 'textarea'),
('footer_text', 'Kami yang berbahagia, Rizky & Sarah', 'text')
ON DUPLICATE KEY UPDATE setting_key = setting_key;

-- ---------------------------------------------------------
-- Migrasi untuk instalasi LAMA yang sudah pernah di-import
-- sebelum fitur "Gaya Pernikahan" (layout adat) ditambahkan.
-- Aman dijalankan berkali-kali.
-- ---------------------------------------------------------
INSERT INTO settings (setting_key, setting_value, setting_type)
VALUES ('theme_layout', 'modern', 'select')
ON DUPLICATE KEY UPDATE setting_key = setting_key;

-- ---------------------------------------------------------
-- Tabel galeri foto
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL,
    caption VARCHAR(255) DEFAULT '',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel ucapan & konfirmasi kehadiran (RSVP)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS rsvp (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    attendance ENUM('Hadir','Tidak Hadir','Ragu-ragu') NOT NULL DEFAULT 'Hadir',
    guest_count INT DEFAULT 1,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
