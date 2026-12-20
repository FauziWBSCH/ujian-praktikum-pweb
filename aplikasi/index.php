<?php
require_once "../config/cek_login.php";
$judul = "Aplikasi";

$hasil = mysqli_query($koneksi, "SELECT * FROM aplikasi ORDER BY nama_aplikasi");

include "../config/header.php";
?>
<div class="kepala">
    <h1>Daftar Aplikasi</h1>
    <a class="btn" href="tambah.php">+ Tambah Aplikasi</a>
</div>

<table>
    <tr>
        <th>No</th>
        <th>Nama Aplikasi</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($row['nama_aplikasi']) ?></td>
        <td class="aksi">
            <a class="btn kecil abu" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
            <form method="POST" action="hapus.php" class="form-hapus"
                  data-nama="<?= htmlspecialchars($row['nama_aplikasi']) ?>">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <button type="submit" class="btn kecil merah">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php include "../config/footer.php"; ?>