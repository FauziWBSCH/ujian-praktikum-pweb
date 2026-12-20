<?php
require_once "../config/cek_login.php";
$judul   = "Edit Pendapatan";
$user_id = $_SESSION['user_id'];
$error   = "";
$id      = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$apps = mysqli_fetch_all(
    mysqli_query($koneksi, "SELECT * FROM aplikasi ORDER BY nama_aplikasi"),
    MYSQLI_ASSOC
);

// Ambil data lama, HANYA kalau milik user yang sedang login
$stmt = mysqli_prepare($koneksi, "SELECT * FROM pendapatan WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    $_SESSION['pesan'] = "Data tidak ditemukan.";
    $_SESSION['tipe']  = "error";
    header("Location: index.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $data = [
        'id'               => $id,
        'tanggal'          => $_POST['tanggal'],
        'aplikasi_id'      => (int) $_POST['aplikasi_id'],
        'jumlah_order'     => $_POST['jumlah_order'],
        'pendapatan_kotor' => $_POST['pendapatan_kotor'],
        'biaya_bbm'        => $_POST['biaya_bbm'] === "" ? 0 : $_POST['biaya_bbm'],
        'biaya_lain'       => $_POST['biaya_lain'] === "" ? 0 : $_POST['biaya_lain'],
        'catatan'          => trim($_POST['catatan'])
    ];

    if ($data['tanggal'] === "" || $data['aplikasi_id'] <= 0
        || $data['jumlah_order'] === "" || $data['pendapatan_kotor'] === "") {
        $error = "Tanggal, aplikasi, jumlah order, dan pendapatan kotor wajib diisi.";
    } elseif ($data['jumlah_order'] < 0 || $data['pendapatan_kotor'] < 0
        || $data['biaya_bbm'] < 0 || $data['biaya_lain'] < 0) {
        $error = "Angka tidak boleh negatif.";
    } else {
        $upd = mysqli_prepare($koneksi,
            "UPDATE pendapatan
             SET tanggal = ?, aplikasi_id = ?, jumlah_order = ?, pendapatan_kotor = ?,
                 biaya_bbm = ?, biaya_lain = ?, catatan = ?
             WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($upd, "siiiiisii",
            $data['tanggal'], $data['aplikasi_id'], $data['jumlah_order'],
            $data['pendapatan_kotor'], $data['biaya_bbm'], $data['biaya_lain'],
            $data['catatan'], $id, $user_id);
        mysqli_stmt_execute($upd);

        $_SESSION['pesan'] = "Data pendapatan berhasil diperbarui.";
        $_SESSION['tipe']  = "sukses";
        header("Location: index.php");
        exit;
    }
}

include "../config/header.php";
?>
<div class="kepala"><h1>Edit Pendapatan</h1></div>
<div class="kartu">
    <?php include "_form.php"; ?>
</div>
<?php include "../config/footer.php"; ?>