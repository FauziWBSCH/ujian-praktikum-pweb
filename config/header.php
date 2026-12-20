<?php require_once __DIR__ . "/cek_login.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judul ?? "RideLog") ?> - RideLog</title>
    <link rel="stylesheet" href="/ridelog/assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="wrap">
        <span class="brand">RideLog</span>
        <nav>
            <a href="/ridelog/dashboard.php">Dashboard</a>
            <a href="/ridelog/pendapatan/index.php">Pendapatan</a>
            <a href="/ridelog/aplikasi/index.php">Aplikasi</a>
        </nav>
        <span class="user">Halo, <?= htmlspecialchars($_SESSION['nama']) ?> |
            <a href="/ridelog/auth/logout.php">Keluar</a></span>
    </div>
</header>
<main class="wrap">
<?php if (isset($_SESSION['pesan'])): ?>
    <div class="pesan <?= $_SESSION['tipe'] ?>"><?= htmlspecialchars($_SESSION['pesan']) ?></div>
    <?php unset($_SESSION['pesan'], $_SESSION['tipe']); ?>
<?php endif; ?>