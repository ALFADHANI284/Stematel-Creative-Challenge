<?php
session_start();
include 'database.php'; // Pastikan koneksi DB tersedia

// Update book_id dan hapus remember_token di database
if (isset($_SESSION['user']['id'])) {
    $user_id = $_SESSION['user']['id'];
    $conn->query("UPDATE users SET book_id = NULL, remember_token = NULL WHERE id = $user_id");
}

// Hapus cookie remember_token
setcookie('remember_token', '', time() - 3600, "/");

session_destroy();
header("Location: login.php");
exit();
?>
