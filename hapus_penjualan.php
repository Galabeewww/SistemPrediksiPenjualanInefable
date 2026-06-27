<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action_penjualan']) && $_POST['action_penjualan'] == 'delete') {
    $id_penjualan = $_POST['id_penjualan'];

    // Hapus data dari database
    $sql = "DELETE FROM penjualan WHERE id_penjualan = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_penjualan);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Data penjualan berhasil dihapus.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gagal menghapus data penjualan.";
        $_SESSION['message_type'] = "danger";
    }

    $stmt->close();
    $conn->close();

    // Redirect ke halaman detail penjualan
    header("Location: detail_penjualan.php?id_produk=" . $_SESSION['id_produk']);
    exit();
} else {
    header("Location: index.php");
    exit();
}