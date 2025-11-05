<?php
session_start();
include('php/database.php');

if (isset($_SESSION['user'])) {
    $user_id = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
    $check_block = $conn->prepare("SELECT is_blocked FROM users WHERE email = ?");
    $check_block->bind_param("i", $user_id);
    $check_block->execute();
    $result = $check_block->get_result();
    if ($result && $result->num_rows === 1) {
        $status = $result->fetch_assoc();
        if ($status['is_blocked']) {
            session_destroy();
            header("Location: php/login.php?blocked=1");
            exit();
        }
    }
}

$hasilPencarian = [];
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $keyword = '%' . trim($_GET['q']) . '%';
    $stmt = $conn->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR description LIKE ?");
    $stmt->bind_param("sss", $keyword, $keyword, $keyword);
    $stmt->execute();
    $result = $stmt->get_result();
    $hasilPencarian = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Station</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>

    <!-- Sidebar Toggle -->
    <input type="checkbox" id="check">

    <!-- Tombol Sidebar (☰ dan ❌) -->
    
    <!-- SIDEBAR -->
    <div class="sidebar">
        <img src="image/pagestationblue.png" alt="Logo">
        <ul>
            <li><a href="index.php"><i class="fas fa-qrcode"></i>Home</a></li>
            <li><a href="html/learn-more.html"><i class="far fa-question-circle"></i>About us</a></li>
            <li><a href="html/learn-more.html"><i class="far fa-envelope"></i>Contact us</a></li>
            <li><a href="php/pinjam/rak-pinjam.php"><i class="fas fa-calendar-week"></i>Rak pinjam</a></li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <section class="content">
        <!-- HEADER -->
        <div class="header">
            
            <!-- Search -->
            <div class="search-bar">
                <form id="searchForm" action="index.php" method="GET" autocomplete="off">
                    <input type="text" id="searchInput" name="q"
                        placeholder="Cari buku, penulis, atau topik..."
                        value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
            <label for="check">
        <i class="fas fa-bars" id="btn"></i>
        <i class="fas fa-times" id="cancel"></i>
    </label>


            <!-- Profil -->
            <div class="top-icons">
                <a href="php/profile.php"><i class="fas fa-user-circle profile-icon"></i></a>
            </div>
        </div>

        <!-- WELCOME BANNER -->
        <div class="welcome-banner">
            <h2>Hi, <?php echo isset($_SESSION['user']['username']) ? $_SESSION['user']['username'] : 'Pengguna'; ?></h2>
            <p>Selamat Datang di Page Station, Website penyedia E-Book Terlengkap</p>
            <!-- <img src="image/book-stack.png" alt="Books" class="banner-image"> -->
            <a href="html/learn-more.html"><button>Learn More</button></a>
        </div>

        <!-- WHITE BOXES -->
        <div class="white-boxes">
            <div class="kategori">
                <h3>Kategori</h3>
                <div class="category-container">
                    <div class="category-box">
                        <a href="php/kategori/pelajaran.php">
                            <img src="image/pelajaran.png" alt="Pelajaran" class="category-image">
                            <div class="judul">Pelajaran</div>
                        </a>
                    </div>
                    <div class="category-box">
                        <a href="php/kategori/novel.php">
                            <img src="image/Novel.png" alt="Novel" class="category-image">
                            <div class="judul">Novel</div>
                        </a>
                    </div>
                    <div class="category-box">
                        <a href="php/kategori/filsafat.php">
                            <img src="image/filsafat.png" alt="Filsafat" class="category-image">
                            <div class="judul">Filsafat</div>
                        </a>
                    </div>
                    <div class="category-box">
                        <a href="php/kategori/psikologi.php">
                            <img src="image/Psikologi.png" alt="Psikologi" class="category-image">
                            <div class="judul">Psikologi</div>
                        </a>
                    </div>
                    <div class="category-box">
                        <a href="php/kategori/dongeng.php">
                            <img src="image/Dongeng.png" alt="Dongeng" class="category-image">
                            <div class="judul">Dongeng</div>
                        </a>
                    </div>
                    <div class="category-box">
                        <a href="php/kategori/islami.php">
                            <img src="image/Islamic.png" alt="Islami" class="category-image">
                            <div class="judul">Islami</div>
                        </a>
                    </div>
                    <div class="category-box">
                        <a href="php/kategori/self-defelopment.php">
                            <img src="image/self-development.png" alt="Self Development" class="category-image">
                            <div class="judul">Self Development</div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="right-boxes">
                <div class="golongan">
                    <h3>Tim Pengembang Page Station</h3>
                    <p>Alfa Dhani Fahrezan</p>
                    <p>Amirul Panji Mulyo Sembodo</p>
                    <p>Fadhil Augusta Chesta Nadif</p>
                    <p>Fadhil Rekh Saputra</p>

                </div>
            </div>
        </div>
    </section>

    <!-- SCRIPT -->
    <script>
        // Tutup sidebar otomatis setelah klik link di mobile
        document.addEventListener('DOMContentLoaded', function () {
            const checkbox = document.getElementById('check');
            const links = document.querySelectorAll('.sidebar ul a');
            links.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 768) checkbox.checked = false;
                });
            });
        });
    </script>

</body>
</html>
