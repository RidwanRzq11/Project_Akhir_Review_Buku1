<?php
require_once __DIR__ . '/config/session.php';
requireLogin(); // redirect ke login jika belum masuk
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Profil saya – Readify Review"/>
  <title>Profil – <?= htmlspecialchars($user['username']) ?> | Readify Review</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <link rel="stylesheet" href="/Project RB/css/style.css"/>
  <style>
    .profile-header{background:linear-gradient(135deg,var(--primary) 0%,#5b3b25 100%);padding:3rem 0 5rem;position:relative;overflow:hidden}
    .profile-header::after{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E")}
    .profile-card-float{position:relative;z-index:2;margin-top:-3.5rem}
    .profile-avatar{width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--primary));display:flex;align-items:center;justify-content:center;font-size:2.2rem;color:#fff;font-weight:700;border:4px solid #fff;box-shadow:0 4px 14px rgba(0,0,0,.15)}
    .profile-info-card{background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:1.75rem;box-shadow:var(--shadow)}
    .stat-pill{background:var(--bg2);border-radius:var(--radius);padding:.75rem 1rem;text-align:center;flex:1}
    .stat-pill strong{display:block;font-size:1.4rem;font-weight:700;color:var(--primary)}
    .stat-pill span{font-size:.78rem;color:var(--text-muted)}
    .info-row{display:flex;align-items:center;gap:.75rem;padding:.6rem 0;border-bottom:1px solid var(--border);font-size:.9rem}
    .info-row:last-child{border-bottom:none}
    .info-row .label{color:var(--text-muted);min-width:90px;font-size:.82rem}
    .info-row .value{color:var(--text);font-weight:500}
    .review-my-card{background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:1.2rem 1.4rem;margin-bottom:.75rem;transition:box-shadow .2s}
    .review-my-card:hover{box-shadow:var(--shadow-md)}
    .book-thumb{width:42px;height:58px;object-fit:cover;border-radius:4px;flex-shrink:0}
    .book-thumb-placeholder{width:42px;height:58px;background:var(--bg2);border-radius:4px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
    .tab-nav{display:flex;gap:.25rem;border-bottom:2px solid var(--border);margin-bottom:1.5rem}
    .tab-btn{background:none;border:none;padding:.6rem 1.1rem;font-size:.88rem;font-weight:600;color:var(--text-muted);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;transition:all .2s;font-family:'Poppins',sans-serif}
    .tab-btn.active{color:var(--primary);border-bottom-color:var(--accent)}
    .tab-btn:hover{color:var(--primary)}
    .tab-panel{display:none}.tab-panel.active{display:block}
    .change-pw-wrap{background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem}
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
        <li class="nav-item"><a class="nav-link" href="/Project RB/about.php">About</a></li>
        <?php if($user['role']==='admin'): ?>
        <li class="nav-item"><a class="nav-link" href="/Project RB/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
        <?php endif; ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle active" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($user['username']) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item active" href="/Project RB/profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
            <li><a class="dropdown-item" href="/Project RB/wishlist.php"><i class="bi bi-bookmark-heart me-2"></i>Wishlist</a></li>
            <li><hr class="dropdown-divider"/></li>
            <li><a class="dropdown-item" href="/Project RB/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- PROFILE HEADER -->
<div class="profile-header">
  <div class="container" style="position:relative;z-index:1">
    <p style="color:rgba(255,255,255,.7);font-size:.85rem;margin:0">
      <a href="/Project RB/index.php" style="color:rgba(255,255,255,.7)">Home</a>
      <i class="bi bi-chevron-right mx-1" style="font-size:.7rem"></i> Profil Saya
    </p>
  </div>
</div>

<!-- CONTENT -->
<div class="container profile-card-float pb-5">
  <div class="row g-4">

    <!-- SIDEBAR PROFIL -->
    <div class="col-lg-4">
      <div class="profile-info-card">
        <div class="d-flex align-items-center gap-3 mb-4">
          <div class="profile-avatar"><?= strtoupper(substr($user['username'],0,1)) ?></div>
          <div>
            <div style="font-weight:700;font-size:1.1rem;color:var(--primary)"><?= htmlspecialchars($user['username']) ?></div>
            <span class="<?= $user['role']==='admin'?'badge-admin':'badge-user' ?>"><?= $user['role'] ?></span>
          </div>
        </div>

        <div class="d-flex gap-2 mb-4">
          <div class="stat-pill">
            <strong id="my-review-count">–</strong>
            <span>Ulasan</span>
          </div>
          <div class="stat-pill">
            <strong id="my-avg-rating">–</strong>
            <span>Avg Rating</span>
          </div>
        </div>

        <div>
          <div class="info-row">
            <i class="bi bi-person-fill" style="color:var(--accent);font-size:1rem"></i>
            <span class="label">Username</span>
            <span class="value"><?= htmlspecialchars($user['username']) ?></span>
          </div>
          <div class="info-row">
            <i class="bi bi-envelope-fill" style="color:var(--accent);font-size:1rem"></i>
            <span class="label">Email</span>
            <span class="value" style="word-break:break-all"><?= htmlspecialchars($user['email']) ?></span>
          </div>
          <div class="info-row">
            <i class="bi bi-shield-fill" style="color:var(--accent);font-size:1rem"></i>
            <span class="label">Role</span>
            <span class="value text-capitalize"><?= $user['role'] ?></span>
          </div>
        </div>

        <div class="d-grid gap-2 mt-4">
          <a href="/Project RB/books.php" class="btn-primary-custom justify-content-center">
            <i class="bi bi-book me-1"></i>Jelajahi Buku
          </a>
          <a href="/Project RB/logout.php" class="btn-outline-custom justify-content-center" style="color:var(--danger);border-color:var(--danger)" onclick="return confirm('Yakin ingin logout?')">
            <i class="bi bi-box-arrow-right me-1"></i>Logout
          </a>
        </div>
      </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="col-lg-8">
      <!-- TABS -->
      <div class="tab-nav">
        <button class="tab-btn active" onclick="switchTab('reviews',this)">
          <i class="bi bi-chat-quote me-1"></i>Ulasan Saya
        </button>
        <button class="tab-btn" onclick="switchTab('security',this)">
          <i class="bi bi-shield-lock me-1"></i>Keamanan
        </button>
      </div>

      <!-- TAB: Ulasan Saya -->
      <div id="tab-reviews" class="tab-panel active">
        <div id="my-reviews-list">
          <div class="text-center py-5">
            <div class="spinner-border" style="color:var(--accent);width:2rem;height:2rem"></div>
            <p class="mt-2 text-muted-custom" style="font-size:.85rem">Memuat ulasan...</p>
          </div>
        </div>
      </div>

      <!-- TAB: Keamanan -->
      <div id="tab-security" class="tab-panel">
        <div class="change-pw-wrap">
          <h5 style="font-weight:700;color:var(--primary);margin-bottom:1.25rem">
            <i class="bi bi-key-fill me-2" style="color:var(--accent)"></i>Ganti Password
          </h5>
          <div id="pw-alert" class="mb-3" style="display:none"></div>
          <form id="changePasswordForm" novalidate>
            <div class="mb-3">
              <label class="form-label" for="cur_password">Password Saat Ini <span class="text-danger">*</span></label>
              <div class="input-icon-wrap">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password" class="form-control" id="cur_password" name="current_password"
                       placeholder="Password saat ini" required autocomplete="current-password"/>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label" for="new_password">Password Baru <span class="text-danger">*</span></label>
              <div class="input-icon-wrap">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" class="form-control" id="new_password" name="new_password"
                       placeholder="Minimal 6 karakter" required minlength="6" autocomplete="new-password"/>
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label" for="confirm_password">Konfirmasi Password Baru <span class="text-danger">*</span></label>
              <div class="input-icon-wrap">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                       placeholder="Ulangi password baru" required autocomplete="new-password"/>
              </div>
            </div>
            <button type="submit" class="btn-primary-custom" id="changePwBtn">
              <i class="bi bi-floppy-fill me-1"></i>Simpan Password
            </button>
          </form>
        </div>

        <div class="change-pw-wrap mt-3" style="border-color:rgba(192,57,43,.3)">
          <h5 style="font-weight:700;color:var(--danger);margin-bottom:.5rem;font-size:.95rem">
            <i class="bi bi-exclamation-triangle me-2"></i>Zona Berbahaya
          </h5>
          <p style="font-size:.85rem;color:var(--text-muted);margin-bottom:1rem">Logout dari semua sesi aktif.</p>
          <a href="/Project RB/logout.php" class="btn-outline-custom" style="color:var(--danger);border-color:var(--danger);padding:.45rem 1.2rem;font-size:.85rem">
            <i class="bi bi-box-arrow-right me-1"></i>Logout Sekarang
          </a>
        </div>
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
        <a href="/Project RB/books.php">Books</a>
        <a href="/Project RB/wishlist.php">Wishlist</a>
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
const CURRENT_USER_ID = <?= (int)$user['id'] ?>;

function escHtml(s){const d=document.createElement('div');d.textContent=s||'';return d.innerHTML}

// ── Tab switch ──────────────────────────────────────────────
function switchTab(name, btn) {
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-' + name).classList.add('active');
  btn.classList.add('active');
}

// ── Load ulasan milik user (1 request, efisien) ────────────
async function loadMyReviews() {
  const container = document.getElementById('my-reviews-list');
  const res = await apiFetch('/Project RB/api/reviews.php?action=my_reviews');

  if (!res.success) {
    container.innerHTML = `<div class="empty-state"><div class="empty-icon">⚠️</div><p>Gagal memuat data.</p></div>`;
    return;
  }

  const myReviews = res.data;

  // Update stats
  const cntEl = document.getElementById('my-review-count');
  const avgEl = document.getElementById('my-avg-rating');
  if (cntEl) cntEl.textContent = myReviews.length;
  if (avgEl) {
    if (myReviews.length) {
      const avg = myReviews.reduce((s, r) => s + parseInt(r.rating), 0) / myReviews.length;
      avgEl.textContent = avg.toFixed(1);
    } else {
      avgEl.textContent = '–';
    }
  }

  if (!myReviews.length) {
    container.innerHTML = `
      <div class="empty-state">
        <div class="empty-icon">💬</div>
        <h6 style="color:var(--primary)">Belum ada ulasan</h6>
        <p>Kamu belum menulis ulasan apapun. Mulai jelajahi buku!</p>
        <a href="/Project RB/books.php" class="btn-primary-custom mt-2 justify-content-center">
          <i class="bi bi-book me-1"></i>Lihat Buku
        </a>
      </div>`;
    return;
  }

  container.innerHTML = myReviews.map(r => `
    <div class="review-my-card" id="my-review-${r.id}">
      <div class="d-flex gap-3">
        ${r.cover_src
          ? `<img src="${escHtml(r.cover_src)}" class="book-thumb" alt="${escHtml(r.title)}" onerror="this.outerHTML='<div class=\\'book-thumb-placeholder\\'>📖</div>'">`
          : `<div class="book-thumb-placeholder">📖</div>`}
        <div class="flex-grow-1">
          <div class="d-flex justify-content-between flex-wrap gap-2 mb-1">
            <a href="/Project RB/detail.php?id=${r.book_id}" style="font-weight:700;font-size:.92rem;color:var(--primary)">
              ${escHtml(r.title)}
            </a>
            <div class="d-flex align-items-center gap-2">
              <div>${renderStars(r.rating)}</div>
              <button class="btn btn-sm" style="background:#fde8e8;color:var(--danger);border:none;border-radius:4px;padding:.2rem .5rem;font-size:.75rem"
                      onclick="deleteMyReview(${r.id}, ${r.book_id})">
                <i class="bi bi-trash-fill"></i>
              </button>
            </div>
          </div>
          <div style="font-size:.78rem;color:var(--text-muted);margin-bottom:.4rem">
            <i class="bi bi-person me-1"></i>${escHtml(r.author)}
            <span class="mx-2">·</span>
            <i class="bi bi-calendar me-1"></i>${formatDate(r.created_at)}
          </div>
          <p style="font-size:.87rem;color:var(--text);line-height:1.6;margin:0">${escHtml(r.review)}</p>
        </div>
      </div>
    </div>`).join('');
}

// ── Hapus ulasan sendiri ────────────────────────────────────
async function deleteMyReview(id, bookId) {
  if (!confirm('Hapus ulasan ini?')) return;
  const card = document.getElementById('my-review-' + id);
  if (card) card.style.opacity = '.4';
  const fd = new FormData();
  fd.append('id', id);
  const res = await apiFetch('/Project RB/api/reviews.php?action=delete', {method:'POST', body:fd});
  if (res.success) {
    Toast.show(res.message, 'success');
    loadMyReviews();
  } else {
    if (card) card.style.opacity = '1';
    Toast.show(res.message, 'error');
  }
}

// ── Ganti password ──────────────────────────────────────────
document.getElementById('changePasswordForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const curPw  = document.getElementById('cur_password').value.trim();
  const newPw  = document.getElementById('new_password').value;
  const conPw  = document.getElementById('confirm_password').value;
  const alert  = document.getElementById('pw-alert');
  const btn    = document.getElementById('changePwBtn');

  alert.style.display = 'none';

  if (!curPw || !newPw || !conPw) {
    showPwAlert('Semua field wajib diisi.', 'error'); return;
  }
  if (newPw.length < 6) {
    showPwAlert('Password baru minimal 6 karakter.', 'error'); return;
  }
  if (newPw !== conPw) {
    showPwAlert('Konfirmasi password tidak cocok.', 'error'); return;
  }

  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

  const fd = new FormData();
  fd.append('current_password', curPw);
  fd.append('new_password', newPw);
  const res = await apiFetch('/Project RB/api/auth.php?action=change_password', {method:'POST', body:fd});

  btn.disabled = false;
  btn.innerHTML = '<i class="bi bi-floppy-fill me-1"></i>Simpan Password';

  if (res.success) {
    Toast.show(res.message, 'success');
    document.getElementById('changePasswordForm').reset();
  } else {
    showPwAlert(res.message, 'error');
  }
});

function showPwAlert(msg, type) {
  const el = document.getElementById('pw-alert');
  const isErr = type === 'error';
  el.style.display = 'block';
  el.innerHTML = `<div class="p-3 rounded-3" style="background:${isErr?'rgba(192,57,43,.1)':'rgba(58,125,68,.1)'};border:1px solid ${isErr?'rgba(192,57,43,.3)':'rgba(58,125,68,.3)'};color:${isErr?'var(--danger)':'var(--success)'};font-size:.87rem">
    <i class="bi ${isErr?'bi-exclamation-circle':'bi-check-circle'} me-2"></i>${msg}
  </div>`;
}

loadMyReviews();
</script>
</body>
</html>