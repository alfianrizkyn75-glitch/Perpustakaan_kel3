<?php
session_start();
include_once '../models/m_login.php';
include_once '../models/m_koneksi.php';
// Pastikan $conn sudah di-include di sini atau dari file koneksi

$username = $_POST['username'] ;
$password = $_POST['password'] ;

$user = new m_login();

try {
    if (isset($_POST['login'])) {
        $result = $user->login_user($username, $password, $conn);

        if ($result) {
            // Simpan data ke session biar gak ilang pas pindah halaman
            $_SESSION['user'] = $result['username'];
            $_SESSION['role'] = $result['role'];

            if ($result['role'] === 'admin') {
                echo "<script>
            alert('login berhasil');
          </script>";
          header("Location: ../view/dashboard.php");
            } elseif ($result['role'] === 'user') {
                header("Location: ../view/dasboard_user.php");
            } else {
                echo "<script>
            alert('Username atau Password Salah!');
            window.location.href='../view/login.php';
          </script>";
            }
            exit(); 
        } else {
          echo "<script>
            alert('Username atau Password Salah!');
            window.location.href='../view/login.php';
          </script>";
        }
    }
} catch (Exception $te) {
    echo "Error: " . $te->getMessage();
}
?>