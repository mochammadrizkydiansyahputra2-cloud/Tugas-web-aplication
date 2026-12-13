<?php
// users/dataUser.php - Daftar user + pencarian
session_start();
require_once '../config/koneksi.php';
require_once '../config/helpers.php';
require_login();

// ===== LATIHAN 2: FITUR PENCARIAN =====
$q = trim($_GET['q'] ?? '');
$users = [];

if ($q !== '') {
    $sql  = "SELECT * FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);
    $like = '%' . $q . '%';
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $stmt   = null;
    $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
}

while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}
if ($stmt) {
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Users - PWeb Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="brand">PWeb Akademik</a>
    <div>
        <a href="index.php">Dashboard</a>
        <a href="../auth/register.php">+ Tambah User</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <?php tampilkan_flash(); ?>

    <div class="table-wrapper">
        <h2 style="margin-bottom:20px;color:#1F4E79">Daftar Pengguna Terdaftar</h2>

        <!-- Form pencarian -->
        <form method="GET" action="dataUser.php" class="search-box">
            <input type="text" name="q" value="<?= e($q) ?>"
                   placeholder="Cari berdasarkan nama atau email...">
            <button type="submit" class="btn btn-primary btn-auto">Cari</button>
            <?php if ($q !== ''): ?>
                <a href="dataUser.php" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </form>

        <?php if ($q !== ''): ?>
            <p class="search-info">
                Hasil pencarian untuk "<strong><?= e($q) ?></strong>":
                <?= count($users) ?> data ditemukan.
            </p>
        <?php endif; ?>

        <?php if (empty($users)): ?>
            <p class="empty-text">
                <?= $q !== ''
                    ? 'Tidak ada pengguna yang cocok dengan pencarian "' . e($q) . '".'
                    : 'Belum ada data pengguna.' ?>
            </p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($users as $user): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($user['name']) ?></td>
                            <td><?= e($user['email']) ?></td>
                            <td><?= e($user['address']) ?></td>
                            <td>
                                <a href="detail.php?id=<?= (int)$user['id'] ?>"
                                   class="btn btn-primary"
                                   style="font-size:12px;padding:5px 10px;width:auto">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
