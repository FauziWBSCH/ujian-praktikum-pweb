<?php
require_once "../config/cek_login.php";
$judul = "Tambah Aplikasi";
$error = "";
$nama  = "";

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama_aplikasi']);

    if ($nama === "") {
        $error = "Nama aplikasi wajib diisi.";
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO aplikasi (nama_aplikasi) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $nama);
        mysqli_stmt_execute($stmt);

        $_SESSION['pesan'] = "Aplikasi berhasil ditambahkan.";
        $_SESSION['tipe']  = "sukses";
        header("Location: index.php");
        exit;
    }
}

include "../config/header.php";
?>
<div class="kepala"><h1>Tambah Aplikasi</h1></div>

<div class="kartu">
    <?php if ($error !== ""): ?>
        <div class="pesan error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="nama_aplikasi">Nama aplikasi</label>
        <input type="text" id="nama_aplikasi" name="nama_aplikasi" value="<?= htmlspecialchars($nama) ?>">
        <p style="margin-top:16px">
            <button type="submit" name="simpan">Simpan</button>
            <a class="btn abu" href="index.php">Batal</a>
        </p>
    </form>
</div>
<?php include "../config/footer.php"; ?>