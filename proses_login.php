<?php
require_once 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan halaman hanya diakses via pengiriman form POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$login_input = isset($_POST['login_input']) ? trim($_POST['login_input']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($login_input === '' || $password === '') {
    header('Location: login.html?status=kosong');
    exit;
}

// Cari user berdasarkan email atau username
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, nama, username, email, password, role FROM users WHERE email = ? OR username = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmt, "ss", $login_input, $login_input);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

$login_valid = false;

if ($user) {
    $hash_tersimpan = $user['password'];

    if (strpos($hash_tersimpan, 'sha256:') === 0) {
        // Mendukung akun demo awal dari SQL, lalu otomatis di-upgrade ke password_hash()
        $bagian = explode(':', $hash_tersimpan);
        if (count($bagian) === 3) {
            $salt = $bagian[1];
            $hash_cek = hash('sha256', $salt . ':' . $password);
            if (hash_equals($bagian[2], $hash_cek)) {
                $login_valid = true;
                $hash_baru = password_hash($password, PASSWORD_DEFAULT);
                $stmt_up = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
                if ($stmt_up) {
                    mysqli_stmt_bind_param($stmt_up, "si", $hash_baru, $user['id']);
                    mysqli_stmt_execute($stmt_up);
                    mysqli_stmt_close($stmt_up);
                }
            }
        }
    } else {
        // Verifikasi standar PHP password_hash()
        $login_valid = password_verify($password, $hash_tersimpan);
    }
}

if ($login_valid) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    header('Location: index.php');
    exit;
}

header('Location: login.html?status=gagal');
exit;
?>
