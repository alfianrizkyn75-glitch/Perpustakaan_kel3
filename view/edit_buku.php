<?php
include_once '../controller/c_buku.php'; 

$id = $_GET['id'] ?? null;
$data = null;

if ($id) {
    // Ambil data buku untuk diedit
    $res = $conn->query("SELECT * FROM buku WHERE id_buku = '$id'");
    $data = $res->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $id ? 'Edit' : 'Tambah'; ?> Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><?= $id ? 'Update Data' : 'Input Baru'; ?> Buku</h5>
        </div>
        <div class="card-body">
            <form action="../controller/c_buku.php" method="POST">
                <input type="hidden" name="id_buku" value="<?= $data['id_buku'] ?? ''; ?>">
                
                <div class="mb-3">
                    <label class="form-label">JUDUL BUKU</label>
                    <input type="text" name="judul" class="form-control" value="<?= $data['judul'] ?? ''; ?>" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">PENGARANG</label>
                        <input type="text" name="penulis" class="form-control" value="<?= $data['penulis'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">PENERBIT</label>
                        <input type="text" name="penerbit" class="form-control" value="<?= $data['penerbit'] ?? ''; ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">TAHUN TERBIT</label>
                        <input type="number" name="tahun_terbit" class="form-control" value="<?= $data['tahun_terbit'] ?? ''; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">STOK</label>
                        <input type="number" name="stok" class="form-control" value="<?= $data['stok'] ?? '0'; ?>">
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="daftar_buku.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>