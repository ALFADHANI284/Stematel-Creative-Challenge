<?php
session_start();
include('../database.php');

if (!isset($_SESSION['user'])) {
    http_response_code(403);
    exit("Akses ditolak.");
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    exit("ID tidak valid.");
}

$stmt = $conn->prepare("SELECT pdf_path FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    exit("Buku tidak ditemukan.");
}

$row = $result->fetch_assoc();
$file_path = realpath(__DIR__ . '/../admin/uploads/protected_pdfs/' . basename($row['pdf_path']));

if (!$file_path || !file_exists($file_path)) {
    http_response_code(404);
    exit("File tidak ditemukan.");
}

header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=\"" . basename($file_path) . "\"");
readfile($file_path);
exit;
