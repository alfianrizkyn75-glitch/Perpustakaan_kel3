<?php
//ERORR
class Koneksi {
    private $host     = "localhost";
    private $username = "root";
    private $password = ""; // Sesuaikan dengan password database Anda
    private $dbName   = "perpustakaan"; // Sesuai dengan dump SQL
    public  $conn;

    public function __construct() {
        try {
            // Memperbaiki parameter mysqli yang terputus
            $this->conn = new mysqli($this->host, $this->username, $this->password, $this->dbName);
            
            if ($this->conn->connect_error) {
                die("Koneksi gagal: " . $this->conn->connect_error);
            }
        } catch (Exception $e) {
            die("Terjadi kesalahan koneksi: " . $e->getMessage());
        }
    }

    // Fungsi SELECT untuk mengambil data seperti daftar anggota/buku
    public function select($sql) {
        $result = $this->conn->query($sql);
        return $result; // Mengembalikan object result agar bisa fetch_assoc di view
    }

    // Fungsi EXECUTE untuk INSERT (peminjaman), UPDATE (stok), DELETE
    public function execute($sql) {
        return $this->conn->query($sql);
    }

    public function sanitize($data) {
        return $this->conn->real_escape_string($data);
    }

    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

// Inisialisasi agar variabel $conn bisa langsung dipakai di peminjaman.php
$db = new Koneksi();
$conn = $db->conn; 
?>