<?php
require_once 'config/database.php';
require_once 'models/produk.php';
require_once 'models/transaksi.php';

$dbClass = new database();
$conn = $dbClass->conn; 

$produkModel = new Product($conn);
$trxModel = new Transaction($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $produkId = isset($_POST['produk_id']) ? (int)$_POST['produk_id'] : 0;
    $jumlah   = isset($_POST['jumlah'])    ? (int)$_POST['jumlah']    : 0;

    try {
        if ($produkId <= 0 || $jumlah <= 0) {
            throw new Exception("Input tidak valid");
        }

        $sisaStok = $produkModel->kurangiStok($produkId, $jumlah);
        $trxModel->create($produkId, $jumlah);

        if ($sisaStok == 0) {

    echo "Transaksi berhasil. Sisa stok sekarang: <b>$sisaStok</b>";
    echo "<br><span style='color:red;'>Stok sudah habis!</span>";

} elseif ($sisaStok <= 5) {

    echo "Transaksi berhasil. Sisa stok sekarang: <b>$sisaStok</b>";
    echo "<br><span style='color:orange;'>Stok hampir habis!</span>";

} else {

    echo "Transaksi berhasil. Sisa stok sekarang: <b>$sisaStok</b>";

}

    } catch (Exception $e) {
        echo "Gagal: " . $e->getMessage();
    }
}
?>