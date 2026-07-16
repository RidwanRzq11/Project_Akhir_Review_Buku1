<?php
/**
 * api/wishlist.php – REST API Endpoint untuk Wishlist
 * ══════════════════════════════════════════════════════════
 * PERAN FILE INI:
 *   Mengelola daftar buku yang disimpan/ditandai oleh user
 *   (fitur "simpan buku untuk dibaca nanti").
 *   Hanya bisa diakses oleh user yang sudah LOGIN.
 *
 * AKSI YANG TERSEDIA (via ?action=...):
 *   GET  ?action=list   → ambil semua wishlist milik user (+ detail buku)
 *   GET  ?action=check  → cek apakah satu buku ada di wishlist (?book_id=)
 *   POST ?action=toggle → tambah/hapus buku dari wishlist (TOGGLE)
 *   POST ?action=remove → hapus satu buku dari wishlist berdasarkan book_id
 *
 * FITUR TOGGLE:
 *   Jika buku SUDAH ada di wishlist → HAPUS
 *   Jika buku BELUM ada → TAMBAH
 *   Satu request menangani keduanya — frontend cukup panggil satu endpoint.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

header('Content-Type: application/json; charset=utf-8');

// Semua aksi wishlist memerlukan login — hentikan jika belum login
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
    exit();
}

$user_id = (int)$_SESSION['user_id']; // ID user dari session, di-cast int untuk keamanan
$action  = $_GET['action'] ?? 'list';

try {
    $pdo = getConnection();

    // ──────────────────────────────────────────────────────
    // GET: Ambil semua wishlist user beserta detail buku & rating
    // Dipanggil oleh wishlist.php saat halaman pertama kali dibuka
    // Query 1 langkah: JOIN books + LEFT JOIN reviews → efisien
    // ──────────────────────────────────────────────────────
    if ($action === 'list' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $pdo->prepare("
            SELECT w.id AS wishlist_id, w.created_at AS added_at,
                   b.id, b.title, b.author, b.category, b.description,
                   b.cover_url, b.cover_image,
                   ROUND(AVG(r.rating), 1) AS avg_rating,
                   COUNT(r.id) AS review_count
            FROM wishlist w
            JOIN books b ON b.id = w.book_id
            LEFT JOIN reviews r ON r.book_id = b.id
            WHERE w.user_id = ?
            GROUP BY w.id, b.id
            ORDER BY w.created_at DESC
        ");
        $stmt->execute([$user_id]);
        $rows = $stmt->fetchAll();

        // Resolusi cover_src: gambar lokal (cover_image) lebih diprioritaskan dari URL
        foreach ($rows as &$row) {
            if (!empty($row['cover_image']))
                $row['cover_src'] = '/Project RB/uploads/covers/' . $row['cover_image'];
            elseif (!empty($row['cover_url']))
                $row['cover_src'] = $row['cover_url'];
            else
                $row['cover_src'] = null;
        }
        unset($row);

        echo json_encode(['success' => true, 'data' => $rows]);
        exit();
    }

    // ──────────────────────────────────────────────────────
    // GET: Cek apakah satu buku ada di wishlist user
    // Dipanggil oleh detail.php untuk menentukan ikon hati
    // (❤️ penuh = sudah di wishlist, ♡ kosong = belum)
    // ──────────────────────────────────────────────────────
    if ($action === 'check' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        $book_id = (int)($_GET['book_id'] ?? 0);
        if (!$book_id) {
            echo json_encode(['success' => false, 'message' => 'book_id tidak valid.']); exit();
        }
        $stmt = $pdo->prepare('SELECT id FROM wishlist WHERE user_id = ? AND book_id = ?');
        $stmt->execute([$user_id, $book_id]);
        // (bool) mengubah hasil fetch menjadi true/false
        echo json_encode(['success' => true, 'in_wishlist' => (bool)$stmt->fetch()]);
        exit();
    }

    // ──────────────────────────────────────────────────────
    // POST: Toggle wishlist — satu endpoint untuk tambah DAN hapus
    // Dipanggil saat user klik ikon hati di detail.php atau books.php
    // ──────────────────────────────────────────────────────
    if ($action === 'toggle' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $book_id = (int)($_POST['book_id'] ?? 0);
        if (!$book_id) {
            echo json_encode(['success' => false, 'message' => 'book_id tidak valid.']); exit();
        }

        // Cek apakah buku sudah ada di wishlist user
        $check = $pdo->prepare('SELECT id FROM wishlist WHERE user_id = ? AND book_id = ?');
        $check->execute([$user_id, $book_id]);
        $existing = $check->fetch();

        if ($existing) {
            // Sudah ada → HAPUS dari wishlist
            $pdo->prepare('DELETE FROM wishlist WHERE user_id = ? AND book_id = ?')
                ->execute([$user_id, $book_id]);
            echo json_encode(['success' => true, 'in_wishlist' => false, 'message' => 'Buku dihapus dari wishlist.']);
        } else {
            // Belum ada → TAMBAH ke wishlist (setelah validasi buku ada)
            $bk = $pdo->prepare('SELECT id FROM books WHERE id = ?');
            $bk->execute([$book_id]);
            if (!$bk->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Buku tidak ditemukan.']); exit();
            }
            $pdo->prepare('INSERT INTO wishlist (user_id, book_id) VALUES (?, ?)')
                ->execute([$user_id, $book_id]);
            echo json_encode(['success' => true, 'in_wishlist' => true, 'message' => 'Buku ditambahkan ke wishlist! 📚']);
        }
        exit();
    }

    // ──────────────────────────────────────────────────────
    // POST: Hapus satu buku dari wishlist berdasarkan book_id
    // Dipanggil dari halaman wishlist.php saat user klik "Hapus"
    // ──────────────────────────────────────────────────────
    if ($action === 'remove' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $book_id = (int)($_POST['book_id'] ?? 0);
        if (!$book_id) {
            echo json_encode(['success' => false, 'message' => 'book_id tidak valid.']); exit();
        }
        $pdo->prepare('DELETE FROM wishlist WHERE user_id = ? AND book_id = ?')
            ->execute([$user_id, $book_id]);
        echo json_encode(['success' => true, 'message' => 'Buku dihapus dari wishlist.']);
        exit();
    }

    echo json_encode(['success' => false, 'message' => 'Aksi tidak valid.']);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server.']);
}
