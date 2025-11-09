<?php include 'views/layouts/header.php'; ?>

<div class="container">
    <h1>Tambah Spare Part</h1>
    
    <form action="index.php?action=store" method="POST">
        <div class="form-group">
            <label>Kode:</label>
            <input type="text" name="kode" required>
        </div>

        <div class="form-group">
            <label>Nama:</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>Jenis:</label>
            <select name="jenis" required>
                <option value="Mesin">Mesin</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Hidrolik">Hidrolik</option>
                <option value="Pelumas">Pelumas</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>

        <div class="form-group">
            <label>Stok:</label>
            <input type="number" name="stok" required>
        </div>

        <div class="form-group">
            <label>Harga:</label>
            <input type="number" name="harga" required>
        </div>

        <div class="form-group">
            <button type="submit" class="btn">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>

<?php include 'views/layouts/footer.php'; ?>