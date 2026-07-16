<?php
require_once __DIR__ . '/config/session.php';
if(getCurrentUser()){header('Location: /Project RB/index.php');exit();}
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  require_once __DIR__.'/config/database.php';
  $identifier = trim($_POST['username'] ?? '');
  $p = $_POST['password'] ?? '';
  if (!$identifier || !$p) {
    $err = 'Username/email dan password wajib diisi.';
  } else {
    try {
      $pdo = getConnection();
      // Support login dengan username ATAU email
      $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
      $stmt->execute([$identifier, $identifier]);
      $row = $stmt->fetch();
      if ($row && password_verify($p, $row['password'])) {
        // Regenerate sebelum set session (mencegah session fixation)
        session_regenerate_id(true);
        $_SESSION['user_id']  = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['email']    = $row['email'] ?? '';
        $_SESSION['role']     = $row['role'];
        $redirect = ($row['role'] === 'admin') ? '/Project RB/dashboard.php' : '/Project RB/index.php';
        header('Location: ' . $redirect);
        exit();
      } else {
        $err = 'Username/email atau password salah.';
      }
    } catch (Exception $e) {
      error_log('[Readify Login Error] ' . $e->getMessage());
      $err = 'Terjadi kesalahan server. Coba lagi nanti.';
    }
  }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign In – Readify Review</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <link rel="stylesheet" href="/Project RB/css/style.css"/>
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo" style="display:flex;align-items:center;justify-content:center;gap:.4rem"><img src="/Project RB/uploads/logo.png" alt="Readify Logo" style="height:32px;width:auto;object-fit:contain;vertical-align:middle;margin-right:2px;"/> Readify<span>.</span></div>
    <p class="auth-tagline">Platform Review Buku Terbaik</p>
    <h2 class="auth-title">Sign In to Your Account</h2>

    <?php if($err): ?>
    <div class="alert" style="background:#fde8e8;border:1px solid #f5c6c6;border-radius:var(--radius);padding:.75rem 1rem;color:var(--danger);font-size:.87rem;margin-bottom:1.2rem">
      <i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($err) ?>
    </div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="mb-3">
        <label class="form-label" for="username">Username atau Email</label>
        <div class="input-icon-wrap">
          <i class="bi bi-person input-icon"></i>
          <input type="text" class="form-control" id="username" name="username" placeholder="Username atau email" required autocomplete="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"/>
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label" for="password">Password</label>
        <div class="input-icon-wrap">
          <i class="bi bi-lock input-icon"></i>
          <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password"/>
          <button type="button" class="toggle-pass" onclick="togglePass('password',this)" tabindex="-1">
            <i class="bi bi-eye-slash"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn-primary-custom w-100 justify-content-center" style="padding:.6rem">
        <i class="bi bi-box-arrow-in-right me-1"></i>Sign In
      </button>
    </form>

    <div class="divider" style="margin:1.4rem 0"></div>
    <p style="text-align:center;font-size:.87rem;color:var(--text-muted)">
      Belum punya akun? <a href="/Project RB/register.php" style="font-weight:700">Daftar Gratis</a>
    </p>
    <p style="text-align:center;font-size:.82rem;margin-top:.5rem">
      <a href="/Project RB/index.php" style="color:var(--text-muted)"><i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda</a>
    </p>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass(id,btn){
  const i=document.getElementById(id);
  if(i.type==='password'){i.type='text';btn.innerHTML='<i class="bi bi-eye"></i>';}
  else{i.type='password';btn.innerHTML='<i class="bi bi-eye-slash"></i>';}
}
</script>
</body>
</html>
