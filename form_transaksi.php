<?php
require_once 'config/database.php';
require_once 'models/produk.php';
require_once 'models/transaksi.php';

$dbClass = new database();
$conn = $dbClass->conn;

$produkModel = new Product($conn);
$semuaProduk = $produkModel->getAll()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Transaksi</title>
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
            font-size: 0.9rem;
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

        select, input[type="number"] {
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

        .pesan-sukses {
            background: #d4edda;
            border: 1px solid #28a745;
            color: #155724;
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 16px;
        }

        .pesan-gagal {
            background: #f8d7da;
            border: 1px solid #dc3545;
            color: #721c24;
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

    <h1>Form Transaksi</h1>
    <a href="index.php">Kembali ke Dashboard</a>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once 'proses_transaksi.php';
    }
    ?>

    <div class="form-box">
        <form method="POST">
            <div class="form-group">
                <label for="produk_id">Pilih Produk</label>
                <select name="produk_id" id="produk_id" required>
                    <option value="">-- Pilih Produk --</option>
                    <?php foreach ($semuaProduk as $produk): ?>
                        <option value="<?= $produk['id'] ?>">
                            <?= htmlspecialchars($produk['nama']) ?> (Stok: <?= $produk['stok'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="jumlah">Jumlah</label>
                <input type="number" name="jumlah" id="jumlah" min="1" placeholder="Masukkan jumlah" required>
            </div>

            <button type="submit">Proses Transaksi</button>
        </form>
    </div>

</body>
</html>