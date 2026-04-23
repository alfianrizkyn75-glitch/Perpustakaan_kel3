<?php
 include_once '../controller/c_pinjam.php';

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

            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Transaksi Peminjaman</h2>
            <p class="text-muted">Input data peminjaman buku baru untuk anggota.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-4">Form Pinjam</h5>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Nama Peminjam</label>
                        <select name="id_anggota" class="form-select shadow-sm" required>
                            <option value="" selected disabled>Pilih Anggota...</option>
                            <?php while($row = $resAnggota->fetch_assoc()): ?>
                                <option value="<?= $row['id_anggota']; ?>">
                                    <?= $row['username']; ?> (<?= $row['nis']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Buku yang Dipinjam</label>
                        <select name="id_buku" class="form-select shadow-sm" required>
                            <option value="" selected disabled>Pilih Buku...</option>
                            <?php while($row = $resBuku->fetch_assoc()): ?>
                                <option value="<?= $row['id_buku']; ?>">
                                    <?= $row['judul']; ?> (Stok: <?= $row['stok']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Tanggal Pinjam</label>
                        <input type="date" name="tgl_pinjam" class="form-control shadow-sm" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="proses_pinjam" class="btn btn-primary fw-bold py-2 shadow-sm">Proses Peminjaman</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h5 class="fw-bold mb-4">Peminjaman Sedang Berjalan</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr class="small text-uppercase text-secondary">
                                <th>ID</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Jatuh Tempo</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($resPinjam->num_rows > 0): ?>
                                <?php while($row = $resPinjam->fetch_assoc()): ?>
                                    <tr>
                                        <td class="text-muted">#PJ-<?= $row['id_peminjaman']; ?></td>
                                        <td class="fw-bold"><?= $row['username']; ?></td>
                                        <td><?= $row['judul']; ?></td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <?= date('d M Y', strtotime($row['tanggal_jatuh_tempo'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-info">Detail</button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Tidak ada peminjaman aktif.</td>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>