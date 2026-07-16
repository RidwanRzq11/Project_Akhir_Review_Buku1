/**
 * js/dashboard.js – Logika Halaman Admin Dashboard (dashboard.php)
 * ══════════════════════════════════════════════════════════
 * PERAN FILE INI:
 *   Mengelola semua interaksi di halaman admin, yaitu:
 *   - Menampilkan statistik platform (total buku, review, user, rating)
 *   - Tabel manajemen buku dengan fitur Tambah / Edit / Hapus (CRUD)
 *   - Tabel daftar user yang terdaftar
 *   - Search buku secara live (tanpa reload halaman)
 *   - Modal form untuk tambah & edit buku (termasuk upload cover)
 *
 * DEPENDENSI:
 *   - js/app.js      → apiFetch(), Toast, debounce(), confirmDelete()
 *   - Bootstrap 5    → Modal, Spinner
 *   - api/books.php  → sumber data buku (GET, POST create/update/delete)
 *   - api/users.php  → sumber data user (GET list)
 */

'use strict';

// Cache semua data buku dari server — dipakai untuk filter live tanpa re-fetch
let allBooks = [];

// Inisialisasi modal Bootstrap untuk form Tambah/Edit Buku
const bookModalEl = document.getElementById('bookModal');
const bookModal   = bootstrap.Modal.getOrCreateInstance(bookModalEl);

/**
 * escHtml(str)
 * Escape karakter HTML untuk mencegah XSS saat menyisipkan
 * teks dari database ke dalam innerHTML.
 */
function escHtml(str) {
  const d = document.createElement('div');
  d.textContent = str || '';
  return d.innerHTML;
}

/**
 * getCoverSrc(b)
 * Menentukan URL cover buku untuk ditampilkan di tabel.
 * Prioritas: cover_src dari API (sudah lengkap) → gambar lokal → URL eksternal
 */
function getCoverSrc(b) {
  if (b.cover_src)   return b.cover_src;
  if (b.cover_image) return '/Project RB/uploads/covers/' + b.cover_image;
  if (b.cover_url)   return b.cover_url;
  return null;
}

// ══════════════════════════════════════════════════════════
// MANAJEMEN DATA BUKU
// ══════════════════════════════════════════════════════════

/**
 * loadBooks()
 * Ambil semua data buku dari api/books.php lalu:
 * 1. Simpan ke cache allBooks
 * 2. Hitung & tampilkan statistik di stat cards
 * 3. Render ke tabel HTML
 * Dipanggil saat halaman pertama kali dibuka dan setelah operasi CRUD.
 */
async function loadBooks() {
  showTableLoading(); // Tampilkan spinner loading di tabel
  const res = await apiFetch('/Project RB/api/books.php');
  if (!res.success) {
    Toast.show('Gagal memuat data buku.', 'error');
    document.getElementById('books-table-body').innerHTML = `
      <tr><td colspan="7">
        <div class="empty-state py-3">
          <div class="empty-icon">⚠️</div>
          <p>Gagal memuat data. <button class="btn-outline-custom" style="font-size:.8rem;padding:.4rem 1rem;margin-top:.5rem" onclick="loadBooks()">Coba Lagi</button></p>
        </div>
      </td></tr>`;
    return;
  }

  allBooks = res.data;
  updateStats(allBooks);
  renderTable(allBooks);
}

function showTableLoading() {
  document.getElementById('books-table-body').innerHTML = `
    <tr><td colspan="7" class="text-center py-4">
      <div class="spinner-border" style="width:2rem;height:2rem;color:var(--primary)"></div>
      <p class="text-muted-custom mt-2 mb-0" style="font-size:.85rem">Memuat data...</p>
    </td></tr>`;
}

/**
 * updateStats(books)
 * Hitung dan tampilkan angka di 4 kartu statistik:
 * - Total Buku  : jumlah elemen array books
 * - Total Review: jumlah semua review_count dari tiap buku
 * - Rating Rata² : rata-rata avg_rating dari buku yang sudah diulas
 * - Total User  : diisi terpisah oleh loadUserCount()
 * Angka ditampilkan dengan animasi "count-up" agar terkesan dinamis.
 */
function updateStats(books) {
  const totalBooks   = books.length;
  const totalReviews = books.reduce((s, b) => s + parseInt(b.review_count || 0), 0);
  const rated        = books.filter(b => b.avg_rating && parseFloat(b.avg_rating) > 0);
  const avgRating    = rated.length
    ? (rated.reduce((s, b) => s + parseFloat(b.avg_rating), 0) / rated.length).toFixed(1)
    : '–';

  animateCounter('stat-total-books',   totalBooks);
  animateCounter('stat-total-reviews', totalReviews);
  document.getElementById('stat-avg-rating').textContent = avgRating;
}

