<?php
require_once __DIR__ . '/config/session.php';
if(getCurrentUser()){header('Location: /Project RB/index.php');exit();}
$err='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  require_once __DIR__.'/config/database.php';
  $u  = trim($_POST['username'] ?? '');
  $e  = strtolower(trim($_POST['email'] ?? ''));
  $p  = $_POST['password'] ?? '';
  $p2 = $_POST['password2'] ?? '';
  if(!$u||!$e||!$p||!$p2){$err='Semua field wajib diisi.';}
  elseif(strlen($u)<3||strlen($u)>50){$err='Username harus 3–50 karakter.';}
  elseif(!preg_match('/^[a-zA-Z0-9_]+$/',$u)){$err='Username hanya boleh huruf, angka, underscore.';}
  elseif(!filter_var($e,FILTER_VALIDATE_EMAIL)){$err='Format email tidak valid.';}
  elseif(strlen($p)<6){$err='Password minimal 6 karakter.';}
  elseif($p!==$p2){$err='Konfirmasi password tidak cocok.';}
  else{
    try {
      $pdo = getConnection();
      $chkU=$pdo->prepare("SELECT id FROM users WHERE username=?");
      $chkU->execute([$u]);
      if($chkU->fetch()){$err='Username sudah digunakan.';}
      else{
        $chkE=$pdo->prepare("SELECT id FROM users WHERE email=?");
        $chkE->execute([$e]);
        if($chkE->fetch()){$err='Email sudah terdaftar. Silakan login.';}
        else{
          $ins=$pdo->prepare("INSERT INTO users (username,email,password,role) VALUES (?,?,?,'user')");
          $ins->execute([$u,$e,password_hash($p,PASSWORD_BCRYPT)]);
          $success='Akun berhasil dibuat! Silakan sign in.';
        }
      }
    } catch (Exception $ex) {
      error_log('[Readify Register Error] ' . $ex->getMessage());
      $err='Terjadi kesalahan server. Coba lagi nanti.';
    }
  }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Daftar akun gratis di Readify Review dan mulai bagikan ulasan buku favoritmu."/>
  <title>Register – Readify Review</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <link rel="stylesheet" href="/Project RB/css/style.css"/>
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo" style="display:flex;align-items:center;justify-content:center;gap:.4rem"><img src="/Project RB/uploads/logo.png" alt="Readify Logo" style="height:32px;width:auto;object-fit:contain;vertical-align:middle;margin-right:2px;"/> Readify<span>.</span></div>
    <p class="auth-tagline">Bergabung dan mulai review buku favoritmu</p>
    <h2 class="auth-title">Buat Akun Baru</h2>

    <?php if($err): ?>
    <div class="alert" style="background:#fde8e8;border:1px solid #f5c6c6;border-radius:var(--radius);padding:.75rem 1rem;color:var(--danger);font-size:.87rem;margin-bottom:1.2rem">
      <i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($err) ?>
    </div>
    <?php elseif($success): ?>
    <div class="alert" style="background:#d1e7dd;border:1px solid #a3cfbb;border-radius:var(--radius);padding:.75rem 1rem;color:var(--success);font-size:.87rem;margin-bottom:1.2rem">
      <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?> <a href="/Project RB/login.php" style="font-weight:700;color:var(--success)">Sign In</a>
    </div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="mb-3">
        <label class="form-label" for="username">Username <span class="text-danger">*</span></label>
        <div class="input-icon-wrap">
          <i class="bi bi-person input-icon"></i>
          <input type="text" class="form-control" id="username" name="username" placeholder="Min. 3 karakter" required autocomplete="username" value="<?= htmlspecialchars($_POST['username']??'') ?>" maxlength="50"/>
        </div>
        <div class="form-text">Huruf, angka, dan underscore saja.</div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
        <div class="input-icon-wrap">
          <i class="bi bi-envelope input-icon"></i>
          <input type="email" class="form-control" id="email" name="email" placeholder="contoh@email.com" required autocomplete="email" value="<?= htmlspecialchars($_POST['email']??'') ?>" maxlength="100"/>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
        <div class="input-icon-wrap">
          <i class="bi bi-lock input-icon"></i>
          <input type="password" class="form-control" id="password" name="password" placeholder="Min. 6 karakter" required autocomplete="new-password"/>
          <button type="button" class="toggle-pass" onclick="togglePass('password',this)" tabindex="-1"><i class="bi bi-eye-slash"></i></button>
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label" for="password2">Konfirmasi Password <span class="text-danger">*</span></label>
        <div class="input-icon-wrap">
          <i class="bi bi-shield-lock input-icon"></i>
          <input type="password" class="form-control" id="password2" name="password2" placeholder="Ulangi password" required autocomplete="new-password"/>
          <button type="button" class="toggle-pass" onclick="togglePass('password2',this)" tabindex="-1"><i class="bi bi-eye-slash"></i></button>
        </div>
      </div>
      <button type="submit" class="btn-primary-custom w-100 justify-content-center" style="padding:.6rem">
        <i class="bi bi-person-plus me-1"></i>Daftar Sekarang
      </button>
    </form>

    <div class="divider" style="margin:1.4rem 0"></div>
    <p style="text-align:center;font-size:.87rem;color:var(--text-muted)">
      Sudah punya akun? <a href="/Project RB/login.php" style="font-weight:700">Sign In</a>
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
