<?php
/**
 * api/reviews.php – REST API Endpoint untuk CRUD Ulasan (Reviews)
 * ══════════════════════════════════════════════════════════
 * PERAN FILE INI:
 *   Menangani semua operasi yang berkaitan dengan ulasan buku —
 *   membaca, menulis, mengedit, dan menghapus review.
 *   Dipanggil oleh JavaScript (detail.php, profile.php) via fetch().
 *
 * ATURAN BISNIS PENTING:
 *   - Satu user hanya boleh menulis SATU ulasan per buku (cek duplikat)
 *   - User hanya bisa edit/hapus ulasan MILIKNYA SENDIRI
 *   - Admin bisa edit/hapus ulasan SIAPAPUN
 *
 * AKSI YANG TERSEDIA (via ?action=...):
 *   GET  ?action=list        → daftar semua review untuk 1 buku (?book_id=)
 *   GET  ?action=my_review   → cek apakah user sudah review buku ini
 *   GET  ?action=my_reviews  → semua review milik user yang sedang login
 *   POST ?action=create      → kirim ulasan baru
 *   POST ?action=update      → edit ulasan (milik sendiri atau admin)
 *   POST ?action=delete      → hapus ulasan (milik sendiri atau admin)
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

try {
    $pdo = getConnection();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal.']);
    exit();
}

// ──────────────────────────────────────────────────────────
// GET: Daftar semua review untuk satu buku
// Dipanggil oleh detail.php untuk menampilkan bagian komentar
// JOIN dengan tabel users agar username pembuat review juga tampil
// ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'list') {
    $book_id = (int)($_GET['book_id'] ?? 0);
    if (!$book_id) {
        echo json_encode(['success' => false, 'message' => 'book_id tidak valid.']); exit();
    }
    $stmt = $pdo->prepare(
        'SELECT r.*, u.username FROM reviews r
         JOIN users u ON r.user_id = u.id
         WHERE r.book_id = ? ORDER BY r.created_at DESC' // review terbaru di atas
    );
    $stmt->execute([$book_id]);
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    exit();
}

// ──────────────────────────────────────────────────────────
// GET: Cek apakah user yang login sudah pernah review buku ini
// Digunakan di detail.php untuk menampilkan form review atau pesan
// "kamu sudah mereview buku ini" + form edit
// ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'my_review') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Belum login.', 'data' => null]); exit();
    }
    $book_id = (int)($_GET['book_id'] ?? 0);
    $stmt    = $pdo->prepare('SELECT * FROM reviews WHERE user_id = ? AND book_id = ?');
    $stmt->execute([$_SESSION['user_id'], $book_id]);
    $review  = $stmt->fetch();
    // Jika review ada, kembalikan datanya; jika tidak, kembalikan null
    echo json_encode(['success' => true, 'data' => $review ?: null]);
    exit();
}

// ──────────────────────────────────────────────────────────
// GET: Semua review milik user yang sedang login (+ info buku)
// Dipanggil oleh profile.php untuk menampilkan tab "Ulasan Saya"
// Query sekaligus mengambil cover_src via CASE WHEN (1 query, efisien)
// ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'my_reviews') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu.', 'data' => []]); exit();
    }
    $stmt = $pdo->prepare(
        'SELECT r.id, r.review, r.rating, r.created_at,
                b.id AS book_id, b.title, b.author, b.category,
                b.cover_url, b.cover_image,
                CASE
                    WHEN b.cover_image IS NOT NULL AND b.cover_image != ""
                    THEN CONCAT("/Project RB/uploads/covers/", b.cover_image)
                    WHEN b.cover_url IS NOT NULL AND b.cover_url != ""
                    THEN b.cover_url
                    ELSE NULL
                END AS cover_src
         FROM reviews r
         JOIN books b ON r.book_id = b.id
         WHERE r.user_id = ?
         ORDER BY r.created_at DESC'
    );
    $stmt->execute([$_SESSION['user_id']]);
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    exit();
}

// ──────────────────────────────────────────────────────────
// POST: Tulis ulasan baru — harus login
// Dipanggil oleh detail.php saat user submit form review
// ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'create') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu.']); exit();
    }

    $book_id = (int)($_POST['book_id'] ?? 0);
    $review  = trim($_POST['review']   ?? '');
    $rating  = (int)($_POST['rating']  ?? 0);

    // Validasi semua field
    if (!$book_id) { echo json_encode(['success'=>false,'message'=>'ID buku tidak valid.']); exit(); }
    if (empty($review)) { echo json_encode(['success'=>false,'message'=>'Ulasan tidak boleh kosong.']); exit(); }
    if ($rating < 1 || $rating > 5) { echo json_encode(['success'=>false,'message'=>'Rating harus antara 1 – 5.']); exit(); }

    // Pastikan buku yang direview benar-benar ada di database
    $chkBook = $pdo->prepare('SELECT id FROM books WHERE id = ?');
    $chkBook->execute([$book_id]);
    if (!$chkBook->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Buku tidak ditemukan.']); exit();
    }

    // Cegah duplikat: 1 user hanya boleh review 1 buku sekali
    $chkDup = $pdo->prepare('SELECT id FROM reviews WHERE user_id = ? AND book_id = ?');
    $chkDup->execute([$_SESSION['user_id'], $book_id]);
    if ($chkDup->fetch()) {
        echo json_encode(['success'=>false,'message'=>'Kamu sudah memberikan ulasan untuk buku ini. Silakan edit ulasan yang ada.']);
        exit();
    }

    $stmt = $pdo->prepare('INSERT INTO reviews (user_id, book_id, review, rating) VALUES (?, ?, ?, ?)');
    $stmt->execute([$_SESSION['user_id'], $book_id, $review, $rating]);
    echo json_encode(['success' => true, 'message' => 'Ulasan berhasil dikirim! Terima kasih sudah berbagi.']);
    exit();
}

// ──────────────────────────────────────────────────────────
// POST: Edit ulasan — harus pemilik review atau admin
// Dipanggil dari detail.php atau profile.php saat user klik Edit
// ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu.']); exit();
    }

    $id     = (int)($_POST['id']     ?? 0);
    $review = trim($_POST['review']  ?? '');
    $rating = (int)($_POST['rating'] ?? 0);

    if (!$id || empty($review) || $rating < 1 || $rating > 5) {
        echo json_encode(['success'=>false,'message'=>'Data tidak valid. Pastikan semua field terisi.']); exit();
    }

    // Ambil pemilik review dari database untuk dicek otorisasinya
    $owner = $pdo->prepare('SELECT user_id FROM reviews WHERE id = ?');
    $owner->execute([$id]);
    $row   = $owner->fetch();

    if (!$row) { echo json_encode(['success'=>false,'message'=>'Ulasan tidak ditemukan.']); exit(); }

    // Hanya pemilik review yang boleh mengedit
    if ($row['user_id'] != $_SESSION['user_id']) {
        echo json_encode(['success'=>false,'message'=>'Tidak diizinkan mengedit ulasan milik orang lain.']); exit();
    }

    $pdo->prepare('UPDATE reviews SET review = ?, rating = ? WHERE id = ?')
        ->execute([$review, $rating, $id]);
    echo json_encode(['success' => true, 'message' => 'Ulasan berhasil diperbarui.']);
    exit();
}

// ──────────────────────────────────────────────────────────
// POST: Hapus ulasan — harus pemilik review atau admin
// Dipanggil dari detail.php atau dashboard admin
// ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu.']); exit();
    }

    $id    = (int)($_POST['id'] ?? 0);
    $owner = $pdo->prepare('SELECT user_id FROM reviews WHERE id = ?');
    $owner->execute([$id]);
    $row   = $owner->fetch();

    if (!$row) { echo json_encode(['success'=>false,'message'=>'Ulasan tidak ditemukan.']); exit(); }

    // Hanya pemilik atau admin yang bisa menghapus
    if ($row['user_id'] != $_SESSION['user_id'] && !isAdmin()) {
        echo json_encode(['success'=>false,'message'=>'Tidak diizinkan menghapus ulasan milik orang lain.']); exit();
    }

    $pdo->prepare('DELETE FROM reviews WHERE id = ?')->execute([$id]);
    echo json_encode(['success' => true, 'message' => 'Ulasan berhasil dihapus.']);
    exit();
}

// Fallback jika action tidak dikenali
echo json_encode(['success' => false, 'message' => 'Aksi tidak valid.']);
