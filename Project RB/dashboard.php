<?php
require_once __DIR__ . '/config/session.php';
requireAdmin();
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard Admin – Readify Review</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
  <link rel="stylesheet" href="/Project RB/css/style.css"/>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid px-4">
    <a class="navbar-brand" href="/Project RB/index.php">
      <span class="brand-icon"><img src="/Project RB/uploads/logo.png" alt="Readify Logo" style="height: 28px; width: auto; object-fit: contain; vertical-align: middle; margin-right: 4px;"/></span><span>Readify<span class="brand-accent">.</span></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <li class="nav-item"><a class="nav-link" href="/Project RB/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/Project RB/books.php">Books</a></li>
        <li class="nav-item"><a class="nav-link active" href="/Project RB/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($user['username']) ?> <span class="badge-admin ms-1">Admin</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="/Project RB/books.php"><i class="bi bi-grid me-2"></i>Lihat Katalog</a></li>
            <li><hr class="dropdown-divider"/></li>
            <li><a class="dropdown-item" href="/Project RB/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- DASHBOARD HEADER -->
<div class="dashboard-header">
  <div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div>
        <h1 style="font-family:'Merriweather',serif;font-size:1.5rem;font-weight:700;color:var(--primary);margin-bottom:.15rem">
          <i class="bi bi-speedometer2 me-2" style="color:var(--accent)"></i>Dashboard Admin
        </h1>
        <p style="color:var(--text-muted);margin:0;font-size:.88rem">Selamat datang, <strong style="color:var(--primary)"><?= htmlspecialchars($user['username']) ?></strong> 👋</p>
      </div>
      <button class="btn-primary-custom" data-bs-toggle="modal" data-bs-target="#bookModal" onclick="openAddBookModal()">
        <i class="bi bi-plus-lg me-1"></i>Tambah Buku
      </button>
    </div>
  </div>
</div>

