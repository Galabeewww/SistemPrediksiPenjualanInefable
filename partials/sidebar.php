<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Ambil informasi pengguna dari database
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$role = $user['role'];

// Hitung jumlah pengguna baru dengan status pending
$new_users_stmt = $conn->prepare("SELECT COUNT(*) as new_user_count FROM users WHERE status = 'pending'");
$new_users_stmt->execute();
$new_users_result = $new_users_stmt->get_result();
$new_user_count = $new_users_result->fetch_assoc()['new_user_count'];

?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <center>
        <img src="gambar/logo.png" alt="inefable" width="70px" height="70px"
            style="border-radius: 100%;object-fit:cover;margin-top:10px;">
        <h3 href="index.php" class="brand-link" style="text-transform: uppercase;">
            INEFABLE
        </h3>
    </center>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="template/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image" />
            </div>
            <div class="info">
                <a href="index.php" class="d-block"><?php echo $_SESSION['username']; ?></a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Home
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="crud.php" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Produk</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="../crud.php" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Data Penjualan</p>
                            </a>
                        </li>
                    </ul>
                </li> -->
                <li class="nav-item">
                    <a href="index.php" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Home
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="data_penjualan.php" class="nav-link">
                        <i class="bi bi-cart"></i>
                        <p>Data Penjualan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="data_produk.php" class="nav-link">
                        <i class="bi bi-box-seam"></i>
                        <p>Data Produk</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="prediksi.php" class="nav-link">
                        <i class="bi bi-calculator"></i>
                        <p>
                            Prediksi
                        </p>
                    </a>
                </li>
                <!-- Tampilkan menu Tambah Pengguna hanya jika role adalah admin -->
                <?php if ($role == 'admin' || $role == 'direktur_operasional') : ?>
                <li class="nav-item">
                    <a href="manage_users.php" class="nav-link">
                        <i class="bi bi-person-fill"></i>
                        <p>
                            Tambah Pengguna

                        </p>
                    </a>
                </li>

                <?php endif; ?>
                <li class="nav-item">
                    <a href="user_info.php" class="nav-link">
                        <i class="bi bi-clipboard-check"></i>

                        <p>
                            Info Pengguna
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        <i class="bi bi-box-arrow-left"></i>
                        <p>
                            Logout
                        </p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

<style>
.badge-danger {
    background-color: red;
    color: white;
    border-radius: 50%;
    padding: 5px 10px;
    font-size: 12px;
}
</style>