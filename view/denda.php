<?php
include_once '../controller/c_denda.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus MVC - Manajemen Denda</title>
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
                <li class="nav-item"><a class="nav-link" href="daftar_buku.php">daftar Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="peminjaman.php">Peminjaman</a></li>
                <li class="nav-item"><a class="nav-link" href="daftar_pengembalian.php">daftar Pengembalian</a></li>
                <li class="nav-item"><a class="nav-link active" href="denda.php">Denda & Kembali</a></li>
                <li class="nav-item"><a class="nav-link" href="c_logout.php">logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
<div class="container">
    <h2 class="fw-bold mb-4">Manajemen Denda & Pengembalian</h2>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3 text-secondary">Daftar Tunggakan Denda</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light text-uppercase small text-secondary">
                            <tr>
                                <th>ID PINJAM</th>
                                <th>PEMINJAM</th>
                                <th>BUKU</th>
                                <th>TERLAMBAT</th>
                                <th>TOTAL DENDA</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($resDenda && $resDenda->num_rows > 0): ?>
                                <?php while($row = $resDenda->fetch_assoc()): ?>
                                    <tr>
                                        <td class="text-muted">#TRX<?= $row['id_peminjaman']; ?></td>
                                        <td class="fw-bold"><?= $row['username']; ?></td>
                                        <td><?= $row['judul']; ?></td>
                                        <td><?= $row['jumlah_hari_terlambat']; ?> Hari</td>
                                        <td class="text-danger fw-bold">Rp <?= number_format($row['total_denda'], 0, ',', '.'); ?></td>
                                        <td>
                                            <button class="btn btn-danger btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalBayar<?= $row['id_denda']; ?>">
                                                Bayar Denda
                                            </button>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="modalBayar<?= $row['id_denda']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="" method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold">Konfirmasi Pembayaran</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="id_denda" value="<?= $row['id_denda']; ?>">
                                                        <p>Apakah Anda yakin telah menerima pembayaran denda dari <b><?= $row['username']; ?></b> sebesar:</p>
                                                        <h3 class="text-danger fw-bold">Rp <?= number_format($row['total_denda'], 0, ',', '.'); ?></h3>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" name="bayar_denda" class="btn btn-success fw-bold">Lunaskan Denda</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Tidak ada denda yang perlu dibayar.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-4">Input Pengembalian</h5>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Pilih ID Peminjaman</label>
                        <select name="id_transaksi" class="form-select" required>
                            <option value="" disabled selected>Pilih Transaksi...</option>
                            <?php
                            $qAktif = "SELECT p.id_peminjaman, a.username FROM peminjaman p JOIN anggota a ON p.id_anggota = a.id_anggota WHERE p.status = 'dipinjam'";
                            $resAktif = $conn->query($qAktif);
                            while($p = $resAktif->fetch_assoc()) {
                                echo "<option value='".$p['id_peminjaman']."'>#TRX".$p['id_peminjaman']." - ".$p['username']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Tanggal Kembali</label>
                        <input type="date" name="tgl_kembali" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Catatan Kondisi</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Buku lengkap/rusak sedikit"></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="proses_kembali" class="btn btn-primary fw-bold py-2">Proses Pengembalian</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>