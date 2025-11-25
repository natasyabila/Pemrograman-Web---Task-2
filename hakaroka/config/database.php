<?php
$host = "localhost";
$user = "root";
$pass = ""; // Default Laragon biasanya kosong
$db   = "hakaroka_laundry";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>