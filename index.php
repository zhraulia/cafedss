<?php
session_start();

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// Redirect ke landing kalau akses langsung
if (!isset($_POST['email']) && !isset($_SESSION['user_id']) && !isset($_GET['logout']) && !isset($_GET['login'])) {
    header("Location: landing.php");
    exit;
}

// Kalau sudah login, langsung redirect
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit;
}


// Proses login
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once 'config/database.php';
    
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role     = $_POST['role']; // 'mahasiswa' atau 'admin'
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = ?");
    $stmt->execute([$email, $role]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];
        
        if ($user['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: user/dashboard.php");
        }
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CafeDSS</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<div class="login-wrapper">
    <div class="login-box">

        <!-- Header -->
        <div class="login-header">
            <div class="logo">☀️</div>
            <h2>Selamat Datang di CafeDSS</h2>
            <p>Masuk untuk menyimpan hasil analisis kamu.</p>
        </div>

        <!-- Tab Mahasiswa / Admin -->
        <div class="tab-group">
            <button class="tab-btn active" onclick="switchTab('mahasiswa')" id="tab-mahasiswa">
                👤 Mahasiswa
            </button>
            <button class="tab-btn" onclick="switchTab('admin')" id="tab-admin">
                ⚙️ Admin
            </button>
        </div>

        <!-- Form Login -->
        <?php if ($error): ?>
            <div class="alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="role" id="role-input" value="mahasiswa">

            <div class="form-group">
                <label>Email</label>
                <div class="input-wrapper">
                    <span class="input-icon">✉️</span>
                    <input type="email" name="email" id="email-input" 
                           placeholder="mahasiswa@unand.ac.id" required>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn-login">→ Login</button>
        </form>

        <div class="divider">atau</div>

        <a href="user/dashboard.php?tamu=1" class="btn-tamu">👤 Lanjut sebagai Tamu</a>

        <p class="register-link">
            Belum punya akun? <a href="register.php">Daftar</a>
        </p>

    </div>
</div>

<script>
function switchTab(role) {
    // Update active tab
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById('tab-' + role).classList.add('active');
    
    // Update hidden input
    document.getElementById('role-input').value = role;
    
    // Update placeholder email
    if (role == 'admin') {
        document.getElementById('email-input').placeholder = 'admin@cafedss.com';
    } else {
        document.getElementById('email-input').placeholder = 'mahasiswa@unand.ac.id';
    }
}
</script>

</body>
</html>