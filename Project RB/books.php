<?php
require_once __DIR__ . '/config/session.php';
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Katalog lengkap buku di Readify Review. Filter by kategori, cari, dan urutkan."/>
  <title>Books – Readify Review</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <link rel="stylesheet" href="/Project RB/css/style.css"/>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="/Project RB/index.php">
      <span class="brand-icon"><img src="/Project RB/uploads/logo.png" alt="Readify Logo" style="height: 28px; width: auto; object-fit: contain; vertical-align: middle; margin-right: 4px;"/></span><span>Readify<span class="brand-accent">.</span></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <div class="navbar-search d-none d-md-block">
        <i class="bi bi-search"></i>
        <input type="text" id="navSearchBox" placeholder="Cari judul atau penulis..."/>
      </div>
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link" href="/Project RB/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="/Project RB/books.php">Books</a></li>
        <li class="nav-item"><a class="nav-link" href="/Project RB/about.php">About</a></li>
        <?php if($user): ?>
          <?php if($user['role']==='admin'): ?><li class="nav-item"><a class="nav-link" href="/Project RB/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li><?php endif; ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($user['username']) ?></a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="/Project RB/profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
              <li><a class="dropdown-item" href="/Project RB/wishlist.php"><i class="bi bi-bookmark-heart me-2"></i>Wishlist</a></li>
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

<!-- PAGE HEADER -->
<div class="page-header">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-1" style="font-size:.82rem">
        <li class="breadcrumb-item"><a href="/Project RB/index.php">Home</a></li>
        <li class="breadcrumb-item active">Books</li>
      </ol>
    </nav>
    <h1><i class="bi bi-book me-2" style="color:var(--accent)"></i>Katalog Buku</h1>
    <p style="color:var(--text-muted);font-size:.88rem;margin:0">Temukan buku favoritmu dari koleksi kami</p>
  </div>
</div>

<!-- MAIN -->
<div class="container py-4">
  <div class="row g-4">

    <!-- SIDEBAR -->
    <div class="col-md-3 col-lg-2">
      <!-- Mobile search -->
      <div class="sidebar-card d-md-none">
        <div class="search-bar-wrap">
          <i class="bi bi-search"></i>
          <input type="text" id="searchInputMobile" class="form-control" placeholder="Cari buku..."/>
        </div>
      </div>

      <!-- Kategori -->
      <div class="sidebar-card">
        <div class="sidebar-title">Kategori</div>
        <button class="filter-link active" data-cat="" id="cat-all">
          <span>Semua Buku</span>
        </button>
        <?php
        $cats=['Self-Help','Novel','Finance','Filsafat','Fiksi Sains','Biografi','Teknologi','Lainnya'];
        foreach($cats as $c):?>
        <button class="filter-link" data-cat="<?= $c ?>">
          <span><?= $c ?></span>
        </button>
        <?php endforeach; ?>
      </div>

      <!-- Urutkan -->
      <div class="sidebar-card">
        <div class="sidebar-title">Urutkan</div>
        <select id="sortFilter" class="form-select form-select-sm">
          <option value="newest">Terbaru</option>
          <option value="rating">Rating Tertinggi</option>
          <option value="reviews">Ulasan Terbanyak</option>
          <option value="title">A – Z</option>
        </select>
      </div>
    </div>

    <!-- BOOKS GRID -->
    <div class="col-md-9 col-lg-10">
      <!-- Desktop search + count -->
      <div class="d-none d-md-flex align-items-center gap-2 mb-3">
        <div class="search-bar-wrap flex-grow-1" style="position:relative">
          <i class="bi bi-search"></i>
          <input type="text" id="searchInput" class="form-control" placeholder="Cari judul atau penulis..." autocomplete="off"/>
          <button id="searchClearBtn" title="Hapus pencarian"
            style="display:none;position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-muted);cursor:pointer;padding:0;font-size:.88rem;align-items:center;justify-content:center">
            <i class="bi bi-x-circle-fill"></i>
          </button>
        </div>
        <span id="book-count" class="pill" style="white-space:nowrap">Memuat...</span>
      </div>

      <div class="row g-3" id="books-grid">
        <?php for($i=0;$i<8;$i++): ?>
        <div class="col-6 col-sm-4 col-md-4 col-lg-3">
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
  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="footer-inner">
      <div class="footer-brand" style="display:flex;align-items:center;gap:.4rem"><img src="/Project RB/uploads/logo.png" alt="Readify Logo" style="height:24px;width:auto;object-fit:contain;vertical-align:middle;margin-right:2px;"/> <span>Readify</span> Review</div>
      <div class="footer-links">
        <a href="/Project RB/index.php">Home</a>
        <a href="/Project RB/login.php">Sign In</a>
      </div>
      <p style="margin:0;font-size:.8rem">© <?= date('Y') ?> Readify Review · Project Portofolio SMK RPL</p>
    </div>
  </div>
</footer>

<div id="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/Project RB/js/app.js"></script>
<script src="/Project RB/js/books.js"></script>
<script>
(function(){
  const p=new URLSearchParams(location.search);
  const cat=p.get('category'),q=p.get('q');
  if(cat){
    document.querySelectorAll('.filter-link').forEach(b=>b.classList.toggle('active',b.dataset.cat===cat));
    window._initCat=cat;
  }
  // Ambil elemen searchInput sekali saja
  const si=document.getElementById('searchInput');
  if(q){
    if(si)si.value=q;
    window._initQ=q;
  }
  // Sync navbar search ke books search
  const nb=document.getElementById('navSearchBox');
  if(nb){
    nb.addEventListener('keydown',e=>{
      if(e.key==='Enter')location.href='/Project RB/books.php?q='+encodeURIComponent(nb.value);
    });
  }
})();
</script>
</body>
</html>
