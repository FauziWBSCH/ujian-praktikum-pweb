<?php
require_once "../config/cek_login.php";

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: index.php");
    exit;
}

$id      = (int) $_POST['id'];
$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($koneksi, "DELETE FROM pendapatan WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);

$_SESSION['pesan'] = "Data pendapatan berhasil dihapus.";
$_SESSION['tipe']  = "sukses";
header("Location: index.php");
exit;