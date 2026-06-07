<?php

header("Content-Type: application/json; charset=UTF-8");

require_once '../config/database.php';
require_once '../models/produk.php';

$dbClass = new Database();
$conn = $dbClass->conn;

$produkModel = new Product($conn);

$method = $_SERVER["REQUEST_METHOD"];

function sendResponse($status, $data = null)
{
    http_response_code($status);
    echo json_encode($data);
}


if($method == "GET"){

    $result = $produkModel->getAll();

    $data = $result->fetch_all(MYSQLI_ASSOC);

    sendResponse(200, $data);


}elseif($method == "POST"){

    $data = json_decode(file_get_contents("php://input"), true);

    $nama  = $data['nama'];
    $jenis = $data['jenis'];
    $stok  = $data['stok'];

    $insert = $produkModel->create($nama, $jenis, $stok);

    if($insert){

        sendResponse(200, [
            "message" => "Produk berhasil ditambahkan"
        ]);

    }else{

        sendResponse(500, [
            "message" => "Produk gagal ditambahkan"
        ]);

    }


}elseif($method == "PUT"){

    $data = json_decode(file_get_contents("php://input"), true);

    $id     = $data['id'];
    $nama   = $data['nama'];
    $jenis  = $data['jenis'];
    $stok   = $data['stok'];

    $update = $produkModel->update($id, $nama, $jenis, $stok);

    if($update){

        sendResponse(200, [
            "message" => "Produk berhasil diupdate"
        ]);

    }else{

        sendResponse(500, [
            "message" => "Produk gagal diupdate"
        ]);

    }


}elseif($method == "DELETE"){

    $data = json_decode(file_get_contents("php://input"), true);

    $id = $data['id'];

    $delete = $produkModel->delete($id);

    if($delete){

        sendResponse(200, [
            "message" => "Produk berhasil dihapus"
        ]);

    }else{

        sendResponse(500, [
            "message" => "Produk gagal dihapus"
        ]);

    }


}else{

    sendResponse(405, [
        "message" => "Method tidak diizinkan"
    ]);

}

?>