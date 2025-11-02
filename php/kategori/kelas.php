<?php
session_start();
include('../database.php');

// Ambil parameter dari URL
$jenjang = $_GET['jenjang'] ?? null;
$kelas = $_GET['kelas'] ?? null;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!$jenjang || !$kelas) {
    echo "Parameter jenjang dan kelas tidak lengkap.";
    exit();
}

// Query dengan atau tanpa pencarian
if (!empty($search)) {
    $query = "SELECT * FROM books WHERE category = 'Pelajaran' AND jenjang = ? AND kelas = ? AND title LIKE ?";
    $stmt = $conn->prepare($query);
    $param = '%' . $search . '%';
    $stmt->bind_param("sis", $jenjang, $kelas, $param);
    $stmt->execute();
    $result_books = $stmt->get_result();
} else {
    $query = "SELECT * FROM books WHERE category = 'Pelajaran' AND jenjang = ? AND kelas = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $jenjang, $kelas);
    $stmt->execute();
    $result_books = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars("Kelas $kelas - $jenjang"); ?> - Page Station</title>
    <link rel="stylesheet" href="../../css/kategori.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

<!-- Sidebar -->
<input type="checkbox" id="check">
<label for="check">
    <i class="fas fa-bars" id="btn"></i>
    <i class="fas fa-times" id="cancel"></i>
</label>
<div class="sidebar">
    <img src="../../image/pagestationblue.png" alt="Logo">
    <ul>
        <li><a href="../../index.php"><i class="fas fa-qrcode"></i>Home</a></li>
        <li><a href="../../html/learn-more.html"><i class="far fa-question-circle"></i>About us</a></li>
        <li><a href="../../html/learn-more.html"><i class="far fa-envelope"></i>Contact us</a></li>
        <li><a href="../pinjam/rak-pinjam.php"><i class="fas fa-calendar-week"></i>Rak pinjam</a></li>
    </ul>
</div>

<!-- Search Bar -->
<section class="content">
    <div class="search-bar">
        <form method="GET" action="kelas.php">
            <input type="hidden" name="jenjang" value="<?php echo htmlspecialchars($jenjang); ?>">
            <input type="hidden" name="kelas" value="<?php echo htmlspecialchars($kelas); ?>">
            <input type="text" name="search" placeholder="Cari buku pelajaran..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div class="white-boxes">
        <div class="kategori">
            <section class="content">
                <div class="book-grid">
                    <?php if ($result_books->num_rows > 0): ?>
                        <?php while ($book = $result_books->fetch_assoc()): ?>
                            <div class="book-item">
                                <a href="detail-buku.php?id=<?php echo $book['id']; ?>">
                                    <?php if (!empty($book['cover_image'])): ?>
                                        <img src="../admin/uploads/covers/<?php echo $book['cover_image']; ?>" alt="book-cover" class="book-cover">
                                    <?php else: ?>
                                        <div class="book-cover">Tidak ada cover</div>
                                    <?php endif; ?>
                                    <h4 class="judul"><?php echo htmlspecialchars($book['title']); ?></h4>
                                </a>
                                <?php if ($book['stock'] <= 0): ?>
                                    <p style="color:red;">Stok habis</p>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>Tidak ada buku ditemukan<?php if ($search) echo " untuk kata kunci '<strong>" . htmlspecialchars($search) . "</strong>'"; ?>.</p>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>
</section>

<script>
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        alert('Klik kanan dinonaktifkan.');
    });
</script>

</body>
</html>
