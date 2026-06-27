<?php
include 'koneksi.php';

if (isset($_POST['id_produk'])) {
    $id_produk = $_POST['id_produk'];

    $sql = "SELECT id_penjualan, periode, tahun, jmlh_penjualan 
            FROM penjualan 
            WHERE id_produk = $id_produk";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<div class='container'>";
        echo "<h2>Data Penjualan</h2>";

        echo "<div class='table-responsive'>";
        echo "<table class='table table-bordered table-striped'>
                <thead>
                    <tr>
                        <th>ID Penjualan</th>
                        <th>Periode</th>
                        <th>Tahun</th>   
                        <th>Jumlah Penjualan</th>
                    </tr>
                </thead>
                <tbody>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $row["id_penjualan"] . "</td>
                    <td>" . $row["periode"] . "</td>
                    <td>" . $row["tahun"] . "</td>
                    <td>" . $row["jmlh_penjualan"] . "</td>
                  </tr>";
        }
        echo "</tbody></table>";
        echo "</div>"; // close table-responsive

        // Select option for alpha and prediction button
        echo "<div class='form-group'>";
        echo "<form method='post' action='proses_prediksi.php'>";
        echo "<input type='hidden' name='id_produk' value='" . $id_produk . "'>";
        echo "<label for='alpha'>Pilih Nilai Alpha:</label>";
        echo "<select name='alpha' class='form-control' required>";
        for ($alpha = 0.1; $alpha <= 0.9; $alpha += 0.1) {
            echo "<option value='" . $alpha . "'>" . $alpha . "</option>";
        }
        echo "</select>";
        echo "<button type='submit' class='btn btn-primary mt-2'>Hitung Prediksi</button>";
        echo "</form>";
        echo "</div>"; // close form-group

        echo "</div>"; // close container
    } else {
        echo "<p class='alert alert-warning'>Tidak ada data penjualan untuk produk yang dipilih.</p>";
    }
}

$conn->close();