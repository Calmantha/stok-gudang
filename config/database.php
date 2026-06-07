<?php
class Database {
    public $conn;

    public function __construct() {
        $this->connect();
    }


    public function connect() {
        $this->conn = new mysqli("localhost", "root", "", "uts");
    }
}
?>