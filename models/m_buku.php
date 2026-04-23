<?php
class m_buku {
    private $conn;
    private $table_name = "buku";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Read all
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Create
    public function create($judul, $penulis, $penerbit, $tahun_terbit, $stok) {
        $query = "INSERT INTO " . $this->table_name . " SET judul=:judul, penulis=:penulis, penerbit=:penerbit, tahun_terbit=:tahun_terbit, stok=:stok";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":judul", $judul);
        $stmt->bindParam(":penulis", $penulis);
        $stmt->bindParam(":penerbit", $penerbit);
        $stmt->bindParam(":tahun_terbit", $tahun_terbit);
        $stmt->bindParam(":nomor_buku" , $nomor_buku);
        $stmt->bindParam(":stok", $stok);
        return $stmt->execute();
    }

    // Update & Delete serupa dengan bindParam
    public function readOne($id) { /* SELECT by id */ }
    public function update($id, $data) { /* UPDATE */ }
    public function delete($id) { /* DELETE */ }
}
?>
