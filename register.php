<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: profile.php");
    exit;
}

include 'koneksi.php';

$error   = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $bio      = trim($_POST['bio']);

    if (empty($name) || empty($email) || empty($password)) {
        $error = "Nama, email, dan password wajib diisi.";
    } else {
        $cek = $db->query("SELECT id FROM users WHERE email = '$email'");
        if ($cek->fetch()) {
            $error = "Email sudah digunakan. Silakan gunakan email lain.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (name, email, password, bio)
                    VALUES ('$name', '$email', '$hashed', '$bio')";
            $db->exec($sql);

            $success = "Registrasi berhasil! Silakan login.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Authorization</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<nav>
    <a href="register.php" class="brand"><span>🌿</span> Authorization</a>
    <div class="nav-links">
        <a href="login.php">Login</a>
        <a href="register.php" class="active">Register</a>
    </div>
</nav>

<div class="page-wrapper">
    <div class="card">
        <h1 class="card-title">Buat Akun Baru</h1>
        <p class="card-subtitle">Daftarkan dirimu untuk mulai menggunakan aplikasi.</p>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name"
                       placeholder="Contoh: Valerie Putri" required
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       placeholder="nama@gmail.com" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Min. 6 karakter" required>
            </div>

            <div class="form-group">
                <label for="bio">Biografi <span style="font-weight:400;color:var(--text-muted)">(opsional)</span></label>
                <textarea id="bio" name="bio"
                          placeholder="Ceritakan sedikit tentang dirimu..."><?= htmlspecialchars($_POST['bio'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
        </form>

        <p class="auth-link">Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</div>

</body>
</html>
