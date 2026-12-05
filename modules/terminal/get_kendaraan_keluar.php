<?php
include_once '../../assets/config.php';

$sql = "SELECT * FROM kendaraan_keluar ORDER BY waktu_keberangkatan DESC LIMIT 5";
$result = $koneksi->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . e($row['nomor_kendaraan']) . "</td>";
        echo "<td>" . e($row['trayek']) . "</td>";
        echo "<td>" . e($row['waktu_kedatangan']) . "</td>";
        echo "<td>" . e($row['jumlah_penumpang_masuk']) . "</td>";
        echo "<td>" . e($row['asal_terminal']) . "</td>";
        echo "<td>" . e($row['waktu_keberangkatan']) . "</td>";
        echo "<td>" . e($row['jumlah_penumpang_keluar']) . "</td>";
        echo "<td>" . e($row['tujuan_terminal']) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8'>Tidak ada data kendaraan keluar.</td></tr>";
}
