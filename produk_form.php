<?php
require_once 'config/database.php';
require_once 'models/produk.php';

$dbClass = new database();
$conn = $dbClass->conn;

$produkModel = new Product($conn);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $id > 0;

$produk = ['nama' => '', 'jenis' => '', 'stok' => ''];

if ($isEdit) {
    $produk = $produkModel->getById($id);
    if (!$produk) {
        header("Location: produk_list.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Edit' : 'Tambah' ?> Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f5f5;
            color: #333;
        }

        h1 { margin-bottom: 20px; }

        a {
            display: inline-block;
            margin-bottom: 20px;
            padding: 8px 16px;
            background: #888;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.85rem;
        }

        a:hover { background: #666; }

        .form-box {
            background: white;
            padding: 24px;
            border: 1px solid #ddd;
            border-radius: 6px;
            max-width: 480px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 0.9rem;
            box-sizing: border-box;
        }

        button {
            padding: 9px 20px;
            background: #4a90e2;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 0.9rem;
            cursor: pointer;
        }

        button:hover { background: #357abd; }
    </style>
</head>
<body>

    <h1><?= $isEdit ? 'Edit' : 'Tambah' ?> Produk</h1>
    <a href="produk_list.php">← Kembali</a>

    <div class="form-box">
        <form method="POST" action="produk_proses.php">
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= $id ?>">
            <?php endif; ?>
            <input type="hidden" name="aksi" value="<?= $isEdit ? 'edit' : 'tambah' ?>">

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($produk['nama']) ?>" required>
            </div>

            <div class="form-group">
                <label>Jenis</label>
                <select name="jenis" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="Laptop" <?= $produk['jenis'] === 'Laptop' ? 'selected' : '' ?>>Laptop</option>
                    <option value="Smartphone" <?= $produk['jenis'] === 'Smartphone' ? 'selected' : '' ?>>Smartphone</option>
                </select>
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" min="0" value="<?= $produk['stok'] ?>" required>
            </div>

            <button type="submit"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Produk' ?></button>
        </form>
    </div>

</body>
</html>