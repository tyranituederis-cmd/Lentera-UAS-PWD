<?php
require_once 'koneksi.php';

$judul_halaman = 'Kuis Evaluasi — TECHMIND LENTERA';
$halaman_aktif = 'kuis';
include 'includes/header.php';

// Daftar soal disimpan sebagai array PHP agar tidak butuh tabel tambahan
// (database tetap rapi persis 6 tabel)
$daftar_soal = array(
    1 => array(
        'pertanyaan' => 'Tag HTML mana yang digunakan untuk menampilkan judul utama paling besar pada sebuah halaman?',
        'opsi' => array('A' => '<p>', 'B' => '<h1>', 'C' => '<head>', 'D' => '<title>'),
        'kunci' => 'B',
        'pembahasan' => 'Tag <h1> adalah heading tingkat tertinggi untuk judul utama halaman web.'
    ),
    2 => array(
        'pertanyaan' => 'Pada form HTML, atribut apa yang menentukan file tujuan penerima data saat form dikirim?',
        'opsi' => array('A' => 'method', 'B' => 'name', 'C' => 'action', 'D' => 'type'),
        'kunci' => 'C',
        'pembahasan' => 'Atribut action menentukan alamat file tujuan (misalnya proses_login.php).'
    ),
    3 => array(
        'pertanyaan' => 'Properti CSS manakah yang mengatur jarak bagian DALAM antara teks dan garis tepi (border)?',
        'opsi' => array('A' => 'margin', 'B' => 'padding', 'C' => 'border-spacing', 'D' => 'gap'),
        'kunci' => 'B',
        'pembahasan' => 'padding memberi ruang di dalam border, sedangkan margin memberi ruang di luar border.'
    ),
    4 => array(
        'pertanyaan' => 'Di CSS, selector tanda titik (.kartu) digunakan untuk menargetkan elemen berdasarkan...',
        'opsi' => array('A' => 'id="kartu"', 'B' => 'name="kartu"', 'C' => 'class="kartu"', 'D' => 'tag <kartu>'),
        'kunci' => 'C',
        'pembahasan' => 'Titik (.) menargetkan class, sedangkan pagar (#) menargetkan id.'
    ),
    5 => array(
        'pertanyaan' => 'Perintah JavaScript dasar untuk mengambil elemen HTML berdasarkan atribut id adalah...',
        'opsi' => array('A' => 'document.getElementById()', 'B' => 'document.getTag()', 'C' => 'window.findElement()', 'D' => 'html.selectId()'),
        'kunci' => 'A',
        'pembahasan' => 'document.getElementById("namaId") adalah cara paling dasar untuk memilih elemen unik.'
    ),
    6 => array(
        'pertanyaan' => 'Manakah penulisan variabel PHP yang benar?',
        'opsi' => array('A' => 'var nama = "Budi";', 'B' => 'let nama = "Budi";', 'C' => '$nama = "Budi";', 'D' => 'nama := "Budi";'),
        'kunci' => 'C',
        'pembahasan' => 'Di PHP, semua nama variabel wajib diawali tanda dolar ($).'
    ),
    7 => array(
        'pertanyaan' => 'Variabel superglobal PHP untuk mengambil data yang dikirim lewat form method="POST" adalah...',
        'opsi' => array('A' => '$_GET', 'B' => '$_POST', 'C' => '$_SESSION', 'D' => '$_FILE'),
        'kunci' => 'B',
        'pembahasan' => '$_POST menampung data form POST sehingga tidak muncul di URL browser.'
    ),
    8 => array(
        'pertanyaan' => 'Mengapa file yang berisi kode PHP harus dibuka lewat localhost di XAMPP (bukan klik dua kali)?',
        'opsi' => array('A' => 'Karena PHP butuh koneksi internet', 'B' => 'Karena kode PHP harus diproses server Apache terlebih dahulu', 'C' => 'Karena browser melarang ekstensi .php', 'D' => 'Karena HTML tidak bisa dibaca tanpa XAMPP'),
        'kunci' => 'B',
        'pembahasan' => 'Apache menjalankan PHP di sisi server lalu mengirimkan hasil akhirnya dalam bentuk HTML ke browser.'
    ),
    9 => array(
        'pertanyaan' => 'Fungsi prosedural PHP untuk membuat koneksi ke database MySQL adalah...',
        'opsi' => array('A' => 'mysqli_connect()', 'B' => 'sql_open()', 'C' => 'db_start()', 'D' => 'mysql_html()'),
        'kunci' => 'A',
        'pembahasan' => 'mysqli_connect($host, $user, $pass, $db) menghubungkan PHP ke server MySQL.'
    ),
    10 => array(
        'pertanyaan' => 'Perintah SQL untuk mengambil seluruh data dari tabel categories adalah...',
        'opsi' => array('A' => 'GET * FROM categories;', 'B' => 'SELECT * FROM categories;', 'C' => 'FETCH ALL categories;', 'D' => 'SHOW DATA categories;'),
        'kunci' => 'B',
        'pembahasan' => 'Perintah SELECT digunakan untuk membaca data dari tabel MySQL.'
    )
);

