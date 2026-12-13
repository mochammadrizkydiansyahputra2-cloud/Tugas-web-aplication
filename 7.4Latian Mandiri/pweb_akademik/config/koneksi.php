<?php
// config/koneksi.php
$server   = "localhost";
$user     = "root";
$pass     = "";
$database = "pweb_akademik";

try {
    $conn = mysqli_connect($server, $user, $pass, $database);
    mysqli_set_charset($conn, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("<script>alert('Gagal tersambung dengan database.')</script>");
}
