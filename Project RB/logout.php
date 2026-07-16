<?php
/**
 * logout.php
 * ─────────────────────────────────────────────────────────────
 * FILE INI DIGUNAKAN UNTUK:
 *   Menangani proses keluar (logout) dari aplikasi.
 *   Dipanggil ketika user mengklik tombol "Logout" di navbar.
 *
 * PROSES LOGOUT:
 *   Logout yang aman terdiri dari 3 langkah:
 *   1. Hapus semua data session di sisi SERVER (session_unset)
 *   2. Hapus cookie session di sisi BROWSER (setcookie dengan waktu negatif)
 *   3. Hancurkan session di server (session_destroy)
 *   Kemudian redirect ke halaman login.
 *
 * KEAMANAN:
 *   Menghapus cookie session mencegah orang lain menggunakan
 *   cookie yang sama untuk berpura-pura sudah login (session hijacking).
 * ─────────────────────────────────────────────────────────────
 */

// Muat helper session agar session sudah aktif dan bisa dimanipulasi
require_once __DIR__ . '/config/session.php';

// LANGKAH 1: Hapus semua variabel yang tersimpan di dalam session
// (contoh: $_SESSION['user_id'], $_SESSION['username'], dll.)
session_unset();

// LANGKAH 2: Hapus cookie session dari browser pengguna
// Ini mencegah browser mengirim session ID yang sudah tidak valid
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params(); // Ambil parameter cookie yang ada
    setcookie(
        session_name(),   // Nama cookie session (biasanya 'PHPSESSID')
        '',               // Kosongkan nilai cookie
        time() - 42000,  // Atur waktu kedaluwarsa ke masa lalu agar browser menghapusnya
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// LANGKAH 3: Hancurkan data session di sisi server
// Setelah ini, session ID lama tidak akan bisa digunakan lagi
session_destroy();

// Redirect user ke halaman login setelah proses logout selesai
header('Location: /Project RB/login.php');
exit(); // Hentikan eksekusi PHP
