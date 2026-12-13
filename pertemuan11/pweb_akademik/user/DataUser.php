<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

// LATIHAN 2: ambil kata kunci dari kotak pencarian
$keyword = trim($_GET['cari'] ?? '');

if ($keyword !== '') {
    $like = "%" . $keyword . "%";
    $stmt = mysqli_prepare($conn,
        "SELECT * FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY id DESC");
    if (!$stmt) {
        die("Query gagal: " . mysqli_error($conn));
    }
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
    if (!$result) {
        die("Query gagal: " . mysqli_error($conn));
    }
}

$users = mysqli_fetch_all($result, MYSQLI_ASSOC);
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
    <a href="../auth/register.php">+ Tambah User</a>
    <a href="../auth/logout.php">Logout</a>
  </div>
</nav>

<div class="container">
  <div class="table-wrapper">
    <h2 style="margin-bottom:20px;color:#1F4E79">Daftar Pengguna Terdaftar</h2>

    <!-- LATIHAN 2: kotak pencarian -->
    <form method="GET" action="dataUser.php" class="search-form">
      <input type="text" name="cari" placeholder="Cari nama atau email..."
             value="<?= htmlspecialchars($keyword) ?>">
      <button type="submit" class="btn btn-primary">Cari</button>
      <?php if ($keyword !== ''): ?>
        <a href="dataUser.php" class="btn btn-danger">Reset</a>
      <?php endif; ?>
    </form>

    <?php if (empty($users)): ?>
      <p style="text-align:center;color:#888">
        <?php if ($keyword !== ''): ?>
          Tidak ada pengguna dengan nama/email "<?= htmlspecialchars($keyword) ?>".
        <?php else: ?>
          Belum ada data pengguna.
        <?php endif; ?>
      </p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>No</th><th>Nama</th><th>Email</th><th>Alamat</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; foreach ($users as $user): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($user['name']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['address']) ?></td>
            <td>
              <a href="detail.php?id=<?= $user['id'] ?>" class="btn btn-primary"
                 style="font-size:12px;padding:5px 10px">Detail</a>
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