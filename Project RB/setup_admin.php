<?php
/**
 * setup_admin.php – Halaman Setup Akun Admin Pertama Kali
 * ══════════════════════════════════════════════════════════
 * PERAN FILE INI:
 *   Menyediakan antarmuka web untuk membuat akun admin default
 *   ke dalam database. File ini hanya dijalankan SATU KALI saat
 *   pertama kali project di-deploy ke server baru.
 *
 * CARA KERJA:
 *   1. Admin membuka URL: /Project RB/setup_admin.php di browser
 *   2. Isi form dengan username, email, dan password admin
 *   3. Klik submit → data disimpan ke tabel users dengan role='admin'
 *   4. Setelah berhasil, file ini HARUS DIHAPUS dari server
 *
 * KEAMANAN:
 *   File ini sangat berbahaya jika dibiarkan di server karena
 *   siapa pun bisa mengaksesnya dan membuat akun admin.
 *   Oleh karena itu ditampilkan peringatan menonjol di halamannya.
 *
 * ⚠️  HAPUS FILE INI setelah admin berhasil dibuat!
 */

// Hanya butuh koneksi database — tidak perlu session karena belum ada user yang login
require_once __DIR__ . '/config/database.php';

// ── Konfigurasi Admin Default ──────────────────────────────
// Ganti nilai di bawah sesuai kebutuhan sebelum dijalankan
$adminUsername = 'admin';
$adminEmail    = 'admin@readify.com';
$adminPassword = 'admin123';     // ← Ganti setelah pertama login!
// ──────────────────────────────────────────────────────────

// Variabel status: apakah ini request POST dan apakah berhasil?
$isPost  = $_SERVER['REQUEST_METHOD'] === 'POST';
$message = '';
$success = false;

