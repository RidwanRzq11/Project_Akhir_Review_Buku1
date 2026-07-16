-- ============================================================
-- fix_duplicates.sql
-- Hapus buku duplikat & tambahkan UNIQUE constraint
-- Jalankan sekali di phpMyAdmin → Database: readify_review_db
-- ============================================================

USE readify_review_db;

-- ── LANGKAH 1: Hapus buku duplikat ────────────────────────────
-- Pertahankan hanya row dengan id terkecil (yang pertama diinsert)
-- untuk setiap kombinasi title + author yang sama.

DELETE b1
FROM books b1
INNER JOIN books b2
  ON b1.title = b2.title
 AND b1.author = b2.author
 AND b1.id > b2.id;

-- ── LANGKAH 2: Tambahkan UNIQUE constraint ─────────────────────
-- Kombinasi title + author dianggap unik (satu judul bisa ditulis
-- oleh penulis berbeda, tapi penulis yang sama tidak boleh dobel).
-- Gunakan ALTER IGNORE untuk skip jika constraint sudah ada.

ALTER TABLE books
  ADD CONSTRAINT uq_book_title_author UNIQUE (title, author);

-- ── VERIFIKASI ─────────────────────────────────────────────────
SELECT title, author, COUNT(*) AS jumlah
FROM books
GROUP BY title, author
HAVING jumlah > 1
ORDER BY jumlah DESC;
-- Jika query di atas tidak menghasilkan row → tidak ada duplikat lagi ✅
