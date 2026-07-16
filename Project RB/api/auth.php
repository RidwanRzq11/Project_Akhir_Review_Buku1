<?php
/**
 * api/auth.php
 * ─────────────────────────────────────────────────────────────
 * FILE INI DIGUNAKAN UNTUK:
 *   Menangani semua proses autentikasi pengguna melalui HTTP request.
 *   File ini adalah sebuah REST API Endpoint yang dipanggil oleh
 *   JavaScript di halaman login.php dan register.php menggunakan
 *   metode fetch() (AJAX), bukan form submit biasa.
 *
 * RESPONSE FORMAT:
 *   Semua response dikembalikan dalam format JSON, contoh:
 *   {"success": true, "message": "Login berhasil!", "redirect": "/dashboard.php"}
 *
 * TIGA AKSI YANG TERSEDIA (ditentukan oleh parameter ?action=...):
 *   1. ?action=register  [POST] → Daftarkan user baru
 *   2. ?action=login     [POST] → Login user dan buat session
 *   3. ?action=change_password [POST] → Ubah password user yang login
 *
 * KEAMANAN:
 *   - Password di-hash menggunakan BCrypt (password_hash) sebelum disimpan
 *   - Login dicek dengan password_verify() agar hash tidak bisa dibalikkan
 *   - Session ID di-regenerate saat login untuk mencegah session fixation attack
 *   - Input divalidasi dan disanitasi sebelum diproses
 *   - Prepared statement PDO digunakan untuk mencegah SQL Injection
 * ─────────────────────────────────────────────────────────────
 */

// Muat konfigurasi database dan helper session
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

// Beritahu browser bahwa response yang dikirim adalah JSON
header('Content-Type: application/json; charset=utf-8');

// Ambil nilai parameter 'action' dari URL query string
// Contoh: api/auth.php?action=login → $action = 'login'
$action = $_GET['action'] ?? '';

// ============================================================
// AKSI 1: REGISTER – Daftarkan user baru
// ============================================================
// Dipanggil oleh register.php saat form pendaftaran di-submit
if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan bersihkan input dari form pendaftaran
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // --- Validasi input di sisi server ---
    // (Validasi sisi server penting meski sudah ada validasi HTML/JS di browser)

    // Cek apakah semua field terisi
    if (empty($username) || empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi.']);
        exit();
    }
    // Cek panjang username: minimal 3, maksimal 50 karakter
    if (strlen($username) < 3 || strlen($username) > 50) {
        echo json_encode(['success' => false, 'message' => 'Username harus antara 3 – 50 karakter.']);
        exit();
    }
    // Hanya boleh berisi huruf, angka, dan underscore (tidak boleh spasi atau simbol lain)
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        echo json_encode(['success' => false, 'message' => 'Username hanya boleh berisi huruf, angka, dan underscore.']);
        exit();
    }
    // Validasi format email menggunakan filter bawaan PHP
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Format email tidak valid.']);
        exit();
    }
    // Password minimal 6 karakter
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter.']);
        exit();
    }
    // Konfirmasi password harus sama persis dengan password
    if ($password !== $confirm) {
        echo json_encode(['success' => false, 'message' => 'Konfirmasi password tidak cocok.']);
        exit();
    }

    try {
        $pdo = getConnection(); // Buat koneksi database

        // Cek apakah username sudah digunakan orang lain
        $stmtU = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmtU->execute([$username]);
        if ($stmtU->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Username sudah digunakan, coba yang lain.']);
            exit();
        }

        // Normalisasi email ke lowercase agar "User@Email.com" == "user@email.com"
        $email = strtolower($email);

        // Cek apakah email sudah terdaftar
        $stmtE = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmtE->execute([$email]);
        if ($stmtE->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Email sudah terdaftar. Silakan login atau gunakan email lain.']);
            exit();
        }

        // Hash password menggunakan BCrypt sebelum disimpan ke database
        // BCrypt otomatis menambahkan "salt" sehingga 2 hash dari password yang sama akan berbeda
        $hashed = password_hash($password, PASSWORD_BCRYPT);

        // Simpan user baru ke database dengan role 'user' (bukan admin)
        $stmt   = $pdo->prepare(
            'INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, "user")'
        );
        $stmt->execute([$username, $email, $hashed]);

        echo json_encode(['success' => true, 'message' => 'Registrasi berhasil! Selamat bergabung di Readify Review 🎉']);
    } catch (PDOException $e) {
        // Jangan tampilkan pesan error asli ke user (bisa bocorkan info sensitif)
        echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server. Silakan coba lagi.']);
    }
    exit();
}

