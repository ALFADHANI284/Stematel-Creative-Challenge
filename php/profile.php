<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$photoPath = isset($user['profile_photo']) && $user['profile_photo'] ? '../php/' . $user['profile_photo'] : '../image/default-profile.png';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Pengaturan Profil</title>
    <link rel="stylesheet" href="../css/profile.css" />
    <style>
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 999; }
        .modal-content { background: white; padding: 30px; border-radius: 12px; max-width: 400px; width: 90%; }
        .modal-close { float: right; font-size: 20px; cursor: pointer; }
        .profile-header { display: flex; align-items: center; gap: 20px; margin-bottom: 30px; }
        .profile-photo { width: 100px; height: 100px; border-radius: 50%; background-size: cover; background-position: center; border: 3px solid #007bff; }
        .btn-upload { color: #007bff; border: 1px solid #007bff; padding: 6px 10px; border-radius: 6px; cursor: pointer; }
        .profile-section { margin-bottom: 20px; }
        .profile-section label { font-weight: bold; color: #444; }
        .profile-section .value { margin-top: 4px; font-weight: 600; font-size: 15px; }
        .btn-logout { margin-top: 30px; background: #dc3545; color: white; border: none; padding: 10px 15px; border-radius: 6px; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h1>Pengaturan Profil</h1>

    <div class="profile-header">
        <div class="profile-photo" style="background-image: url('<?php echo $photoPath; ?>');"></div>
        <div>
            <form id="uploadPhotoForm" action="upload_photo.php" method="POST" enctype="multipart/form-data" style="display:none;">
                <input type="file" name="profile_photo" accept=".jpg,.jpeg,.png" />
                <button type="submit" class="btn">Upload Foto</button>
            </form>
            <span class="btn-upload" onclick="togglePhotoForm()">Ubah Foto Profil</span>
        </div>
    </div>

    <div class="profile-section">
        <label>Nama Lengkap</label>
        <div class="value">
            <?php echo isset($user['fullname']) ? htmlspecialchars($user['fullname']) : '-'; ?>
            <a href="#" onclick="openEditModal('fullname', '<?php echo htmlspecialchars($user['fullname'] ?? ''); ?>')">✏️</a>
        </div>
    </div>

    <div class="profile-section">
        <label>Email</label>
        <div class="value"><?php echo htmlspecialchars($user['email']); ?></div>
    </div>

    <div class="profile-section">
        <label>Kata Sandi</label>
        <div class="value"><a href="#" onclick="openPasswordModal()">Atur Kata Sandi</a></div>
    </div>

    <div class="profile-section">
        <label>No. Telepon</label>
        <div class="value">
            <?php echo isset($user['phone']) ? htmlspecialchars($user['phone']) : '<a href="#" onclick="openEditModal(\'phone\', \'\')">Masukkan Nomor Telepon</a>'; ?>
            <?php if (!empty($user['phone'])): ?>
                <a href="#" onclick="openEditModal('phone', '<?php echo htmlspecialchars($user['phone']); ?>')">✏️</a>
            <?php endif; ?>
        </div>
    </div>

    <a href="logout.php" class="btn-logout">Logout</a>
</div>

<!-- Modal Edit -->
<div id="editFieldModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeEditModal()">&times;</span>
        <h2 id="editFieldTitle">Edit</h2>
        <form method="POST" action="update_field.php">
            <input type="hidden" name="field" id="fieldName" />
            <div class="form-group">
                <input type="text" name="value" id="fieldValue" required />
            </div>
            <button type="submit" class="btn">Simpan</button>
        </form>
    </div>
</div>

<!-- Modal Password -->
<div id="passwordModal" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closePasswordModal()">&times;</span>
        <h2>Ubah Kata Sandi</h2>
        <form method="POST" action="update-password.php">
            <div class="form-group">
                <input type="password" name="old_password" placeholder="Kata Sandi Lama" required />
            </div>
            <div class="form-group">
                <input type="password" name="new_password" placeholder="Kata Sandi Baru" required />
            </div>
            <div class="form-group">
                <input type="password" name="confirm_password" placeholder="Konfirmasi Kata Sandi Baru" required />
            </div>
            <button type="submit" class="btn">Simpan</button>
        </form>
    </div>
</div>

<script>
    function togglePhotoForm() {
        const form = document.getElementById('uploadPhotoForm');
        form.style.display = form.style.display === 'block' ? 'none' : 'block';
    }

    function openEditModal(field, value) {
        document.getElementById('fieldName').value = field;
        document.getElementById('fieldValue').value = value;
        document.getElementById('editFieldTitle').textContent = field === 'fullname' ? 'Ubah Nama Lengkap' : 'Ubah Nomor Telepon';
        document.getElementById('editFieldModal').style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('editFieldModal').style.display = 'none';
    }

    function openPasswordModal() {
        document.getElementById('passwordModal').style.display = 'flex';
    }

    function closePasswordModal() {
        document.getElementById('passwordModal').style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    };
</script>
</body>
</html>
