<?php
require_once "config/cek_login.php";
$judul = "Dashboard";
include "config/header.php";
?>
<div class="kepala"><h1>Dashboard</h1></div>
<div class="kartu">Halo, <?= htmlspecialchars($_SESSION['nama']) ?>! Ringkasan pendapatan menyusul.</div>
<?php include "config/footer.php"; ?>