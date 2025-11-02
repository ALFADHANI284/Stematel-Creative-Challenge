<?php 
session_start();
include('../database.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo "Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.";
    exit();
}

$query_users = "SELECT * FROM users";
$result_users = $conn->query($query_users);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pengguna</title>
    <link rel="stylesheet" href="../../css/kelola-buku&pengguna.css">
</head>
<body>
<section class="users-section">
    <h2 class="judul">Daftar Pengguna</h2>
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
                <td><?= ($user['ip_address'] ?? '-') === '::1' ? '127.0.0.1' : htmlspecialchars($user['ip_address'] ?? '-') ?></td>
                <td>
                    <?php
                    $stmt = $conn->prepare("SELECT b.title FROM rak_pinjam r JOIN books b ON r.book_id = b.id WHERE r.user_id = ? AND r.status = 'dipinjam'");
                    $stmt->bind_param('i', $user['id']);
                    $stmt->execute();
                    $result_baca = $stmt->get_result();
                    if ($result_baca->num_rows > 0):
                        echo "<ul style='padding-left:15px;'>";
                        while ($baca = $result_baca->fetch_assoc()) {
                            echo "<li>📖 " . htmlspecialchars($baca['title']) . "</li>";
                        }
                        echo "</ul>";
                    else:
                        echo "<em>Tidak ada buku yang dibaca</em>";
                    endif;
                    ?>
                </td>
                <td>
                    <button class="btn-detail" onclick="openModal(<?= $user['id'] ?>)">Lihat</button>
                    <div id="modal-<?= $user['id'] ?>" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal(<?= $user['id'] ?>)">&times;</span>
                            <h4>Riwayat Pinjam - <?= htmlspecialchars($user['username']) ?></h4>
                            <strong>📚 Buku yang Dipinjam:</strong>
                            <ul>
                                <?php
                                $stmt1 = $conn->prepare("SELECT b.title, r.tanggal_pinjam, r.kembali_at 
                                                        FROM rak_pinjam r 
                                                        JOIN books b ON r.book_id = b.id 
                                                        WHERE r.user_id = ? 
                                                        ORDER BY r.tanggal_pinjam DESC");
                                $stmt1->bind_param('i', $user['id']);
                                $stmt1->execute();
                                $res1 = $stmt1->get_result();
                                if ($res1->num_rows > 0) {
                                    while ($row = $res1->fetch_assoc()) {
                                        echo "<li><strong>" . htmlspecialchars($row['title']) . "</strong><br>";
                                        echo "<small>Dipinjam: " . htmlspecialchars($row['tanggal_pinjam']) . "</small><br>";
                                        if (!empty($row['kembali_at'])) {
                                            echo "<small>Dikembalikan: " . htmlspecialchars($row['kembali_at']) . "</small>";
                                        } else {
                                            echo "<small><em>Belum dikembalikan</em></small>";
                                        }
                                        echo "</li><br>";
                                    }
                                } else {
                                    echo "<li><em>Tidak ada peminjaman aktif.</em></li>";
                                }
                                ?>
                            </ul>
                            <hr>
                            <strong>📦 Riwayat Pengembalian (riwayat_pinjam):</strong>
                            <ul>
                                <?php
                                $stmt2 = $conn->prepare("SELECT book_title, author, kembali_at FROM riwayat_pinjam WHERE user_id = ? ORDER BY kembali_at DESC");
                                $stmt2->bind_param('i', $user['id']);
                                $stmt2->execute();
                                $res2 = $stmt2->get_result();
                                if ($res2->num_rows > 0) {
                                    while ($r = $res2->fetch_assoc()) {
                                        echo "<li><strong>" . htmlspecialchars($r['book_title']) . "</strong> oleh " . htmlspecialchars($r['author']) . "<br>";
                                        echo "<small>Dikembalikan: " . htmlspecialchars($r['kembali_at']) . "</small></li><br>";
                                    }
                                } else {
                                    echo "<li><em>Tidak ada riwayat pengembalian.</em></li>";
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                </td>
                <td><?= !empty($user['last_login']) ? date('d M Y H:i', strtotime($user['last_login'])) : '-' ?></td>
                <td><?= ($user['is_blocked'] ?? 0) == 1 ? '<span style="color:red">Diblokir</span>' : 'Aktif'; ?></td>
                <td>
                    <?php if (($user['is_blocked'] ?? 0) == 1): ?>
                        <form method="POST" action="unblock-user.php">
                            <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                            <button type="submit" class="btn-unblock">Buka Blokir</button>
                        </form>
                    <?php else: ?>
                        <form method="POST" action="block-user.php">
                            <input type="hidden" name="user_id" value="<?= $user['id']; ?>">
                            <button type="submit" class="btn-block">Blokir</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</section>

<script>
function openModal(userId) {
    document.getElementById('modal-' + userId).style.display = 'block';
}
function closeModal(userId) {
    document.getElementById('modal-' + userId).style.display = 'none';
}
window.onclick = function(event) {
    document.querySelectorAll('.modal').forEach(modal => {
        if (event.target === modal) modal.style.display = 'none';
    });
};
</script>
</body>
</html>
