<?php
include_once '../models/m_koneksi.php';

$register_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register_username'])) {

    $username = htmlspecialchars(trim($_POST['register_username']));
    $email = htmlspecialchars(trim($_POST['register_email']));
    $password = $_POST['register_password'];

    // Validasi sederhana
    if (empty($username) || empty($email) || empty($password)) {
        $register_error = "Semua field wajib diisi!";
    } else {

        // Cek apakah username/email sudah ada
        $cek = $conn->prepare("SELECT id_anggota FROM anggota WHERE username = ? OR email = ?");
        $cek->bind_param("ss", $username, $email);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $register_error = "Username atau Email sudah digunakan!";
        } else {

            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO anggota (username, email, password) VALUES (?, ?, ?)");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("sss", $username, $email, $hashed_password);
 
            

            if ($stmt->execute()) {
                echo "<script>alert('Registrasi berhasil!'); window.location='login.php';</script>";
            } else {
                $register_error = "Terjadi kesalahan!";
            }

            $stmt->close();
        }

        $cek->close();
    }
}
?>