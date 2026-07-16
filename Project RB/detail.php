<?php
require_once __DIR__ . '/config/session.php';
$user = getCurrentUser();
$book_id = (int)($_GET['id'] ?? 0);
if(!$book_id){header('Location: /Project RB/books.php');exit();}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Detail Buku – Readify Review</title>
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
        <input type="text" id="navDetailSearch" placeholder="Cari buku..." onkeydown="if(event.key==='Enter')location.href='/Project RB/books.php?q='+encodeURIComponent(this.value)"/>
      </div>
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link" href="/Project RB/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/Project RB/books.php">Books</a></li>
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

<!-- BREADCRUMB -->
<div style="background:var(--bg2);border-bottom:1px solid var(--border);padding:.55rem 0">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0" style="font-size:.82rem">
        <li class="breadcrumb-item"><a href="/Project RB/index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="/Project RB/books.php">Books</a></li>
        <li class="breadcrumb-item active" id="breadcrumb-title">Memuat...</li>
      </ol>
    </nav>
  </div>
</div>

<!-- BOOK DETAIL -->
<div class="container py-5">
  <div id="book-detail-content">
    <div class="row g-4">
      <div class="col-md-3"><div class="skeleton" style="height:360px;border-radius:var(--radius)"></div></div>
      <div class="col-md-9">
        <div class="skeleton mb-3" style="height:28px;width:60%"></div>
        <div class="skeleton mb-2" style="height:18px;width:40%"></div>
        <div class="skeleton" style="height:80px"></div>
      </div>
    </div>
  </div>
</div>

