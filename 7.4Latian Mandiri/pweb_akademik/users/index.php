<?php
// users/index.php - Dashboard
session_start();
require_once '../config/koneksi.php';
require_once '../config/helpers.php';
require_login();

$user_name  = $_SESSION['user_name'] ?? 'Pengguna';
$user_email = $_SESSION['user_email'] ?? '-';

// ===== LATIHAN 3: TOTAL USER (COUNT) =====
$resTotal = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$total    = (int) mysqli_fetch_assoc($resTotal)['total'];

// ===== LATIHAN 3: 3 USER TERAKHIR =====
$resLast   = mysqli_query($conn, "SELECT id, name, email, created_at FROM users ORDER BY id DESC LIMIT 3");
$userTerakhir = [];
while ($row = mysqli_fetch_assoc($resLast)) {
    $userTerakhir[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PWeb Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="brand">PWeb Akademik</a>
    <div>
        <span style="color:#cce0f5;font-size:14px">Halo, <?= e($user_name) ?></span>
        <a href="dataUser.php">Data Users</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <?php tampilkan_flash(); ?>

    <div class="table-wrapper">
        <h2 style="color:#1F4E79;margin-bottom:15px">Selamat Datang, <?= e($user_name) ?>!</h2>
        <p>Anda telah berhasil login sebagai: <strong><?= e($user_email) ?></strong></p>
        <br>
        <a href="dataUser.php" class="btn btn-primary btn-auto">Lihat Data Users</a>
    </div>

    <div class="stat-card">
        <div class="stat-label">Total Pengguna Terdaftar</div>
        <div class="stat-number"><?= $total ?></div>
    </div>

    <div class="table-wrapper">
        <h2 style="margin-bottom:20px;color:#1F4E79">3 Pengguna Terakhir yang Mendaftar</h2>

        <?php if (empty($userTerakhir)): ?>
            <p class="empty-text">Belum ada data pengguna.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Waktu Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($userTerakhir as $u): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($u['name']) ?></td>
                            <td><?= e($u['email']) ?></td>
                            <td><?= e($u['created_at']) ?></td>
                            <td>
                                <a href="detail.php?id=<?= (int)$u['id'] ?>"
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
