<?php
require_once '../../core/api_key.php';
sim_api_require_key();
sim_api_cors_headers();
header('Content-Type: application/json');
include_once '../../assets/config.php';

$sql = "SELECT id, tanggal, nama_layanan, deskripsi, file_google_drive, pemohon, status FROM pelayananumum";
$result = $koneksi->query($sql);

if ($result && $result->num_rows > 0) {
    $data = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($data);
} else {
    echo json_encode([]);
}

$koneksi->close();
?>