<?php 
session_start();
include('../database.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo "Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.";
    exit();
}

$query_users = "SELECT * FROM users";
$result_users = $conn->query($query_users);

if (!$result_users) {
    die("Query error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Pengguna</title>
<link rel="stylesheet" href="../../css/kelola-buku&pengguna.css">
<!-- atau bisa langsung pakai style di atas -->
 <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f5f6fa;
        color: #333;
        margin: 0;
        padding: 0;
    }

    .users-section {
        max-width: 1100px;
        margin: 60px auto;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        padding: 30px 40px;
        animation: fadeIn 0.5s ease;
    }

    .judul {
        text-align: center;
        font-size: 30px;
        font-weight: 700;
        color: #1B6DB2;
        margin-bottom: 10px;
    }

    p {
        text-align: center;
        color: #555;
        margin-bottom: 25px;
        font-weight: 500;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 10px;
        overflow: hidden;
    }

    th {
        background-color: #1B6DB2;
        color: white;
        padding: 14px;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 0.5px;
    }

    td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #e5e5e5;
        font-size: 15px;
    }

    tr:nth-child(even) {
        background-color: #f9fbff;
    }

    tr:hover {
        background-color: #eef4fc;
    }

    ul {
        text-align: left;
        margin: 0;
        padding-left: 18px;
    }

    em {
        color: #777;
    }

    .btn-block,
    .btn-unblock {
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.2s ease-in-out;
        color: white;
    }

    .btn-block {
        background-color: #e53935;
    }
    .btn-block:hover {
        background-color: #b71c1c;
    }

    .btn-unblock {
        background-color: #2e7d32;
    }
    .btn-unblock:hover {
        background-color: #1b5e20;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Responsif */
    @media (max-width: 768px) {
        .users-section {
            padding: 20px;
        }
        table, th, td {
            font-size: 13px;
        }
        th {
            padding: 10px;
        }
        td {
            padding: 8px;
        }
    }
    </style>
</head>
<body>

<section class="users-section">
    <h2 class="judul">Daftar Pengguna</h2>
    <p>Total user: <?= $result_users->num_rows; ?></p>

    <table>
        <tr>
            <th>Username</th>
            <th>IP Address</th>
            <th>Buku yang Sedang Dibaca</th>
            <th>Riwayat Pinjam</th>
            <th>Login Terakhir</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php while ($user = $result_users->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['ip_address'] ?? '-') ?></td>
                <td>
                    <?php
                    $stmt_baca = $conn->prepare("SELECT b.title FROM rak_pinjam r JOIN books b ON r.book_id = b.id WHERE r.user_id = ? AND r.status = 'dipinjam'");
                    if ($stmt_baca) {
                        $stmt_baca->bind_param('i', $user['id']);
                        $stmt_baca->execute();
                        $res_baca = $stmt_baca->get_result();
                        if ($res_baca->num_rows > 0) {
                            echo "<ul>";
                            while ($b = $res_baca->fetch_assoc()) {
                                echo "<li>📖 " . htmlspecialchars($b['title']) . "</li>";
                            }
                            echo "</ul>";
                        } else {
                            echo "<em>Tidak ada buku</em>";
                        }
                    } else {
                        echo "<em>Error query buku</em>";
                    }
                    ?>
                </td>
                <td><em>Klik untuk lihat detail</em></td>
                <td><?= !empty($user['last_login']) ? date('d M Y H:i', strtotime($user['last_login'])) : '-' ?></td>
                <td><?= ($user['is_blocked'] ?? 0) == 1 ? '<span style="color:red;">Diblokir</span>' : 'Aktif'; ?></td>
                <td>
                    <form method="POST" action="<?= ($user['is_blocked'] ?? 0) == 1 ? 'unblock-user.php' : 'block-user.php'; ?>">
                        <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                        <button type="submit" class="<?= ($user['is_blocked'] ?? 0) == 1 ? 'btn-unblock' : 'btn-block'; ?>">
                            <?= ($user['is_blocked'] ?? 0) == 1 ? 'Buka Blokir' : 'Blokir'; ?>
                        </button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</section>

</body>
</html>
