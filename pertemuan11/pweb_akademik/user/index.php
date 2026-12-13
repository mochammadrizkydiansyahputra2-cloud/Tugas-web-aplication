<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$user_name  = $_SESSION['user_name'] ?? 'Pengguna';
$user_email = $_SESSION['user_email'] ?? '-';

// LATIHAN 3: hitung total user
$hasil = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
if (!$hasil) {
    die("Query gagal: " . mysqli_error($conn));
}
$total_user = mysqli_fetch_assoc($hasil)['total'];

// LATIHAN 3: ambil 3 user terakhir yang mendaftar
$hasil2 = mysqli_query($conn, "SELECT name, email FROM users ORDER BY id DESC LIMIT 3");
if (!$hasil2) {
    die("Query gagal: " . mysqli_error($conn));
}
$user_terbaru = mysqli_fetch_all($hasil2, MYSQLI_ASSOC);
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
    <span style="color:#cce0f5;font-size:14px">Halo, <?= htmlspecialchars($user_name) ?></span>
    <a href="dataUser.php">Data Users</a>
    <a href="../auth/logout.php">Logout</a>
  </div>
</nav>

<div class="container">
  <div class="table-wrapper">
    <h2 style="color:#1F4E79;margin-bottom:15px">Selamat Datang, <?= htmlspecialchars($user_name) ?>!</h2>
    <p>Anda telah berhasil login sebagai: <strong><?= htmlspecialchars($user_email) ?></strong></p>

    <!-- LATIHAN 3: total pengguna -->
    <div class="stat-box">
      <div>Total Pengguna Terdaftar</div>
      <div class="angka"><?= $total_user ?></div>
    </div>

    <!-- LATIHAN 3: 3 pengguna terakhir -->
    <h3 style="color:#1F4E79;margin:15px 0 10px">3 Pengguna Terakhir Mendaftar</h3>
    <table>
      <thead>
        <tr><th>Nama</th><th>Email</th></tr>
      </thead>
      <tbody>
        <?php foreach ($user_terbaru as $u): ?>
        <tr>
          <td><?= htmlspecialchars($u['name']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <br>
    <a href="dataUser.php" class="btn btn-primary" style="display:inline-block;width:auto">Lihat Data Users</a>
  </div>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>