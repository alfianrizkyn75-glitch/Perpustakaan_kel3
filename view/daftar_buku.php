<?php
include_once '../controller/c_buku.php';

$query = "SELECT * FROM buku";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus </title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <!-- Custom CSS dari folder assets -->
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">PERPUS</a>
        
        <!-- Burger Icon (Bootstrap Default) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="daftar_buku.php">daftar Buku</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="peminjaman.php">Peminjaman</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="daftar_pengembalian.php">Daftar pengembalian</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="denda.php">Denda & Kembali</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="c_logout.php">logout</a>
                </li>

                
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0 fw-bold">Daftar Koleksi Buku</h2>
        <a href="edit_buku.php" class="btn btn-primary">+ Tambah Buku</a>
    </div>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>NO</th>
                            <th>JUDUL BUKU</th>
                            <th>PENGARANG</th>
                            <th>PENERBIT</th>
                            <th>TAHUN</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = $result->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="fw-bold"><?= $row['judul']; ?></td>
                                <td><?= $row['penulis']; ?></td>
                                <td><?= $row['penerbit']; ?></td>
                                <td><?= $row['tahun_terbit']; ?></td>
                                <td class="text-center">
    <a href="edit_buku.php?id=<?= $row['id_buku']; ?>" class="btn btn-sm btn-outline-warning">Edit</a>
    
    <a href="daftar_buku.php?aksi=hapus&id=<?= $row['id_buku']; ?>" 
       class="btn btn-sm btn-outline-danger" 
       onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">Hapus</a>
</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>