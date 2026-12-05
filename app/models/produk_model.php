<?php
class Produk_model {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllProduk() {
        $this->db->query('SELECT * FROM produk');
        return $this->db->resultSet();
    }
}