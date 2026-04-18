<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php?pesan=belum_login");
    exit;
}

include 'koneksi.php';

$query = $db->query("SELECT id, name, email, bio FROM users ORDER BY id ASC");
$users = $query->fetchAll(PDO::FETCH_ASSOC);

$currentUserId = $_SESSION['user']['id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar User — Authorization</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="profile.php" class="brand"><span>🌿</span> Authorization</a>
    <div class="nav-links">
        <a href="profile.php">Profil</a>
        <a href="daftar_user.php" class="active">Daftar User</a>
        <a href="edit_profil.php">Edit Profil</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="page-wrapper wide">
    <div class="table-card">
        <div class="table-header">
            <h2>👥 Daftar Seluruh User</h2>
            <p>Total <?= count($users) ?> pengguna terdaftar.</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th> Lengkap</th>
                    <th>Email</th>
                    <th>Biografi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($u['name']) ?>
                        <?php if ($u['id'] == $currentUserId): ?>
                            <span style="
                                background:var(--green-100);
                                color:var(--green-700);
                                font-size:.72rem;
                                font-weight:700;
                                padding:.2rem .6rem;
                                border-radius:999px;
                                margin-left:.4rem;
                            ">Kamu</span>
                        <?php endif; ?>
                    </td>
                    <td style="color:var(--text-muted)"><?= htmlspecialchars($u['email']) ?></td>
                    <td style="color:var(--text-muted);font-size:.88rem;max-width:260px">
                        <?= !empty($u['bio'])
                            ? htmlspecialchars(mb_strimwidth($u['bio'], 0, 80, '…'))
                            : '<em>—</em>' ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>