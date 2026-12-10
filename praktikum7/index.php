<?php
require_once 'koneksi.php';
require_once 'includes/helper.php';

$statement    = $pdo->query("SELECT id, nama, penyuplai, pembeli, stok FROM barang ORDER BY nama");
$daftarBarang = $statement->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toserba Rakupen</title>
</head>
<body>
    <h1>Daftar Barang Toserba Rakupen</h1>

    <?php if (isset($_GET["sukses"])): ?>
        <p style="color: green;">Barang berhasil ditambahkan.</p>
    <?php endif; ?>

    <p><a href="tambah.php">+ Tambah Barang</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Penyuplai</th>
            <th>Pembeli</th>
            <th>Stok</th>
        </tr>
        <?php foreach ($daftarBarang as $no => $barang): ?>
            <tr>
                <td><?= $no + 1 ?></td>
                <td><?= e($barang["nama"]) ?></td>
                <td><?= e($barang["penyuplai"]) ?></td>
                <td><?= $barang["pembeli"] ?></td>
                <td><?= $barang["stok"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>