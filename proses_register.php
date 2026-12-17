<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.html');
    exit;
}

$nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$konfirmasi = isset($_POST['konfirmasi_password']) ? $_POST['konfirmasi_password'] : '';

if ($nama === '' || $username === '' || $email === '' || $password === '') {
    header('Location: register.html?status=kosong');
    exit;
}

if (strlen($password) < 6) {
    header('Location: register.html?status=password_pendek');
    exit;
}

if ($password !== $konfirmasi) {
    header('Location: register.html?status=konfirmasi_beda');
    exit;
}

// Cek apakah username atau email sudah dipakai
$cek = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
mysqli_stmt_bind_param($cek, "ss", $username, $email);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    mysqli_stmt_close($cek);
    header('Location: register.html?status=duplikat');
    exit;
}
mysqli_stmt_close($cek);

// Hash password secara aman dengan fungsi bawaan PHP
$password_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO users (nama, username, email, password, role) VALUES (?, ?, ?, ?, 'siswa')"
);
mysqli_stmt_bind_param($stmt, "ssss", $nama, $username, $email, $password_hash);
$berhasil = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($berhasil) {
    header('Location: login.html?status=daftar_sukses');
    exit;
}

header('Location: register.html?status=gagal_simpan');
exit;
?>
