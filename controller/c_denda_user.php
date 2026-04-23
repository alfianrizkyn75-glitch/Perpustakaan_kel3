<?php
include_once '../models/m_koneksi.php';

// --- 1. LOGIKA PROSES PENGEMBALIAN ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_kembali'])) {
    $id_transaksi = $_POST['id_transaksi'];
    $tgl_kembali = $_POST['tgl_kembali'];
    $catatan = $_POST['catatan'];

    // Ambil data peminjaman untuk cek jatuh tempo dan id_buku
    $qCek = "SELECT tanggal_jatuh_tempo, id_buku, id_anggota FROM peminjaman WHERE id_peminjaman = '$id_transaksi'";
    $dataPinjam = $conn->query($qCek)->fetch_assoc();
    
    $tgl_jt = $dataPinjam['tanggal_jatuh_tempo'];
    $id_buku = $dataPinjam['id_buku'];
    $id_anggota = $dataPinjam['id_anggota'];

    // Hitung selisih hari (keterlambatan)
    $awal = new DateTime($tgl_jt);
    $akhir = new DateTime($tgl_kembali);
    $selisih = $akhir->diff($awal);
    
    $hari_terlambat = 0;
    $total_denda = 0;
    if ($akhir > $awal) {
        $hari_terlambat = $selisih->days;
        $total_denda = $hari_terlambat * 2000; // Denda 2000/hari sesuai default DB
    }

    $conn->begin_transaction();
    try {
        // A. Update status peminjaman
        $conn->query("UPDATE peminjaman SET status = 'dikembalikan' WHERE id_peminjaman = '$id_transaksi'");

        // B. Tambah ke tabel pengembalian
        $sqlKembali = "INSERT INTO pengembalian (id_transaksi, tanggal_kembali, keterlambatan, denda_total, catatan) 
                       VALUES ('$id_transaksi', '$tgl_kembali', '$hari_terlambat', '$total_denda', '$catatan')";
        $conn->query($sqlKembali);
        $id_pengembalian = $conn->insert_id;

        // C. Jika ada denda, masukkan ke tabel denda
        if ($total_denda > 0) {
            $sqlDenda = "INSERT INTO denda (id_pengembalian, id_anggota, jumlah_hari_terlambat, total_denda, status_pembayaran) 
                         VALUES ('$id_pengembalian', '$id_anggota', '$hari_terlambat', '$total_denda', 'belum_bayar')";
            $conn->query($sqlDenda);
        }

        // D. Kembalikan stok buku
        $conn->query("UPDATE buku SET stok = stok + 1 WHERE id_buku = '$id_buku'");

        $conn->commit();
        echo "<script>alert('Buku berhasil dikembalikan!'); window.location.href='denda_user.php';</script>";
    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Gagal: " . $conn->error . "');</script>";
    }
}

// --- 2. LOGIKA PROSES BAYAR DENDA ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bayar_denda'])) {
    $id_denda = $_POST['id_denda'];
    $tgl_bayar = date('Y-m-d');
    
    $sqlBayar = "UPDATE denda SET status_pembayaran = 'lunas', tanggal_bayar = '$tgl_bayar' WHERE id_denda = '$id_denda'";
    if ($conn->query($sqlBayar)) {
        echo "<script>alert('Pembayaran denda berhasil!'); window.location.href='denda_user.php';</script>";
    }
}

// --- 3. AMBIL DATA UNTUK TAMPILAN ---
$queryDenda = "SELECT d.id_denda, d.id_pengembalian, a.username, b.judul, 
               d.jumlah_hari_terlambat, d.total_denda, p.id_peminjaman
               FROM denda d
               JOIN anggota a ON d.id_anggota = a.id_anggota
               JOIN pengembalian pg ON d.id_pengembalian = pg.id_pengembalian
               JOIN peminjaman p ON pg.id_transaksi = p.id_peminjaman
               JOIN buku b ON p.id_buku = b.id_buku
               WHERE d.status_pembayaran = 'belum_bayar'";
$resDenda = $conn->query($queryDenda);
?>