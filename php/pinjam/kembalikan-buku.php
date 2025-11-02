<?php
session_start();
include('../database.php');

if (!isset($_SESSION['user'])) {
    echo "Akses ditolak.";
    exit();
}

$borrow_id = intval($_POST['borrow_id'] ?? 0);
$book_id   = intval($_POST['book_id'] ?? 0);

if ($borrow_id <= 0 || $book_id <= 0) {
    echo "Data tidak valid.";
    exit();
}

// 1. Cek apakah data peminjaman valid dan belum dikembalikan
$cek = $conn->prepare("SELECT * FROM rak_pinjam WHERE id = ? AND status = 'dipinjam'");
$cek->bind_param("i", $borrow_id);
$cek->execute();
$result = $cek->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Data peminjaman tidak ditemukan atau sudah dikembalikan.'); window.location.href='rak-pinjam.php';</script>";
    exit();
}

$pinjam_data = $result->fetch_assoc();
$user_id = $pinjam_data['user_id'];

// 2. Ambil informasi buku (judul & penulis)
$get_book = $conn->prepare("SELECT title, author FROM books WHERE id = ?");
$get_book->bind_param("i", $book_id);
$get_book->execute();
$book_result = $get_book->get_result();

if ($book_result->num_rows > 0) {
    $book = $book_result->fetch_assoc();
    $book_title = $book['title'];
    $author = $book['author'];
} else {
    $book_title = 'Tidak Diketahui';
    $author = '-';
}

// 3. Tandai sebagai dikembalikan
$stmt = $conn->prepare("UPDATE rak_pinjam SET kembali_at = NOW(), status = 'dikembalikan' WHERE id = ?");
$stmt->bind_param("i", $borrow_id);
$stmt->execute();

// 4. Tambah stok buku
$stmt2 = $conn->prepare("UPDATE books SET stock = stock + 1 WHERE id = ?");
$stmt2->bind_param("i", $book_id);
$stmt2->execute();

// 5. Simpan riwayat peminjaman
$riwayat = $conn->prepare("INSERT INTO riwayat_pinjam (user_id, book_title, author, kembali_at) VALUES (?, ?, ?, NOW())");
$riwayat->bind_param("iss", $user_id, $book_title, $author);
$riwayat->execute();

// 6. Redirect
header("Location: rak-pinjam.php");
exit();
?>
