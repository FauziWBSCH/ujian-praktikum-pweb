<?php
require_once "../config/cek_login.php";
$judul   = "Pendapatan";
$user_id = $_SESSION['user_id'];

// Filter: bulan (default bulan ini) dan aplikasi (opsional)
$bulan = $_GET['bulan'] ?? date("Y-m");
if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
    $bulan = date("Y-m");
}
$app_id = (int) ($_GET['aplikasi'] ?? 0);

$apps = mysqli_fetch_all(
    mysqli_query($koneksi, "SELECT * FROM aplikasi ORDER BY nama_aplikasi"),
    MYSQLI_ASSOC
);

$sql = "SELECT p.*, a.nama_aplikasi
        FROM pendapatan p
        JOIN aplikasi a ON p.aplikasi_id = a.id
        WHERE p.user_id = ? AND DATE_FORMAT(p.tanggal, '%Y-%m') = ?";
if ($app_id > 0) {
    $sql .= " AND p.aplikasi_id = ?";
}
$sql .= " ORDER BY p.tanggal DESC, p.id DESC";

$stmt = mysqli_prepare($koneksi, $sql);
if ($app_id > 0) {
    mysqli_stmt_bind_param($stmt, "isi", $user_id, $bulan, $app_id);
} else {
    mysqli_stmt_bind_param($stmt, "is", $user_id, $bulan);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$tot_order = $tot_kotor = $tot_biaya = 0;

function rp($angka) {
    return "Rp " . number_format($angka, 0, ",", ".");
}

include "../config/header.php";
?>
<div class="kepala">
    <h1>Pendapatan Harian</h1>
    <a class="btn" href="tambah.php">+ Tambah Pendapatan</a>
</div>

<form method="GET" class="filter">
    <div>
        <label for="bulan">Bulan</label>
        <input type="month" id="bulan" name="bulan" value="<?= htmlspecialchars($bulan) ?>">
    </div>
    <div>
        <label for="aplikasi">Aplikasi</label>
        <select id="aplikasi" name="aplikasi">
            <option value="0">Semua aplikasi</option>
            <?php foreach ($apps as $a): ?>
                <option value="<?= $a['id'] ?>" <?= $a['id'] == $app_id ? "selected" : "" ?>>
                    <?= htmlspecialchars($a['nama_aplikasi']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit">Tampilkan</button>
</form>

<div class="tabel-scroll">
<table>
    <tr>
        <th>Tanggal</th>
        <th>Aplikasi</th>
        <th class="angka">Order</th>
        <th class="angka">Kotor</th>
        <th class="angka">BBM</th>
        <th class="angka">Lain</th>
        <th class="angka">Bersih</th>
        <th>Catatan</th>
        <th>Aksi</th>
    </tr>
    <?php if (mysqli_num_rows($hasil) === 0): ?>
        <tr><td colspan="9" class="kosong">Belum ada data untuk filter ini.</td></tr>
    <?php endif; ?>

    <?php while ($r = mysqli_fetch_assoc($hasil)):
        $bersih = $r['pendapatan_kotor'] - $r['biaya_bbm'] - $r['biaya_lain'];
        $tot_order += $r['jumlah_order'];
        $tot_kotor += $r['pendapatan_kotor'];
        $tot_biaya += $r['biaya_bbm'] + $r['biaya_lain'];
    ?>
    <tr>
        <td><?= date("d/m/Y", strtotime($r['tanggal'])) ?></td>
        <td><?= htmlspecialchars($r['nama_aplikasi']) ?></td>
        <td class="angka"><?= $r['jumlah_order'] ?></td>
        <td class="angka"><?= rp($r['pendapatan_kotor']) ?></td>
        <td class="angka"><?= rp($r['biaya_bbm']) ?></td>
        <td class="angka"><?= rp($r['biaya_lain']) ?></td>
        <td class="angka"><b><?= rp($bersih) ?></b></td>
        <td><?= htmlspecialchars($r['catatan'] ?? "") ?></td>
        <td class="aksi">
            <a class="btn kecil abu" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
            <form method="POST" action="hapus.php" class="form-hapus"
                  data-nama="catatan tanggal <?= date("d/m/Y", strtotime($r['tanggal'])) ?>">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                <button type="submit" class="btn kecil merah">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>

    <?php if ($tot_order > 0 || $tot_kotor > 0): ?>
    <tr class="total">
        <td colspan="2">Total</td>
        <td class="angka"><?= $tot_order ?></td>
        <td class="angka"><?= rp($tot_kotor) ?></td>
        <td class="angka" colspan="2"><?= rp($tot_biaya) ?></td>
        <td class="angka"><?= rp($tot_kotor - $tot_biaya) ?></td>
        <td colspan="2"></td>
    </tr>
    <?php endif; ?>
</table>
</div>
<?php include "../config/footer.php"; ?>