# 🏮 TECHMIND — LENTERA
**Literasi, Eksplorasi, dan Teknologi Rekayasa**  
*Tagline: Explore • Learn • Experiment*

Aplikasi web edukasi teknologi interaktif bertema **Cute Cozy Pixel Art (8-Bit Pastel)** yang dibangun menggunakan **PHP 8+ Native**, **MySQL / MariaDB (PDO Prepared Statements)**, **Tailwind CSS (Play CDN)**, dan **Vanilla JavaScript (ES6+)**.

---

## 📁 Struktur Folder Proyek (Modular untuk Tim 5 Orang)

```text
TECHMIND/
├── assets/
│   └── img/
│       ├── lentera-logo.png      # Emblem Pixel Art LENTERA
│       └── lentera-banner.png    # Banner Pixel Art LENTERA
├── config/
│   └── koneksi.php               # Koneksi PDO MySQL, base_url(), session & helper XSS
├── includes/
│   ├── header.php                # Head HTML, Tailwind config pastel, Google Fonts, Navbar dinamis
│   └── footer.php                # Footer retro pixel + loader script halaman
├── api/
│   ├── toggle_bookmark.php       # Endpoint JSON (POST) tambah/hapus bookmark materi
│   ├── mark_complete.php         # Endpoint JSON (POST) tandai/batal materi selesai
│   └── save_quiz.php             # Endpoint JSON (POST) simpan skor kuis user ke MySQL
├── database/
│   └── techmind_lentera.sql      # DDL 6 tabel berelasi + seed data kategori, materi, & akun demo
├── css/
│   └── pixel.css                 # Styling border pixel 3px, tombol membal, & animasi maskot Lumi
├── js/
│   ├── main.js                   # Menu mobile, toast notification pixel, & helper clipboard
│   ├── explore.js                # Pencarian & filter kategori/level real-time
│   ├── learning.js               # Fetch API ke toggle_bookmark.php & mark_complete.php
│   ├── visual-lab.js             # Simulasi 8-bit Binary Visualization & Sorting Visualizer
│   ├── tools.js                  # Logika 5 Technology Tools (Binary, JSON, Text, Color, Calc)
│   └── quiz.js                   # Engine 12 soal kuis, timer, pembahasan, & simpan skor
├── index.php                     # Landing page + maskot Lumi + ringkasan progres
├── explore.php                   # Katalog 6 bidang teknologi
├── learning.php                  # Daftar materi & halaman baca detail materi
├── visual-lab.php                # Simulasi Binary & Sorting Algorithm Visualizer
├── tools.php                     # 5 Technology Tools interaktif
├── quiz.php                      # Kuis pilihan ganda 12 soal + evaluasi otomatis
├── profile.php                   # Profil user (proteksi session), progress bar, bookmark, riwayat kuis
├── login.php                     # Halaman login PHP + tombol isi cepat akun demo
├── register.php                  # Halaman registrasi akun baru dengan password_hash()
├── logout.php                    # Penghapusan session aman
└── README.md                     # Dokumentasi instalasi & panduan presentasi
```

---

## 🚀 Cara Instalasi di XAMPP / Laragon

1. **Ekstrak Folder Proyek**
   - Ekstrak folder `TECHMIND` ke dalam folder root web server lokal:
     - **XAMPP:** `C:\xampp\htdocs\TECHMIND`
     - **Laragon:** `C:\laragon\www\TECHMIND`

2. **Jalankan Apache & MySQL**
   - Buka **XAMPP Control Panel** atau **Laragon**, lalu klik **Start** pada **Apache** dan **MySQL**.

3. **Import Database MySQL**
   - Buka browser dan akses **`http://localhost/phpmyadmin`**.
   - Klik tab **Import** (atau buat database baru bernama `techmind_lentera` terlebih dahulu).
   - Pilih file **`TECHMIND/database/techmind_lentera.sql`**, lalu klik **Import / Go**.
   - Pastikan 6 tabel (`users`, `categories`, `lessons`, `user_progress`, `bookmarks`, `quiz_results`) berhasil dibuat beserta data awalnya.

4. **Konfigurasi Koneksi (Opsional)**
   - Secara default `config/koneksi.php` menggunakan:
     - Host: `localhost`
     - Database: `techmind_lentera`
     - User: `root`
     - Password: `""` *(kosong)*
   - Sesuaikan konstanta `DB_USER` / `DB_PASS` di `config/koneksi.php` jika MySQL lokalmu memakai password.

5. **Buka Aplikasi di Browser**
   - Akses: **`http://localhost/TECHMIND/`**

---

## 🔑 Akun Login Demo

Gunakan akun berikut untuk langsung mencoba fitur **Bookmark**, **Tandai Materi Selesai**, **Profil Belajar**, dan **Simpan Skor Kuis** (atau klik tombol **"Isi Otomatis Akun Demo"** di halaman `login.php`):

- **Email:** `demo@techmind.id`
- **Username:** `lentera_dev`
- **Password:** `demo123`

---

## 👥 Pembagian Presentasi Tim (5 Anggota)

1. **Anggota 1 — Arsitektur Database & Autentikasi:** Menjelaskan ERD 6 tabel berelasi (`techmind_lentera.sql`), koneksi PDO Prepared Statements (`koneksi.php`), dan keamanan `password_hash()` / `htmlspecialchars()`.
2. **Anggota 2 — Desain UI/UX Cute Pixel Art & Landing Page:** Menjelaskan palet warna pastel di Tailwind config, komponen `.pixel-card` & `.pixel-btn` di `pixel.css`, serta maskot SVG **Lumi** di `index.php`.
3. **Anggota 3 — Technology Explorer & Learning Center:** Mendemonstrasikan pencarian instan (`explore.js`) dan interaksi real-time tanpa reload pada tombol **Bookmark** & **Tandai Selesai** (`learning.js` + `api/*.php`).
4. **Anggota 4 — Visual Laboratory:** Mendemonstrasikan konversi bit interaktif `0–255` serta animasi perbandingan langkah **Bubble Sort** vs **Selection Sort** (`visual-lab.js`).
5. **Anggota 5 — 5 Tech Tools, Kuis Evaluasi & Profil:** Mendemonstrasikan ke-5 perkakas developer (`tools.js`), pengerjaan kuis 12 soal beserta pembahasan otomatis (`quiz.js`), dan pembaruan XP di `profile.php`.
