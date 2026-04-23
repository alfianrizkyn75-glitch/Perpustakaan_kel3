<?php
include_once '../controller/c_pengembalian.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Daftar Pengembalian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">E-PERPUS</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="daftar_buku.php">daftar buku</a></li>
                <li class="nav-item"><a class="nav-link" href="peminjaman.php">Peminjaman</a></li>
                <li class="nav-item"><a class="nav-link active" href="daftar_pengembalian.php">daftar pengembalian</a></li>
                <li class="nav-item"><a class="nav-link" href="denda.php">Denda & kembali</a></li>
                <li class="nav-item"><a class="nav-link" href="c_logout.php">logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Daftar Pengembalian Buku</h2>
            <p class="text-muted">Riwayat buku yang telah dikembalikan oleh anggota.</p>
        </div>
        <a href="denda.php" class="btn btn-primary shadow-sm">Input Pengembalian Baru</a>
    </div>

    <div class="card border-0 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr class="small text-uppercase text-secondary">
                        <th>ID Kembali</th>
                        <th>Nama Anggota</th>
                        <th>Judul Buku</th>
                        <th>Tgl Kembali</th>
                        <th>Terlambat</th>
                        <th>Denda</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($resKembali && $resKembali->num_rows > 0): ?>
                        <?php while($row = $resKembali->fetch_assoc()): ?>
                            <tr>
                                <td class="text-muted">#KB-<?= $row['id_pengembalian']; ?></td>
                                <td class="fw-bold"><?= $row['username']; ?></td>
                                <td><?= $row['judul']; ?></td>
                                <td><?= date('d M Y', strtotime($row['tanggal_kembali'])); ?></td>
                                <td>
                                    <?php if($row['keterlambatan'] > 0): ?>
                                        <span class="text-danger"><?= $row['keterlambatan']; ?> Hari</span>
                                    <?php else: ?>
                                        <span class="text-success">Tepat Waktu</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold <?= $row['denda_total'] > 0 ? 'text-danger' : 'text-muted'; ?>">
                                    Rp <?= number_format($row['denda_total'], 0, ',', '.'); ?>
                                </td>
                                <td class="small text-muted"><?= $row['catatan'] ?: '-'; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data pengembalian.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>