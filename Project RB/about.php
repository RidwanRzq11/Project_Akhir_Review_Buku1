<?php
require_once __DIR__ . '/config/session.php';
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Tentang Readify Review – Platform review buku berbasis web untuk portofolio SMK RPL."/>
  <title>About – Readify Review</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <link rel="stylesheet" href="/Project RB/css/style.css"/>
  <style>
    .about-hero{background:linear-gradient(135deg,var(--primary) 0%,#5b3b25 100%);padding:70px 0 60px;position:relative;overflow:hidden}
    .about-hero::after{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E")}
    .about-hero h1{font-family:'Merriweather',serif;font-size:clamp(1.8rem,4vw,2.8rem);font-weight:900;color:#fff;line-height:1.25}
    .about-hero p{color:rgba(255,255,255,.8);font-size:1rem;max-width:550px}
    .feature-card{background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:1.75rem;height:100%;transition:all .2s ease}
    .feature-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-md);border-color:var(--accent)}
    .feature-icon{width:52px;height:52px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:1rem}
    .tech-badge{display:inline-flex;align-items:center;gap:.5rem;background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:.6rem 1.1rem;font-size:.85rem;font-weight:600;color:var(--primary);transition:all .2s}
    .tech-badge:hover{border-color:var(--accent);background:var(--accent-light)}
    .team-card{background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:2rem;text-align:center;transition:all .2s}
    .team-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-md)}
    .team-avatar{width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;font-size:2rem;color:#fff;margin:0 auto 1rem}
    .timeline-item{position:relative;padding-left:2rem;margin-bottom:1.5rem}
    .timeline-item::before{content:'';position:absolute;left:0;top:.4rem;width:12px;height:12px;border-radius:50%;background:var(--accent);border:2px solid var(--primary)}
    .timeline-item::after{content:'';position:absolute;left:5px;top:1.2rem;width:2px;bottom:-1rem;background:var(--border)}
    .timeline-item:last-child::after{display:none}
    .timeline-label{font-size:.75rem;font-weight:700;color:var(--accent);text-transform:uppercase;letter-spacing:.05em}
    .timeline-text{font-size:.9rem;color:var(--text);margin-top:.15rem}
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="/Project RB/index.php">
      <span class="brand-icon"><img src="/Project RB/uploads/logo.png" alt="Readify Logo" style="height: 28px; width: auto; object-fit: contain; vertical-align: middle; margin-right: 4px;"/></span><span>Readify<span class="brand-accent">.</span></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <div class="navbar-search d-none d-md-block">
        <i class="bi bi-search"></i>
        <input type="text" placeholder="Cari buku..." onkeydown="if(event.key==='Enter')location.href='/Project RB/books.php?q='+encodeURIComponent(this.value)"/>
      </div>
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link" href="/Project RB/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/Project RB/books.php">Books</a></li>
        <li class="nav-item"><a class="nav-link active" href="/Project RB/about.php">About</a></li>
        <?php if($user): ?>
          <?php if($user['role']==='admin'): ?>
          <li class="nav-item"><a class="nav-link" href="/Project RB/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
          <?php endif; ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($user['username']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="/Project RB/profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
              <li><a class="dropdown-item" href="/Project RB/wishlist.php"><i class="bi bi-bookmark-heart me-2"></i>Wishlist</a></li>
              <li><hr class="dropdown-divider"/></li>
              <li><a class="dropdown-item" href="/Project RB/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/Project RB/login.php">Sign In</a></li>
          <li class="nav-item"><a href="/Project RB/register.php" class="btn-primary-custom ms-1" style="padding:.4rem 1.1rem;font-size:.83rem">Join</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="about-hero">
  <div class="container" style="position:relative;z-index:1">
    <div class="hero-badge mb-3"><i class="bi bi-info-circle-fill me-1"></i>Tentang Project</div>
    <h1>Readify Review</h1>
    <p class="mt-2 mb-4">Platform review buku berbasis web yang dibangun sebagai proyek portofolio SMK RPL. Temukan, baca, dan bagikan ulasan buku favoritmu.</p>
    <div class="d-flex gap-3 flex-wrap">
      <a href="/Project RB/books.php" class="btn-accent"><i class="bi bi-grid-fill me-1"></i>Explore Books</a>
      <a href="/Project RB/register.php" class="btn-outline-custom" style="border-color:rgba(255,255,255,.6);color:#fff">
        <i class="bi bi-person-plus me-1"></i>Daftar Gratis
      </a>
    </div>
  </div>
</section>

<!-- TENTANG PROJECT -->
<section class="py-5">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <h2 class="section-title">Apa itu Readify Review?</h2>
        <div class="section-divider"></div>
        <p style="color:var(--text-muted);line-height:1.85;font-size:.95rem">
          <strong style="color:var(--primary)">Readify Review</strong> adalah aplikasi web platform review buku yang terinspirasi dari Goodreads. 
          Project ini dibangun sebagai tugas akhir portofolio untuk jurusan <strong style="color:var(--primary)">RPL (Rekayasa Perangkat Lunak)</strong> SMK.
        </p>
        <p style="color:var(--text-muted);line-height:1.85;font-size:.95rem;margin-top:.75rem">
          Pengguna dapat menjelajahi katalog buku, memberikan ulasan dan rating, sementara admin dapat mengelola seluruh data buku melalui dashboard khusus.
        </p>
        <div class="row g-3 mt-2">
          <div class="col-6">
            <div style="background:var(--bg2);border-radius:var(--radius);padding:1rem;text-align:center">
              <div style="font-size:1.8rem;font-weight:700;color:var(--primary)" id="about-stat-books">–</div>
              <div style="font-size:.8rem;color:var(--text-muted)">Buku Tersedia</div>
            </div>
          </div>
          <div class="col-6">
            <div style="background:var(--bg2);border-radius:var(--radius);padding:1rem;text-align:center">
              <div style="font-size:1.8rem;font-weight:700;color:var(--accent)" id="about-stat-reviews">–</div>
              <div style="font-size:.8rem;color:var(--text-muted)">Total Ulasan</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="row g-3">
          <?php
          $features = [
            ['icon'=>'bi-book-fill','color'=>'#fff3e0','ic_color'=>'#e65100','title'=>'Katalog Buku','desc'=>'Jelajahi ratusan buku dari berbagai genre dan kategori.'],
            ['icon'=>'bi-star-fill','color'=>'#fff8e1','ic_color'=>'#f9a825','title'=>'Rating & Ulasan','desc'=>'Beri penilaian dan tulis ulasan jujur untuk setiap buku.'],
            ['icon'=>'bi-search','color'=>'#e8f5e9','ic_color'=>'#2e7d32','title'=>'Pencarian Cepat','desc'=>'Temukan buku berdasarkan judul, penulis, atau kategori.'],
            ['icon'=>'bi-speedometer2','color'=>'#ede7f6','ic_color'=>'#6a1b9a','title'=>'Dashboard Admin','desc'=>'Kelola buku dan ulasan melalui panel admin yang intuitif.'],
          ];
          foreach($features as $f): ?>
          <div class="col-6">
            <div class="feature-card">
              <div class="feature-icon" style="background:<?= $f['color'] ?>">
                <i class="bi <?= $f['icon'] ?>" style="color:<?= $f['ic_color'] ?>"></i>
              </div>
              <div style="font-weight:700;font-size:.92rem;color:var(--primary);margin-bottom:.35rem"><?= $f['title'] ?></div>
              <div style="font-size:.82rem;color:var(--text-muted);line-height:1.5"><?= $f['desc'] ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TECH STACK -->
<section class="py-5" style="background:var(--bg2)">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="section-title d-inline-block">Teknologi yang Digunakan</h2>
      <div class="section-divider mx-auto"></div>
      <p style="color:var(--text-muted);font-size:.9rem;margin-top:.5rem">Dibangun menggunakan teknologi web modern yang umum dipakai di industri.</p>
    </div>
    <div class="d-flex flex-wrap gap-3 justify-content-center">
      <?php
      $techs = [
        ['🐘','PHP 8+','Backend'],
        ['🗄️','MySQL','Database'],
        ['🅱️','Bootstrap 5','UI Framework'],
        ['⚡','JavaScript','Interaktivitas'],
        ['🎨','CSS3','Styling'],
        ['🔒','PDO','Database Layer'],
        ['🔑','Sessions','Autentikasi'],
        ['📡','REST API','Data Endpoint'],
      ];
      foreach($techs as [$icon,$name,$role]): ?>
      <div class="tech-badge">
        <span style="font-size:1.2rem"><?= $icon ?></span>
        <div>
          <div style="line-height:1.2"><?= $name ?></div>
          <div style="font-size:.72rem;color:var(--text-muted);font-weight:400"><?= $role ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- DEVELOPER -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="section-title d-inline-block">Developer</h2>
      <div class="section-divider mx-auto"></div>
    </div>
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">
        <div class="team-card">
          <div class="team-avatar">👨‍💻</div>
          <h5 style="font-weight:700;color:var(--primary);margin-bottom:.25rem">Siswa SMK RPL</h5>
          <p style="color:var(--text-muted);font-size:.85rem;margin-bottom:1rem">Full-Stack Web Developer</p>
          <div style="background:var(--bg2);border-radius:var(--radius);padding:.75rem 1rem;font-size:.83rem;color:var(--text-muted);text-align:left">
            <div class="mb-1"><i class="bi bi-building me-2" style="color:var(--accent)"></i>SMK Jurusan RPL</div>
            <div class="mb-1"><i class="bi bi-code-slash me-2" style="color:var(--accent)"></i>PHP · MySQL · Bootstrap</div>
            <div><i class="bi bi-calendar-check me-2" style="color:var(--accent)"></i>Tahun Ajaran 2024/2025</div>
          </div>
        </div>
      </div>
      <div class="col-md-7 col-lg-5 mt-4 mt-md-0">
        <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:1.75rem">
          <h5 style="font-weight:700;color:var(--primary);margin-bottom:1.25rem"><i class="bi bi-journal-text me-2" style="color:var(--accent)"></i>Proses Pengembangan</h5>
          <div class="timeline-item">
            <div class="timeline-label">Tahap 1 – Perencanaan</div>
            <div class="timeline-text">Analisis kebutuhan, wireframe UI, desain database schema.</div>
          </div>
          <div class="timeline-item">
            <div class="timeline-label">Tahap 2 – Backend</div>
            <div class="timeline-text">Membangun API PHP, konfigurasi database MySQL, autentikasi session.</div>
          </div>
          <div class="timeline-item">
            <div class="timeline-label">Tahap 3 – Frontend</div>
            <div class="timeline-text">Implementasi UI Bootstrap 5, interaksi DOM JavaScript, responsive design.</div>
          </div>
          <div class="timeline-item">
            <div class="timeline-label">Tahap 4 – Testing & Polish</div>
            <div class="timeline-text">Pengujian fitur CRUD, perbaikan bug, optimasi tampilan.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-5" style="background:linear-gradient(135deg,var(--primary),#5b3b25)">
  <div class="container text-center">
    <h3 style="font-family:'Merriweather',serif;color:#fff;font-size:1.8rem;margin-bottom:.75rem">Mulai Jelajahi Buku Sekarang</h3>
    <p style="color:rgba(255,255,255,.8);margin-bottom:1.75rem">Bergabung dan bagikan ulasan buku favoritmu kepada komunitas.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="/Project RB/books.php" class="btn-accent"><i class="bi bi-grid-fill me-1"></i>Lihat Katalog</a>
      <?php if(!$user): ?>
      <a href="/Project RB/register.php" class="btn-outline-custom" style="border-color:rgba(255,255,255,.6);color:#fff">
        <i class="bi bi-person-plus me-1"></i>Daftar Gratis
      </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- FOOTER -->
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
<script>
(async () => {
  const res = await apiFetch('/Project RB/api/books.php');
  if (!res.success) return;
  const books = res.data;
  const el = document.getElementById('about-stat-books');
  const er = document.getElementById('about-stat-reviews');
  if (el) el.textContent = books.length;
  if (er) er.textContent = books.reduce((s, b) => s + parseInt(b.review_count || 0), 0);
})();
</script>
</body>
</html>
