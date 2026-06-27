<?php
include 'koneksi.php';

if (isset($_POST['id_produk']) && isset($_POST['alpha'])) {
    $id_produk = $_POST['id_produk'];
    $alpha = $_POST['alpha'];

    $sql = "SELECT jmlh_penjualan FROM penjualan WHERE id_produk = $id_produk ORDER BY tahun, periode";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $penjualan = [];
        while ($row = $result->fetch_assoc()) {
            $penjualan[] = $row['jmlh_penjualan'];
        }

        // Perhitungan prediksi menggunakan metode peramalan eksponensial sederhana
        $prediksi = [];
        $prediksi[0] = $penjualan[0]; // Inisialisasi dengan nilai penjualan pertama

        for ($i = 1; $i < count($penjualan); $i++) {
            $prediksi[$i] = $alpha * $penjualan[$i - 1] + (1 - $alpha) * $prediksi[$i - 1];
        }

        echo "<div class='container'>";
        echo "<h2>Hasil Prediksi Penjualan</h2>";
        echo "<div class='table-responsive'>";
        echo "<table class='table table-bordered table-striped'>
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Jumlah Penjualan Aktual</th>   
                        <th>Jumlah Penjualan Prediksi</th>
                    </tr>
                </thead>
                <tbody>";
        for ($i = 0; $i < count($penjualan); $i++) {
            echo "<tr>
                    <td>" . ($i + 1) . "</td>
                    <td>" . $penjualan[$i] . "</td>
                    <td>" . $prediksi[$i] . "</td>
                  </tr>";
        }
        echo "</tbody></table>";
        echo "</div>"; // close table-responsive
        echo "</div>"; // close container
    } else {
        echo "<p class='alert alert-warning'>Tidak ada data penjualan untuk produk yang dipilih.</p>";
    }
}

$conn->close();