/**
 * animateCounter(id, target)
 * Animasi angka dari 0 ke target dalam ~600ms.
 * Membuat stat card terasa "hidup" saat pertama kali muncul.
 */
function animateCounter(id, target) {
  const el    = document.getElementById(id);
  const dur   = 600, step = 16; // durasi total & interval per step (ms)
  const steps = dur / step;
  let current = 0;
  const inc   = (target - 0) / steps;
  const timer = setInterval(() => {
    current += inc;
    if (current >= target) { el.textContent = target; clearInterval(timer); }
    else el.textContent = Math.floor(current);
  }, step);
}

/**
 * renderTable(books)
 * Mengubah array buku menjadi baris-baris HTML tabel.
 * Setiap baris memiliki 3 tombol aksi: 👁 Lihat, ✏ Edit, 🗑 Hapus.
 * Dipanggil setiap kali data atau filter berubah.
 */
function renderTable(books) {
  const tbody = document.getElementById('books-table-body');

  if (books.length === 0) {
    tbody.innerHTML = `
      <tr><td colspan="7">
        <div class="empty-state py-4">
          <div class="empty-icon">📭</div>
          <p>Belum ada buku yang sesuai.</p>
          <button class="btn-primary-custom mt-2" style="font-size:.85rem;padding:.5rem 1.4rem"
                  onclick="openAddBookModal()" data-bs-toggle="modal" data-bs-target="#bookModal">
            <i class="bi bi-plus-lg"></i> Tambah Buku Pertama
          </button>
        </div>
      </td></tr>`;
    return;
  }

  tbody.innerHTML = books.map((b, i) => {
    const coverSrc = getCoverSrc(b);
    const rating   = parseFloat(b.avg_rating || 0).toFixed(1);
    return `
    <tr id="row-${b.id}">
      <td class="text-muted-custom fw-600">${i + 1}</td>
      <td>
        <div class="d-flex align-items-center gap-2">
          ${coverSrc
            ? `<img src="${escHtml(coverSrc)}" alt="" loading="lazy"
                    style="width:36px;height:48px;object-fit:cover;border-radius:5px;flex-shrink:0"
                    onerror="this.style.display='none'">`
            : `<div style="width:36px;height:48px;background:var(--bg2);border-radius:5px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0">📖</div>`}
          <div>
            <div class="fw-600" style="font-size:.9rem;line-height:1.3">${escHtml(b.title)}</div>
            ${b.description
              ? `<div style="font-size:.75rem;color:var(--text-muted);max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${escHtml(b.description)}</div>`
              : ''}
          </div>
        </div>
      </td>
      <td style="font-size:.88rem">${escHtml(b.author)}</td>
      <td>
        <span style="background:rgba(108,99,255,.2);color:var(--primary);border-radius:50px;padding:.2rem .75rem;font-size:.75rem;font-weight:600;white-space:nowrap">
          ${escHtml(b.category)}
        </span>
      </td>
      <td>
        <div class="d-flex align-items-center gap-1">
          <i class="bi bi-star-fill" style="color:var(--star);font-size:.75rem"></i>
          <span style="font-size:.88rem;font-weight:600">${rating}</span>
        </div>
      </td>
      <td>
        <span style="background:rgba(67,217,173,.15);color:var(--accent);border-radius:50px;padding:.2rem .6rem;font-size:.75rem;font-weight:600">
          ${b.review_count || 0}
        </span>
      </td>
      <td>
        <div class="d-flex gap-1 flex-nowrap">
          <button class="btn btn-sm" title="Lihat Detail"
                  style="background:rgba(67,217,173,.2);color:var(--accent);border:none;border-radius:6px;padding:.28rem .55rem"
                  onclick="location.href='/Project RB/detail.php?id=${b.id}'">
            <i class="bi bi-eye-fill"></i>
          </button>
          <button class="btn btn-sm" title="Edit Buku"
                  style="background:rgba(108,99,255,.2);color:var(--primary);border:none;border-radius:6px;padding:.28rem .55rem"
                  onclick="openEditBookModal(${b.id})">
            <i class="bi bi-pencil-fill"></i>
          </button>
          <button class="btn btn-sm" title="Hapus Buku"
                  style="background:rgba(192,57,43,.15);color:var(--danger);border:none;border-radius:6px;padding:.28rem .55rem"
                  onclick="deleteBook(${b.id})">
            <i class="bi bi-trash-fill"></i>
          </button>
        </div>
      </td>
    </tr>`;
  }).join('');
}

// ── Search live di dashboard ──────────────────────────────
// Filter allBooks di sisi browser (tidak re-fetch API) menggunakan debounce
// sehingga filter baru berjalan 300ms setelah user berhenti mengetik.
document.getElementById('dashSearchInput').addEventListener('input', debounce(function () {
  const q = this.value.toLowerCase().trim();
  const filtered = allBooks.filter(b =>
    b.title.toLowerCase().includes(q) ||
    b.author.toLowerCase().includes(q) ||
    b.category.toLowerCase().includes(q)
  );
  renderTable(filtered);
}, 300));

// ══════════════════════════════════════════════════════════
// FORM MODAL – Tambah & Edit Buku
// ══════════════════════════════════════════════════════════

/**
 * setCoverTab(tab)
 * Hanya mode 'upload' yang tersedia. Fungsi ini dipertahankan
 * agar pemanggilan dari kode lain tidak error.
 */
function setCoverTab(tab) {
  // Hanya satu pane upload yang digunakan
  const cf = document.getElementById('bookCoverFile');
  if (cf && tab !== 'upload') cf.value = '';
}

/**
 * updateCoverPreview(url)
 * Menampilkan preview gambar cover di dalam modal.
 * Jika URL valid, gambar ditampilkan; jika kosong atau error, disembunyikan.
 * Listener di bawahnya memanggil fungsi ini saat file dipilih atau URL diketik.
 */
function updateCoverPreview(url) {
  const previewBox = document.getElementById('coverPreviewBox');
  const preview    = document.getElementById('coverPreview');
  if (!preview) return;

  if (url) {
    preview.src            = url;
    preview.style.display  = '';
    if (previewBox) previewBox.style.display = 'block';
    preview.onerror = () => {
      preview.style.display = 'none';
      if (previewBox) previewBox.style.display = 'none';
    };
  } else {
    if (previewBox) previewBox.style.display = 'none';
    preview.src = '';
  }
}

// Listener: file dipilih → preview via FileReader
const coverFileInput = document.getElementById('bookCoverFile');
if (coverFileInput) {
  coverFileInput.addEventListener('change', function () {
    if (this.files && this.files[0]) {
      const reader = new FileReader();
      reader.onload = e => updateCoverPreview(e.target.result);
      reader.readAsDataURL(this.files[0]);
    } else {
      updateCoverPreview('');
    }
  });
}

// Listener URL dihapus — metode URL tidak lagi digunakan

/**
 * openAddBookModal()
 * Reset semua field form ke kondisi kosong lalu buka modal.
 * Dipanggil saat tombol "Tambah Buku" diklik di dashboard.
 */
function openAddBookModal() {
  document.getElementById('bookForm').reset();
  document.getElementById('bookId').value                  = '';
  document.getElementById('bookCoverImageCurrent').value   = '';
  document.getElementById('bookModalLabel').innerHTML      =
    '<i class="bi bi-book me-2" style="color:var(--accent)"></i>Tambah Buku Baru';
  document.getElementById('bookSubmitBtn').innerHTML =
    '<i class="bi bi-floppy-fill me-1"></i>Simpan Buku';
  document.querySelectorAll('#bookForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));

  const existingNote = document.getElementById('existingCoverNote');
  if (existingNote) existingNote.style.display = 'none';
  setCoverTab('upload');
  updateCoverPreview('');
}

/**
 * openEditBookModal(id)
 * Isi form modal dengan data buku yang akan diedit (diambil dari allBooks),
 * lalu buka modal. Tidak perlu request API tambahan karena data sudah ada
 * di cache allBooks yang dimuat saat loadBooks().
 */
function openEditBookModal(id) {
  const book = allBooks.find(b => b.id == id);
  if (!book) { Toast.show('Data buku tidak ditemukan.', 'error'); return; }

  document.getElementById('bookId').value               = book.id;
  document.getElementById('bookTitle').value            = book.title;
  document.getElementById('bookAuthor').value           = book.author;
  document.getElementById('bookCategory').value         = book.category;
  document.getElementById('bookDesc').value             = book.description || '';
  document.getElementById('bookCoverImageCurrent').value = book.cover_image || '';

  // Reset file input
  const fileInput = document.getElementById('bookCoverFile');
  if (fileInput) fileInput.value = '';

  document.getElementById('bookModalLabel').innerHTML =
    `<i class="bi bi-pencil me-2" style="color:var(--accent)"></i>Edit: ${escHtml(book.title)}`;
  document.getElementById('bookSubmitBtn').innerHTML =
    '<i class="bi bi-arrow-repeat me-1"></i>Perbarui Buku';
  document.querySelectorAll('#bookForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));

  const existingNote = document.getElementById('existingCoverNote');

  if (book.cover_image) {
    // Ada cover lokal → tampilkan note
    if (existingNote) existingNote.style.display = 'block';
    updateCoverPreview('/Project RB/uploads/covers/' + book.cover_image);
  } else if (book.cover_url) {
    // Dulu pakai URL → tampilkan preview-nya saja, tanpa tab URL
    if (existingNote) existingNote.style.display = 'none';
    updateCoverPreview(book.cover_url);
  } else {
    if (existingNote) existingNote.style.display = 'none';
    updateCoverPreview('');
  }
  setCoverTab('upload');

  // Update char counter
  const dcc = document.getElementById('descCount');
  if (dcc) dcc.textContent = (book.description || '').length;

  bookModal.show();
}

// ── Submit Form Tambah / Edit Buku ───────────────────────
// Satu listener menangani DUA kasus (tambah & edit) berdasarkan
// apakah field hidden #bookId terisi atau tidak.
// Menggunakan FormData agar file cover bisa dikirim bersama data teks.
document.getElementById('bookForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const form = e.target;

  let valid = true;
  form.querySelectorAll('[required]').forEach(input => {
    if (!input.value.trim()) { input.classList.add('is-invalid'); valid = false; }
    else input.classList.remove('is-invalid');
  });
  if (!valid) { Toast.show('Harap isi semua field yang wajib diisi.', 'error'); return; }

  const btn    = document.getElementById('bookSubmitBtn');
  const isEdit = !!document.getElementById('bookId').value;
  const action = isEdit ? 'update' : 'create';

  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

  const fd  = new FormData(form);
  const res = await apiFetch(`/Project RB/api/books.php?action=${action}`, { method: 'POST', body: fd });

  btn.disabled = false;
  btn.innerHTML = isEdit
    ? '<i class="bi bi-arrow-repeat me-1"></i>Perbarui Buku'
    : '<i class="bi bi-floppy-fill me-1"></i>Simpan Buku';

  if (res.success) {
    Toast.show(res.message, 'success');
    bookModal.hide();
    loadBooks();
  } else {
    Toast.show(res.message || 'Gagal menyimpan buku.', 'error');
  }
});

// Reset form saat modal ditutup
bookModalEl.addEventListener('hidden.bs.modal', () => {
  document.getElementById('bookForm').reset();
  document.getElementById('bookId').value                  = '';
  document.getElementById('bookCoverImageCurrent').value   = '';
  document.querySelectorAll('#bookForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
  const existingNote = document.getElementById('existingCoverNote');
  if (existingNote) existingNote.style.display = 'none';
  setCoverTab('upload');
  updateCoverPreview('');
  const dcc = document.getElementById('descCount');
  if (dcc) dcc.textContent = '0';
  document.getElementById('bookModalLabel').innerHTML =
    '<i class="bi bi-book me-2" style="color:var(--accent)"></i>Tambah Buku Baru';
});

/**
 * deleteBook(id, title)
 * Tampilkan konfirmasi → kirim POST ke api/books.php?action=delete
 * → reload tabel jika berhasil. Baris yang dihapus dibuat transparan
 * sementara agar user tahu proses sedang berjalan.
 */
async function deleteBook(id) {
  const book = allBooks.find(b => b.id == id);
  const title = book ? book.title : 'Buku';
  if (!confirmDelete(`Hapus buku "${title}"?\n\nSemua ulasan yang terkait juga akan ikut terhapus.`)) return;

  const fd = new FormData();
  fd.append('id', id);

  const row = document.getElementById(`row-${id}`);
  if (row) row.style.opacity = '0.4';

  const res = await apiFetch('/Project RB/api/books.php?action=delete', { method: 'POST', body: fd });

  if (res.success) {
    Toast.show(res.message, 'success');
    loadBooks();
  } else {
    if (row) row.style.opacity = '1';
    Toast.show(res.message || 'Gagal menghapus buku.', 'error');
  }
}

// ══════════════════════════════════════════════════════════
// MANAJEMEN TAB & DATA USER
// ══════════════════════════════════════════════════════════

/**
 * switchDashTab(name, btn)
 * Beralih antara tab "Buku" dan "User" di dashboard.
 * Jika pindah ke tab User dan data belum dimuat → panggil loadUsers().
 * Jika sudah dimuat sebelumnya → render langsung dari cache allUsers.
 */
function switchDashTab(name, btn) {
  document.querySelectorAll('.dash-tab-panel').forEach(p => p.style.display = 'none');
  document.querySelectorAll('.dash-tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-' + name).style.display = '';
  btn.classList.add('active');
  if (name === 'users') {
    // Gunakan data yang sudah ada jika sudah dimuat, cukup render ulang
    if (usersLoaded) renderUsersTable(allUsers);
    else loadUsers();
  }
}

// Cache data user — diisi oleh loadUsers() / loadUserCount()
let allUsers    = [];
let usersLoaded = false; // flag agar tidak re-fetch jika sudah dimuat

/**
 * loadUsers()
 * Ambil semua data user dari api/users.php lalu render ke tabel.
 * Juga update stat card "Total User" dengan animateCounter().
 * Dipanggil saat tab User pertama kali dibuka.
 */
async function loadUsers() {
  const tbody = document.getElementById('users-table-body');
  tbody.innerHTML = `
    <tr><td colspan="6" class="text-center py-4">
      <div class="spinner-border" style="width:2rem;height:2rem;color:var(--primary)"></div>
    </td></tr>`;

  const res = await apiFetch('/Project RB/api/users.php?action=list');
  if (!res.success) {
    tbody.innerHTML = `<tr><td colspan="6"><div class="empty-state py-3"><div class="empty-icon">⚠️</div><p>Gagal memuat data user.</p></div></td></tr>`;
    return;
  }
  allUsers = res.data;
  usersLoaded = true;

  // Update stat card total user
  const statUsers = document.getElementById('stat-total-users');
  if (statUsers) animateCounter('stat-total-users', allUsers.length);

  renderUsersTable(allUsers);
}

function renderUsersTable(users) {
  const tbody = document.getElementById('users-table-body');
  if (!users.length) {
    tbody.innerHTML = `<tr><td colspan="6"><div class="empty-state py-4"><div class="empty-icon">👤</div><p>Tidak ada user yang ditemukan.</p></div></td></tr>`;
    return;
  }
  tbody.innerHTML = users.map((u, i) => {
    const initial = (u.username || 'U').charAt(0).toUpperCase();
    const isAdmin = u.role === 'admin';
    const joined  = new Date(u.created_at).toLocaleDateString('id-ID', {day:'numeric',month:'short',year:'numeric'});
    return `
    <tr>
      <td class="text-muted-custom fw-600">${i + 1}</td>
      <td>
        <div class="d-flex align-items-center gap-2">
          <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--primary));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0">${initial}</div>
          <span style="font-weight:600;font-size:.9rem">${escHtml(u.username)}</span>
        </div>
      </td>
      <td style="font-size:.85rem;color:var(--text-muted)">${escHtml(u.email)}</td>
      <td>
        <span class="${isAdmin ? 'badge-admin' : 'badge-user'}">${u.role}</span>
      </td>
      <td>
        <span style="background:rgba(67,217,173,.15);color:var(--accent);border-radius:50px;padding:.2rem .6rem;font-size:.75rem;font-weight:600">
          ${u.review_count || 0}
        </span>
      </td>
      <td style="font-size:.82rem;color:var(--text-muted)">${joined}</td>
    </tr>`;
  }).join('');
}

// Search user live — sama dengan search buku, filter dari cache allUsers
const userSearchInput = document.getElementById('userSearchInput');
if (userSearchInput) {
  userSearchInput.addEventListener('input', debounce(function () {
    const q = this.value.toLowerCase().trim();
    const filtered = allUsers.filter(u =>
      u.username.toLowerCase().includes(q) ||
      u.email.toLowerCase().includes(q) ||
      u.role.toLowerCase().includes(q)
    );
    renderUsersTable(filtered);
  }, 300));
}

// ══════════════════════════════════════════════════════════
// INISIALISASI – Dijalankan saat halaman pertama kali dibuka
// ══════════════════════════════════════════════════════════

// Muat data buku terlebih dahulu (konten utama dashboard)
loadBooks();

/**
 * loadUserCount()
 * Muat data user di background (tanpa menunggu tab User dibuka)
 * agar stat card "Total User" langsung terisi saat dashboard dibuka.
 * Hasilnya disimpan ke cache allUsers agar tab User tidak perlu fetch ulang.
 */
async function loadUserCount() {
  const res = await apiFetch('/Project RB/api/users.php?action=list');
  if (res.success) {
    allUsers    = res.data;
    usersLoaded = true;
    animateCounter('stat-total-users', allUsers.length);
  }
}
loadUserCount();
