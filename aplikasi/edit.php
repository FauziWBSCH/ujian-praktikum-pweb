<?php
require_once "../config/cek_login.php";
$judul = "Edit Aplikasi";
$error = "";

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

// Ambil data lama
$stmt = mysqli_prepare($koneksi, "SELECT * FROM aplikasi WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    $_SESSION['pesan'] = "Data aplikasi tidak ditemukan.";
    $_SESSION['tipe']  = "error";
    header("Location: index.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama_aplikasi']);

    if ($nama === "") {
        $error = "Nama aplikasi wajib diisi.";
    } else {
        $upd = mysqli_prepare($koneksi, "UPDATE aplikasi SET nama_aplikasi = ? WHERE id = ?");
        mysqli_stmt_bind_param($upd, "si", $nama, $id);
        mysqli_stmt_execute($upd);

        $_SESSION['pesan'] = "Aplikasi berhasil diperbarui.";
        $_SESSION['tipe']  = "sukses";
        header("Location: index.php");
        exit;
    }
    $data['nama_aplikasi'] = $nama;
}

include "../config/header.php";
?>
<div class="kepala"><h1>Edit Aplikasi</h1></div>

<div class="kartu">
    <?php if ($error !== ""): ?>
        <div class="pesan error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        <label for="nama_aplikasi">Nama aplikasi</label>
        <input type="text" id="nama_aplikasi" name="nama_aplikasi" value="<?= htmlspecialchars($data['nama_aplikasi']) ?>">
        <p style="margin-top:16px">
            <button type="submit" name="simpan">Simpan Perubahan</button>
            <a class="btn abu" href="index.php">Batal</a>
        </p>
    </form>
</div>
<?php include "../config/footer.php"; ?>