<?php
// detail_penjualan.php

session_start(); // Pastikan session dimulai sebelum memeriksa $_SESSION

if (!isset($_GET['id_produk'])) {
    header("Location: index.php");
    exit();
}

$id_produk = $_GET['id_produk'];
$_SESSION['id_produk'] = $id_produk; // Simpan id_produk dalam session untuk digunakan nanti

// Perform database query to fetch all sales data for $id_produk
require 'koneksi.php';

$sql = "SELECT * FROM penjualan WHERE id_produk = $id_produk ORDER BY tahun";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penjualan</title>
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.0/font/bootstrap-icons.min.css"
        rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="card-header">
            <h3 class="card-title">Detail Penjualan Produk</h3>
            <div class="card-tools">
                <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'direktur') : ?>
                <a href="add_penjualan.php" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Tambah Data Penjualan
                </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (isset($_SESSION['message'])) : ?>
        <div class="alert alert-<?= $_SESSION['message_type'] ?> mt-2">
            <?= $_SESSION['message'] ?>
            <?php
                // Hapus pesan setelah ditampilkan
                unset($_SESSION['message']);
                unset($_SESSION['message_type']);
                ?>
        </div>
        <?php endif; ?>

        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>ID Penjualan</th>
                    <th>Periode</th>
                    <th>Tahun</th>
                    <th>Jumlah Penjualan</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id_penjualan"] . "</td>";
                        echo "<td>" . $row["periode"] . "</td>";
                        echo "<td>" . $row["tahun"] . "</td>";
                        echo "<td>" . $row["jmlh_penjualan"] . "</td>";
                        echo "<td>";
                        // Hanya tampilkan tombol aksi untuk admin dan direktur operasional
                        if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'direktur_operasional') {
                            echo "<a href='Ubah/update_penjualan.php?id_penjualan=" . $row["id_penjualan"] . "' class='btn btn-primary btn-sm'>Ubah</a>";
                            echo '<button class="btn btn-danger btn-sm ml-1" onclick="confirmDelete(' . $row["id_penjualan"] . ')" data-id="' . $row["id_penjualan"] . '">Delete</button>';
                        } else {
                            echo "Hak akses tidak cukup";
                        }
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No results found</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="data_penjualan.php" class="btn btn-secondary">Back to Data Penjualan</a>
    </div>
    <!-- Include Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
    function confirmDelete(id) {
        if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            // Submit form for deletion
            var form = document.createElement('form');
            form.method = 'post';
            form.action = 'hapus_penjualan.php'; // Ganti dengan file PHP untuk menghapus data

            var inputId = document.createElement('input');
            inputId.type = 'hidden';
            inputId.name = 'id_penjualan';
            inputId.value = id;
            form.appendChild(inputId);

            var inputAction = document.createElement('input');
            inputAction.type = 'hidden';
            inputAction.name = 'action_penjualan';
            inputAction.value = 'delete';
            form.appendChild(inputAction);

            document.body.appendChild(form);
            form.submit();
        }
    }
    </script>
</body>

</html>