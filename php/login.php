<?php
include 'database.php';
session_start();

// Auto-login jika ada cookie
if (!isset($_SESSION['user']) && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE remember_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $_SESSION['user'] = $result->fetch_assoc();
        header("Location: ../index.php");
        exit();
    }
}

if (isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

$error = '';
$showRegister = false;

function getUserIp() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return $_SERVER['HTTP_X_FORWARDED_FOR'];
    else return $_SERVER['REMOTE_ADDR'];
}

// Proses Login
if (isset($_POST['login'])) {
    $login_input = $_POST['login_input'] ?? '';
    $password = $_POST['password'] ?? '';
    $ip_address = getUserIp();
    $remember = isset($_POST['remember']);

    if ($login_input === 'admin@gmail.com' && $password === 'admin-pagestation') {
        $_SESSION['user'] = [
            'id' => 0,
            'username' => 'Admin',
            'email' => 'admin@gmail.com',
            'role' => 'admin'
        ];
        header("Location: admin/admin.php");
        exit();
    } else {
        $stmt = $conn->prepare("SELECT id, username, email, password, is_blocked FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $login_input, $login_input);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if ((int)$user['is_blocked'] === 1) {
                $error = "Akun Anda telah diblokir.";
            } elseif (password_verify($password, $user['password'])) {
                // Simpan IP
                $stmt_ip = $conn->prepare("UPDATE users SET ip_address = ? WHERE id = ?");
                $stmt_ip->bind_param("si", $ip_address, $user['id']);
                $stmt_ip->execute();

                // Remember Me
                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), "/");
                    $stmt_token = $conn->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
                    $stmt_token->bind_param("si", $token, $user['id']);
                    $stmt_token->execute();
                }

                $_SESSION['user'] = $user;
                $stmt_last = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $stmt_last->bind_param("i", $user['id']);
                $stmt_last->execute();

                header("Location: ../index.php");
                exit();
            } else {
                $error = "Password salah.";
            }
        } else {
            $error = "Pengguna tidak ditemukan.";
        }
    }
}

// Proses Registrasi
if (isset($_POST['register'])) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $ip_address = getUserIp();

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "Username sudah digunakan.";
        $showRegister = true;
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $hashed_password, $ip_address);
        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Registrasi gagal.";
            $showRegister = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login & Register</title>
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<div class="container<?= $showRegister ? ' active' : '' ?>" id="container">

    <!-- FORM REGISTRASI -->
    <div class="form-container sign-up">
        <?php if (isset($_GET['blocked']) && $_GET['blocked'] == 1): ?>
            <div class="error" style="color:red; text-align:center; margin-bottom:10px;">
                Akun Anda telah diblokir oleh admin.
            </div>
        <?php endif; ?>
        <form method="POST">
            <h1>Buat akun</h1>
            <input type="text" name="name" placeholder="Name" required value="<?= $_POST['name'] ?? '' ?>">
            <input type="email" name="email" placeholder="Email" required value="<?= $_POST['email'] ?? '' ?>">
            <div class="password-container">
                <input type="password" id="register-password" name="password" placeholder="Password" required>
                <i class="fa-solid fa-eye eye-icon" onclick="togglePassword('register-password', this)"></i>
            </div>
            <button type="submit" name="register">Sign Up</button>
            <?php if (!empty($error) && isset($_POST['register'])): ?>
                <p class="error"><?= $error ?></p>
            <?php endif; ?>
        </form>
    </div>

    <!-- FORM LOGIN -->
    <div class="form-container sign-in">
        <form method="POST">
            <h1>Masuk Akun</h1>
            <input type="text" name="login_input" placeholder="Email atau Username" required>
            <div class="password-container">
                <input type="password" id="login-password" name="password" placeholder="Password" required>
                <i class="fa-solid fa-eye eye-icon" onclick="togglePassword('login-password', this)"></i>
            </div>
<div class="remember-me-group">
    <input type="checkbox" id="remember" name="remember">
    <div class="teks"> <label for="remember">Remember</label>
</div>
</div>
           
            <a href="#">Lupa password?</a>
            <button type="submit" name="login">Masuk</button>
            <?php if (!empty($error) && isset($_POST['login'])): ?>
                <p class="error"><?= $error ?></p>
            <?php endif; ?>
        </form>
    </div>

    <!-- TOGGLE PANEL -->
    <div class="toggle-container">
        <div class="toggle">
            <div class="toggle-panel toggle-left">
                <h1>Selamat datang</h1>
                <p>Silahkan isi form pendaftaran</p>
                <button class="hidden" id="login">Masuk</button>
            </div>
            <div class="toggle-panel toggle-right">
                <h1>Hai bro</h1>
                <p>Belum punya akun?</p>
                <button class="hidden" id="register">Daftar</button>
            </div>
        </div>
    </div>
</div>

<script src="../js/login.js"></script>
<script>
function togglePassword(id, icon) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
    icon.classList.toggle('fa-eye');
    icon.classList.toggle('fa-eye-slash');
}
</script>
</body>
</html>
