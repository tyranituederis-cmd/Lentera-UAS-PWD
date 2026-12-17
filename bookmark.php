<?php
require_once 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html?status=wajib_login');
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$query = "SELECT bookmarks.id AS bookmark_id, lessons.id AS lesson_id, lessons.judul,
                 lessons.ringkasan, lessons.tingkat, lessons.durasi_menit,
                 categories.nama_kategori, categories.warna_aksen, categories.ikon,
                 user_progress.status AS status_belajar
          FROM bookmarks
          INNER JOIN lessons ON bookmarks.lesson_id = lessons.id
          INNER JOIN categories ON lessons.category_id = categories.id
          LEFT JOIN user_progress ON user_progress.lesson_id = lessons.id AND user_progress.user_id = $user_id
          WHERE bookmarks.user_id = $user_id
          ORDER BY bookmarks.created_at DESC";
$hasil = mysqli_query($conn, $query);

$judul_halaman = 'Bookmark Saya — TECHMIND LENTERA';
$halaman_aktif = 'bookmark';
include 'includes/header.php';
?>

<section class="card bg-peach mb-2">
  <h1>Bookmark Materi Saya</h1>
  <p class="mb-1">Kumpulan materi favorit yang kamu simpan untuk dibaca kembali.</p>
</section>

<?php if ($hasil && mysqli_num_rows($hasil) > 0): ?>
  <div class="grid grid-2">
    <?php while ($b = mysqli_fetch_assoc($hasil)): ?>
      <article class="card lesson-card">
        <div>
          <div class="meta-row">
            <span class="badge" style="background-color: <?php echo bersih($b['warna_aksen']); ?>;">
              <?php echo bersih($b['ikon'] . ' ' . $b['nama_kategori']); ?>
            </span>
            <span class="badge badge-yellow"><?php echo bersih($b['tingkat']); ?></span>
            <?php if ($b['status_belajar'] === 'selesai'): ?>
              <span class="badge badge-mint">✓ Selesai</span>
            <?php endif; ?>
          </div>
          <h3><?php echo bersih($b['judul']); ?></h3>
          <p class="text-muted"><?php echo bersih($b['ringkasan']); ?></p>
        </div>
        <div class="lesson-footer">
          <a href="detail_materi.php?id=<?php echo (int) $b['lesson_id']; ?>" class="btn btn-sm btn-primary">Buka Materi</a>
          <form method="POST" action="aksi_bookmark.php" class="inline-form">
            <input type="hidden" name="lesson_id" value="<?php echo (int) $b['lesson_id']; ?>">
            <input type="hidden" name="kembali" value="bookmark.php">
            <button type="submit" class="btn btn-sm btn-coral">Hapus</button>
          </form>
        </div>
      </article>
    <?php endwhile; ?>
  </div>
<?php else: ?>
  <div class="card text-center">
    <h3>Belum ada materi yang di-bookmark</h3>
    <p class="text-muted">Buka halaman materi lalu klik tombol <strong>Simpan Bookmark</strong>.</p>
    <a href="materi.php" class="btn btn-primary">Jelajahi Materi</a>
  </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
