<?php
include 'koneksi.php';

// cek id_barang dikirim
if (!isset($_GET['id_barang'])) {
    echo "ID barang tidak ditemukan!";
    exit;
}

$id_barang = intval($_GET['id_barang']);

$query = "SELECT * FROM data_barang WHERE id_barang = $id_barang";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data barang tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Edit Data Barang</title>

  <link rel="stylesheet" href="loginreg.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="p-4">
  <div class="container" style="max-width:700px">
    <h2 class="mb-3">Edit Data Barang</h2>

    <form action="update.php" method="post" class="card p-3">
      <input type="hidden" name="id_barang" value="<?php echo htmlspecialchars($data['id_barang']); ?>">

      <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control" required value="<?php echo htmlspecialchars($data['nama_barang']); ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" class="form-control" required value="<?php echo htmlspecialchars($data['kategori']); ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" min="0" required value="<?php echo htmlspecialchars($data['stok']); ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="harga" class="form-control" min="0" required value="<?php echo htmlspecialchars($data['harga']); ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Supplier</label>
        <input type="text" name="supplier" class="form-control" value="<?php echo htmlspecialchars($data['supplier']); ?>">
      </div>

      <div class="text-end">
        <a href="tabeldata.php" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      </div>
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
