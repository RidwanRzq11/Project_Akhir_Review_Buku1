<?php
/**
 * config/session.php
 * ─────────────────────────────────────────────────────────────
 * FILE INI DIGUNAKAN UNTUK:
 *   Menyediakan sekumpulan fungsi pembantu (helper functions)
 *   yang berkaitan dengan manajemen session pengguna.
 *   File ini di-include oleh hampir semua halaman PHP dan
 *   semua file API menggunakan: require_once 'config/session.php'
 *
 * KONSEP SESSION:
 *   Session adalah cara server menyimpan data pengguna sementara
 *   (seperti siapa yang sedang login). Data disimpan di server,
 *   browser hanya menyimpan ID session berupa cookie.
 *
 * FUNGSI-FUNGSI YANG TERSEDIA:
 *   - isLoggedIn()    → Cek apakah user sudah login
 *   - isAdmin()       → Cek apakah user adalah admin
 *   - requireLogin()  → Paksa redirect ke login jika belum login
 *   - requireAdmin()  → Paksa redirect jika bukan admin
 *   - getCurrentUser()→ Ambil data user yang sedang login
 *   - setFlash()      → Simpan pesan sementara (flash message)
 *   - getFlash()      → Ambil dan hapus flash message
 * ─────────────────────────────────────────────────────────────
 */

// Mulai session PHP jika belum aktif.
// session_status() digunakan agar session_start() tidak dipanggil dua kali
// (yang bisa menyebabkan error "headers already sent").
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * isLoggedIn()
 * Mengecek apakah ada user yang sedang login dengan memeriksa
 * apakah variabel 'user_id' sudah tersimpan di session.
 * Diatur saat proses login berhasil di api/auth.php.
 *
 * @return bool true jika sudah login, false jika belum
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * isAdmin()
 * Mengecek apakah user yang login memiliki peran 'admin'.
 * Digunakan di halaman dashboard.php dan semua API admin-only
 * (api/books.php, api/users.php, api/settings.php).
 *
 * @return bool true jika admin, false jika bukan
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * requireLogin()
 * Fungsi penjaga akses: jika user belum login, langsung
 * arahkan (redirect) ke halaman login dan hentikan eksekusi.
 * Dipanggil di awal halaman yang membutuhkan login,
 * seperti wishlist.php, profile.php, dan dashboard.php.
 */
function requireLogin() {
    if (!isLoggedIn()) {
        // Redirect ke halaman login jika belum login
        header('Location: /Project RB/login.php');
        exit(); // Hentikan eksekusi PHP agar kode di bawahnya tidak dijalankan
    }
}

/**
 * requireAdmin()
 * Fungsi penjaga akses level admin: jika belum login →
 * redirect ke login; jika login tapi bukan admin →
 * redirect ke halaman utama.
 * Dipanggil di dashboard.php.
 */
function requireAdmin() {
    // Cek apakah sudah login terlebih dahulu
    if (!isLoggedIn()) {
        header('Location: /Project RB/login.php');
        exit();
    }
    // Cek apakah user memiliki role admin
    if (!isAdmin()) {
        header('Location: /Project RB/index.php'); // Redirect user biasa ke homepage
        exit();
    }
}

/**
 * getCurrentUser()
 * Mengembalikan data user yang sedang login dalam bentuk array.
 * Data ini diambil dari session yang sudah diisi saat login.
 * Digunakan oleh halaman PHP untuk menampilkan nama user, dsb.
 *
 * @return array|null Array berisi ['id', 'username', 'email', 'role']
 *                    atau null jika belum login
 */
function getCurrentUser() {
    if (isLoggedIn()) {
        return [
            'id'       => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email'    => $_SESSION['email'],
            'role'     => $_SESSION['role'],
        ];
    }
    return null; // Belum login, kembalikan null
}

/**
 * setFlash($type, $message)
 * Menyimpan pesan sementara ke session (disebut "flash message").
 * Pesan ini hanya muncul SEKALI, lalu otomatis terhapus saat dibaca.
 * Digunakan untuk menampilkan notifikasi seperti "Login berhasil!"
 * setelah redirect antar halaman.
 *
 * @param string $type    Tipe pesan: 'success', 'error', atau 'info'
 * @param string $message Isi pesan yang akan ditampilkan
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * getFlash()
 * Mengambil flash message dari session, lalu MENGHAPUSNYA
 * agar tidak muncul lagi di halaman berikutnya.
 * Dipanggil di template halaman PHP untuk menampilkan notifikasi.
 *
 * @return array|null Array ['type' => '...', 'message' => '...']
 *                    atau null jika tidak ada flash message
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']); // Hapus setelah dibaca (hanya tampil sekali)
        return $flash;
    }
    return null;
}
