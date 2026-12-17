<?php
require_once 'koneksi.php';

$judul_halaman = 'Katalog Materi — TECHMIND LENTERA';
$halaman_aktif = 'materi';
include 'includes/header.php';

$slug_kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';
$user_id = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;

// Ambil daftar kategori untuk filter dropdown / tombol
$daftar_kategori = mysqli_query($conn, "SELECT * FROM categories ORDER BY id ASC");

// Ambil daftar ID materi yang sudah selesai & dibookmark user (jika login)
$materi_selesai = array();
$materi_bookmark = array();

if ($user_id > 0) {
    $q_prog = mysqli_query($conn, "SELECT lesson_id FROM user_progress WHERE user_id = $user_id AND status = 'selesai'");
    if ($q_prog) {
        while ($r = mysqli_fetch_assoc($q_prog)) {
            $materi_selesai[] = (int) $r['lesson_id'];
        }
    }

    $q_bm = mysqli_query($conn, "SELECT lesson_id FROM bookmarks WHERE user_id = $user_id");
    if ($q_bm) {
        while ($r = mysqli_fetch_assoc($q_bm)) {
            $materi_bookmark[] = (int) $r['lesson_id'];
        }
    }
}

// Query materi berdasarkan filter kategori
if ($slug_kategori !== '') {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT lessons.*, categories.nama_kategori, categories.slug, categories.warna_aksen, categories.ikon
         FROM lessons
         INNER JOIN categories ON lessons.category_id = categories.id
         WHERE categories.slug = ?
         ORDER BY lessons.id ASC"
    );
    mysqli_stmt_bind_param($stmt, "s", $slug_kategori);
    mysqli_stmt_execute($stmt);
    $hasil_materi = mysqli_stmt_get_result($stmt);
} else {
    $hasil_materi = mysqli_query(
        $conn,
        "SELECT lessons.*, categories.nama_kategori, categories.slug, categories.warna_aksen, categories.ikon
         FROM lessons
         INNER JOIN categories ON lessons.category_id = categories.id
         ORDER BY lessons.id ASC"
    );
}
?>

<section class="card bg-lavender mb-2">
  <h1>Katalog Materi Web Dasar</h1>
  <p class="mb-1">Gunakan kotak pencarian (JavaScript) atau pilih kategori (PHP + MySQL) untuk menemukan modul belajar.</p>
</section>

<!-- Bar Pencarian & Filter -->
<div class="card card-sm mb-2">
  <div class="filter-bar" style="margin-bottom: 10px;">
    <div style="flex: 2 1 260px;">
      <label for="cariMateri">Cari Materi (Live Search JavaScript)</label>
      <input type="text" id="cariMateri" placeholder="Ketik judul, topik, contoh: flexbox, form, mysqli..." onkeyup="filterMateri()">
    </div>
    <div style="flex: 1 1 220px;">
      <form method="GET" action="materi.php" id="formKategori">
        <label for="selectKategori">Filter Kategori (Database)</label>
        <select name="kategori" id="selectKategori" onchange="this.form.submit()">
          <option value="">-- Semua Kategori --</option>
          <?php while ($kat = mysqli_fetch_assoc($daftar_kategori)): ?>
            <option value="<?php echo bersih($kat['slug']); ?>"
              <?php echo ($slug_kategori === $kat['slug']) ? 'selected' : ''; ?>>
              <?php echo bersih($kat['ikon'] . ' ' . $kat['nama_kategori']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </form>
    </div>
  </div>
  <?php if ($slug_kategori !== ''): ?>
    <a href="materi.php" class="btn btn-sm btn-peach">× Reset Filter Kategori</a>
  <?php endif; ?>
</div>

<!-- Daftar Kartu Materi -->
<div class="grid grid-3" id="daftarMateri">
  <?php $jumlah_data = 0; ?>
  <?php while ($m = mysqli_fetch_assoc($hasil_materi)): ?>
    <?php
      $jumlah_data++;
      $sudah_selesai = in_array((int) $m['id'], $materi_selesai);
      $ada_bookmark = in_array((int) $m['id'], $materi_bookmark);
    ?>
    <article class="card lesson-card js-lesson-card">
      <div>
        <div class="meta-row">
          <span class="badge" style="background-color: <?php echo bersih($m['warna_aksen']); ?>;">
            <?php echo bersih($m['ikon'] . ' ' . $m['nama_kategori']); ?>
          </span>
          <span class="badge badge-yellow"><?php echo bersih($m['tingkat']); ?></span>
          <?php if ($sudah_selesai): ?>
            <span class="badge badge-mint">✓ Selesai</span>
          <?php endif; ?>
          <?php if ($ada_bookmark): ?>
            <span class="badge badge-peach">★ Disimpan</span>
          <?php endif; ?>
        </div>
        <h3><?php echo bersih($m['judul']); ?></h3>
        <p class="text-muted"><?php echo bersih($m['ringkasan']); ?></p>
      </div>
      <div class="lesson-footer">
        <small><strong>⏱ <?php echo (int) $m['durasi_menit']; ?> menit</strong></small>
        <a href="detail_materi.php?id=<?php echo (int) $m['id']; ?>" class="btn btn-sm btn-primary">Pelajari →</a>
      </div>
    </article>
  <?php endwhile; ?>
</div>

<?php if ($jumlah_data === 0): ?>
  <div class="alert alert-warning mt-2">Belum ada materi pada kategori ini. <a href="materi.php">Kembali ke semua materi</a>.</div>
<?php endif; ?>

<div id="hasilKosong" class="alert alert-info mt-2" style="display: none;">
  Tidak ada materi yang cocok dengan kata kunci pencarianmu.
</div>

<?php include 'includes/footer.php'; ?>
