<?php
class Product {
    private $conn;
    private $table = "produk";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getById($id) {
        $query = "SELECT * FROM produk WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($nama, $jenis, $stok) {
        if ($stok < 0) {
            throw new Exception("Stok tidak boleh negatif");
        }
        $query = "INSERT INTO produk (nama, jenis, stok) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssi", $nama, $jenis, $stok);
        $stmt->execute();
        return true;
    }

    public function update($id, $nama, $jenis, $stok) {
        if ($stok < 0) {
            throw new Exception("Stok tidak boleh negatif");
        }
        $query = "UPDATE produk SET nama = ?, jenis = ?, stok = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssii", $nama, $jenis, $stok, $id);
        $stmt->execute();
        return true;
    }

    public function delete($id) {
        $query = "DELETE FROM produk WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return true;
    }

    public function kurangiStok($id, $jumlah) {
        if ($jumlah < 0) {
            throw new Exception("Jumlah tidak boleh negatif");
        }

        $query = "SELECT stok FROM produk WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        if (!$data) {
            throw new Exception("Produk tidak ditemukan");
        }

        if ($data['stok'] < $jumlah) {
            throw new Exception("Stok tidak cukup");
        }

        $stokBaru = $data['stok'] - $jumlah;

        $update = "UPDATE produk SET stok = ? WHERE id = ?";
        $stmt = $this->conn->prepare($update);
        $stmt->bind_param("ii", $stokBaru, $id);
        $stmt->execute();

        return $stokBaru;
    }

    public function stokMenipis() {
        $query = "SELECT * FROM produk WHERE stok < 5";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>