<?php
// ERORR
class m_login {

    public function getAll() {
        return mysqli_query($this->conn, "SELECT * FROM anggota");
    }

    public function getById($id) {
        // Username adalah string, jadi butuh tanda kutip
        $query = "SELECT * FROM anggota WHERE id_anggota = '$id'";
        return mysqli_fetch_assoc(mysqli_query($this->conn, $query));
    }
   
    public function create($id_anggota, $username, $nis, $kelas, $alamat, $email, $telepon, $password, $role) {
        $pass = password_verify($input_password, $password_database);
        // Perbaikan sintaks INSERT (tanpa WHERE)
        $sql = "INSERT INTO anggota (id_anggota, username, nis, kelas, alamat, email, telepon, password, role) 
                VALUES ('$id_anggota', '$username', '$nis', '$kelas', '$alamat', '$email', '$telepon', '$pass', '$role')";
        return mysqli_query($this->conn, $sql);
    }

    public function update($id, $username, $nis, $kelas, $alamat, $email, $telepon) {
        // Menghapus kolom yang tidak ada di database (jk, umur)
        $sql = "UPDATE anggota SET 
                username='$username', 
                nis='$nis', 
                kelas='$kelas', 
                alamat='$alamat', 
                email='$email', 
                telepon='$telepon' 
                WHERE id_anggota=$id";
        return mysqli_query($this->conn, $sql);
    }

    public function delete($id) {
        // Tabel yang benar adalah anggota, kolomnya id_anggota
        return mysqli_query($this->conn, "DELETE FROM anggota WHERE id_anggota=$id");
    }
   function login_user($username, $password, $conn) {
    $username = mysqli_real_escape_string($conn, $username);
    // Kita ambil user yang usernamenya cocok
    $query = "SELECT * FROM anggota WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if ($data = mysqli_fetch_assoc($result)) {
        // BANDINGKAN LANGSUNG (Tanpa Hash)
        if ($password == $data['password']) {
            return $data; // Password cocok, balikin semua data user
        }
    }
    
    return false; // User gak ketemu atau pass salah
}
}   

?>