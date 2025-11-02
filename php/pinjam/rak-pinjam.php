<?php
session_start();
include('../database.php');

// Cek login
if (!isset($_SESSION['user'])) {
    echo "Silakan login terlebih dahulu.";
    exit();
}

$user_id = $_SESSION['user']['id'];

// Ambil daftar buku yang sedang dipinjam oleh user
$query = "
SELECT 
    r.id AS pinjam_id,
    b.id AS book_id,
    b.title,
    b.author,
    b.cover_image,
    r.progress
FROM 
    rak_pinjam r
JOIN 
    books b ON r.book_id = b.id
WHERE 
    r.user_id = ? AND r.kembali_at IS NULL
";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rak Pinjam Saya</title>
    <link rel="stylesheet" href="../../css/rak-pinjam.css">
    <style>
     
    </style>
</head>
<body>
<h1>Rak Pinjam Saya</h1>

<?php if ($result->num_rows > 0): ?>
    <div class="borrow-list">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="borrow-item">
                <a href="detail-buku-yang-dipinjam.php?id=<?php echo $row['book_id']; ?>" style="text-decoration: none; color: #333;"></a>
                <!-- Cover -->
                <?php if (!empty($row['cover_image'])): ?>
                    <img src="../admin/uploads/covers/<?= htmlspecialchars($row['cover_image']) ?>" alt="Cover Buku">
                <?php else: ?>
                    <div style="width:100%;height:320px;background:#ddd;text-align:center;line-height:320px;">Tidak ada cover</div>
                <?php endif; ?>
                <a href="detail-buku-yang-dipinjam.php?id=<?php echo $row['book_id']; ?>" style="text-decoration: none; color: #333;">
                <h3>
                    <?= htmlspecialchars($row['title']) ?></h3>
                <p>Penulis: <?= htmlspecialchars($row['author']) ?></p>

                <!-- Progress -->
                <!-- <div class="progress-container" title="Progress membaca: <?= $row['progress'] ?>%">
                    <div class="progress-bar" style="width: <?= intval($row['progress']) ?>%;"></div>
                </div> -->

                <!-- Update progress -->
                <!-- <form action="update-progress.php" method="POST">
                    <input type="hidden" name="pinjam_id" value="<?= $row['pinjam_id'] ?>">
                    <input type="number" name="progress" min="0" max="100" value="<?= intval($row['progress']) ?>" required>
                    <button type="submit">Update Progress</button>
                </form> -->

                <!-- Kembalikan Buku -->
               <form action="kembalikan-buku.php" method="POST" onsubmit="return confirm('Yakin ingin mengembalikan buku ini?');">
   <input type="hidden" name="borrow_id" value="<?= $row['pinjam_id'] ?>">
    <input type="hidden" name="book_id" value="<?= htmlspecialchars($row['book_id'] ?? '') ?>">
    <button type="submit">Kembalikan Buku</button>
</form>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <p class="no-borrows">Anda belum meminjam buku apapun.</p>
<?php endif; ?>

</body>
</html>
