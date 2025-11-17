<?php
include "koneksi.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang = $_POST['nama_barang'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $stok = $_POST['stok'] ?? 0;
    $harga = $_POST['harga'] ?? 0;
    $supplier = $_POST['supplier'] ?? '';

    if (!empty($nama_barang) && !empty($kategori)) {
        $query = "INSERT INTO data_barang (nama_barang, kategori, stok, harga, supplier)
                  VALUES ('$nama_barang', '$kategori', '$stok', '$harga', '$supplier')";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            header("Location: tabeldata.php");
            exit;
        } else {
            $error_message = "Gagal menambahkan data: " . mysqli_error($koneksi);
        }
    } else {
        $error_message = "Nama dan kategori wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah</title>
    
    <link rel="stylesheet" href="loginreg.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
   <div class="form-wrapper">
    <h2>Penambahan Data Barang</h2>
    <p>Silahkan memasukkan data barang</p>

    <form action="" method="POST" class="styled-form">

        <div class="input-group">
    <label>Nama</label>
    <input type="text" name="nama_barang" required>
        </div>

        <div class="input-group">
            <label>Kategori</label>
            <input type="text" name="kategori">
        </div>

        <div class="input-group">
            <label>Stok</label>
            <input type="number" name="stok">
        </div>

        <div class="input-group">
            <label>Harga</label>
            <input type="number" name="harga">
        </div>

        <div class="input-group">
            <label>Supplier</label>
            <input type="text" name="supplier">
        </div>

        <button type="submit" class="btn-submit">Save</button>

    </form>
</div>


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
