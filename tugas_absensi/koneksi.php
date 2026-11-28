<?php
// Setelan bawaan XAMPP: user root, tanpa password.
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_toko";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
