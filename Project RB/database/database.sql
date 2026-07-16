-- ============================================================
-- Database: readify_review_db
-- Jalankan file ini di phpMyAdmin atau MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS readify_review_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE readify_review_db;

-- --------------------------
-- Tabel: users
-- --------------------------
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- --------------------------
-- Tabel: books
-- --------------------------
CREATE TABLE IF NOT EXISTS books (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(255) NOT NULL,
    author      VARCHAR(150) NOT NULL,
    category    VARCHAR(100) NOT NULL,
    description TEXT,
    cover_url   VARCHAR(500) DEFAULT NULL,
    cover_image VARCHAR(255) DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_book_title_author (title, author),
    INDEX idx_category (category),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- --------------------------
-- Tabel: reviews
-- --------------------------
CREATE TABLE IF NOT EXISTS reviews (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    book_id    INT NOT NULL,
    review     TEXT NOT NULL,
    rating     TINYINT(1) NOT NULL CHECK (rating BETWEEN 1 AND 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)  ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id)  ON DELETE CASCADE,
    UNIQUE KEY unique_review (user_id, book_id),
    INDEX idx_book_id (book_id)
) ENGINE=InnoDB;

-- --------------------------
-- Tabel: wishlist
-- --------------------------
CREATE TABLE IF NOT EXISTS wishlist (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    book_id    INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_wishlist (user_id, book_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB;

-- ============================================================
-- Seed Data: Admin Default
-- ⚠️  PENTING: Buat akun admin dengan cara:
--    1. Buka browser: http://localhost/Project%20RB/setup_admin.php
--    2. File tersebut akan membuat akun admin & generate password hash.
--    3. HAPUS setup_admin.php setelah admin berhasil dibuat!
-- ============================================================

-- ============================================================
-- Seed Data – Buku contoh (INSERT IGNORE agar tidak duplikat)
-- ============================================================
INSERT IGNORE INTO books (title, author, category, description, cover_url) VALUES
('Atomic Habits', 'James Clear', 'Self-Help',
 'Panduan praktis membangun kebiasaan kecil yang berdampak besar pada kehidupan Anda. Buku ini mengungkap cara sistem kecil menghasilkan perubahan luar biasa.',
 'https://covers.openlibrary.org/b/id/10527843-L.jpg'),

('Laskar Pelangi', 'Andrea Hirata', 'Novel',
 'Kisah inspiratif anak-anak Belitung yang berjuang untuk mendapatkan pendidikan terbaik di tengah keterbatasan.',
 'https://covers.openlibrary.org/b/id/8739161-L.jpg'),

('The Psychology of Money', 'Morgan Housel', 'Finance',
 'Cara berpikir yang sehat tentang uang, kekayaan, dan kebahagiaan. 19 pelajaran tentang cara orang berpikir tentang uang.',
 'https://covers.openlibrary.org/b/id/10382334-L.jpg'),

('Bumi', 'Tere Liye', 'Fiksi Sains',
 'Petualangan Raib yang menemukan kemampuan luar biasa dalam dirinya — kemampuan menghilang yang membawanya ke dunia paralel.',
 'https://covers.openlibrary.org/b/id/8091016-L.jpg'),

('Rich Dad Poor Dad', 'Robert Kiyosaki', 'Finance',
 'Pelajaran tentang uang yang tidak diajarkan di sekolah. Perbedaan cara pandang orang kaya dan orang miskin tentang keuangan.',
 'https://covers.openlibrary.org/b/id/8781327-L.jpg'),

('Filosofi Teras', 'Henry Manampiring', 'Filsafat',
 'Filsafat Stoa yang relevan untuk menghadapi masalah hidup modern. Panduan praktis hidup lebih tenang dan bahagia.',
 'https://covers.openlibrary.org/b/id/9255566-L.jpg'),

('The Alchemist', 'Paulo Coelho', 'Novel',
 'Novel inspiratif tentang seorang gembala muda yang mengikuti mimpinya mencari harta karun. Perjalanan menemukan diri sendiri.',
 'https://covers.openlibrary.org/b/id/8479868-L.jpg'),

('Clean Code', 'Robert C. Martin', 'Teknologi',
 'Panduan menulis kode yang bersih, mudah dibaca, dan mudah dirawat. Wajib baca bagi setiap programmer.',
 'https://covers.openlibrary.org/b/id/8033151-L.jpg');
