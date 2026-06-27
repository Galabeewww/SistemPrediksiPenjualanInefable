<!DOCTYPE html>
<html>

<head>
    <title>Halaman Prediksi Penjualan</title>
    <style>
    #data-penjualan {
        display: none;
    }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <?php
    session_start();
    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    }

    require 'koneksi.php';

    $role = $_SESSION['role'];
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
        <link rel="stylesheet"
            href="template/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css" />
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
                            <h3 class="card-title">Halaman Prediksi Penjualan</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" id="produkForm">
                                <div class="form-group">
                                    <label for="produk">Pilih Produk:</label>
                                    <select class="form-control" name="produk" id="produk">
                                        <option value="">Pilih terlebih dahulu</option>
                                        <?php
                                        include 'koneksi.php';

                                        $sql = "SELECT id_produk, nama_produk FROM produk";
                                        $result = $conn->query($sql);

                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                echo "<option value='" . $row["id_produk"] . "'>" . $row["nama_produk"] . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </form>

                            <div id="data-penjualan" class="mt-3"></div>

                            <script>
                            $(document).ready(function() {
                                $('#produk').change(function() {
                                    var id_produk = $(this).val();
                                    if (id_produk) {
                                        $.ajax({
                                            type: 'POST',
                                            url: 'ambil_data_penjualan.php',
                                            data: {
                                                id_produk: id_produk
                                            },
                                            success: function(response) {
                                                $('#data-penjualan').html(response).show();
                                            }
                                        });
                                    } else {
                                        $('#data-penjualan').hide();
                                    }
                                });
                            });
                            </script>

                            <?php $conn->close(); ?>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Tabel Hasil Prediksi </h3>
                        </div>
                        <div class="card-body">
                            <table id="table_penjualan" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>ID Prediksi</th>
                                        <th>ID Penjualan</th>
                                        <th>Periode</th>
                                        <th>Tahun</th>
                                        <!-- <th>Actual</th> -->
                                        <th>Prediksi</th>
                                        <th>Alpha</th>
                                        <th>Mape</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>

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
</body>

</html>