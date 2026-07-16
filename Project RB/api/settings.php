<?php
/**
 * api/settings.php – REST API Endpoint untuk Pengaturan Tampilan Situs
 * ══════════════════════════════════════════════════════════
 * PERAN FILE INI:
 *   Mengelola pengaturan tampilan yang bisa dikonfigurasi admin,
 *   khususnya gambar hero (banner besar) di halaman beranda (index.php).
 *   Settings disimpan di file config/site_settings.json — bukan database —
 *   sehingga mudah dibaca tanpa koneksi DB.
 *
 * HANYA UNTUK ADMIN — user biasa akan ditolak.
 *
 * AKSI YANG TERSEDIA (via ?action=...):
 *   GET  ?action=get          → baca settings saat ini dari file JSON
 *   POST ?action=update_hero  → upload gambar hero baru
 *   POST ?action=reset_hero   → kembalikan hero ke gambar default (hero_cozy.png)
 *
 * ALUR DATA:
 *   Admin upload gambar (dashboard.php)
 *     → POST ke endpoint ini
 *       → file disimpan di /uploads/
 *         → path diperbarui di site_settings.json
 *           → index.php membaca JSON → menampilkan gambar terbaru
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

header('Content-Type: application/json; charset=utf-8');

// Penjaga akses: hanya admin yang boleh mengubah settings situs
if (!isLoggedIn() || !isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Akses ditolak.']);
    exit();
}

// Path file JSON yang menyimpan konfigurasi situs
$settingsFile = __DIR__ . '/../config/site_settings.json';

/**
 * readSettings($file)
 * Membaca isi file JSON settings. Jika file belum ada atau rusak,
 * kembalikan nilai default (gambar hero bawaan).
 */
function readSettings(string $file): array {
    if (!file_exists($file)) return ['hero_image' => '/Project RB/uploads/hero_cozy.png'];
    $data = json_decode(file_get_contents($file), true);
    return is_array($data) ? $data : ['hero_image' => '/Project RB/uploads/hero_cozy.png'];
}

/**
 * writeSettings($file, $data)
 * Menyimpan array settings ke file JSON.
 * JSON_PRETTY_PRINT agar file mudah dibaca saat debugging.
 * JSON_UNESCAPED_SLASHES agar slash "/" tidak di-escape menjadi "\/".
 */
function writeSettings(string $file, array $data): bool {
    return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) !== false;
}

$action = $_GET['action'] ?? 'get';

// ──────────────────────────────────────────────────────────
// GET: Ambil settings saat ini
// Dipanggil oleh dashboard.php untuk menampilkan hero image aktif
// ──────────────────────────────────────────────────────────
if ($action === 'get' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode(['success' => true, 'data' => readSettings($settingsFile)]);
    exit();
}

// ──────────────────────────────────────────────────────────
// POST: Upload gambar hero baru
// Dipanggil dari dashboard.php saat admin pilih file dan klik "Update Hero"
// ──────────────────────────────────────────────────────────
if ($action === 'update_hero' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    // Pastikan file diterima server tanpa error
    if (empty($_FILES['hero_image']) || $_FILES['hero_image']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'File gambar tidak valid atau tidak ditemukan.']); exit();
    }

    $file    = $_FILES['hero_image'];
    $maxSize = 5 * 1024 * 1024; // Batas ukuran: 5 MB

    if ($file['size'] > $maxSize) {
        echo json_encode(['success' => false, 'message' => 'Ukuran file maksimal 5 MB.']); exit();
    }

    // Validasi tipe MIME asli file menggunakan finfo (anti-spoofing ekstensi)
    $allowedMime = ['image/jpeg','image/png','image/webp','image/gif'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    if (!in_array($mime, $allowedMime)) {
        echo json_encode(['success' => false, 'message' => 'Format file harus JPG, PNG, WebP, atau GIF.']); exit();
    }

    // Tentukan ekstensi berdasarkan MIME type yang terdeteksi
    $ext = match($mime) {
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
        default      => 'jpg'
    };

    // Buat nama file unik dengan prefix "hero_" + hex acak
    $filename  = 'hero_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $uploadDir = __DIR__ . '/../uploads/';
    $destPath  = $uploadDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan file. Periksa izin folder uploads/.']); exit();
    }

    // Hapus hero image lama dari server (jika bukan gambar default hero_cozy.png)
    $settings    = readSettings($settingsFile);
    $oldFilename = basename($settings['hero_image'] ?? '');
    if ($oldFilename && $oldFilename !== 'hero_cozy.png') {
        $oldPath = $uploadDir . $oldFilename;
        if (file_exists($oldPath)) @unlink($oldPath);
    }

    // Perbarui settings dengan path hero image yang baru
    $settings['hero_image'] = '/Project RB/uploads/' . $filename;
    if (!writeSettings($settingsFile, $settings)) {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan pengaturan. Periksa izin folder config/.']); exit();
    }

    echo json_encode(['success' => true, 'message' => 'Hero image berhasil diperbarui! 🎨', 'hero_image' => $settings['hero_image']]);
    exit();
}

// ──────────────────────────────────────────────────────────
// POST: Reset hero ke gambar default
// Dipanggil dari dashboard.php saat admin klik "Reset ke Default"
// ──────────────────────────────────────────────────────────
if ($action === 'reset_hero' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings    = readSettings($settingsFile);
    $oldFilename = basename($settings['hero_image'] ?? '');

    // Hapus file hero lama jika bukan gambar default
    if ($oldFilename && $oldFilename !== 'hero_cozy.png') {
        $oldPath = __DIR__ . '/../uploads/' . $oldFilename;
        if (file_exists($oldPath)) @unlink($oldPath);
    }

    // Kembalikan ke gambar default
    $settings['hero_image'] = '/Project RB/uploads/hero_cozy.png';
    writeSettings($settingsFile, $settings);

    echo json_encode(['success' => true, 'message' => 'Hero image direset ke tampilan default.', 'hero_image' => $settings['hero_image']]);
    exit();
}

// Fallback jika action tidak dikenali
echo json_encode(['success' => false, 'message' => 'Aksi tidak valid.']);
