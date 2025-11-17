<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // bukan POST → redirect ke tabel
    header("Location: tabeldata.php");
    exit;
}

// ambil & sanitasi (fallback bila tidak ada)
$id_barang  = isset($_POST['id_barang']) ? intval($_POST['id_barang']) : 0;
$nama       = isset($_POST['nama_barang']) ? mysqli_real_escape_string($koneksi, trim($_POST['nama_barang'])) : '';
$kategori   = isset($_POST['kategori']) ? mysqli_real_escape_string($koneksi, trim($_POST['kategori'])) : '';
$stok       = isset($_POST['stok']) ? intval($_POST['stok']) : 0;
$harga      = isset($_POST['harga']) ? intval($_POST['harga']) : 0;
$supplier   = isset($_POST['supplier']) ? mysqli_real_escape_string($koneksi, trim($_POST['supplier'])) : '';

// cek lengkap
$errors = [];
if ($id_barang <= 0) $errors[] = "ID barang tidak valid.";
if ($nama === '') $errors[] = "Nama barang wajib diisi.";
if ($kategori === '') $errors[] = "Kategori wajib diisi.";
if ($stok < 0) $errors[] = "Stok tidak valid.";
if ($harga < 0) $errors[] = "Harga tidak valid.";

if (!empty($errors)) {
    echo "<h3>Error saat update:</h3><ul>";
    foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>";
    echo "</ul><p><a href='tabeldata.php'>Kembali</a></p>";
    exit;
}

// lakukan UPDATE
$query = "UPDATE data_barang SET
            nama_barang = '$nama',
            kategori = '$kategori',
            stok = $stok,
            harga = $harga,
            supplier = '$supplier'
          WHERE id_barang = $id_barang";

$result = mysqli_query($koneksi, $query);

if ($result) {
    header("Location: tabeldata.php");
    exit;
} else {
    echo "Gagal update: " . mysqli_error($koneksi) . "<br><a href='tabeldata.php'>Kembali</a>";
    exit;
}
?>