$total_soal = count($daftar_soal);
$sudah_submit = false;
$jumlah_benar = 0;
$skor = 0;
$hasil_pembahasan = array();
$tersimpan_db = false;
$user_id = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_kuis'])) {
    $sudah_submit = true;

    foreach ($daftar_soal as $nomor => $soal) {
        $jawaban_user = isset($_POST['q' . $nomor]) ? $_POST['q' . $nomor] : '';
        $benar = ($jawaban_user === $soal['kunci']);
        if ($benar) {
            $jumlah_benar++;
        }
        $hasil_pembahasan[$nomor] = array(
            'jawaban_user' => $jawaban_user,
            'kunci' => $soal['kunci'],
            'benar' => $benar,
            'pembahasan' => $soal['pembahasan'],
            'pertanyaan' => $soal['pertanyaan']
        );
    }

    $skor = (int) round(($jumlah_benar / $total_soal) * 100);

    // Simpan ke tabel quiz_results jika pengguna sudah login
    if ($user_id > 0) {
        $judul_kuis = 'Kuis Dasar Web (HTML, CSS, JS, PHP & MySQL)';
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO quiz_results (user_id, judul_kuis, skor, jumlah_benar, total_soal) VALUES (?, ?, ?, ?, ?)"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "isiii", $user_id, $judul_kuis, $skor, $jumlah_benar, $total_soal);
            $tersimpan_db = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}

// Ambil riwayat kuis user (jika login)
$riwayat_kuis = null;
if ($user_id > 0) {
    $riwayat_kuis = mysqli_query(
        $conn,
        "SELECT judul_kuis, skor, jumlah_benar, total_soal, created_at
         FROM quiz_results
         WHERE user_id = $user_id
         ORDER BY created_at DESC
         LIMIT 5"
    );
}
?>

<section class="card bg-yellow mb-2">
  <h1>Kuis Evaluasi Web Dasar</h1>
  <p class="mb-1">
    Terdiri dari <strong><?php echo $total_soal; ?> soal pilihan ganda</strong> mencakup HTML, CSS, JavaScript, PHP, dan MySQL.
    <?php if ($user_id === 0): ?>
      <strong>Catatan:</strong> Kamu tetap bisa mengerjakan kuis tanpa login, tetapi <a href="login.html">login dulu</a> agar skormu tersimpan ke database!
    <?php endif; ?>
  </p>
</section>

