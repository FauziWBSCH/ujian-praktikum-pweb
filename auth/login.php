<?php
require_once "../config/koneksi.php";

// Kalau sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard.php");
    exit;
}

$error = "";

if (isset($_POST['masuk'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($koneksi, "SELECT id, password, nama FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $user  = mysqli_fetch_assoc($hasil);

    // Cocokkan password yang diketik dengan hash di database
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama']    = $user['nama'];
        header("Location: ../dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - RideLog</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="auth-box">
        <h1>Masuk RideLog</h1>
        <p>Catat pendapatan ojolmu, lihat untung bersihnya.</p>

        <?php if (isset($_GET['daftar']) && $_GET['daftar'] === "berhasil"): ?>
            <div class="pesan sukses">Pendaftaran berhasil, silakan masuk.</div>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="pesan error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username">

            <label for="password">Password</label>
            <input type="password" id="password" name="password">

            <button type="submit" name="masuk">Masuk</button>
        </form>

        <p style="margin-top:16px">Belum punya akun? <a href="register.php">Daftar</a></p>
    </div>
</body>
</html>