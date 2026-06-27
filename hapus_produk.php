<?php
// hapus_produk.php

if (isset($_GET['id_produk'])) {
    $id_produk = $_GET['id_produk'];

    // Lakukan koneksi ke database atau file koneksi (misalnya, koneksi.php)
    require 'koneksi.php';

    // Lakukan penghapusan produk dari database
    $sql = "DELETE FROM produk WHERE id_produk = $id_produk";

    if ($conn->query($sql) === TRUE) {
        // Redirect ke halaman data_penjualan.php setelah penghapusan berhasil
        header("Location: data_penjualan.php");
        exit();
    } else {
        // Jika terjadi kesalahan saat menghapus
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}