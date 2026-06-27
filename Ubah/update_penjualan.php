<?php
include '../koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id_penjualan'])) {
    $id_penjualan = $_GET['id_penjualan'];
    $sql = "SELECT * FROM penjualan WHERE id_penjualan = $id_penjualan";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $id_produk = $row['id_produk'];
        $periode = $row['periode'];
        $tahun = $row['tahun'];
        $jmlh_penjualan = $row['jmlh_penjualan'];
    } else {
        echo "No sales record found with ID $id_penjualan";
        exit;
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_penjualan = $_POST['id_penjualan'];
    $id_produk = $_POST['id_produk'];
    $periode = $_POST['periode'];
    $tahun = $_POST['tahun'];
    $jmlh_penjualan = $_POST['jmlh_penjualan'];

    // Check if the selected period already exists for another record with the same product
    $sql_check = "SELECT * FROM penjualan WHERE periode = '$periode' AND id_produk = '$id_produk' AND id_penjualan != $id_penjualan";
    $result_check = $conn->query($sql_check);

    if ($result_check->num_rows > 0) {
        echo "<script>alert('Periode $periode sudah digunakan untuk produk yang sama. Silakan pilih periode lain untuk produk ini.'); window.history.back();</script>";
        exit;
    }

    // If no duplicate period found for the same product, proceed with update
    $sql = "UPDATE penjualan SET id_produk='$id_produk', periode='$periode', tahun='$tahun', jmlh_penjualan='$jmlh_penjualan' WHERE id_penjualan=$id_penjualan";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Sales record updated successfully'); window.location.href='../data_penjualan.php';</script>";
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error . "<br>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Update Penjualan</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1 class="mt-5">Update Penjualan</h1>
        <form method="post" class="mt-3">
            <input type="hidden" name="id_penjualan" value="<?php echo $id_penjualan; ?>">
            <div class="form-group">
                <label for="id_produk">ID Produk:</label>
                <select name="id_produk" class="form-control" id="id_produk">
                    <?php
                    $sql = "SELECT id_produk, kode_produk, nama_produk FROM produk";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $selected = $row["id_produk"] == $id_produk ? "selected" : "";
                            echo "<option value='" . $row["id_produk"] . "' $selected>" . $row["kode_produk"] . " - " . $row["nama_produk"] . "</option>";
                        }
                    } else {
                        echo "<option value=''>No products available</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="periode">Periode:</label>
                <select name="periode" class="form-control" id="periode">
                    <?php
                    $months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                    foreach ($months as $month) {
                        $selected = $periode == $month ? "selected" : "";
                        echo "<option value='$month' $selected>$month</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="tahun">Tahun:</label>
                <input type="text" name="tahun" class="form-control" id="tahun" value="<?php echo $tahun; ?>">
            </div>
            <div class="form-group">
                <label for="jmlh_penjualan">Jumlah Penjualan:</label>
                <input type="text" name="jmlh_penjualan" class="form-control" id="jmlh_penjualan"
                    value="<?php echo $jmlh_penjualan; ?>">
            </div>
            <button type="submit" class="btn btn-primary">Update Penjualan</button>
        </form>
        <a href="../data_penjualan.php" class="btn btn-secondary mt-3">Kembali</a>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>