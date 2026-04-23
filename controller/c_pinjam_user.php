<?php
include_once '../models/m_koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_pinjam'])) {
    $id_anggota = $_POST['id_anggota'];
    $id_buku    = $_POST['id_buku'];
    $tgl_pinjam = $_POST['tgl_pinjam'];

    // Hitung Jatuh Tempo otomatis +7 hari
    $tgl_jatuh_tempo = date('Y-m-d', strtotime($tgl_pinjam . ' + 7 days'));

    $conn->begin_transaction();
    try {
        // Simpan ke tabel peminjaman
        $sqlPinjam = "INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, tanggal_jatuh_tempo, status) 
                      VALUES ('$id_anggota', '$id_buku', '$tgl_pinjam', '$tgl_jatuh_tempo', 'dipinjam')";
        $conn->query($sqlPinjam);

        // Kurangi stok buku
        $sqlUpdateStok = "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'";
        $conn->query($sqlUpdateStok);

        $conn->commit();
        echo "<script>alert('Peminjaman berhasil dicatat!'); window.location.href='peminjaman_user.php';</script>";
    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Gagal: " . $conn->error . "');</script>";
    }
}

// --- AMBIL DATA UNTUK TAMPILAN ---
// 1. Ambil data Anggota untuk dropdown
$queryAnggota = "SELECT id_anggota, username, nis FROM anggota ORDER BY username ASC";
$resAnggota = $conn->query($queryAnggota);

// 2. Ambil data Buku untuk dropdown (hanya yang stoknya > 0)
$queryBuku = "SELECT id_buku, judul, stok FROM buku WHERE stok > 0 ORDER BY judul ASC";
$resBuku = $conn->query($queryBuku);

// 3. Ambil data Peminjaman Aktif
$queryPinjam = "SELECT p.id_peminjaman, a.username, b.judul, p.tanggal_jatuh_tempo 
                FROM peminjaman p
                JOIN anggota a ON p.id_anggota = a.id_anggota
                JOIN buku b ON p.id_buku = b.id_buku
                WHERE p.status = 'dipinjam'
                ORDER BY p.real_time DESC";
$resPinjam = $conn->query($queryPinjam);
?>