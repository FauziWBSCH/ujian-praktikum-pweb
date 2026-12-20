<?php if ($error !== ""): ?>
    <div class="pesan error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" id="form-pendapatan">
    <input type="hidden" name="id" value="<?= (int) ($data['id'] ?? 0) ?>">

    <div class="grid2">
        <div>
            <label for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" value="<?= htmlspecialchars($data['tanggal']) ?>" required>
        </div>
        <div>
            <label for="aplikasi_id">Aplikasi</label>
            <select id="aplikasi_id" name="aplikasi_id" required>
                <option value="">-- Pilih aplikasi --</option>
                <?php foreach ($apps as $a): ?>
                    <option value="<?= $a['id'] ?>" <?= $a['id'] == $data['aplikasi_id'] ? "selected" : "" ?>>
                        <?= htmlspecialchars($a['nama_aplikasi']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="grid2">
        <div>
            <label for="jumlah_order">Jumlah order</label>
            <input type="number" id="jumlah_order" name="jumlah_order" min="0" value="<?= htmlspecialchars($data['jumlah_order']) ?>" required>
        </div>
        <div>
            <label for="pendapatan_kotor">Pendapatan kotor (Rp)</label>
            <input type="number" id="pendapatan_kotor" name="pendapatan_kotor" min="0" value="<?= htmlspecialchars($data['pendapatan_kotor']) ?>" required>
        </div>
    </div>

    <div class="grid2">
        <div>
            <label for="biaya_bbm">Biaya BBM (Rp)</label>
            <input type="number" id="biaya_bbm" name="biaya_bbm" min="0" value="<?= htmlspecialchars($data['biaya_bbm']) ?>">
        </div>
        <div>
            <label for="biaya_lain">Biaya lain (Rp)</label>
            <input type="number" id="biaya_lain" name="biaya_lain" min="0" value="<?= htmlspecialchars($data['biaya_lain']) ?>">
        </div>
    </div>

    <label for="catatan">Catatan</label>
    <textarea id="catatan" name="catatan" rows="2"><?= htmlspecialchars($data['catatan']) ?></textarea>

    <p style="margin-top:16px">
        <button type="submit" name="simpan">Simpan</button>
        <a class="btn abu" href="index.php">Batal</a>
    </p>
</form>