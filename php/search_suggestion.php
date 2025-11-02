<?php
include('database.php');

header('Content-Type: application/json');

if (isset($_GET['term'])) {
    $term = '%' . trim($_GET['term']) . '%';

    // Cari berdasarkan judul atau nama penulis
    $stmt = $conn->prepare("SELECT id, title, author FROM books WHERE title LIKE ? OR author LIKE ? LIMIT 10");
    $stmt->bind_param("ss", $term, $term);
    $stmt->execute();
    $result = $stmt->get_result();

    $suggestions = [];
    while ($row = $result->fetch_assoc()) {
        $suggestions[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'author' => $row['author']
        ];
    }

    echo json_encode($suggestions);
    exit;
}

echo json_encode([]);
?>
