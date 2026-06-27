<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Data Produk</title>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css">
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="template/plugins/fontawesome-free/css/all.min.css" />
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="template/dist/css/adminlte.min.css" />
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <!-- Navbar -->
        <?php require('partials/navbar.php'); ?>
        <!-- /.navbar -->

        <?php include('partials/sidebar.php'); ?>
        <!-- Main Sidebar Container -->

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <!-- <h1>Data Produk</h1> -->
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Data Produk</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data Produk</h3>
                            <div class="card-tools">
                                <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'direktur_operasional') : ?>
                                <a href="add_produk.php" class="btn btn-success">
                                    <i class="bi bi-plus-circle"></i> Tambah Data Produk
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="table_produk" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Kode Produk</th>
                                        <th>Nama Produk</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    require 'koneksi.php';

                                    $sql = "SELECT * FROM produk";
                                    $result = $conn->query($sql);

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row["id_produk"] . "</td>";
                                            echo "<td>" . $row["kode_produk"] . "</td>";
                                            echo "<td>" . $row["nama_produk"] . "</td>";
                                            echo "<td>";

                                            // Hanya tampilkan tombol aksi untuk admin dan direktur operasional
                                            if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'direktur_operasional') {
                                                echo "<a href='Ubah/update_produk.php?id_produk=" . $row["id_produk"] . "' class='btn btn-primary btn-sm'>Ubah</a>";
                                                echo '<button class="btn btn-danger btn-sm ml-1" onclick="confirmDelete(' . $row["id_produk"] . ')" data-id="' . $row["id_produk"] . '">Delete</button>';
                                            } else {
                                                echo "Hak akses tidak cukup";
                                            }

                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4'>No results</td></tr>";
                                    }

                                    $conn->close();
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <?php include('partials/footer.php'); ?>
        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="template/plugins/jquery/jquery.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#table_produk').DataTable();
    });

    function confirmDelete(id) {
        if (confirm("Apakah Anda yakin ingin menghapus produk ini?")) {
            // Menggunakan jQuery untuk AJAX request
            $.ajax({
                url: 'hapus_produk.php',
                type: 'GET',
                data: {
                    id_produk: id
                },
                success: function(response) {
                    // Jika penghapusan berhasil, redirect ke halaman data_produk
                    window.location.href = 'data_produk.php';
                },
                error: function(xhr, status, error) {
                    // Handle error jika diperlukan
                    console.error(xhr.responseText);
                }
            });
        }
    }
    </script>

    <!-- Bootstrap 4 -->
    <script src="template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="template/dist/js/adminlte.js"></script>
</body>

</html>