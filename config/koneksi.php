<?php
date_default_timezone_set("Asia/Jakarta");
// Mulai session sekali saja (dipakai untuk menyimpan status login)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_ridelog";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Format angka menjadi rupiah, contoh: 215000 -> Rp 215.000
function rp($angka) {
    return "Rp " . number_format($angka, 0, ",", ".");
}