<!-- STATS CARDS -->
<div class="container-fluid px-4 py-4">
  <div class="row g-3 mb-4">
    <div class="col-6 col-sm-3">
      <div class="dash-stat-card">
        <div class="dash-stat-icon brown"><i class="bi bi-book-fill"></i></div>
        <div><div class="dash-stat-value" id="stat-total-books">–</div><div class="dash-stat-label">Total Buku</div></div>
      </div>
    </div>
    <div class="col-6 col-sm-3">
      <div class="dash-stat-card">
        <div class="dash-stat-icon gold"><i class="bi bi-chat-quote-fill"></i></div>
        <div><div class="dash-stat-value" id="stat-total-reviews">–</div><div class="dash-stat-label">Total Ulasan</div></div>
      </div>
    </div>
    <div class="col-6 col-sm-3">
      <div class="dash-stat-card">
        <div class="dash-stat-icon green"><i class="bi bi-star-fill"></i></div>
        <div><div class="dash-stat-value" id="stat-avg-rating">–</div><div class="dash-stat-label">Rata-rata Rating</div></div>
      </div>
    </div>
    <div class="col-6 col-sm-3">
      <div class="dash-stat-card">
        <div class="dash-stat-icon" style="background:rgba(108,99,255,.15);color:var(--primary)"><i class="bi bi-people-fill"></i></div>
        <div><div class="dash-stat-value" id="stat-total-users">–</div><div class="dash-stat-label">Total User</div></div>
      </div>
    </div>
  </div>

  <!-- TAB NAV -->
  <div style="display:flex;gap:.25rem;border-bottom:2px solid var(--border);margin-bottom:1.5rem">
    <button class="dash-tab-btn active" id="tabBooksBtn" onclick="switchDashTab('books',this)">
      <i class="bi bi-book me-1"></i>Manajemen Buku
    </button>
    <button class="dash-tab-btn" id="tabUsersBtn" onclick="switchDashTab('users',this)">
      <i class="bi bi-people me-1"></i>Data User
    </button>
    <button class="dash-tab-btn" id="tabSettingsBtn" onclick="switchDashTab('settings',this)">
      <i class="bi bi-palette me-1"></i>Pengaturan Tampilan
    </button>
  </div>

  <!-- TAB: BUKU -->
  <div id="tab-books" class="dash-tab-panel">
    <div class="table-card">
      <div class="table-card-header">
        <h5><i class="bi bi-table" style="color:var(--accent)"></i>Manajemen Buku</h5>
        <div class="d-flex gap-2 align-items-center flex-wrap">
          <div style="position:relative;max-width:240px">
            <i class="bi bi-search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.82rem"></i>
            <input type="text" id="dashSearchInput" class="form-control" placeholder="Cari buku..." style="padding-left:2.1rem!important;font-size:.84rem" autocomplete="off"/>
          </div>
          <button class="btn-accent" style="padding:.42rem .95rem;font-size:.82rem" data-bs-toggle="modal" data-bs-target="#bookModal" onclick="openAddBookModal()">
            <i class="bi bi-plus-lg me-1"></i>Tambah
          </button>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-hover" id="booksTable">
          <thead>
            <tr>
              <th style="width:42px">#</th>
              <th>Judul Buku</th>
              <th>Penulis</th>
              <th>Kategori</th>
              <th style="width:90px">Rating</th>
              <th style="width:80px">Ulasan</th>
              <th style="width:120px">Aksi</th>
            </tr>
          </thead>
          <tbody id="books-table-body">
            <tr><td colspan="7" class="text-center py-4"><div class="spinner-border" style="color:var(--accent);width:2rem;height:2rem"></div></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- TAB: USER -->
  <div id="tab-users" class="dash-tab-panel" style="display:none">
    <div class="table-card">
      <div class="table-card-header">
        <h5><i class="bi bi-people" style="color:var(--accent)"></i>Data User Terdaftar</h5>
        <div style="position:relative;max-width:240px">
          <i class="bi bi-search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.82rem"></i>
          <input type="text" id="userSearchInput" class="form-control" placeholder="Cari user..." style="padding-left:2.1rem!important;font-size:.84rem" autocomplete="off"/>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-hover" id="usersTable">
          <thead>
            <tr>
              <th style="width:42px">#</th>
              <th>Username</th>
              <th>Email</th>
              <th style="width:90px">Role</th>
              <th style="width:90px">Ulasan</th>
              <th style="width:110px">Bergabung</th>
            </tr>
          </thead>
          <tbody id="users-table-body">
            <tr><td colspan="6" class="text-center py-4"><div class="spinner-border" style="color:var(--accent);width:2rem;height:2rem"></div></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- TAB: PENGATURAN TAMPILAN -->
  <div id="tab-settings" class="dash-tab-panel" style="display:none">
    <div class="table-card">
      <div class="table-card-header">
        <h5><i class="bi bi-palette" style="color:var(--accent)"></i>Pengaturan Tampilan Homepage</h5>
      </div>
      <div class="p-4">

        <!-- Hero Image Section -->
        <div style="max-width:640px">
          <h6 style="font-weight:700;color:var(--primary);margin-bottom:.3rem">
            <i class="bi bi-image me-2" style="color:var(--accent)"></i>Gambar Hero Homepage
          </h6>
          <p style="font-size:.85rem;color:var(--text-muted);margin-bottom:1.25rem">
            Gambar yang tampil di bagian kanan atas halaman utama. Format JPG, PNG, atau WebP. Maks. 5 MB.
          </p>

          <!-- Preview current hero -->
          <div style="margin-bottom:1.25rem">
            <div style="font-size:.78rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.5rem">Preview Saat Ini</div>
            <div style="position:relative;width:100%;max-width:480px;height:220px;border-radius:var(--radius);overflow:hidden;border:2px solid var(--border);background:var(--bg2)">
              <img id="heroCurrentPreview" src="" alt="Hero preview"
                   style="width:100%;height:100%;object-fit:cover;object-position:center right"
                   onerror="this.style.display='none';document.getElementById('heroPreviewFallback').style.display='flex'"/>
              <div id="heroPreviewFallback" style="display:none;position:absolute;inset:0;align-items:center;justify-content:center;font-size:3rem;color:var(--accent)">🖼️</div>
            </div>
          </div>

          <!-- Upload form -->
          <form id="heroUploadForm" novalidate>
            <div style="margin-bottom:1rem">
              <label class="form-label" for="heroFileInput">Upload Gambar Baru</label>
              <input type="file" class="form-control" id="heroFileInput" name="hero_image"
                     accept="image/jpeg,image/png,image/webp"
                     onchange="previewHeroFile(this)"/>
              <small class="form-text">JPG, PNG, WebP · maks. 5 MB · Disarankan lebar > 900px</small>
            </div>

            <!-- New image preview -->
            <div id="heroNewPreviewBox" style="display:none;margin-bottom:1rem">
              <div style="font-size:.78rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.5rem">Preview Gambar Baru</div>
              <img id="heroNewPreview" src="" alt="New hero preview"
                   style="max-height:160px;border-radius:var(--radius);border:2px solid var(--accent);object-fit:cover"/>
            </div>

            <div class="d-flex gap-2 flex-wrap">
              <button type="button" class="btn-primary-custom" id="heroSaveBtn" onclick="saveHeroImage()">
                <i class="bi bi-cloud-upload me-1"></i>Simpan Gambar Baru
              </button>
              <button type="button" class="btn-outline-custom" onclick="resetHeroImage()" style="border-color:var(--danger);color:var(--danger)">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset ke Default
              </button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>

