# 📊 Entity Relationship Diagram (ERD)
## Readify Review — `readify_review_db`

---

## 📁 Gambaran Umum

Database **Readify Review** dirancang untuk mendukung platform ulasan buku berbasis web.  
Terdapat **4 tabel utama** yang saling berelasi:

| Tabel      | Fungsi                                              |
|------------|-----------------------------------------------------|
| `users`    | Menyimpan data akun pengguna (user & admin)         |
| `books`    | Menyimpan data katalog buku                         |
| `reviews`  | Menyimpan ulasan & rating buku dari pengguna        |
| `wishlist` | Menyimpan daftar buku favorit pengguna              |

---

## 🗂️ Detail Tabel

### 1. Tabel `users`
Menyimpan seluruh data akun yang terdaftar di platform.

| Kolom        | Tipe Data           | Constraint                    | Keterangan                          |
|--------------|---------------------|-------------------------------|-------------------------------------|
| `id`         | INT                 | PK, AUTO_INCREMENT            | Identitas unik pengguna             |
| `username`   | VARCHAR(50)         | NOT NULL, UNIQUE              | Nama pengguna, tidak boleh sama     |
| `email`      | VARCHAR(100)        | NOT NULL, UNIQUE              | Email, tidak boleh sama             |
| `password`   | VARCHAR(255)        | NOT NULL                      | Hash password (bcrypt)              |
| `role`       | ENUM('admin','user')| NOT NULL, DEFAULT 'user'      | Peran pengguna di sistem            |
| `created_at` | TIMESTAMP           | DEFAULT CURRENT_TIMESTAMP     | Waktu akun dibuat                   |

> **Catatan Keamanan:** Password disimpan dalam bentuk hash menggunakan algoritma `bcrypt` (`PASSWORD_BCRYPT`), bukan plaintext.

---

### 2. Tabel `books`
Menyimpan data katalog buku yang dikelola oleh admin.

| Kolom         | Tipe Data    | Constraint                         | Keterangan                              |
|---------------|--------------|------------------------------------|------------------------------------------|
| `id`          | INT          | PK, AUTO_INCREMENT                 | Identitas unik buku                     |
| `title`       | VARCHAR(255) | NOT NULL                           | Judul buku                              |
| `author`      | VARCHAR(150) | NOT NULL                           | Nama pengarang                          |
| `category`    | VARCHAR(100) | NOT NULL, INDEX                    | Kategori/genre buku                     |
| `description` | TEXT         | NULL                               | Deskripsi / sinopsis buku               |
| `cover_url`   | VARCHAR(500) | NULL                               | URL gambar cover dari internet          |
| `cover_image` | VARCHAR(255) | NULL                               | Nama file cover yang di-upload lokal    |
| `created_at`  | TIMESTAMP    | DEFAULT CURRENT_TIMESTAMP, INDEX   | Waktu buku ditambahkan                  |

> **Unique Key:** `uq_book_title_author (title, author)` — kombinasi judul + pengarang harus unik untuk mencegah duplikasi buku.

> **Sistem Cover Hybrid:** Sistem mendukung dua sumber gambar cover:
> - `cover_image` → file lokal yang di-upload ke `uploads/covers/`
> - `cover_url` → URL eksternal (misalnya dari OpenLibrary)
> - Prioritas: jika `cover_image` ada, maka `cover_image` yang digunakan.

---

### 3. Tabel `reviews`
Menyimpan ulasan dan rating yang diberikan pengguna pada sebuah buku.

| Kolom        | Tipe Data   | Constraint                              | Keterangan                        |
|--------------|-------------|-----------------------------------------|-----------------------------------|
| `id`         | INT         | PK, AUTO_INCREMENT                      | Identitas unik ulasan             |
| `user_id`    | INT         | FK → `users.id`, NOT NULL              | Siapa yang memberi ulasan         |
| `book_id`    | INT         | FK → `books.id`, NOT NULL, INDEX       | Buku yang diulas                  |
| `review`     | TEXT        | NOT NULL                                | Isi teks ulasan                   |
| `rating`     | TINYINT(1)  | NOT NULL, CHECK (1–5)                   | Nilai rating (bintang 1 s/d 5)    |
| `created_at` | TIMESTAMP   | DEFAULT CURRENT_TIMESTAMP               | Waktu ulasan dikirim              |

> **Unique Key:** `unique_review (user_id, book_id)` — satu pengguna hanya boleh memberi **satu ulasan** per buku.

