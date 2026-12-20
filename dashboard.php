<?php
require_once "config/cek_login.php";
$judul   = "Dashboard";
$user_id = $_SESSION['user_id'];

// Bulan yang dilihat (default: bulan ini)
$bulan = $_GET['bulan'] ?? date("Y-m");
if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
    $bulan = date("Y-m");
}

// 1) Ringkasan keseluruhan bulan ini
$stmt = mysqli_prepare($koneksi,
    "SELECT COUNT(DISTINCT tanggal) AS hari_kerja,
            COALESCE(SUM(jumlah_order), 0) AS total_order,
            COALESCE(SUM(pendapatan_kotor), 0) AS kotor,
            COALESCE(SUM(biaya_bbm + biaya_lain), 0) AS biaya
     FROM pendapatan
     WHERE user_id = ? AND DATE_FORMAT(tanggal, '%Y-%m') = ?");
mysqli_stmt_bind_param($stmt, "is", $user_id, $bulan);
mysqli_stmt_execute($stmt);
$ringkas = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$bersih = $ringkas['kotor'] - $ringkas['biaya'];
$rata   = $ringkas['hari_kerja'] > 0 ? round($bersih / $ringkas['hari_kerja']) : 0;

// 2) Ringkasan per aplikasi
$stmt2 = mysqli_prepare($koneksi,
    "SELECT a.nama_aplikasi,
            COUNT(DISTINCT p.tanggal) AS hari_kerja,
            SUM(p.jumlah_order) AS total_order,
            SUM(p.pendapatan_kotor) AS kotor,
            SUM(p.biaya_bbm + p.biaya_lain) AS biaya,
            SUM(p.pendapatan_kotor - p.biaya_bbm - p.biaya_lain) AS bersih
     FROM pendapatan p
     JOIN aplikasi a ON p.aplikasi_id = a.id
     WHERE p.user_id = ? AND DATE_FORMAT(p.tanggal, '%Y-%m') = ?
     GROUP BY a.id, a.nama_aplikasi
     ORDER BY bersih DESC");
mysqli_stmt_bind_param($stmt2, "is", $user_id, $bulan);
mysqli_stmt_execute($stmt2);
$per_app = mysqli_fetch_all(mysqli_stmt_get_result($stmt2), MYSQLI_ASSOC);

// Untuk lebar batang grafik
$maks = 0;
foreach ($per_app as $p) {
    $maks = max($maks, $p['bersih']);
}

include "config/header.php";
?>
<div class="kepala">
    <h1>Dashboard</h1>
</div>

<form method="GET" class="filter">
    <div>
        <label for="bulan">Bulan</label>
        <input type="month" id="bulan" name="bulan" value="<?= htmlspecialchars($bulan) ?>">
    </div>
    <button type="submit">Tampilkan</button>
</form>

<div class="stat-grid">
    <div class="stat utama">
        <small>Pendapatan bersih</small>
        <strong><?= rp($bersih) ?></strong>
        <small style="margin-top:6px">
            <?= $ringkas['hari_kerja'] > 0 ? "Rata-rata " . rp($rata) . " per hari kerja" : "Belum ada hari kerja" ?>
        </small>
    </div>
    <div class="stat">
        <small>Pendapatan kotor</small>
        <strong><?= rp($ringkas['kotor']) ?></strong>
    </div>
    <div class="stat">
        <small>Total biaya (BBM + lain)</small>
        <strong><?= rp($ringkas['biaya']) ?></strong>
    </div>
    <div class="stat">
        <small>Jumlah order</small>
        <strong><?= $ringkas['total_order'] ?> order</strong>
        <small style="margin-top:6px"><?= $ringkas['hari_kerja'] ?> hari kerja</small>
    </div>
</div>

<h2>Ringkasan per Aplikasi</h2>
<div class="tabel-scroll">
<table>
    <tr>
        <th>Aplikasi</th>
        <th class="angka">Hari kerja</th>
        <th class="angka">Order</th>
        <th class="angka">Kotor</th>
        <th class="angka">Biaya</th>
        <th class="angka">Bersih</th>
        <th>Kontribusi</th>
    </tr>
    <?php if (count($per_app) === 0): ?>
        <tr><td colspan="7" class="kosong">Belum ada data pada bulan ini.</td></tr>
    <?php endif; ?>

    <?php foreach ($per_app as $p):
        $lebar = $maks > 0 ? max(0, round($p['bersih'] / $maks * 100)) : 0;
    ?>
    <tr>
        <td><?= htmlspecialchars($p['nama_aplikasi']) ?></td>
        <td class="angka"><?= $p['hari_kerja'] ?></td>
        <td class="angka"><?= $p['total_order'] ?></td>
        <td class="angka"><?= rp($p['kotor']) ?></td>
        <td class="angka"><?= rp($p['biaya']) ?></td>
        <td class="angka"><b><?= rp($p['bersih']) ?></b></td>
        <td><div class="bar"><span style="width: <?= $lebar ?>%"></span></div></td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?php include "config/footer.php"; ?>