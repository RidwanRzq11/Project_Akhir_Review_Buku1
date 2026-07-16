<?php
require_once __DIR__ . '/config/session.php';
$user = getCurrentUser();

// Baca hero image dari settings
$_settingsFile = __DIR__ . '/config/site_settings.json';
$_settings     = (file_exists($_settingsFile) && ($__s = json_decode(file_get_contents($_settingsFile), true)) && is_array($__s))
                 ? $__s
                 : [];
$heroImage = htmlspecialchars($_settings['hero_image'] ?? '/Project RB/uploads/hero_cozy.png');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Readify Review – Temukan, baca, dan bagikan ulasan buku favoritmu. Platform review buku terbaik."/>
  <title>Readify Review – Discover Your Next Favorite Book</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <link rel="stylesheet" href="/Project RB/css/style.css"/>
  <style>
    /* ══════════════════════════════════════════════════════════
       COZY HERO – Premium & Modern Warm Library Redesign
    ══════════════════════════════════════════════════════════ */
    .hero-cozy {
      background: linear-gradient(180deg, var(--bg) 0%, var(--bg2) 100%);
      overflow: hidden;
      position: relative;
      border-bottom: 1px solid rgba(74, 44, 29, 0.05);
    }
    .hero-cozy-wrap {
      display: flex;
      align-items: center;
      min-height: 560px;
    }

    /* ── Left panel: text ─────────────────────────────────── */
    .hero-cozy-left {
      flex: 1 1 50%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 80px 60px 80px 0;
    }
    .hero-cozy-badge {
      display: inline-flex;
      align-items: center;
      gap: .5rem;
      background: rgba(163, 177, 138, 0.16);
      color: var(--primary);
      border: 1px solid rgba(163, 177, 138, 0.35);
      border-radius: 30px;
      padding: .4rem 1.1rem;
      font-size: .8rem;
      font-weight: 700;
      letter-spacing: .02em;
      margin-bottom: 1.5rem;
      width: fit-content;
      font-family: 'Plus Jakarta Sans', sans-serif;
      box-shadow: 0 2px 10px rgba(163, 177, 138, 0.05);
    }
    .hero-cozy-badge i {
      color: var(--primary-hover);
    }
    .hero-cozy-title {
      font-family: 'Fraunces', serif;
      font-size: clamp(2.2rem, 4.2vw, 3.4rem);
      font-weight: 850;
      color: var(--primary);
      line-height: 1.15;
      margin-bottom: 1.25rem;
      letter-spacing: -.6px;
    }
    .hero-cozy-title em {
      color: var(--primary-hover);
      font-style: italic;
      font-weight: 400;
      position: relative;
      display: inline-block;
    }
    .hero-cozy-title em::after {
      content: '';
      position: absolute;
      bottom: 4px;
      left: 0;
      width: 100%;
      height: 6px;
      background: rgba(163, 177, 138, 0.3);
      z-index: -1;
      border-radius: 4px;
    }
    .hero-cozy-sub {
      font-size: 1.05rem;
      color: var(--text-muted);
      max-width: 460px;
      line-height: 1.8;
      margin-bottom: 2rem;
      font-weight: 500;
    }
    .hero-cozy-actions {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      margin-bottom: 2.5rem;
    }
    .btn-cozy-primary {
      display: inline-flex;
      align-items: center;
      gap: .5rem;
      background: var(--primary);
      color: #FAF6F0 !important;
      border: 2px solid var(--primary);
      border-radius: var(--radius-sm);
      padding: .75rem 1.65rem;
      font-size: .9rem;
      font-weight: 700;
      cursor: pointer;
      text-decoration: none !important;
      transition: all var(--transition);
      font-family: 'Plus Jakarta Sans', sans-serif;
      box-shadow: 0 4px 14px rgba(74, 44, 29, 0.15);
    }
    .btn-cozy-primary:hover {
      background: var(--primary-hover);
      border-color: var(--primary-hover);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(74, 44, 29, 0.25);
    }
    .btn-cozy-outline {
      display: inline-flex;
      align-items: center;
      gap: .5rem;
      background: transparent;
      color: var(--primary) !important;
      border: 2px solid var(--primary);
      border-radius: var(--radius-sm);
      padding: .72rem 1.65rem;
      font-size: .9rem;
      font-weight: 700;
      cursor: pointer;
      text-decoration: none !important;
      transition: all var(--transition);
      font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .btn-cozy-outline:hover {
      background: var(--primary);
      color: #FAF6F0 !important;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(74, 44, 29, 0.15);
    }

    /* ── Statistics Cards Grid ─────────────────────────────── */
    .hero-cozy-stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.25rem;
      padding-top: 2rem;
      border-top: 1px solid rgba(74, 44, 29, 0.08);
      width: 100%;
    }
    .hero-cozy-stat-card {
      background: rgba(247, 241, 232, 0.55);
      border: 1px solid rgba(74, 44, 29, 0.06);
      border-radius: 20px;
      padding: 1rem 1.15rem;
      display: flex;
      align-items: center;
      gap: .8rem;
      box-shadow: var(--shadow);
      transition: all var(--transition);
    }
    .hero-cozy-stat-card:hover {
      transform: translateY(-3px);
      background: rgba(247, 241, 232, 0.95);
      box-shadow: var(--shadow-md);
      border-color: var(--accent);
    }
    .hero-cozy-stat-icon {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: rgba(163, 177, 138, 0.15);
      color: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.15rem;
      flex-shrink: 0;
      transition: all var(--transition);
    }
    .hero-cozy-stat-card:hover .hero-cozy-stat-icon {
      background: var(--accent);
      color: var(--primary);
    }
    .hero-cozy-stat-info {
      display: flex;
      flex-direction: column;
    }
    .hero-cozy-stat-info strong {
      font-size: 1.45rem;
      font-weight: 800;
      color: var(--primary);
      font-family: 'Fraunces', serif;
      line-height: 1.1;
    }
    .hero-cozy-stat-info span {
      font-size: .75rem;
      color: var(--text-muted);
      font-weight: 600;
      letter-spacing: .02em;
      margin-top: .15rem;
    }

    /* ── Right panel: blob + image ────────────────────────── */
    .hero-cozy-right {
      flex: 0 0 50%;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 0 40px 40px;
    }
    .hero-cozy-bg-pattern {
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 75% 30%, rgba(163, 177, 138, 0.18) 0%, transparent 65%),
                  radial-gradient(circle at 25% 75%, rgba(107, 68, 35, 0.06) 0%, transparent 55%);
    }
    .hero-cozy-image-container {
      position: relative;
      width: 100%;
      max-width: 440px;
      aspect-ratio: 4 / 3.6;
      z-index: 2;
    }
    .hero-cozy-backdrop-shape {
      position: absolute;
      inset: -12px -12px 12px 12px;
      background: linear-gradient(135deg, rgba(163, 177, 138, 0.28) 0%, rgba(74, 44, 29, 0.08) 100%);
      border-radius: 36px 90px 36px 36px;
      z-index: 1;
      transition: all var(--transition);
    }
    .hero-cozy-image-container:hover .hero-cozy-backdrop-shape {
      transform: translate(-6px, 6px) scale(1.02);
    }
    .hero-cozy-img-wrapper {
      position: relative;
      width: 100%;
      height: 100%;
      border-radius: 28px;
      overflow: hidden;
      box-shadow: 0 15px 40px rgba(74, 44, 29, 0.15);
      border: 4px solid #fff;
      z-index: 2;
    }
    .hero-cozy-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    .hero-cozy-image-container:hover .hero-cozy-img {
      transform: scale(1.03);
    }

    /* Floating badges & elements */
    .floating-element {
      position: absolute;
      z-index: 3;
      animation: float 4s ease-in-out infinite;
      pointer-events: none;
      filter: drop-shadow(0 6px 16px rgba(74, 44, 29, 0.1));
    }
    .floating-sparkle-1 {
      top: 10%;
      right: 2%;
      color: var(--accent);
      font-size: 1.4rem;
      animation-delay: 0.5s;
    }
    .floating-sparkle-2 {
      bottom: 25%;
      left: -8%;
      color: var(--primary-hover);
      font-size: 1rem;
      animation-delay: 2s;
    }
    .floating-book {
      bottom: 8%;
      left: -6%;
      background: #fff;
      padding: .6rem 1rem;
      border-radius: 18px;
      border: 1px solid rgba(74, 44, 29, 0.06);
      display: flex;
      align-items: center;
      gap: .5rem;
      font-size: .8rem;
      font-weight: 700;
      color: var(--primary);
      animation-delay: 1.2s;
    }
    .floating-book i {
      color: var(--accent);
      font-size: 1.05rem;
    }
    .floating-badge {
      top: 45%;
      right: -8%;
      background: var(--primary);
      color: #FAF6F0;
      padding: .5rem 1rem;
      border-radius: 50px;
      font-size: .75rem;
      font-weight: 800;
      letter-spacing: .03em;
      animation-delay: 1.8s;
      border: 1px solid rgba(250, 246, 240, 0.2);
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-8px) rotate(1.5deg); }
    }

    /* ── Responsive ───────────────────────────────────────── */
    @media (max-width: 991px) {
      .hero-cozy-left { padding: 60px 30px 60px 0; }
      .hero-cozy-right { padding-left: 20px; }
      .hero-cozy-stats { gap: .85rem; }
      .hero-cozy-stat-card { padding: .85rem; gap: .6rem; }
      .hero-cozy-stat-info strong { font-size: 1.25rem; }
      .floating-badge { right: -4%; }
    }
    @media (max-width: 767px) {
      .hero-cozy-wrap { flex-direction: column; min-height: auto; }
      .hero-cozy-left { flex: none; padding: 50px 0 35px; }
      .hero-cozy-right { flex: none; width: 100%; height: 350px; padding: 20px 0 10px 0; }
      .hero-cozy-image-container { aspect-ratio: auto; height: 100%; }
      .hero-cozy-stats { grid-template-columns: 1fr; gap: .8rem; }
      .floating-book { left: 4%; bottom: 6%; }
      .floating-badge { right: 4%; top: 12%; }
    }
    @media (max-width: 480px) {
      .hero-cozy-title { font-size: 1.85rem; }
      .hero-cozy-right { height: 280px; }
    }

    /* ══════════════════════════════════════════════════════════
       SECTION CARI KATEGORI – Premium Overhaul
    ══════════════════════════════════════════════════════════ */
    .section-kategori-cozy {
      background: linear-gradient(180deg, #FAF6F0 0%, #F7F1E8 100%) !important;
      position: relative;
      overflow: hidden;
      padding: 5.5rem 0 !important; /* Premium whitespace */
      border-bottom: 1px solid rgba(74, 44, 29, 0.05);
    }
    
    /* Low opacity elegant book pattern texture */
    .section-kategori-cozy::before {
      content: '';
      position: absolute;
      inset: 0;
      opacity: 0.025; /* Subtle background pattern */
      pointer-events: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='90' viewBox='0 0 60 90'%3E%3Cpath d='M30 0L0 30h15v60h30V30h15L30 0zM15 45h6v30h-6V45zm24 0h6v30h-6V45z' fill='%234a2c1d'/%3E%3C/svg%3E");
      background-size: 40px 60px;
    }
    
    .section-kategori-cozy .container {
      position: relative;
      z-index: 2;
    }
    
    .kategori-title {
      font-family: 'Fraunces', serif !important;
      font-size: clamp(2rem, 3.5vw, 2.6rem) !important;
      font-weight: 850 !important;
      color: #4A2C1D !important;
      margin-bottom: 0.65rem !important; /* Consistent and balanced margin */
      letter-spacing: -0.6px !important;
      line-height: 1.25 !important;
    }
    
    /* Elegant gradient divider */
    .kategori-divider {
      width: 60px !important;
      height: 3px !important;
      background: linear-gradient(90deg, #4A2C1D 0%, #C8A96B 100%) !important;
      border-radius: 50px !important;
      margin: 0 auto 1.4rem auto !important; /* Spacing between line and description */
    }
    
    .kategori-sub {
      color: #7A6A5A !important; /* Muted brown-grey */
      font-size: 1.05rem !important;
      font-weight: 500 !important;
      max-width: 500px !important;
      margin: 0 auto 2rem auto !important; /* Spacing between description and button */
      line-height: 1.7 !important;
    }
    
    /* Elegant modern Category Button */
    .kategori-btn {
      display: inline-flex !important;
      align-items: center !important;
      gap: 0.65rem !important;
      background: #4A2C1D !important;
      color: #FAF6F0 !important;
      border: none !important;
      border-radius: 15px !important; /* Modern border radius 14-16px */
      padding: 0.85rem 2.2rem !important; /* Balanced vertical & horizontal padding */
      font-size: 0.95rem !important;
      font-weight: 700 !important;
      cursor: pointer !important;
      box-shadow: 0 6px 18px rgba(74, 44, 29, 0.12) !important;
      transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
      font-family: 'Plus Jakarta Sans', sans-serif !important;
      text-decoration: none !important;
    }
    
    .kategori-btn i {
      font-size: 1.15rem !important; /* Balanced larger search icon */
      transition: transform 0.3s ease !important;
    }
    
    .kategori-btn:hover {
      background: #6B4423 !important; /* Coffee brown */
      color: #FAF6F0 !important;
      transform: translateY(-3px) !important; /* TranslateY upward */
      box-shadow: 0 10px 25px rgba(74, 44, 29, 0.22) !important; /* Stronger shadow */
    }
    
    .kategori-btn:hover i {
      transform: scale(1.1) rotate(5deg) !important;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="/Project RB/index.php">
      <span class="brand-icon"><img src="/Project RB/uploads/logo.png" alt="Readify Logo" style="height: 28px; width: auto; object-fit: contain; vertical-align: middle; margin-right: 4px;"/></span>
      <span>Readify<span class="brand-accent">.</span></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <div class="navbar-search d-none d-md-block">
        <i class="bi bi-search"></i>
        <input type="text" id="navSearch" placeholder="Cari judul atau penulis..."
               onkeydown="if(event.key==='Enter') location.href='/Project RB/books.php?q='+encodeURIComponent(this.value)"/>
      </div>
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link active" href="/Project RB/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/Project RB/books.php">Books</a></li>
        <li class="nav-item"><a class="nav-link" href="/Project RB/about.php">About</a></li>
        <?php if ($user): ?>
          <?php if ($user['role']==='admin'): ?>
          <li class="nav-item"><a class="nav-link" href="/Project RB/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
          <?php endif; ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($user['username']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="/Project RB/profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
              <li><a class="dropdown-item" href="/Project RB/wishlist.php"><i class="bi bi-bookmark-heart me-2"></i>Wishlist</a></li>
              <li><span class="dropdown-item-text"><span class="<?= $user['role']==='admin'?'badge-admin':'badge-user' ?>"><?= $user['role'] ?></span></span></li>
              <li><hr class="dropdown-divider"/></li>
              <li><a class="dropdown-item" href="/Project RB/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/Project RB/login.php">Sign In</a></li>
          <li class="nav-item"><a href="/Project RB/register.php" class="btn-accent ms-1" style="padding:.38rem 1.05rem;font-size:.82rem">Join Free</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- ══ COZY HERO ══════════════════════════════════════════════ -->
<section class="hero-cozy">
  <div class="container-fluid px-0">
    <div class="hero-cozy-wrap">

      <!-- LEFT: Text Content & Statistics -->
      <div class="hero-cozy-left" style="padding-left:max(24px, calc((100vw - 1140px) / 2 + 12px))">
        <div class="hero-cozy-badge">
          <i class="bi bi-bookmark-star-fill"></i> Platform Review Buku #1 Indonesia
        </div>
        <h1 class="hero-cozy-title">
          Discover Your Next<br/>
          <em>Favorite Book</em>
        </h1>
        <p class="hero-cozy-sub">
          Baca ulasan jujur dari komunitas, beri rating bintangmu,
          dan temukan buku yang tepat untukmu di Readify.
        </p>
        <div class="hero-cozy-actions">
          <a href="/Project RB/books.php" class="btn-cozy-primary">
            <i class="bi bi-grid-fill"></i>Explore Books
          </a>
          <?php if (!$user): ?>
          <a href="/Project RB/register.php" class="btn-cozy-outline">
            <i class="bi bi-person-plus-fill"></i>Daftar Gratis
          </a>
          <?php endif; ?>
        </div>
        
        <!-- Restructured Premium Stats Cards -->
        <div class="hero-cozy-stats">
          <div class="hero-cozy-stat-card">
            <div class="hero-cozy-stat-icon">
              <i class="bi bi-book-half"></i>
            </div>
            <div class="hero-cozy-stat-info">
              <strong id="stat-books">–</strong>
              <span>Buku Tersedia</span>
            </div>
          </div>
          <div class="hero-cozy-stat-card">
            <div class="hero-cozy-stat-icon">
              <i class="bi bi-chat-left-heart-fill"></i>
            </div>
            <div class="hero-cozy-stat-info">
              <strong id="stat-reviews">–</strong>
              <span>Total Ulasan</span>
            </div>
          </div>
          <div class="hero-cozy-stat-card">
            <div class="hero-cozy-stat-icon">
              <i class="bi bi-star-fill" style="color:var(--star)"></i>
            </div>
            <div class="hero-cozy-stat-info">
              <strong id="stat-avg">–</strong>
              <span>Avg Rating</span>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT: Layered visual showcase with floating details -->
      <div class="hero-cozy-right d-none d-md-flex">
        <div class="hero-cozy-bg-pattern"></div>
        <div class="hero-cozy-image-container">
          <div class="hero-cozy-backdrop-shape"></div>
          <div class="hero-cozy-img-wrapper">
            <img
              src="<?= $heroImage ?>"
              class="hero-cozy-img"
              alt="Cozy book stack with mug and plant"
              loading="eager"
              id="heroImgDisplay"
            />
          </div>
          
          <!-- Elegant floating accents -->
          <div class="floating-element floating-sparkle-1">
            <i class="bi bi-sparkles"></i>
          </div>
          <div class="floating-element floating-sparkle-2">
            <i class="bi bi-star-fill" style="color:var(--star)"></i>
          </div>
          <div class="floating-element floating-book">
            <i class="bi bi-journal-check"></i>
            <span>100% Honest Review</span>
          </div>
          <div class="floating-element floating-badge">
            <span>#1 Literary Hub</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- POPULAR BOOKS -->
<section class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-1 flex-wrap gap-2">
      <div>
        <h2 class="section-title">Buku Terpopuler</h2>
        <div class="section-divider"></div>
      </div>
      <a href="/Project RB/books.php" class="btn-outline-custom" style="padding:.38rem 1.1rem;font-size:.82rem">
        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>
    <p class="section-sub">Buku dengan rating dan ulasan terbanyak dari komunitas</p>
    <div class="row g-3" id="latest-books">
      <?php for($i=0;$i<4;$i++): ?>
      <div class="col-6 col-sm-4 col-md-3">
        <div class="book-card">
          <div class="book-cover-wrap skeleton" style="height:195px"></div>
          <div class="book-body">
            <div class="skeleton mb-2" style="height:13px;width:80%"></div>
            <div class="skeleton" style="height:11px;width:55%"></div>
          </div>
        </div>
      </div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="section-kategori-cozy" id="section-kategori">
  <div class="container text-center">
    <h2 class="kategori-title">Cari Kategori</h2>
    <div class="kategori-divider"></div>
    <p class="kategori-sub">Temukan buku-buku terbaik berdasarkan kategori favoritmu</p>
    <a href="/Project RB/books.php" class="kategori-btn">
      <i class="bi bi-search"></i>Cari Kategori
    </a>
  </div>
</section>

<!-- WHY READIFY (guest only) -->
<?php if(!$user): ?>
<section class="py-5">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-md-6">
        <h2 class="section-title">Bergabung dengan Komunitas Pembaca</h2>
        <div class="section-divider"></div>
        <p style="color:var(--text-muted);font-size:.95rem;line-height:1.85">
          Readify adalah platform review buku yang membantu kamu menemukan buku terbaik berdasarkan ulasan jujur komunitas. Daftar gratis dan mulai berbagi petualangan membacamu!
        </p>
        <ul style="list-style:none;padding:0;margin:1.3rem 0">
          <?php foreach(['Beri rating & ulasan buku favorit','Temukan ulasan jujur dari berbagai genre','Lihat rekomendasi buku terbaik komunitas'] as $f): ?>
          <li style="padding:.42rem 0;font-size:.92rem;font-weight:600;color:var(--primary);display:flex;align-items:center;gap:.6rem"><i class="bi bi-check-circle-fill" style="color:var(--success);font-size:1.1rem"></i><?= $f ?></li>
          <?php endforeach; ?>
        </ul>
        <a href="/Project RB/register.php" class="btn-primary-custom mt-2"><i class="bi bi-person-plus-fill me-1"></i>Daftar Sekarang</a>
      </div>
      <div class="col-md-6">
        <div style="background:linear-gradient(135deg, var(--bg2) 0%, var(--bg3) 100%); border:1px solid rgba(74,44,29,0.06); border-radius:28px; padding:3.5rem 2rem; position:relative; overflow:hidden; box-shadow:var(--shadow-md)">
          <div style="position:absolute; top:-25px; right:-25px; font-size:10rem; opacity:0.07; line-height:1; pointer-events:none; font-family:'Fraunces', serif">📖</div>
          
          <!-- Mini Review Card 1 -->
          <div class="d-flex gap-3 align-items-center mb-4 bg-white p-3 rounded-4 shadow-sm" style="border:1px solid rgba(74,44,29,0.04); transform: rotate(-1.5deg); max-width: 90%; border-radius:18px;">
            <div class="avatar" style="width:38px; height:38px; border-radius:50%; background:var(--accent); color:var(--primary); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:.85rem">A</div>
            <div>
              <div style="font-weight:700; font-size:.85rem; color:var(--primary); line-height:1.2">Aria Wijaya</div>
              <div style="font-size:.72rem; color:var(--star)"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              <div style="font-size:.8rem; color:var(--text-muted); line-height:1.45; margin-top:.15rem">"Review-review di sini sangat membantu saya memilih novel berikutnya!"</div>
            </div>
          </div>
          
          <!-- Mini Review Card 2 -->
          <div class="d-flex gap-3 align-items-center bg-white p-3 rounded-4 shadow-sm ms-auto" style="border:1px solid rgba(74,44,29,0.04); transform: rotate(1deg); max-width: 90%; border-radius:18px;">
            <div class="avatar" style="width:38px; height:38px; border-radius:50%; background:var(--primary); color:#FAF6F0; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:.85rem">S</div>
            <div>
              <div style="font-weight:700; font-size:.85rem; color:var(--primary); line-height:1.2">Sarah F.</div>
              <div style="font-size:.72rem; color:var(--star)"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              <div style="font-size:.8rem; color:var(--text-muted); line-height:1.45; margin-top:.15rem">"Suka sekali dengan desain barunya yang hangat dan estetik."</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="footer-inner">
      <div class="footer-brand" style="display:flex;align-items:center;gap:.4rem"><img src="/Project RB/uploads/logo.png" alt="Readify Logo" style="height:24px;width:auto;object-fit:contain;vertical-align:middle;margin-right:2px;"/> <span>Readify</span> Review</div>
      <div class="footer-links">
        <a href="/Project RB/books.php">Books</a>
        <a href="/Project RB/login.php">Sign In</a>
        <a href="/Project RB/register.php">Register</a>
      </div>
      <p style="margin:0;font-size:.8rem">© <?= date('Y') ?> Readify Review · Project Portofolio SMK RPL</p>
    </div>
  </div>
</footer>

<div id="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/Project RB/js/app.js"></script>
<script>
function escHtml(s){const d=document.createElement('div');d.textContent=s||'';return d.innerHTML}
(async()=>{
  const res=await apiFetch('/Project RB/api/books.php');
  if(!res.success)return;
  const books=res.data;
  document.getElementById('stat-books').textContent=books.length;
  const rv=books.reduce((s,b)=>s+parseInt(b.review_count||0),0);
  document.getElementById('stat-reviews').textContent=rv;
  const rated=books.filter(b=>parseFloat(b.avg_rating)>0);
  document.getElementById('stat-avg').textContent=rated.length?(rated.reduce((s,b)=>s+parseFloat(b.avg_rating),0)/rated.length).toFixed(1):'–';
  const sorted=[...books].sort((a,b)=>(parseFloat(b.avg_rating)||0)-(parseFloat(a.avg_rating)||0)).slice(0,4);
  const grid=document.getElementById('latest-books');
  if(sorted.length){
    grid.innerHTML=sorted.map(b=>{
      const cs=b.cover_src||b.cover_url||null;
      const avg=parseFloat(b.avg_rating||0);
      return `
      <div class="col-6 col-sm-4 col-md-3">
        <div class="book-card" onclick="location.href='/Project RB/detail.php?id=${b.id}'" role="button" tabindex="0">
          <div class="book-cover-wrap">
            ${cs?`<img src="${escHtml(cs)}" class="book-cover" alt="${escHtml(b.title)}" loading="lazy" onerror="this.parentElement.innerHTML='<div class=\\'book-cover-placeholder\\'>📖</div>'">` :`<div class="book-cover-placeholder">📖</div>`}
            <span class="book-category-badge">${escHtml(b.category)}</span>
            ${avg>0?`<span class="book-rating-badge"><i class="bi bi-star-fill"></i>${avg.toFixed(1)}</span>`:''}
          </div>
          <div class="book-body">
            <div class="book-title">${escHtml(b.title)}</div>
            <div class="book-author"><i class="bi bi-person-fill me-1" style="color:var(--accent);font-size:.72rem"></i>${escHtml(b.author)}</div>
            <div class="book-rating">${renderStars(avg)}<span class="rating-count ms-1">${avg.toFixed(1)}</span></div>
          </div>
          <div class="book-footer d-flex align-items-center justify-content-between">
            <span class="book-view-btn">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></span>
            <small style="color:var(--text-muted);font-size:.72rem">${b.review_count||0} ulasan</small>
          </div>
        </div>
      </div>`;
    }).join('');
  }else{
    grid.innerHTML=`<div class="col-12"><div class="empty-state"><div class="empty-icon">📭</div><p>Belum ada buku. <a href="/Project RB/dashboard.php">Tambah buku</a></p></div></div>`;
  }
})();
</script>

</body>
</html>
