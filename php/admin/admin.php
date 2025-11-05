<?php
session_start();
include('../database.php');

// Cek apakah sudah login sebagai admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo "Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.";
    exit();
}

// Ambil jumlah buku
$query_count_books = "SELECT COUNT(*) as total FROM books";
$result_count_books = $conn->query($query_count_books);
$count_books = $result_count_books->fetch_assoc()['total'];

// Ambil jumlah pengguna
$query_count_users = "SELECT COUNT(*) as total FROM users";
$result_count_users = $conn->query($query_count_users);
$count_users = $result_count_users->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../../css/admin.css">
    <style>
        
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Page Station</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#">Dashboard</a></li>
            <li><a href="data-buku.php">Data Buku</a></li>
            <li><a href="data-pengguna.php">Data Pengguna</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main content -->
    <div class="main-content">
        <h1>Dashboard</h1>
        <p>Selamat datang di panel admin Page Station.</p>

        <div class="stats-container">
            <div class="stat-box">
                <h3><?= $count_books; ?></h3>
                <p>Buku</p>
                <a href="data-buku.php">More info</a>
            </div>

            <div class="stat-box">
                <h3><?= $count_users; ?></h3>
                <p>Pengguna</p>
                <a href="data-pengguna.php">More info</a>
            </div>
        </div>
    </div>
</body>
</html>
