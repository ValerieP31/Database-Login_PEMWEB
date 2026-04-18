<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php?pesan=belum_login");
    exit;
}

include 'koneksi.php';

$user    = $_SESSION['user'];
$error   = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $bio      = trim($_POST['bio']);
    $password = $_POST['password'];
    $id       = $user['id'];

    if (empty($name) || empty($email)) {
        $error = "Nama dan email wajib diisi.";
    } else {
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE users
                    SET name='$name', email='$email', bio='$bio', password='$hashed'
                    WHERE id=$id";
        } else {
            $sql = "UPDATE users
                    SET name='$name', email='$email', bio='$bio'
                    WHERE id=$id";
        }

        $db->exec($sql);

        $query       = $db->query("SELECT * FROM users WHERE id = $id");
        $updatedUser = $query->fetch(PDO::FETCH_ASSOC);

        $_SESSION['user'] = $updatedUser;
        $user             = $updatedUser;

        $success = "Profil berhasil diperbarui!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil — Authorization</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="profile.php" class="brand"><span>🌿</span> Authorization</a>
    <div class="nav-links">
        <a href="profile.php">Profil</a>
        <a href="daftar_user.php">Daftar User</a>
        <a href="edit_profil.php" class="active">Edit Profil</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="page-wrapper">
    <div class="card">
        <h1 class="card-title">Edit Profil</h1>
        <p class="card-subtitle">Perbarui informasi akunmu di bawah ini.</p>

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="edit_profil.php">
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name"
                       value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>

            <div class="form-group">
                <label for="password">
                    Password Baru
                    <span style="font-weight:400;color:var(--text-muted)">(kosongkan jika tidak ingin mengubah)</span>
                </label>
                <input type="password" id="password" name="password"
                       placeholder="Isi jika ingin mengganti password">
            </div>

            <div class="form-group">
                <label for="bio">Biografi</label>
                <textarea id="bio" name="bio"
                          placeholder="Ceritakan tentang dirimu..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>

</body>
</html>
