<?php
include 'koneksi.php';

if (isset($_GET['id_barang'])) {
    $id_barang = intval($_GET['id_barang']);

    $query = "DELETE FROM data_barang WHERE id_barang = $id_barang";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: tabeldata.php");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
        exit;
    }
} else {
    echo "ID barang tidak ditemukan!";
}
?>