> **ON DELETE CASCADE:** Jika user atau buku dihapus, semua ulasan terkait ikut terhapus otomatis.

---

### 4. Tabel `wishlist`
Menyimpan daftar buku yang disimpan oleh pengguna sebagai favorit.

| Kolom        | Tipe Data | Constraint                             | Keterangan                        |
|--------------|-----------|----------------------------------------|-----------------------------------|
| `id`         | INT       | PK, AUTO_INCREMENT                     | Identitas unik entri wishlist     |
| `user_id`    | INT       | FK → `users.id`, NOT NULL, INDEX      | Pengguna yang menyimpan buku      |
| `book_id`    | INT       | FK → `books.id`, NOT NULL             | Buku yang disimpan                |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP              | Waktu buku ditambahkan ke wishlist|

> **Unique Key:** `unique_wishlist (user_id, book_id)` — satu pengguna tidak bisa menyimpan buku yang sama dua kali.

> **ON DELETE CASCADE:** Jika user atau buku dihapus, entri wishlist terkait ikut terhapus otomatis.

---

## 🔗 Relasi Antar Tabel

```
users (1) ────────────< reviews (many)
  |   └─ user_id FK (ON DELETE CASCADE)
  |
  └── (1) ────────────< wishlist (many)
        └─ user_id FK (ON DELETE CASCADE)

books (1) ────────────< reviews (many)
  |   └─ book_id FK (ON DELETE CASCADE)
  |
  └── (1) ────────────< wishlist (many)
        └─ book_id FK (ON DELETE CASCADE)
```

### Ringkasan Kardinalitas

| Relasi                    | Jenis     | Keterangan                                        |
|---------------------------|-----------|---------------------------------------------------|
| `users` → `reviews`       | One-to-Many | Satu user bisa membuat banyak ulasan              |
| `books` → `reviews`       | One-to-Many | Satu buku bisa menerima banyak ulasan             |
| `users` → `wishlist`      | One-to-Many | Satu user bisa menyimpan banyak buku              |
| `books` → `wishlist`      | One-to-Many | Satu buku bisa disimpan oleh banyak user          |
| `users` ↔ `books` (via `reviews`) | Many-to-Many | Implementasi via tabel pivot `reviews` |
| `users` ↔ `books` (via `wishlist`) | Many-to-Many | Implementasi via tabel pivot `wishlist` |

---

## 🛡️ Fitur Keamanan & Integritas Data

| Fitur                    | Implementasi                                              |
|--------------------------|-----------------------------------------------------------|
| Enkripsi Password        | `password_hash()` dengan `PASSWORD_BCRYPT`                |
| Duplikat Username        | `UNIQUE` constraint pada kolom `username`                 |
| Duplikat Email           | `UNIQUE` constraint pada kolom `email`                    |
| Satu Review per Buku     | `UNIQUE KEY unique_review (user_id, book_id)`             |
| Cascade Delete           | `ON DELETE CASCADE` pada semua FK di `reviews` & `wishlist` |
| Validasi Rating          | `CHECK (rating BETWEEN 1 AND 5)`                          |
| Index Performa           | Index pada `category`, `created_at`, `book_id`, `user_id` |

---

## ⚙️ Engine & Charset

| Properti   | Nilai               |
|------------|---------------------|
| Engine     | `InnoDB`            |
| Charset    | `utf8mb4`           |
| Collation  | `utf8mb4_unicode_ci`|

> `InnoDB` dipilih karena mendukung **Foreign Key** dan **ACID Transaction**.  
> `utf8mb4` dipilih agar mendukung semua karakter Unicode termasuk emoji.

---

## 📂 Struktur File Terkait

```
Project RB/
├── database/
│   ├── database.sql          ← Skema lengkap + seed data
│   └── fix_duplicates.sql    ← Script perbaikan data duplikat
├── config/
│   └── database.php          ← Koneksi PDO ke MySQL
├── api/
│   ├── auth.php              ← Register, Login, Change Password
│   ├── books.php             ← CRUD Buku (admin)
│   ├── reviews.php           ← CRUD Ulasan
│   └── wishlist.php          ← Toggle Wishlist
└── docs/
    └── ERD/
        ├── readify_erd.png         ← Gambar ERD (visual)
        └── penjelasan_erd.md       ← File ini (dokumentasi)
```

---

*Dokumentasi ini dibuat untuk keperluan portofolio SMK RPL — Readify Review Platform.*
