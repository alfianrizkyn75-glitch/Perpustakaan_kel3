<?php
include_once '../models/m_koneksi.php';

// 1. Hitung Total Koleksi Buku (SUM stok)
$qTotalBuku = $conn->query("SELECT SUM(stok) as total FROM buku");
$totalBuku = $qTotalBuku->fetch_assoc()['total'] ?? 0;

// 2. Hitung Peminjaman yang Sedang Dipinjam (status 'dipinjam')
$qPinjamAktif = $conn->query("SELECT COUNT(*) as total FROM peminjaman WHERE status = 'dipinjam'");
$pinjamAktif = $qPinjamAktif->fetch_assoc()['total'] ?? 0;

// 3. Hitung Jumlah Terlambat (status 'dipinjam' dan melewati jatuh tempo hari ini)
$tglSekarang = date('Y-m-d');
$qTerlambat = $conn->query("SELECT COUNT(*) as total FROM peminjaman WHERE status = 'dipinjam' AND tanggal_jatuh_tempo < '$tglSekarang'");
$totalTerlambat = $qTerlambat->fetch_assoc()['total'] ?? 0;

// 4. Hitung Total Denda Masuk (status 'lunas')
$qDendaMasuk = $conn->query("SELECT SUM(total_denda) as total FROM denda WHERE status_pembayaran = 'lunas'");
$dendaMasuk = $qDendaMasuk->fetch_assoc()['total'] ?? 0;

// 5. Ambil data Peminjaman Terakhir untuk Tabel
$qRecent = "SELECT a.username, b.judul, p.tanggal_pinjam, p.tanggal_jatuh_tempo, p.status 
            FROM peminjaman p
            JOIN anggota a ON p.id_anggota = a.id_anggota
            JOIN buku b ON p.id_buku = b.id_buku
            ORDER BY p.real_time DESC LIMIT 5";
$resRecent = $conn->query($qRecent);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">PERPUS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="daftar_buku.php">daftar Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="peminjaman.php">Peminjaman</a></li>
                <li class="nav-item"><a class="nav-link" href="daftar_pengembalian.php">Daftar pengembalian</a></li>
                <li class="nav-item"><a class="nav-link" href="denda.php">Denda & Kembali</a></li>
                <li class="nav-item"><a class="nav-link text-danger fw-bold" href="c_logout.php" onclick="return confirm('Yakin ingin keluar?')">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
<div class="container">
    <div class="row mb-4">
        <div class="col-12 text-center text-md-start">
            <h2 class="fw-bold">Perpustakaan Ceria</h2>
            <p class="text-muted">Selamat datang kembali, Admin Perpustakaan.</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="card shadow-sm p-3 border-0">
                <div class="card-body text-center">
                    <h6 class="text-uppercase text-muted small">Total Koleksi</h6>
                    <h3 class="fw-bold m-0"><?= number_format($totalBuku); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm p-3 border-start border-primary border-4 border-0">
                <div class="card-body text-center">
                    <h6 class="text-uppercase text-muted small">Sedang Dipinjam</h6>
                    <h3 class="fw-bold m-0"><?= $pinjamAktif; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm p-3 border-start border-warning border-4 border-0">
                <div class="card-body text-center">
                    <h6 class="text-uppercase text-muted small">Terlambat</h6>
                    <h3 class="fw-bold m-0 text-warning"><?= $totalTerlambat; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm p-3 border-start border-success border-4 border-0">
                <div class="card-body text-center">
                    <h6 class="text-uppercase text-muted small">Denda Masuk</h6>
                    <h3 class="fw-bold m-0 text-success">Rp <?= number_format($dendaMasuk / 1000, 1); ?>k</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3">Peminjaman Terakhir</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Siswa</th>
                                <th>Judul Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($resRecent && $resRecent->num_rows > 0): ?>
                                <?php while($row = $resRecent->fetch_assoc()): ?>
                                    <tr>
                                        <td class="fw-bold"><?= $row['username']; ?></td>
                                        <td><?= $row['judul']; ?></td>
                                        <td><?= date('d M Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                        <td>
                                            <?php if($row['status'] == 'dipinjam'): ?>
                                                <?php if($row['tanggal_jatuh_tempo'] < $tglSekarang): ?>
                                                    <span class="badge bg-danger-subtle text-danger">Terlambat</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success-subtle text-success">Aktif</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary text-capitalize"><?= $row['status']; ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada aktivitas peminjaman.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</main>

<footer class="py-4 bg-white border-top mt-5">
    <div class="container text-center">
        <span class="text-muted small">&copy; <?= date('Y'); ?> E-Perpus Digital - MVC Bootstrap Layout</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>