</div>

<!-- MODAL TAMBAH/EDIT -->
<div class="modal fade" id="bookModal" tabindex="-1" aria-labelledby="bookModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bookModalLabel"><i class="bi bi-book me-2" style="color:var(--accent)"></i>Tambah Buku Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="bookForm" novalidate>
        <div class="modal-body">
          <input type="hidden" id="bookId" name="id" value=""/>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" for="bookTitle">Judul <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="bookTitle" name="title" placeholder="Judul buku" required maxlength="255"/>
              <div class="invalid-feedback">Judul wajib diisi.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="bookAuthor">Penulis <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="bookAuthor" name="author" placeholder="Nama penulis" required maxlength="150"/>
              <div class="invalid-feedback">Penulis wajib diisi.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="bookCategory">Kategori <span class="text-danger">*</span></label>
              <select class="form-select" id="bookCategory" name="category" required>
                <option value="">– Pilih Kategori –</option>
                <option>Self-Help</option><option>Novel</option><option>Finance</option>
                <option>Filsafat</option><option>Fiksi Sains</option><option>Biografi</option>
                <option>Teknologi</option><option>Lainnya</option>
              </select>
              <div class="invalid-feedback">Kategori wajib dipilih.</div>
            </div>
            <div class="col-12">
              <input type="hidden" id="bookCoverImageCurrent" name="cover_image_current" value=""/>
              <label class="form-label">Cover Buku <small style="color:var(--text-muted)">(opsional)</small></label>
              <div id="paneUpload">
                <input type="file" class="form-control" id="bookCoverFile" name="cover_image" accept="image/jpeg,image/png,image/webp,image/gif"/>
                <small class="form-text">JPG, PNG, WebP · maks. 2MB</small>
                <div id="existingCoverNote" class="mt-1" style="display:none;font-size:.78rem;color:var(--text-muted)">
                  <i class="bi bi-image me-1"></i>Sudah ada cover lokal. Upload baru untuk mengganti.
                </div>
              </div>
            </div>
            <div class="col-12" id="coverPreviewBox" style="display:none">
              <img id="coverPreview" src="" alt="Preview" style="height:85px;border-radius:var(--radius);object-fit:cover;border:1px solid var(--border)"/>
            </div>
            <div class="col-12">
              <label class="form-label" for="bookDesc">Deskripsi <small style="color:var(--text-muted)">(opsional)</small></label>
              <textarea class="form-control" id="bookDesc" name="description" rows="4" placeholder="Sinopsis singkat..." maxlength="1000"></textarea>
              <small style="color:var(--text-muted)"><span id="descCount">0</span>/1000</small>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-outline-custom" data-bs-dismiss="modal"><i class="bi bi-x me-1"></i>Batal</button>
          <button type="submit" class="btn-primary-custom" id="bookSubmitBtn"><i class="bi bi-floppy-fill me-1"></i>Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div id="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/Project RB/js/app.js?v=<?= time() ?>"></script>
