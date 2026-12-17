<?php
// =========================================================
// File Konfigurasi Koneksi Database (mysqli prosedural)
// Sesuaikan dengan pengaturan XAMPP kamu
// =========================================================

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'techmind_lentera';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Jika koneksi gagal, tampilkan pesan yang ramah dan jelas
if (!$conn) {
    $pesan_error = mysqli_connect_error();
    die('
    <!DOCTYPE html>
    <html lang="id">
    <head>
      <meta charset="UTF-8">
      <title>Koneksi Database Gagal — TECHMIND LENTERA</title>
      <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
      <main class="container">
        <div class="card form-box bg-coral">
          <h2>Koneksi Database Gagal</h2>
          <p>Aplikasi belum bisa terhubung ke database <strong>' . htmlspecialchars($db_name, ENT_QUOTES, 'UTF-8') . '</strong>.</p>
          <p><strong>Detail:</strong> ' . htmlspecialchars($pesan_error, ENT_QUOTES, 'UTF-8') . '</p>
          <ol>
            <li>Pastikan <strong>MySQL</strong> di XAMPP Control Panel sudah berstatus <em>Running</em>.</li>
            <li>Import file <code>database/techmind_lentera.sql</code> di phpMyAdmin.</li>
            <li>Cek kembali host, user, password, dan nama database di <code>koneksi.php</code>.</li>
          </ol>
        </div>
      </main>
    </body>
    </html>
    ');
}

// Gunakan UTF-8 agar karakter khusus & emoji tampil normal
mysqli_set_charset($conn, 'utf8mb4');

// Fungsi bantu untuk mengamankan teks sebelum dicetak ke HTML
function bersih($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
?>