<!-- REVIEWS SECTION -->
<div style="background:var(--bg2);border-top:1px solid var(--border)">
  <div class="container py-5">
    <div class="row g-4">

      <!-- Reviews List -->
      <div class="col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
          <div>
            <h2 class="section-title mb-1">Ulasan Pembaca</h2>
            <div class="section-divider"></div>
          </div>
          <span id="reviews-count" class="pill"></span>
        </div>
        <div id="reviews-list">
          <div class="text-center py-4">
            <div class="spinner-border" style="color:var(--accent);width:2rem;height:2rem"></div>
          </div>
        </div>
      </div>

      <!-- Review Form -->
      <div class="col-lg-4">
        <?php if($user): ?>
        <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem;position:sticky;top:80px">

          <!-- Panel: user sudah punya review (ditampilkan via JS) -->
          <div id="myReviewPanel" style="display:none">
            <h5 style="font-weight:700;color:var(--primary);margin-bottom:.75rem;font-size:.95rem">
              <i class="bi bi-patch-check-fill me-2" style="color:var(--accent)"></i>Ulasan Kamu
            </h5>
            <div id="myReviewSummary" style="background:var(--bg2);border:1px solid var(--border);border-radius:var(--radius);padding:.9rem 1rem;margin-bottom:1rem">
              <div id="myReviewStars" style="color:var(--star);font-size:1rem;margin-bottom:.35rem"></div>
              <p id="myReviewText" style="font-size:.88rem;color:var(--text);margin:0;line-height:1.6"></p>
            </div>
            <div class="d-grid gap-2">
              <button class="btn-primary-custom justify-content-center" id="editMyReviewBtn" onclick="triggerEditMyReview()">
                <i class="bi bi-pencil-fill me-1"></i>Edit Ulasan
              </button>
              <button class="btn-outline-custom justify-content-center" id="deleteMyReviewBtn" style="border-color:var(--danger);color:var(--danger)" onclick="deleteMyReview()">
                <i class="bi bi-trash-fill me-1"></i>Hapus Ulasan
              </button>
            </div>
          </div>

          <!-- Panel: form tulis / edit ulasan -->
          <div id="reviewFormPanel">
            <h5 style="font-weight:700;color:var(--primary);margin-bottom:1rem;font-size:.95rem">
              <i class="bi bi-pencil-square me-2" style="color:var(--accent)"></i><span id="form-title">Tulis Ulasan</span>
            </h5>
            <form id="reviewForm" novalidate>
              <input type="hidden" name="book_id" value="<?= $book_id ?>"/>
              <input type="hidden" id="review-id" name="id" value=""/>
              <div class="mb-3">
                <label class="form-label">Rating <span class="text-danger">*</span></label>
                <div class="star-rating" id="starRating">
                  <input type="radio" id="s5" name="rating" value="5"/><label for="s5" title="Luar Biasa">★</label>
                  <input type="radio" id="s4" name="rating" value="4"/><label for="s4" title="Bagus">★</label>
                  <input type="radio" id="s3" name="rating" value="3"/><label for="s3" title="Cukup">★</label>
                  <input type="radio" id="s2" name="rating" value="2"/><label for="s2" title="Kurang">★</label>
                  <input type="radio" id="s1" name="rating" value="1"/><label for="s1" title="Buruk">★</label>
                </div>
                <div id="rating-hint" style="font-size:.78rem;color:var(--text-muted);margin-top:.2rem"></div>
                <div id="rating-error" style="color:var(--danger);font-size:.78rem;display:none"><i class="bi bi-exclamation-circle me-1"></i>Pilih rating dulu.</div>
              </div>
              <div class="mb-3">
                <label class="form-label" for="reviewText">Ulasan <span class="text-danger">*</span></label>
                <textarea class="form-control" id="reviewText" name="review" rows="4" placeholder="Ceritakan pengalamanmu membaca buku ini..." required maxlength="1000"></textarea>
                <div class="d-flex justify-content-between mt-1">
                  <div class="invalid-feedback" style="display:block;visibility:hidden" id="review-err">Ulasan wajib diisi.</div>
                  <small style="color:var(--text-muted)"><span id="charCount">0</span>/1000</small>
                </div>
              </div>
              <div class="d-grid gap-2">
                <button type="submit" class="btn-primary-custom justify-content-center" id="submitReviewBtn"><i class="bi bi-send-fill me-1"></i>Kirim Ulasan</button>
                <button type="button" class="btn-outline-custom justify-content-center" id="cancelEditBtn" style="display:none" onclick="resetReviewForm()"><i class="bi bi-x me-1"></i>Batal</button>
              </div>
            </form>
          </div>

        </div>
        <?php else: ?>
        <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:2rem;text-align:center">
          <i class="bi bi-lock" style="font-size:2rem;color:var(--accent)"></i>
          <p style="color:var(--text-muted);font-size:.9rem;margin:1rem 0">Login untuk memberikan ulasan</p>
          <a href="/Project RB/login.php" class="btn-primary-custom justify-content-center w-100"><i class="bi bi-box-arrow-in-right me-1"></i>Sign In</a>
          <a href="/Project RB/register.php" class="btn-outline-custom justify-content-center w-100 mt-2"><i class="bi bi-person-plus me-1"></i>Daftar Gratis</a>
        </div>
        <?php endif; ?>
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
const BOOK_ID=<?= $book_id ?>,IS_LOGGED=<?= $user?'true':'false' ?>,CURRENT_USER_ID=<?= $user?(int)$user['id']:'null' ?>,IS_ADMIN=<?= ($user&&$user['role']==='admin')?'true':'false' ?>;
const ratingLabels={1:'Buruk 😞',2:'Kurang 😕',3:'Cukup 😊',4:'Bagus 😃',5:'Luar Biasa! 🤩'};
function escHtml(s){const d=document.createElement('div');d.textContent=s||'';return d.innerHTML}

// Char counter
const rv=document.getElementById('reviewText'),cc=document.getElementById('charCount');
if(rv)rv.addEventListener('input',function(){if(cc)cc.textContent=this.value.length});

// Rating hints
document.querySelectorAll('.star-rating input').forEach(r=>r.addEventListener('change',function(){
  const h=document.getElementById('rating-hint');if(h)h.textContent=ratingLabels[this.value]||'';
}));

