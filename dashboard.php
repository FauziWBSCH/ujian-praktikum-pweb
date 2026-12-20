<?php require_once "config/cek_login.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - RideLog</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-box">
        <h1>Halo, <?= htmlspecialchars($_SESSION['nama']) ?>!</h1>
        <p>Kamu berhasil login. Dashboard menyusul.</p>
        <a class="btn" href="auth/logout.php">Keluar</a>
    </div>
</body>
</html>