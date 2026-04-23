<?php
include_once '../controller/c_buku.php';

$id = $_GET['id'] ?? null;
$data = null;

if ($id) {
    // Ambil data lama jika sedang mode Edit
    $res = $conn->query("SELECT * FROM buku WHERE id_buku = '$id'");
    $data = $res->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 600px;">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><?= $id ? 'Edit Data Buku' : 'Tambah Buku Baru'; ?></h5>
        </div>
        <div class="card-body p-4">
            <form action="c_buku.php" method="POST">
                <input type="hidden" name="id_buku" value="<?= $data['id_buku'] ?? ''; ?>">
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" value="<?= $data['judul'] ?? ''; ?>" required>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label fw-bold">Pengarang</label>
                        <input type="text" name="penulis" class="form-control" value="<?= $data['penulis'] ?? ''; ?>" required>
                    </div>
                    <div class="col">
                        <label class="form-label fw-bold">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" value="<?= $data['penerbit'] ?? ''; ?>">
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col">
                        <label class="form-label fw-bold">Tahun</label>
                        <input type="number" name="tahun_terbit" class="form-control" value="<?= $data['tahun_terbit'] ?? ''; ?>">
                    </div>
                    <div class="col">
                        <label class="form-label fw-bold">Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $data['stok'] ?? '0'; ?>">
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="daftar_buku.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" name="simpan" class="btn btn-primary px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>