async function loadBookDetail(){
  const res=await apiFetch(`/Project RB/api/books.php?action=detail&id=${BOOK_ID}`);
  const c=document.getElementById('book-detail-content');
  if(!res.success){
    c.innerHTML=`<div class="empty-state"><div class="empty-icon">❌</div><h5 style="color:var(--primary)">Buku tidak ditemukan</h5><a href="/Project RB/books.php" class="btn-primary-custom mt-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a></div>`;
    return;
  }
  const b=res.data;
  document.title=`${b.title} – Readify Review`;
  document.getElementById('breadcrumb-title').textContent=b.title;
  const avgRating=parseFloat(b.avg_rating||0);
  c.innerHTML=`
    <div class="row g-4 g-lg-5">
      <div class="col-md-3">
        <div class="detail-cover">
          ${b.cover_src?`<img src="${escHtml(b.cover_src)}" alt="${escHtml(b.title)}" onerror="this.parentElement.innerHTML='<div class=\\'detail-cover-placeholder\\'>📖</div>'">`:`<div class="detail-cover-placeholder">📖</div>`}
        </div>
        <div class="mt-3 d-grid gap-2">
          ${IS_LOGGED?`<button class="btn-accent justify-content-center" onclick="document.getElementById('reviewText').focus();document.getElementById('reviewText').scrollIntoView({behavior:'smooth',block:'center'})"><i class="bi bi-chat-text me-1"></i>Tulis Ulasan</button>`:''}
          ${IS_LOGGED?`<button class="btn-outline-custom justify-content-center" id="wishlistBtn" onclick="toggleWishlist()"><i class="bi bi-bookmark me-1" id="wishlistIcon"></i><span id="wishlistLabel">Simpan ke Wishlist</span></button>`:''}
          ${IS_ADMIN?`<a href="/Project RB/dashboard.php" class="btn-outline-custom justify-content-center"><i class="bi bi-pencil-square me-1"></i>Kelola Buku</a>`:''}
          <a href="/Project RB/books.php" class="btn-outline-custom justify-content-center"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
      </div>
      <div class="col-md-9">
        <div class="mb-2">
          <span class="detail-tag"><i class="bi bi-tag me-1"></i>${escHtml(b.category)}</span>
        </div>
        <h1 style="font-family:'Merriweather',serif;font-size:clamp(1.35rem,3vw,2rem);font-weight:700;color:var(--primary);margin-bottom:.3rem;line-height:1.28">${escHtml(b.title)}</h1>
        <p style="color:var(--text-muted);font-size:.93rem;margin-bottom:1.2rem"><i class="bi bi-person-fill me-1" style="color:var(--accent)"></i><strong>${escHtml(b.author)}</strong></p>
        <div style="background:var(--bg2);border:1px solid var(--border);border-radius:var(--radius);padding:1rem 1.3rem;display:inline-flex;align-items:center;gap:1.2rem;margin-bottom:1.4rem;flex-wrap:wrap">
          <div class="avg-rating-big">${avgRating.toFixed(1)}</div>
          <div>
            <div style="font-size:1.2rem;color:var(--star)">${renderStars(b.avg_rating)}</div>
            <div style="font-size:.8rem;color:var(--text-muted);margin-top:.1rem">${b.review_count||0} ulasan dari pembaca</div>
          </div>
        </div>
        <div class="divider"></div>
        <h6 style="font-weight:700;color:var(--primary);margin-bottom:.5rem;font-size:.85rem;text-transform:uppercase;letter-spacing:.05em">Deskripsi</h6>
        <p style="color:var(--text);line-height:1.8;max-width:640px;font-size:.92rem">${escHtml(b.description||'Belum ada deskripsi untuk buku ini.')}</p>
      </div>
    </div>`;
}

// Simpan referensi review milik user yang sedang login
let myReviewData = null;

