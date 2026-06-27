<?php

// Definisikan data bulan
$bulan = array("Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des");

// Definisikan data aktual
$aktual = array(2392, 2571, 1010, 837, 376, 576, 692, 587, 687, 576, 821, 881);

// Inisialisasi array untuk perhitungan
$perhitungan = array();

// Hitung nilai per bulan
for ($i = 0; $i < count($bulan); $i++) {
    $perhitungan[$bulan[$i]] = array();

    // Hitung nilai 0.1
    $perhitungan[$bulan[$i]][0.1] = $aktual[$i];

    // Hitung nilai 0.2 - 0.9
    for ($j = 0.2; $j <= 0.9; $j += 0.1) {
        $perhitungan[$bulan[$i]][$j] = $aktual[$i] * $j;
    }
}

// Tampilkan hasil perhitungan
echo "<table>";
echo "<tr><th>Bulan</th><th>Actual</th>";

// Tampilkan header kolom 0.1 - 0.9
for ($j = 0.1; $j <= 0.9; $j += 0.1) {
    echo "<th>" . $j . "</th>";
}

echo "</tr>";

// Tampilkan data per baris
foreach ($perhitungan as $bulan => $data) {
    echo "<tr>";
    echo "<td>" . $bulan . "</td>";

    foreach ($data as $nilai) {
        echo "<td>" . number_format($nilai, 2) . "</td>";
    }

    echo "</tr>";
}

echo "</table>";