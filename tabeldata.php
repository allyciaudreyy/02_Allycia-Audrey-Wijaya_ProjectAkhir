<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'koneksi.php';
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Barang | Sinar Kencana</title>
  <link rel="stylesheet" href="loginreg.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5 table-wrapper">
  <h2 class="text-center mb-4">Data Barang - Sinar Kencana</h2>

  <div class="top-action">
    <a href="tambah.php" class="btn btn-add">Tambah Barang</a>
    <a href="landing.php" class="btn btn-logout">Logout</a>
  </div>

  <table class="table table-striped table-bordered text-center custom-table">

    <thead class="table-info">
      <tr>
        <th>ID</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Stok</th>
        <th>Harga</th>
        <th>Supplier</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>

<?php
      $query = "SELECT * FROM data_barang";
      $result = mysqli_query($koneksi, $query);

      if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
          echo "<tr>
        <td>{$row['id_barang']}</td>
        <td>{$row['nama_barang']}</td>
        <td>{$row['kategori']}</td>
        <td>{$row['stok']}</td>
        <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
        <td>{$row['supplier']}</td>
        <td>
            <a href='edit.php?id_barang={$row['id_barang']}' class='btn btn-edit'>Edit</a>
            <a href='delete.php?id_barang={$row['id_barang']}' class='btn btn-delete'>Hapus</a>

 </td>
      </tr>";

        }
      } else {
        echo "<tr><td colspan='7'>Belum ada data barang.</td></tr>";
      }
      ?>
    </tbody>
  </table>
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