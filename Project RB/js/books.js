'use strict';
/**
 * js/books.js – Logika Halaman Daftar Buku (books.php)
 * ══════════════════════════════════════════════════════════
 * PERAN FILE INI:
 *   Mengelola tampilan dan interaksi di halaman books.php —
 *   yaitu halaman katalog buku yang bisa dilihat semua pengunjung.
 *
 * CARA KERJA UTAMA:
 *   1. Saat halaman dimuat → loadBooks() memanggil api/books.php (GET)
 *   2. Semua buku disimpan di array allBooks (sebagai "cache" lokal)
 *   3. Pencarian, filter kategori, dan pengurutan dilakukan di sisi
 *      browser (CLIENT-SIDE filtering) — tidak perlu request ulang ke server
 *   4. renderBooks() mengubah array buku menjadi kartu HTML dan menampilkannya
 *
 * KEUNGGULAN CLIENT-SIDE FILTERING:
 *   Filter & search terasa instan karena tidak ada delay jaringan.
 *   apiFetch hanya dipanggil SEKALI saat load awal.
 *
 * DEPENDENSI:
 *   - js/app.js  → apiFetch(), renderStars(), debounce() (harus dimuat lebih dulu)
 *   - Bootstrap Icons (untuk ikon bintang, person, dll.)
 */

// Menyimpan semua data buku dari server — diisi sekali oleh loadBooks()
let allBooks = [];

/**
 * escHtml(s)
 * Fungsi keamanan: escape karakter HTML berbahaya (<, >, ", &)
 * agar teks dari database tidak bisa dieksekusi sebagai HTML/script.
 * Ini mencegah serangan XSS (Cross-Site Scripting).
 */
function escHtml(s) {
  const d = document.createElement('div');
  d.textContent = s || '';
  return d.innerHTML;
}

/**
 * getCoverSrc(b)
 * Menentukan URL gambar cover untuk satu buku.
 * Prioritas: gambar lokal (cover_image) > URL eksternal (cover_url) > null
 */
function getCoverSrc(b) {
  if (b.cover_image) return '/Project RB/uploads/covers/' + b.cover_image;
  if (b.cover_url)   return b.cover_url;
  return null;
}

/**
 * highlightText(text, query)
 * Membungkus kata yang cocok dengan query pencarian dalam tag <mark>
 * agar tampil dengan latar kuning sebagai highlight.
 * Contoh: "Buku Laskar" + query "laskar" → "Buku <mark>Laskar</mark>"
 */
function highlightText(text, query) {
  const safe  = escHtml(text);
  if (!query) return safe;
  // Escape karakter regex khusus dalam query agar tidak error
  const safeQ = escHtml(query).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  if (!safeQ) return safe;
  // Ganti semua kemunculan kata kunci (case-insensitive) dengan versi ter-highlight
  return safe.replace(new RegExp(`(${safeQ})`, 'gi'), '<mark class="search-hl">$1</mark>');
}

/**
 * renderBooks(books, searchQuery)
 * Mengubah array data buku menjadi kartu-kartu HTML dan menyisipkannya ke DOM.
 * Dipanggil setiap kali filter/search berubah dengan array yang sudah difilter.
 *
 * @param {Array}  books       - Array buku yang akan ditampilkan
 * @param {string} searchQuery - Query pencarian aktif (untuk highlight teks)
 */
function renderBooks(books, searchQuery) {
  const grid = document.getElementById('books-grid');
  const cnt  = document.getElementById('book-count'); // elemen counter "X buku ditemukan"
  const q    = searchQuery || '';

  // Update counter jumlah buku dengan animasi pop
  if (cnt) {
    cnt.textContent = `${books.length} buku ditemukan`;
    cnt.style.animation = 'none';
    requestAnimationFrame(() => { cnt.style.animation = ''; cnt.classList.add('count-pop'); });
    setTimeout(() => cnt.classList.remove('count-pop'), 400);
  }

  // Tampilkan pesan "kosong" jika tidak ada buku yang cocok
  if (!books.length) {
    grid.innerHTML = `<div class="col-12"><div class="empty-state">
      <div class="empty-icon">🔍</div>
      <h6 style="color:var(--primary)">Tidak ada buku ditemukan</h6>
      <p>Coba ubah kata kunci atau filter.</p>
      <button class="btn-outline-custom mt-2" style="padding:.4rem 1rem;font-size:.82rem" onclick="resetFilters()">
        <i class="bi bi-x-circle me-1"></i>Reset Filter
      </button>
    </div></div>`;
    return;
  }

  // Ubah setiap objek buku menjadi HTML kartu, lalu gabungkan dan masukkan ke grid
  grid.innerHTML = books.map(b => {
    const coverSrc    = getCoverSrc(b);
    const avgRating   = parseFloat(b.avg_rating || 0);
    // Badge rating hanya ditampilkan jika ada ulasan (avg > 0)
    const ratingBadge = avgRating > 0
      ? `<span class="book-rating-badge"><i class="bi bi-star-fill"></i>${avgRating.toFixed(1)}</span>`
      : '';

    return `
    <div class="col-6 col-md-4 col-lg-3">
      <div class="book-card" onclick="location.href='/Project RB/detail.php?id=${b.id}'" role="button" tabindex="0"
           onkeypress="if(event.key==='Enter')location.href='/Project RB/detail.php?id=${b.id}'">
        <div class="book-cover-wrap">
          ${coverSrc
            ? `<img src="${escHtml(coverSrc)}" class="book-cover" alt="${escHtml(b.title)}" loading="lazy"
                    onerror="this.parentElement.innerHTML='<div class=\\'book-cover-placeholder\\'>📖</div>'">`
            : `<div class="book-cover-placeholder">📖</div>`}
          <span class="book-category-badge">${escHtml(b.category)}</span>
          ${ratingBadge}
        </div>
        <div class="book-body">
          <div class="book-title">${highlightText(b.title, q)}</div>
          <div class="book-author"><i class="bi bi-person me-1"></i>${highlightText(b.author, q)}</div>
          <div class="book-rating">
            ${renderStars(avgRating)}
            <span class="rating-count ms-1">${avgRating.toFixed(1)} (${b.review_count || 0})</span>
          </div>
          <a href="/Project RB/detail.php?id=${b.id}" class="btn-outline-custom mt-2 w-100 justify-content-center"
             style="padding:.35rem;font-size:.78rem" onclick="event.stopPropagation()">View Detail</a>
        </div>
      </div>
    </div>`;
  }).join('');
}