<?php if ($sudah_submit): ?>
  <!-- Tampilan Hasil Nilai -->
  <section class="card <?php echo ($skor >= 70) ? 'bg-mint' : 'bg-peach'; ?> mb-2">
    <h2>Hasil Kuis Kamu</h2>
    <p style="font-size: 1.5rem; font-weight: 800; font-family: 'Courier New', monospace;">
      Skor: <?php echo $skor; ?> / 100 (<?php echo $jumlah_benar; ?> dari <?php echo $total_soal; ?> benar)
    </p>
    <p class="mb-1">
      <?php
        if ($skor >= 80) {
            echo 'Mantap! Pemahaman dasarmu sudah kuat. Lanjut praktik bikin proyek mini!';
        } elseif ($skor >= 60) {
            echo 'Bagus! Coba baca ulang beberapa bagian yang masih kurang tepat di bawah ini.';
        } else {
            echo 'Tetap semangat! Yuk buka kembali modul materi agar lebih paham.';
        }
      ?>
    </p>
    <?php if ($tersimpan_db): ?>
      <span class="badge badge-sky">✓ Nilai tersimpan di riwayat akunmu</span>
    <?php elseif ($user_id === 0): ?>
      <span class="badge badge-yellow">Belum tersimpan (silakan login agar nilai tercatat)</span>
    <?php endif; ?>
    <div class="mt-2">
      <a href="kuis.php" class="btn btn-sm btn-primary">↻ Ulangi Kuis</a>
      <a href="materi.php" class="btn btn-sm">Lihat Materi</a>
    </div>
  </section>

  <!-- Pembahasan Jawaban -->
  <section class="card mb-2">
    <h3>Pembahasan Tiap Soal</h3>
    <div class="table-wrap mt-1">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Pertanyaan</th>
            <th>Jawabanmu</th>
            <th>Kunci</th>
            <th>Status</th>
            <th>Pembahasan</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($hasil_pembahasan as $nomor => $h): ?>
            <tr>
              <td><?php echo $nomor; ?></td>
              <td><?php echo bersih($h['pertanyaan']); ?></td>
              <td><?php echo $h['jawaban_user'] !== '' ? bersih($h['jawaban_user']) : '-'; ?></td>
              <td><strong><?php echo bersih($h['kunci']); ?></strong></td>
              <td>
                <span class="badge <?php echo $h['benar'] ? 'badge-mint' : 'badge-coral'; ?>">
                  <?php echo $h['benar'] ? 'Benar' : 'Salah'; ?>
                </span>
              </td>
              <td><?php echo bersih($h['pembahasan']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
<?php else: ?>
  <!-- Form Kuis Interaktif -->
  <div class="card card-sm mb-2">
    <strong id="statusTerjawab">Terjawab: 0 / <?php echo $total_soal; ?> soal</strong>
    <div class="progress-bar-outer">
      <div class="progress-bar-inner" id="barKuis" style="width: 0%;"></div>
    </div>
  </div>

  <form method="POST" action="kuis.php" onsubmit="return konfirmasiKirimKuis(<?php echo $total_soal; ?>);">
    <?php foreach ($daftar_soal as $nomor => $soal): ?>
      <div class="card quiz-item">
        <h3><?php echo $nomor; ?>. <?php echo bersih($soal['pertanyaan']); ?></h3>
        <?php foreach ($soal['opsi'] as $huruf => $teks_opsi): ?>
          <label class="quiz-option">
            <input type="radio"
                   name="q<?php echo $nomor; ?>"
                   value="<?php echo $huruf; ?>"
                   onchange="updateStatusKuis(<?php echo $total_soal; ?>)">
            <span><strong><?php echo $huruf; ?>.</strong> <?php echo bersih($teks_opsi); ?></span>
          </label>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>

    <div class="card bg-sky text-center">
      <p class="mb-1">Sudah yakin dengan semua jawabanmu?</p>
      <button type="submit" name="submit_kuis" class="btn btn-primary">Kirim Jawaban &amp; Lihat Skor</button>
    </div>
  </form>
<?php endif; ?>

<!-- Riwayat Skor (Khusus User Login) -->
<?php if ($user_id > 0 && $riwayat_kuis): ?>
  <section class="card mt-3">
    <h3>Riwayat Nilai Kuis Terbaru</h3>
    <?php if (mysqli_num_rows($riwayat_kuis) > 0): ?>
      <div class="table-wrap mt-1">
        <table>
          <thead>
            <tr>
              <th>Judul Kuis</th>
              <th>Skor</th>
              <th>Benar</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($rk = mysqli_fetch_assoc($riwayat_kuis)): ?>
              <tr>
                <td><?php echo bersih($rk['judul_kuis']); ?></td>
                <td><strong><?php echo (int) $rk['skor']; ?></strong></td>
                <td><?php echo (int) $rk['jumlah_benar']; ?> / <?php echo (int) $rk['total_soal']; ?></td>
                <td><?php echo bersih($rk['created_at']); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-muted mb-1">Belum ada riwayat nilai kuis tersimpan.</p>
    <?php endif; ?>
  </section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
