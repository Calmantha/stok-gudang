<?php
require_once 'config/database.php';
require_once 'models/produk.php';

$dbClass = new database();
$conn = $dbClass->conn;

$produkModel = new Product($conn);

// Proses hapus
if (isset($_GET['hapus'])) {
    try {
        $produkModel->delete((int)$_GET['hapus']);
        $pesan = ['tipe' => 'sukses', 'teks' => 'Produk berhasil dihapus'];
    } catch (Exception $e) {
        $pesan = ['tipe' => 'gagal', 'teks' => $e->getMessage()];
    }
}

$semuaProduk = $produkModel->getAll()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f5f5f5;
            color: #333;
        }

        h1 { margin-bottom: 20px; }

        .nav { margin-bottom: 20px; display: flex; gap: 10px; }

        a.btn {
            display: inline-block;
            padding: 8px 16px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.85rem;
        }

        .btn-abu   { background: #888; }
        .btn-biru  { background: #4a90e2; }
        .btn-hijau { background: #28a745; }
        .btn-kuning{ background: #f0a500; }
        .btn-merah { background: #dc3545; }

        a.btn:hover { opacity: 0.85; }

        .pesan-sukses {
            background: #d4edda;
            border: 1px solid #28a745;
            color: #155724;
            padding: 10px 16px;
            border-radius: 4px;
            margin-bottom: 16px;
        }

        .pesan-gagal {
            background: #f8d7da;
            border: 1px solid #dc3545;
            color: #721c24;
            padding: 10px 16px;
            border-radius: 4px;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 10px 14px;
            border: 1px solid #ddd;
            font-size: 0.9rem;
            text-align: left;
        }

        th { background: #f0f0f0; }

        .stok-low { color: red; font-weight: bold; }

        .aksi { display: flex; gap: 6px; }
    </style>
</head>
<body>

    <h1>Data Produk</h1>

    <div class="nav">
        <a href="index.php" class="btn btn-abu">Dashboard</a>
        <a href="produk_form.php" class="btn btn-hijau">Tambah Produk</a>
    </div>

    <?php if (isset($pesan)): ?>
        <div class="<?= $pesan['tipe'] === 'sukses' ? 'pesan-sukses' : 'pesan-gagal' ?>">
            <?= $pesan['teks'] ?>
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($semuaProduk as $produk): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($produk['nama']) ?></td>
                <td><?= $produk['jenis'] ?></td>
                <td class="<?= $produk['stok'] < 5 ? 'stok-low' : '' ?>">
                    <?= $produk['stok'] ?>
                </td>
                <td>
                    <div class="aksi">
                        <a href="produk_form.php?id=<?= $produk['id'] ?>" class="btn btn-kuning">Edit</a>
                        <a href="produk_list.php?hapus=<?= $produk['id'] ?>" class="btn btn-merah"
                           onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($semuaProduk) === 0): ?>
                <tr><td colspan="5" style="text-align:center; color:#999">Belum ada produk</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>