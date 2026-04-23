<?php
include_once '../models/m_koneksi.php';

// Fungsi untuk menampilkan data sesuai database
// Query ini menggabungkan tabel pengembalian, peminjaman, anggota, dan buku
$queryTampil = "SELECT 
                    pg.id_pengembalian, 
                    p.id_peminjaman, 
                    a.username, 
                    b.judul, 
                    pg.tanggal_kembali, 
                    pg.keterlambatan, 
                    pg.denda_total, 
                    pg.catatan
                FROM pengembalian pg
                JOIN peminjaman p ON pg.id_transaksi = p.id_peminjaman
                JOIN anggota a ON p.id_anggota = a.id_anggota
                JOIN buku b ON p.id_buku = b.id_buku
                ORDER BY pg.real_time DESC";

$resKembali = $conn->query($queryTampil);
?>