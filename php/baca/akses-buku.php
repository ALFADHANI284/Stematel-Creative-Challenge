<?php
session_start();
include('../database.php');

if (!isset($_SESSION['user'])) {
    http_response_code(403);
    exit('Unauthorized');
}

$book_id = intval($_POST['book_id'] ?? 0);
$action = $_POST['action'] ?? '';

if ($book_id <= 0 || !in_array($action, ['start', 'end'])) {
    http_response_code(400);
    exit('Invalid request');
}

if ($action === 'start') {
    $stmt = $conn->prepare("UPDATE books SET stock = stock - 1 WHERE id = ? AND stock > 0");
} else {
    $stmt = $conn->prepare("UPDATE books SET stock = stock + 1 WHERE id = ?");
}
$stmt->bind_param("i", $book_id);
$stmt->execute();
