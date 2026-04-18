<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: profile.php");
    exit;
}

include 'koneksi.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $sql   = "SELECT * FROM users WHERE email = '$email'";
    $query = $db->query($sql);
    $user  = $query->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header("Location: profile.php");
        exit;
    } else {
        $error = "Email atau password salah. Silakan coba lagi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Authorization</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="login.php" class="brand"><span>🌿</span> Authorization</a>
    <div class="nav-links">
        <a href="login.php" class="active">Login</a>
        <a href="register.php">Register</a>
    </div>
</nav>

<div class="page-wrapper">
    <div class="card">
        <h1 class="card-title">Selamat Datang!</h1>
        <p class="card-subtitle">Masuk ke akunmu untuk melanjutkan.</p>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'belum_login'): ?>
            <div class="alert alert-error">⚠️ Anda harus login untuk mengakses halaman tersebut.</div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       placeholder="email@contoh.com" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>

        <p class="auth-link">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</div>

</body>
</html>
