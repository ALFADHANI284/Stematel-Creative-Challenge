<?php
session_start();
include('../database.php');

// 🧩 Cek login user
if (!isset($_SESSION['user'])) {
    echo "Silakan login terlebih dahulu.";
    exit();
}

$user_email = $_SESSION['user']['email']; // user dari session

// 🧠 Query ambil daftar buku yang sedang dipinjam user
$query = "
SELECT 
    r.book_id AS pinjam_id,
    b.id AS book_id,
    b.title,
    b.author,
    b.cover_image,
    r.progress,
    r.status
FROM 
    rak_pinjam r
JOIN 
    books b ON r.buku_id = b.id
WHERE 
    r.user_email = ? 
    AND (r.tanggal_kembali IS NULL OR r.status != 'dikembalikan')
";

// 🛠 Siapkan statement
$stmt = $conn->prepare($query);
if (!$stmt) {
    die('Query gagal disiapkan: ' . $conn->error);
}

// Bind email user
$stmt->bind_param('s', $user_email);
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
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #1B6DB2;
            text-align: center;
            margin-bottom: 30px;
        }
        .borrow-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            padding: 0 20px;
        }
        .borrow-item {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 15px;
            text-align: center;
            transition: transform 0.2s ease;
        }
        .borrow-item:hover {
            transform: translateY(-3px);
        }
        img {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-radius: 6px;
        }
        button {
            background: #1B6DB2;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 8px 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #155a91;
        }
        .no-borrows {
            text-align: center;
            margin-top: 40px;
            color: #777;
            font-size: 18px;
        }
    </style>
</head>
<body>

<h1>Rak Pinjam Saya</h1>

<?php if (isset($result) && $result && $result->num_rows > 0): ?>
    <div class="borrow-list">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="borrow-item">
                <!-- Cover -->
                <?php if (!empty($row['cover_image'])): ?>
                    <img src="../admin/uploads/covers/<?= htmlspecialchars($row['cover_image']) ?>" alt="Cover Buku">
                <?php else: ?>
                    <div style="width:100%;height:320px;background:#ddd;text-align:center;line-height:320px;">Tidak ada cover</div>
                <?php endif; ?>

                <!-- Judul & Penulis -->
                <a href="detail-buku-yang-dipinjam.php?id=<?= $row['book_id'] ?>" style="text-decoration: none; color: #333;">
                    <h3><?= htmlspecialchars($row['title']) ?></h3>
                    <p>Penulis: <?= htmlspecialchars($row['author']) ?></p>
                </a>

                <!-- Progress -->
                <p><strong>Progress:</strong> <?= intval($row['progress']) ?>%</p>
                <p><strong>Status:</strong> <?= htmlspecialchars($row['status'] ?? 'Dipinjam') ?></p>

                <!-- Tombol Kembalikan Buku -->
                <form action="kembalikan-buku.php" method="POST" onsubmit="return confirm('Yakin ingin mengembalikan buku ini?');">
                    <input type="hidden" name="borrow_id" value="<?= htmlspecialchars($row['pinjam_id'] ?? '') ?>">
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
