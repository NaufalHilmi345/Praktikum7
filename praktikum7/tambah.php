<?php
require_once 'koneksi.php';
require_once 'includes/helper.php';

$errors    = [];
$nama      = "";
$penyuplai = "";
$pembeli   = "";
$stok      = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Ambil
    $nama      = trim($_POST["nama"] ?? "");
    $penyuplai = trim($_POST["penyuplai"] ?? "");
    $pembeli   = trim($_POST["pembeli"] ?? "");
    $stok      = trim($_POST["stok"] ?? "");

    // 2. Validasi
    if ($nama === "" || mb_strlen($nama) > 150) {
        $errors[] = "Nama wajib diisi, maksimal 150 karakter.";
    }
    if ($penyuplai === "" || mb_strlen($penyuplai) > 100) {
        $errors[] = "Penyuplai wajib diisi, maksimal 100 karakter.";
    }
    if (filter_var($pembeli, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 65535]]) === false) {
        $errors[] = "Pembeli harus angka 0 sampai 65535.";
    }
    if (filter_var($stok, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 4294967295]]) === false) {
        $errors[] = "Stok harus angka bulat dan tidak boleh negatif.";
    }

    // 3. Proses
    if (count($errors) === 0) {
        $statement = $pdo->prepare(
            "INSERT INTO barang (nama, penyuplai, pembeli, stok)
             VALUES (:nama, :penyuplai, :pembeli, :stok)"
        );
        $statement->execute([
            "nama"      => $nama,
            "penyuplai" => $penyuplai,
            "pembeli"   => $pembeli,
            "stok"      => $stok,
        ]);

        header("Location: index.php?sukses=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
</head>
<body>
    <h1>Tambah Barang</h1>

    <?php foreach ($errors as $error): ?>
        <p style="color: red;"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <p>Nama Barang<br><input type="text" name="nama" value="<?= e($nama) ?>"></p>
        <p>Penyuplai<br><input type="text" name="penyuplai" value="<?= e($penyuplai) ?>"></p>
        <p>Pembeli<br><input type="number" name="pembeli" value="<?= e($pembeli) ?>"></p>
        <p>Stok<br><input type="number" name="stok" value="<?= e($stok) ?>"></p>
        <button type="submit">Simpan</button>
    </form>

    <p><a href="index.php">Kembali</a></p>
</body>
</html>