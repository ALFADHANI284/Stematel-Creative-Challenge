<?php
// File: baca/batal-baca.php
session_start();
include('../database.php');

// Pastikan user sudah login
if (!isset($_SESSION['user'])) {
    http_response_code(403);
    exit('Unauthorized');
}

$user_id = $_SESSION['user']['id'] ?? 0;

if ($user_id > 0) {
    $stmt = $conn->prepare("UPDATE users SET book_id = NULL WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    http_response_code(200);
    echo "OK";
} else {
    http_response_code(400);
    echo "Invalid user ID";
}

$update = $conn->prepare("UPDATE users SET book_id = NULL WHERE id = ?");
$update->bind_param("i", $user_id);
$update->execute();
?>
