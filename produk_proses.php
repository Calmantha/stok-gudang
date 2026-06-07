<?php
require_once 'config/database.php';
require_once 'models/produk.php';

$dbClass = new Database();
$conn = $dbClass->conn;

$produkModel = new Product($conn);

$aksi  = $_POST['aksi']  ?? '';
$nama  = trim($_POST['nama']  ?? '');
$jenis = $_POST['jenis'] ?? '';
$stok  = isset($_POST['stok']) ? (int)$_POST['stok'] : -1;
$id    = isset($_POST['id']) ? (int)$_POST['id'] : 0;

try {
    if (empty($nama) || empty($jenis) || $stok < 0) {
        throw new Exception("Semua field harus diisi dengan benar");
    }

    if ($aksi === 'tambah') {
        $produkModel->create($nama, $jenis, $stok);
        header("Location: produk_list.php?pesan=Produk berhasil ditambahkan");
        exit;
    } elseif ($aksi === 'edit') {
        $produkModel->update($id, $nama, $jenis, $stok);
        header("Location: produk_list.php?pesan=Produk berhasil diupdate");
        exit;
    } else {
        throw new Exception("Aksi tidak dikenali");
    }

} catch (Exception $e) {
    header("Location: produk_list.php?error=" . urlencode($e->getMessage()));
    exit;
}
?>