if ($isPost) {
    // Ambil data dari form, fallback ke nilai default jika kosong
    $adminUsername = trim($_POST['username'] ?? $adminUsername);
    $adminEmail    = strtolower(trim($_POST['email']    ?? $adminEmail));
    $adminPassword = $_POST['password'] ?? $adminPassword;

    // Validasi sederhana sebelum menyimpan ke database
    if (!$adminUsername || !$adminEmail || !$adminPassword) {
        $message = 'Semua field wajib diisi.';
    } elseif (strlen($adminPassword) < 6) {
        $message = 'Password minimal 6 karakter.';
    } else {
        try {
            $pdo  = getConnection();
            $hash = password_hash($adminPassword, PASSWORD_BCRYPT); // Hash password sebelum disimpan

            // INSERT IGNORE: jika username/email sudah ada, tidak error tapi juga tidak insert
            $stmt = $pdo->prepare(
                "INSERT IGNORE INTO users (username, email, password, role)
                 VALUES (?, ?, ?, 'admin')"   // role='admin' agar bisa akses dashboard
            );
            $stmt->execute([$adminUsername, $adminEmail, $hash]);

            if ($pdo->lastInsertId()) {
                $success = true;
                $message = "Akun admin <strong>{$adminUsername}</strong> berhasil dibuat!";
            } else {
                $message = "Username atau email sudah terdaftar. Cek database atau gunakan nama lain.";
            }
        } catch (Exception $e) {
            $message = 'Error: ' . htmlspecialchars($e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Setup Admin – Readify Review</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <link rel="stylesheet" href="/Project RB/css/style.css"/>
  <style>
    body { background: #f5f0e8; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    .setup-card { background: #fff; border: 1px solid #e0d8cc; border-radius: 12px; padding: 2.5rem; max-width: 460px; width: 100%; box-shadow: 0 4px 24px rgba(44,26,14,.10); }
    .setup-logo { font-size: 2rem; text-align: center; margin-bottom: .25rem; }
    .setup-title { font-family: 'Merriweather', serif; font-size: 1.3rem; font-weight: 700; color: #2c1a0e; text-align: center; margin-bottom: .25rem; }
    .setup-subtitle { font-size: .82rem; color: #9a8a7a; text-align: center; margin-bottom: 1.75rem; }
    .warn-box { background: #fff8e1; border: 1px solid #ffe082; border-radius: 8px; padding: .85rem 1rem; font-size: .84rem; color: #795548; margin-bottom: 1.5rem; }
    .success-box { background: #e8f5e9; border: 1px solid #a5d6a7; border-radius: 8px; padding: 1.25rem; font-size: .9rem; color: #2e7d32; margin-bottom: 1.5rem; }
    .error-box { background: #fde8e8; border: 1px solid #f5c6c6; border-radius: 8px; padding: .85rem 1rem; font-size: .84rem; color: #c0392b; margin-bottom: 1.25rem; }
    .delete-warn { background: #fff3e0; border: 1px solid #ffb74d; border-radius: 8px; padding: 1rem; font-size: .84rem; color: #e65100; margin-top: 1.25rem; text-align: center; }
  </style>
</head>
<body>
<div class="setup-card">
  <div class="setup-logo">⚙️</div>
  <div class="setup-title">Setup Admin – Readify</div>
  <div class="setup-subtitle">Jalankan sekali untuk membuat akun admin default</div>

  <div class="warn-box">
    <i class="bi bi-shield-exclamation me-2"></i>
    <strong>Perhatian:</strong> File ini hanya untuk setup awal. <strong>Hapus file ini</strong> dari server setelah admin berhasil dibuat!
  </div>

  <?php if ($success): ?>
    <div class="success-box">
      <i class="bi bi-check-circle-fill me-2"></i><?= $message ?>
      <br><br>
      <strong>Username:</strong> <?= htmlspecialchars($adminUsername) ?><br>
      <strong>Password:</strong> <?= htmlspecialchars($adminPassword) ?><br>
    </div>
    <a href="/Project RB/login.php" class="btn-primary-custom w-100 justify-content-center" style="display:flex;padding:.65rem">
      <i class="bi bi-box-arrow-in-right me-2"></i>Login Sekarang
    </a>
    <div class="delete-warn">
      <i class="bi bi-trash me-1"></i>
      Jangan lupa <strong>hapus file <code>setup_admin.php</code></strong> dari server!
    </div>

  <?php else: ?>
    <?php if ($message): ?>
    <div class="error-box"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="mb-3">
        <label class="form-label" for="sa_username">Username Admin <span class="text-danger">*</span></label>
        <div class="input-icon-wrap">
          <i class="bi bi-person input-icon"></i>
          <input type="text" class="form-control" id="sa_username" name="username"
                 value="<?= htmlspecialchars($_POST['username'] ?? $adminUsername) ?>"
                 required maxlength="50"/>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="sa_email">Email Admin <span class="text-danger">*</span></label>
        <div class="input-icon-wrap">
          <i class="bi bi-envelope input-icon"></i>
          <input type="email" class="form-control" id="sa_email" name="email"
                 value="<?= htmlspecialchars($_POST['email'] ?? $adminEmail) ?>"
                 required maxlength="100"/>
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label" for="sa_password">Password <span class="text-danger">*</span></label>
        <div class="input-icon-wrap">
          <i class="bi bi-lock input-icon"></i>
          <input type="password" class="form-control" id="sa_password" name="password"
                 placeholder="Min. 6 karakter" required minlength="6"/>
          <button type="button" class="toggle-pass" onclick="const i=document.getElementById('sa_password');i.type=i.type==='password'?'text':'password'" tabindex="-1">
            <i class="bi bi-eye-slash"></i>
          </button>
        </div>
        <div class="form-text">Ganti password ini setelah pertama kali login.</div>
      </div>
      <button type="submit" class="btn-primary-custom w-100 justify-content-center" style="padding:.65rem">
        <i class="bi bi-person-plus me-2"></i>Buat Akun Admin
      </button>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
