<?php
require_once 'koneksi.php';

// Mengambil jumlah statistik langsung dari 6 tabel database
$jml_kategori = 0;
$jml_materi = 0;
$jml_user = 0;
$jml_kuis = 0;

$q1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories");
if ($q1) { $jml_kategori = (int) mysqli_fetch_assoc($q1)['total']; }

$q2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM lessons");
if ($q2) { $jml_materi = (int) mysqli_fetch_assoc($q2)['total']; }

$q3 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
if ($q3) { $jml_user = (int) mysqli_fetch_assoc($q3)['total']; }

$q4 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM quiz_results");
if ($q4) { $jml_kuis = (int) mysqli_fetch_assoc($q4)['total']; }

// Mengambil semua kategori (6 kategori)
$daftar_kategori = mysqli_query($conn, "SELECT * FROM categories ORDER BY id ASC");

// Mengambil materi terbaru beserta nama kategori
$query_materi = "SELECT lessons.id, lessons.judul, lessons.ringkasan, lessons.tingkat,
                        lessons.durasi_menit, categories.nama_kategori, categories.warna_aksen, categories.ikon
                 FROM lessons
                 INNER JOIN categories ON lessons.category_id = categories.id
                 ORDER BY lessons.id ASC
                 LIMIT 6";
$daftar_materi = mysqli_query($conn, $query_materi);

$judul_halaman = 'Beranda — TECHMIND LENTERA';
$halaman_aktif = 'beranda';
include 'includes/header.php';
?>

<!-- Bagian Hero -->
<section class="hero">
  <div class="hero-text">
    <span class="hero-badge">⭐ VERSI DASAR • HTML + CSS + JS + PHP</span>
    <h1>Belajar Web Dasar dengan Cara Santai & Terarah</h1>
    <p>
      Selamat datang di <strong>TECHMIND — LENTERA</strong> (Literasi, Eksplorasi, dan Teknologi Rekayasa).
      Platform edukasi sederhana untuk memahami dasar pembuatan website: mulai dari struktur HTML,
      tampilan CSS, interaksi JavaScript, hingga koneksi PHP &amp; MySQL.
    </p>
    <div class="hero-actions">
      <a href="materi.php" class="btn btn-primary">Mulai Belajar →</a>
      <a href="kuis.php" class="btn btn-yellow">Coba Kuis</a>
      <a href="panduan.html" class="btn btn-mint">Panduan XAMPP</a>
    </div>
  </div>
  <div class="hero-art">
    <img src="assets/img/logo-lentera.svg" alt="Ikon Lentera Pixel">
    <small>LEVEL 01: PEMULA</small>
  </div>
</section>

<!-- Ringkasan Statistik dari Database -->
<section class="section">
  <div class="grid grid-4">
    <div class="card stat-card bg-lavender">
      <div class="stat-number"><?php echo $jml_kategori; ?></div>
      <div class="stat-label">Kategori Belajar</div>
    </div>
    <div class="card stat-card bg-mint">
      <div class="stat-number"><?php echo $jml_materi; ?></div>
      <div class="stat-label">Modul Materi</div>
    </div>
    <div class="card stat-card bg-peach">
      <div class="stat-number"><?php echo $jml_user; ?></div>
      <div class="stat-label">Pengguna Terdaftar</div>
    </div>
    <div class="card stat-card bg-yellow">
      <div class="stat-number"><?php echo $jml_kuis; ?></div>
      <div class="stat-label">Sesi Kuis Selesai</div>
    </div>
  </div>
</section>

<!-- Daftar Kategori -->
<section class="section">
  <div class="section-header">
    <div>
      <h2>Kategori Pembelajaran</h2>
      <p class="text-muted mb-1">Pilih jalur dasar yang ingin kamu kuasai terlebih dahulu.</p>
    </div>
    <a href="materi.php" class="btn btn-sm">Lihat Semua Materi</a>
  </div>

  <div class="grid grid-3">
    <?php while ($kat = mysqli_fetch_assoc($daftar_kategori)): ?>
      <article class="card category-card" style="background-color: <?php echo bersih($kat['warna_aksen']); ?>;">
        <div>
          <span class="category-icon"><?php echo bersih($kat['ikon']); ?></span>
          <h3><?php echo bersih($kat['nama_kategori']); ?></h3>
          <p><?php echo bersih($kat['deskripsi']); ?></p>
        </div>
        <div>
          <a href="materi.php?kategori=<?php echo urlencode($kat['slug']); ?>" class="btn btn-sm">Buka Kategori →</a>
        </div>
      </article>
    <?php endwhile; ?>
  </div>
</section>

<!-- Daftar Materi Pilihan -->
<section class="section">
  <div class="section-header">
    <div>
      <h2>Materi Dasar Pilihan</h2>
      <p class="text-muted mb-1">Setiap modul dilengkapi penjelasan ringkas dan contoh kode siap coba.</p>
    </div>
  </div>

  <div class="grid grid-3">
    <?php while ($item = mysqli_fetch_assoc($daftar_materi)): ?>
      <article class="card lesson-card">
        <div>
          <div class="meta-row">
            <span class="badge" style="background-color: <?php echo bersih($item['warna_aksen']); ?>;">
              <?php echo bersih($item['ikon'] . ' ' . $item['nama_kategori']); ?>
            </span>
            <span class="badge badge-yellow"><?php echo bersih($item['tingkat']); ?></span>
          </div>
          <h3><?php echo bersih($item['judul']); ?></h3>
          <p class="text-muted"><?php echo bersih($item['ringkasan']); ?></p>
        </div>
        <div class="lesson-footer">
          <small><strong>⏱ <?php echo (int) $item['durasi_menit']; ?> menit</strong></small>
          <a href="detail_materi.php?id=<?php echo (int) $item['id']; ?>" class="btn btn-sm btn-primary">Baca</a>
        </div>
      </article>
    <?php endwhile; ?>
  </div>
</section>

<!-- Info Campuran HTML & PHP -->
<section class="section">
  <div class="card bg-peach">
    <h3>💡 Sekilas Arsitektur Proyek Ini</h3>
    <p class="mb-1">
      Website ini sengaja menggabungkan halaman <strong>HTML murni</strong>
      (<code>login.html</code>, <code>register.html</code>, <code>tentang.html</code>, <code>panduan.html</code>)
      dengan halaman <strong>dinamis PHP + MySQL</strong>
      (<code>index.php</code>, <code>materi.php</code>, <code>detail_materi.php</code>, <code>kuis.php</code>,
      <code>bookmark.php</code>, <code>profil.php</code>).
    </p>
    <p class="mb-1">
      Semua kode menggunakan konsep dasar HTML5, CSS murni, JavaScript dasar, dan PHP prosedural
      <code>mysqli</code> supaya mudah dipelajari dan dipresentasikan.
    </p>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
