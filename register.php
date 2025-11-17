<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Sinar Kencana</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">

    <!-- External CSS -->
    <link rel="stylesheet" href="loginreg.css">
</head>

<body>


<!-- AUTH FORM WRAPPER (FOR CENTERING) -->
<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh;">

    <div class="auth-container">

        <h2>Register Account</h2>

        <form method="POST" action="">
            
            <div class="input-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" required placeholder="Masukkan nama lengkap">
            </div>

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Masukkan username">
            </div>

            <div class="input-group">
                <label>No. Telepon</label>
                <input type="text" name="telepon" required placeholder="Masukkan no. telepon">
            </div>

            <div class="input-group">
                <label>Alamat Email</label>
                <input type="email" name="email" required placeholder="Masukkan email aktif">
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Masukkan password">
            </div>

            <button type="submit" name="register" class="btn-submit">Daftar</button>

            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>

        </form>
    </div>
</div>


<?php
include 'koneksi.php';

if (isset($_POST['register'])) {

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $telepon = $_POST['telepon'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "INSERT INTO register (nama, username, telepon, email, password)
              VALUES ('$nama', '$username', '$telepon', '$email', '$password')";

    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>alert('Registrasi anda berhasil! Silakan login.'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<footer class="footer-custom">
    <div class="container">
        <p>© 2025 Toko Sinar Kencana. All Rights Reserved.</p>
        <p class="footer-links">
            <a href="landing.php">Home</a> |
            <a href="about.php">About Us</a> |
        </p>
    </div>
</footer>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
