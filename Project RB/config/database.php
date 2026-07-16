<?php
/**
 * config/database.php
 * ─────────────────────────────────────────────────────────────
 * FILE INI DIGUNAKAN UNTUK:
 *   Menyimpan konfigurasi koneksi ke database MySQL, dan
 *   menyediakan fungsi getConnection() yang dipanggil oleh
 *   semua file API (api/books.php, api/auth.php, dst.) setiap
 *   kali mereka perlu berinteraksi dengan database.
 *
 * CARA KERJANYA:
 *   1. Konstanta DB_HOST, DB_USER, DB_PASS, DB_NAME
 *      menyimpan kredensial database (nama server, user, password, nama DB).
 *   2. Fungsi getConnection() membuat objek PDO (PHP Data Objects)
 *      sebagai "jembatan" antara PHP dan MySQL.
 *   3. PDO dikonfigurasi dengan mode ERRMODE_EXCEPTION agar setiap
 *      error SQL otomatis melempar Exception — lebih aman dan mudah di-debug.
 *   4. FETCH_ASSOC berarti hasil query dikembalikan sebagai array
 *      asosiatif (menggunakan nama kolom sebagai kunci).
 *   5. EMULATE_PREPARES => false memaksa prepared statement nyata
 *      di sisi server MySQL, mencegah SQL Injection.
 * ─────────────────────────────────────────────────────────────
 */

// === Konfigurasi koneksi database ===
// Sesuaikan nilai ini dengan konfigurasi XAMPP / server Anda
define('DB_HOST', 'localhost');   // Server database (biasanya localhost untuk XAMPP)
define('DB_USER', 'root');        // Username MySQL default XAMPP adalah 'root'
define('DB_PASS', '');            // Password MySQL default XAMPP adalah kosong
define('DB_NAME', 'readify_review_db'); // Nama database yang digunakan oleh proyek ini

/**
 * getConnection()
 * ─────────────────────────────────────────────────────────────
 * Fungsi ini dipanggil di setiap file API untuk mendapatkan
 * objek koneksi PDO. Contoh penggunaan:
 *
 *   $pdo = getConnection();
 *   $stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
 *   $stmt->execute([$id]);
 *
 * Jika koneksi gagal (misal: MySQL tidak jalan), fungsi ini
 * akan melempar PDOException yang ditangkap oleh blok try/catch
 * di file API masing-masing dan dikembalikan sebagai JSON error.
 * ─────────────────────────────────────────────────────────────
 * @return PDO Objek koneksi database
 * @throws PDOException Jika koneksi gagal
 */
function getConnection() {
    // DSN (Data Source Name): string yang menentukan jenis DB, host, nama DB, dan charset
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";

    // Opsi konfigurasi PDO untuk keamanan dan kemudahan penggunaan
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Error otomatis jadi Exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Hasil query berupa array asosiatif
        PDO::ATTR_EMULATE_PREPARES   => false,                   // Gunakan prepared statement asli (cegah SQL Injection)
    ];

    // Buat dan kembalikan objek koneksi PDO
    // Jika gagal, exception dilempar ke caller (API endpoint → JSON error, halaman HTML → tampilkan pesan)
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    return $pdo;
}
