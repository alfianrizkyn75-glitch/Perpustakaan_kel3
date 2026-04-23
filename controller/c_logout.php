<?php
session_start();

// 1. Hapus semua data di session
$_SESSION = array();

// 2. Hapus cookie session di browser agar benar-benar bersih
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Hancurkan session
session_destroy();

// 4. Arahkan kembali ke halaman login atau utama
echo "<script>
        alert('Anda telah berhasil keluar.');
        window.location.href='login.php'; 
      </script>";
exit();
?>