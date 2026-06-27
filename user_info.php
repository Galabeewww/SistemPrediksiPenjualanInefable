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
    <title>User Information</title>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css">
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="template/plugins/fontawesome-free/css/all.min.css" />
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="template/dist/css/adminlte.min.css" />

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

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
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

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">User Information</h3>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table id="userTable" class="table table-bordered table-hover">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>ID</th>
                                                <th>Nama</th>
                                                <th>Email</th>
                                                <th>Jabatan</th>
                                                <th>Username</th>
                                                <?php if ($role != 'user') { ?>
                                                <th>Role</th>
                                                <th>Status</th>
                                                <?php } ?>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($role == 'user') {
                                                // If the role is 'user', fetch only the logged-in user's information
                                                $username = $_SESSION['username'];
                                                $sql = "SELECT id, nama, email, jabatan, username FROM users WHERE username = '$username'";
                                            } else {
                                                // For 'admin' and 'direktur_operasional', fetch all users
                                                $sql = "SELECT * FROM users";
                                            }

                                            $result = $conn->query($sql);

                                            while ($row = $result->fetch_assoc()) {
                                                echo "<tr>
                                                        <td>{$row['id']}</td>
                                                        <td>{$row['nama']}</td>
                                                        <td>{$row['email']}</td>
                                                        <td>{$row['jabatan']}</td>
                                                        <td>{$row['username']}</td>";

                                                if ($role != 'user') {
                                                    $roleDisplay = $row['status'] === 'pending' ? '-' : $row['role'];
                                                    echo "<td>{$roleDisplay}</td>
                                                          <td>{$row['status']}</td>";
                                                }

                                                echo "<td>";
                                                if ($role != 'user') {
                                                    echo "<form method='get' action='Ubah/update_all.php' style='display:inline;'>
                                                              <input type='hidden' name='id' value='{$row['id']}'>
                                                              <input type='submit' value='Ubah' class='btn btn-info mt-2'>
                                                          </form>
                                                          <form method='post' action='delete_user.php' style='display:inline;'>
                                                              <input type='hidden' name='id' value='{$row['id']}'>
                                                              <input type='submit' value='Delete' class='btn btn-danger mt-2' onclick='return confirm(\"Are you sure you want to delete this user?\");'>
                                                          </form>";
                                                } else {
                                                    echo "<form method='get' action='Ubah/update_profile.php' style='display:inline;'>
                                                              <input type='hidden' name='id' value='{$row['id']}'>
                                                              <input type='submit' value='Ubah' class='btn btn-info mt-2'>
                                                          </form>";
                                                }
                                                echo "</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                        </div>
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

    <!-- jQuery -->
    <script src="template/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- DataTables  -->
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap4.min.js"></script>
    <!-- AdminLTE App -->
    <script src="template/dist/js/adminlte.js"></script>

    <script>
    $(document).ready(function() {
        $('#userTable').DataTable();
    });
    </script>
</body>

</html>