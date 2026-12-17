<?php
require_once 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html?status=wajib_login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: materi.php');
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$lesson_id = isset($_POST['lesson_id']) ? (int) $_POST['lesson_id'] : 0;
$kembali = (isset($_POST['kembali']) && $_POST['kembali'] === 'bookmark.php') ? 'bookmark.php' : '';

if ($lesson_id <= 0) {
    header('Location: materi.php');
    exit;
}

// Pastikan materi benar-benar ada
$cek_materi = mysqli_query($conn, "SELECT id FROM lessons WHERE id = $lesson_id LIMIT 1");
if (!$cek_materi || mysqli_num_rows($cek_materi) === 0) {
    header('Location: materi.php');
    exit;
}

// Cek apakah sudah pernah di-bookmark
$cek = mysqli_query($conn, "SELECT id FROM bookmarks WHERE user_id = $user_id AND lesson_id = $lesson_id LIMIT 1");
if ($cek && mysqli_num_rows($cek) > 0) {
    mysqli_query($conn, "DELETE FROM bookmarks WHERE user_id = $user_id AND lesson_id = $lesson_id");
    $status = 'bookmark_dihapus';
} else {
    mysqli_query($conn, "INSERT INTO bookmarks (user_id, lesson_id) VALUES ($user_id, $lesson_id)");
    $status = 'bookmark_ditambah';
}

if ($kembali === 'bookmark.php') {
    header('Location: bookmark.php');
} else {
    header('Location: detail_materi.php?id=' . $lesson_id . '&status=' . $status);
}
exit;
?>
