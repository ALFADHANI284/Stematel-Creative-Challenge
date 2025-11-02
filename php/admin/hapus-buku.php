<?php
session_start();
include('../database.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo "Akses ditolak.";
    exit();
}

if (isset($_GET['id'])) {
    $book_id = intval($_GET['id']);

    // Cek apakah buku masih aktif dipinjam
    $cek_pinjam = $conn->prepare("SELECT COUNT(*) FROM rak_pinjam WHERE book_id = ? AND status = 'dipinjam'");
    $cek_pinjam->bind_param("i", $book_id);
    $cek_pinjam->execute();
    $cek_pinjam->bind_result($jumlah_pinjam);
    $cek_pinjam->fetch();
    $cek_pinjam->close();

    if ($jumlah_pinjam > 0) {
        echo "<script>alert('Buku tidak dapat dihapus karena masih dipinjam oleh pengguna.'); window.location.href='data-buku.php';</script>";
        exit();
    }

    // Hapus semua histori pinjaman dulu (yang sudah dikembalikan)
    $hapus_histori = $conn->prepare("DELETE FROM rak_pinjam WHERE book_id = ?");
    $hapus_histori->bind_param("i", $book_id);
    $hapus_histori->execute();

    // Hapus buku
    $hapus_buku = $conn->prepare("DELETE FROM books WHERE id = ?");
    $hapus_buku->bind_param("i", $book_id);
    $hapus_buku->execute();

    if ($hapus_buku->affected_rows > 0) {
        echo "<script>alert('Buku berhasil dihapus.'); window.location.href='data-buku.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus buku.'); window.location.href='data-buku.php';</script>";
    }

    $hapus_buku->close();
}
?>
