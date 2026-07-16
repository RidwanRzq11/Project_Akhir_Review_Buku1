/**
 * js/app.js – Global Helper Functions untuk Readify Review
 * ══════════════════════════════════════════════════════════
 * PERAN FILE INI:
 *   File ini dimuat di SEMUA halaman (via <script src="js/app.js">)
 *   dan menyediakan fungsi-fungsi pembantu yang digunakan bersama
 *   oleh books.js, dashboard.js, dan kode inline di halaman PHP.
 *
 * FUNGSI YANG TERSEDIA:
 *   Toast          → notifikasi pop-up di sudut layar (sukses/error/info)
 *   apiFetch()     → wrapper fetch() yang otomatis parse JSON + tangani error
 *   renderStars()  → render ikon bintang berdasarkan nilai rating
 *   formatDate()   → format tanggal ke format Indonesia (misal: 15 Mei 2025)
 *   confirmDelete()→ dialog konfirmasi sebelum menghapus data
 *   validateForm() → validasi form: cek semua field [required] terisi
 *   debounce()     → tunda eksekusi fungsi saat user mengetik (efisiensi)
 */


// ══════════════════════════════════════════════════════════
// TOAST NOTIFICATION
// Notifikasi pop-up kecil yang muncul di sudut layar lalu
// menghilang sendiri setelah beberapa detik.
// Digunakan di seluruh aplikasi untuk memberi feedback ke user.
//
// Cara pakai: Toast.show('Pesan berhasil!', 'success');
//             Toast.show('Terjadi error.', 'error');
//             Toast.show('Info penting.', 'info');
// ══════════════════════════════════════════════════════════
const Toast = (() => {
  // Ikon Bootstrap Icons untuk setiap tipe notifikasi
  const icons = {
    success: 'bi-check-circle-fill',
    error:   'bi-x-circle-fill',
    info:    'bi-info-circle-fill',
  };

  function show(message, type = 'info', duration = 3500) {
    // Buat container toast jika belum ada di DOM
    let container = document.getElementById('toast-container');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toast-container';
      document.body.appendChild(container);
    }

    // Buat elemen toast baru dan masukkan ke container
    const item = document.createElement('div');
    item.className = `toast-item ${type}`;
    item.innerHTML = `
      <i class="bi ${icons[type] || 'bi-info-circle-fill'} toast-icon"></i>
      <span>${message}</span>`;
    container.appendChild(item);

    // Hilangkan toast setelah durasi habis (fade out 0.3 detik, lalu hapus dari DOM)
    setTimeout(() => {
      item.style.animation = 'fadeOut .3s ease forwards';
      setTimeout(() => item.remove(), 320);
    }, duration);
  }

  return { show }; // Hanya expose fungsi show ke luar
})();


// ══════════════════════════════════════════════════════════
// FETCH HELPER – apiFetch(url, options)
// Wrapper di atas fungsi fetch() bawaan browser.
// Manfaatnya:
//   1. Otomatis parse response sebagai JSON
//   2. Tangkap error jaringan dan kembalikan format yang konsisten
//      sehingga kode pemanggil tidak perlu try/catch sendiri
//
// Cara pakai:
//   const res = await apiFetch('/Project RB/api/books.php');
//   if (res.success) { ... }
// ══════════════════════════════════════════════════════════
async function apiFetch(url, options = {}) {
  try {
    const res  = await fetch(url, options); // Kirim HTTP request
    const data = await res.json();          // Parse body response sebagai JSON
    return data;
  } catch (err) {
    // Error jaringan (misal: server mati, tidak ada koneksi)
    console.error('apiFetch error:', err);
    return { success: false, message: 'Kesalahan jaringan, coba lagi.' };
  }
}


// ══════════════════════════════════════════════════════════
// STAR RENDERING – renderStars(rating, max)
// Mengubah nilai rating angka (misal: 3.5) menjadi ikon bintang HTML.
// Mendukung bintang penuh (★), setengah (⯨), dan kosong (☆).
//
// Cara pakai: element.innerHTML = renderStars(4.5);
// ══════════════════════════════════════════════════════════
function renderStars(rating, max = 5) {
  rating = parseFloat(rating) || 0;
  let html = '';
  for (let i = 1; i <= max; i++) {
    if (i <= Math.floor(rating)) {
      // Bintang penuh: nilai i lebih kecil atau sama dengan rating bulat ke bawah
      html += '<i class="bi bi-star-fill" style="color:var(--star)"></i>';
    } else if (i - rating < 1) {
      // Bintang setengah: nilai rating jatuh di antara i-1 dan i
      html += '<i class="bi bi-star-half" style="color:var(--star)"></i>';
    } else {
      // Bintang kosong: nilai i lebih besar dari rating
      html += '<i class="bi bi-star" style="color:#ccc"></i>';
    }
  }
  return html;
}


// ══════════════════════════════════════════════════════════
// FORMAT DATE – formatDate(dateStr)
// Mengubah string tanggal dari database (format ISO: "2025-05-01 10:00:00")
// menjadi format Indonesia yang lebih ramah dibaca: "1 Mei 2025"
//
// Cara pakai: element.textContent = formatDate(book.created_at);
// ══════════════════════════════════════════════════════════
function formatDate(dateStr) {
  if (!dateStr) return '-';
  const d = new Date(dateStr);
  // toLocaleDateString dengan locale 'id-ID' otomatis menggunakan nama bulan Indonesia
  return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
}


// ══════════════════════════════════════════════════════════
// CONFIRM DELETE – confirmDelete(message)
// Menampilkan dialog konfirmasi sebelum operasi hapus.
// Mengembalikan true jika user klik OK, false jika Cancel.
//
// Cara pakai:
//   if (!confirmDelete('Hapus buku "Laskar Pelangi"?')) return;
//   // lanjut hapus...
// ══════════════════════════════════════════════════════════
function confirmDelete(message = 'Yakin ingin menghapus data ini?') {
  return window.confirm(message);
}


// ══════════════════════════════════════════════════════════
// FORM VALIDATION – validateForm(formEl)
// Mengecek semua input dalam form yang memiliki atribut [required].
// Jika ada yang kosong, tambahkan class 'is-invalid' (Bootstrap)
// agar field tersebut tampil merah/ditandai error.
//
// Cara pakai:
//   if (!validateForm(document.getElementById('myForm'))) return;
// ══════════════════════════════════════════════════════════
function validateForm(formEl) {
  let valid = true;
  formEl.querySelectorAll('[required]').forEach(input => {
    if (!input.value.trim()) {
      input.classList.add('is-invalid');    // Tandai field sebagai invalid
      valid = false;
    } else {
      input.classList.remove('is-invalid'); // Bersihkan tanda error
    }
  });
  return valid;
}


// ══════════════════════════════════════════════════════════
// DEBOUNCE – debounce(fn, delay)
// Menunda eksekusi fungsi hingga pengguna berhenti mengetik/input.
// Sangat berguna untuk search real-time agar API tidak dipanggil
// setiap kali user mengetik satu huruf (hemat request ke server).
//
// Cara pakai:
//   searchInput.addEventListener('input', debounce(() => loadBooks(), 350));
//   → loadBooks() baru dipanggil 350ms setelah user berhenti mengetik
// ══════════════════════════════════════════════════════════
function debounce(fn, delay = 350) {
  let timer;
  return (...args) => {
    clearTimeout(timer);                         // Batalkan timer sebelumnya
    timer = setTimeout(() => fn(...args), delay); // Mulai timer baru
  };
}
