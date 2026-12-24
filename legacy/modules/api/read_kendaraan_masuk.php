<?php
require_once '../../core/api_key.php';
sim_api_require_key();
sim_api_cors_headers();
header('Content-Type: application/json');
include_once '../../assets/config.php';

$sql = "SELECT id, nomor_kendaraan, jenis_angkutan, trayek, waktu_kedatangan, jumlah_penumpang_masuk, asal_terminal FROM kendaraan_masuk";
$result = $koneksi->query($sql);

if ($result && $result->num_rows > 0) {
    $data = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($data);
} else {
    echo json_encode([]);
}

$koneksi->close();
?>