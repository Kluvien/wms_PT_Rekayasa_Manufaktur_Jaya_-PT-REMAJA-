<?php include 'views/layouts/header.php'; ?>

<div class="container">
    <h1>Edit Spare Part</h1>
    
    <form action="index.php?action=update" method="POST">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
        
        <div class="form-group">
            <label>Kode:</label>
            <input type="text" name="kode" value="<?= htmlspecialchars($data['kode']) ?>" required>
        </div>

        <div class="form-group">
            <label>Nama:</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>

        <div class="form-group">
            <label>Jenis:</label>
            <select name="jenis" required>
                <option value="Mesin" <?= $data['jenis'] == 'Mesin' ? 'selected' : '' ?>>Mesin</option>
                <option value="Elektronik" <?= $data['jenis'] == 'Elektronik' ? 'selected' : '' ?>>Elektronik</option>
                <option value="Hidrolik" <?= $data['jenis'] == 'Hidrolik' ? 'selected' : '' ?>>Hidrolik</option>
                <option value="Pelumas" <?= $data['jenis'] == 'Pelumas' ? 'selected' : '' ?>>Pelumas</option>
                <option value="Lainnya" <?= $data['jenis'] == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
            </select>
        </div>

        <div class="form-group">
            <label>Stok:</label>
            <input type="number" name="stok" value="<?= htmlspecialchars($data['stok']) ?>" required>
        </div>

        <div class="form-group">
            <label>Harga:</label>
            <input type="number" name="harga" value="<?= htmlspecialchars($data['harga']) ?>" required>
        </div>

        <div class="form-group">
            <button type="submit" class="btn">Update</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>

<?php include 'views/layouts/footer.php'; ?>