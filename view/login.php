<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login/Signup Form</title>
    <link rel="stylesheet" href="../assets/warna.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        .error-msg { color: red; text-align: center; margin-bottom: 10px; }
        .success-msg { color: green; text-align: center; margin-bottom: 10px; }
    </style>
</head>

<body>
<div class="container">

    <div class="form-box login">
        <!-- FIX: action ke login.php -->
        <form action="../controller/c_auth.php" method="POST"> 
            <h1>Login</h1>
            
            <?php //if ($login_error): ?>
                <p class="error-msg"><?php //echo $login_error; ?></p>                   
            <?php //endif; ?>

            <?php //if ($register_success): ?>
                <p class="success-msg"><?php //echo $register_success; ?></p>
            <?php //endif; ?>

            <div class="input-box">
                <input type="text" placeholder="username" name="username" required> 
                <i class='bx bxs-user'></i>
            </div>
            <div class="input-box">
                <input type="password" placeholder="Password" name="password" required> 
                <i class='bx bxs-lock-alt'></i>
            </div>

            <div class="forgot-link">
                <a href="#">Lupa Password?</a>
            </div>

            <button type="submit" class="btn" name="login">Login</button>

            <p>hubungi kami di bawah ini jika ada laporan bug😃</p>

            <div class="social-icons">
                <a href="#"><i class='bx bxl-gmail'></i></a>
                <a href="#"><i class='bx bxl-whatsapp'></i></a>
                <a href="#"><i class='bx bxl-instagram'></i></a>
            </div>
        </form>
    </div>
    
    <div class="form-box register">
        <form action="../controller/c_register.php" method="POST">
            <h1>Registration</h1>

            <?php //if ($register_error): ?>
                <p class="error-msg"><?php //echo $register_error; ?></p>
            <?php //endif; ?>
            
            <div class="input-box">
                <input type="text" placeholder="username" name="register_username" required>
                <i class='bx bxs-user'></i>
            </div>

            <div class="input-box">
                <input type="email" placeholder="Email" name="register_email" required>
                <i class='bx bxs-envelope'></i>
            </div>

            <div class="input-box">
                <input type="password" placeholder="Password" name="register_password" required>
                <i class='bx bxs-lock-alt'></i>
            </div>

            <button type="submit" class="btn">Register</button>
        </form>
    </div>

    <div class="toggle-box">
        <div class="toggle-panel toggle-left">
            <h1>welcome</h1>
            <p>belum punya akun?</p>
            <button class="btn register-btn">Register</button>
        </div>

        <div class="toggle-panel toggle-right">
            <h1>selamat datang kembali!</h1>
            <p>udah punya akun?</p>
            <button class="btn login-btn">Login</button>
        </div>
    </div>

</div>

<script src="login_from.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>