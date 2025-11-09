<?php include 'views/layouts/header.php'; ?>

<div class="container">
    <h1>Daftar Spare Part</h1>
    <a href="index.php?action=create" class="btn">Tambah Spare Part</a>
    
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['kode']) ?></td>
                <td><?= htmlspecialchars($item['nama']) ?></td>
                <td><?= htmlspecialchars($item['jenis']) ?></td>
                <td><?= htmlspecialchars($item['kategori']) ?></td>
                <td><?= htmlspecialchars($item['stok']) ?></td>
                <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                <td>
                    <a href="index.php?action=edit&id=<?= $item['id'] ?>" class="btn btn-edit">Edit</a>
                    <a href="index.php?action=delete&id=<?= $item['id'] ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'views/layouts/footer.php'; ?>