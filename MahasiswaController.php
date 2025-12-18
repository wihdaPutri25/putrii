<?php
// controllers/MahasiswaController.php

require_once '../config/Database.php';
require_once '../models/Mahasiswa.php';

class MahasiswaController {
    private $mahasiswa;

    public function __construct() {
        $database = new Database();
        $conn = $database->getConnection();
        $this->mahasiswa = new Mahasiswa($conn);
    }

    // Handle Create
    public function handleCreate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
            $nama = $_POST['nama'];
            $nim = $_POST['nim'];
            $jurusan = $_POST['jurusan'];

            if ($this->mahasiswa->create($nama, $nim, $jurusan)) {
                header("Location: ../views/index.php?msg=Data berhasil ditambahkan");
                exit();
            } else {
                header("Location: ../views/index.php?error=Data gagal ditambahkan");
                exit();
            }
        }
    }

    // Handle Read (Get all data)
    public function getAllMahasiswa() {
        return $this->mahasiswa->read();
    }

    // Handle Read One
    public function getMahasiswaById($id) {
        return $this->mahasiswa->readOne($id);
    }

    // Handle Update
    public function handleUpdate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
            $id = $_POST['id'];
            $nama = $_POST['nama'];
            $nim = $_POST['nim'];
            $jurusan = $_POST['jurusan'];

            if ($this->mahasiswa->update($id, $nama, $nim, $jurusan)) {
                header("Location: ../views/index.php?msg=Data berhasil diupdate");
                exit();
            } else {
                header("Location: ../views/index.php?error=Data gagal diupdate");
                exit();
            }
        }
    }

    // Handle Delete
    public function handleDelete() {
        if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
            $id = $_GET['id'];

            if ($this->mahasiswa->delete($id)) {
                header("Location: ../views/index.php?msg=Data berhasil dihapus");
                exit();
            } else {
                header("Location: ../views/index.php?error=Data gagal dihapus");
                exit();
            }
        }
    }

    // Get Total Mahasiswa
    public function getTotalMahasiswa() {
        return $this->mahasiswa->count();
    }
}

// Handle actions
$controller = new MahasiswaController();

// Handle CRUD operations
if (isset($_POST['action'])) {
    if ($_POST['action'] === 'create') {
        $controller->handleCreate();
    } elseif ($_POST['action'] === 'update') {
        $controller->handleUpdate();
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $controller->handleDelete();
}
?>