/**
 * getFilters()
 * Membaca nilai filter aktif dari elemen DOM:
 * - search input (bisa desktop atau mobile)
 * - tombol kategori yang aktif
 * - dropdown pengurutan
 * Mengembalikan objek { search, cat, sort }
 */
function getFilters() {
  const search = (document.getElementById('searchInput') || document.getElementById('searchInputMobile'))
    ?.value.trim().toLowerCase() || window._initQ || '';
  const cat    = document.querySelector('.filter-link.active')?.dataset.cat || window._initCat || '';
  const sort   = document.getElementById('sortFilter')?.value || 'newest';
  return { search, cat, sort };
}

/**
 * applyFilters()
 * Fungsi inti: filter + sort array allBooks berdasarkan kondisi aktif,
 * lalu panggil renderBooks() dengan hasilnya.
 * Dipanggil setiap kali filter/search/sort berubah.
 */
function applyFilters() {
  const { search, cat, sort } = getFilters();

  // Filter: cocokkan judul/penulis dengan kata kunci DAN kategori aktif
  let f = allBooks.filter(b => {
    const ms = !search || b.title.toLowerCase().includes(search) || b.author.toLowerCase().includes(search);
    const mc = !cat || b.category === cat;
    return ms && mc;
  });

  // Urutkan hasil filter sesuai pilihan dropdown
  f.sort((a, b) => {
    if (sort === 'rating')  return (parseFloat(b.avg_rating) || 0) - (parseFloat(a.avg_rating) || 0);
    if (sort === 'reviews') return (parseInt(b.review_count) || 0) - (parseInt(a.review_count) || 0);
    if (sort === 'title')   return a.title.localeCompare(b.title, 'id');
    return new Date(b.created_at) - new Date(a.created_at); // default: terbaru
  });

  renderBooks(f, search);

  // Tampilkan/sembunyikan tombol clear (×) di kotak search
  const clearBtn = document.getElementById('searchClearBtn');
  if (clearBtn) clearBtn.style.display = search ? 'flex' : 'none';
}

/**
 * resetFilters()
 * Kembalikan semua filter ke kondisi awal: kosongkan search,
 * set kategori ke "Semua", dan render ulang semua buku.
 */
function resetFilters() {
  document.querySelectorAll('.filter-link').forEach(b => b.classList.toggle('active', b.dataset.cat === ''));
  const si = document.getElementById('searchInput');         if (si) si.value = '';
  const sm = document.getElementById('searchInputMobile');   if (sm) sm.value = '';
  window._initCat = ''; window._initQ = '';
  applyFilters();
}

/**
 * loadBooks()
 * Memanggil API untuk mengambil semua data buku dari server,
 * menyimpannya ke allBooks, lalu langsung tampilkan dengan applyFilters().
 * Dipanggil SEKALI saat halaman pertama kali dibuka.
 */
async function loadBooks() {
  const res = await apiFetch('/Project RB/api/books.php');
  if (res.success) {
    allBooks = res.data;  // Simpan ke cache lokal
    applyFilters();       // Tampilkan dengan filter/sort yang aktif
  } else {
    // Tampilkan pesan error dengan tombol "Coba Lagi"
    document.getElementById('books-grid').innerHTML =
      `<div class="col-12"><div class="empty-state">
        <div class="empty-icon">⚠️</div>
        <p>Gagal memuat buku. <button class="btn-outline-custom" style="padding:.3rem .8rem;font-size:.8rem" onclick="loadBooks()">Coba Lagi</button></p>
      </div></div>`;
  }
}

// ══════════════════════════════════════════════════════════
// EVENT LISTENERS – Pasang listener ke elemen interaktif
// ══════════════════════════════════════════════════════════

// Tombol filter kategori: saat diklik, set kategori aktif & filter ulang
document.querySelectorAll('.filter-link').forEach(btn => {
  btn.addEventListener('click', function () {
    document.querySelectorAll('.filter-link').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    window._initCat = this.dataset.cat;
    applyFilters();
  });
});

// Search input desktop — debounce 300ms agar tidak filter setiap keystroke
const si = document.getElementById('searchInput');
const sm = document.getElementById('searchInputMobile');
if (si) si.addEventListener('input', debounce(applyFilters, 300));
// Search input mobile — sinkronkan value ke input desktop juga
if (sm) sm.addEventListener('input', debounce(() => { if (si) si.value = sm.value; applyFilters(); }, 300));

// Dropdown sort — filter ulang saat pilihan berubah
const sf = document.getElementById('sortFilter');
if (sf) sf.addEventListener('change', applyFilters);

// Tombol clear (×) di kotak search — kosongkan search & render ulang
const clearBtn = document.getElementById('searchClearBtn');
if (clearBtn) {
  clearBtn.addEventListener('click', () => {
    if (si) si.value = '';
    if (sm) sm.value = '';
    window._initQ = '';
    applyFilters();
  });
}

// Muat data buku pertama kali saat script dijalankan
loadBooks();