<script src="/Project RB/js/dashboard.js?v=<?= time() ?>"></script>
<script>
// Char counter untuk textarea deskripsi
(function(){
  const dc = document.getElementById('bookDesc');
  const dcc = document.getElementById('descCount');
  if (dc && dcc) {
    dc.addEventListener('input', function() { dcc.textContent = this.value.length; });
  }
})();

// ── Settings Tab: Hero Image ───────────────────────────────
async function loadHeroSettings() {
  const res = await apiFetch('/Project RB/api/settings.php?action=get');
  if (res.success && res.data && res.data.hero_image) {
    const img = document.getElementById('heroCurrentPreview');
    if (img) {
      img.src = res.data.hero_image + '?t=' + Date.now();
      img.style.display = '';
      document.getElementById('heroPreviewFallback').style.display = 'none';
    }
  }
}

function previewHeroFile(input) {
  const box     = document.getElementById('heroNewPreviewBox');
  const preview = document.getElementById('heroNewPreview');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      preview.src       = e.target.result;
      box.style.display = '';
    };
    reader.readAsDataURL(input.files[0]);
  } else {
    box.style.display = 'none';
  }
}

async function saveHeroImage() {
  const fileInput = document.getElementById('heroFileInput');
  if (!fileInput || !fileInput.files || !fileInput.files[0]) {
    Toast.show('Pilih file gambar terlebih dahulu.', 'error');
    return;
  }

  const btn = document.getElementById('heroSaveBtn');
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

  const fd = new FormData();
  fd.append('hero_image', fileInput.files[0]);

  const res = await apiFetch('/Project RB/api/settings.php?action=update_hero', { method: 'POST', body: fd });

  btn.disabled = false;
  btn.innerHTML = '<i class="bi bi-cloud-upload me-1"></i>Simpan Gambar Baru';

  if (res.success) {
    Toast.show(res.message, 'success');
    // Update preview saat ini dengan gambar baru
    const img = document.getElementById('heroCurrentPreview');
    if (img && res.hero_image) img.src = res.hero_image + '?t=' + Date.now();
    // Reset form
    fileInput.value = '';
    document.getElementById('heroNewPreviewBox').style.display = 'none';
  } else {
    Toast.show(res.message || 'Gagal menyimpan gambar.', 'error');
  }
}

async function resetHeroImage() {
  if (!confirmDelete('Reset hero image ke tampilan default?\nGambar yang sudah diupload akan dihapus.')) return;

  const res = await apiFetch('/Project RB/api/settings.php?action=reset_hero', { method: 'POST' });
  if (res.success) {
    Toast.show(res.message, 'success');
    const img = document.getElementById('heroCurrentPreview');
    if (img && res.hero_image) img.src = res.hero_image + '?t=' + Date.now();
  } else {
    Toast.show(res.message || 'Gagal mereset.', 'error');
  }
}

// Override switchDashTab agar memuat settings saat tab dibuka
const _origSwitch = switchDashTab;
window.switchDashTab = function(name, btn) {
  _origSwitch(name, btn);
  if (name === 'settings') loadHeroSettings();
};
</script>
</body>
</html>
