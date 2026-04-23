<?php
session_start();
include_once '../models/m_koneksi.php';

// Proteksi: Ambil ID user dari session. Jika tidak ada, gunakan ID default untuk testing
if (!isset($_SESSION['id_anggota'])) {
    $id_user_login = 3; // Contoh ID Citra Dewi dari database
} else {
    $id_user_login = $_SESSION['id_anggota'];
}

$tglSekarang = date('Y-m-d');

// 1. Hitung Total Stok Buku yang pernah/sedang dipinjam oleh user ini
$qTotalKoleksiUser = $conn->query("SELECT COUNT(id_buku) as total FROM peminjaman 
                                   WHERE id_anggota = '$id_user_login'");
$totalKoleksiUser = $qTotalKoleksiUser->fetch_assoc()['total'] ?? 0;

// 2. Hitung Peminjaman yang Sedang Dipinjam (status 'dipinjam') oleh user ini
$qPinjamAktif = $conn->query("SELECT COUNT(*) as total FROM peminjaman 
                             WHERE status = 'dipinjam' AND id_anggota = '$id_user_login'");
$pinjamAktif = $qPinjamAktif->fetch_assoc()['total'] ?? 0;

// 3. Hitung Jumlah Terlambat milik user ini (status 'dipinjam' & melewati jatuh tempo)
$qTerlambat = $conn->query("SELECT COUNT(*) as total FROM peminjaman 
                            WHERE status = 'dipinjam' 
                            AND tanggal_jatuh_tempo < '$tglSekarang' 
                            AND id_anggota = '$id_user_login'");
$totalTerlambat = $qTerlambat->fetch_assoc()['total'] ?? 0;

// 4. Hitung Total Denda yang sudah dibayar (Lunas) oleh user ini
$qDendaLunas = $conn->query("SELECT SUM(total_denda) as total FROM denda 
                             WHERE status_pembayaran = 'lunas' 
                             AND id_anggota = '$id_user_login'");
$dendaLunas = $qDendaLunas->fetch_assoc()['total'] ?? 0;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Dashboard Personal</title>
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
                <li class="nav-item"><a class="nav-link active" href="dashboard_user.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="daftar_buku_user.php">Daftar Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="peminjaman_user.php">Peminjaman</a></li>
                <li class="nav-item"><a class="nav-link" href="denda_user.php">Denda & Kembali</a></li>
                <li class="nav-item"><a class="nav-link" href="c_logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Ringkasan Aktivitas Saya</h2>
            <p class="text-muted">Selamat datang kembali! Berikut adalah status peminjaman Anda.</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="card shadow-sm p-3 border-0">
                <div class="card-body text-center">
                    <h6 class="text-uppercase text-muted small">Total Pinjam</h6>
                    <h3 class="fw-bold m-0"><?= $totalKoleksiUser; ?> <small class="fs-6 text-muted">Buku</small></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3 border-start border-primary border-4 border-0">
                <div class="card-body text-center">
                    <h6 class="text-uppercase text-muted small">Sedang Dipinjam</h6>
                    <h3 class="fw-bold m-0 text-primary"><?= $pinjamAktif; ?></h3>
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
                    <h6 class="text-uppercase text-muted small">Denda Terbayar</h6>
                    <h3 class="fw-bold m-0 text-success">Rp <?= number_format($dendaLunas, 0, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>
</main>

<footer class="py-4 bg-white border-top mt-5">
    <div class="container text-center">
        <span class="text-muted small">&copy; <?= date('Y'); ?> E-Perpus Digital - Personal Dashboard</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>