<?php
// models/Mahasiswa.php

class Mahasiswa {
    private $conn;
    private $table_name = "mahasiswa";

    // Properties
    public $id;
    public $nama;
    public $nim;
    public $jurusan;

    // Constructor
    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Create - Tambah data mahasiswa
    public function create($nama, $nim, $jurusan) {
        $sql = "INSERT INTO " . $this->table_name . " (nama, nim, jurusan) VALUES (?, ?, ?)";
        
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$nama, $nim, $jurusan]);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    // Read - Tampilkan semua data mahasiswa
    public function read() {
        $sql = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return [];
        }
    }

    // Read One - Tampilkan satu data mahasiswa berdasarkan ID
    public function readOne($id) {
        $sql = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return null;
        }
    }

    // Update - Ubah data mahasiswa
    public function update($id, $nama, $nim, $jurusan) {
        $sql = "UPDATE " . $this->table_name . " SET nama=?, nim=?, jurusan=? WHERE id=?";
        
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$nama, $nim, $jurusan, $id]);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    // Delete - Hapus data mahasiswa
    public function delete($id) {
        $sql = "DELETE FROM " . $this->table_name . " WHERE id=?";
        
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$id]);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    // Count - Hitung jumlah mahasiswa
    public function count() {
        $sql = "SELECT COUNT(*) as total FROM " . $this->table_name;
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row['total'];
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return 0;
        }
    }
}
?>