// ============================================================
// AKSI 2: LOGIN – Autentikasi user dan buat session
// ============================================================
// Dipanggil oleh login.php saat form login di-submit
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Identifier bisa berupa username ATAU email (fleksibel untuk user)
    $identifier = trim($_POST['identifier'] ?? '');
    $password   = $_POST['password']        ?? '';

    // Cek apakah field terisi
    if (empty($identifier) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Username/email dan password wajib diisi.']);
        exit();
    }

    try {
        $pdo  = getConnection();

        // Cari user berdasarkan username ATAU email
        // LIMIT 1 agar query berhenti setelah menemukan 1 baris
        $stmt = $pdo->prepare(
            'SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1'
        );
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        // Cek apakah user ditemukan DAN password yang dimasukkan sesuai dengan hash di database
        // password_verify() aman terhadap timing attack
        if (!$user || !password_verify($password, $user['password'])) {
            echo json_encode(['success' => false, 'message' => 'Username/email atau password salah. Periksa kembali.']);
            exit();
        }

        // KEAMANAN: Regenerate session ID untuk mencegah "session fixation attack"
        // (serangan di mana hacker memaksa user menggunakan session ID yang sudah diketahui)
        session_regenerate_id(true);

        // Simpan data user ke session agar bisa diakses di halaman lain
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email']    = $user['email'];
        $_SESSION['role']     = $user['role'];

        // Tentukan tujuan redirect berdasarkan role user
        // Admin → dashboard, User biasa → halaman daftar buku
        $redirect = ($user['role'] === 'admin')
            ? '/Project RB/dashboard.php'
            : '/Project RB/books.php';

        // Kembalikan data login sukses termasuk URL redirect dan role
        echo json_encode([
            'success'  => true,
            'message'  => 'Login berhasil! Selamat datang, ' . htmlspecialchars($user['username']) . ' 👋',
            'redirect' => $redirect,
            'role'     => $user['role'],
        ]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server. Silakan coba lagi.']);
    }
    exit();
}

// ============================================================
// AKSI 3: CHANGE PASSWORD – Ubah password user yang sedang login
// ============================================================
// Dipanggil dari halaman profile.php saat user mengisi form ganti password
if ($action === 'change_password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pastikan user sudah login sebelum boleh ganti password
    if (!isLoggedIn()) {
        echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
        exit();
    }

    $current = $_POST['current_password'] ?? ''; // Password lama untuk verifikasi identitas
    $new     = $_POST['new_password']     ?? ''; // Password baru yang ingin digunakan

    // Validasi field tidak boleh kosong
    if (empty($current) || empty($new)) {
        echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi.']);
        exit();
    }
    // Password baru minimal 6 karakter
    if (strlen($new) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password baru minimal 6 karakter.']);
        exit();
    }

    try {
        $pdo  = getConnection();

        // Ambil hash password user dari database berdasarkan ID session
        $stmt = $pdo->prepare('SELECT password FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $row  = $stmt->fetch();

        // Verifikasi password lama sebelum mengizinkan penggantian
        if (!$row || !password_verify($current, $row['password'])) {
            echo json_encode(['success' => false, 'message' => 'Password saat ini salah.']);
            exit();
        }

        // Hash password baru dan simpan ke database
        $hashed = password_hash($new, PASSWORD_BCRYPT);
        $upd    = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
        $upd->execute([$hashed, $_SESSION['user_id']]);

        echo json_encode(['success' => true, 'message' => 'Password berhasil diubah! 🔒']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server.']);
    }
    exit();
}

// -- Fallback: jika action tidak dikenali, kembalikan error --
echo json_encode(['success' => false, 'message' => 'Aksi tidak valid.']);