async function loadReviews(){
  const res=await apiFetch(`/Project RB/api/reviews.php?action=list&book_id=${BOOK_ID}`);
  const c=document.getElementById('reviews-list'),cnt=document.getElementById('reviews-count');

  // Reset data review milik user
  myReviewData = null;

  if(!res.success||!res.data.length){
    if(cnt)cnt.textContent='0 ulasan';
    c.innerHTML=`<div class="empty-state" style="padding:2rem"><div class="empty-icon">💬</div><p>Belum ada ulasan.${IS_LOGGED?' Jadilah yang pertama!':''}</p></div>`;
    updateMyReviewPanel();
    return;
  }
  if(cnt)cnt.textContent=`${res.data.length} ulasan`;

  c.innerHTML=res.data.map(r=>{
    const ini=(r.username||'U').charAt(0).toUpperCase();
    const own=r.user_id==CURRENT_USER_ID;
    const can=IS_LOGGED&&(own||IS_ADMIN);

    // Temukan review milik user login
    if(own) myReviewData = r;

    // Tombol edit/hapus di kartu hanya untuk admin;
    // untuk user sendiri sudah ada di panel samping
    const showCardActions = IS_ADMIN && !own;

    return`<div class="review-card" id="review-${r.id}">
      <div class="d-flex gap-3">
        <div class="review-avatar">${ini}</div>
        <div class="flex-grow-1">
          <div class="d-flex justify-content-between flex-wrap gap-2 mb-1">
            <div>
              <span class="review-username">${escHtml(r.username)}</span>${own?'<span class="badge-kamu ms-2">Kamu</span>':''}
              <div class="review-date">${formatDate(r.created_at)}</div>
            </div>
            <div class="d-flex align-items-center gap-2">
              <div style="color:var(--star);font-size:.95rem">${renderStars(r.rating)}</div>
              ${showCardActions?`<div class="d-flex gap-1">
                <button class="btn-sm-icon" style="background:#fde8e8;color:var(--danger)" onclick="deleteReview(${r.id})"><i class="bi bi-trash-fill"></i></button>
              </div>`:''}
            </div>
          </div>
          <p class="review-text mb-0">${escHtml(r.review)}</p>
        </div>
      </div>
    </div>`;
  }).join('');

  // Update panel form/tombol di sidebar
  updateMyReviewPanel();
}

/**
 * updateMyReviewPanel()
 * Tampilkan panel ringkasan review (+ tombol Edit & Hapus) jika user
 * sudah pernah review. Tampilkan form tulis ulasan jika belum.
 */
function updateMyReviewPanel() {
  if (!IS_LOGGED) return;
  const panelReview  = document.getElementById('myReviewPanel');
  const panelForm    = document.getElementById('reviewFormPanel');
  if (!panelReview || !panelForm) return;

  if (myReviewData) {
    // User sudah punya review → tampilkan panel ringkasan
    document.getElementById('myReviewStars').innerHTML = renderStars(myReviewData.rating);
    document.getElementById('myReviewText').textContent = myReviewData.review;
    panelReview.style.display = '';
    panelForm.style.display   = 'none';
  } else {
    // Belum ada review → tampilkan form tulis
    panelReview.style.display = 'none';
    panelForm.style.display   = '';
  }
}

/** Dipanggil saat tombol "Edit Ulasan" di panel samping diklik */
function triggerEditMyReview() {
  if (!myReviewData) return;
  // Tampilkan form edit, sembunyikan panel ringkasan
  document.getElementById('myReviewPanel').style.display  = 'none';
  document.getElementById('reviewFormPanel').style.display = '';
  // Isi form dengan data review yang ada
  editReview(myReviewData.id, myReviewData.rating, myReviewData.review);
}

/** Hapus review milik user sendiri (dipanggil dari tombol di panel samping) */
async function deleteMyReview() {
  if (!myReviewData) return;
  deleteReview(myReviewData.id);
}

if(IS_LOGGED){
  document.getElementById('reviewForm').addEventListener('submit',async e=>{
    e.preventDefault();
    const form=e.target,rating=form.querySelector('input[name="rating"]:checked'),review=document.getElementById('reviewText').value.trim(),revId=document.getElementById('review-id').value;
    if(!rating){document.getElementById('rating-error').style.display='block';return;}
    document.getElementById('rating-error').style.display='none';
    if(!review){const err=document.getElementById('review-err');err.style.visibility='visible';document.getElementById('reviewText').classList.add('is-invalid');return;}
    document.getElementById('reviewText').classList.remove('is-invalid');
    const btn=document.getElementById('submitReviewBtn');
    btn.disabled=true;btn.innerHTML='<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';
    const res=await apiFetch(`/Project RB/api/reviews.php?action=${revId?'update':'create'}`,{method:'POST',body:new FormData(form)});
    btn.disabled=false;btn.innerHTML='<i class="bi bi-send-fill me-1"></i>Kirim Ulasan';
    if(res.success){Toast.show(res.message,'success');resetReviewForm();loadReviews();loadBookDetail();}
    else Toast.show(res.message,'error');
  });
}

