<?php
session_start();
include_once '../controller/c_denda.php';

// Proteksi: Ambil ID user dari session atau gunakan ID default (3) untuk testing
if (!isset($_SESSION['id_anggota'])) {
    $id_user_login = 3; 
} else {
    $id_user_login = $_SESSION['id_anggota'];
}

// --- 1. FUNGSI PROSES PENGEMBALIAN BUKU ---
if (isset($_POST['proses_kembali'])) {
    $id_transaksi = $_POST['id_transaksi'];
    $tgl_kembali = $_POST['tgl_kembali'];
    $catatan = $_POST['catatan'];

    // Simpan ke tabel pengembalian
    $sqlKembali = "INSERT INTO pengembalian (id_transaksi, tanggal_kembali, catatan) 
                   VALUES ('$id_transaksi', '$tgl_kembali', '$catatan')";
    
    if ($conn->query($sqlKembali)) {
        // Update status peminjaman agar buku tidak muncul lagi di pilihan form
        $conn->query("UPDATE peminjaman SET status = 'dikembalikan' WHERE id_peminjaman = '$id_transaksi'");
        
        // Pengalihan kembali ke halaman yang sama (Refresh)
        echo "<script>
                alert('Buku berhasil dikembalikan!');
                window.location.href='denda_user.php'; 
              </script>";
    } else {
        echo "<script>alert('Gagal memproses pengembalian.');</script>";
    }
}

// --- 2. FUNGSI PROSES BAYAR DENDA ---
if (isset($_POST['proses_bayar'])) {
    $id_denda = $_POST['id_denda'];
    $tgl_sekarang = date('Y-m-d');

    // Update status denda menjadi lunas
    $sqlBayar = "UPDATE denda SET status_pembayaran = 'lunas', tanggal_bayar = '$tgl_sekarang' 
                 WHERE id_denda = '$id_denda' AND id_anggota = '$id_user_login'";
    
    if ($conn->query($sqlBayar)) {
        echo "<script>alert('Pembayaran Berhasil! Dana denda telah diterima.'); window.location='denda_user.php';</script>";
    } else {
        echo "<script>alert('Gagal memproses pembayaran.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Denda & Bayar</title>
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
                <li class="nav-item"><a class="nav-link" href="dasboard_user.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="daftar_buku_user.php">Daftar Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="peminjaman_user.php">Peminjaman</a></li>
                <li class="nav-item"><a class="nav-link active" href="denda_user.php">Denda & Kembali</a></li>
                <li class="nav-item"><a class="nav-link" href="c_logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
<div class="container">
    <h2 class="fw-bold mb-4">Informasi Transaksi Saya</h2>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3 text-secondary">Tunggakan Denda</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light text-uppercase small text-secondary">
                            <tr>
                                <th>Buku</th>
                                <th>Terlambat</th>
                                <th>Total Denda</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Query denda personal yang belum lunas
                            $qDendaUser = "SELECT d.id_denda, b.judul, d.jumlah_hari_terlambat, d.total_denda 
                                           FROM denda d 
                                           JOIN pengembalian pg ON d.id_pengembalian = pg.id_pengembalian
                                           JOIN peminjaman p ON pg.id_transaksi = p.id_peminjaman
                                           JOIN buku b ON p.id_buku = b.id_buku
                                           WHERE d.id_anggota = '$id_user_login' AND d.status_pembayaran = 'belum_bayar'";
                            $resDendaUser = $conn->query($qDendaUser);

                            if($resDendaUser && $resDendaUser->num_rows > 0): 
                                while($row = $resDendaUser->fetch_assoc()): ?>
                                    <tr>
                                        <td class="fw-bold"><?= $row['judul']; ?></td>
                                        <td><?= $row['jumlah_hari_terlambat']; ?> Hari</td>
                                        <td class="text-danger fw-bold">Rp <?= number_format($row['total_denda'], 0, ',', '.'); ?></td>
                                        <td>
                                            <form action="" method="POST" onsubmit="return confirm('Bayar denda ini sekarang?')">
                                                <input type="hidden" name="id_denda" value="<?= $row['id_denda']; ?>">
                                                <button type="submit" name="proses_bayar" class="btn btn-sm btn-success fw-bold px-3">Bayar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; 
                            else: ?>
                                <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada tunggakan denda.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3 text-secondary">Riwayat Peminjaman</h5>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead class="text-muted small">
                            <tr>
                                <th>Judul Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $qRiwayat = "SELECT b.judul, p.tanggal_pinjam, p.status 
                                         FROM peminjaman p 
                                         JOIN buku b ON p.id_buku = b.id_buku 
                                         WHERE p.id_anggota = '$id_user_login'
                                         ORDER BY p.tanggal_pinjam DESC";
                            $resRiwayat = $conn->query($qRiwayat);
                            while($r = $resRiwayat->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= $r['judul']; ?></td>
                                <td><?= date('d M Y', strtotime($r['tanggal_pinjam'])); ?></td>
                                <td><span class="badge <?= $r['status'] == 'dipinjam' ? 'bg-primary' : 'bg-success'; ?>"><?= ucfirst($r['status']); ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-4">Kembalikan Buku</h5>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Pilih Buku Anda</label>
                        <select name="id_transaksi" class="form-select" required>
                            <option value="" disabled selected>Pilih...</option>
                            <?php
                            // Hanya tampilkan buku yang sedang dipinjam oleh user ini
                            $qAktif = "SELECT p.id_peminjaman, b.judul FROM peminjaman p 
                                       JOIN buku b ON p.id_buku = b.id_buku 
                                       WHERE p.id_anggota = '$id_user_login' AND p.status = 'dipinjam'";
                            $resAktif = $conn->query($qAktif);
                            while($p = $resAktif->fetch_assoc()) {
                                echo "<option value='".$p['id_peminjaman']."'>".$p['judul']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Tanggal Kembali</label>
                        <input type="date" name="tgl_kembali" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Kondisi buku..."></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="proses_kembali" class="btn btn-primary fw-bold py-2 shadow-sm">Kirim Pengembalian</button>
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