<?php
require_once "../config/koneksi.php";

$error = "";
$nama = "";
$username = "";

if (isset($_POST['daftar'])) {
    $nama       = trim($_POST['nama']);
    $username   = trim($_POST['username']);
    $password   = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($nama === "" || $username === "" || $password === "") {
        $error = "Semua kolom wajib diisi.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak sama.";
    } else {
        // Cek apakah username sudah dipakai
        $cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $error = "Username sudah dipakai, pilih yang lain.";
        } else {
            // Simpan dengan password yang di-hash
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $simpan = mysqli_prepare($koneksi, "INSERT INTO users (username, password, nama) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($simpan, "sss", $username, $hash, $nama);
            mysqli_stmt_execute($simpan);

            header("Location: login.php?daftar=berhasil");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - RideLog</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="auth-box">
        <h1>Daftar RideLog</h1>
        <p>Buat akun untuk mulai mencatat pendapatanmu.</p>

        <?php if ($error !== ""): ?>
            <div class="pesan error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label for="nama">Nama lengkap</label>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nama) ?>">

            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>">

            <label for="password">Password</label>
            <input type="password" id="password" name="password">

            <label for="konfirmasi">Konfirmasi password</label>
            <input type="password" id="konfirmasi" name="konfirmasi">

            <button type="submit" name="daftar">Daftar</button>
        </form>

        <p style="margin-top:16px">Sudah punya akun? <a href="login.php">Masuk</a></p>
    </div>
</body>
</html>