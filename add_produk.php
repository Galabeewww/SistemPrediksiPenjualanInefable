<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode_produk = $_POST['kode_produk'];
    $nama_produk = $_POST['nama_produk'];

    $sql = "INSERT INTO produk (kode_produk, nama_produk) VALUES ('$kode_produk', '$nama_produk')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Product added successfully'); window.location.href='data_produk.php';</script>";
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" />
    <link rel="stylesheet" href="template/plugins/fontawesome-free/css/all.min.css" />
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" />
    <link rel="stylesheet" href="template/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css" />
    <link rel="stylesheet" href="template/plugins/icheck-bootstrap/icheck-bootstrap.min.css" />
    <link rel="stylesheet" href="template/plugins/jqvmap/jqvmap.min.css" />
    <link rel="stylesheet" href="template/dist/css/adminlte.min.css" />
    <link rel="stylesheet" href="template/plugins/overlayScrollbars/css/OverlayScrollbars.min.css" />
    <link rel="stylesheet" href="template/plugins/daterangepicker/daterangepicker.css" />
    <link rel="stylesheet" href="template/plugins/summernote/summernote-bs4.min.css" />
    <style>
        .small-box .icon i.fas.fa-tshirt {
            font-size: 70px;
            top: 20px;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="template/dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60" />
        </div>

        <?php
        require('partials/navbar.php');
        include('partials/sidebar.php');
        ?>

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">

                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Inefable v1</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Tambah Data Produk</h3>
                    </div>
                    <!-- /.card-header -->
                    <form method="post" class="mt-3">
                        <div class="card-body">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="kode_produk">Kode Produk:</label>
                                    <input type="text" name="kode_produk" class="form-control" id="kode_produk" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="nama_produk">Nama Produk:</label>
                                    <input type="text" name="nama_produk" class="form-control" id="nama_produk" required>
                                </div>
                            </div>
                            <!-- <div class="form-group">
                                <label for="tahun">Tahun:</label>
                                <input type="text" name="tahun" class="form-control" id="tahun">
                            </div> -->
                            <button type="submit" class="btn btn-success">Tambah Data</button>
                            <a href="data_produk.php" class="btn btn-primary">Kembali</a>
                        </div>
                        <!-- /.card-body -->

                        <!-- <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Add Penjualan</button>
                        </div> -->
                    </form>
                    <!-- form start -->
                    <!-- <form method="post" class="mt-3">
                        <div class="form-group">
                            <label for="kode_produk">Kode Produk:</label>
                            <input type="text" name="kode_produk" class="form-control" id="kode_produk" required>
                        </div>
                        <div class="form-group">
                            <label for="nama_produk">Nama Produk:</label>
                            <input type="text" name="nama_produk" class="form-control" id="nama_produk" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Produk</button>
                    </form> -->
                    <!-- <div class="card-footer">
                        <a href="../data_penjualan.php" class="btn btn-secondary">Kembali</a>
                    </div> -->
                </div>
                <!-- /.card -->
            </div>

        </div>

        <?php
        include('partials/footer.php');
        ?>

        <aside class="control-sidebar control-sidebar-dark">
        </aside>
    </div>

    <script src="template/plugins/jquery/jquery.min.js"></script>
    <script src="template/plugins/jquery-ui/jquery-ui.min.js"></script>
    <script src="template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="template/plugins/chart.js/Chart.min.js"></script>
    <script src="template/plugins/sparklines/sparkline.js"></script>
    <script src="template/plugins/jqvmap/jquery.vmap.min.js"></script>
    <script src="template/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
    <script src="template/plugins/jquery-knob/jquery.knob.min.js"></script>
    <script src="template/plugins/moment/moment.min.js"></script>
    <script src="template/plugins/daterangepicker/daterangepicker.js"></script>
    <script src="template/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <script src="template/plugins/summernote/summernote-bs4.min.js"></script>
    <script src="template/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <script src="template/dist/js/adminlte.js"></script>
    <script src="template/dist/js/demo.js"></script>
    <script src="template/dist/js/pages/dashboard.js"></script>
</body>