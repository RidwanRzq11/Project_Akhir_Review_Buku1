<?php
/**
 * api/books.php – REST API Endpoint untuk CRUD Buku
 * ══════════════════════════════════════════════════════════
 * PERAN FILE INI:
 *   File ini adalah "otak" manajemen buku. Dipanggil oleh JavaScript
 *   (books.js, dashboard.js) menggunakan fetch() / AJAX — bukan
 *   form submit biasa. Semua response dikembalikan sebagai JSON.
 *
 * AKSI YANG TERSEDIA (via ?action=...):
 *   GET  (tanpa action) → list semua buku (+ filter search & category)
 *   GET  ?action=detail → detail 1 buku berdasarkan ?id=
 *   POST ?action=create → tambah buku baru        [ADMIN ONLY]
 *   POST ?action=update → edit buku yang ada       [ADMIN ONLY]
 *   POST ?action=delete → hapus buku               [ADMIN ONLY]
 *
 * COVER GAMBAR (2 mode):
 *   cover_url   = URL eksternal dari internet
 *   cover_image = file yang di-upload ke /uploads/covers/ (prioritas lebih tinggi)
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

// Path folder penyimpanan cover dan URL prefix-nya untuk browser
define('UPLOAD_DIR',        __DIR__ . '/../uploads/covers/');
define('UPLOAD_URL_PREFIX', '/Project RB/uploads/covers/');

/**
 * uploadCoverImage()
 * Memvalidasi & memindahkan file cover yang di-upload admin.
 * Validasi: tipe MIME (harus gambar) + ukuran maksimal 2 MB.
 * Nama file dibuat unik dengan uniqid() agar tidak tabrakan.
 * @return string|null nama file tersimpan, atau null jika tidak ada upload
 */
function uploadCoverImage() {
    if (empty($_FILES['cover_image']['tmp_name'])) return null;
    $file    = $_FILES['cover_image'];
    $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
    // finfo membaca MIME asli dari ISI file — lebih aman dari cek ekstensi saja
    $finfo   = new finfo(FILEINFO_MIME_TYPE);
    $mime    = $finfo->file($file['tmp_name']);
    if (!in_array($mime, $allowed))
        throw new Exception('Format file tidak didukung. Gunakan JPG, PNG, atau WebP.');
    if ($file['size'] > 2 * 1024 * 1024)
        throw new Exception('Ukuran file melebihi batas 2MB.');
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = 'cover_' . uniqid('', true) . '.' . $ext; // nama unik
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $filename))
        throw new Exception('Gagal menyimpan file gambar.');
    return $filename;
}

/** Hapus file cover dari server saat buku dihapus atau cover diganti */
function deleteCoverImage($filename) {
    if (!$filename) return;
    $path = UPLOAD_DIR . $filename;
    if (file_exists($path)) @unlink($path);
}

// Buat koneksi database sekali di awal, dipakai semua blok di bawah
try {
    $pdo = getConnection();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal.']);
    exit();
}

// ──────────────────────────────────────────────────────────
// GET – Baca data buku (list atau detail)
// ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    // Detail 1 buku — dipanggil oleh detail.php
    if ($action === 'detail') {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) { echo json_encode(['success'=>false,'message'=>'ID tidak valid.']); exit(); }

        // LEFT JOIN reviews untuk mendapatkan rata-rata rating & jumlah ulasan
        $stmt = $pdo->prepare(
            'SELECT b.*, ROUND(AVG(r.rating),1) AS avg_rating, COUNT(r.id) AS review_count
             FROM books b LEFT JOIN reviews r ON b.id = r.book_id
             WHERE b.id = ? GROUP BY b.id'
        );
        $stmt->execute([$id]);
        $book = $stmt->fetch();
        if (!$book) { echo json_encode(['success'=>false,'message'=>'Buku tidak ditemukan.']); exit(); }

        // cover_src = URL siap pakai untuk tag <img> di frontend
        $book['cover_src'] = $book['cover_image']
            ? UPLOAD_URL_PREFIX . $book['cover_image']
            : ($book['cover_url'] ?: null);
        echo json_encode(['success'=>true,'data'=>$book]);
        exit();
    }

    // List semua buku — dipanggil oleh books.js saat halaman books.php dibuka
    $search   = trim($_GET['search']   ?? '');
    $category = trim($_GET['category'] ?? '');

    // "WHERE 1=1" agar kondisi AND di bawah bisa ditambah secara dinamis
    $sql    = 'SELECT b.*, ROUND(AVG(r.rating),1) AS avg_rating, COUNT(r.id) AS review_count
               FROM books b LEFT JOIN reviews r ON b.id = r.book_id WHERE 1=1';
    $params = [];
    if ($search !== '') {
        // LIKE %...% = cari yang MENGANDUNG kata kunci (di judul atau penulis)
        $sql .= ' AND (b.title LIKE ? OR b.author LIKE ?)';
        $params[] = "%{$search}%";
        $params[] = "%{$search}%";
    }
    if ($category !== '') {
        $sql .= ' AND b.category = ?';
        $params[] = $category;
    }
    $sql .= ' GROUP BY b.id ORDER BY b.created_at DESC'; // buku terbaru di atas

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $books = $stmt->fetchAll();

    foreach ($books as &$b) {
        $b['cover_src'] = $b['cover_image']
            ? UPLOAD_URL_PREFIX . $b['cover_image']
            : ($b['cover_url'] ?: null);
    }
    unset($b); // hapus referensi loop

    echo json_encode(['success'=>true,'data'=>$books]);
    exit();
}

