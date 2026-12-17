<?php
require_once 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: materi.php');
    exit;
}

// Ambil detail materi + kategori
$stmt = mysqli_prepare(
    $conn,
    "SELECT lessons.*, categories.nama_kategori, categories.slug, categories.warna_aksen, categories.ikon
     FROM lessons
     INNER JOIN categories ON lessons.category_id = categories.id
     WHERE lessons.id = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$materi = mysqli_fetch_assoc($hasil);

if (!$materi) {
    $judul_halaman = 'Materi Tidak Ditemukan — TECHMIND LENTERA';
    $halaman_aktif = 'materi';
    include 'includes/header.php';
    echo '<div class="alert alert-error">Materi tidak ditemukan.</div>';
    echo '<a href="materi.php" class="btn">← Kembali ke Katalog</a>';
    include 'includes/footer.php';
    exit;
}

$judul_halaman = $materi['judul'] . ' — TECHMIND LENTERA';
$halaman_aktif = 'materi';
include 'includes/header.php';

$user_id = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
$sudah_bookmark = false;
$sudah_selesai = false;

if ($user_id > 0) {
    $cb = mysqli_query($conn, "SELECT id FROM bookmarks WHERE user_id = $user_id AND lesson_id = $id LIMIT 1");
    if ($cb && mysqli_num_rows($cb) > 0) {
        $sudah_bookmark = true;
    }

    $cp = mysqli_query($conn, "SELECT id FROM user_progress WHERE user_id = $user_id AND lesson_id = $id AND status = 'selesai' LIMIT 1");
    if ($cp && mysqli_num_rows($cp) > 0) {
        $sudah_selesai = true;
    }
}

// Materi sebelumnya & selanjutnya
$q_prev = mysqli_query($conn, "SELECT id, judul FROM lessons WHERE id < $id ORDER BY id DESC LIMIT 1");
$prev_materi = $q_prev ? mysqli_fetch_assoc($q_prev) : null;

$q_next = mysqli_query($conn, "SELECT id, judul FROM lessons WHERE id > $id ORDER BY id ASC LIMIT 1");
$next_materi = $q_next ? mysqli_fetch_assoc($q_next) : null;

// Pesan notifikasi dari aksi bookmark / progress
$status = isset($_GET['status']) ? $_GET['status'] : '';
?>

<p class="mb-2">
  <a href="materi.php" class="btn btn-sm">← Kembali ke Materi</a>
  <a href="materi.php?kategori=<?php echo urlencode($materi['slug']); ?>" class="btn btn-sm" style="background-color: <?php echo bersih($materi['warna_aksen']); ?>;">
    <?php echo bersih($materi['ikon'] . ' ' . $materi['nama_kategori']); ?>
  </a>
</p>

<?php if ($status === 'bookmark_ditambah'): ?>
  <div class="alert alert-success">Materi berhasil disimpan ke Bookmark.</div>
<?php elseif ($status === 'bookmark_dihapus'): ?>
  <div class="alert alert-info">Materi dihapus dari Bookmark.</div>
<?php elseif ($status === 'selesai'): ?>
  <div class="alert alert-success">Hebat! Materi ini sudah ditandai selesai.</div>
<?php elseif ($status === 'batal_selesai'): ?>
  <div class="alert alert-warning">Status selesai pada materi ini dibatalkan.</div>
<?php endif; ?>

<article class="card">
  <div class="meta-row">
    <span class="badge" style="background-color: <?php echo bersih($materi['warna_aksen']); ?>;">
      <?php echo bersih($materi['ikon'] . ' ' . $materi['nama_kategori']); ?>
    </span>
    <span class="badge badge-yellow">Tingkat: <?php echo bersih($materi['tingkat']); ?></span>
    <span class="badge badge-sky">⏱ <?php echo (int) $materi['durasi_menit']; ?> menit</span>
    <?php if ($sudah_selesai): ?>
      <span class="badge badge-mint">✓ Sudah Dipelajari</span>
    <?php endif; ?>
  </div>

  <h1><?php echo bersih($materi['judul']); ?></h1>
  <p class="text-muted"><strong>Ringkasan:</strong> <?php echo bersih($materi['ringkasan']); ?></p>

  <hr style="border: 0; border-top: 3px dashed #C7BED9; margin: 18px 0;">

  <!-- Konten materi HTML terstruktur -->
  <div class="lesson-content">
    <?php echo $materi['konten']; ?>
  </div>

  <?php if (!empty($materi['contoh_kode'])): ?>
    <h3 class="mt-3">Contoh Kode Praktik</h3>
    <div class="code-wrapper">
      <div class="code-header">
        <span>Bahasa: <?php echo strtoupper(bersih($materi['bahasa_kode'])); ?></span>
        <button type="button" class="btn btn-sm btn-yellow" onclick="salinKode('blokKode', this)">Salin Kode</button>
      </div>
      <pre><code id="blokKode"><?php echo bersih($materi['contoh_kode']); ?></code></pre>
    </div>
  <?php endif; ?>

  <!-- Tombol Aksi Bookmark & Progres -->
  <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 22px; padding-top: 16px; border-top: 3px dashed #C7BED9;">
    <form method="POST" action="aksi_progress.php" class="inline-form">
      <input type="hidden" name="lesson_id" value="<?php echo (int) $materi['id']; ?>">
      <button type="submit" class="btn <?php echo $sudah_selesai ? 'btn-yellow' : 'btn-mint'; ?>">
        <?php echo $sudah_selesai ? '↺ Batal Selesai' : '✓ Tandai Selesai'; ?>
      </button>
    </form>

    <form method="POST" action="aksi_bookmark.php" class="inline-form">
      <input type="hidden" name="lesson_id" value="<?php echo (int) $materi['id']; ?>">
      <button type="submit" class="btn <?php echo $sudah_bookmark ? 'btn-coral' : 'btn-peach'; ?>">
        <?php echo $sudah_bookmark ? '★ Hapus Bookmark' : '☆ Simpan Bookmark'; ?>
      </button>
    </form>

    <a href="kuis.php" class="btn btn-primary">Uji Pemahaman di Kuis →</a>
  </div>
</article>

<!-- Navigasi Materi Sebelumnya / Berikutnya -->
<div class="grid grid-2 mt-2">
  <div>
    <?php if ($prev_materi): ?>
      <a href="detail_materi.php?id=<?php echo (int) $prev_materi['id']; ?>" class="card card-sm" style="display: block; color: inherit;">
        <small class="text-muted">← Materi Sebelumnya</small>
        <div><strong><?php echo bersih($prev_materi['judul']); ?></strong></div>
      </a>
    <?php endif; ?>
  </div>
  <div>
    <?php if ($next_materi): ?>
      <a href="detail_materi.php?id=<?php echo (int) $next_materi['id']; ?>" class="card card-sm text-center" style="display: block; color: inherit; text-align: right;">
        <small class="text-muted">Materi Berikutnya →</small>
        <div><strong><?php echo bersih($next_materi['judul']); ?></strong></div>
      </a>
    <?php endif; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
