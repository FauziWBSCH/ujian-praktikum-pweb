<?php
require_once "../config/cek_login.php";
$judul   = "Tambah Pendapatan";
$user_id = $_SESSION['user_id'];
$error   = "";

$apps = mysqli_fetch_all(
    mysqli_query($koneksi, "SELECT * FROM aplikasi ORDER BY nama_aplikasi"),
    MYSQLI_ASSOC
);

$data = [
    'tanggal' => date("Y-m-d"), 'aplikasi_id' => "", 'jumlah_order' => "",
    'pendapatan_kotor' => "", 'biaya_bbm' => 0, 'biaya_lain' => 0, 'catatan' => ""
];

if (isset($_POST['simpan'])) {
    $data = [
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
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO pendapatan (user_id, tanggal, aplikasi_id, jumlah_order, pendapatan_kotor, biaya_bbm, biaya_lain, catatan)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isiiiiis",
            $user_id, $data['tanggal'], $data['aplikasi_id'], $data['jumlah_order'],
            $data['pendapatan_kotor'], $data['biaya_bbm'], $data['biaya_lain'], $data['catatan']);
        mysqli_stmt_execute($stmt);

        $_SESSION['pesan'] = "Data pendapatan berhasil ditambahkan.";
        $_SESSION['tipe']  = "sukses";
        header("Location: index.php");
        exit;
    }
}

include "../config/header.php";
?>
<div class="kepala"><h1>Tambah Pendapatan</h1></div>
<div class="kartu">
    <?php include "_form.php"; ?>
</div>
<?php include "../config/footer.php"; ?>