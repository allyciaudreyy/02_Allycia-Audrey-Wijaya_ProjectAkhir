<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM register WHERE username='$username'";
    $result = mysqli_query($koneksi, $query);
    $user = mysqli_fetch_assoc($result);

    if($user && $password == $user['password']){
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama'];
        header("Location: tabeldata.php");
        exit;
    } else {
        echo "<script>alert('Username atau password salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login | Sinar Kencana</title>
    <link rel="stylesheet" href="loginreg.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    <div class="auth-container">
    <h2>Login</h2>

    <form method="POST">

        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required placeholder="Masukkan username">
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required placeholder="Masukkan password">
        </div>

        <button type="submit" name="login" class="btn-submit">Login</button>

        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </form>
</div>

<!-- FOOTER -->
<footer class="footer-custom">
    <div class="container">
        <p>© 2025 Toko Sinar Kencana. All Rights Reserved.</p>
        <p class="footer-links">
            <a href="landing.php">Home</a> |
            <a href="about.php">About Us</a> |
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
