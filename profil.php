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

// Data akun
$q_user = mysqli_query($conn, "SELECT nama, username, email, role, created_at FROM users WHERE id = $user_id LIMIT 1");
$user = mysqli_fetch_assoc($q_user);

// Total materi & jumlah yang sudah selesai
$total_materi = 0;
$total_selesai = 0;
$total_bookmark = 0;
$rata_skor = 0;

$r1 = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM lessons");
if ($r1) { $total_materi = (int) mysqli_fetch_assoc($r1)['jml']; }

$r2 = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM user_progress WHERE user_id = $user_id AND status = 'selesai'");
if ($r2) { $total_selesai = (int) mysqli_fetch_assoc($r2)['jml']; }

$r3 = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM bookmarks WHERE user_id = $user_id");
if ($r3) { $total_bookmark = (int) mysqli_fetch_assoc($r3)['jml']; }

$r4 = mysqli_query($conn, "SELECT AVG(skor) AS rata FROM quiz_results WHERE user_id = $user_id");
if ($r4) {
    $data_rata = mysqli_fetch_assoc($r4)['rata'];
    $rata_skor = ($data_rata !== null) ? (int) round($data_rata) : 0;
}

$persen_progres = ($total_materi > 0) ? (int) round(($total_selesai / $total_materi) * 100) : 0;

// Daftar materi yang sudah selesai
$list_selesai = mysqli_query(
    $conn,
    "SELECT lessons.id, lessons.judul, categories.nama_kategori, user_progress.updated_at
     FROM user_progress
     INNER JOIN lessons ON user_progress.lesson_id = lessons.id
     INNER JOIN categories ON lessons.category_id = categories.id
     WHERE user_progress.user_id = $user_id AND user_progress.status = 'selesai'
     ORDER BY user_progress.updated_at DESC"
);

// Riwayat kuis
$list_kuis = mysqli_query(
    $conn,
    "SELECT judul_kuis, skor, jumlah_benar, total_soal, created_at
     FROM quiz_results
     WHERE user_id = $user_id
     ORDER BY created_at DESC"
);

$judul_halaman = 'Profil Pengguna — TECHMIND LENTERA';
$halaman_aktif = 'profil';
include 'includes/header.php';
?>

<section class="card bg-mint mb-2">
  <h1>Halo, <?php echo bersih($user['nama']); ?>! 👋</h1>
  <p class="mb-1">
    <strong>Username:</strong> <?php echo bersih($user['username']); ?> &nbsp;|&nbsp;
    <strong>Email:</strong> <?php echo bersih($user['email']); ?> &nbsp;|&nbsp;
    <strong>Peran:</strong> <span class="badge badge-yellow"><?php echo bersih($user['role']); ?></span>
  </p>
</section>

<!-- Ringkasan Progres -->
<div class="grid grid-3 mb-2">
  <div class="card stat-card bg-sky">
    <div class="stat-number"><?php echo $total_selesai; ?> / <?php echo $total_materi; ?></div>
    <div class="stat-label">Materi Selesai (<?php echo $persen_progres; ?>%)</div>
  </div>
  <div class="card stat-card bg-peach">
    <div class="stat-number"><?php echo $total_bookmark; ?></div>
    <div class="stat-label">Materi di Bookmark</div>
  </div>
  <div class="card stat-card bg-yellow">
    <div class="stat-number"><?php echo $rata_skor; ?></div>
    <div class="stat-label">Rata-rata Skor Kuis</div>
  </div>
</div>

<div class="card card-sm mb-2">
  <strong>Progres Belajar Keseluruhan: <?php echo $persen_progres; ?>%</strong>
  <div class="progress-bar-outer">
    <div class="progress-bar-inner" style="width: <?php echo $persen_progres; ?>%;"></div>
  </div>
</div>

<div class="grid grid-2">
  <!-- Tabel Materi Selesai -->
  <section class="card">
    <h3>Materi yang Sudah Diselesaikan</h3>
    <?php if ($list_selesai && mysqli_num_rows($list_selesai) > 0): ?>
      <div class="table-wrap mt-1">
        <table>
          <thead>
            <tr>
              <th>Materi</th>
              <th>Kategori</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($s = mysqli_fetch_assoc($list_selesai)): ?>
              <tr>
                <td><a href="detail_materi.php?id=<?php echo (int) $s['id']; ?>"><?php echo bersih($s['judul']); ?></a></td>
                <td><?php echo bersih($s['nama_kategori']); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-muted mt-1">Belum ada materi yang ditandai selesai.</p>
    <?php endif; ?>
  </section>

  <!-- Tabel Riwayat Kuis -->
  <section class="card">
    <h3>Riwayat Skor Kuis</h3>
    <?php if ($list_kuis && mysqli_num_rows($list_kuis) > 0): ?>
      <div class="table-wrap mt-1">
        <table>
          <thead>
            <tr>
              <th>Kuis</th>
              <th>Skor</th>
              <th>Benar</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($k = mysqli_fetch_assoc($list_kuis)): ?>
              <tr>
                <td>
                  <?php echo bersih($k['judul_kuis']); ?><br>
                  <small class="text-muted"><?php echo bersih($k['created_at']); ?></small>
                </td>
                <td><strong><?php echo (int) $k['skor']; ?></strong></td>
                <td><?php echo (int) $k['jumlah_benar']; ?>/<?php echo (int) $k['total_soal']; ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-muted mt-1">Belum ada hasil kuis. <a href="kuis.php">Kerjakan kuis sekarang!</a></p>
    <?php endif; ?>
  </section>
</div>

<?php include 'includes/footer.php'; ?>
