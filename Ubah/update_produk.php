<?php
include '../koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id_produk'])) {
    $id_produk = $_GET['id_produk'];
    $sql = "SELECT * FROM produk WHERE id_produk = $id_produk";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $kode_produk = $row['kode_produk'];
        $nama_produk = $row['nama_produk'];
    } else {
        echo "No product found with ID $id_produk";
        exit;
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_produk = $_POST['id_produk'];
    $kode_produk = $_POST['kode_produk'];
    $nama_produk = $_POST['nama_produk'];

    $sql = "UPDATE produk SET kode_produk='$kode_produk', nama_produk='$nama_produk' WHERE id_produk=$id_produk";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Product record updated successfully'); window.location.href='../data_produk.php';</script>";
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error . "<br>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Update Produk</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h1 class="mt-5">Update Produk</h1>
        <form method="post" class="mt-3">
            <input type="hidden" name="id_produk" value="<?php echo $id_produk; ?>">
            <div class="form-group">
                <label for="kode_produk">Kode Produk:</label>
                <input type="text" name="kode_produk" class="form-control" id="kode_produk"
                    value="<?php echo $kode_produk; ?>" required>
            </div>
            <div class="form-group">
                <label for="nama_produk">Nama Produk:</label>
                <input type="text" name="nama_produk" class="form-control" id="nama_produk"
                    value="<?php echo $nama_produk; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Produk</button>
        </form>
        <a href="../data_produk.php" class="btn btn-secondary mt-3">Back to CRUD</a>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>