// ──────────────────────────────────────────────────────────
// POST: Tambah buku baru [ADMIN ONLY]
// Dipanggil oleh dashboard.js saat form "Tambah Buku" di-submit
// ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'create') {
    requireAdmin(); // redirect + stop jika bukan admin

    $title       = trim($_POST['title']       ?? '');
    $author      = trim($_POST['author']      ?? '');
    $category    = trim($_POST['category']    ?? '');
    $description = trim($_POST['description'] ?? '');
    $cover_url   = trim($_POST['cover_url']   ?? '');

    if (empty($title) || empty($author) || empty($category)) {
        echo json_encode(['success'=>false,'message'=>'Judul, penulis, dan kategori wajib diisi.']);
        exit();
    }
    if ($cover_url !== '' && !filter_var($cover_url, FILTER_VALIDATE_URL)) {
        echo json_encode(['success'=>false,'message'=>'Format URL cover tidak valid.']);
        exit();
    }

    $cover_image = null;
    try { $cover_image = uploadCoverImage(); }
    catch (Exception $e) { echo json_encode(['success'=>false,'message'=>$e->getMessage()]); exit(); }

    $stmt = $pdo->prepare(
        'INSERT INTO books (title,author,category,description,cover_url,cover_image) VALUES (?,?,?,?,?,?)'
    );
    $stmt->execute([$title, $author, $category, $description ?: null, $cover_url ?: null, $cover_image]);

    echo json_encode(['success'=>true,'message'=>"Buku \"{$title}\" berhasil ditambahkan.",'id'=>$pdo->lastInsertId()]);
    exit();
}

// ──────────────────────────────────────────────────────────
// POST: Edit buku [ADMIN ONLY]
// Dipanggil oleh dashboard.js saat form "Edit Buku" di-submit
// ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update') {
    requireAdmin();

    $id          = (int)($_POST['id']          ?? 0);
    $title       = trim($_POST['title']        ?? '');
    $author      = trim($_POST['author']       ?? '');
    $category    = trim($_POST['category']     ?? '');
    $description = trim($_POST['description']  ?? '');
    $cover_url   = trim($_POST['cover_url']    ?? '');

    if (!$id || empty($title) || empty($author) || empty($category)) {
        echo json_encode(['success'=>false,'message'=>'Data tidak lengkap.']); exit();
    }
    if ($cover_url !== '' && !filter_var($cover_url, FILTER_VALIDATE_URL)) {
        echo json_encode(['success'=>false,'message'=>'Format URL cover tidak valid.']); exit();
    }

    // Ambil cover_image lama agar bisa dihapus jika admin upload cover baru
    $stmtCur = $pdo->prepare('SELECT cover_image FROM books WHERE id = ?');
    $stmtCur->execute([$id]);
    $old_cover_image = ($stmtCur->fetch())['cover_image'] ?? null;

    $cover_image = null;
    try { $cover_image = uploadCoverImage(); }
    catch (Exception $e) { echo json_encode(['success'=>false,'message'=>$e->getMessage()]); exit(); }

    if ($cover_image) {
        deleteCoverImage($old_cover_image); // ada file baru → hapus file lama
    } else {
        $cover_image = $old_cover_image;   // tidak ada file baru → pakai yang lama
    }

    $stmt = $pdo->prepare(
        'UPDATE books SET title=?,author=?,category=?,description=?,cover_url=?,cover_image=? WHERE id=?'
    );
    $stmt->execute([$title,$author,$category,$description ?: null,$cover_url ?: null,$cover_image,$id]);

    echo json_encode(['success'=>true,'message'=>"Buku \"{$title}\" berhasil diperbarui."]);
    exit();
}

// ──────────────────────────────────────────────────────────
// POST: Hapus buku [ADMIN ONLY]
// Dipanggil oleh dashboard.js saat tombol hapus diklik dan dikonfirmasi
// Reviews & wishlist yang terkait ikut terhapus via ON DELETE CASCADE di DB
// ──────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {
    requireAdmin();

    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { echo json_encode(['success'=>false,'message'=>'ID tidak valid.']); exit(); }

    $stmtTitle = $pdo->prepare('SELECT title, cover_image FROM books WHERE id = ?');
    $stmtTitle->execute([$id]);
    $book = $stmtTitle->fetch();
    if (!$book) { echo json_encode(['success'=>false,'message'=>'Buku tidak ditemukan.']); exit(); }

    $pdo->prepare('DELETE FROM books WHERE id = ?')->execute([$id]);
    deleteCoverImage($book['cover_image'] ?? null); // hapus file cover dari server

    echo json_encode(['success'=>true,'message'=>"Buku \"{$book['title']}\" dan semua ulasannya berhasil dihapus."]);
    exit();
}

// Fallback jika action tidak dikenali
echo json_encode(['success' => false, 'message' => 'Aksi tidak valid.']);
