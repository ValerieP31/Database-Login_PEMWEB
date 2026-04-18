<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php?pesan=belum_login");
    exit;
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil — Authorization</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="profile.php" class="brand"><span>🌿</span> Authorization</a>
    <div class="nav-links">
        <a href="profile.php" class="active">Profil</a>
        <a href="daftar_user.php">Daftar User</a>
        <a href="edit_profil.php">Edit Profil</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="page-wrapper">
    <div class="card">
        <div class="profile-name"><?= htmlspecialchars($user['name']) ?></div>
        <div class="profile-email">📧 <?= htmlspecialchars($user['email']) ?></div>

        <div class="profile-bio-label">Biografi</div>
        <div class="profile-bio">
            <?= !empty($user['bio'])
                ? htmlspecialchars($user['bio'])
                : '<span style="color:var(--text-muted);font-style:italic">Belum ada biografi.</span>' ?>
    </div>
</div>

</body>
</html>