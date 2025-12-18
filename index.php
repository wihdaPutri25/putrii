<?php
// views/index.php

require_once '../config/Database.php';
require_once '../models/Mahasiswa.php';

// Initialize
$database = new Database();
$conn = $database->getConnection();
$mahasiswa = new Mahasiswa($conn);

// Get all data
$data_mahasiswa = $mahasiswa->read();
$total_mahasiswa = $mahasiswa->count();

// Get data for edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $mahasiswa->readOne($_GET['edit']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Mahasiswa - OOP PHP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            text-align: center;
        }

        .header h1 {
            color: #667eea;
            margin-bottom: 10px;
        }

        .stats {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            display: inline-block;
            margin-top: 10px;
        }

        .stats span {
            color: #667eea;
            font-weight: bold;
            font-size: 24px;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            animation: slideDown 0.3s ease;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .form-card h2 {
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(102, 126, 234, 0.3);
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-warning {
            background: #ffc107;
            color: #333;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
            margin-left: 10px;
        }

        .btn-cancel:hover {
            background: #5a6268;
        }

        .table-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        .table-card h2 {
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: #667eea;
            color: white;
        }

        table th,
        table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        table tbody tr {
            transition: background 0.2s;
        }

        table tbody tr:hover {
            background: #f8f9fa;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .empty-state svg {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .form-card,
            .table-card {
                padding: 20px;
            }

            .action-buttons {
                flex-direction: column;
            }

            table {
                font-size: 12px;
            }

            table th,
            table td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>📚 Aplikasi CRUD Mahasiswa</h1>
            <p>Sistem Manajemen Data Mahasiswa dengan OOP PHP</p>
            <div class="stats">
                Total Mahasiswa: <span><?php echo $total_mahasiswa; ?></span>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success">
                ✓ <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                ✗ <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Form Card -->
        <div class="form-card">
            <h2><?php echo $edit_data ? '✏️ Edit Data Mahasiswa' : '➕ Tambah Data Mahasiswa'; ?></h2>
            <form action="../controllers/MahasiswaController.php" method="POST">
                <input type="hidden" name="action" value="<?php echo $edit_data ? 'update' : 'create'; ?>">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" 
                           value="<?php echo $edit_data ? htmlspecialchars($edit_data['nama']) : ''; ?>" 
                           placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" 
                           value="<?php echo $edit_data ? htmlspecialchars($edit_data['nim']) : ''; ?>" 
                           placeholder="Masukkan NIM" required>
                </div>

                <div class="form-group">
                    <label for="jurusan">Jurusan</label>
                    <select id="jurusan" name="jurusan" required>
                        <option value="">Pilih Jurusan</option>
                        <option value="Teknik Informatika" <?php echo ($edit_data && $edit_data['jurusan'] === 'Teknik Informatika') ? 'selected' : ''; ?>>Teknik Informatika</option>
                        <option value="Sistem Informasi" <?php echo ($edit_data && $edit_data['jurusan'] === 'Sistem Informasi') ? 'selected' : ''; ?>>Sistem Informasi</option>
                        <option value="Teknik Elektro" <?php echo ($edit_data && $edit_data['jurusan'] === 'Teknik Elektro') ? 'selected' : ''; ?>>Teknik Elektro</option>
                        <option value="Teknik Mesin" <?php echo ($edit_data && $edit_data['jurusan'] === 'Teknik Mesin') ? 'selected' : ''; ?>>Teknik Mesin</option>
                        <option value="Manajemen" <?php echo ($edit_data && $edit_data['jurusan'] === 'Manajemen') ? 'selected' : ''; ?>>Manajemen</option>
                        <option value="Akuntansi" <?php echo ($edit_data && $edit_data['jurusan'] === 'Akuntansi') ? 'selected' : ''; ?>>Akuntansi</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <?php echo $edit_data ? '💾 Update Data' : '✅ Simpan Data'; ?>
                </button>
                <?php if ($edit_data): ?>
                    <a href="index.php" class="btn btn-cancel">❌ Batal</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Table Card -->
        <div class="table-card">
            <h2>📋 Daftar Mahasiswa</h2>
            
            <?php if (count($data_mahasiswa) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Jurusan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($data_mahasiswa as $row): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                            <td><?php echo htmlspecialchars($row['nim']); ?></td>
                            <td><?php echo htmlspecialchars($row['jurusan']); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="index.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning">✏️ Edit</a>
                                    <a href="../controllers/MahasiswaController.php?action=delete&id=<?php echo $row['id']; ?>" 
                                       class="btn btn-danger" 
                                       onclick="return confirm('Yakin ingin menghapus data mahasiswa <?php echo htmlspecialchars($row['nama']); ?>?')">
                                        🗑️ Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                    <h3>Belum ada data mahasiswa</h3>
                    <p>Silakan tambahkan data mahasiswa baru menggunakan form di atas</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>