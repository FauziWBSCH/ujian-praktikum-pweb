<?php
require_once "../config/cek_login.php";

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = (int) $_POST['id'];

// Cek dulu: aplikasi yang masih dipakai di data pendapatan tidak boleh dihapus
$cek = mysqli_prepare($koneksi, "SELECT COUNT(*) FROM pendapatan WHERE aplikasi_id = ?");
mysqli_stmt_bind_param($cek, "i", $id);
mysqli_stmt_execute($cek);
mysqli_stmt_bind_result($cek, $jumlah);
mysqli_stmt_fetch($cek);
mysqli_stmt_close($cek);

if ($jumlah > 0) {
    $_SESSION['pesan'] = "Aplikasi tidak bisa dihapus karena masih dipakai di $jumlah catatan pendapatan.";
    $_SESSION['tipe']  = "error";
} else {
    $del = mysqli_prepare($koneksi, "DELETE FROM aplikasi WHERE id = ?");
    mysqli_stmt_bind_param($del, "i", $id);
    mysqli_stmt_execute($del);

    $_SESSION['pesan'] = "Aplikasi berhasil dihapus.";
    $_SESSION['tipe']  = "sukses";
}

header("Location: index.php");
exit;