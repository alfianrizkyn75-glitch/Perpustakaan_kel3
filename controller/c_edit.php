<?php
include_once '../models/m_koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type'];
    $id = $_POST['id'];
    
    if ($type == 'update') {
        $judul     = $_POST['judul'];
        $pengarang = $_POST['penulis'];
        $kategori  = $_POST['kategori'];
        $stok      = $_POST['stok'];

        // Query Update ke Database
        $query = "UPDATE buku SET 
                    judul='$judul', 
                    pengarang='$pengarang', 
                    kategori='$kategori', 
                    stok='$stok', 
                    isbn='$isbn' 
                  WHERE id='$id'";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Data buku berhasil diperbarui!'); window.location='../views/buku.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>