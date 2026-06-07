<?php
class Transaction {
    private $conn;
    private $table = "transaksi";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($produk_id, $jumlah) {
        if ($jumlah < 0) {
            throw new Exception("jumlah tidak valid");
        }

        $query = "INSERT INTO transaksi (produk_id, jumlah) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$produk_id, $jumlah]);

        return true;
    }

    public function getAll() {
    $query = "SELECT * FROM transaksi";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt->get_result(); 
    }
}