function editReview(id,rating,text){
  document.getElementById('review-id').value=id;
  document.getElementById('reviewText').value=text;
  if(cc)cc.textContent=text.length;
  const r=document.querySelector(`input[name="rating"][value="${rating}"]`);
  if(r){r.checked=true;const h=document.getElementById('rating-hint');if(h)h.textContent=ratingLabels[rating]||'';}
  const ft=document.getElementById('form-title');if(ft)ft.textContent='Edit Ulasan';
  document.getElementById('submitReviewBtn').innerHTML='<i class="bi bi-arrow-repeat me-1"></i>Perbarui';
  document.getElementById('cancelEditBtn').style.display='flex';
  document.getElementById('reviewText').scrollIntoView({behavior:'smooth',block:'center'});
}

function resetReviewForm(){
  const f=document.getElementById('reviewForm');if(!f)return;
  f.reset();document.getElementById('review-id').value='';
  if(cc)cc.textContent='0';
  const ft=document.getElementById('form-title');if(ft)ft.textContent='Tulis Ulasan';
  document.getElementById('rating-error').style.display='none';
  document.getElementById('rating-hint').textContent='';
  document.getElementById('submitReviewBtn').innerHTML='<i class="bi bi-send-fill me-1"></i>Kirim Ulasan';
  document.getElementById('cancelEditBtn').style.display='none';
  document.getElementById('reviewText').classList.remove('is-invalid');
  const err=document.getElementById('review-err');if(err)err.style.visibility='hidden';
  // Kembalikan ke tampilan panel review jika user sudah punya review
  updateMyReviewPanel();
}

async function deleteReview(id){
  if(!confirmDelete('Hapus ulasan ini?'))return;
  const card=document.getElementById(`review-${id}`);if(card)card.style.opacity='.4';
  const fd=new FormData();fd.append('id',id);
  const res=await apiFetch('/Project RB/api/reviews.php?action=delete',{method:'POST',body:fd});
  if(res.success){Toast.show(res.message,'success');loadReviews();loadBookDetail();}
  else{if(card)card.style.opacity='1';Toast.show(res.message,'error');}
}


// ── Wishlist ─────────────────────────────────────────────────
function setWishlistUI(inWishlist) {
  const btn   = document.getElementById('wishlistBtn');
  const icon  = document.getElementById('wishlistIcon');
  const label = document.getElementById('wishlistLabel');
  if (!btn) return;
  if (inWishlist) {
    icon.className  = 'bi bi-bookmark-heart-fill me-1';
    icon.style.color = 'var(--accent)';
    label.textContent = 'Di Wishlist';
    btn.style.borderColor = 'var(--accent)';
    btn.style.color = 'var(--accent)';
  } else {
    icon.className  = 'bi bi-bookmark me-1';
    icon.style.color = '';
    label.textContent = 'Simpan ke Wishlist';
    btn.style.borderColor = '';
    btn.style.color = '';
  }
}

async function checkWishlist() {
  if (!IS_LOGGED) return;
  const res = await apiFetch(`/Project RB/api/wishlist.php?action=check&book_id=${BOOK_ID}`);
  if (res.success) setWishlistUI(res.in_wishlist);
}

async function toggleWishlist() {
  const btn = document.getElementById('wishlistBtn');
  if (btn) btn.disabled = true;
  const fd = new FormData();
  fd.append('book_id', BOOK_ID);
  const res = await apiFetch('/Project RB/api/wishlist.php?action=toggle', {method:'POST', body:fd});
  if (btn) btn.disabled = false;
  if (res.success) {
    setWishlistUI(res.in_wishlist);
    Toast.show(res.message, 'success');
  } else {
    Toast.show(res.message, 'error');
  }
}

loadBookDetail();loadReviews();if(IS_LOGGED)checkWishlist();
</script>
</body>
</html>
