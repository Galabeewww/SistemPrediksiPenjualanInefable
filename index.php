<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'koneksi.php';

$role = $_SESSION['role'];

// Fetch products from database
$query = "SELECT * FROM produk";
$result = mysqli_query($conn, $query);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>AdminLTE 3</title>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" />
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
            <img class="animation__shake" src="template/dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60"
                width="60" />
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
                            <h1>Welcome, <?php echo $_SESSION['username']; ?></h1>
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

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <!-- Example of a static small box -->
                        <!-- <div class="col-lg-3 col-6"> -->
                        <!-- <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>150</h3>
                                    <p>New Orders</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-bag"></i>
                                </div>
                                <a href="#" class="small-box-footer">More info <i
                                        class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div> -->

                        <!-- Loop through products and display them -->
                        <?php foreach ($products as $product) : ?>
                        <div class="col-lg-3">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h5><?php echo $product['kode_produk']; ?></h5>
                                    <h3><?php echo $product['nama_produk']; ?></h3>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-tshirt"></i>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        </div>

        <?php
        include('partials/footer.php');
        ?>

        <aside class="control-sidebar control-sidebar-dark">
        </aside>
    </div>

    <script src="template/plugins/jquery/jquery.min.js"></script>
    <script src="template/plugins/jquery-ui/jquery-ui.min.js"></script>
    <!-- <script>
        $.widget.bridge("uibutton", $.ui.button);
    </script> -->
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

</html>