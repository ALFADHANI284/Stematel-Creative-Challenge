<?php
// File: pinjam/pinjam-buku.php
session_start();
include('../database.php');

if (!isset($_SESSION['user'])) {
    header("Location: ../php/login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$book_id = intval($_GET['id'] ?? 0);

if ($book_id <= 0) {
    http_response_code(400);
    exit("ID buku tidak valid.");
}

// Cek stok
$stmt = $conn->prepare("SELECT stock FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    exit("Buku tidak ditemukan.");
}

$book = $result->fetch_assoc();
if ($book['stock'] <= 0) {
    echo "Stok habis. Tidak bisa dipinjam.";
    exit();
}

// Kurangi stok buku
$update = $conn->prepare("UPDATE books SET stock = stock - 1 WHERE id = ? AND stock > 0");
$update->bind_param("i", $book_id);
$update->execute();

// Catat ke rak_pinjam
$now = date("Y-m-d H:i:s");
$insert = $conn->prepare("INSERT INTO rak_pinjam (user_id, book_id, pinjam_at, status) VALUES (?, ?, ?, ?)");
$status = 'dipinjam';
$insert->bind_param("iiss", $user_id, $book_id, $now, $status);
$insert->execute();

header("Location: rak-pinjam.php");
exit();
?>
