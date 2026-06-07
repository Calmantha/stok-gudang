<?php
require_once 'config/database.php';
require_once 'models/produk.php';
require_once 'models/transaksi.php';

$dbClass = new database();
$conn = $dbClass->conn;

$produkModel = new Product($conn);
$trxModel = new Transaction($conn);

$semuaProduk     = $produkModel->getAll()->fetch_all(MYSQLI_ASSOC);
$semuaTransaksi  = $trxModel->getAll()->fetch_all(MYSQLI_ASSOC);
$stokMenipis     = $produkModel->stokMenipis()->fetch_all(MYSQLI_ASSOC);
if(isset($_COOKIE['jumlah_login'])){

    $jumlahLogin = $_COOKIE['jumlah_login'] + 1;

} else {

    $jumlahLogin = 1;

}

setcookie('jumlah_login', $jumlahLogin, time() + (86400 * 7), "/");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Inventaris</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            background: #f0f2f5;
            color: #2d2d2d;
            padding: 32px 24px;
        }

        h1 {
            font-size: 22px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 20px;
        }

        h2 {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #6b7280;
            margin: 32px 0 10px;
        }

        .nav-links {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
        }

        a {
            display: inline-block;
            padding: 8px 18px;
            background: #2563eb;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.2s;
        }

        a:hover { background: #1d4ed8; }

        .alert {
            background: #fffbeb;
            border: 1px solid #fbbf24;
            border-left: 4px solid #f59e0b;
            border-radius: 0 6px 6px 0;
            padding: 12px 16px;
            margin-bottom: 24px;
            color: #78350f;
            font-size: 13px;
        }

        .alert strong { font-weight: 600; }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            margin-bottom: 8px;
        }

        thead { background: #f8fafc; }

        th {
            padding: 11px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6b7280;
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 11px 16px;
            border-bottom: 1px solid #f1f1f1;
            font-size: 13px;
            color: #374151;
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f9fafb; }

        .stok-low {
            color: #dc2626;
            font-weight: 600;
        }

        td[colspan] {
            text-align: center;
            color: #9ca3af;
            font-style: italic;
            padding: 20px;
        }
    </style>
</head>
<body>

    <h1>Dashboard Inventaris</h1>
    <p>
    Anda sudah login sebanyak 
    <strong><?= $jumlahLogin ?></strong> kali
</p>

    <div class="nav-links">
        <a href="form_transaksi.php">Transaksi Baru</a>
        <a href="produk_list.php">Kelola Produk</a>
    </div>

    <?php if (count($stokMenipis) > 0): ?>
        <div class="alert">
            <strong>Stok Menipis:</strong>
            <?php foreach ($stokMenipis as $row): ?>
                <?= htmlspecialchars($row['nama']) ?> (sisa <?= $row['stok'] ?>),
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2>Data Produk</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Stok</th>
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
            </tr>
            <?php endforeach; ?>
            <?php if (count($semuaProduk) === 0): ?>
                <tr><td colspan="4">Belum ada produk</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h2>Rekap Transaksi</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Produk ID</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($semuaTransaksi as $trx): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $trx['produk_id'] ?></td>
                <td><?= $trx['jumlah'] ?></td>
                <td><?= date('d/m/Y H:i', strtotime($trx['tanggal'])) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($semuaTransaksi) === 0): ?>
                <tr><td colspan="4">Belum ada transaksi</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>