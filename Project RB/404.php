<?php
require_once __DIR__ . '/config/session.php';
$user = getCurrentUser();
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Halaman tidak ditemukan – Readify Review"/>
  <title>404 – Halaman Tidak Ditemukan | Readify Review</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <link rel="stylesheet" href="/Project RB/css/style.css"/>
  <style>
    .error-page{min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:2rem;background:var(--bg2)}
    .error-code{font-family:'Merriweather',serif;font-size:clamp(5rem,15vw,9rem);font-weight:900;color:var(--primary);line-height:1;opacity:.12;position:absolute;top:50%;left:50%;transform:translate(-50%,-55%);user-select:none;pointer-events:none;z-index:0}
    .error-content{position:relative;z-index:1;max-width:480px}
    .error-icon{font-size:4rem;margin-bottom:1rem;animation:float 3s ease-in-out infinite}
    .error-title{font-family:'Merriweather',serif;font-size:1.75rem;font-weight:700;color:var(--primary);margin-bottom:.5rem}
    .error-desc{color:var(--text-muted);font-size:.95rem;line-height:1.7;margin-bottom:2rem}
    .quick-links{display:flex;flex-wrap:wrap;gap:.75rem;justify-content:center;margin-top:1.5rem}
    .quick-link{display:inline-flex;align-items:center;gap:.4rem;background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:.5rem 1.1rem;font-size:.85rem;color:var(--primary);font-weight:500;transition:all .2s;text-decoration:none}
    .quick-link:hover{border-color:var(--accent);background:var(--accent-light);color:var(--primary)}
    @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="/Project RB/index.php">
      <span class="brand-icon"><img src="/Project RB/uploads/logo.png" alt="Readify Logo" style="height: 28px; width: auto; object-fit: contain; vertical-align: middle; margin-right: 4px;"/></span><span>Readify<span class="brand-accent">.</span></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link" href="/Project RB/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/Project RB/books.php">Books</a></li>
        <li class="nav-item"><a class="nav-link" href="/Project RB/about.php">About</a></li>
        <?php if($user): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($user['username']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="/Project RB/profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
              <li><hr class="dropdown-divider"/></li>
              <li><a class="dropdown-item" href="/Project RB/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/Project RB/login.php">Sign In</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="error-page" style="position:relative">
  <div class="error-code">404</div>
  <div class="error-content">
    <div class="error-icon">📭</div>
    <h1 class="error-title">Halaman Tidak Ditemukan</h1>
    <p class="error-desc">
      Oops! Sepertinya halaman yang kamu cari tidak ada, sudah dipindahkan, atau mungkin URL-nya salah ketik.
    </p>
    <a href="/Project RB/index.php" class="btn-primary-custom justify-content-center">
      <i class="bi bi-house-fill me-1"></i>Kembali ke Beranda
    </a>
    <div class="quick-links">
      <a href="/Project RB/books.php" class="quick-link"><i class="bi bi-book"></i>Katalog Buku</a>
      <a href="/Project RB/about.php" class="quick-link"><i class="bi bi-info-circle"></i>Tentang</a>
      <?php if(!$user): ?>
      <a href="/Project RB/login.php" class="quick-link"><i class="bi bi-box-arrow-in-right"></i>Sign In</a>
      <?php else: ?>
      <a href="/Project RB/profile.php" class="quick-link"><i class="bi bi-person"></i>Profile</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<footer>
  <div class="container">
    <div class="footer-inner">
      <div class="footer-brand" style="display:flex;align-items:center;gap:.4rem"><img src="/Project RB/uploads/logo.png" alt="Readify Logo" style="height:24px;width:auto;object-fit:contain;vertical-align:middle;margin-right:2px;"/> <span>Readify</span> Review</div>
      <div class="footer-links">
        <a href="/Project RB/books.php">Books</a>
        <a href="/Project RB/about.php">About</a>
        <a href="/Project RB/index.php">Home</a>
      </div>
      <p style="margin:0;font-size:.8rem">© <?= date('Y') ?> Readify Review · Project Portofolio SMK RPL</p>
    </div>
  </div>
</footer>

<div id="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/Project RB/js/app.js"></script>
</body>
</html>
