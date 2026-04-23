<?php
include_once '../models/m_koneksi.php';

// --- FUNGSI SIMPAN (TAMBAH/EDIT) ---
if (isset($_POST['simpan'])) {
    $id_buku      = $_POST['id_buku'];
    $judul        = $_POST['judul'];
    $penulis      = $_POST['penulis'];
    $penerbit     = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $stok         = $_POST['stok'];

    if (!empty($id_buku)) {
        $sql = "UPDATE buku SET judul='$judul', penulis='$penulis', penerbit='$penerbit', 
                tahun_terbit='$tahun_terbit', stok='$stok' WHERE id_buku='$id_buku'";
    } else {
        $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) 
                VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', '$stok')";
    }

    if ($conn->query($sql)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location.href='../view/daftar_buku.php';</script>";
    }
}

// Logika Hapus
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    
    // Pastikan menggunakan $conn dari m_koneksi.php
    $sql = "DELETE FROM buku WHERE id_buku = '$id'"; 
    
    if ($conn->query($sql)) {
        echo "<script>alert('Buku berhasil dihapus'); window.location.href='../view/daftar_buku.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
    exit; // Berhenti di sini agar tidak menjalankan kode di bawahnya
}

?>