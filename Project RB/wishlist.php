<?php
require_once __DIR__ . '/config/session.php';
requireLogin();
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Wishlist buku saya – Readify Review"/>
  <title>Wishlist – <?= htmlspecialchars($user['username']) ?> | Readify Review</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <link rel="stylesheet" href="/Project RB/css/style.css"/>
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
        <input type="text" placeholder="Cari buku..." onkeydown="if(event.key==='Enter')location.href='/Project RB/books.php?q='+encodeURIComponent(this.value)"/>
      </div>
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link" href="/Project RB/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/Project RB/books.php">Books</a></li>
        <li class="nav-item"><a class="nav-link" href="/Project RB/about.php">About</a></li>
        <?php if($user['role']==='admin'): ?>
        <li class="nav-item"><a class="nav-link" href="/Project RB/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
        <?php endif; ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($user['username']) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="/Project RB/profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
            <li><a class="dropdown-item active" href="/Project RB/wishlist.php"><i class="bi bi-bookmark-heart me-2"></i>Wishlist</a></li>
            <li><hr class="dropdown-divider"/></li>
            <li><a class="dropdown-item" href="/Project RB/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          </ul>
        </li>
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
        <li class="breadcrumb-item active">Wishlist</li>
      </ol>
    </nav>
    <h1><i class="bi bi-bookmark-heart me-2" style="color:var(--accent)"></i>Wishlist Saya</h1>
    <p style="color:var(--text-muted);font-size:.88rem;margin:0">Buku-buku yang ingin kamu baca</p>
  </div>
</div>

<!-- MAIN -->
<div class="container py-5">

  <!-- Stats Bar -->
  <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <span id="wishlist-count" class="pill"><i class="bi bi-bookmark-heart me-1"></i>Memuat...</span>
    <a href="/Project RB/books.php" class="btn-accent" style="padding:.42rem 1.1rem;font-size:.83rem">
      <i class="bi bi-plus-lg me-1"></i>Tambah Buku
    </a>
  </div>

  <!-- Wishlist Grid -->
  <div class="row g-3" id="wishlist-grid">
    <!-- Skeleton -->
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

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="footer-inner">
      <div class="footer-brand" style="display:flex;align-items:center;gap:.4rem"><img src="/Project RB/uploads/logo.png" alt="Readify Logo" style="height:24px;width:auto;object-fit:contain;vertical-align:middle;margin-right:2px;"/> <span>Readify</span> Review</div>
      <div class="footer-links">
        <a href="/Project RB/books.php">Books</a>
        <a href="/Project RB/profile.php">Profile</a>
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
'use strict';
function escHtml(s){const d=document.createElement('div');d.textContent=s||'';return d.innerHTML}

async function loadWishlist() {
  const grid  = document.getElementById('wishlist-grid');
  const count = document.getElementById('wishlist-count');
  const res   = await apiFetch('/Project RB/api/wishlist.php?action=list');

  if (!res.success) {
    grid.innerHTML = `<div class="col-12"><div class="empty-state"><div class="empty-icon">⚠️</div><p>Gagal memuat wishlist.</p></div></div>`;
    return;
  }

  const items = res.data;
  count.innerHTML = `<i class="bi bi-bookmark-heart me-1"></i>${items.length} buku di wishlist`;

  if (!items.length) {
    grid.innerHTML = `
      <div class="col-12">
        <div class="empty-state">
          <div class="empty-icon">🔖</div>
          <h5 style="color:var(--primary)">Wishlist kosong</h5>
          <p>Belum ada buku yang kamu simpan. Jelajahi katalog dan simpan buku favoritmu!</p>
          <a href="/Project RB/books.php" class="btn-primary-custom mt-2 justify-content-center">
            <i class="bi bi-grid me-1"></i>Jelajahi Buku
          </a>
        </div>
      </div>`;
    return;
  }

  grid.innerHTML = items.map(b => {
    const cs  = b.cover_src || null;
    const avg = parseFloat(b.avg_rating || 0);
    return `
    <div class="col-6 col-sm-4 col-md-3" id="wish-col-${b.id}">
      <div class="book-card" style="position:relative">
        <!-- Remove button -->
        <button class="wish-remove-btn" title="Hapus dari wishlist"
                onclick="removeWish(${b.id})"
                style="position:absolute;top:8px;right:8px;z-index:10;background:rgba(192,57,43,.85);color:#fff;border:none;border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;font-size:.78rem;cursor:pointer;transition:all .2s">
          <i class="bi bi-x-lg"></i>
        </button>
        <div class="book-cover-wrap" onclick="location.href='/Project RB/detail.php?id=${b.id}'" role="button" tabindex="0">
          ${cs
            ? `<img src="${escHtml(cs)}" class="book-cover" alt="${escHtml(b.title)}" loading="lazy" onerror="this.parentElement.innerHTML='<div class=\\'book-cover-placeholder\\'>📖</div>'">`
            : `<div class="book-cover-placeholder">📖</div>`}
          <span class="book-category-badge">${escHtml(b.category)}</span>
          ${avg > 0 ? `<span class="book-rating-badge"><i class="bi bi-star-fill"></i>${avg.toFixed(1)}</span>` : ''}
        </div>
        <div class="book-body" onclick="location.href='/Project RB/detail.php?id=${b.id}'" role="button" tabindex="0" style="cursor:pointer">
          <div class="book-title">${escHtml(b.title)}</div>
          <div class="book-author"><i class="bi bi-person-fill me-1" style="color:var(--accent);font-size:.72rem"></i>${escHtml(b.author)}</div>
          <div class="book-rating">${renderStars(avg)}<span class="rating-count ms-1">${avg > 0 ? avg.toFixed(1) : 'Belum ada'}</span></div>
        </div>
        <div class="book-footer d-flex align-items-center justify-content-between">
          <span class="book-view-btn" onclick="location.href='/Project RB/detail.php?id=${b.id}'">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></span>
          <small style="color:var(--text-muted);font-size:.72rem">${b.review_count||0} ulasan</small>
        </div>
      </div>
    </div>`;
  }).join('');
}

async function removeWish(bookId) {
  if (!confirm('Hapus buku ini dari wishlist?')) return;
  const col = document.getElementById('wish-col-' + bookId);
  if (col) col.style.opacity = '.4';
  const fd = new FormData();
  fd.append('book_id', bookId);
  const res = await apiFetch('/Project RB/api/wishlist.php?action=remove', {method:'POST', body:fd});
  if (res.success) {
    Toast.show(res.message, 'success');
    loadWishlist();
  } else {
    if (col) col.style.opacity = '1';
    Toast.show(res.message, 'error');
  }
}

loadWishlist();
</script>
</body>
</html>
