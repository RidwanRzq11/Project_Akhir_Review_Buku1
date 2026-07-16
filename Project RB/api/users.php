<?php
/**
 * api/users.php
 * ─────────────────────────────────────────────────────────────
 * FILE INI DIGUNAKAN UNTUK:
 *   Menyediakan data pengguna (users) untuk Admin Dashboard.
 *   File ini hanya bisa diakses oleh admin — user biasa akan
 *   mendapat response error "Akses ditolak."
 *
 * AKSI YANG TERSEDIA:
 *   GET ?action=list → Ambil semua data user + jumlah review mereka
 *
 * DIPANGGIL OLEH:
 *   js/dashboard.js → fungsi loadUsers() dan loadUserCount()
 *   Hasilnya ditampilkan di tab "Data User" pada halaman dashboard.php
 *
 * RESPONSE FORMAT (JSON):
 *   {
 *     "success": true,
 *     "data": [
 *       { "id": 1, "username": "john", "email": "...", "role": "user",
 *         "created_at": "2025-01-01", "review_count": 5 },
 *       ...
 *     ]
 *   }
 * ─────────────────────────────────────────────────────────────
 */

// Muat konfigurasi database dan helper session
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

// Semua response API ini berformat JSON
header('Content-Type: application/json; charset=utf-8');

// === PENJAGA AKSES: Hanya admin yang boleh masuk ===
// Jika bukan admin, hentikan eksekusi dan kirim error
if (!isLoggedIn() || !isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
    exit();
}

// Ambil nama aksi dari URL, default 'list'
$action = $_GET['action'] ?? 'list';

try {
    $pdo = getConnection(); // Buat koneksi ke database

    // ============================================================
    // GET: Daftar semua user beserta jumlah review yang mereka buat
    // ============================================================
    // Query ini menggunakan LEFT JOIN antara tabel users dan reviews,
    // lalu COUNT(r.id) untuk menghitung berapa banyak review tiap user.
    // GROUP BY u.id memastikan satu baris per user.
    // ORDER BY u.created_at DESC = user terbaru di atas.
    if ($action === 'list' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $pdo->prepare("
            SELECT u.id, u.username, u.email, u.role, u.created_at,
                   COUNT(r.id) AS review_count
            FROM users u
            LEFT JOIN reviews r ON r.user_id = u.id
            GROUP BY u.id
            ORDER BY u.created_at DESC
        ");
        $stmt->execute();
        $users = $stmt->fetchAll(); // Ambil semua baris hasil query sebagai array

        echo json_encode(['success' => true, 'data' => $users]);
        exit();
    }

    // Jika action tidak dikenali, kembalikan error
    echo json_encode(['success' => false, 'message' => 'Aksi tidak valid.']);

} catch (PDOException $e) {
    // Tangkap error database dan kirim pesan generic ke client
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server.']);
}
